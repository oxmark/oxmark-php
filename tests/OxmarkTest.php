<?php

declare(strict_types=1);

namespace Oxmark\Tests;

use Oxmark\Oxmark;
use PHPUnit\Framework\TestCase;

final class OxmarkTest extends TestCase
{
    public function testRendersMarkdownHeading(): void
    {
        self::assertStringContainsString('<h1 id="oxmark">Oxmark</h1>', Oxmark::toHtml('# Oxmark'));
    }

    public function testRendersMermaidAsInlineSvg(): void
    {
        $html = Oxmark::toHtml("```mermaid\nflowchart LR\n  A[Start] --> B[Finish]\n```");

        self::assertStringContainsString('<div class="mermaid"', $html);
        self::assertStringContainsString('<svg ', $html);
    }

    public function testHighlightsAnUnlabeledFenceWithTheSuppliedGrammar(): void
    {
        $grammar = <<<'JSON'
{"name":"demo","scopeName":"source.demo","patterns":[{"match":"wake","name":"keyword.control.demo"}]}
JSON;
        $catalog = ['demo' => ['sha256' => hash('sha256', $grammar), 'detect' => '^wake$']];

        $html = Oxmark::toHtml("```\nwake\n```", $catalog, static fn (string $name): string => $grammar, autoDetect: true);

        self::assertStringContainsString('class="shiki ', $html);
        self::assertStringContainsString('>wake</span>', $html);
    }
}
