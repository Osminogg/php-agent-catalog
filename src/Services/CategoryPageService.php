<?php

declare(strict_types=1);

namespace App\Services;

use App\DTO\CategoryPage;
use App\Repositories\CategoryPageRepository;

final readonly class CategoryPageService
{
    public function __construct(private CategoryPageRepository $categoryPageRepository)
    {
    }

    public function getCategoryPage(int $categoryId, ?string $sort, ?string $direction, int $page): ?CategoryPage
    {
        $sortMode = in_array($sort, ['views', 'date'], true) ? $sort : 'date';
        $sortDirection = in_array($direction, ['asc', 'desc'], true) ? $direction : 'desc';

        return $this->categoryPageRepository->findActiveCategoryPage(
            categoryId: $categoryId,
            sort: $sortMode,
            direction: $sortDirection,
            requestedPage: $page,
        );
    }
}
