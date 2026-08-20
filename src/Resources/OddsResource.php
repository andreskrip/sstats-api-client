<?php

namespace Andreskrip\SstatsApiClient\Resources;

class OddsResource extends Resource
{
    public function bookmakers(): array
    {
        return $this->get('/Odds/bookmakers');
    }

    public function forGame(int $gameId, array $params = []): array
    {
        return $this->get("/Odds/{$gameId}", $params);
    }

    public function liveForGame(int $gameId): array
    {
        return $this->get("/Odds/live/{$gameId}");
    }

    // $gameId accepts one or more comma-separated game IDs (e.g. "123,456")
    public function liveChangesUpdatesOnly(int|string $gameId): array
    {
        return $this->get('/Odds/live-changes/updates-only', ['gameId' => $gameId]);
    }

    public function liveChanges(int $gameId, array $params = []): array
    {
        return $this->get("/Odds/live-changes/{$gameId}", $params);
    }

    public function prematchMarkets(): array
    {
        return $this->get('/Odds/prematch-markets');
    }

    public function liveMarkets(): array
    {
        return $this->get('/Odds/live-markets');
    }
}
