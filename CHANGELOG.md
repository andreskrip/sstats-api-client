# Changelog

All notable changes to this package will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this package adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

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
