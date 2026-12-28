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
            'technology' => $this->insertCategory(
                $connection,
                'Seed: Technology',
                'Seed category with more than one page of active articles.',
                $timestamp,
            ),
            'guides' => $this->insertCategory($connection, 'Seed: Guides', 'Seed category for practical guides.', $timestamp),
            'news' => $this->insertCategory($connection, 'Seed: News', 'Seed category for sample news.', $timestamp),
            'research' => $this->insertCategory($connection, 'Seed: Research', 'Seed category for research articles.', $timestamp),
            'culture' => $this->insertCategory($connection, 'Seed: Culture', 'Seed category for culture articles.', $timestamp),
            'inactive' => $this->insertCategory(
                $connection,
                'Seed: Inactive Category',
                'Inactive category used to verify public filtering.',
                $timestamp,
                false,
            ),
        ];

        $associations = [];
        $sequence = 0;
        $baseDate = new \DateTimeImmutable('2026-01-01 10:00:00', new \DateTimeZone('UTC'));
        $articleCounts = [
            'technology' => 15,
            'guides' => 4,
            'news' => 4,
            'research' => 4,
            'culture' => 4,
        ];
        $extraCategories = [
            'technology' => [1 => ['guides'], 2 => ['news'], 3 => ['research']],
            'guides' => [1 => ['news'], 2 => ['culture']],
            'news' => [1 => ['research']],
            'research' => [1 => ['culture']],
            'culture' => [1 => ['guides']],
        ];

        foreach ($articleCounts as $categoryKey => $articleCount) {
            $categoryTitle = ucfirst($categoryKey);

            for ($articleNumber = 1; $articleNumber <= $articleCount; $articleNumber++) {
                $sequence++;
                $articleTitle = sprintf('Seed: %s Article %02d', $categoryTitle, $articleNumber);
                $publicationDate = $baseDate
                    ->modify(sprintf('+%d days', $sequence * 3))
                    ->format('Y-m-d H:i:s');
                $articleId = $this->insertArticle(
                    $connection,
                    $articleTitle,
                    sprintf('Sample %s article %02d for sorting, layout, and pagination checks.', $categoryKey, $articleNumber),
                    sprintf('This is deterministic seed content for %s article %02d.', $categoryKey, $articleNumber),
                    'http://localhost:8080/placeholder.jpeg',
                    ($sequence * 37) % 1200,
                    true,
                    $publicationDate,
                );
                $associations[] = [$articleId, $categoryIds[$categoryKey]];

                foreach ($extraCategories[$categoryKey][$articleNumber] ?? [] as $extraCategoryKey) {
                    $associations[] = [$articleId, $categoryIds[$extraCategoryKey]];
                }
            }
        }

        $inactiveArticleId = $this->insertArticle(
            $connection,
            'Seed: Inactive Article',
            'Inactive article used to verify public filtering.',
            'This inactive article should not appear on public pages.',
            'http://localhost:8080/placeholder.jpeg',
            999,
            false,
            '2026-12-01 10:00:00',
        );
        $associations[] = [$inactiveArticleId, $categoryIds['technology']];

        $hiddenCategoryArticleId = $this->insertArticle(
            $connection,
            'Seed: Active Article in Inactive Category',
            'Active article associated with an inactive category.',
            'This article should be hidden with its inactive category.',
            'http://localhost:8080/placeholder.jpeg',
            777,
            true,
            '2026-12-02 10:00:00',
        );
        $associations[] = [$hiddenCategoryArticleId, $categoryIds['inactive']];

        $associationStatement = $connection->prepare(
            'INSERT INTO article_categories (article_id, category_id) VALUES (:article_id, :category_id)',
        );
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

    private function insertCategory(
        \PDO $connection,
        string $name,
        string $description,
        string $timestamp,
        bool $isActive = true,
    ): int {
        $statement = $connection->prepare(
            'INSERT INTO categories (name, description, is_active, created_at, updated_at) '
            . 'VALUES (:name, :description, :is_active, :created_at, :updated_at)',
        );
        $statement->execute([
            'name' => $name,
            'description' => $description,
            'is_active' => (int) $isActive,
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
            'is_active' => (int) $isActive,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);

        return (int) $connection->lastInsertId();
    }
}
