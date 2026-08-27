<?php

namespace Andreskrip\SstatsApiClient\Resources;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Collection;

class LeaguesResource extends Resource
{
    /** @throws RequestException|ConnectionException */
    public function all(): Collection
    {
        return $this->get('/Leagues');
    }
}