<?php

namespace Andreskrip\SstatsApiClient\Resources;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Collection;

class PariResource extends Resource
{
    /** @throws RequestException|ConnectionException */
    public function countries(): Collection
    {
        return $this->get('/Pari/countries');
    }

    /** @throws RequestException|ConnectionException */
    public function leagues(array $params = []): Collection
    {
        return $this->get('/Pari/leagues', $params);
    }

    /** @throws RequestException|ConnectionException */
    public function league(int $id): Collection
    {
        return $this->get("/Pari/league/$id");
    }

    /** @throws RequestException|ConnectionException */
    public function matches(array $params = []): Collection
    {
        return $this->get('/Pari/matches', $params);
    }

    /** @throws RequestException|ConnectionException */
    public function match(int $eventId): Collection
    {
        return $this->get("/Pari/match/$eventId");
    }

    /** @throws RequestException|ConnectionException */
    public function oddsHistory(int $eventId, array $params = []): Collection
    {
        return $this->get("/Pari/odds/history/$eventId", $params);
    }

    /** @throws RequestException|ConnectionException */
    public function events(int $matchId): Collection
    {
        return $this->get("/Pari/events/$matchId");
    }

    /** @throws RequestException|ConnectionException */
    public function teams(array $params = []): Collection
    {
        return $this->get('/Pari/teams', $params);
    }

    /** @throws RequestException|ConnectionException */
    public function oddsMarketTypes(): Collection
    {
        return $this->get('/Pari/odds/market-types');
    }

    /** @throws RequestException|ConnectionException */
    public function eventTypes(): Collection
    {
        return $this->get('/Pari/events/types');
    }
}
