<?php

namespace Andreskrip\SstatsApiClient\Resources;

class GamesResource extends Resource
{
    public function list(array $params = []): array
    {
        return $this->get('/Games/list', $params);
    }

    // $id accepts numeric sstats ID (int) or Flashscore string ID (e.g. "vyHkOT87")
    public function find(int|string $id): array
    {
        return $this->get("/Games/{$id}");
    }

    // $id accepts numeric sstats ID (int) or Flashscore string ID (e.g. "vyHkOT87")
    public function glicko(int|string $id): array
    {
        return $this->get("/Games/glicko/{$id}");
    }

    /**
     * @param array{condition: string, fields?: string[], format?: string, timezone?: int, order?: string, offset?: int, limit?: int} $body
     */
    public function query(array $body): array
    {
        return $this->post('/Games/query', $body);
    }

    public function seasonTable(array $params = []): array
    {
        return $this->get('/Games/season-table', $params);
    }

    public function lastGamesStats(int $gameId, array $params = []): array
    {
        return $this->get('/Games/last-games-stats', array_merge(['gameId' => $gameId], $params));
    }

    public function textSummary(int $id, array $params = []): array
    {
        return $this->get('/Games/text-summary', array_merge(['id' => $id], $params));
    }

    public function profits(int $gameId, array $params = []): array
    {
        return $this->get('/Games/profits', array_merge(['gameId' => $gameId], $params));
    }

    public function injuries(int $gameId): array
    {
        return $this->get('/Games/injuries', ['gameId' => $gameId]);
    }
}