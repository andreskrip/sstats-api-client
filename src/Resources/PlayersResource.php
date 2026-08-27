<?php

namespace Andreskrip\SstatsApiClient\Resources;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Collection;

class PlayersResource extends Resource
{
    /** @throws RequestException|ConnectionException */
    public function find(string $name): Collection
    {
        return $this->get('/Players/find', ['name' => $name]);
    }

    /** @throws RequestException|ConnectionException */
    public function show(int $id): Collection
    {
        return $this->get("/Players/$id");
    }

    /** @throws RequestException|ConnectionException */
    public function list(array $params = []): Collection
    {
        return $this->get('/Players/list', $params);
    }

    /** @throws RequestException|ConnectionException */
    public function events(int $id, array $params = []): Collection
    {
        return $this->get("/Players/$id/events", $params);
    }
}
