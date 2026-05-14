<?php

declare(strict_types=1);

$appEnv = htmlspecialchars($_ENV['APP_ENV'] ?? getenv('APP_ENV') ?: 'local', ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ЛР №8 - тестирование PHP</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            color: #1f2933;
        }

        main {
            max-width: 760px;
            margin: 48px auto;
            padding: 0 20px;
        }

        form {
            display: grid;
            gap: 14px;
            padding: 24px;
            background: #ffffff;
            border: 1px solid #d8dee4;
            border-radius: 8px;
        }

        label {
            display: grid;
            gap: 6px;
            font-weight: 600;
        }

        input,
        select,
        textarea,
        button {
            font: inherit;
            border-radius: 6px;
        }

        input,
        select,
        textarea {
            border: 1px solid #b8c2cc;
            padding: 10px 12px;
        }

        button {
            width: fit-content;
            border: 0;
            padding: 10px 16px;
            background: #166534;
            color: #ffffff;
            cursor: pointer;
        }
    </style>
</head>
<body>
<main>
    <h1>Лабораторная работа №8</h1>
    <p>Вариант №10: заявка студента отправляется через тестируемый менеджер очереди. Среда: <?= $appEnv ?></p>

    <form action="/send.php" method="post">
        <label>
            Имя студента
            <input type="text" name="name" maxlength="100" required>
        </label>

        <label>
            Тип заявки
            <select name="request_type" required>
                <option value="registration">Регистрация</option>
                <option value="transport">Транспорт</option>
                <option value="consultation">Консультация</option>
            </select>
        </label>

        <label>
            Комментарий
            <textarea name="comment" rows="4"></textarea>
        </label>

        <button type="submit">Отправить заявку</button>
    </form>
</main>
</body>
</html>
