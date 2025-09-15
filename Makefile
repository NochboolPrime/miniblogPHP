# Имя проекта (для удобства)
PROJECT_NAME=mini_blog

# Запуск контейнеров
up:
    docker-compose up -d --build

# Остановка контейнеров
down:
    docker-compose down

# Перезапуск контейнеров
restart: down up

# Логи всех сервисов
logs:
    docker-compose logs -f

# Логи приложения
logs-app:
    docker-compose logs -f app

# Выполнить команду внутри контейнера app
exec:
    docker exec -it $(PROJECT_NAME)_app sh

# Установка зависимостей
install:
    docker exec -it $(PROJECT_NAME)_app composer install

# Генерация ключа приложения
key:
    docker exec -it $(PROJECT_NAME)_app php artisan key:generate

# Миграции
migrate:
    docker exec -it $(PROJECT_NAME)_app php artisan migrate

# Сидинг
seed:
    docker exec -it $(PROJECT_NAME)_app php artisan db:seed

# Линк для storage
link:
    docker exec -it $(PROJECT_NAME)_app php artisan storage:link

# Очистка кеша
cache-clear:
    docker exec -it $(PROJECT_NAME)_app php artisan optimize:clear
