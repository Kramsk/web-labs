# Лабораторная работа №7: RabbitMQ

## Описание

Вариант 10 использует RabbitMQ, потому что чётные варианты выполняются через RabbitMQ.

Проект реализует отправку заявок через HTML-форму в очередь `lab7_queue` и асинхронную обработку сообщений worker'ом. Ошибки обработки отправляются в очередь `lab7_error_queue`.

## Сервисы

- `php` — PHP 8.2 FPM с Composer-зависимостью `php-amqplib/php-amqplib`.
- `rabbitmq` — RabbitMQ с management-панелью.
- `nginx` — веб-сервер для PHP-страниц.

## Запуск

```bash
cd lab7
docker compose up -d --build
docker compose ps
```

Если порт `8080` уже занят, можно временно выбрать другой порт:

```bash
LAB7_SITE_PORT=8082 docker compose up -d --build
```

Сайт:

```text
http://localhost:8080
```

RabbitMQ Management:

```text
http://localhost:15672
```

Логин и пароль:

```text
guest / guest
```

## Отправка заявок

Откройте `http://localhost:8080`, заполните поля формы:

- имя;
- действие / тип заявки;
- комментарий.

После отправки сообщение попадёт в очередь `lab7_queue`.

## Запуск worker

Обычный запуск:

```bash
docker exec -it lab7_php php worker.php
```

Запуск для обработки ограниченного числа сообщений:

```bash
docker exec lab7_php php worker.php --limit=3
```

Для проверки очереди ошибок можно отправить заявку с типом `error` или `fail`. Worker запишет ошибку в `processed_rabbit.log`, отправит исходное сообщение в `lab7_error_queue` и подтвердит основное сообщение, чтобы оно не обрабатывалось бесконечно.

## Логи

Файл `www/processed_rabbit.log` создаётся автоматически при обработке сообщений worker'ом. На главной странице отображается содержимое этого файла и примерная статистика по очередям.

## Остановка

```bash
docker compose down
```
