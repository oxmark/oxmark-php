<?php

declare(strict_types=1);

namespace Oxmark;

/** A rendered document: its HTML and the data a page needs around it. */
final readonly class RenderResult
{
    /**
     * @param list<Heading> $headings
     */
    public function __construct(
        public string $html,
        /** The YAML front matter as JSON, or null when the document has none. */
        public ?string $frontmatterJson,
        /** The top-level headings, in document order, for a table of contents. */
        public array $headings,
        /**
         * The stylesheet of {@see Transformer::StyleToClass}'s classes, or
         * null when that transformer is off.
         */
        public ?string $css = null,
    ) {
    }

    /**
     * The front matter as an array: empty when the document has none or when
     * it is not a mapping.
     *
     * @return array<mixed>
     */
    public function frontmatter(): array
    {
        if ($this->frontmatterJson === null) {
            return [];
        }
        $data = json_decode($this->frontmatterJson, true, 512, JSON_THROW_ON_ERROR);

        return is_array($data) ? $data : [];
    }
}
