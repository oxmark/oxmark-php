<h1>
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="https://raw.githubusercontent.com/oxmark/oxmark-php/main/.github/assets/banner-dark.png">
    <img alt="oxmark" src="https://raw.githubusercontent.com/oxmark/oxmark-php/main/.github/assets/banner-light.png" width="100%">
  </picture>
</h1>

Markdown rendering for PHP with inline Mermaid diagrams and Shiki syntax highlighting, powered by the native [`oxmark`](https://github.com/oxmark/oxmark-php-ext) extension.

**Documentation:** [oxmark.cigalis.fr](https://oxmark.cigalis.fr/php/library), with migration guides from [league/commonmark](https://oxmark.cigalis.fr/migrate/league-commonmark) and [Parsedown](https://oxmark.cigalis.fr/migrate/parsedown).

## Performance

The rendering runs in the native extension. On 214 real-world READMEs
(899 KB), it renders GitHub Flavored Markdown **29 times faster than
league/commonmark** and **8 times faster than Parsedown**; on a short
document, 55 and 8 times faster. Extension 0.4.0, PHP 8.3 with OPcache and
the tracing JIT on for every engine, same machine, 2026-12-12:

| Input | oxmark, GFM preset | league/commonmark 2.10, GFM | Parsedown 1.8 |
| --- | ---: | ---: | ---: |
| 214 READMEs, 899 KB | 9.7 ms | 285 ms | 75 ms |
| Short document (143 bytes) ×1000 | 3.7 ms | 207 ms | 30 ms |

oxmark also highlights code and renders Mermaid diagrams, which neither
library does. The [extension's README](https://github.com/oxmark/oxmark-php-ext#performance)
has the full tables, the gains of oxlight 0.2.0 (×3.0 on highlighted code,
once the extension moves to it) and the scripts to rerun them.

## Installation

Install the extension first (see its [README](https://github.com/oxmark/oxmark-php-ext#readme)), check that `php --ri oxmark` lists it, then:

```sh
composer require oxmark/oxmark
```

## Usage

```php
use Oxmark\Oxmark;

$page = Oxmark::render($markdown);

echo $page->html;            // the HTML, sanitized
$page->frontmatter();        // the YAML front matter as an array
$page->headings;             // list<Oxmark\Heading>, for a table of contents
$page->css;                  // the stylesheet of Transformer::StyleToClass, or null
```

Code blocks are highlighted with the grammars embedded in the extension and the GitHub light and dark themes, and Mermaid fences become inline SVG. Rendering the same Markdown always gives the same HTML.

Pass options to change the syntax or the output. Build a `Renderer` once and reuse it:

```php
use Oxmark\{MermaidMode, Preset, RenderOptions, Renderer};

$renderer = new Renderer(new RenderOptions(
    preset: Preset::Gfm,
    footnotes: true,
    mermaid: MermaidMode::Component,
));
$page = $renderer->render($markdown);
```

| Option | Default |
| --- | --- |
| `preset`: `Preset::Comark`, `Gfm` or `CommonMark` | `Comark` |
| `tables`, `strikethrough`, `tasklists`, `autolinks`, `headingIds`, `nestedHeadingIds`, `footnotes`, `components`, `attributes`, `frontmatter`, `alerts`, `html`: turn one syntax extension on or off | from the preset |
| `style`: `HtmlStyle::Comark` or `CommonMark` | `Comark` |
| `rawHtml`: `RawHtml::Escape`, `Omit` or `Allow` | `Escape` |
| `sanitize`, `tagfilter`, `unwrap` | `true` |
| `dangerousUrls`: keep `javascript:` and similar URLs | `false` |
| `mermaid`: `MermaidMode::Svg`, `Component` or `Off` | `Svg` |
| `idPrefix`: prefix of the Mermaid SVG ids, when a document appears twice on a page | derived from the Markdown |
| `highlight`: highlight code blocks, with the embedded grammars or your catalog | `true` |
| `catalog`, `loadGrammar`, `autoDetect`: use your own grammars instead of the embedded ones; `autoDetect` needs a catalog | none |
| `transformers`: list of `Transformer` cases for code annotations, see below | `[]` |

Only turn off `sanitize`, or turn on `dangerousUrls` or `RawHtml::Allow`, for trusted Markdown. Invalid options and invalid UTF-8 throw `ValueError`.

### Code annotations

Shiki's notation comments annotate highlighted code blocks, as with `@shikijs/transformers` in Comark. They are off by default, as in Comark:

```php
use Oxmark\{RenderOptions, Renderer, Transformer};

$renderer = new Renderer(new RenderOptions(transformers: Transformer::notations()));
```

`Transformer::notations()` enables all the comment notations; pick cases to enable fewer:

| Case | Comment | Line classes |
| --- | --- | --- |
| `Transformer::NotationDiff` | `// [!code ++]`, `// [!code --]` | `diff add`, `diff remove` |
| `Transformer::NotationHighlight` | `// [!code highlight]`, `// [!code hl:3]` | `highlighted` |
| `Transformer::NotationFocus` | `// [!code focus]` | `focused` |
| `Transformer::NotationErrorLevel` | `// [!code error]`, `warning`, `info` | `highlighted error`... |
| `Transformer::NotationHighlightWord` | `// [!code word:name]` | `highlighted-word` around the word |
| `Transformer::MetaHighlight` | `{1,3-5}` in the rest of the info string, such as `lines={1,3}` | `highlighted` |
| `Transformer::MetaWordHighlight` | `/name/` in the rest of the info string | `highlighted-word` around the word |

The other transformers of `@shikijs/transformers` change the rendering itself:

| Case | Effect |
| --- | --- |
| `Transformer::RenderWhitespace` | `space` and `tab` spans around whitespace |
| `Transformer::RenderIndentGuides` | `indent` spans around each level of indentation |
| `Transformer::RenderLineNumber` | a `line-number` span at the start of each line |
| `Transformer::RemoveComments` | removes the comments |
| `Transformer::RemoveLineBreak` | joins the lines |
| `Transformer::RemoveNotationEscape` | turns `[\!code` back into `[!code` |
| `Transformer::StyleToClass` | `__shiki_` classes instead of inline styles, with their stylesheet in `$page->css` |

`StyleToClass` names each class after its style, so the names are stable. The extension remembers the classes for the life of the PHP process, so `$page->css` holds every class made so far, a superset of what the page needs.

The comments are removed, a line holding only a comment is dropped, and the `<pre>` gets `has-diff`, `has-highlighted` or `has-focused`. Style these classes as the [Shiki documentation](https://shiki.style/packages/transformers) shows. Inline code is not annotated.

`Oxmark::toHtml()` is the lower-level call of `ext-oxmark` 0.1: it returns only the HTML and highlights only with a catalog.

## Symfony, Twig and Laravel

`Oxmark\TwigMarkdown` makes Twig's [`markdown_to_html`](https://twig.symfony.com/doc/3.x/filters/markdown_to_html.html) filter render with Oxmark. It needs `twig/markdown-extra`, which this library does not install for you. In Symfony, with `twig/extra-bundle`, replace the default converter in `config/services.yaml`:

```yaml
services:
    twig.markdown.default:
        class: Oxmark\TwigMarkdown
```

Without Symfony, give it to Twig's runtime: `new MarkdownRuntime(new TwigMarkdown($renderer))`.

The filter returns only the HTML. `Transformer::StyleToClass` also needs the stylesheet in `$page->css`, so call `Renderer` directly to use it.

The documentation has complete guides for [Symfony](https://oxmark.cigalis.fr/php/symfony) and [Laravel](https://oxmark.cigalis.fr/php/laravel).

## Development

Use PHP 8.4 or 8.5 and Composer 2.8 or later on macOS or Linux. Build the extension from source ([instructions](https://github.com/oxmark/oxmark-php-ext#build-and-verify-from-source)), enable it in that PHP CLI, then run `composer install`.

- `composer lint` validates the manifest, checks PSR-12 formatting and runs PHPStan at level max. Options passed after `composer lint --` go to PHPStan.
- `composer test` runs PHPUnit.

---

Oxmark is maintained by [Cigalis](https://cigalis.fr).
