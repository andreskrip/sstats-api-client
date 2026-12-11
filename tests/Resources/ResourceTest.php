<?php

namespace Andreskrip\SstatsApiClient\Tests\Resources;

use Andreskrip\SstatsApiClient\Exceptions\SstatsApiException;
use Andreskrip\SstatsApiClient\Resources\GamesResource;
use Andreskrip\SstatsApiClient\Tests\ResourceTestCase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use JsonException;
use PHPUnit\Framework\Attributes\DataProvider;

class ResourceTest extends ResourceTestCase
{
    /** @throws RequestException|ConnectionException */
    public function test_get_returns_data_key_as_collection(): void
    {
        $resource = new GamesResource($this->makeClient([
            $this->jsonResponse(['status' => 'OK', 'data' => [['id' => 1], ['id' => 2]]]),
        ]));

        $result = $resource->list();

        $this->assertSame([['id' => 1], ['id' => 2]], $result->all());
    }

    /** @throws RequestException|ConnectionException */
    #[DataProvider('errorStatusMethods')]
    public function test_throws_on_error_status(string $method): void
    {
        $resource = new GamesResource($this->makeClient([
            $this->jsonResponse(['status' => 'error', 'data' => null, 'message' => 'Not enough history']),
        ]));

        $this->expectException(SstatsApiException::class);
        $this->expectExceptionMessage('Not enough history');

        $resource->$method(1);
    }

    public static function errorStatusMethods(): array
    {
        return ['get' => ['glicko'], 'getRaw' => ['textSummary']];
    }

    /** @throws RequestException|ConnectionException */
    public function test_get_returns_empty_collection_when_data_missing(): void
    {
        $resource = new GamesResource($this->makeClient([
            $this->jsonResponse(['status' => 'OK', 'data' => null]),
        ]));

        $result = $resource->glicko(1);

        $this->assertTrue($result->isEmpty());
    }

    /** @throws RequestException|ConnectionException */
    public function test_get_throws_on_malformed_json_response(): void
    {
        $resource = new GamesResource($this->makeClient([Http::response('not json', 200)]));

        $this->expectException(JsonException::class);

        $resource->glicko(1);
    }

    /** @throws RequestException|ConnectionException */
    public function test_get_throws_sstats_exception_on_error_status_even_with_http_error(): void
    {
        $resource = new GamesResource($this->makeClient([
            $this->jsonResponse(['status' => 'error', 'data' => null, 'message' => 'Not enough history'], 500),
        ]));

        $this->expectException(SstatsApiException::class);
        $this->expectExceptionMessage('Not enough history');

        $resource->glicko(1);
    }
}
