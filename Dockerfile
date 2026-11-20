FROM php:8.3-cli

RUN apt-get update && apt-get install -y git unzip nodejs npm \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN composer install --no-dev --optimize-autoloader
RUN npm install && npm run build

RUN touch database/database.sqlite

EXPOSE 10000

CMD php artisan key:generate --force && \
    php artisan migrate --force && \
    (php artisan db:seed --force || true) && \
    php artisan serve --host=0.0.0.0 --port=${PORT:-10000}