<?php

declare(strict_types=1);

namespace Oxmark;

/** A top-level heading of a rendered document. */
final readonly class Heading
{
    public function __construct(
        /** 1 to 6. */
        public int $level,
        /** The `id` attribute of the heading, if it has one. */
        public ?string $id,
        /** The heading as plain text. */
        public string $text,
    ) {
    }
}
