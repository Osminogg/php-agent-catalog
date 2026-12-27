<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\ErrorHandler;
use App\Core\Request;
use App\Core\Response;
use App\Core\TemplateRenderer;
use App\Services\CategoryPageService;

final readonly class CategoryPageController
{
    public function __construct(
        private CategoryPageService $categoryPageService,
        private TemplateRenderer $templateRenderer,
        private ErrorHandler $errorHandler,
    ) {
    }

    public function __invoke(Request $request): Response
    {
        $categoryId = filter_var(
            $request->routeParams['categoryId'] ?? '',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]],
        );

        if (!is_int($categoryId)) {
            return $this->errorHandler->notFound();
        }

        $requestedPage = filter_var(
            $this->queryString($request, 'page') ?? '1',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]],
        );
        $categoryPage = $this->categoryPageService->getCategoryPage(
            categoryId: $categoryId,
            sort: $this->queryString($request, 'sort'),
            direction: $this->queryString($request, 'direction'),
            page: is_int($requestedPage) ? $requestedPage : 1,
        );

        if ($categoryPage === null) {
            return $this->errorHandler->notFound();
        }

        return new Response(
            body: $request->method === 'HEAD'
                ? ''
                : $this->templateRenderer->render('pages/category.tpl', [
                    'categoryPage' => $categoryPage,
                ]),
            headers: ['Content-Type' => 'text/html; charset=utf-8'],
        );
    }

    private function queryString(Request $request, string $key): ?string
    {
        $value = $request->queryParams[$key] ?? null;

        return is_string($value) ? $value : null;
    }
}
