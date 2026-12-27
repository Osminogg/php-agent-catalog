<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class ArticleDetail
{
    /**
     * @param list<ArticleCategory> $categories
     * @param list<HomeArticle> $relatedArticles
     */
    public function __construct(
        public int $id,
        public string $title,
        public ?string $description,
        public string $body,
        public ?string $imageUrl,
        public int $views,
        public string $publishedAt,
        public array $categories,
        public array $relatedArticles,
    ) {
    }

    public function withViews(int $views): self
    {
        return new self(
            id: $this->id,
            title: $this->title,
            description: $this->description,
            body: $this->body,
            imageUrl: $this->imageUrl,
            views: $views,
            publishedAt: $this->publishedAt,
            categories: $this->categories,
            relatedArticles: $this->relatedArticles,
        );
    }
}
