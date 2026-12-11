<?php

namespace Andreskrip\SstatsApiClient\Resources;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Collection;

class GamesResource extends Resource
{
    /** @throws RequestException|ConnectionException */
    public function list(array $params = []): Collection
    {
        return $this->get('/Games/list', $params);
    }


    /**
     * @param int|string $id numeric sstats ID or Flashscore string ID (e.g. "vyHkOT87")
     * @throws RequestException|ConnectionException
     */
    public function find(int|string $id): Collection
    {
        return $this->get("/Games/$id");
    }

    /**
     * @param int|string $id numeric sstats ID or Flashscore string ID (e.g. "vyHkOT87")
     * @throws RequestException|ConnectionException
     */
    public function glicko(int|string $id): Collection
    {
        return $this->get("/Games/glicko/$id");
    }

    /**
     * @param array{condition: string, fields?: string[], format?: string, timezone?: int, order?: string, offset?: int, limit?: int} $body
     * @throws ConnectionException|RequestException
     */
    public function query(array $body): Collection
    {
        return $this->post('/Games/query', $body);
    }

    /** @throws RequestException|ConnectionException */
    public function seasonTable(array $params = []): Collection
    {
        return $this->get('/Games/season-table', $params);
    }

    /** @throws RequestException|ConnectionException */
    public function lastGamesStats(int $gameId, array $params = []): Collection
    {
        // The endpoint answers with the stats themselves, without the {status, data} envelope.
        return $this->get('/Games/last-games-stats', array_merge(['gameId' => $gameId], $params), key: null);
    }

    /** @throws RequestException|ConnectionException */
    public function textSummary(int $id, array $params = []): string
    {
        return $this->getRaw('/Games/text-summary', array_merge(['id' => $id], $params));
    }

    /** @throws RequestException|ConnectionException */
    public function profits(int $gameId, array $params = []): Collection
    {
        return $this->get('/Games/profits', array_merge(['gameId' => $gameId], $params));
    }

    /** @throws RequestException|ConnectionException */
    public function injuries(int $gameId): Collection
    {
        return $this->get('/Games/injuries', ['gameId' => $gameId]);
    }
}