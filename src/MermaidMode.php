<?php

declare(strict_types=1);

namespace Oxmark;

/** How Mermaid fences are rendered. */
enum MermaidMode: string
{
    /** Inline SVG, rendered by the extension. */
    case Svg = 'svg';
    /** Comark's `<mermaid>` element, for a client-side renderer. */
    case Component = 'component';
    /** A plain code block. */
    case Off = 'off';
}
