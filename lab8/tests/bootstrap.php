<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

$envFile = file_exists(dirname(__DIR__) . '/.env.test') ? '.env.test' : '.env.test.example';
$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__), $envFile);
$dotenv->safeLoad();
