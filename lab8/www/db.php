<?php

declare(strict_types=1);

use Dotenv\Dotenv;

require_once dirname(__DIR__) . '/vendor/autoload.php';

$envFile = file_exists(dirname(__DIR__) . '/.env.test') ? '.env.test' : '.env.test.example';
Dotenv::createImmutable(dirname(__DIR__), $envFile)->safeLoad();

function createPdoFromEnvironment(): PDO
{
    $host = $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?: 'db';
    $database = $_ENV['DB_NAME'] ?? getenv('DB_NAME') ?: 'test_db';
    $user = $_ENV['DB_USER'] ?? getenv('DB_USER') ?: 'test_user';
    $password = $_ENV['DB_PASSWORD'] ?? getenv('DB_PASSWORD') ?: 'test_pass';

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $host, $database);

    return new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}
