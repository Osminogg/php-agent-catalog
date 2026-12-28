<?php

declare(strict_types=1);

namespace App\Tests\Integration;

use App\Core\CompositionRoot;
use App\Core\ErrorHandler;
use App\Core\Request;
use PDO;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

final class HomePageTest extends TestCase
{
    private PDO $connection;

    protected function setUp(): void
    {
        parent::setUp();
        $this->connection = (new CompositionRoot(dirname(__DIR__, 2)))->createDatabaseConnection();
        $this->removeFixtures();
    }

    protected function tearDown(): void
    {
        $this->removeFixtures();
        parent::tearDown();
    }

    public function testHomepageShowsThreeLatestActiveArticlesPerActiveCategory(): void
    {
        $categoryId = $this->insertCategory('Homepage fixture: <Research & design>', true);
        $inactiveCategoryId = $this->insertCategory('Homepage fixture: inactive category', false);
        $emptyCategoryId = $this->insertCategory('Homepage fixture: no active articles', true);

        $oldestId = $this->insertArticle('Homepage fixture: Oldest article', true, '2026-01-01 10:00:00');
        $middleId = $this->insertArticle('Homepage fixture: Middle article', true, '2026-01-02 10:00:00');
        $tieFirstId = $this->insertArticle('Homepage fixture: Tie first article', true, '2026-01-03 10:00:00');
        $tieLastId = $this->insertArticle(
            'Homepage fixture: Newest <article>',
            true,
            '2026-01-03 10:00:00',
            'Description with <markup> & details',
        );
        $inactiveArticleId = $this->insertArticle('Homepage fixture: Inactive article', false, '2026-02-01 10:00:00');
        $onlyInactiveArticleId = $this->insertArticle(
            'Homepage fixture: Article in inactive category',
            true,
            '2026-02-02 10:00:00',
        );

        foreach ([$oldestId, $middleId, $tieFirstId, $tieLastId, $inactiveArticleId] as $articleId) {
            $this->linkArticleToCategory($articleId, $categoryId);
        }
        $this->linkArticleToCategory($onlyInactiveArticleId, $inactiveCategoryId);
        $this->linkArticleToCategory($inactiveArticleId, $emptyCategoryId);

        $response = $this->createRouter()->dispatch(new Request('GET', '/'));

        self::assertSame(200, $response->statusCode);
        self::assertStringContainsString('Homepage fixture: &lt;Research &amp; design&gt;', $response->body);
        self::assertStringContainsString('href="/categories/' . $categoryId . '"', $response->body);
        self::assertStringContainsString('>Все статьи</a>', $response->body);
        self::assertStringContainsString('Newest &lt;article&gt;', $response->body);
        self::assertStringContainsString('Description with &lt;markup&gt; &amp; details', $response->body);
        self::assertStringContainsString('Просмотры: 0', $response->body);
        self::assertStringContainsString('Дата публикации: 2026-01-03 10:00:00', $response->body);
        self::assertStringNotContainsString('Homepage fixture: Oldest article', $response->body);
        self::assertStringNotContainsString('Homepage fixture: Inactive article', $response->body);
        self::assertStringNotContainsString('Homepage fixture: Article in inactive category', $response->body);
        self::assertStringNotContainsString('Homepage fixture: inactive category', $response->body);
        self::assertStringNotContainsString('Homepage fixture: no active articles', $response->body);

        $newestPosition = strpos($response->body, 'Newest &lt;article&gt;');
        $tieFirstPosition = strpos($response->body, 'Tie first article');
        $middlePosition = strpos($response->body, 'Middle article');
        self::assertIsInt($newestPosition);
        self::assertIsInt($tieFirstPosition);
        self::assertIsInt($middlePosition);
        self::assertLessThan($tieFirstPosition, $newestPosition);
        self::assertLessThan($middlePosition, $tieFirstPosition);
        self::assertSame(3, substr_count($response->body, 'class="article-card"'));
    }

    private function createRouter(): \App\Core\Router
    {
        $compositionRoot = new CompositionRoot(dirname(__DIR__, 2));

        return $compositionRoot->createRouter(new ErrorHandler(new NullLogger(), false));
    }

    private function insertCategory(string $name, bool $isActive): int
    {
        $statement = $this->connection->prepare(
            'INSERT INTO categories (name, description, is_active, created_at, updated_at) '
            . 'VALUES (:name, NULL, :is_active, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)',
        );
        $statement->execute(['name' => $name, 'is_active' => (int) $isActive]);

        return (int) $this->connection->lastInsertId();
    }

    private function insertArticle(
        string $title,
        bool $isActive,
        string $createdAt,
        ?string $description = null,
    ): int {
        $statement = $this->connection->prepare(
            'INSERT INTO articles '
            . '(title, description, body, image_url, views, is_active, created_at, updated_at) '
            . 'VALUES (:title, :description, :body, :image_url, 0, :is_active, :created_at, :updated_at)',
        );
        $statement->execute([
            'title' => $title,
            'description' => $description,
            'body' => 'Homepage integration fixture body.',
            'image_url' => 'http://localhost:8080/placeholder.jpeg',
            'is_active' => (int) $isActive,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);

        return (int) $this->connection->lastInsertId();
    }

    private function linkArticleToCategory(int $articleId, int $categoryId): void
    {
        $statement = $this->connection->prepare(
            'INSERT INTO article_categories (article_id, category_id) VALUES (:article_id, :category_id)',
        );
        $statement->execute(['article_id' => $articleId, 'category_id' => $categoryId]);
    }

    private function removeFixtures(): void
    {
        $this->connection->exec(
            "DELETE FROM article_categories WHERE article_id IN "
            . "(SELECT id FROM articles WHERE title LIKE 'Homepage fixture: %') OR category_id IN "
            . "(SELECT id FROM categories WHERE name LIKE 'Homepage fixture: %')",
        );
        $this->connection->exec("DELETE FROM articles WHERE title LIKE 'Homepage fixture: %'");
        $this->connection->exec("DELETE FROM categories WHERE name LIKE 'Homepage fixture: %'");
    }
}
