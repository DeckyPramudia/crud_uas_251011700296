FROM php:8.3-cli

WORKDIR /app
RUN apt-get update && apt-get install -y libsqlite3-dev unzip && docker-php-ext-install pdo_sqlite

COPY . .
RUN chmod -R 775 storage bootstrap/cache

EXPOSE 8080
CMD php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=8080
