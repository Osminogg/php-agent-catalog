<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\TemplateRenderer;
use App\Services\HomePageService;

final readonly class HomePageController
{
    public function __construct(
        private HomePageService $homePageService,
        private TemplateRenderer $templateRenderer,
    ) {
    }

    public function __invoke(Request $request): Response
    {
        return new Response(
            body: $request->method === 'HEAD'
                ? ''
                : $this->templateRenderer->render('pages/home.tpl', [
                    'categories' => $this->homePageService->getCategoriesWithLatestActiveArticles(),
                ]),
            headers: ['Content-Type' => 'text/html; charset=utf-8'],
        );
    }
}
