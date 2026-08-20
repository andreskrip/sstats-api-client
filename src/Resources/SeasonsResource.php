<?php

namespace Andreskrip\SstatsApiClient\Resources;

class SeasonsResource extends Resource
{
    public function standings(array $params = []): array
    {
        return $this->get('/Seasons/standings', $params);
    }
}
