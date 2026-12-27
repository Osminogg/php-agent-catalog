<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Core\HtmlEscaper;
use PHPUnit\Framework\TestCase;

final class HtmlEscaperTest extends TestCase
{
    public function testEscapeEncodesHtmlSpecialCharacters(): void
    {
        self::assertSame(
            '&lt;script&gt;&quot;hello&quot; &amp; &#039;world&#039;&lt;/script&gt;',
            HtmlEscaper::escape('<script>"hello" & \'world\'</script>'),
        );
    }

    public function testEscapeSubstitutesInvalidUtf8(): void
    {
        self::assertSame('�', HtmlEscaper::escape("\xB1"));
    }
}
