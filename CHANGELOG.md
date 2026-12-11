# Changelog

All notable changes to this package will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this package adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.1.1] - 2026-12-11

### Fixed
- Connections are reused between requests (keep-alive): the client now holds one curl handler instead of opening a new TLS connection for every request, which made requests slower and through some proxies made every few connects time out
- A request that fails at the connection level (`ConnectionException`) is retried once on a fresh connection: a kept-alive connection silently dropped by a proxy used to fail only after the full timeout. The timeout applies to each attempt, so a request that keeps failing now takes up to twice the timeout
- `GamesResource::lastGamesStats()` returned an empty collection: the endpoint answers without the `{status, data}` envelope, so the whole body is returned now
- `GamesResource::textSummary()` threw `JsonException` on every successful response: the endpoint answers with plain text, so the method now returns that text as a `string` instead of a `Collection`

## [2.1.0] - 2026-08-27

### Changed
- **Breaking:** minimum supported Laravel version raised from 12 to 13 (the `2.0.0` release incorrectly declared support for `^12.0|^13.0`; two `Illuminate\Http\Client` APIs used internally — `Response::json()`/`Response::collect()` with the `$flags` parameter, and `Request::uri()` — only exist starting with Laravel 13, so `2.0.0` actually failed on Laravel 12)
- CI matrix narrowed to Laravel `13.*` only, matching the corrected requirement

## [2.0.0] - 2026-08-27

### Changed
- **Breaking:** the package now fully commits to being a Laravel package — the HTTP transport switched from a standalone `GuzzleHttp\Client` to Laravel's `Http` client (`Illuminate\Http\Client\PendingRequest`/`Facades\Http`); `guzzlehttp/guzzle` is no longer a direct dependency (still pulled in transitively) and `illuminate/http` is now required
- **Breaking:** all resource methods (except `ExcelResource`, which returns raw strings) now return `Illuminate\Support\Collection` instead of `array`, extracted from the response's `data` key via `Response::collect()` — mirrors the familiar `Http::get(...)->collect('data')` pattern
- **Breaking:** minimum supported Laravel version raised from 11 to 13
- A response with `status === 'error'` now throws `Andreskrip\SstatsApiClient\Exceptions\SstatsApiException` (carrying the API's `message`) instead of silently returning an empty/partial result, checked before the HTTP-level `throw()` so a 4xx/5xx error body still surfaces the API's message
- HTTP-level errors (4xx/5xx) now throw via `Response::throw()` instead of being silently returned
- JSON decoding again uses `JSON_THROW_ON_ERROR` (carried over from 1.0.1); a malformed response body throws `JsonException` instead of decoding to an empty `Collection`
- Tests now use `Http::fake()` on top of `orchestra/testbench` instead of a Guzzle `MockHandler`, matching standard Laravel package testing conventions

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
