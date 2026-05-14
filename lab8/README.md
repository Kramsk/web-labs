# Лабораторная работа №8

## Тема

Тестирование PHP-приложения с использованием PHPUnit и Guzzle.

## Вариант

Используется вариант №10 из предыдущих лабораторных работ. Пример приложения моделирует заявку студента: данные подготавливаются классом `QueueManager`, а студент сохраняется через класс `Student`.

## Структура

```text
lab8/
├─ www/
│  ├─ index.php
│  ├─ send.php
│  ├─ QueueManager.php
│  ├─ Student.php
│  └─ db.php
├─ tests/
│  ├─ ExampleTest.php
│  ├─ StudentTest.php
│  ├─ QueueManagerTest.php
│  ├─ ApiTest.php
│  └─ IntegrationDatabaseTest.php
├─ docker/nginx/default.conf
├─ composer.json
├─ phpunit.xml
├─ .env.test.example
├─ .gitignore
├─ Dockerfile
└─ docker-compose.yml
```

## Подготовка окружения

Файл `.env.test` нужен для локального запуска тестов и не коммитится в git.

```bash
cd lab8
cp .env.test.example .env.test
```

Значения по умолчанию:

```env
DB_HOST=db
DB_NAME=test_db
DB_USER=test_user
DB_PASSWORD=test_pass
APP_ENV=test
APP_URL=http://nginx
```

## Запуск через Docker

```bash
cd lab8
docker compose up -d --build
```

Сайт будет доступен по адресу:

```text
http://localhost:8080
```

Если порт `8080` занят, можно временно выбрать другой порт:

```bash
LAB8_SITE_PORT=8083 docker compose up -d --build
```

## Запуск тестов

В контейнере:

```bash
docker exec -it lab8_php vendor/bin/phpunit
```

Проверка версии PHPUnit:

```bash
docker exec -it lab8_php vendor/bin/phpunit --version
```

Если PHP и Composer установлены на хосте:

```bash
composer install
composer dump-autoload
vendor/bin/phpunit
```

## Что проверяют тесты

- `ExampleTest` проверяет, что PHPUnit запускается.
- `StudentTest` проверяет добавление студента, получение списка и работу с mock PDO.
- `QueueManagerTest` проверяет JSON-сообщение для очереди и заменяемую зависимость публикации.
- `ApiTest` проверяет HTTP-ответ страницы через Guzzle и mock HTTP-ответ через `MockHandler`.
- `IntegrationDatabaseTest` подключается к тестовой MySQL-БД, создаёт таблицу `students_test`, очищает её перед тестом, проверяет увеличение количества записей и ошибку при пустом имени.

## Возможные ошибки

- Если `docker compose up` сообщает, что порт `8080` занят, запустите с `LAB8_SITE_PORT=8083`.
- Если integration-тест пропущен, значит недоступна тестовая БД или не установлен `pdo_mysql`.
- Если реальный HTTP-тест пропущен, значит nginx-сервис не запущен или `APP_URL` указывает не на доступный адрес.
