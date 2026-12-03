<?php

declare(strict_types=1);

namespace Oxmark;

/** The set of syntax extensions a render starts from. */
enum Preset: string
{
    /** Comark's syntax: the default. */
    case Comark = 'comark';
    /** GitHub Flavored Markdown. */
    case Gfm = 'gfm';
    /** Plain CommonMark. */
    case CommonMark = 'commonmark';
}
