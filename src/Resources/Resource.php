<?php

namespace Andreskrip\SstatsApiClient\Resources;

use Andreskrip\SstatsApiClient\Exceptions\SstatsApiException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Collection;

abstract class Resource
{
    public function __construct(protected PendingRequest $client)
    {
    }

    /** @throws RequestException|ConnectionException */
    protected function get(string $path, array $query = [], ?string $key = 'data'): Collection
    {
        $response = $this->client->get($path, $this->normalizeQuery($query));

        return $this->toCollection($response, $key);
    }

    /** @throws RequestException|ConnectionException */
    protected function getRaw(string $path, array $query = []): string
    {
        $response = $this->client->get($path, $this->normalizeQuery($query));

        // Plain-text endpoints still report errors in the JSON {status, message} envelope.
        $this->throwIfApiError($response);

        return $response->throw()->body();
    }

    /** @throws RequestException|ConnectionException */
    protected function post(string $path, array $body = [], string $key = 'data'): Collection
    {
        $response = $this->client->post($path, $body);

        return $this->toCollection($response, $key);
    }

    /** @throws RequestException */
    private function toCollection(Response $response, ?string $key): Collection
    {
        $this->throwIfApiError($response, JSON_THROW_ON_ERROR);

        return $response->throw()->collect(key: $key, flags: JSON_THROW_ON_ERROR);
    }

    private function throwIfApiError(Response $response, ?int $flags = null): void
    {
        if ($response->json(key: 'status', flags: $flags) === 'error') {
            throw new SstatsApiException($response->json('message') ?? 'SStats API returned an error response.');
        }
    }

    private function normalizeQuery(array $params): array
    {
        $result = [];
        foreach ($params as $key => $value) {
            if ($value === null) {
                continue;
            }
            $result[$key] = is_bool($value) ? ($value ? 'true' : 'false') : $value;
        }
        return $result;
    }
}
