<?php

declare(strict_types=1);

namespace Oxmark;

/** The HTML conventions of the output. */
enum HtmlStyle: string
{
    case Comark = 'comark';
    case CommonMark = 'commonmark';
}
