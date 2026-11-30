<?php

declare(strict_types=1);

namespace Oxmark;

final class Oxmark
{
    public static function toHtml(
        string $markdown,
        ?array $catalog = null,
        ?callable $loadGrammar = null,
        bool $autoDetect = false,
    ): string {
        return \oxmark_to_html($markdown, $catalog, $loadGrammar, $autoDetect);
    }
}
