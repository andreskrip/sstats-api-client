<?php

namespace Andreskrip\SstatsApiClient\Resources;

class LsResource extends Resource
{
    public function list(array $params = []): array
    {
        return $this->get('/Ls/List', $params);
    }

    public function teams(array $params = []): array
    {
        return $this->get('/Ls/Teams', $params);
    }

    public function leagues(array $params = []): array
    {
        return $this->get('/Ls/Leagues', $params);
    }

    public function seasons(array $params = []): array
    {
        return $this->get('/Ls/Seasons', $params);
    }

    public function gameInfo(string $id): array
    {
        return $this->get('/Ls/GameInfo', ['id' => $id]);
    }
}