<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Core\CompositionRoot;
use App\Core\ErrorHandler;
use App\Core\Request;
use Psr\Log\NullLogger;
use PHPUnit\Framework\TestCase;

final class RouterTest extends TestCase
{
    public function testRouterResolvesHealthRoute(): void
    {
        $compositionRoot = new CompositionRoot(dirname(__DIR__, 2));
        $errorHandler = new ErrorHandler(new NullLogger(), false);
        $router = $compositionRoot->createRouter($errorHandler);
        $response = $router->dispatch(new Request('GET', '/health'));

        self::assertSame(200, $response->statusCode);
        self::assertSame("Application is running.\n", $response->body);
    }
}
