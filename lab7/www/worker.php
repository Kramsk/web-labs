<?php

declare(strict_types=1);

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

function getMessageLimit(array $argv): int
{
    foreach ($argv as $argument) {
        if ($argument === '--once') {
            return 1;
        }

        if (str_starts_with($argument, '--limit=')) {
            return max(0, (int) substr($argument, 8));
        }
    }

    return 0;
}

function writeProcessedLog(string $line): void
{
    file_put_contents(__DIR__ . '/processed_rabbit.log', $line . PHP_EOL, FILE_APPEND | LOCK_EX);
}

function formatPayload(array $payload): string
{
    return sprintf(
        'name=%s; request_type=%s; comment=%s; created_at=%s',
        (string) ($payload['name'] ?? ''),
        (string) ($payload['request_type'] ?? ''),
        (string) ($payload['comment'] ?? ''),
        (string) ($payload['created_at'] ?? '')
    );
}

function shouldFailProcessing(array $payload): bool
{
    $requestType = strtolower(trim((string) ($payload['request_type'] ?? '')));

    return in_array($requestType, ['error', 'fail'], true);
}

try {
    requireAutoload();
    require_once __DIR__ . '/QueueManager.php';

    $limit = getMessageLimit($argv);
    $queueManager = new QueueManager();

    echo 'Worker запущен. Ожидание сообщений...' . PHP_EOL;

    $queueManager->consume(
        function (array $payload, string $rawBody): void {
            echo 'Получено сообщение: ' . $rawBody . PHP_EOL;
            sleep(2);

            if (shouldFailProcessing($payload)) {
                throw new RuntimeException('Тестовая ошибка обработки заявки.');
            }

            $logLine = sprintf('[%s] Обработано: %s', date('Y-m-d H:i:s'), formatPayload($payload));
            writeProcessedLog($logLine);

            echo 'Сообщение обработано.' . PHP_EOL;
        },
        function (
            Throwable $exception,
            ?array $payload,
            string $rawBody,
            ?Throwable $errorQueueException = null
        ): void {
            $messageInfo = $payload === null ? 'raw=' . $rawBody : formatPayload($payload);
            $logLine = sprintf(
                '[%s] Ошибка обработки: %s; %s',
                date('Y-m-d H:i:s'),
                $exception->getMessage(),
                $messageInfo
            );

            if ($errorQueueException !== null) {
                $logLine .= '; ошибка отправки в error queue: ' . $errorQueueException->getMessage();
            }

            writeProcessedLog($logLine);
            echo 'Ошибка обработки. Сообщение отправлено в lab7_error_queue.' . PHP_EOL;
        },
        $limit
    );
} catch (Throwable $exception) {
    $errorLine = sprintf('[%s] Ошибка worker: %s', date('Y-m-d H:i:s'), $exception->getMessage());
    writeProcessedLog($errorLine);
    fwrite(STDERR, $errorLine . PHP_EOL);
    exit(1);
}
