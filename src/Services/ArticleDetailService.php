<?php

declare(strict_types=1);

namespace App\Services;

use App\DTO\ArticleDetail;
use App\Repositories\ArticleDetailRepository;

final readonly class ArticleDetailService
{
    public function __construct(private ArticleDetailRepository $articleDetailRepository)
    {
    }

    public function openActiveArticle(int $articleId): ?ArticleDetail
    {
        $article = $this->articleDetailRepository->findActiveArticle($articleId);

        if ($article === null) {
            return null;
        }

        $views = $this->articleDetailRepository->incrementViewCount($articleId);

        return $views === null ? null : $article->withViews($views);
    }
}
