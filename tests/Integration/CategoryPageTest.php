<?php

declare(strict_types=1);

namespace App\Tests\Integration;

use App\Core\CompositionRoot;
use App\Core\ErrorHandler;
use App\Core\Request;
use PDO;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

final class CategoryPageTest extends TestCase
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

    public function testCategoryPageDisplaysDetailsAndPaginatesActiveArticles(): void
    {
        $categoryId = $this->createCategoryFixtures();

        $firstPage = $this->dispatch('/categories/' . $categoryId);
        self::assertSame(200, $firstPage->statusCode);
        self::assertStringContainsString('Category page fixture: &lt;Science &amp; nature&gt;', $firstPage->body);
        self::assertStringContainsString('A description with &lt;markup&gt; &amp; details', $firstPage->body);
        self::assertStringContainsString('Category page fixture: Article 14', $firstPage->body);
        self::assertStringContainsString('Category page fixture: Article 03', $firstPage->body);
        self::assertStringContainsString('Просмотры: 140', $firstPage->body);
        self::assertStringContainsString('Дата публикации: 2026-03-14 10:00:00', $firstPage->body);
        self::assertStringNotContainsString('Category page fixture: Article 02', $firstPage->body);
        self::assertStringNotContainsString('Category page fixture: Inactive article', $firstPage->body);
        self::assertSame(12, substr_count($firstPage->body, 'class="article-card"'));
        self::assertStringContainsString('Страница 1 из 2', $firstPage->body);

        $secondPage = $this->dispatch(
            '/categories/' . $categoryId . '?sort=date&direction=desc&page=2',
            ['sort' => 'date', 'direction' => 'desc', 'page' => '2'],
        );
        self::assertSame(200, $secondPage->statusCode);
        self::assertStringContainsString('Category page fixture: Article 02', $secondPage->body);
        self::assertStringContainsString('Category page fixture: Article 01', $secondPage->body);
        self::assertSame(2, substr_count($secondPage->body, 'class="article-card"'));
        self::assertStringContainsString(
            '/categories/' . $categoryId . '?sort=date&amp;direction=desc&amp;page=1',
            $secondPage->body,
        );
    }

    public function testCategoryPageSupportsBothSortModesAndDirections(): void
    {
        $categoryId = $this->createCategoryFixtures();
        $route = '/categories/' . $categoryId;

        $viewsAscending = $this->dispatch(
            $route . '?sort=views&direction=asc',
            ['sort' => 'views', 'direction' => 'asc'],
        );
        $viewsDescending = $this->dispatch(
            $route . '?sort=views&direction=desc',
            ['sort' => 'views', 'direction' => 'desc'],
        );
        $dateAscending = $this->dispatch(
            $route . '?sort=date&direction=asc',
            ['sort' => 'date', 'direction' => 'asc'],
        );

        self::assertStringContainsString('Category page fixture: Article 01', $viewsAscending->body);
        self::assertStringContainsString('Category page fixture: Article 14', $viewsDescending->body);
        self::assertStringContainsString('Category page fixture: Article 01', $dateAscending->body);
        self::assertStringContainsString('value="views" selected', $viewsAscending->body);
        self::assertStringContainsString('value="asc" selected', $viewsAscending->body);
    }

    public function testMissingAndInactiveCategoriesReturnNotFound(): void
    {
        $inactiveCategoryId = $this->insertCategory('Category page fixture: inactive', false, null);

        self::assertSame(404, $this->dispatch('/categories/999999999')->statusCode);
        self::assertSame(404, $this->dispatch('/categories/' . $inactiveCategoryId)->statusCode);
    }

    public function testSortTiesUseArticleIdInTheSelectedDirection(): void
    {
        $categoryId = $this->insertCategory('Category page fixture: tie handling', true, null);
        $firstId = $this->insertArticle(
            'Category page fixture: Tie first',
            true,
            50,
            '2026-03-10 10:00:00',
        );
        $secondId = $this->insertArticle(
            'Category page fixture: Tie second',
            true,
            50,
            '2026-03-10 10:00:00',
        );
        $this->linkArticle($firstId, $categoryId);
        $this->linkArticle($secondId, $categoryId);

        $descending = $this->dispatch(
            '/categories/' . $categoryId . '?sort=date&direction=desc',
            ['sort' => 'date', 'direction' => 'desc'],
        );
        $ascending = $this->dispatch(
            '/categories/' . $categoryId . '?sort=views&direction=asc',
            ['sort' => 'views', 'direction' => 'asc'],
        );

        $secondDescendingPosition = strpos($descending->body, 'Tie second');
        $firstDescendingPosition = strpos($descending->body, 'Tie first');
        $firstAscendingPosition = strpos($ascending->body, 'Tie first');
        $secondAscendingPosition = strpos($ascending->body, 'Tie second');
        self::assertIsInt($secondDescendingPosition);
        self::assertIsInt($firstDescendingPosition);
        self::assertIsInt($firstAscendingPosition);
        self::assertIsInt($secondAscendingPosition);
        self::assertLessThan($firstDescendingPosition, $secondDescendingPosition);
        self::assertLessThan($secondAscendingPosition, $firstAscendingPosition);
    }

    /**
     * @param array<string, string> $queryParams
     */
    private function dispatch(string $uri, array $queryParams = []): \App\Core\Response
    {
        $compositionRoot = new CompositionRoot(dirname(__DIR__, 2));
        $router = $compositionRoot->createRouter(new ErrorHandler(new NullLogger(), false));

        return $router->dispatch(new Request('GET', $uri, $queryParams));
    }

    private function createCategoryFixtures(): int
    {
        $categoryId = $this->insertCategory(
            'Category page fixture: <Science & nature>',
            true,
            'A description with <markup> & details',
        );

        for ($number = 1; $number <= 14; $number++) {
            $paddedNumber = str_pad((string) $number, 2, '0', STR_PAD_LEFT);
            $articleId = $this->insertArticle(
                'Category page fixture: Article ' . $paddedNumber,
                true,
                $number * 10,
                sprintf('2026-03-%02d 10:00:00', $number),
            );
            $this->linkArticle($articleId, $categoryId);
        }

        $inactiveArticleId = $this->insertArticle(
            'Category page fixture: Inactive article',
            false,
            9999,
            '2026-03-31 10:00:00',
        );
        $this->linkArticle($inactiveArticleId, $categoryId);

        return $categoryId;
    }

    private function insertCategory(string $name, bool $isActive, ?string $description): int
    {
        $statement = $this->connection->prepare(
            'INSERT INTO categories (name, description, is_active, created_at, updated_at) '
            . 'VALUES (:name, :description, :is_active, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)',
        );
        $statement->execute([
            'name' => $name,
            'description' => $description,
            'is_active' => (int) $isActive,
        ]);

        return (int) $this->connection->lastInsertId();
    }

    private function insertArticle(string $title, bool $isActive, int $views, string $createdAt): int
    {
        $statement = $this->connection->prepare(
            'INSERT INTO articles '
            . '(title, description, body, image_url, views, is_active, created_at, updated_at) '
            . 'VALUES (:title, NULL, :body, :image_url, :views, :is_active, :created_at, :updated_at)',
        );
        $statement->execute([
            'title' => $title,
            'body' => 'Category page integration fixture body.',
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

    private function removeFixtures(): void
    {
        $this->connection->exec(
            "DELETE FROM article_categories WHERE article_id IN "
            . "(SELECT id FROM articles WHERE title LIKE 'Category page fixture: %') OR category_id IN "
            . "(SELECT id FROM categories WHERE name LIKE 'Category page fixture: %')",
        );
        $this->connection->exec("DELETE FROM articles WHERE title LIKE 'Category page fixture: %'");
        $this->connection->exec("DELETE FROM categories WHERE name LIKE 'Category page fixture: %'");
    }
}
