<?php

require __DIR__ . '/vendor/autoload.php';

use App\ClickhouseExample;
use App\ElasticExample;
use App\RedisExample;

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$redisResult = [
    'status' => 'error',
    'message' => 'Redis не проверялся.',
    'key' => 'framework',
    'value' => null,
];

$elasticResult = [
    'status' => 'error',
    'message' => 'Elasticsearch не проверялся.',
    'document_id' => 'transport-demo-1',
    'hits_count' => 0,
];

$clickhouseResult = [
    'status' => 'error',
    'message' => 'ClickHouse не проверялся.',
];

$trips = [];
$tripsCount = 0;
$tripsByType = [];
$averageDuration = 0.0;

try {
    $redis = new RedisExample();
    $redis->setValue('framework', 'predis');

    $redisResult = [
        'status' => 'ok',
        'message' => 'Данные успешно записаны и прочитаны из Redis.',
        'key' => 'framework',
        'value' => $redis->getValue('framework'),
    ];
} catch (Throwable $exception) {
    $redisResult['message'] = 'Redis недоступен: ' . $exception->getMessage();
}

try {
    $elastic = new ElasticExample();
    $indexResponse = $elastic->indexDocument('lab6_transport_demo', 'transport-demo-1', [
        'variant' => 10,
        'topic' => 'Транспорт',
        'storage' => 'Elasticsearch',
        'description' => 'Демонстрационный документ для лабораторной работы №6',
    ]);
    $searchResponse = $elastic->search('lab6_transport_demo', [
        'query' => [
            'match' => [
                'topic' => 'Транспорт',
            ],
        ],
    ]);

    $elasticResult = [
        'status' => 'ok',
        'message' => 'Документ успешно добавлен и найден в Elasticsearch.',
        'document_id' => $indexResponse['_id'] ?? 'transport-demo-1',
        'hits_count' => $searchResponse['hits']['total']['value'] ?? count($searchResponse['hits']['hits'] ?? []),
    ];
} catch (Throwable $exception) {
    $elasticResult['message'] = 'Elasticsearch недоступен: ' . $exception->getMessage();
}

try {
    $clickhouse = new ClickhouseExample();
    $clickhouse->createTransportTable();
    $clickhouse->insertTestData();
    $trips = $clickhouse->getAllTrips();
    $tripsCount = $clickhouse->getTripsCount();
    $tripsByType = $clickhouse->getTripsByType();
    $averageDuration = $clickhouse->getAverageDuration();

    $clickhouseResult = [
        'status' => 'ok',
        'message' => 'Таблица создана, тестовые данные загружены, аналитика рассчитана.',
    ];
} catch (Throwable $exception) {
    $clickhouseResult['message'] = 'ClickHouse недоступен: ' . $exception->getMessage();
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Лабораторная работа №6</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #f5f7fb;
            --surface: #ffffff;
            --text: #172033;
            --muted: #5d6678;
            --line: #d9dfeb;
            --accent: #206bc4;
            --ok: #217a46;
            --error: #b42318;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.5;
        }

        main {
            width: min(1120px, calc(100% - 32px));
            margin: 0 auto;
            padding: 32px 0 48px;
        }

        header {
            margin-bottom: 24px;
        }

        h1,
        h2,
        h3 {
            margin: 0;
            line-height: 1.2;
        }

        h1 {
            font-size: 38px;
        }

        h2 {
            font-size: 22px;
            margin-bottom: 14px;
        }

        h3 {
            font-size: 17px;
            margin-bottom: 10px;
        }

        p {
            margin: 8px 0 0;
        }

        .meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 12px;
            margin-top: 18px;
        }

        .panel,
        .metric,
        .status {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
        }

        .panel {
            padding: 20px;
            margin-top: 18px;
            overflow-x: auto;
        }

        .metric {
            padding: 16px;
        }

        .metric span,
        .status span {
            display: block;
            color: var(--muted);
            font-size: 14px;
        }

        .metric strong {
            display: block;
            margin-top: 4px;
            font-size: 24px;
        }

        .status {
            padding: 14px 16px;
            margin-top: 12px;
        }

        .status.ok {
            border-color: rgba(33, 122, 70, 0.32);
        }

        .status.error {
            border-color: rgba(180, 35, 24, 0.32);
        }

        .status strong {
            color: var(--ok);
        }

        .status.error strong {
            color: var(--error);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 720px;
        }

        th,
        td {
            padding: 10px 12px;
            border-bottom: 1px solid var(--line);
            text-align: left;
            vertical-align: top;
        }

        th {
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
        }

        tbody tr:hover {
            background: #eef4ff;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 14px;
        }

        .muted {
            color: var(--muted);
        }

        .pill {
            display: inline-flex;
            align-items: center;
            min-height: 28px;
            padding: 3px 10px;
            border: 1px solid var(--line);
            border-radius: 999px;
            background: #eef4ff;
            color: var(--accent);
            font-size: 14px;
            font-weight: 700;
        }

        @media (max-width: 640px) {
            h1 {
                font-size: 30px;
            }
        }
    </style>
</head>
<body>
<main>
    <header>
        <span class="pill">ClickHouse HTTP API + Guzzle</span>
        <h1>Лабораторная работа №6</h1>
        <p class="muted">Изучение Redis, Elasticsearch, ClickHouse и взаимодействие с ними через API с помощью GuzzleClient.</p>

        <div class="meta">
            <div class="metric">
                <span>Вариант</span>
                <strong>№10 — Транспорт</strong>
            </div>
            <div class="metric">
                <span>Основная база данных</span>
                <strong>ClickHouse</strong>
            </div>
            <div class="metric">
                <span>Таблица</span>
                <strong>transport_trips</strong>
            </div>
        </div>
    </header>

    <section class="panel">
        <h2>Результат ClickHouse</h2>
        <div class="status <?= e($clickhouseResult['status']) ?>">
            <strong><?= e($clickhouseResult['status'] === 'ok' ? 'Успешно' : 'Ошибка') ?></strong>
            <span><?= e($clickhouseResult['message']) ?></span>
        </div>
    </section>

    <section class="panel">
        <h2>Аналитика поездок</h2>
        <div class="grid">
            <div class="metric">
                <span>Общее количество поездок</span>
                <strong><?= e($tripsCount) ?></strong>
            </div>
            <div class="metric">
                <span>Средняя длительность</span>
                <strong><?= e(number_format($averageDuration, 2, ',', ' ')) ?> мин.</strong>
            </div>
        </div>
    </section>

    <section class="panel">
        <h2>Все поездки</h2>
        <?php if ($trips === []): ?>
            <p class="muted">Данные о поездках не получены.</p>
        <?php else: ?>
            <table>
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Тип транспорта</th>
                    <th>Маршрут</th>
                    <th>Пассажиры</th>
                    <th>Длительность, мин.</th>
                    <th>Дата</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($trips as $trip): ?>
                    <tr>
                        <td><?= e($trip['id'] ?? '') ?></td>
                        <td><?= e($trip['transport_type'] ?? '') ?></td>
                        <td><?= e($trip['route'] ?? '') ?></td>
                        <td><?= e($trip['passengers'] ?? '') ?></td>
                        <td><?= e($trip['duration_minutes'] ?? '') ?></td>
                        <td><?= e($trip['trip_date'] ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <section class="panel">
        <h2>Количество поездок по типу транспорта</h2>
        <?php if ($tripsByType === []): ?>
            <p class="muted">Агрегированные данные не получены.</p>
        <?php else: ?>
            <table>
                <thead>
                <tr>
                    <th>Тип транспорта</th>
                    <th>Количество поездок</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($tripsByType as $row): ?>
                    <tr>
                        <td><?= e($row['transport_type'] ?? '') ?></td>
                        <td><?= e($row['trips_count'] ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <section class="panel">
        <h2>Демонстрация Redis</h2>
        <div class="status <?= e($redisResult['status']) ?>">
            <strong><?= e($redisResult['status'] === 'ok' ? 'Успешно' : 'Ошибка') ?></strong>
            <span><?= e($redisResult['message']) ?></span>
        </div>
        <p><b>Ключ:</b> <?= e($redisResult['key']) ?></p>
        <p><b>Значение:</b> <?= e($redisResult['value'] ?? '') ?></p>
    </section>

    <section class="panel">
        <h2>Демонстрация Elasticsearch</h2>
        <div class="status <?= e($elasticResult['status']) ?>">
            <strong><?= e($elasticResult['status'] === 'ok' ? 'Успешно' : 'Ошибка') ?></strong>
            <span><?= e($elasticResult['message']) ?></span>
        </div>
        <p><b>ID документа:</b> <?= e($elasticResult['document_id']) ?></p>
        <p><b>Найдено документов:</b> <?= e($elasticResult['hits_count']) ?></p>
    </section>
</main>
</body>
</html>
