# Лабораторная работа №5: PHP + MySQL + Docker

## Автор

ФИО: Сизова Екатерина 
Группа: ПМ1

## Описание

Проект `lab5` реализует регистрацию в спортзале через PHP 8.2 FPM, MySQL 8.0, Nginx и Adminer.

Вариант: регистрация в спортзале.

Форма содержит:

- имя;
- дату рождения;
- тариф;
- отметку о персональном тренере;
- время посещения.

Дополнительно реализовано:

- поле `created_at` с датой и временем создания записи;
- вывод записей с сортировкой по дате создания;
- SQL-фильтр посетителей старше 18 лет;
- статистика общего количества записей через `COUNT`.

## Структура

```text
lab5/
├── Dockerfile
├── docker-compose.yml
├── nginx.conf
└── www/
    ├── GymRegistration.php
    ├── db.php
    ├── form.html
    ├── index.php
    └── process.php
```

## Запуск

Перейти в папку лабораторной:

```bash
cd lab5
```

Собрать и запустить контейнеры:

```bash
docker compose up -d --build
```

Открыть сайт:

```text
http://localhost:8080
```

Открыть Adminer:

```text
http://localhost:8081
```

Параметры для Adminer:

```text
System: MySQL
Server: db
Username: lab5_user
Password: lab5_pass
Database: lab5_db
```

Подключение к MySQL локально:

```bash
mysql -h 127.0.0.1 -P 3307 -u lab5_user -p lab5_db
```

Пароль:

```text
lab5_pass
```

Остановить контейнеры:

```bash
docker compose down
```
