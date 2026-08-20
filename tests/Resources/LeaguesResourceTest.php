<?php

namespace Andreskrip\SstatsApiClient\Tests\Resources;

use Andreskrip\SstatsApiClient\Resources\LeaguesResource;
use Andreskrip\SstatsApiClient\Tests\ResourceTestCase;

class LeaguesResourceTest extends ResourceTestCase
{
    public function test_all_sends_get_to_correct_path(): void
    {
        $payload  = [['id' => 1, 'name' => 'Premier League']];
        $resource = new LeaguesResource($this->makeClient([$this->jsonResponse($payload)]));

        $result = $resource->all();

        $this->assertRequestMethod('GET');
        $this->assertRequestPath('/Leagues');
        $this->assertSame($payload, $result);
    }
}
