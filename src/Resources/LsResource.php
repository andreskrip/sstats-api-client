<?php

namespace Andreskrip\SstatsApiClient\Resources;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Collection;

class LsResource extends Resource
{
    /** @throws RequestException|ConnectionException */
    public function list(array $params = []): Collection
    {
        return $this->get('/Ls/List', $params);
    }

    /** @throws RequestException|ConnectionException */
    public function teams(array $params = []): Collection
    {
        return $this->get('/Ls/Teams', $params);
    }

    /** @throws RequestException|ConnectionException */
    public function leagues(array $params = []): Collection
    {
        return $this->get('/Ls/Leagues', $params);
    }

    /** @throws RequestException|ConnectionException */
    public function seasons(array $params = []): Collection
    {
        return $this->get('/Ls/Seasons', $params);
    }

    /** @throws RequestException|ConnectionException */
    public function gameInfo(string $id): Collection
    {
        return $this->get('/Ls/GameInfo', ['id' => $id]);
    }
}