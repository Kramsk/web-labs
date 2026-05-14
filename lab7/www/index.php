<?php

declare(strict_types=1);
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
</main>
</body>
</html>
