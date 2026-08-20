<?php

namespace Andreskrip\SstatsApiClient\Tests\Resources;

use Andreskrip\SstatsApiClient\Resources\PariResource;
use Andreskrip\SstatsApiClient\Tests\ResourceTestCase;

class PariResourceTest extends ResourceTestCase
{
    public function test_countries_sends_correct_path(): void
    {
        $resource = new PariResource($this->makeClient([$this->jsonResponse([])]));
        $resource->countries();

        $this->assertRequestPath('/Pari/countries');
    }

    public function test_league_sends_id_in_path(): void
    {
        $resource = new PariResource($this->makeClient([$this->jsonResponse([])]));
        $resource->league(10);

        $this->assertRequestPath('/Pari/league/10');
    }

    public function test_match_sends_event_id_in_path(): void
    {
        $resource = new PariResource($this->makeClient([$this->jsonResponse([])]));
        $resource->match(777);

        $this->assertRequestPath('/Pari/match/777');
    }

    public function test_odds_history_sends_event_id_in_path(): void
    {
        $resource = new PariResource($this->makeClient([$this->jsonResponse([])]));
        $resource->oddsHistory(888);

        $this->assertRequestPath('/Pari/odds/history/888');
    }

    public function test_events_sends_match_id_in_path(): void
    {
        $resource = new PariResource($this->makeClient([$this->jsonResponse([])]));
        $resource->events(555);

        $this->assertRequestPath('/Pari/events/555');
    }

    public function test_odds_market_types_sends_correct_path(): void
    {
        $resource = new PariResource($this->makeClient([$this->jsonResponse([])]));
        $resource->oddsMarketTypes();

        $this->assertRequestPath('/Pari/odds/market-types');
    }

    public function test_event_types_sends_correct_path(): void
    {
        $resource = new PariResource($this->makeClient([$this->jsonResponse([])]));
        $resource->eventTypes();

        $this->assertRequestPath('/Pari/events/types');
    }
}
