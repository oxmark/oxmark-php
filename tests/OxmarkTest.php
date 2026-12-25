<?php

declare(strict_types=1);

namespace Oxmark\Tests;

use Oxmark\Oxmark;
use Oxmark\RenderOptions;
use PHPUnit\Framework\TestCase;

final class OxmarkTest extends TestCase
{
    public function testRendersMarkdownHeading(): void
    {
        self::assertStringContainsString('<h1 id="oxmark">Oxmark</h1>', Oxmark::render('# Oxmark')->html);
    }

    public function testRendersMermaidAsInlineSvg(): void
    {
        $html = Oxmark::render("```mermaid\nflowchart LR\n  A[Start] --> B[Finish]\n```")->html;

        self::assertStringContainsString('<div class="mermaid"', $html);
        self::assertStringContainsString('<svg ', $html);
    }

    public function testHighlightsAnUnlabeledFenceWithTheSuppliedGrammar(): void
    {
        $grammar = <<<'JSON'
{"name":"demo","scopeName":"source.demo","patterns":[{"match":"wake","name":"keyword.control.demo"}]}
JSON;
        $catalog = ['demo' => ['sha256' => hash('sha256', $grammar), 'detect' => '^wake$']];

        $html = Oxmark::render("```\nwake\n```", new RenderOptions(catalog: $catalog, loadGrammar: static fn (string $name): string => $grammar, autoDetect: true))->html;

        self::assertStringContainsString('class="shiki ', $html);
        self::assertStringContainsString('>wake</span>', $html);
    }
}
