<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Core\Response;
use PHPUnit\Framework\TestCase;

final class ResponseTest extends TestCase
{
    public function testResponseSendsItsBodyAndStatusCode(): void
    {
        $response = new Response(
            body: 'Created',
            statusCode: 201,
            headers: ['Content-Type' => 'text/plain; charset=utf-8'],
        );

        ob_start();
        $response->send();
        $body = ob_get_clean();
        $statusCode = http_response_code();
        http_response_code(200);

        self::assertSame('Created', $body);
        self::assertSame(201, $statusCode);
    }
}
