<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class CategoryPage
{
    /**
     * @param list<CategoryArticle> $articles
     */
    public function __construct(
        public int $id,
        public string $name,
        public ?string $description,
        public array $articles,
        public int $currentPage,
        public int $totalPages,
        public int $totalArticles,
        public string $sort,
        public string $direction,
    ) {
    }
}
