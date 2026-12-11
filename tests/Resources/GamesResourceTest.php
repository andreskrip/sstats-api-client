<?php

namespace Andreskrip\SstatsApiClient\Tests\Resources;

use Andreskrip\SstatsApiClient\Resources\GamesResource;
use Andreskrip\SstatsApiClient\Tests\ResourceTestCase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

class GamesResourceTest extends ResourceTestCase
{
    /** @throws RequestException|ConnectionException */
    public function test_list_sends_get_with_params(): void
    {
        $resource = new GamesResource($this->makeClient([$this->jsonResponse(['data' => []])]));
        $resource->list(['Today' => true, 'Limit' => 10]);

        $this->assertRequestMethod('GET');
        $this->assertRequestPath('/Games/list');
        $this->assertQueryParam('Today', 'true');
        $this->assertQueryParam('Limit', '10');
    }

    /** @throws RequestException|ConnectionException */
    public function test_find_sends_get_to_correct_path(): void
    {
        $payload = ['id' => 123];
        $resource = new GamesResource($this->makeClient([$this->jsonResponse(['data' => $payload])]));

        $result = $resource->find(123);

        $this->assertRequestMethod('GET');
        $this->assertRequestPath('/Games/123');
        $this->assertSame($payload, $result->all());
    }

    /** @throws RequestException|ConnectionException */
    public function test_find_accepts_flashscore_string_id(): void
    {
        $resource = new GamesResource($this->makeClient([$this->jsonResponse([])]));
        $resource->find('vyHkOT87');

        $this->assertRequestPath('/Games/vyHkOT87');
    }

    /** @throws RequestException|ConnectionException */
    public function test_glicko_sends_get_to_correct_path(): void
    {
        $resource = new GamesResource($this->makeClient([$this->jsonResponse([])]));
        $resource->glicko(456);

        $this->assertRequestPath('/Games/glicko/456');
    }

    /** @throws RequestException|ConnectionException */
    public function test_glicko_accepts_flashscore_string_id(): void
    {
        $resource = new GamesResource($this->makeClient([$this->jsonResponse([])]));
        $resource->glicko('vyHkOT87');

        $this->assertRequestPath('/Games/glicko/vyHkOT87');
    }

    /** @throws RequestException|ConnectionException */
    public function test_query_sends_post_with_body(): void
    {
        $resource = new GamesResource($this->makeClient([$this->jsonResponse([])]));
        $resource->query(['condition' => 'LeagueId = 9 AND Year = 2024']);

        $this->assertRequestMethod('POST');
        $this->assertRequestPath('/Games/query');
    }

    /** @throws RequestException|ConnectionException */
    public function test_last_games_stats_includes_game_id(): void
    {
        $resource = new GamesResource($this->makeClient([$this->jsonResponse(['home' => ['avgScore' => 1.1], 'away' => ['avgScore' => 0.9]])]));
        $stats = $resource->lastGamesStats(789, ['limit' => 5]);

        $this->assertSame(1.1, $stats['home']['avgScore']);
        $this->assertRequestPath('/Games/last-games-stats');
        $this->assertQueryParam('gameId', '789');
        $this->assertQueryParam('limit', '5');
    }

    /** @throws RequestException|ConnectionException */
    public function test_profits_includes_game_id(): void
    {
        $resource = new GamesResource($this->makeClient([$this->jsonResponse([])]));
        $resource->profits(321);

        $this->assertRequestPath('/Games/profits');
        $this->assertQueryParam('gameId', '321');
    }

    /** @throws RequestException|ConnectionException */
    public function test_injuries_includes_game_id(): void
    {
        $resource = new GamesResource($this->makeClient([$this->jsonResponse([])]));
        $resource->injuries(111);

        $this->assertRequestPath('/Games/injuries');
        $this->assertQueryParam('gameId', '111');
    }

    /** @throws RequestException|ConnectionException */
    public function test_season_table_sends_params(): void
    {
        $resource = new GamesResource($this->makeClient([$this->jsonResponse([])]));
        $resource->seasonTable(['league' => 'EPL', 'year' => 2024]);

        $this->assertRequestPath('/Games/season-table');
        $this->assertQueryParam('league', 'EPL');
    }

    /** @throws RequestException|ConnectionException */
    public function test_text_summary_returns_plain_text(): void
    {
        $text = "Home: Win 2.13\r\nTotal goals over 1.5: 1.62";
        $resource = new GamesResource($this->makeClient([Http::response($text, 200, ['Content-Type' => 'text/plain'])]));

        $this->assertSame($text, $resource->textSummary(555));
        $this->assertRequestPath('/Games/text-summary');
        $this->assertQueryParam('id', '555');
    }
}
