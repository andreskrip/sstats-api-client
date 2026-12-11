<?php

namespace Andreskrip\SstatsApiClient\Tests;

use Andreskrip\SstatsApiClient\Exceptions\SstatsApiException;
use Andreskrip\SstatsApiClient\Resources\AccountResource;
use Andreskrip\SstatsApiClient\Resources\ExcelResource;
use Andreskrip\SstatsApiClient\Resources\GamesResource;
use Andreskrip\SstatsApiClient\Resources\LeaguesResource;
use Andreskrip\SstatsApiClient\Resources\LsResource;
use Andreskrip\SstatsApiClient\Resources\OddsResource;
use Andreskrip\SstatsApiClient\Resources\PariResource;
use Andreskrip\SstatsApiClient\Resources\PlayersResource;
use Andreskrip\SstatsApiClient\Resources\SeasonsResource;
use Andreskrip\SstatsApiClient\Resources\TeamsResource;
use Andreskrip\SstatsApiClient\SstatsClient;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Orchestra\Testbench\TestCase;
use ReflectionProperty;

class SstatsClientTest extends TestCase
{
    private SstatsClient $client;

    protected function setUp(): void
    {
        parent::setUp();
        $this->client = new SstatsClient('test-key', 'https://api.sstats.net', 30);
    }

    /** @throws RequestException|ConnectionException */
    public function test_retries_once_after_connection_failure(): void
    {
        Http::fake(['*' => Http::sequence([
            Http::failedConnection(),
            Http::response(['status' => 'OK', 'data' => [['id' => 9]]]),
        ])]);

        $this->assertSame([['id' => 9]], (new SstatsClient())->leagues()->all()->all());
        Http::assertSentCount(2);
    }

    public function test_does_not_retry_api_error(): void
    {
        Http::fake(['*' => Http::response(['status' => 'error', 'message' => 'Not found'], 500)]);

        $this->assertThrows(fn () => (new SstatsClient())->leagues()->all(), SstatsApiException::class, 'Not found');
        Http::assertSentCount(1);
    }

    /** @throws RequestException|ConnectionException */
    public function test_returns_3xx_response_without_retry(): void
    {
        // A redirect without Location is not followed and comes back as the response, e.g. from a proxy.
        Http::fake(['*' => Http::response(['status' => 'OK', 'data' => [['id' => 9]]], 302)]);

        $this->assertSame([['id' => 9]], (new SstatsClient())->leagues()->all()->all());
        Http::assertSentCount(1);
    }

    public function test_sets_shared_handler(): void
    {
        // Without a set handler Laravel builds a new curl handler per request, so every request opens a new TLS connection.
        $http = (new ReflectionProperty(SstatsClient::class, 'http'))->getValue($this->client);

        $this->assertIsCallable((new ReflectionProperty(PendingRequest::class, 'handler'))->getValue($http));
    }

    public function test_account_returns_correct_resource(): void
    {
        $this->assertInstanceOf(AccountResource::class, $this->client->account());
    }

    public function test_excel_returns_correct_resource(): void
    {
        $this->assertInstanceOf(ExcelResource::class, $this->client->excel());
    }

    public function test_games_returns_correct_resource(): void
    {
        $this->assertInstanceOf(GamesResource::class, $this->client->games());
    }

    public function test_leagues_returns_correct_resource(): void
    {
        $this->assertInstanceOf(LeaguesResource::class, $this->client->leagues());
    }

    public function test_ls_returns_correct_resource(): void
    {
        $this->assertInstanceOf(LsResource::class, $this->client->ls());
    }

    public function test_odds_returns_correct_resource(): void
    {
        $this->assertInstanceOf(OddsResource::class, $this->client->odds());
    }

    public function test_pari_returns_correct_resource(): void
    {
        $this->assertInstanceOf(PariResource::class, $this->client->pari());
    }

    public function test_players_returns_correct_resource(): void
    {
        $this->assertInstanceOf(PlayersResource::class, $this->client->players());
    }

    public function test_seasons_returns_correct_resource(): void
    {
        $this->assertInstanceOf(SeasonsResource::class, $this->client->seasons());
    }

    public function test_teams_returns_correct_resource(): void
    {
        $this->assertInstanceOf(TeamsResource::class, $this->client->teams());
    }
}
