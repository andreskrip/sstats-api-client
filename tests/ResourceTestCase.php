<?php

namespace Andreskrip\SstatsApiClient\Tests;

use Andreskrip\SstatsApiClient\SstatsServiceProvider;
use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Orchestra\Testbench\TestCase;

abstract class ResourceTestCase extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [SstatsServiceProvider::class];
    }

    /**
     * @param  array<int, PromiseInterface>  $responses
     */
    protected function makeClient(array $responses): PendingRequest
    {
        Http::fake(['*' => Http::sequence($responses)]);

        return Http::baseUrl('https://api.sstats.net');
    }

    protected function jsonResponse(mixed $data, int $status = 200): PromiseInterface
    {
        return Http::response($data, $status);
    }

    protected function lastRequest(): Request
    {
        return Http::recorded()->last()[0];
    }

    protected function assertRequestPath(string $expected): void
    {
        $this->assertSame($expected, '/' . ltrim($this->lastRequest()->uri()->path(), '/'));
    }

    protected function assertQueryParam(string $key, mixed $expected): void
    {
        $params = $this->lastRequest()->uri()->query()->all();
        $this->assertArrayHasKey($key, $params, "Query param '$key' missing");
        $this->assertEquals($expected, $params[$key]);
    }

    protected function assertRequestMethod(string $expected): void
    {
        $this->assertSame(strtoupper($expected), $this->lastRequest()->method());
    }
}
