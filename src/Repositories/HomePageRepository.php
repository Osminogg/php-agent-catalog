<?php

declare(strict_types=1);

namespace App\Repositories;

use App\DTO\HomeArticle;
use App\DTO\HomeCategory;
use PDO;

final readonly class HomePageRepository
{
    public function __construct(private PDO $connection)
    {
    }

    /**
     * @return list<HomeCategory>
     */
    public function findActiveCategoriesWithLatestArticles(): array
    {
        $rows = $this->connection->query(
            'SELECT category_id, category_name, article_id, article_title, article_description, '
            . 'article_image_url, article_views, article_published_at FROM ('
            . 'SELECT categories.id AS category_id, categories.name AS category_name, '
            . 'articles.id AS article_id, articles.title AS article_title, '
            . 'articles.description AS article_description, articles.image_url AS article_image_url, '
            . 'articles.views AS article_views, articles.created_at AS article_published_at, '
            . 'ROW_NUMBER() OVER (PARTITION BY categories.id '
            . 'ORDER BY articles.created_at DESC, articles.id DESC) AS article_position '
            . 'FROM categories '
            . 'INNER JOIN article_categories ON article_categories.category_id = categories.id '
            . 'INNER JOIN articles ON articles.id = article_categories.article_id '
            . 'AND articles.is_active = 1 '
            . 'WHERE categories.is_active = 1'
            . ') AS category_articles '
            . 'WHERE article_position <= 3 '
            . 'ORDER BY category_name ASC, category_id ASC, article_position ASC',
        )->fetchAll(PDO::FETCH_ASSOC);

        /** @var array<int, array{name: string, articles: list<HomeArticle>}> $categories */
        $categories = [];

        foreach ($rows as $row) {
            $categoryId = (int) $row['category_id'];
            $categories[$categoryId] ??= [
                'name' => (string) $row['category_name'],
                'articles' => [],
            ];
            $categories[$categoryId]['articles'][] = new HomeArticle(
                id: (int) $row['article_id'],
                title: (string) $row['article_title'],
                description: $row['article_description'] === null ? null : (string) $row['article_description'],
                imageUrl: $row['article_image_url'] === null ? null : (string) $row['article_image_url'],
                views: (int) $row['article_views'],
                publishedAt: (string) $row['article_published_at'],
            );
        }

        $homeCategories = [];
        foreach ($categories as $id => $category) {
            $homeCategories[] = new HomeCategory($id, $category['name'], $category['articles']);
        }

        return $homeCategories;
    }
}
