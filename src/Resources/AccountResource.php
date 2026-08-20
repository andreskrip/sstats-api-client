<?php

namespace Andreskrip\SstatsApiClient\Resources;

class AccountResource extends Resource
{
    public function info(): array
    {
        return $this->get('/Account/Info');
    }
}