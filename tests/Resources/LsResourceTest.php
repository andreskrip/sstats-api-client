<?php

namespace Andreskrip\SstatsApiClient\Tests\Resources;

use Andreskrip\SstatsApiClient\Resources\LsResource;
use Andreskrip\SstatsApiClient\Tests\ResourceTestCase;

class LsResourceTest extends ResourceTestCase
{
    public function test_list_sends_correct_path(): void
    {
        $resource = new LsResource($this->makeClient([$this->jsonResponse([])]));
        $resource->list(['Live' => 1]);

        $this->assertRequestPath('/Ls/List');
        $this->assertQueryParam('Live', '1');
    }

    public function test_teams_sends_correct_path(): void
    {
        $resource = new LsResource($this->makeClient([$this->jsonResponse([])]));
        $resource->teams();

        $this->assertRequestPath('/Ls/Teams');
    }

    public function test_leagues_sends_correct_path(): void
    {
        $resource = new LsResource($this->makeClient([$this->jsonResponse([])]));
        $resource->leagues();

        $this->assertRequestPath('/Ls/Leagues');
    }

    public function test_seasons_sends_correct_path(): void
    {
        $resource = new LsResource($this->makeClient([$this->jsonResponse([])]));
        $resource->seasons();

        $this->assertRequestPath('/Ls/Seasons');
    }

    public function test_game_info_sends_id_as_param(): void
    {
        $resource = new LsResource($this->makeClient([$this->jsonResponse([])]));
        $resource->gameInfo('E9CvZaQE');

        $this->assertRequestPath('/Ls/GameInfo');
        $this->assertQueryParam('id', 'E9CvZaQE');
    }
}
