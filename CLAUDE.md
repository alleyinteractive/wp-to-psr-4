# wp-to-psr-4

A Symfony Console CLI that migrates WordPress-style files (`class-foo-bar.php`, `trait-foo.php`, `test-foo.php`) to a PSR-4 structure (`FooBar.php`), renaming classes and directories to match. It is distributed through Packagist and as a phar on GitHub releases.

## Layout

- `bin/wp-to-psr-4`: entry point. `--version` prints the `version` from `composer.json`.
- `src/MigrateCommand.php`: the whole migration. Moves use `git mv` unless `--no-git` is passed.
- `tests/fixtures/before` and `tests/fixtures/after`: the test migrates `before` and compares the result with `after`.

## Commands

- `composer test`: Pint style check, then PHPUnit.
- `composer pint`: fix code style.
- `composer update-fixtures`: regenerate `tests/fixtures/after` after an intended output change. Review the diff.
- `composer build`: build `build/wp-to-psr4.phar` (needs [Box](https://github.com/box-project/box)).

## Changelog

Every pull request that changes behavior for users must add an entry to `CHANGELOG.md`, under `## Unreleased` at the top (add the heading if it's missing).

## Releasing

`.github/workflows/release.yml` creates the tag, release, and phar. Don't create tags or releases by hand. To release, open a pull request to `develop` that:

1. Bumps `version` in `composer.json`.
2. Renames `## Unreleased` in `CHANGELOG.md` to `## X.Y.Z - YYYY-MM-DD`, using that same version. Its entries become the release notes.

Merging it publishes the release immediately, not as a draft. Each release tag points to the `develop-built` branch, which leaves out the files in `.deployignore`. Add new development-only files there.
