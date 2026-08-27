<?php

namespace Andreskrip\SstatsApiClient\Resources;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Collection;

class SeasonsResource extends Resource
{
    /** @throws RequestException|ConnectionException */
    public function standings(array $params = []): Collection
    {
        return $this->get('/Seasons/standings', $params);
    }
}
