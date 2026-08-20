<?php

namespace Andreskrip\SstatsApiClient\Resources;

class TeamsResource extends Resource
{
    public function list(array $params = []): array
    {
        return $this->get('/Teams/list', $params);
    }

    public function find(int $id): array
    {
        return $this->get("/Teams/{$id}");
    }
}
