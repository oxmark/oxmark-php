# Repository Guidelines

## Project Structure & Module Organization

Oxmark is a Composer library for rendering Markdown with Mermaid diagrams and Shiki syntax highlighting through the native `ext-oxmark` extension. The repository currently contains package metadata and development tooling in `composer.json` and setup instructions in `README.md`. Put library PHP code in `src/` and tests in `tests/` as those directories are introduced. The Composer scripts already target both paths.

## Build, Test, and Development Commands

Use PHP 8.4 or 8.5 and Composer 2.8 or newer on macOS or Linux. Follow the extension build instructions in `README.md` and confirm that `php --ri oxmark` reports Oxmark 0.1.x before installing dependencies.

- `composer install` installs the development tools and checks platform requirements.
- `composer lint` validates the Composer manifest, checks PSR-12 formatting, and runs PHPStan at level 0 when `src/` contains PHP files. Arguments after `composer lint --` go to PHPStan.
- `composer fix` applies PSR-12 formatting and runs Rector when a `rector.php` or `rector.dist.php` configuration is present.
- `composer test` runs PHPUnit when `tests/` exists and fails if PHPUnit finds no tests there.

## Coding Style & Naming Conventions

Follow PSR-12 with four spaces per indentation level. Use PascalCase class names and camelCase method names. Run `composer lint` after applying automatic fixes.

## Testing Guidelines

Use PHPUnit 12 for new tests. Name test files `*Test.php` and use descriptive methods such as `testRendersMarkdownHeading()`. Cover changed behavior with a focused test. The test script currently skips execution because `tests/` is absent, and no coverage threshold is configured.

## Commit & Pull Request Guidelines

Use short, imperative commit subjects, following `Initialize Composer package and development tooling`. In pull requests, describe the change, link the relevant issue when available, and report the checks you ran and any skips.
