<?php

namespace Andreskrip\SstatsApiClient\Tests;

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
use Orchestra\Testbench\TestCase;

class SstatsClientTest extends TestCase
{
    private SstatsClient $client;

    protected function setUp(): void
    {
        $this->client = new SstatsClient('test-key', 'https://api.sstats.net', 30);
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
