<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class HomeCategory
{
    /**
     * @param list<HomeArticle> $articles
     */
    public function __construct(
        public int $id,
        public string $name,
        public array $articles,
    ) {
    }
}
