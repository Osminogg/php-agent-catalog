<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class CategoryArticle
{
    public function __construct(
        public int $id,
        public string $title,
        public ?string $description,
        public ?string $imageUrl,
        public int $views,
        public string $publishedAt,
    ) {
    }
}
