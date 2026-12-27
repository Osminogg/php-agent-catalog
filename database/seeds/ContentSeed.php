<?php

declare(strict_types=1);

use App\Core\Environment;
use Phinx\Seed\AbstractSeed;

final class ContentSeed extends AbstractSeed
{
    public function run(): void
    {
        Environment::load(dirname(__DIR__, 2));

        if (!in_array(Environment::getString('APP_ENV', ''), ['development', 'testing'], true)) {
            throw new \RuntimeException('Content seeds may only run in development or testing.');
        }

        $connection = $this->getAdapter()->getConnection();
        $this->removePreviousSeedData($connection);

        $timestamp = gmdate('Y-m-d H:i:s');
        $categoryIds = [
            $this->insertCategory($connection, 'Seed: Technology', 'Seed category for technology articles.', $timestamp),
            $this->insertCategory($connection, 'Seed: Guides', 'Seed category for practical guides.', $timestamp),
            $this->insertCategory($connection, 'Seed: News', 'Seed category for sample news.', $timestamp),
        ];

        $imageUrl = 'http://localhost:8080/placeholder.jpeg';
        $articleIds = [
            $this->insertArticle(
                $connection,
                'Seed: Getting Started',
                'A sample article used to verify the database seed.',
                'This is test seed content for the article schema.',
                $imageUrl,
                12,
                true,
                $timestamp,
            ),
            $this->insertArticle(
                $connection,
                'Seed: Database Basics',
                'A second sample article used to verify category links.',
                'This sample article belongs to more than one category.',
                $imageUrl,
                3,
                true,
                $timestamp,
            ),
        ];

        $associationStatement = $connection->prepare(
            'INSERT INTO article_categories (article_id, category_id) VALUES (:article_id, :category_id)',
        );
        $associations = [
            [$articleIds[0], $categoryIds[0]],
            [$articleIds[0], $categoryIds[1]],
            [$articleIds[1], $categoryIds[1]],
            [$articleIds[1], $categoryIds[2]],
        ];

        foreach ($associations as [$articleId, $categoryId]) {
            $associationStatement->execute([
                'article_id' => $articleId,
                'category_id' => $categoryId,
            ]);
        }
    }

    private function removePreviousSeedData(\PDO $connection): void
    {
        $connection->exec(
            "DELETE FROM article_categories WHERE article_id IN "
            . "(SELECT id FROM articles WHERE title LIKE 'Seed: %') OR category_id IN "
            . "(SELECT id FROM categories WHERE name LIKE 'Seed: %')",
        );
        $connection->exec("DELETE FROM articles WHERE title LIKE 'Seed: %'");
        $connection->exec("DELETE FROM categories WHERE name LIKE 'Seed: %'");
    }

    private function insertCategory(\PDO $connection, string $name, string $description, string $timestamp): int
    {
        $statement = $connection->prepare(
            'INSERT INTO categories (name, description, is_active, created_at, updated_at) '
            . 'VALUES (:name, :description, :is_active, :created_at, :updated_at)',
        );
        $statement->execute([
            'name' => $name,
            'description' => $description,
            'is_active' => true,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);

        return (int) $connection->lastInsertId();
    }

    private function insertArticle(
        \PDO $connection,
        string $title,
        string $description,
        string $body,
        string $imageUrl,
        int $views,
        bool $isActive,
        string $timestamp,
    ): int {
        $statement = $connection->prepare(
            'INSERT INTO articles '
            . '(title, description, body, image_url, views, is_active, created_at, updated_at) '
            . 'VALUES (:title, :description, :body, :image_url, :views, :is_active, :created_at, :updated_at)',
        );
        $statement->execute([
            'title' => $title,
            'description' => $description,
            'body' => $body,
            'image_url' => $imageUrl,
            'views' => $views,
            'is_active' => $isActive,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);

        return (int) $connection->lastInsertId();
    }
}
