<?php

namespace Andreskrip\SstatsApiClient\Resources;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;

class ExcelResource extends Resource
{
    /** @throws RequestException|ConnectionException */
    public function delux(?int $gameId = null, int $dayOffset = 0, int $timeZone = 3): string
    {
        return $this->getRaw('/Excel/Delux', [
            'gameId'     => $gameId,
            'dayOffset'  => $dayOffset,
            'timeZone'   => $timeZone,
        ]);
    }

    /** @throws RequestException|ConnectionException */
    public function footballCalc(?int $gameId = null, int $dayOffset = 0, int $timeZone = 3): string
    {
        return $this->getRaw('/Excel/FootballCalc', [
            'gameId'    => $gameId,
            'dayOffset' => $dayOffset,
            'timeZone'  => $timeZone,
        ]);
    }

    /** @throws RequestException|ConnectionException */
    public function results(string $ids, bool $header = true): string
    {
        return $this->getRaw('/Excel/Results', [
            'id'     => $ids,
            'header' => $header,
        ]);
    }
}