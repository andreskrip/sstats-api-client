<?php

namespace Andreskrip\SstatsApiClient\Tests\Resources;

use Andreskrip\SstatsApiClient\Resources\PlayersResource;
use Andreskrip\SstatsApiClient\Tests\ResourceTestCase;

class PlayersResourceTest extends ResourceTestCase
{
    public function test_find_sends_name_as_query_param(): void
    {
        $resource = new PlayersResource($this->makeClient([$this->jsonResponse([])]));
        $resource->find('Messi');

        $this->assertRequestPath('/Players/find');
        $this->assertQueryParam('name', 'Messi');
    }

    public function test_show_sends_id_in_path(): void
    {
        $resource = new PlayersResource($this->makeClient([$this->jsonResponse([])]));
        $resource->show(42);

        $this->assertRequestPath('/Players/42');
    }

    public function test_list_sends_params(): void
    {
        $resource = new PlayersResource($this->makeClient([$this->jsonResponse([])]));
        $resource->list(['teamId' => 5]);

        $this->assertRequestPath('/Players/list');
        $this->assertQueryParam('teamId', '5');
    }

    public function test_events_sends_id_in_path(): void
    {
        $resource = new PlayersResource($this->makeClient([$this->jsonResponse([])]));
        $resource->events(99);

        $this->assertRequestPath('/Players/99/events');
    }
}
