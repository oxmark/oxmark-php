<?php

declare(strict_types=1);

namespace Oxmark;

/**
 * Renders Markdown to HTML with fixed options. A renderer holds no state
 * besides its options: build one and reuse it for every document.
 *
 * ```php
 * $renderer = new Renderer(new RenderOptions(footnotes: true));
 * $page = $renderer->render($markdown);
 * echo $page->html;
 * ```
 */
final readonly class Renderer
{
    /** @var array<string, mixed> */
    private array $options;

    public function __construct(RenderOptions $options = new RenderOptions())
    {
        if (!\function_exists('oxmark_render')) {
            throw new \LogicException('Oxmark\Renderer needs ext-oxmark 0.2 or later, with oxmark_render()');
        }
        $this->options = $options->toArray();
    }

    /**
     * @throws \ValueError when the Markdown is not valid UTF-8 or an option is invalid
     */
    public function render(string $markdown): RenderResult
    {
        $result = \oxmark_render($markdown, $this->options);
        $headings = [];
        foreach ($result['headings'] as $heading) {
            $headings[] = new Heading($heading['level'], $heading['id'], $heading['text']);
        }

        return new RenderResult($result['html'], $result['frontmatter'], $headings, $result['css']);
    }
}
