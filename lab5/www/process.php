<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/GymRegistration.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.html');
    exit;
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$allowedTariffs = ['Базовый', 'Стандарт', 'Премиум'];
$allowedVisitTimes = ['Утро', 'День', 'Вечер'];

$name = trim($_POST['name'] ?? '');
$birthDate = trim($_POST['birth_date'] ?? '');
$tariff = trim($_POST['tariff'] ?? '');
$personalTrainer = isset($_POST['personal_trainer']);
$visitTime = trim($_POST['visit_time'] ?? '');

$errors = [];

if ($name === '') {
    $errors[] = 'Введите имя.';
}

if (strlen($name) > 100) {
    $errors[] = 'Имя должно быть не длиннее 100 символов.';
}

if ($birthDate === '') {
    $errors[] = 'Введите дату рождения.';
}

$birthDateObject = DateTimeImmutable::createFromFormat('!Y-m-d', $birthDate);
$birthDateErrors = DateTimeImmutable::getLastErrors() ?: [
    'warning_count' => 0,
    'error_count' => 0,
];

if (
    $birthDate !== ''
    && (
        $birthDateObject === false
        || $birthDateErrors['warning_count'] > 0
        || $birthDateErrors['error_count'] > 0
    )
) {
    $errors[] = 'Введите корректную дату рождения.';
}

if ($birthDateObject !== false && $birthDateObject > new DateTimeImmutable('today')) {
    $errors[] = 'Дата рождения не может быть в будущем.';
}

if (!in_array($tariff, $allowedTariffs, true)) {
    $errors[] = 'Выберите тариф.';
}

if (!in_array($visitTime, $allowedVisitTimes, true)) {
    $errors[] = 'Выберите время посещения.';
}

if ($errors !== []) {
    http_response_code(422);
    ?>
    <!doctype html>
    <html lang="ru">
    <head>
        <meta charset="utf-8">
        <title>Ошибка регистрации</title>
    </head>
    <body>
        <h1>Ошибка регистрации</h1>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
        <a href="form.html">Вернуться к форме</a>
    </body>
    </html>
    <?php
    exit;
}

$registration = new GymRegistration($pdo);
$registration->add($name, $birthDate, $tariff, $personalTrainer, $visitTime);

header('Location: index.php');
exit;
