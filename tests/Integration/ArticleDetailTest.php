<?php

declare(strict_types=1);

namespace App\Tests\Integration;

use App\Core\CompositionRoot;
use App\Core\ErrorHandler;
use App\Core\Request;
use App\Repositories\ArticleDetailRepository;
use PDO;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

final class ArticleDetailTest extends TestCase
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

    public function testArticlePageDisplaysDetailsAndIncrementsViewsOnEveryOpen(): void
    {
        $fixtures = $this->createArticleFixtures();

        $firstResponse = $this->dispatch('/articles/' . $fixtures['current']);
        self::assertSame(200, $firstResponse->statusCode);
        self::assertStringContainsString('Article fixture: &lt;Current story&gt;', $firstResponse->body);
        self::assertStringContainsString('Description with &lt;markup&gt; &amp; text', $firstResponse->body);
        self::assertStringContainsString('Body with &lt;markup&gt; &amp; text', $firstResponse->body);
        self::assertStringContainsString('Дата публикации: 2026-04-01 10:00:00', $firstResponse->body);
        self::assertStringContainsString('Category fixture: &lt;First category&gt;', $firstResponse->body);
        self::assertStringContainsString('Category fixture: Second category', $firstResponse->body);
        self::assertStringContainsString('class="article-page__category"', $firstResponse->body);
        self::assertStringContainsString('href="/categories/' . $fixtures['first_category'] . '"', $firstResponse->body);
        self::assertStringContainsString('Просмотры: 1', $firstResponse->body);
        self::assertSame(1, $this->viewsFor($fixtures['current']));

        $secondResponse = $this->dispatch('/articles/' . $fixtures['current']);
        self::assertSame(200, $secondResponse->statusCode);
        self::assertStringContainsString('Просмотры: 2', $secondResponse->body);
        self::assertSame(2, $this->viewsFor($fixtures['current']));
    }

    public function testArticlePageShowsUpToThreeUniqueActiveRelatedArticles(): void
    {
        $fixtures = $this->createArticleFixtures();
        $response = $this->dispatch('/articles/' . $fixtures['current']);

        self::assertStringContainsString('Похожие статьи', $response->body);
        self::assertStringContainsString('Article fixture: Related fourth', $response->body);
        self::assertStringContainsString('Article fixture: Related third', $response->body);
        self::assertStringContainsString('Article fixture: Related second', $response->body);
        self::assertStringNotContainsString('Article fixture: Related first', $response->body);
        self::assertStringNotContainsString('Article fixture: Inactive related', $response->body);
        self::assertStringNotContainsString('Article fixture: Unrelated', $response->body);
        self::assertSame(1, substr_count($response->body, 'href="/articles/' . $fixtures['related_third'] . '"'));
        self::assertSame(3, substr_count($response->body, 'class="article-card"'));
    }

    public function testRepositoryCanReadAndIncrementViewsSeparately(): void
    {
        $fixtures = $this->createArticleFixtures();
        $repository = new ArticleDetailRepository($this->connection);

        $article = $repository->findActiveArticle($fixtures['current']);
        self::assertNotNull($article);
        self::assertSame(0, $article->views);
        self::assertSame(0, $this->viewsFor($fixtures['current']));

        self::assertSame(1, $repository->incrementViewCount($fixtures['current']));
        self::assertSame(1, $this->viewsFor($fixtures['current']));
    }

    public function testHomepageAndCategoryArticleCardsLinkToArticlePage(): void
    {
        $fixtures = $this->createArticleFixtures();

        $homepage = $this->dispatch('/');
        $categoryPage = $this->dispatch('/categories/' . $fixtures['first_category']);
        $expectedLink = 'href="/articles/' . $fixtures['current'] . '"';

        self::assertStringContainsString($expectedLink, $homepage->body);
        self::assertStringContainsString($expectedLink, $categoryPage->body);
        self::assertSame(0, $this->viewsFor($fixtures['current']));
    }

    public function testMissingAndInactiveArticlesReturnNotFoundWithoutChangingViews(): void
    {
        $fixtures = $this->createArticleFixtures();

        self::assertSame(404, $this->dispatch('/articles/999999999')->statusCode);
        self::assertSame(404, $this->dispatch('/articles/' . $fixtures['inactive'])->statusCode);
        self::assertSame(5, $this->viewsFor($fixtures['inactive']));
    }

    private function dispatch(string $uri): \App\Core\Response
    {
        $compositionRoot = new CompositionRoot(dirname(__DIR__, 2));
        $router = $compositionRoot->createRouter(new ErrorHandler(new NullLogger(), false));

        return $router->dispatch(new Request('GET', $uri));
    }

    /**
     * @return array{current: int, inactive: int, first_category: int, second_category: int, related_third: int}
     */
    private function createArticleFixtures(): array
    {
        $firstCategoryId = $this->insertCategory('Category fixture: <First category>');
        $secondCategoryId = $this->insertCategory('Category fixture: Second category');
        $otherCategoryId = $this->insertCategory('Category fixture: Other category');

        $currentArticleId = $this->insertArticle(
            'Article fixture: <Current story>',
            'Description with <markup> & text',
            'Body with <markup> & text',
            true,
            0,
            '2026-04-01 10:00:00',
        );
        $this->linkArticle($currentArticleId, $firstCategoryId);
        $this->linkArticle($currentArticleId, $secondCategoryId);

        $relatedArticleIds = [
            $this->insertArticle('Article fixture: Related first', 'Related description', 'Related body', true, 1, '2026-04-02 10:00:00'),
            $this->insertArticle('Article fixture: Related second', 'Related description', 'Related body', true, 2, '2026-04-03 10:00:00'),
            $this->insertArticle('Article fixture: Related third', 'Related description', 'Related body', true, 3, '2026-04-04 10:00:00'),
            $this->insertArticle('Article fixture: Related fourth', 'Related description', 'Related body', true, 4, '2026-04-05 10:00:00'),
            $this->insertArticle('Article fixture: Inactive related', 'Related description', 'Related body', false, 5, '2026-04-06 10:00:00'),
            $this->insertArticle('Article fixture: Unrelated', 'Related description', 'Related body', true, 6, '2026-04-07 10:00:00'),
        ];
        $this->linkArticle($relatedArticleIds[0], $firstCategoryId);
        $this->linkArticle($relatedArticleIds[1], $secondCategoryId);
        $this->linkArticle($relatedArticleIds[2], $firstCategoryId);
        $this->linkArticle($relatedArticleIds[2], $secondCategoryId);
        $this->linkArticle($relatedArticleIds[3], $firstCategoryId);
        $this->linkArticle($relatedArticleIds[4], $firstCategoryId);
        $this->linkArticle($relatedArticleIds[5], $otherCategoryId);

        return [
            'current' => $currentArticleId,
            'inactive' => $relatedArticleIds[4],
            'first_category' => $firstCategoryId,
            'second_category' => $secondCategoryId,
            'related_third' => $relatedArticleIds[2],
        ];
    }

    private function insertCategory(string $name): int
    {
        $statement = $this->connection->prepare(
            'INSERT INTO categories (name, description, is_active, created_at, updated_at) '
            . 'VALUES (:name, NULL, 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)',
        );
        $statement->execute(['name' => $name]);

        return (int) $this->connection->lastInsertId();
    }

    private function insertArticle(
        string $title,
        string $description,
        string $body,
        bool $isActive,
        int $views,
        string $createdAt,
    ): int {
        $statement = $this->connection->prepare(
            'INSERT INTO articles '
            . '(title, description, body, image_url, views, is_active, created_at, updated_at) '
            . 'VALUES (:title, :description, :body, :image_url, :views, :is_active, :created_at, :updated_at)',
        );
        $statement->execute([
            'title' => $title,
            'description' => $description,
            'body' => $body,
            'image_url' => 'http://localhost:8080/placeholder.jpeg',
            'views' => $views,
            'is_active' => (int) $isActive,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);

        return (int) $this->connection->lastInsertId();
    }

    private function linkArticle(int $articleId, int $categoryId): void
    {
        $statement = $this->connection->prepare(
            'INSERT INTO article_categories (article_id, category_id) VALUES (:article_id, :category_id)',
        );
        $statement->execute(['article_id' => $articleId, 'category_id' => $categoryId]);
    }

    private function viewsFor(int $articleId): int
    {
        $statement = $this->connection->prepare('SELECT views FROM articles WHERE id = :id');
        $statement->execute(['id' => $articleId]);

        return (int) $statement->fetchColumn();
    }

    private function removeFixtures(): void
    {
        $this->connection->exec(
            "DELETE FROM article_categories WHERE article_id IN "
            . "(SELECT id FROM articles WHERE title LIKE 'Article fixture: %') OR category_id IN "
            . "(SELECT id FROM categories WHERE name LIKE 'Category fixture: %')",
        );
        $this->connection->exec("DELETE FROM articles WHERE title LIKE 'Article fixture: %'");
        $this->connection->exec("DELETE FROM categories WHERE name LIKE 'Category fixture: %'");
    }
}
