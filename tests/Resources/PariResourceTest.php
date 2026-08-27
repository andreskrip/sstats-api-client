<?php

namespace Andreskrip\SstatsApiClient\Tests\Resources;

use Andreskrip\SstatsApiClient\Resources\PariResource;
use Andreskrip\SstatsApiClient\Tests\ResourceTestCase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;

class PariResourceTest extends ResourceTestCase
{
    /** @throws RequestException|ConnectionException */
    public function test_countries_sends_correct_path(): void
    {
        $resource = new PariResource($this->makeClient([$this->jsonResponse([])]));
        $resource->countries();

        $this->assertRequestPath('/Pari/countries');
    }

    /** @throws RequestException|ConnectionException */
    public function test_leagues_sends_correct_path_and_params(): void
    {
        $resource = new PariResource($this->makeClient([$this->jsonResponse([])]));
        $resource->leagues(['countryId' => 1, 'limit' => 50]);

        $this->assertRequestPath('/Pari/leagues');
        $this->assertQueryParam('countryId', '1');
        $this->assertQueryParam('limit', '50');
    }

    /** @throws RequestException|ConnectionException */
    public function test_league_sends_id_in_path(): void
    {
        $resource = new PariResource($this->makeClient([$this->jsonResponse([])]));
        $resource->league(10);

        $this->assertRequestPath('/Pari/league/10');
    }

    /** @throws RequestException|ConnectionException */
    public function test_matches_sends_correct_path_and_params(): void
    {
        $resource = new PariResource($this->makeClient([$this->jsonResponse([])]));
        $resource->matches(['leagueId' => 39]);

        $this->assertRequestPath('/Pari/matches');
        $this->assertQueryParam('leagueId', '39');
    }

    /** @throws RequestException|ConnectionException */
    public function test_match_sends_event_id_in_path(): void
    {
        $resource = new PariResource($this->makeClient([$this->jsonResponse([])]));
        $resource->match(777);

        $this->assertRequestPath('/Pari/match/777');
    }

    /** @throws RequestException|ConnectionException */
    public function test_odds_history_sends_event_id_in_path(): void
    {
        $resource = new PariResource($this->makeClient([$this->jsonResponse([])]));
        $resource->oddsHistory(888);

        $this->assertRequestPath('/Pari/odds/history/888');
    }

    /** @throws RequestException|ConnectionException */
    public function test_events_sends_match_id_in_path(): void
    {
        $resource = new PariResource($this->makeClient([$this->jsonResponse([])]));
        $resource->events(555);

        $this->assertRequestPath('/Pari/events/555');
    }

    /** @throws RequestException|ConnectionException */
    public function test_teams_sends_correct_path_and_params(): void
    {
        $resource = new PariResource($this->makeClient([$this->jsonResponse([])]));
        $resource->teams(['countryId' => 1]);

        $this->assertRequestPath('/Pari/teams');
        $this->assertQueryParam('countryId', '1');
    }

    /** @throws RequestException|ConnectionException */
    public function test_odds_market_types_sends_correct_path(): void
    {
        $resource = new PariResource($this->makeClient([$this->jsonResponse([])]));
        $resource->oddsMarketTypes();

        $this->assertRequestPath('/Pari/odds/market-types');
    }

    /** @throws RequestException|ConnectionException */
    public function test_event_types_sends_correct_path(): void
    {
        $resource = new PariResource($this->makeClient([$this->jsonResponse([])]));
        $resource->eventTypes();

        $this->assertRequestPath('/Pari/events/types');
    }
}
