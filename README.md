# SStats.net API Client for Laravel

[![Tests](https://github.com/andreskrip/sstats-api-client/actions/workflows/tests.yml/badge.svg)](https://github.com/andreskrip/sstats-api-client/actions/workflows/tests.yml)
[![Latest Version on Packagist](https://img.shields.io/packagist/v/andreskrip/sstats-api-client.svg)](https://packagist.org/packages/andreskrip/sstats-api-client)
[![PHP Version](https://img.shields.io/packagist/php-v/andreskrip/sstats-api-client.svg)](https://packagist.org/packages/andreskrip/sstats-api-client)
[![License](https://img.shields.io/packagist/l/andreskrip/sstats-api-client.svg)](LICENSE)

A Laravel package for the [SStats.net Football API](https://sstats.net/api) — match data, pre-match and live odds, statistics, profits, and Glicko-2 ratings.

The API is **free to use** with rate limiting: 300 req/min shared or 30 req/min per IP without key, 150 req/min with a personal API key.

## Requirements

| Package version | PHP    | Laravel |
|-----------------|--------|---------|
| 2.x             | ^8.3   | 13     |
| 1.x             | ^8.3   | 11, 12, 13 |

## Installation

```bash
composer require andreskrip/sstats-api-client
```

Publish the config file:

```bash
php artisan vendor:publish --tag=sstats-config
```

## Configuration

Add to your `.env`:

```env
SSTATS_API_KEY=your_api_key_here
SSTATS_BASE_URL=https://api.sstats.net
SSTATS_TIMEOUT=30
```

`config/sstats.php`:

```php
return [
    'api_key'  => env('SSTATS_API_KEY', ''),
    'base_url' => env('SSTATS_BASE_URL', 'https://api.sstats.net'),
    'timeout'  => env('SSTATS_TIMEOUT', 30),
];
```

The API key is optional — omit it to use the public rate limit. When provided, it is sent as an `Authorization: ApiKey <key>` header on every request.

## Usage

### Via Facade

```php
use Andreskrip\SstatsApiClient\Facades\Sstats;

$leagues = Sstats::leagues()->all();
$game    = Sstats::games()->find(12345);
$odds    = Sstats::odds()->forGame(12345);
```

### Via Dependency Injection

```php
use Andreskrip\SstatsApiClient\SstatsClient;

class FootballController extends Controller
{
    public function __construct(private SstatsClient $sstats) {}

    public function index()
    {
        return $this->sstats->games()->list(['Today' => true, 'Limit' => 20]);
    }
}
```

### Return Values

Every resource method (except `ExcelResource` and `games()->textSummary()`, which return a raw CSV/text `string`) returns an `Illuminate\Support\Collection` built from the response's `data` key (`games()->lastGamesStats()` uses the whole response: that endpoint has no `data` envelope), so you can chain the usual collection methods:

```php
$leagueNames = Sstats::leagues()->all()
    ->sortBy('name')
    ->pluck('name');
```

### Error Handling

- A response with `status: "error"` throws `Andreskrip\SstatsApiClient\Exceptions\SstatsApiException`, carrying the API's `message`.
- HTTP-level failures (4xx/5xx) throw `Illuminate\Http\Client\RequestException`.
- Network-level failures (timeouts, DNS, connection refused) are retried once on a fresh connection, then throw `Illuminate\Http\Client\ConnectionException`. `SSTATS_TIMEOUT` applies to each attempt, so a failing request can take up to twice that long.

```php
use Andreskrip\SstatsApiClient\Exceptions\SstatsApiException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;

try {
    $glicko = Sstats::games()->glicko(12345);
} catch (SstatsApiException $e) {
    // e.g. "Not enough history for Glicko analytics"
} catch (RequestException|ConnectionException $e) {
    // HTTP or network failure
}
```

---

## Resources

### Account

```php
// Authenticated user info
Sstats::account()->info();
```

---

### Games

```php
// List games with filters
Sstats::games()->list([
    'Today'    => true,
    'Live'     => true,
    'LeagueId' => 1,
    'Limit'    => 50,
    'Offset'   => 0,
    // From, To, Date, Status, HomeTeam, AwayTeam, Team,
    // BothTeams, Ended, Upcoming, Year, SeasonUid, Order, TimeZone
]);

// Get game by ID
Sstats::games()->find(12345);

// Glicko-2 rating for a game
Sstats::games()->glicko(12345);

// Advanced query (POST) — SQL-like condition string
Sstats::games()->query([
    'condition' => 'LeagueId = 41 AND Year = 2023',
    'fields'    => ['Id', 'HomeTeamName', 'AwayTeamName', 'Date'],
    'format'    => 'json',
    'timezone'  => 3,
    'order'     => 'Date',
    'offset'    => 0,
    'limit'     => 100,
]);

// Season standings table
Sstats::games()->seasonTable([
    'league'     => 1,
    'year'       => 2024,
    'limit'      => 20,
    'format'     => 'json',
    'fields'     => 'team,points,wins',
    'orderField' => 'points',
]);

// Last N games stats for both teams in a fixture
Sstats::games()->lastGamesStats(gameId: 12345, params: [
    'limit'      => 10,
    'sameLeague' => true,
    'homeAway'   => true,
]);

// Text summary of recent results
Sstats::games()->textSummary(id: 12345, params: [
    'limit'      => 5,
    'sameLeague' => true,
    'homeAway'   => true,
]);

// Bookmaker profit stats for a game
Sstats::games()->profits(gameId: 12345, params: [
    'bookieId'  => 1,
    'thisLeague' => true,
    'homeAway'  => true,
    'limit'     => 20,
]);

// Team injury report for a game
Sstats::games()->injuries(12345);
```

---

### Leagues

```php
// All leagues
Sstats::leagues()->all();
```

---

### Odds

```php
// List bookmakers
Sstats::odds()->bookmakers();

// Pre-match odds for a game
Sstats::odds()->forGame(gameId: 12345, params: [
    'bookmakerId' => 1,
    'opening'     => false,
]);

// Live odds for a game
Sstats::odds()->liveForGame(12345);

// Live odds changes — only updated values since last poll
Sstats::odds()->liveChangesUpdatesOnly(12345);

// Full live odds change history
Sstats::odds()->liveChanges(gameId: 12345, params: [
    'markets'  => '1x2,ou',
    'outcomes' => 'home,draw',
]);

// Available pre-match market types
Sstats::odds()->prematchMarkets();

// Available live market types
Sstats::odds()->liveMarkets();
```

---

### Players

```php
// Search players by name
Sstats::players()->find('Messi');

// Get player by ID
Sstats::players()->show(42);

// List players with filters
Sstats::players()->list([
    'teamId' => 5,
    'offset' => 0,
    'limit'  => 50,
]);

// Player match events (goals, cards, assists)
Sstats::players()->events(id: 42, params: [
    'includeAssists' => true,
    'offset'         => 0,
    'limit'          => 100,
]);
```

---

### Teams

```php
// List teams
Sstats::teams()->list([
    'Name'    => 'Arsenal',
    'Country' => 'England',
    'Offset'  => 0,
    'Limit'   => 20,
]);

// Get team by ID
Sstats::teams()->find(7);
```

---

### Seasons

```php
// League standings for a season
Sstats::seasons()->standings([
    'leagueId' => 1,
    'year'     => 2024,
]);
```

---

### Ls (LiveScore)

```php
// List matches
Sstats::ls()->list([
    'Live'     => true,
    'Upcoming' => true,
    'LeagueId' => 1,
    'Limit'    => 50,
]);

// Teams
Sstats::ls()->teams(['name' => 'Chelsea']);

// Leagues
Sstats::ls()->leagues(['name' => 'Premier']);

// Seasons for a league
Sstats::ls()->seasons(['leagueId' => 1]);

// Detailed game info (string ID from Ls/List response)
Sstats::ls()->gameInfo('E9CvZaQE');
```

---

### Pari

```php
// Countries
Sstats::pari()->countries();

// Leagues
Sstats::pari()->leagues(['countryId' => 1, 'limit' => 50]);

// Single league
Sstats::pari()->league(10);

// Matches
Sstats::pari()->matches([
    'leagueId'    => 1,
    'live'        => true,
    'includeOdds' => true,
    'limit'       => 50,
]);

// Single match (eventId from matchInfo.eventId in Pari/matches)
Sstats::pari()->match(777);

// Odds change history
Sstats::pari()->oddsHistory(eventId: 777, params: ['oddsType' => '1x2']);

// Match events (goals, cards) — same eventId
Sstats::pari()->events(777);

// Teams
Sstats::pari()->teams(['countryId' => 1]);

// Market types
Sstats::pari()->oddsMarketTypes();

// Event types
Sstats::pari()->eventTypes();
```

---

### Excel

Endpoints designed for use in Excel spreadsheets (DeluX).

```php
Sstats::excel()->delux(gameId: 12345, dayOffset: 0, timeZone: 3);
Sstats::excel()->footballCalc(gameId: 12345, dayOffset: 0, timeZone: 3);
Sstats::excel()->results(ids: '1,2,3,4,5', header: true);
```

---

## Testing

```bash
composer test
```

## Changelog

See [CHANGELOG.md](CHANGELOG.md).

## License

MIT. See [LICENSE](LICENSE).
