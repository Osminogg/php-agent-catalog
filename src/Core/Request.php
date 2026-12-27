<?php

declare(strict_types=1);

namespace App\Core;

final readonly class Request
{
    /**
     * @param array<string, mixed> $queryParams
     * @param array<string, mixed> $parsedBody
     * @param array<string, string> $routeParams
     */
    public function __construct(
        public string $method,
        public string $uri,
        public array $queryParams = [],
        public array $parsedBody = [],
        public array $routeParams = [],
    ) {
    }

    public static function fromGlobals(): self
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = $_SERVER['REQUEST_URI'] ?? '/';

        return new self(
            method: is_string($method) ? strtoupper($method) : 'GET',
            uri: is_string($uri) ? $uri : '/',
            queryParams: $_GET,
            parsedBody: $_POST,
        );
    }

    /**
     * @param array<string, string> $routeParams
     */
    public function withRouteParams(array $routeParams): self
    {
        return new self($this->method, $this->uri, $this->queryParams, $this->parsedBody, $routeParams);
    }
}
