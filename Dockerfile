FROM php:8.3-fpm-alpine

RUN apk add --no-cache nginx nodejs npm libpq-dev oniguruma-dev zip unzip curl git \
    && docker-php-ext-install pdo pdo_pgsql mbstring exif pcntl bcmath opcache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

COPY . .

RUN npm ci && npm run build && rm -rf node_modules

COPY docker/nginx.conf /etc/nginx/http.d/default.conf

RUN mkdir -p storage/framework/{sessions,views,cache} storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 8080

CMD sh -c "php artisan config:clear && php artisan route:clear && php artisan view:clear && php-fpm -t && nginx -t && php-fpm -D && nginx -g 'daemon off;'"
