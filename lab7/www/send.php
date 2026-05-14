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

$title = 'Отправка заявки';
$message = '';
$isSuccess = false;

try {
    requireAutoload();
    require_once __DIR__ . '/QueueManager.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new RuntimeException('Нужно отправить форму методом POST.');
    }

    $name = trim((string) ($_POST['name'] ?? ''));
    $requestType = trim((string) ($_POST['request_type'] ?? ''));
    $comment = trim((string) ($_POST['comment'] ?? ''));

    if ($name === '' || $requestType === '') {
        throw new RuntimeException('Ошибка: имя и тип заявки обязательны.');
    }

    $queueManager = new QueueManager();
    $queueManager->publish([
        'name' => $name,
        'request_type' => $requestType,
        'comment' => $comment,
        'created_at' => date('Y-m-d H:i:s'),
    ]);

    $message = 'Заявка успешно отправлена в очередь RabbitMQ.';
    $isSuccess = true;
} catch (Throwable $exception) {
    $message = $exception->getMessage() === 'Ошибка подключения к RabbitMQ'
        ? 'Ошибка подключения к RabbitMQ'
        : $exception->getMessage();
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escape($title) ?></title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            color: #17202a;
        }

        main {
            max-width: 720px;
            margin: 0 auto;
            padding: 32px 20px;
        }

        .message {
            padding: 18px 20px;
            border-radius: 8px;
            background: <?= $isSuccess ? '#e7f7ec' : '#fdecea' ?>;
            border: 1px solid <?= $isSuccess ? '#9ed8ad' : '#f2a7a3' ?>;
        }

        a {
            display: inline-block;
            margin-top: 18px;
            color: #1769aa;
            font-weight: 700;
        }
    </style>
</head>
<body>
<main>
    <h1><?= escape($title) ?></h1>
    <div class="message"><?= escape($message) ?></div>
    <a href="index.php">Вернуться на главную страницу</a>
</main>
</body>
</html>
