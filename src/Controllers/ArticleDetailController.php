<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\ErrorHandler;
use App\Core\Request;
use App\Core\Response;
use App\Core\TemplateRenderer;
use App\Services\ArticleDetailService;

final readonly class ArticleDetailController
{
    public function __construct(
        private ArticleDetailService $articleDetailService,
        private TemplateRenderer $templateRenderer,
        private ErrorHandler $errorHandler,
    ) {
    }

    public function __invoke(Request $request): Response
    {
        $articleId = filter_var(
            $request->routeParams['articleId'] ?? '',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]],
        );

        if (!is_int($articleId)) {
            return $this->errorHandler->notFound();
        }

        $article = $this->articleDetailService->openActiveArticle($articleId);

        if ($article === null) {
            return $this->errorHandler->notFound();
        }

        return new Response(
            body: $request->method === 'HEAD'
                ? ''
                : $this->templateRenderer->render('pages/article.tpl', [
                    'article' => $article,
                ]),
            headers: ['Content-Type' => 'text/html; charset=utf-8'],
        );
    }
}
