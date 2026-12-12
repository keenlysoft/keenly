# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project intends to follow [Semantic Versioning](https://semver.org/spec/v2.0.0.html) for future releases.

## [Unreleased]

## [2.5.1] - 2026-12-12

### Security

- Require Smarty 4.6.1 or later in the 4.x series and Keenly Database 1.28.1 or later in the 1.x series.
- Authenticate the IV and ciphertext in new `OpensslEncryption()` payloads. Retain support for reading v2 payloads.
- Restrict log file names and default the session cookie to `SameSite=Lax` when the setting is absent.
- Limit method overrides in the request helper to POST and restrict catch-all dispatch to its registered HTTP method.

### Fixed

- Parse JSON request bodies and retain form fields when a method override is supplied.
- Return a 404 for missing controllers and invalid actions. Accept capitalized controller filenames on case-sensitive systems.

### Upgrade notes

- Older readers cannot decrypt new v3 payloads. Coordinate the upgrade of applications that share encrypted data before issuing new payloads. Existing v2 data retains its original integrity limitations.
- Route actions must be public instance methods with no required arguments. Names starting with an underscore are reserved.
- Review the [database upgrade notes](https://github.com/keenlysoft/database/releases/tag/1.28.1) and [Smarty advisory](https://github.com/smarty-php/smarty/security/advisories/GHSA-p927-2m49-9p39).

## [2.5.0] - 2026-06-01

### Added

- Add CI validation across PHP 7.4, 8.1, 8.2, and 8.3.

### Changed

- Declare support for PHP 7.4 through PHP 8.x.
- Require `keenlysoft/database ^1.28` as the PHP 8 compatibility baseline.
- Update CI to `actions/checkout@v6`.

## [2.4.0] - 2026-06-01

### Added

- Contributor guide, security policy, code of conduct, issue templates, and pull request template
- GitHub Actions workflow for Composer validation and PHP syntax linting
- README sections for features, installation, quick start, requirements, structure, roadmap, and license
- PHPUnit test suite for containers, request handling, routing validation, and encryption helpers
- Dependabot configuration for Composer and GitHub Actions updates

### Changed

- Improved Composer package metadata and removed the obsolete regional Packagist mirror
- Corrected the Composer PHP constraint to reflect syntax used by the current codebase
- Changed configuration templates to avoid enabled debug mode, privileged database users, and hard-coded example passwords by default
- Updated Bootstrap and Smarty within compatible major versions and removed the unused vulnerable PHPUnit 5 development dependency

### Fixed

- Removed an accidental leading character from `component/Di.php` that could emit output when the class is loaded
- Corrected session key deletion, session regeneration, and cookie-domain handling
- Removed a debug-only CAPTCHA response and switched CAPTCHA digits to `random_int()`
- Disabled unrestricted controller/action routing in the default template and validated opt-in catch-all path segments
- Fixed modern PHP syntax compatibility in the Swoole process wrapper and removed debug output
- Hardened URL generation against untrusted host headers and escaped nested request parameters safely
- Migrated new OpenSSL helper payloads from legacy Blowfish CBC to versioned AES-256-CBC with HMAC verification before decryption

## [2.3.6] - 2019-01-22

Historical release before the maintenance refresh.

[Unreleased]: https://github.com/keenlysoft/keenly/compare/2.5.1...master
[2.5.1]: https://github.com/keenlysoft/keenly/compare/2.5.0...2.5.1
[2.5.0]: https://github.com/keenlysoft/keenly/compare/2.4.0...2.5.0
[2.4.0]: https://github.com/keenlysoft/keenly/compare/2.3.6...2.4.0
[2.3.6]: https://github.com/keenlysoft/keenly/releases/tag/2.3.6
