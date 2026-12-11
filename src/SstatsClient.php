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
use GuzzleHttp\Utils;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Throwable;

class SstatsClient
{
    private PendingRequest $http;

    public function __construct(string $apiKey = '', string $baseUrl = 'https://api.sstats.net', int $timeout = 30)
    {
        $this->http = Http::baseUrl(rtrim($baseUrl, '/'))
            // One handler for all requests keeps the connection alive; by default every request opens a new TLS connection.
            ->setHandler(Utils::chooseHandler())
            // A kept-alive connection that a proxy dropped silently fails only after the timeout; one retry opens a fresh one.
            // Laravel passes null instead of an exception for a 3xx response.
            ->retry(2, 0, fn (?Throwable $e) => $e instanceof ConnectionException, throw: false)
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
