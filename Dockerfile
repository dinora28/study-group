FROM php:8.4-cli

RUN apt-get update && apt-get install -y git unzip libzip-dev libsqlite3-dev nodejs npm \
    && docker-php-ext-install zip pdo_sqlite \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN rm -f public/hot
RUN cp -n .env.example .env || true
RUN composer install --no-dev --optimize-autoloader --no-interaction --ignore-platform-reqs
RUN npm install --include=dev && npm run build

RUN touch database/database.sqlite

EXPOSE 10000

CMD php artisan key:generate --force && \
    php artisan migrate --force && \
    (php artisan optimize:clear || true) && \
    (php artisan db:seed --force || true) && \
    php artisan serve --host=0.0.0.0 --port=${PORT:-10000}