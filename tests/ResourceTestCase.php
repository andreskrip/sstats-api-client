<?php

namespace Andreskrip\SstatsApiClient\Tests;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

abstract class ResourceTestCase extends TestCase
{
    /** @var array<int, array{request: RequestInterface}> */
    protected array $history = [];

    protected function makeClient(array $responses): Client
    {
        $this->history = [];

        $mock  = new MockHandler($responses);
        $stack = HandlerStack::create($mock);
        $stack->push(Middleware::history($this->history));

        return new Client([
            'base_uri' => 'https://api.sstats.net',
            'handler'  => $stack,
        ]);
    }

    protected function jsonResponse(mixed $data, int $status = 200): Response
    {
        return new Response($status, ['Content-Type' => 'application/json'], json_encode($data));
    }

    protected function lastRequest(): RequestInterface
    {
        return $this->history[array_key_last($this->history)]['request'];
    }

    protected function assertRequestPath(string $expected): void
    {
        $this->assertSame($expected, $this->lastRequest()->getUri()->getPath());
    }

    protected function assertQueryParam(string $key, mixed $expected): void
    {
        parse_str($this->lastRequest()->getUri()->getQuery(), $params);
        $this->assertArrayHasKey($key, $params, "Query param '{$key}' missing");
        $this->assertEquals($expected, $params[$key]);
    }

    protected function assertRequestMethod(string $expected): void
    {
        $this->assertSame(strtoupper($expected), $this->lastRequest()->getMethod());
    }
}
