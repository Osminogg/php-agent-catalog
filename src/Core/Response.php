<?php

declare(strict_types=1);

namespace App\Core;

use InvalidArgumentException;

final readonly class Response
{
    /**
     * @param array<string, string> $headers
     */
    public function __construct(
        public string $body = '',
        public int $statusCode = 200,
        public array $headers = [],
    ) {
        if ($this->statusCode < 100 || $this->statusCode > 599) {
            throw new InvalidArgumentException('HTTP status code must be between 100 and 599.');
        }

        foreach ($this->headers as $name => $value) {
            if (preg_match('/[\r\n]/', $name . $value) === 1) {
                throw new InvalidArgumentException('HTTP headers must not contain line breaks.');
            }
        }
    }

    public function send(): void
    {
        http_response_code($this->statusCode);

        foreach ($this->headers as $name => $value) {
            header($name . ': ' . $value);
        }

        echo $this->body;
    }
}
