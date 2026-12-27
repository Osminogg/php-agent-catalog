<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Core\CompositionRoot;
use PHPUnit\Framework\TestCase;

final class TemplateRendererTest extends TestCase
{
    public function testRenderedTemplateEscapesHtmlByDefault(): void
    {
        $renderer = (new CompositionRoot(dirname(__DIR__, 2)))->createTemplateRenderer();
        $output = $renderer->render('components/health.tpl', [
            'message' => '<script>alert(1)</script>',
        ]);

        self::assertSame("&lt;script&gt;alert(1)&lt;/script&gt;\n", $output);
    }
}
