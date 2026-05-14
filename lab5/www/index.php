<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/GymRegistration.php';

$registrationModel = new GymRegistration($pdo);
$registrations = $registrationModel->getAll();
$adultRegistrations = $registrationModel->getAdults();
$totalRegistrations = $registrationModel->countAll();

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Регистрации в спортзале</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f4f6f8;
            color: #1f2933;
        }

        main {
            max-width: 1100px;
        }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
        }

        .button {
            display: inline-block;
            padding: 10px 14px;
            border-radius: 6px;
            background: #2563eb;
            color: #ffffff;
            text-decoration: none;
        }

        .stat {
            display: inline-block;
            padding: 12px 16px;
            margin-bottom: 24px;
            background: #ffffff;
            border: 1px solid #d9e2ec;
            border-radius: 8px;
            font-weight: 700;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 32px;
            background: #ffffff;
        }

        th,
        td {
            padding: 12px;
            border: 1px solid #d9e2ec;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #e0e8f9;
        }

        .empty {
            padding: 16px;
            background: #ffffff;
            border: 1px solid #d9e2ec;
            border-radius: 8px;
        }
    </style>
</head>
<body>
<main>
    <div class="toolbar">
        <h1>Регистрации в спортзале</h1>
        <a class="button" href="form.html">Добавить регистрацию</a>
    </div>

    <div class="stat">Всего записей: <?= $totalRegistrations ?></div>

    <h2>Все регистрации</h2>
    <?php if ($registrations === []): ?>
        <p class="empty">Записей пока нет.</p>
    <?php else: ?>
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Имя</th>
                <th>Дата рождения</th>
                <th>Тариф</th>
                <th>Персональный тренер</th>
                <th>Время посещения</th>
                <th>Дата создания</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($registrations as $registration): ?>
                <tr>
                    <td><?= e($registration['id']) ?></td>
                    <td><?= e($registration['name']) ?></td>
                    <td><?= e($registration['birth_date']) ?></td>
                    <td><?= e($registration['tariff']) ?></td>
                    <td><?= $registration['personal_trainer'] ? 'Да' : 'Нет' ?></td>
                    <td><?= e($registration['visit_time']) ?></td>
                    <td><?= e($registration['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <h2>Посетители старше 18 лет</h2>
    <?php if ($adultRegistrations === []): ?>
        <p class="empty">Посетителей старше 18 лет пока нет.</p>
    <?php else: ?>
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Имя</th>
                <th>Дата рождения</th>
                <th>Тариф</th>
                <th>Время посещения</th>
                <th>Дата создания</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($adultRegistrations as $registration): ?>
                <tr>
                    <td><?= e($registration['id']) ?></td>
                    <td><?= e($registration['name']) ?></td>
                    <td><?= e($registration['birth_date']) ?></td>
                    <td><?= e($registration['tariff']) ?></td>
                    <td><?= e($registration['visit_time']) ?></td>
                    <td><?= e($registration['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>
</body>
</html>
