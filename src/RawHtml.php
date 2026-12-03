<?php

declare(strict_types=1);

namespace Oxmark;

/** What happens to raw HTML in the Markdown when the `html` extension is off. */
enum RawHtml: string
{
    case Escape = 'escape';
    case Omit = 'omit';
    /** Keeps it as is: only for trusted Markdown. */
    case Allow = 'allow';
}
