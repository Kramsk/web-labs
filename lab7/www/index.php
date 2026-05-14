<?php

declare(strict_types=1);

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function requireAutoload(): void
{
    $paths = [
        __DIR__ . '/vendor/autoload.php',
        __DIR__ . '/../vendor/autoload.php',
        '/opt/vendor/autoload.php',
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }

    throw new RuntimeException('Не удалось подключить vendor/autoload.php');
}

$queueStats = null;
$queueError = null;
$processedLogPath = __DIR__ . '/processed_rabbit.log';
$processedLog = file_exists($processedLogPath) ? (string) file_get_contents($processedLogPath) : '';

try {
    requireAutoload();
    require_once __DIR__ . '/QueueManager.php';

    $queueManager = new QueueManager();
    $queueStats = $queueManager->getQueueStats();
} catch (Throwable $exception) {
    $queueError = $exception->getMessage() === 'Ошибка подключения к RabbitMQ'
        ? 'Ошибка подключения к RabbitMQ'
        : 'Ошибка подключения к RabbitMQ';
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Лабораторная работа №7</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            color: #17202a;
        }

        main {
            max-width: 920px;
            margin: 0 auto;
            padding: 32px 20px;
        }

        h1 {
            margin: 0 0 12px;
            font-size: 32px;
        }

        .section {
            margin-top: 24px;
            padding: 24px;
            background: #ffffff;
            border: 1px solid #d6dde5;
            border-radius: 8px;
        }

        label {
            display: block;
            margin-bottom: 16px;
            font-weight: 700;
        }

        input,
        textarea {
            box-sizing: border-box;
            width: 100%;
            margin-top: 6px;
            padding: 10px 12px;
            border: 1px solid #aeb8c4;
            border-radius: 6px;
            font: inherit;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        button {
            padding: 11px 18px;
            border: 0;
            border-radius: 6px;
            background: #1769aa;
            color: #ffffff;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        button:hover {
            background: #115484;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 16px;
        }

        .stat {
            padding: 16px;
            border: 1px solid #d6dde5;
            border-radius: 8px;
            background: #f8fafc;
        }

        .stat strong {
            display: block;
            margin-bottom: 8px;
        }

        .error {
            padding: 14px 16px;
            border: 1px solid #f2a7a3;
            border-radius: 8px;
            background: #fdecea;
            color: #8a1c14;
        }

        pre {
            overflow: auto;
            min-height: 96px;
            padding: 16px;
            border: 1px solid #d6dde5;
            border-radius: 8px;
            background: #101820;
            color: #f4f6f8;
            white-space: pre-wrap;
        }
    </style>
</head>
<body>
<main>
    <h1>Лабораторная работа №7</h1>
    <p>Вариант 10 — RabbitMQ</p>
    <p>Асинхронная обработка заявок через очередь сообщений</p>

    <section class="section">
        <h2>Отправка заявки</h2>
        <form method="post" action="send.php">
            <label>
                Имя
                <input type="text" name="name" required>
            </label>

            <label>
                Действие / тип заявки
                <input type="text" name="request_type" required>
            </label>

            <label>
                Комментарий
                <textarea name="comment"></textarea>
            </label>

            <button type="submit">Отправить в очередь</button>
        </form>
    </section>

    <section class="section">
        <h2>Статистика очередей</h2>

        <?php if ($queueError !== null): ?>
            <div class="error"><?= escape($queueError) ?></div>
        <?php elseif (is_array($queueStats)): ?>
            <div class="stats">
                <div class="stat">
                    <strong><?= escape((string) $queueStats['main']['name']) ?></strong>
                    <div>Сообщений: <?= escape((string) $queueStats['main']['messages']) ?></div>
                    <div>Consumer'ов: <?= escape((string) $queueStats['main']['consumers']) ?></div>
                </div>

                <div class="stat">
                    <strong><?= escape((string) $queueStats['error']['name']) ?></strong>
                    <div>Сообщений: <?= escape((string) $queueStats['error']['messages']) ?></div>
                    <div>Consumer'ов: <?= escape((string) $queueStats['error']['consumers']) ?></div>
                </div>
            </div>
        <?php endif; ?>
    </section>

    <section class="section">
        <h2>processed_rabbit.log</h2>
        <pre><?= trim($processedLog) !== '' ? escape($processedLog) : 'Пока нет обработанных сообщений.' ?></pre>
    </section>
</main>
</body>
</html>
