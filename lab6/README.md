# Лабораторная работа №6: ClickHouse / Транспорт

## Описание

Мини-приложение на PHP 8.2 для варианта №10 «Транспорт».

Основная база данных: ClickHouse. Взаимодействие выполняется через ClickHouse HTTP API с помощью Guzzle.

Дополнительно есть демонстрационные блоки Redis и Elasticsearch.

## Сервисы

- `nginx` — сайт на `http://localhost:8081`
- `php` — PHP-FPM с Composer-зависимостями
- `redis` — доступен внутри Docker как `redis:6379`
- `elasticsearch` — доступен внутри Docker как `http://elasticsearch:9200/`
- `clickhouse` — доступен внутри Docker как `http://clickhouse:8123/`

## Запуск

```bash
cd lab6
docker compose up -d --build
```

Проверить контейнеры:

```bash
docker compose ps
```

Открыть сайт:

```text
http://localhost:8081
```

## Проверка ClickHouse

```bash
curl "http://localhost:8123/?query=SELECT%201"
```

```bash
curl "http://localhost:8123/?query=SELECT%20*%20FROM%20transport_trips"
```

## Логи

```bash
docker compose logs php
docker compose logs clickhouse
```

## Примечания

- `vendor/` не хранится в git и создаётся во время Docker-сборки командой `composer install`.
- При обновлении страницы тестовые записи не дублируются: перед вставкой выполняется `TRUNCATE TABLE transport_trips`.
- В PHP-контейнере используются имена Docker-сервисов, а не `localhost`.
