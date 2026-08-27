<?php

namespace Andreskrip\SstatsApiClient\Resources;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Collection;

class OddsResource extends Resource
{
    /** @throws RequestException|ConnectionException */
    public function bookmakers(): Collection
    {
        return $this->get('/Odds/bookmakers');
    }

    /** @throws RequestException|ConnectionException */
    public function forGame(int $gameId, array $params = []): Collection
    {
        return $this->get("/Odds/$gameId", $params);
    }

    /** @throws RequestException|ConnectionException */
    public function liveForGame(int $gameId): Collection
    {
        return $this->get("/Odds/live/$gameId");
    }

    /**
     * @param int|string $gameId one or more comma-separated game IDs (e.g. "123,456")
     * @throws RequestException|ConnectionException
     */
    public function liveChangesUpdatesOnly(int|string $gameId): Collection
    {
        return $this->get('/Odds/live-changes/updates-only', ['gameId' => $gameId]);
    }

    /** @throws RequestException|ConnectionException */
    public function liveChanges(int $gameId, array $params = []): Collection
    {
        return $this->get("/Odds/live-changes/$gameId", $params);
    }

    /** @throws RequestException|ConnectionException */
    public function prematchMarkets(): Collection
    {
        return $this->get('/Odds/prematch-markets');
    }

    /** @throws RequestException|ConnectionException */
    public function liveMarkets(): Collection
    {
        return $this->get('/Odds/live-markets');
    }
}
