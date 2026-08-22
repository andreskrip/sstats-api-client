<?php

namespace Andreskrip\SstatsApiClient\Tests\Resources;

use Andreskrip\SstatsApiClient\Resources\OddsResource;
use Andreskrip\SstatsApiClient\Tests\ResourceTestCase;

class OddsResourceTest extends ResourceTestCase
{
    public function test_bookmakers_sends_get_to_correct_path(): void
    {
        $resource = new OddsResource($this->makeClient([$this->jsonResponse([])]));
        $resource->bookmakers();

        $this->assertRequestMethod('GET');
        $this->assertRequestPath('/Odds/bookmakers');
    }

    public function test_for_game_sends_game_id_in_path(): void
    {
        $resource = new OddsResource($this->makeClient([$this->jsonResponse([])]));
        $resource->forGame(999);

        $this->assertRequestPath('/Odds/999');
    }

    public function test_live_for_game_sends_correct_path(): void
    {
        $resource = new OddsResource($this->makeClient([$this->jsonResponse([])]));
        $resource->liveForGame(123);

        $this->assertRequestPath('/Odds/live/123');
    }

    public function test_live_changes_sends_correct_path(): void
    {
        $resource = new OddsResource($this->makeClient([$this->jsonResponse([])]));
        $resource->liveChanges(456);

        $this->assertRequestPath('/Odds/live-changes/456');
    }

    public function test_prematch_markets_sends_correct_path(): void
    {
        $resource = new OddsResource($this->makeClient([$this->jsonResponse([])]));
        $resource->prematchMarkets();

        $this->assertRequestPath('/Odds/prematch-markets');
    }

    public function test_live_markets_sends_correct_path(): void
    {
        $resource = new OddsResource($this->makeClient([$this->jsonResponse([])]));
        $resource->liveMarkets();

        $this->assertRequestPath('/Odds/live-markets');
    }

    public function test_live_changes_updates_only_sends_correct_path(): void
    {
        $resource = new OddsResource($this->makeClient([$this->jsonResponse([])]));
        $resource->liveChangesUpdatesOnly(123);

        $this->assertRequestMethod('GET');
        $this->assertRequestPath('/Odds/live-changes/updates-only');
        $this->assertQueryParam('gameId', '123');
    }

}
