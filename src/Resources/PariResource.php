<?php

namespace Andreskrip\SstatsApiClient\Resources;

class PariResource extends Resource
{
    public function countries(): array
    {
        return $this->get('/Pari/countries');
    }

    public function leagues(array $params = []): array
    {
        return $this->get('/Pari/leagues', $params);
    }

    public function league(int $id): array
    {
        return $this->get("/Pari/league/{$id}");
    }

    public function matches(array $params = []): array
    {
        return $this->get('/Pari/matches', $params);
    }

    public function match(int $eventId): array
    {
        return $this->get("/Pari/match/{$eventId}");
    }

    public function oddsHistory(int $eventId, array $params = []): array
    {
        return $this->get("/Pari/odds/history/{$eventId}", $params);
    }

    public function events(int $matchId): array
    {
        return $this->get("/Pari/events/{$matchId}");
    }

    public function teams(array $params = []): array
    {
        return $this->get('/Pari/teams', $params);
    }

    public function oddsMarketTypes(): array
    {
        return $this->get('/Pari/odds/market-types');
    }

    public function eventTypes(): array
    {
        return $this->get('/Pari/events/types');
    }
}
