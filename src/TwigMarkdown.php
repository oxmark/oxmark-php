<?php

declare(strict_types=1);

namespace Oxmark;

use Twig\Extra\Markdown\MarkdownInterface;

/**
 * Makes Twig's `markdown_to_html` filter render with {@see Renderer}. Needs
 * the optional package twig/markdown-extra.
 */
final readonly class TwigMarkdown implements MarkdownInterface
{
    public function __construct(private Renderer $renderer = new Renderer())
    {
    }

    public function convert(string $body): string
    {
        return $this->renderer->render($body)->html;
    }
}
