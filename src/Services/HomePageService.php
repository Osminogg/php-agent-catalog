<?php

declare(strict_types=1);

namespace App\Services;

use App\DTO\HomeCategory;
use App\Repositories\HomePageRepository;

final readonly class HomePageService
{
    public function __construct(private HomePageRepository $homePageRepository)
    {
    }

    /**
     * @return list<HomeCategory>
     */
    public function getCategoriesWithLatestActiveArticles(): array
    {
        return $this->homePageRepository->findActiveCategoriesWithLatestArticles();
    }
}
