<?php

namespace Andreskrip\SstatsApiClient\Resources;

class PlayersResource extends Resource
{
    public function find(string $name): array
    {
        return $this->get('/Players/find', ['name' => $name]);
    }

    public function show(int $id): array
    {
        return $this->get("/Players/{$id}");
    }

    public function list(array $params = []): array
    {
        return $this->get('/Players/list', $params);
    }

    public function events(int $id, array $params = []): array
    {
        return $this->get("/Players/{$id}/events", $params);
    }
}
