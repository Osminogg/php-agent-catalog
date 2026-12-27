<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\TemplateRenderer;

final class HealthController
{
    public function __construct(private readonly TemplateRenderer $templateRenderer)
    {
    }

    public function __invoke(Request $request): Response
    {
        return new Response(
            body: $request->method === 'HEAD'
                ? ''
                : $this->templateRenderer->render('components/health.tpl', [
                    'message' => 'Application is running.',
                ]),
            headers: ['Content-Type' => 'text/plain; charset=utf-8'],
        );
    }
}
