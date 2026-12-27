<?php

declare(strict_types=1);

namespace App\Tests\Integration;

use App\Core\CompositionRoot;
use App\Core\Environment;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class DatabaseSchemaTest extends TestCase
{
    private \PDO $connection;

    protected function setUp(): void
    {
        parent::setUp();

        if (Environment::getString('APP_ENV', 'development') !== 'testing') {
            throw new RuntimeException('Database integration tests require APP_ENV=testing.');
        }

        $this->connection = (new CompositionRoot(dirname(__DIR__, 2)))->createDatabaseConnection();
    }

    public function testContentTablesHaveRequiredColumnsAndNullability(): void
    {
        $columns = $this->connection->query(
            'SELECT TABLE_NAME, COLUMN_NAME, IS_NULLABLE '
            . 'FROM information_schema.COLUMNS '
            . 'WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME IN (\'categories\', \'articles\')',
        )->fetchAll(\PDO::FETCH_ASSOC);

        $columnMap = [];
        foreach ($columns as $column) {
            $columnMap[$column['TABLE_NAME']][$column['COLUMN_NAME']] = $column['IS_NULLABLE'];
        }

        foreach (['name', 'is_active'] as $requiredColumn) {
            self::assertSame('NO', $columnMap['categories'][$requiredColumn] ?? null);
        }
        self::assertArrayHasKey('created_at', $columnMap['categories']);
        self::assertArrayHasKey('updated_at', $columnMap['categories']);
        self::assertSame('YES', $columnMap['categories']['description'] ?? null);

        foreach (['title', 'body', 'views', 'is_active'] as $requiredColumn) {
            self::assertSame('NO', $columnMap['articles'][$requiredColumn] ?? null);
        }
        self::assertArrayHasKey('created_at', $columnMap['articles']);
        self::assertArrayHasKey('updated_at', $columnMap['articles']);
        self::assertSame('YES', $columnMap['articles']['description'] ?? null);
        self::assertSame('YES', $columnMap['articles']['image_url'] ?? null);
    }

    public function testArticleCategoriesHasCompositePrimaryKeyAndCascadingForeignKeys(): void
    {
        $primaryKeyColumns = $this->connection->query(
            'SELECT COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE '
            . 'WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = \'article_categories\' '
            . 'AND CONSTRAINT_NAME = \'PRIMARY\' ORDER BY ORDINAL_POSITION',
        )->fetchAll(\PDO::FETCH_COLUMN);
        self::assertSame(['article_id', 'category_id'], $primaryKeyColumns);

        $foreignKeys = $this->connection->query(
            'SELECT key_usage.COLUMN_NAME, key_usage.REFERENCED_TABLE_NAME, referential_constraints.DELETE_RULE '
            . 'FROM information_schema.KEY_COLUMN_USAGE AS key_usage '
            . 'JOIN information_schema.REFERENTIAL_CONSTRAINTS AS referential_constraints '
            . 'ON referential_constraints.CONSTRAINT_SCHEMA = key_usage.CONSTRAINT_SCHEMA '
            . 'AND referential_constraints.CONSTRAINT_NAME = key_usage.CONSTRAINT_NAME '
            . 'WHERE key_usage.TABLE_SCHEMA = DATABASE() AND key_usage.TABLE_NAME = \'article_categories\' '
            . 'AND key_usage.REFERENCED_TABLE_NAME IS NOT NULL',
        )->fetchAll(\PDO::FETCH_ASSOC);

        self::assertCount(2, $foreignKeys);
        $references = [];
        foreach ($foreignKeys as $foreignKey) {
            $references[$foreignKey['COLUMN_NAME']] = [$foreignKey['REFERENCED_TABLE_NAME'], $foreignKey['DELETE_RULE']];
        }
        self::assertSame(['articles', 'CASCADE'], $references['article_id'] ?? null);
        self::assertSame(['categories', 'CASCADE'], $references['category_id'] ?? null);
    }
}
