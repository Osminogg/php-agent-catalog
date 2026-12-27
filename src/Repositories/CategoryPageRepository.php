<?php

declare(strict_types=1);

namespace App\Repositories;

use App\DTO\CategoryArticle;
use App\DTO\CategoryPage;
use PDO;

final readonly class CategoryPageRepository
{
    private const PAGE_SIZE = 12;

    public function __construct(private PDO $connection)
    {
    }

    public function findActiveCategoryPage(
        int $categoryId,
        string $sort,
        string $direction,
        int $requestedPage,
    ): ?CategoryPage {
        $categoryStatement = $this->connection->prepare(
            'SELECT id, name, description FROM categories WHERE id = :id AND is_active = 1',
        );
        $categoryStatement->execute(['id' => $categoryId]);
        $category = $categoryStatement->fetch(PDO::FETCH_ASSOC);

        if (!is_array($category)) {
            return null;
        }

        $countStatement = $this->connection->prepare(
            'SELECT COUNT(*) FROM article_categories '
            . 'INNER JOIN articles ON articles.id = article_categories.article_id '
            . 'WHERE article_categories.category_id = :category_id AND articles.is_active = 1',
        );
        $countStatement->execute(['category_id' => $categoryId]);
        $totalArticles = (int) $countStatement->fetchColumn();
        $totalPages = max(1, (int) ceil($totalArticles / self::PAGE_SIZE));
        $currentPage = min(max($requestedPage, 1), $totalPages);
        $offset = ($currentPage - 1) * self::PAGE_SIZE;
        $sortColumn = $sort === 'views' ? 'articles.views' : 'articles.created_at';
        $sortDirection = $direction === 'asc' ? 'ASC' : 'DESC';

        $articleStatement = $this->connection->prepare(
            'SELECT articles.id, articles.title, articles.description, articles.image_url, '
            . 'articles.views, articles.created_at '
            . 'FROM article_categories '
            . 'INNER JOIN articles ON articles.id = article_categories.article_id '
            . 'WHERE article_categories.category_id = :category_id AND articles.is_active = 1 '
            . 'ORDER BY ' . $sortColumn . ' ' . $sortDirection . ', articles.id ' . $sortDirection . ' '
            . 'LIMIT :page_size OFFSET :offset',
        );
        $articleStatement->bindValue('category_id', $categoryId, PDO::PARAM_INT);
        $articleStatement->bindValue('page_size', self::PAGE_SIZE, PDO::PARAM_INT);
        $articleStatement->bindValue('offset', $offset, PDO::PARAM_INT);
        $articleStatement->execute();

        $articles = [];
        foreach ($articleStatement->fetchAll(PDO::FETCH_ASSOC) as $article) {
            $articles[] = new CategoryArticle(
                id: (int) $article['id'],
                title: (string) $article['title'],
                description: $article['description'] === null ? null : (string) $article['description'],
                imageUrl: $article['image_url'] === null ? null : (string) $article['image_url'],
                views: (int) $article['views'],
                publishedAt: (string) $article['created_at'],
            );
        }

        return new CategoryPage(
            id: (int) $category['id'],
            name: (string) $category['name'],
            description: $category['description'] === null ? null : (string) $category['description'],
            articles: $articles,
            currentPage: $currentPage,
            totalPages: $totalPages,
            totalArticles: $totalArticles,
            sort: $sort,
            direction: $direction,
        );
    }
}
