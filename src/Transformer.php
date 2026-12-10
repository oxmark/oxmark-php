<?php

declare(strict_types=1);

namespace Oxmark;

/**
 * A Shiki line transformer of `@shikijs/transformers`, applied to highlighted
 * code blocks (see {@see RenderOptions::$transformers}).
 */
enum Transformer: string
{
    /** `// [!code ++]` and `// [!code --]`: `diff add` and `diff remove` lines. */
    case NotationDiff = 'notation-diff';
    /** `// [!code highlight]` or `// [!code hl:3]`: `highlighted` lines. */
    case NotationHighlight = 'notation-highlight';
    /** `// [!code focus]`: `focused` lines. */
    case NotationFocus = 'notation-focus';
    /** `// [!code error]`, `warning` and `info`: `highlighted error`... lines. */
    case NotationErrorLevel = 'notation-error-level';
    /** `{1,3-5}` in the rest of the fence's info string: `highlighted` lines. */
    case MetaHighlight = 'meta-highlight';

    /**
     * The four notation transformers, for every `// [!code ...]` comment.
     *
     * @return list<self>
     */
    public static function notations(): array
    {
        return [self::NotationDiff, self::NotationHighlight, self::NotationFocus, self::NotationErrorLevel];
    }
}
