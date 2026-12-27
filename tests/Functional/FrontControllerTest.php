<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use PHPUnit\Framework\TestCase;

final class FrontControllerTest extends TestCase
{
    public function testFrontControllerReturnsRunningMessage(): void
    {
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_SERVER['REQUEST_URI'] = '/health';

        ob_start();
        require dirname(__DIR__, 2) . '/public/index.php';
        $response = ob_get_clean();

        self::assertSame("Application is running.\n", $response);
    }
}
