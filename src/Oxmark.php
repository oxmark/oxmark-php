<?php

declare(strict_types=1);

namespace Oxmark;

final class Oxmark
{
    /** Renders Markdown with {@see Renderer}. */
    public static function render(string $markdown, RenderOptions $options = new RenderOptions()): RenderResult
    {
        return (new Renderer($options))->render($markdown);
    }
}
