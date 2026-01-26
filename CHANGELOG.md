# Changelog

All notable changes to `inscribe` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.0.1] - 2026-01-26

### Changed
- Minimum PHP version raised to 8.3+ (PHPUnit 12 requirement)

### Fixed
- Copyright year in LICENSE updated to 2026

## [1.0.0] - 2026-01-26

### Added
- Initial release
- Fluent template builder with `make()`, `include()`, `raw()`, and `build()` methods
- Global and local context support for placeholder substitution
- Configurable separators between template parts
- Dot-notation template file resolution (`email.header` -> `email/header.md`)
- Path traversal protection and template name validation
- `TemplateNotFoundException` for missing templates
- `UnboundPlaceholderException` for missing placeholder values
- Artisan command `inscribe:list` - display available templates as tree
- Artisan command `inscribe:validate` - check placeholder syntax in templates
- Validation rules for common placeholder mistakes (spaces, wrong direction, unbalanced braces)
- Laravel service provider with deferred loading
- Facade `Inscribe` for convenient access
- Publishable configuration file
- PHPStan level 8 static analysis
- Full test coverage (220 tests)

[Unreleased]: https://github.com/serhiilabs/inscribe/compare/1.0.1...HEAD
[1.0.1]: https://github.com/serhiilabs/inscribe/compare/1.0.0...1.0.1
[1.0.0]: https://github.com/serhiilabs/inscribe/releases/tag/1.0.0
