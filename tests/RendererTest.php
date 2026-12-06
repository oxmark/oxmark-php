<?php

declare(strict_types=1);

namespace Oxmark\Tests;

use Oxmark\Heading;
use Oxmark\MermaidMode;
use Oxmark\Oxmark;
use Oxmark\Preset;
use Oxmark\RenderOptions;
use Oxmark\Renderer;
use PHPUnit\Framework\TestCase;

final class RendererTest extends TestCase
{
    public function testReturnsHtmlFrontmatterAndHeadings(): void
    {
        $page = (new Renderer())->render("---\ntitle: Hello\ntags: [a, b]\n---\n\n# Title\n\n## Part *one*\n");

        self::assertStringContainsString('<h1 id="title">Title</h1>', $page->html);
        self::assertSame(['title' => 'Hello', 'tags' => ['a', 'b']], $page->frontmatter());
        self::assertEquals([new Heading(1, 'title', 'Title'), new Heading(2, 'part-one', 'Part one')], $page->headings);
    }

    public function testDocumentWithoutFrontmatter(): void
    {
        $page = Oxmark::render('Text');

        self::assertNull($page->frontmatterJson);
        self::assertSame([], $page->frontmatter());
    }

    public function testHighlightsWithTheEmbeddedGrammars(): void
    {
        $code = "```php\n<?php echo 1;\n```\n";

        self::assertStringContainsString('class="shiki', Oxmark::render($code)->html);
        self::assertStringNotContainsString('shiki', Oxmark::render($code, new RenderOptions(highlight: false))->html);
    }

    public function testAppliesSyntaxOptions(): void
    {
        $markdown = "Text[^1]\n\n[^1]: Note\n";

        self::assertStringNotContainsString('footnote', Oxmark::render($markdown)->html);
        self::assertStringContainsString('footnote', Oxmark::render($markdown, new RenderOptions(footnotes: true))->html);
        self::assertStringNotContainsString('<table', Oxmark::render("| a |\n| - |\n| b |\n", new RenderOptions(preset: Preset::CommonMark))->html);
    }

    public function testMermaidModes(): void
    {
        $diagram = "```mermaid\nflowchart LR\n  A --> B\n```\n";

        self::assertStringContainsString('id="post-1-0"', Oxmark::render($diagram, new RenderOptions(idPrefix: 'post-1'))->html);
        self::assertStringContainsString('<mermaid', Oxmark::render($diagram, new RenderOptions(mermaid: MermaidMode::Component))->html);
    }

    public function testRejectsACatalogWithoutALoader(): void
    {
        $this->expectException(\ValueError::class);
        new RenderOptions(catalog: []);
    }

    public function testRejectsAnInvalidIdPrefix(): void
    {
        $this->expectException(\ValueError::class);
        Oxmark::render('x', new RenderOptions(idPrefix: '"><b>'));
    }
}
