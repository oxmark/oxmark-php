# Changelog

## [0.9.0](https://github.com/oxmark/oxmark-php/compare/v0.8.0...v0.9.0) (2027-01-02)


### Features

* **mermaid:** draw diagrams like Mermaid 13 with ext-oxmark 0.7 ([#30](https://github.com/oxmark/oxmark-php/issues/30)) ([4189f44](https://github.com/oxmark/oxmark-php/commit/4189f44a1c4cfe7f674f8ccdf946c2dc0c8e8ced))

## [0.8.0](https://github.com/oxmark/oxmark-php/compare/v0.7.0...v0.8.0) (2026-12-26)


### ⚠ BREAKING CHANGES

* Oxmark::toHtml() is removed. Use Oxmark::render($markdown)->html, which highlights code blocks by default.

### Features

* remove Oxmark::toHtml() and fix the audit findings ([#27](https://github.com/oxmark/oxmark-php/issues/27)) ([03b6829](https://github.com/oxmark/oxmark-php/commit/03b68296dddd0253557d322ec1ca93708242f849))


### Bug Fixes

* allow highlight off with autoDetect on ([03b6829](https://github.com/oxmark/oxmark-php/commit/03b68296dddd0253557d322ec1ca93708242f849))


### Build

* **deps:** require ext-oxmark ^0.6.3 ([#26](https://github.com/oxmark/oxmark-php/issues/26)) ([a15b989](https://github.com/oxmark/oxmark-php/commit/a15b989c7bf63d81379b1abeb6b4ac25da056993))

## [0.7.0](https://github.com/oxmark/oxmark-php/compare/v0.6.1...v0.7.0) (2026-12-23)


### Features

* add a Twig markdown_to_html adapter ([#23](https://github.com/oxmark/oxmark-php/issues/23)) ([08c823c](https://github.com/oxmark/oxmark-php/commit/08c823c7b6b045dada62ef715b9bee22ae4591e3))

## [0.6.1](https://github.com/oxmark/oxmark-php/compare/v0.6.0...v0.6.1) (2026-12-22)


### Bug Fixes

* honor highlight with a catalog and reject autoDetect without one ([#19](https://github.com/oxmark/oxmark-php/issues/19)) ([b2b23b7](https://github.com/oxmark/oxmark-php/commit/b2b23b7541ea306eb92c448cc7da3caeca035d91))


### Build

* **deps:** require ext-oxmark ^0.6.2 ([#22](https://github.com/oxmark/oxmark-php/issues/22)) ([ea99a5f](https://github.com/oxmark/oxmark-php/commit/ea99a5f57056dfd9a436cf7ba63d19cbb9da1004))

## [0.6.0](https://github.com/oxmark/oxmark-php/compare/v0.5.0...v0.6.0) (2026-12-14)


### Features

* require ext-oxmark 0.6 ([#17](https://github.com/oxmark/oxmark-php/issues/17)) ([01fbfac](https://github.com/oxmark/oxmark-php/commit/01fbfacd9909592b3c52143af68d72520bf5ea0c))

## [0.5.0](https://github.com/oxmark/oxmark-php/compare/v0.4.0...v0.5.0) (2026-12-14)


### Features

* support all 14 Shiki transformers of ext-oxmark 0.5 ([#15](https://github.com/oxmark/oxmark-php/issues/15)) ([d94264c](https://github.com/oxmark/oxmark-php/commit/d94264c813ab2fafe2c53316415de1f473b31219))

## [0.4.0](https://github.com/oxmark/oxmark-php/compare/v0.3.1...v0.4.0) (2026-12-11)


### Features

* add a typed transformers option for Shiki code annotations ([#11](https://github.com/oxmark/oxmark-php/issues/11)) ([f464260](https://github.com/oxmark/oxmark-php/commit/f4642604a786503f96c8e239de0b31dd8fa23cd0))

## [0.3.1](https://github.com/oxmark/oxmark-php/compare/v0.3.0...v0.3.1) (2026-12-09)


### Build

* **deps:** require ext-oxmark ^0.3.0 ([#8](https://github.com/oxmark/oxmark-php/issues/8)) ([66055de](https://github.com/oxmark/oxmark-php/commit/66055de571e280e77cebb29b50e14d85b66d8a5d))

## [0.3.0](https://github.com/oxmark/oxmark-php/compare/v0.2.0...v0.3.0) (2026-12-06)


### Features

* add a Renderer with typed options, front matter and headings ([#5](https://github.com/oxmark/oxmark-php/issues/5)) ([d8ae4bb](https://github.com/oxmark/oxmark-php/commit/d8ae4bbaf2ad4f17d973d47e375384729c6006be))


### Build

* **deps:** require ext-oxmark ^0.2.0 ([#4](https://github.com/oxmark/oxmark-php/issues/4)) ([e7b1228](https://github.com/oxmark/oxmark-php/commit/e7b12286cbe01f1e81df27e80da0df958b859866))

## [0.2.0](https://github.com/oxmark/oxmark-php/compare/v0.1.0...v0.2.0) (2026-12-01)


### Features

* add Oxmark::toHtml() wrapping ext-oxmark ([5167c99](https://github.com/oxmark/oxmark-php/commit/5167c9949bd0ecf1e196cf48cebf141028469639))
