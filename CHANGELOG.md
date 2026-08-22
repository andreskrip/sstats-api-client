# Changelog

All notable changes to this package will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this package adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.0.1] - 2026-08-22

### Fixed
- API key is now sent as `Authorization: ApiKey <key>` header as recommended by the SStats.net API documentation
- `ExcelResource` methods (`delux`, `footballCalc`, `results`) now return the raw response string instead of attempting JSON decoding on CSV/plain-text output
- `ExcelResource::results()` — `$header` parameter now correctly defaults to `true`
- `json_decode` calls now pass `JSON_THROW_ON_ERROR`; malformed API responses surface as `JsonException` instead of silently returning `null`

## [1.0.0] - 2026-08-20

### Added
- Initial release
- `SstatsClient` with support for all SStats.net API endpoints
- Resources: `AccountResource`, `ExcelResource`, `GamesResource`, `LeaguesResource`, `LsResource`, `OddsResource`, `PariResource`, `PlayersResource`, `SeasonsResource`, `TeamsResource`
- Laravel service provider with auto-discovery
- `Sstats` facade
- `config/sstats.php` with `SSTATS_API_KEY`, `SSTATS_BASE_URL`, `SSTATS_TIMEOUT`
- Support for PHP 8.3, 8.4, 8.5
- Support for Laravel 11, 12, 13
- Support for Guzzle 7 and 8
