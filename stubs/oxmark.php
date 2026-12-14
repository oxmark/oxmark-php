<?php

// Signatures of the ext-oxmark functions, for static analysis.

/**
 * @param array<string, array<string, mixed>>|null $catalog
 * @param (callable(string): string)|null $load_grammar
 */
function oxmark_to_html(string $markdown, ?array $catalog = null, ?callable $load_grammar = null, bool $auto_detect = false): string
{
}

/**
 * @param array<string, mixed>|null $options
 * @return array{html: string, frontmatter: ?string, headings: list<array{level: int, id: ?string, text: string}>, css: ?string}
 */
function oxmark_render(string $markdown, ?array $options = null): array
{
}
