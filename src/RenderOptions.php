<?php

declare(strict_types=1);

namespace Oxmark;

/**
 * Options of {@see Renderer}. Every argument is optional: the defaults render
 * Comark with safe HTML, inline Mermaid SVG and highlighting from the grammars
 * embedded in the extension. A null syntax flag keeps the preset's choice.
 */
final readonly class RenderOptions
{
    /**
     * @param array<string, array<string, mixed>>|null $catalog Your own grammars, replacing the embedded ones (see the extension's README)
     * @param (\Closure(string): string)|null $loadGrammar Returns the Shiki registration JSON of a catalog grammar
     */
    public function __construct(
        public Preset $preset = Preset::Comark,
        public ?bool $tables = null,
        public ?bool $strikethrough = null,
        public ?bool $tasklists = null,
        public ?bool $autolinks = null,
        public ?bool $headingIds = null,
        public ?bool $nestedHeadingIds = null,
        public ?bool $footnotes = null,
        public ?bool $components = null,
        public ?bool $attributes = null,
        public ?bool $frontmatter = null,
        public ?bool $alerts = null,
        public ?bool $html = null,
        public HtmlStyle $style = HtmlStyle::Comark,
        public RawHtml $rawHtml = RawHtml::Escape,
        public bool $sanitize = true,
        public bool $dangerousUrls = false,
        public bool $tagfilter = true,
        public bool $unwrap = true,
        public MermaidMode $mermaid = MermaidMode::Svg,
        /** Prefix of the Mermaid SVG ids; derived from the Markdown when null. */
        public ?string $idPrefix = null,
        public bool $highlight = true,
        public ?array $catalog = null,
        public ?\Closure $loadGrammar = null,
        public bool $autoDetect = false,
    ) {
        if (($catalog === null) !== ($loadGrammar === null)) {
            throw new \ValueError('Pass both catalog and loadGrammar to use your own grammars');
        }
    }

    /**
     * The `$options` array of the extension's `oxmark_render()`.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $options = [
            'preset' => $this->preset->value,
            'style' => $this->style->value,
            'raw_html' => $this->rawHtml->value,
            'sanitize' => $this->sanitize,
            'dangerous_urls' => $this->dangerousUrls,
            'tagfilter' => $this->tagfilter,
            'unwrap' => $this->unwrap,
            'mermaid' => $this->mermaid->value,
            'highlight' => $this->highlight,
            'auto_detect' => $this->autoDetect,
        ];
        $syntax = [
            'tables' => $this->tables,
            'strikethrough' => $this->strikethrough,
            'tasklists' => $this->tasklists,
            'autolinks' => $this->autolinks,
            'heading_ids' => $this->headingIds,
            'nested_heading_ids' => $this->nestedHeadingIds,
            'footnotes' => $this->footnotes,
            'components' => $this->components,
            'attributes' => $this->attributes,
            'frontmatter' => $this->frontmatter,
            'alerts' => $this->alerts,
            'html' => $this->html,
        ];
        foreach ($syntax as $key => $value) {
            if ($value !== null) {
                $options[$key] = $value;
            }
        }
        if ($this->idPrefix !== null) {
            $options['id_prefix'] = $this->idPrefix;
        }
        if ($this->catalog !== null) {
            $options['catalog'] = $this->catalog;
            $options['load_grammar'] = $this->loadGrammar;
        }

        return $options;
    }
}
