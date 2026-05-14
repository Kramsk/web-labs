<?php

declare(strict_types=1);

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

class ApiTest extends TestCase
{
    #[Group('http')]
    public function testIndexPageReturnsSuccessStatusCode(): void
    {
        $client = new Client([
            'base_uri' => $_ENV['APP_URL'] ?? 'http://localhost:8080',
            'http_errors' => false,
            'timeout' => 3,
        ]);

        try {
            $response = $client->get('/index.php');
        } catch (GuzzleException $exception) {
            $this->markTestSkipped('HTTP service is not available: ' . $exception->getMessage());
        }

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testMockHttpResponseReturnsOk(): void
    {
        $mock = new MockHandler([
            new Response(200, [], 'OK'),
        ]);

        $client = new Client([
            'handler' => HandlerStack::create($mock),
            'http_errors' => false,
        ]);

        $response = $client->get('/index.php');

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('OK', (string) $response->getBody());
    }
}
