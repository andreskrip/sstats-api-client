<?php

namespace Andreskrip\SstatsApiClient\Resources;

use GuzzleHttp\Client;

abstract class Resource
{
    public function __construct(protected Client $client) {}

    protected function get(string $path, array $query = []): mixed
    {
        $response = $this->client->get($path, ['query' => $this->normalizeQuery($query)]);

        return json_decode($response->getBody()->getContents(), true, flags: JSON_THROW_ON_ERROR);
    }

    protected function getRaw(string $path, array $query = []): string
    {
        $response = $this->client->get($path, ['query' => $this->normalizeQuery($query)]);

        return $response->getBody()->getContents();
    }

    protected function post(string $path, array $body = [], array $query = []): mixed
    {
        $response = $this->client->post($path, [
            'json'  => $body,
            'query' => $this->normalizeQuery($query),
        ]);

        return json_decode($response->getBody()->getContents(), true, flags: JSON_THROW_ON_ERROR);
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