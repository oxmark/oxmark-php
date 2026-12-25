<?php

declare(strict_types=1);

namespace Oxmark\Tests;

use Oxmark\Heading;
use Oxmark\HtmlStyle;
use Oxmark\MermaidMode;
use Oxmark\Oxmark;
use Oxmark\Preset;
use Oxmark\RawHtml;
use Oxmark\RenderOptions;
use Oxmark\Renderer;
use Oxmark\Transformer;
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

    public function testAnnotatesCodeWithTransformers(): void
    {
        $code = "```ts\nconst a = 1 // [!code ++]\n// [!code focus]\nlet b // [!code error]\n```\n";

        self::assertStringContainsString('[!code ++]', Oxmark::render($code)->html);
        $html = Oxmark::render($code, new RenderOptions(transformers: Transformer::notations()))->html;
        self::assertStringNotContainsString('[!code', $html);
        self::assertStringContainsString('has-diff has-focused has-highlighted', $html);
        self::assertStringContainsString('<span class="line diff add"', $html);
        self::assertStringContainsString('<span class="line focused highlighted error"', $html);
        $diff = Oxmark::render($code, new RenderOptions(transformers: [Transformer::NotationDiff]))->html;
        self::assertStringContainsString('[!code focus]', $diff);
    }

    public function testRendersTheOtherTransformers(): void
    {
        $code = "```ts\nconst a = 1 // [!code word:a]\nconst b = 2\n```\n";

        $page = Oxmark::render($code, new RenderOptions(transformers: [Transformer::NotationHighlightWord, Transformer::RenderLineNumber]));
        self::assertStringContainsString('class="highlighted-word">a</span>', $page->html);
        self::assertStringContainsString('<span class="line-number">2</span>', $page->html);
        self::assertNull($page->css);

        $page = Oxmark::render($code, new RenderOptions(transformers: [Transformer::StyleToClass]));
        self::assertStringNotContainsString('style="', $page->html);
        self::assertSame(1, preg_match('/<span class="(__shiki_\w+)">const/', $page->html, $match));
        self::assertStringContainsString(".{$match[1]}{color:#D73A49;--shiki-dark:#F97583}", (string) $page->css);
    }

    public function testRejectsInvalidTransformers(): void
    {
        $this->expectException(\ValueError::class);
        new RenderOptions(transformers: ['notation-diff']);
    }

    public function testSendsTransformerNames(): void
    {
        $options = new RenderOptions(transformers: [Transformer::NotationFocus, Transformer::MetaHighlight]);

        self::assertSame(['notation-focus', 'meta-highlight'], $options->toArray()['transformers']);
        self::assertArrayNotHasKey('transformers', (new RenderOptions())->toArray());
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

    public function testHighlightOffAlsoTurnsOffTheCatalog(): void
    {
        $grammar = '{"name":"demo","scopeName":"source.demo","patterns":[{"match":"wake","name":"keyword.control.demo"}]}';
        $catalog = ['demo' => ['sha256' => hash('sha256', $grammar)]];
        $loader = static fn (string $name): string => $grammar;
        $code = "```demo\nwake\n```\n";

        self::assertStringContainsString('class="shiki', Oxmark::render($code, new RenderOptions(catalog: $catalog, loadGrammar: $loader))->html);
        $options = new RenderOptions(highlight: false, catalog: $catalog, loadGrammar: $loader, autoDetect: true);
        self::assertArrayNotHasKey('catalog', $options->toArray());
        self::assertStringNotContainsString('shiki', Oxmark::render($code, $options)->html);
    }

    public function testRejectsAutoDetectWithoutACatalog(): void
    {
        $this->expectException(\ValueError::class);
        new RenderOptions(autoDetect: true);
    }

    public function testTheExtensionAcceptsEveryOption(): void
    {
        $grammar = '{"name":"demo","scopeName":"source.demo","patterns":[]}';
        $options = new RenderOptions(
            preset: Preset::Gfm,
            tables: true,
            strikethrough: true,
            tasklists: true,
            autolinks: true,
            headingIds: true,
            nestedHeadingIds: true,
            footnotes: true,
            components: true,
            attributes: true,
            frontmatter: true,
            alerts: true,
            html: true,
            style: HtmlStyle::CommonMark,
            rawHtml: RawHtml::Omit,
            sanitize: false,
            dangerousUrls: true,
            tagfilter: false,
            unwrap: false,
            mermaid: MermaidMode::Off,
            idPrefix: 'doc',
            highlight: true,
            catalog: ['demo' => ['sha256' => hash('sha256', $grammar)]],
            loadGrammar: static fn (string $name): string => $grammar,
            autoDetect: true,
            transformers: [Transformer::NotationDiff],
        );

        self::assertCount(26, $options->toArray());
        self::assertStringContainsString('<h1', Oxmark::render('# x', $options)->html);
    }

    public function testSendsEachOptionUnderItsOwnKey(): void
    {
        $defaults = [
            'preset' => 'comark',
            'style' => 'comark',
            'raw_html' => 'escape',
            'sanitize' => true,
            'dangerous_urls' => false,
            'tagfilter' => true,
            'unwrap' => true,
            'mermaid' => 'svg',
            'highlight' => true,
            'auto_detect' => false,
        ];
        self::assertSame($defaults, (new RenderOptions())->toArray());

        // One option at a time, so that two swapped options cannot hide.
        $changes = [
            [new RenderOptions(preset: Preset::Gfm), ['preset' => 'gfm']],
            [new RenderOptions(style: HtmlStyle::CommonMark), ['style' => 'commonmark']],
            [new RenderOptions(rawHtml: RawHtml::Omit), ['raw_html' => 'omit']],
            [new RenderOptions(sanitize: false), ['sanitize' => false]],
            [new RenderOptions(dangerousUrls: true), ['dangerous_urls' => true]],
            [new RenderOptions(tagfilter: false), ['tagfilter' => false]],
            [new RenderOptions(unwrap: false), ['unwrap' => false]],
            [new RenderOptions(mermaid: MermaidMode::Off), ['mermaid' => 'off']],
            [new RenderOptions(highlight: false), ['highlight' => false]],
            [new RenderOptions(idPrefix: 'doc'), ['id_prefix' => 'doc']],
            [new RenderOptions(tables: false), ['tables' => false]],
            [new RenderOptions(strikethrough: false), ['strikethrough' => false]],
            [new RenderOptions(tasklists: false), ['tasklists' => false]],
            [new RenderOptions(autolinks: false), ['autolinks' => false]],
            [new RenderOptions(headingIds: false), ['heading_ids' => false]],
            [new RenderOptions(nestedHeadingIds: false), ['nested_heading_ids' => false]],
            [new RenderOptions(footnotes: false), ['footnotes' => false]],
            [new RenderOptions(components: false), ['components' => false]],
            [new RenderOptions(attributes: false), ['attributes' => false]],
            [new RenderOptions(frontmatter: false), ['frontmatter' => false]],
            [new RenderOptions(alerts: false), ['alerts' => false]],
            [new RenderOptions(html: false), ['html' => false]],
        ];
        foreach ($changes as [$options, $change]) {
            self::assertSame([...$defaults, ...$change], $options->toArray());
        }
    }

    public function testDefaultsAreSafeForUntrustedMarkdown(): void
    {
        $html = Oxmark::render("[link](javascript:alert)\n\n<b onclick=\"alert()\">bold</b>\n\n<script>alert()</script>\n")->html;

        self::assertStringNotContainsString('javascript:', $html);
        self::assertStringNotContainsString('onclick', $html);
        self::assertStringNotContainsString('<script', $html);
    }

    public function testRawHtmlModes(): void
    {
        $render = static fn (RawHtml $mode): string => Oxmark::render('a <b>x</b>', new RenderOptions(html: false, rawHtml: $mode))->html;

        self::assertStringContainsString('&lt;b&gt;', $render(RawHtml::Escape));
        self::assertStringNotContainsString('b>', $render(RawHtml::Omit));
        self::assertStringContainsString('<b>x</b>', $render(RawHtml::Allow));
    }

    public function testTheExtensionKnowsEveryEnumCase(): void
    {
        $options = [
            ...array_map(static fn (Preset $case) => new RenderOptions(preset: $case), Preset::cases()),
            ...array_map(static fn (HtmlStyle $case) => new RenderOptions(style: $case), HtmlStyle::cases()),
            ...array_map(static fn (MermaidMode $case) => new RenderOptions(mermaid: $case), MermaidMode::cases()),
            ...array_map(static fn (Transformer $case) => new RenderOptions(transformers: [$case]), Transformer::cases()),
        ];
        foreach ($options as $option) {
            // An unknown name is a ValueError.
            self::assertStringContainsString('<h1', Oxmark::render('# x', $option)->html);
        }
    }

    public function testFrontmatterThatIsNotAMapping(): void
    {
        self::assertSame([], Oxmark::render("---\ntext\n---\n")->frontmatter());
    }
}
