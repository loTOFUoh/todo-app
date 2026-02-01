# To-Do List API (Laravel)

Проект представляет собой REST API для управления списком задач с использованием Laravel и MySQL. Дополнительно реализован простой веб-интерфейс для демонстрации работы API.

## Стек технологий

- **PHP**: 8.3
- **Framework**: Laravel 12
- **Database**: MySQL
- **Frontend**: HTML5, Bootstrap 5, Vanilla JS (Fetch API)

## Функционал

### API
Реализованы основные CRUD операции согласно ТЗ:
- `POST /api/tasks` — Создание задачи (валидация полей).
- `GET /api/tasks` — Получение списка всех задач.
- `GET /api/tasks/{id}` — Получение одной задачи.
- `PUT /api/tasks/{id}` — Обновление задачи.
- `DELETE /api/tasks/{id}` — Удаление задачи.
- **Особенность:** Используются API Resources для унификации ответов.

### Web Interface
Доступен по корневому адресу `/`. Позволяет:
- Добавлять новые задачи.
- Просматривать список.
- Менять статус и удалять задачи без перезагрузки страницы.

## Установка и запуск

1. **Клонирование репозитория**

git clone [https://github.com/loTOFUoh/todo-app.git](https://github.com/loTOFUoh/todo-app.git)
cd todo-app

2. **Установка зависимостей**

composer install


3. **Настройка окружения**
Скопируйте пример файла конфигурации:

cp .env.example .env


Откройте файл `.env` и укажите настройки подключения к вашей базе данных (DB_DATABASE, DB_USERNAME, DB_PASSWORD).

4. **Генерация ключа приложения**

php artisan key:generate


5. **Миграции**
Создание таблиц в базе данных:

php artisan migrate


6. **Запуск сервера**

php artisan serve
