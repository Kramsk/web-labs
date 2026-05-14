<?php

declare(strict_types=1);

use App\QueueManager;

require_once dirname(__DIR__) . '/vendor/autoload.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Only POST method is allowed'], JSON_UNESCAPED_UNICODE);
    exit;
}

$name = (string) ($_POST['name'] ?? '');
$requestType = (string) ($_POST['request_type'] ?? '');
$comment = (string) ($_POST['comment'] ?? '');

try {
    $manager = new QueueManager();
    $payload = $manager->publishStudentRequest($name, $requestType, $comment);

    echo json_encode([
        'status' => 'queued',
        'payload' => json_decode($payload, true, 512, JSON_THROW_ON_ERROR),
    ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
} catch (Throwable $exception) {
    http_response_code(422);
    echo json_encode(['error' => $exception->getMessage()], JSON_UNESCAPED_UNICODE);
}
