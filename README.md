# Творческие новости (Вариант 3)

Проект по заданиям варианта 3 (пункты 2–20) на базе заготовки `01-college-news`.

## Запуск

1. Откройте папку `C:\OpenServer\domains\variant-03` в PyCharm (или в Open Server).
2. Запустите Open Server (Apache 2.4 + PHP 8.0 с `pdo_mysql`, `mbstring` и MySQL 5.7).
3. Импортируйте `variant_03.sql` в MySQL — создастся база `variant_03` с таблицами `news`, `contacts`, `users`, 12 новостями, 2 контактами и 2 тестовыми аккаунтами.
4. При необходимости скопируйте `config.example.php` в `config.php` и укажите свой логин/пароль БД (или задайте переменные окружения `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`).
5. Откройте `http://variant-03:8081/index.php`.

## Тестовые аккаунты

- `user`: `student@college.test` / `StudentPass2026!`
- `admin`: `editor@college.test` / `EditorPass2026!`
