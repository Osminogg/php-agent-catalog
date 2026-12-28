<?php

declare(strict_types=1);

namespace App\Repositories;

use App\DTO\ArticleCategory;
use App\DTO\ArticleDetail;
use App\DTO\HomeArticle;
use PDO;

final readonly class ArticleDetailRepository
{
    public function __construct(private PDO $connection)
    {
    }

    public function findActiveArticle(int $articleId): ?ArticleDetail
    {
        $articleStatement = $this->connection->prepare(
            'SELECT id, title, description, body, image_url, views, created_at '
            . 'FROM articles WHERE id = :id AND is_active = 1',
        );
        $articleStatement->execute(['id' => $articleId]);
        $article = $articleStatement->fetch(PDO::FETCH_ASSOC);

        if (!is_array($article)) {
            return null;
        }

        return new ArticleDetail(
            id: (int) $article['id'],
            title: (string) $article['title'],
            description: $article['description'] === null ? null : (string) $article['description'],
            body: (string) $article['body'],
            imageUrl: $article['image_url'] === null ? null : (string) $article['image_url'],
            views: (int) $article['views'],
            publishedAt: (string) $article['created_at'],
            categories: $this->findCategories($articleId),
            relatedArticles: $this->findRelatedArticles($articleId),
        );
    }

    public function incrementViewCount(int $articleId): ?int
    {
        $incrementStatement = $this->connection->prepare(
            'UPDATE articles SET views = views + 1 WHERE id = :id AND is_active = 1',
        );
        $incrementStatement->execute(['id' => $articleId]);

        if ($incrementStatement->rowCount() !== 1) {
            return null;
        }

        $viewsStatement = $this->connection->prepare(
            'SELECT views FROM articles WHERE id = :id AND is_active = 1',
        );
        $viewsStatement->execute(['id' => $articleId]);
        $views = $viewsStatement->fetchColumn();

        return $views === false ? null : (int) $views;
    }

    /**
     * @return list<ArticleCategory>
     */
    private function findCategories(int $articleId): array
    {
        $statement = $this->connection->prepare(
            'SELECT categories.id, categories.name FROM article_categories '
            . 'INNER JOIN categories ON categories.id = article_categories.category_id '
            . 'WHERE article_categories.article_id = :article_id ORDER BY categories.name, categories.id',
        );
        $statement->execute(['article_id' => $articleId]);

        $categories = [];
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $category) {
            $categories[] = new ArticleCategory((int) $category['id'], (string) $category['name']);
        }

        return $categories;
    }

    /**
     * @return list<HomeArticle>
     */
    private function findRelatedArticles(int $articleId): array
    {
        $statement = $this->connection->prepare(
            'SELECT candidate.id, candidate.title, candidate.description, candidate.image_url, '
            . 'candidate.views, candidate.created_at '
            . 'FROM articles AS candidate '
            . 'WHERE candidate.is_active = 1 AND candidate.id <> :current_article_id '
            . 'AND EXISTS ('
            . 'SELECT 1 FROM article_categories AS candidate_categories '
            . 'INNER JOIN article_categories AS current_categories '
            . 'ON current_categories.category_id = candidate_categories.category_id '
            . 'WHERE current_categories.article_id = :source_article_id '
            . 'AND candidate_categories.article_id = candidate.id'
            . ') '
            . 'ORDER BY candidate.created_at DESC, candidate.id DESC LIMIT 3',
        );
        $statement->execute([
            'current_article_id' => $articleId,
            'source_article_id' => $articleId,
        ]);

        $relatedArticles = [];
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $article) {
            $relatedArticles[] = new HomeArticle(
                id: (int) $article['id'],
                title: (string) $article['title'],
                description: $article['description'] === null ? null : (string) $article['description'],
                imageUrl: $article['image_url'] === null ? null : (string) $article['image_url'],
                views: (int) $article['views'],
                publishedAt: (string) $article['created_at'],
            );
        }

        return $relatedArticles;
    }
}
