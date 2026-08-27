<?php

namespace Andreskrip\SstatsApiClient;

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
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class SstatsClient
{
    private PendingRequest $http;

    public function __construct(string $apiKey = '', string $baseUrl = 'https://api.sstats.net', int $timeout = 30)
    {
        $this->http = Http::baseUrl(rtrim($baseUrl, '/'))
            ->timeout($timeout)
            ->when($apiKey !== '', fn (PendingRequest $request) => $request->withHeaders([
                'Authorization' => 'ApiKey ' . $apiKey,
            ]));
    }

    public function account(): AccountResource
    {
        return new AccountResource($this->http);
    }

    public function excel(): ExcelResource
    {
        return new ExcelResource($this->http);
    }

    public function games(): GamesResource
    {
        return new GamesResource($this->http);
    }

    public function leagues(): LeaguesResource
    {
        return new LeaguesResource($this->http);
    }

    public function ls(): LsResource
    {
        return new LsResource($this->http);
    }

    public function odds(): OddsResource
    {
        return new OddsResource($this->http);
    }

    public function pari(): PariResource
    {
        return new PariResource($this->http);
    }

    public function players(): PlayersResource
    {
        return new PlayersResource($this->http);
    }

    public function seasons(): SeasonsResource
    {
        return new SeasonsResource($this->http);
    }

    public function teams(): TeamsResource
    {
        return new TeamsResource($this->http);
    }
}
