<?php

namespace Andreskrip\SstatsApiClient\Resources;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Collection;

class AccountResource extends Resource
{
    /** @throws RequestException|ConnectionException */
    public function info(): Collection
    {
        return $this->get('/Account/Info');
    }
}