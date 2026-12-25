<?php

// Signature of the ext-oxmark function this library calls, for static analysis.

/**
 * @param array<string, mixed>|null $options
 * @return array{html: string, frontmatter: ?string, headings: list<array{level: int, id: ?string, text: string}>, css: ?string}
 */
function oxmark_render(string $markdown, ?array $options = null): array
{
}
