<?php

namespace App;

use Predis\Client as RedisClient;

class RedisExample
{
    private RedisClient $client;

    public function __construct()
    {
        $this->client = new RedisClient('tcp://redis:6379');
    }

    public function setValue(string $key, string $value): string
    {
        return (string) $this->client->set($key, $value);
    }

    public function getValue(string $key): ?string
    {
        $value = $this->client->get($key);

        return $value === null ? null : (string) $value;
    }
}
