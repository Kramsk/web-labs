<?php

namespace App;

use GuzzleHttp\Client;

class ElasticExample
{
    private Client $client;

    public function __construct()
    {
        $this->client = ClientFactory::make('http://elasticsearch:9200/');
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function indexDocument(string $index, string $id, array $data): array
    {
        $response = $this->client->put(sprintf('%s/_doc/%s', $index, $id), [
            'json' => $data,
            'query' => [
                'refresh' => 'true',
            ],
        ]);

        return json_decode((string) $response->getBody(), true, 512, JSON_THROW_ON_ERROR);
    }

    /**
     * @param array<string, mixed> $query
     * @return array<string, mixed>
     */
    public function search(string $index, array $query): array
    {
        $response = $this->client->post(sprintf('%s/_search', $index), [
            'json' => $query,
        ]);

        return json_decode((string) $response->getBody(), true, 512, JSON_THROW_ON_ERROR);
    }
}
