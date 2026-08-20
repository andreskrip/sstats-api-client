<?php

namespace Andreskrip\SstatsApiClient\Resources;

class ExcelResource extends Resource
{
    public function delux(?int $gameId = null, int $dayOffset = 0, int $timeZone = 3): mixed
    {
        return $this->get('/Excel/Delux', [
            'gameId'     => $gameId,
            'dayOffset'  => $dayOffset,
            'timeZone'   => $timeZone,
        ]);
    }

    public function footballCalc(?int $gameId = null, int $dayOffset = 0, int $timeZone = 3): mixed
    {
        return $this->get('/Excel/FootballCalc', [
            'gameId'    => $gameId,
            'dayOffset' => $dayOffset,
            'timeZone'  => $timeZone,
        ]);
    }

    public function results(string $ids, bool $header = false): mixed
    {
        return $this->get('/Excel/Results', [
            'id'     => $ids,
            'header' => $header,
        ]);
    }
}