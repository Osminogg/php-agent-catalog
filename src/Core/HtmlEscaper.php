<?php

declare(strict_types=1);

namespace App\Core;

use Stringable;

final class HtmlEscaper
{
    public static function escape(string|int|float|bool|null|Stringable $value): string
    {
        return htmlspecialchars(
            (string) $value,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8',
        );
    }
}
