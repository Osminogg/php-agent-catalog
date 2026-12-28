<?php

declare(strict_types=1);

namespace App\Tests\Integration;

use App\Core\CompositionRoot;
use App\Core\Environment;
use App\Database\ContentTableCleaner;
use PHPUnit\Framework\TestCase;
use Phinx\Db\Adapter\MysqlAdapter;
use RuntimeException;

require_once dirname(__DIR__, 2) . '/database/seeds/ContentSeed.php';

final class ContentSeedTest extends TestCase
{
    private \PDO $connection;

    protected function setUp(): void
    {
        parent::setUp();

        if (Environment::getString('APP_ENV', 'development') !== 'testing') {
            throw new RuntimeException('Database integration tests require APP_ENV=testing.');
        }

        $this->connection = (new CompositionRoot(dirname(__DIR__, 2)))->createDatabaseConnection();
        $this->removeSeedRows();
    }

    protected function tearDown(): void
    {
        $this->removeSeedRows();
        parent::tearDown();
    }

    public function testContentSeedIsRepeatableAndCreatesExpectedRelations(): void
    {
        $this->runSeed();
        $this->runSeed();

        self::assertSame(6, (int) $this->connection->query(
            "SELECT COUNT(*) FROM categories WHERE name LIKE 'Seed: %'",
        )->fetchColumn());
        self::assertSame(33, (int) $this->connection->query(
            "SELECT COUNT(*) FROM articles WHERE title LIKE 'Seed: %'",
        )->fetchColumn());
        self::assertSame(41, (int) $this->connection->query(
            'SELECT COUNT(*) FROM article_categories '
            . 'INNER JOIN articles ON articles.id = article_categories.article_id '
            . "WHERE articles.title LIKE 'Seed: %'",
        )->fetchColumn());
        self::assertSame(8, (int) $this->connection->query(
            'SELECT COUNT(*) FROM ('
            . 'SELECT article_id FROM article_categories '
            . 'INNER JOIN articles ON articles.id = article_categories.article_id '
            . "WHERE articles.title LIKE 'Seed: %' GROUP BY article_id HAVING COUNT(*) > 1"
            . ') AS multi_category_articles',
        )->fetchColumn());
        self::assertSame(33, (int) $this->connection->query(
            "SELECT COUNT(*) FROM articles WHERE title LIKE 'Seed: %' "
            . "AND image_url = 'http://localhost:8080/placeholder.jpeg'",
        )->fetchColumn());
        self::assertSame(15, (int) $this->connection->query(
            'SELECT COUNT(*) FROM article_categories '
            . 'INNER JOIN categories ON categories.id = article_categories.category_id '
            . 'INNER JOIN articles ON articles.id = article_categories.article_id '
            . "WHERE categories.name = 'Seed: Technology' AND categories.is_active = 1 AND articles.is_active = 1",
        )->fetchColumn());
        self::assertGreaterThanOrEqual(3, (int) $this->connection->query(
            'SELECT COUNT(*) FROM ('
            . 'SELECT categories.id FROM categories '
            . 'INNER JOIN article_categories ON article_categories.category_id = categories.id '
            . 'INNER JOIN articles ON articles.id = article_categories.article_id '
            . "WHERE categories.name LIKE 'Seed: %' AND categories.is_active = 1 AND articles.is_active = 1 "
            . 'GROUP BY categories.id HAVING COUNT(*) >= 4'
            . ') AS categories_with_multiple_active_articles',
        )->fetchColumn());
        self::assertGreaterThan(1, (int) $this->connection->query(
            "SELECT COUNT(DISTINCT views) FROM articles WHERE title LIKE 'Seed: %' AND is_active = 1",
        )->fetchColumn());
        self::assertGreaterThan(1, (int) $this->connection->query(
            "SELECT COUNT(DISTINCT created_at) FROM articles WHERE title LIKE 'Seed: %' AND is_active = 1",
        )->fetchColumn());
    }

    public function testContentTableCleanerClearsTheDedicatedTestDatabase(): void
    {
        $this->runSeed();
        (new ContentTableCleaner())->clear($this->connection);

        foreach (['article_categories', 'articles', 'categories'] as $table) {
            self::assertSame(0, (int) $this->connection->query('SELECT COUNT(*) FROM ' . $table)->fetchColumn());
        }
    }

    public function testContentSeedRejectsProductionEnvironment(): void
    {
        $previousEnvironment = $_ENV['APP_ENV'] ?? null;
        $_ENV['APP_ENV'] = 'production';

        try {
            $this->expectException(RuntimeException::class);
            (new \ContentSeed())->run();
        } finally {
            if ($previousEnvironment === null) {
                unset($_ENV['APP_ENV']);
            } else {
                $_ENV['APP_ENV'] = $previousEnvironment;
            }
        }
    }

    public function testClearCommandRejectsTestingEnvironment(): void
    {
        $process = proc_open(
            [PHP_BINARY, dirname(__DIR__, 2) . '/bin/clear-development-data.php'],
            [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes,
            dirname(__DIR__, 2),
            ['APP_ENV' => 'testing'],
        );

        self::assertIsResource($process);
        fclose($pipes[0]);
        $output = stream_get_contents($pipes[1]) . stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $exitCode = proc_close($process);

        self::assertNotSame(0, $exitCode);
        self::assertStringContainsString('may only run in the development environment', $output);
    }

    private function removeSeedRows(): void
    {
        $this->connection->exec(
            "DELETE FROM article_categories WHERE article_id IN "
            . "(SELECT id FROM articles WHERE title LIKE 'Seed: %') OR category_id IN "
            . "(SELECT id FROM categories WHERE name LIKE 'Seed: %')",
        );
        $this->connection->exec("DELETE FROM articles WHERE title LIKE 'Seed: %'");
        $this->connection->exec("DELETE FROM categories WHERE name LIKE 'Seed: %'");
    }

    private function runSeed(): void
    {
        $adapter = new MysqlAdapter([
            'host' => Environment::getString('DB_HOST', '127.0.0.1'),
            'name' => Environment::getString('DB_TEST_DATABASE'),
            'user' => Environment::getString('DB_TEST_USERNAME'),
            'pass' => Environment::getString('DB_TEST_PASSWORD'),
            'port' => (int) Environment::getString('DB_CONNECTION_PORT', '3306'),
            'charset' => 'utf8mb4',
        ]);
        $adapter->connect();

        $seed = new \ContentSeed();
        $seed->setAdapter($adapter);
        $seed->run();
    }
}
