## Описание
Проект реализован с использованием Docker и Laravel. Для запуска используется Docker Compose.

## Настройка окружения
Перед запуском создайте файл `.env` на основе `.env.example` и при необходимости настройте параметры окружения.

Для корректной работы githooks:
```bash
git config core.hooksPath githooks
```

## Запуск проекта
Команда для сборки и запуска проекта:
```bash
docker compose up -d --build
```

В результате будет поднято три контейнера:
- **effectivemobile-app-1**,
- **effectivemobile-webserver-1**,
- **effectivemobile-db-1**

Выполнить миграции:
```bash
docker exec effectivemobile-app-1 php artisan migrate
```

## Интерактивная документация Swagger
Доступна по адресу:
```bash
http://localhost:8000/api-docs
```

## Тесты
Для запуска:
```bash
docker exec effectivemobile-app-1 php artisan migrate --env=testing
docker exec effectivemobile-app-1 composer test
```
