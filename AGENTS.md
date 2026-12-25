# Repository Guidelines

## Project Structure & Module Organization

Oxmark is a Composer library for rendering Markdown with Mermaid diagrams and Shiki syntax highlighting through the native `ext-oxmark` extension. Library code lives in `src/` (namespace `Oxmark\`) and PHPUnit tests in `tests/`. Package metadata and development tooling are in `composer.json`, setup instructions in `README.md`, and GitHub Actions workflows in `.github/workflows/`.

## Build, Test, and Development Commands

Use PHP 8.4 or 8.5 and Composer 2.8 or newer on macOS or Linux. Follow the extension build instructions in `README.md` and confirm that `php --ri oxmark` reports the version that `composer.json` requires before installing dependencies.

- `composer install` installs the development tools and checks platform requirements.
- `composer lint` validates the Composer manifest, checks PSR-12 formatting, and runs PHPStan at level max (`phpstan.dist.neon`, with the extension signatures in `stubs/`). Arguments after `composer lint --` go to PHPStan.
- `composer fix` applies PSR-12 formatting and runs Rector when a `rector.php` or `rector.dist.php` configuration is present.
- `composer test` runs PHPUnit when `tests/` exists and fails if PHPUnit finds no tests there.

## Coding Style & Naming Conventions

Follow PSR-12 with four spaces per indentation level. Use PascalCase class names and camelCase method names. Run `composer lint` after applying automatic fixes.

## Testing Guidelines

Use PHPUnit 12 for new tests. Name test files `*Test.php` and use descriptive methods such as `testRendersMarkdownHeading()`. Cover changed behavior with a focused test. No coverage threshold is configured.

## Continuous Integration

`.github/workflows/ci.yml` runs on every pull request and on `main`. For PHP 8.4 and 8.5 it builds `ext-oxmark` at the `oxmark/oxmark-php-ext` tag matching the `ext-oxmark` requirement of `composer.json`, enables it, then runs `composer lint` and `composer test`. It runs on `ubuntu-24.04` because the extension's bindgen fails with the libclang of newer images. Run both scripts locally before pushing.

`.github/workflows/update-extension.yml` checks the extension releases daily and opens a `build(deps)` pull request on the `deps/ext-oxmark` branch that raises the `ext-oxmark` requirement when a new minor or major version is out, then dispatches CI on it. Patch releases already satisfy the requirement: raise it by hand only when the library needs one.

## Commit & Pull Request Guidelines

Write every commit message in English and follow [Conventional Commits](https://www.conventionalcommits.org/): `type(scope): subject`, for example `feat: render footnotes` or `fix(renderer): keep the language class on unknown fences`. Use `feat` and `fix` for user-visible changes, `perf`, `refactor`, `test`, `docs`, `build`, `ci` and `chore` otherwise, and mark breaking changes with `!` or a `BREAKING CHANGE:` footer. Do not add co-author or other attribution trailers.

Pull requests are squash-merged, so the pull request title becomes the commit on `main` and must itself be a Conventional Commit. In the description, explain the change, link the relevant issue when available, and report the checks you ran and any skips.

## Releases

Releases are managed by [Release Please](https://github.com/googleapis/release-please) (`release-please-config.json`, `.release-please-manifest.json`). It reads the Conventional Commits on `main`, keeps a release pull request with the next version and `CHANGELOG.md` up to date, and creates the `vX.Y.Z` tag and GitHub release when that pull request is merged. Packagist picks up the tag. Do not edit versions, tags or the changelog by hand.
