<?php

namespace Andreskrip\SstatsApiClient\Tests\Resources;

use Andreskrip\SstatsApiClient\Resources\SeasonsResource;
use Andreskrip\SstatsApiClient\Tests\ResourceTestCase;

class SeasonsResourceTest extends ResourceTestCase
{
    public function test_standings_sends_params(): void
    {
        $resource = new SeasonsResource($this->makeClient([$this->jsonResponse([])]));
        $resource->standings(['leagueId' => 2, 'year' => 2024]);

        $this->assertRequestMethod('GET');
        $this->assertRequestPath('/Seasons/standings');
        $this->assertQueryParam('leagueId', '2');
        $this->assertQueryParam('year', '2024');
    }
}
