<?php

declare(strict_types=1);

namespace App\Core;

use InvalidArgumentException;
use PDO;

final readonly class PdoConnectionFactory
{
    public function __construct(
        private string $host,
        private string $database,
        private string $username,
        private string $password,
        private int $port = 3306,
    ) {
        if ($this->port < 1 || $this->port > 65535) {
            throw new InvalidArgumentException('Database port must be between 1 and 65535.');
        }

        if (preg_match('/^[A-Za-z0-9_.-]+$/', $this->host) !== 1) {
            throw new InvalidArgumentException('Database host contains invalid characters.');
        }

        if (preg_match('/^[A-Za-z0-9_]+$/', $this->database) !== 1) {
            throw new InvalidArgumentException('Database name contains invalid characters.');
        }
    }

    public function create(): PDO
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $this->host,
            $this->port,
            $this->database,
        );

        return new PDO($dsn, $this->username, $this->password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 5,
        ]);
    }
}
