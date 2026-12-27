<?php

declare(strict_types=1);

namespace App\Core;

use InvalidArgumentException;
use Smarty\Smarty;

final readonly class TemplateRenderer
{
    public function __construct(private Smarty $smarty)
    {
    }

    /**
     * @param array<string, mixed> $variables
     */
    public function render(string $templateName, array $variables = []): string
    {
        if (preg_match('~\A[A-Za-z0-9_-]+(?:/[A-Za-z0-9_-]+)*\.tpl\z~', $templateName) !== 1) {
            throw new InvalidArgumentException('Template name contains invalid characters.');
        }

        return $this->smarty->createTemplate($templateName, $variables)->fetch();
    }
}
