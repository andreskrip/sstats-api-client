<?php

namespace Andreskrip\SstatsApiClient\Tests\Resources;

use Andreskrip\SstatsApiClient\Resources\TeamsResource;
use Andreskrip\SstatsApiClient\Tests\ResourceTestCase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;

class TeamsResourceTest extends ResourceTestCase
{
    /** @throws RequestException|ConnectionException */
    public function test_list_sends_get_with_params(): void
    {
        $resource = new TeamsResource($this->makeClient([$this->jsonResponse([])]));
        $resource->list(['leagueId' => 3]);

        $this->assertRequestMethod('GET');
        $this->assertRequestPath('/Teams/list');
        $this->assertQueryParam('leagueId', '3');
    }

    /** @throws RequestException|ConnectionException */
    public function test_find_sends_id_in_path(): void
    {
        $payload  = ['id' => 7, 'name' => 'Arsenal'];
        $resource = new TeamsResource($this->makeClient([$this->jsonResponse(['data' => $payload])]));

        $result = $resource->find(7);

        $this->assertRequestPath('/Teams/7');
        $this->assertSame($payload, $result->all());
    }
}
