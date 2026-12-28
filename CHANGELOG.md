# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## Unreleased

- Require PHP 8.3 or later.

## 1.0.5 - 2026-12-28

- Pass file and directory paths to `git mv` as separate arguments, so paths with spaces or special characters are handled properly. The migration now stops if `git mv` fails.
- Report the released version from `--version` instead of always printing `0.0.1`.

## 1.0.4 - 2024-09-04

- Add support for migrating a trait to PSR-4 properly.

## 1.0.3 - 2024-08-05

- Re-release of 1.0.2 to fix the phar build.

## 1.0.2 - 2024-08-05

- Expand class name matching to `Test_` as prefix and `_Test` as suffix.

## 1.0.1 - 2024-07-30

- Expanding Symfony versions to 6-7. Dropping other transient dependencies.

## 1.0.0 - 2024-06-07

- Initial release 🎊.
