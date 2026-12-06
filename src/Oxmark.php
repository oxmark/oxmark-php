<?php

declare(strict_types=1);

namespace Oxmark;

final class Oxmark
{
    /**
     * Renders Markdown with the extension's defaults. Highlighting needs a
     * catalog and a loader here; {@see Renderer} highlights out of the box.
     *
     * @param array<string, array<string, mixed>>|null $catalog
     * @param (callable(string): string)|null $loadGrammar
     */
    public static function toHtml(
        string $markdown,
        ?array $catalog = null,
        ?callable $loadGrammar = null,
        bool $autoDetect = false,
    ): string {
        return \oxmark_to_html($markdown, $catalog, $loadGrammar, $autoDetect);
    }

    /** Renders Markdown with {@see Renderer}. */
    public static function render(string $markdown, RenderOptions $options = new RenderOptions()): RenderResult
    {
        return (new Renderer($options))->render($markdown);
    }
}
