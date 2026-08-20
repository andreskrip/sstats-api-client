<?php

namespace Andreskrip\SstatsApiClient\Tests\Resources;

use Andreskrip\SstatsApiClient\Resources\ExcelResource;
use Andreskrip\SstatsApiClient\Tests\ResourceTestCase;

class ExcelResourceTest extends ResourceTestCase
{
    public function test_delux_sends_correct_path_and_defaults(): void
    {
        $resource = new ExcelResource($this->makeClient([$this->jsonResponse([])]));
        $resource->delux();

        $this->assertRequestMethod('GET');
        $this->assertRequestPath('/Excel/Delux');
        $this->assertQueryParam('dayOffset', '0');
        $this->assertQueryParam('timeZone', '3');
    }

    public function test_delux_sends_game_id_when_provided(): void
    {
        $resource = new ExcelResource($this->makeClient([$this->jsonResponse([])]));
        $resource->delux(gameId: 100);

        $this->assertQueryParam('gameId', '100');
    }

    public function test_football_calc_sends_correct_path(): void
    {
        $resource = new ExcelResource($this->makeClient([$this->jsonResponse([])]));
        $resource->footballCalc();

        $this->assertRequestPath('/Excel/FootballCalc');
    }

    public function test_results_sends_ids_and_header(): void
    {
        $resource = new ExcelResource($this->makeClient([$this->jsonResponse([])]));
        $resource->results('1,2,3', true);

        $this->assertRequestPath('/Excel/Results');
        $this->assertQueryParam('id', '1,2,3');
        $this->assertQueryParam('header', 'true');
    }
}
