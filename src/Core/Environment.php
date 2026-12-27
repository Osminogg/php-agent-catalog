<?php

declare(strict_types=1);

namespace App\Core;

use Dotenv\Dotenv;
use InvalidArgumentException;

final class Environment
{
    public static function load(string $directory): void
    {
        Dotenv::createImmutable($directory)->safeLoad();
    }

    public static function getString(string $name, ?string $default = null): string
    {
        $value = $_ENV[$name] ?? $_SERVER[$name] ?? getenv($name);

        if ($value === false) {
            if ($default !== null) {
                return $default;
            }

            throw new InvalidArgumentException(sprintf('Environment variable "%s" is required.', $name));
        }

        if (!is_string($value)) {
            throw new InvalidArgumentException(sprintf('Environment variable "%s" must be a string.', $name));
        }

        return $value;
    }
}
