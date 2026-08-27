<?php

namespace Andreskrip\SstatsApiClient\Resources;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Collection;

class TeamsResource extends Resource
{
    /** @throws RequestException|ConnectionException */
    public function list(array $params = []): Collection
    {
        return $this->get('/Teams/list', $params);
    }

    /** @throws RequestException|ConnectionException */
    public function find(int $id): Collection
    {
        return $this->get("/Teams/$id");
    }
}
