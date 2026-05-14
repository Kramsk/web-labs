<?php

namespace App;

use GuzzleHttp\Client;

class ClickhouseExample
{
    private Client $client;

    public function __construct()
    {
        $this->client = ClientFactory::make('http://clickhouse:8123/');
    }

    public function query(string $sql): string
    {
        $response = $this->client->post('', [
            'body' => $sql,
            'headers' => [
                'Content-Type' => 'text/plain; charset=utf-8',
            ],
        ]);

        return trim((string) $response->getBody());
    }

    public function createTransportTable(): void
    {
        $this->query(
            "CREATE TABLE IF NOT EXISTS transport_trips (
                id UInt32,
                transport_type String,
                route String,
                passengers UInt32,
                duration_minutes UInt32,
                trip_date Date
            ) ENGINE = MergeTree()
            ORDER BY (trip_date, id)"
        );
    }

    public function insertTestData(): void
    {
        $this->query('TRUNCATE TABLE transport_trips');

        $this->query(
            "INSERT INTO transport_trips
            (id, transport_type, route, passengers, duration_minutes, trip_date) VALUES
            (1, 'Автобус', 'Маршрут 12', 35, 45, '2026-05-01'),
            (2, 'Трамвай', 'Маршрут 5', 42, 30, '2026-05-02'),
            (3, 'Троллейбус', 'Маршрут 7', 28, 40, '2026-05-03'),
            (4, 'Автобус', 'Маршрут 18', 50, 55, '2026-05-04'),
            (5, 'Метро', 'Линия 1', 120, 20, '2026-05-05'),
            (6, 'Трамвай', 'Маршрут 3', 33, 35, '2026-05-06')"
        );
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAllTrips(): array
    {
        return $this->parseJsonEachRow(
            $this->query(
                'SELECT id, transport_type, route, passengers, duration_minutes, trip_date
                FROM transport_trips
                ORDER BY trip_date DESC
                FORMAT JSONEachRow'
            )
        );
    }

    public function getTripsCount(): int
    {
        return (int) $this->query('SELECT count() FROM transport_trips');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getTripsByType(): array
    {
        return $this->parseJsonEachRow(
            $this->query(
                'SELECT transport_type, count() AS trips_count
                FROM transport_trips
                GROUP BY transport_type
                ORDER BY trips_count DESC
                FORMAT JSONEachRow'
            )
        );
    }

    public function getAverageDuration(): float
    {
        return (float) $this->query('SELECT avg(duration_minutes) FROM transport_trips');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function parseJsonEachRow(string $response): array
    {
        if ($response === '') {
            return [];
        }

        return array_map(
            static fn (string $line): array => json_decode($line, true, 512, JSON_THROW_ON_ERROR),
            preg_split('/\R/', $response, -1, PREG_SPLIT_NO_EMPTY)
        );
    }
}
