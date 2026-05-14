# Лабораторная работа №9

## Тема

CI/CD для PHP-приложения с использованием GitHub Actions и Docker.

## Проект

Pipeline настроен для проекта ЛР №8 в каталоге `lab8`. В проекте используются PHP, Composer, PHPUnit, Guzzle, Docker Compose, nginx и MySQL.

## Файл pipeline

```text
.github/workflows/ci.yml
```

Workflow запускается при:

- `push`, если изменены файлы в `lab8/**` или `.github/workflows/ci.yml`;
- `pull_request` с такими же изменениями;
- ручном запуске через `workflow_dispatch`.

## Jobs

### `composer-tests`

Быстрая проверка без Docker-сервисов:

```bash
cp .env.test.example .env.test
composer validate
composer install --no-interaction --prefer-dist --no-progress
vendor/bin/phpunit --exclude-group http,database
```

Этот job проверяет Composer-конфигурацию и unit-тесты, mock-тесты и Guzzle MockHandler. Реальные HTTP и database-тесты исключены через группы PHPUnit.

### `docker-tests`

Полная проверка приложения в Docker:

```bash
cp .env.test.example .env.test
docker compose config
docker compose build
docker compose up -d
curl --fail --retry 10 --retry-delay 2 http://localhost:8080/index.php
docker exec lab8_php vendor/bin/phpunit
```

Этот job поднимает nginx, PHP-FPM и MySQL. Внутри контейнера `lab8_php` запускается полный набор PHPUnit-тестов, включая реальные HTTP и database-тесты.

## Логи при ошибках

Если Docker job падает, workflow выполняет:

```bash
docker compose ps
docker compose logs --no-color nginx php db
```

Это позволяет увидеть состояние контейнеров и ошибки nginx, PHP или MySQL прямо в GitHub Actions.

## `.env.test`

Секретный файл `.env.test` не коммитится. В CI он создаётся из `lab8/.env.test.example`:

```bash
cp .env.test.example .env.test
```

Тестовые значения:

```env
DB_HOST=db
DB_NAME=test_db
DB_USER=test_user
DB_PASSWORD=test_pass
APP_ENV=test
APP_URL=http://nginx
```

## Локальная проверка

Быстрые тесты:

```bash
cd lab8
docker run --rm -v "$PWD":/app -w /app composer:latest composer install
docker run --rm -v "$PWD":/app -w /app composer:latest composer validate
docker run --rm -v "$PWD":/app -w /app composer:latest php vendor/bin/phpunit --exclude-group http,database
```

Полная проверка через Docker Compose:

```bash
cd lab8
cp .env.test.example .env.test
docker compose up -d --build
docker exec lab8_php vendor/bin/phpunit
docker compose down -v
```

Если порт `8080` занят:

```bash
LAB8_SITE_PORT=8083 docker compose up -d --build
curl http://localhost:8083/index.php
```

## Возможные ошибки

- `Port 8080 is already allocated`: сменить порт через `LAB8_SITE_PORT`.
- `Test database is not available`: проверить, что контейнер `db` стал healthy.
- `HTTP service is not available`: проверить `docker compose ps` и логи nginx/php.
- `composer.lock is not up to date`: выполнить `composer update --lock` после изменения `composer.json`.

## Результат проверки

Локально проверено:

```text
composer validate: OK
fast PHPUnit: OK (8 tests, 26 assertions)
full Docker PHPUnit: OK (11 tests, 30 assertions)
HTTP endpoint: 200 OK
```
