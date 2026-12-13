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
    /** `// [!code word:name]`: the word wrapped in `highlighted-word`. */
    case NotationHighlightWord = 'notation-highlight-word';
    /** `// [!code focus]`: `focused` lines. */
    case NotationFocus = 'notation-focus';
    /** `// [!code error]`, `warning` and `info`: `highlighted error`... lines. */
    case NotationErrorLevel = 'notation-error-level';
    /** `{1,3-5}` in the rest of the fence's info string: `highlighted` lines. */
    case MetaHighlight = 'meta-highlight';
    /** `/name/` in the rest of the fence's info string: `highlighted-word` spans. */
    case MetaWordHighlight = 'meta-word-highlight';
    /** `space` and `tab` spans around whitespace. */
    case RenderWhitespace = 'render-whitespace';
    /** `indent` spans around each level of indentation. */
    case RenderIndentGuides = 'render-indent-guides';
    /** A `line-number` span at the start of each line. */
    case RenderLineNumber = 'render-line-number';
    /** Removes the comments. */
    case RemoveComments = 'remove-comments';
    /** Joins the lines. */
    case RemoveLineBreak = 'remove-line-break';
    /** Turns the escaped `[\!code` back into `[!code`. */
    case RemoveNotationEscape = 'remove-notation-escape';
    /**
     * `__shiki_` classes instead of inline styles; their rules are in
     * {@see RenderResult::$css}.
     */
    case StyleToClass = 'style-to-class';

    /**
     * The notation transformers, for every `// [!code ...]` comment.
     *
     * @return list<self>
     */
    public static function notations(): array
    {
        return [
            self::NotationDiff,
            self::NotationHighlight,
            self::NotationHighlightWord,
            self::NotationFocus,
            self::NotationErrorLevel,
        ];
    }
}
