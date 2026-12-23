<?php

declare(strict_types=1);

namespace Oxmark\Tests;

use Oxmark\RenderOptions;
use Oxmark\Renderer;
use Oxmark\TwigMarkdown;
use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Extra\Markdown\MarkdownExtension;
use Twig\Extra\Markdown\MarkdownRuntime;
use Twig\Loader\ArrayLoader;
use Twig\RuntimeLoader\FactoryRuntimeLoader;

final class TwigMarkdownTest extends TestCase
{
    public function testRendersTheMarkdownToHtmlFilter(): void
    {
        $html = $this->renderTemplate('{{ body|markdown_to_html }}', new TwigMarkdown());

        self::assertStringContainsString('<h1 id="title">Title</h1>', $html);
        self::assertStringContainsString('class="shiki', $html);
        self::assertStringNotContainsString('<script', $html);
    }

    public function testUsesTheOptionsOfTheRenderer(): void
    {
        $markdown = new TwigMarkdown(new Renderer(new RenderOptions(headingIds: false, highlight: false)));
        $html = $this->renderTemplate('{{ body|markdown_to_html }}', $markdown);

        self::assertStringContainsString('<h1>Title</h1>', $html);
        self::assertStringNotContainsString('shiki', $html);
    }

    private function renderTemplate(string $template, TwigMarkdown $markdown): string
    {
        $twig = new Environment(new ArrayLoader(['page' => $template]));
        $twig->addExtension(new MarkdownExtension());
        $twig->addRuntimeLoader(new FactoryRuntimeLoader([
            MarkdownRuntime::class => static fn (): MarkdownRuntime => new MarkdownRuntime($markdown),
        ]));

        return $twig->render('page', ['body' => "# Title\n\n<script>alert(1)</script>\n\n```php\n<?php echo 1;\n```\n"]);
    }
}
