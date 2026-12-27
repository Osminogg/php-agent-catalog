<?php

declare(strict_types=1);

namespace App\Core;

use Psr\Log\LoggerInterface;
use Throwable;

final readonly class ErrorHandler
{
    public function __construct(
        private LoggerInterface $logger,
        private bool $debug,
    ) {
    }

    public function badRequest(): Response
    {
        return $this->createResponse('Bad Request', 400);
    }

    public function notFound(): Response
    {
        return $this->createResponse('Not Found', 404);
    }

    /**
     * @param list<string> $allowedMethods
     */
    public function methodNotAllowed(array $allowedMethods): Response
    {
        return $this->createResponse(
            'Method Not Allowed',
            405,
            ['Allow' => implode(', ', $allowedMethods)],
        );
    }

    public function internalServerError(Throwable $exception): Response
    {
        $this->logger->error('Unhandled application exception.', [
            'exception' => $exception,
        ]);

        $body = $this->debug
            ? sprintf('Internal Server Error: %s: %s', $exception::class, $exception->getMessage())
            : 'Internal Server Error';

        return $this->createResponse($body, 500);
    }

    /**
     * @param array<string, string> $headers
     */
    private function createResponse(string $body, int $statusCode, array $headers = []): Response
    {
        return new Response(
            body: $body,
            statusCode: $statusCode,
            headers: ['Content-Type' => 'text/plain; charset=utf-8', ...$headers],
        );
    }
}
