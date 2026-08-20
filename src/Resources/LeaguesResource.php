<?php

namespace Andreskrip\SstatsApiClient\Resources;

class LeaguesResource extends Resource
{
    public function all(): array
    {
        return $this->get('/Leagues');
    }
}