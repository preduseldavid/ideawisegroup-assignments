FROM php:8.4-fpm-alpine

RUN apk add --no-cache bash icu-dev oniguruma-dev libzip-dev git curl mysql-client \
    && docker-php-ext-install intl pdo pdo_mysql opcache \
    && rm -rf /var/cache/apk/*

WORKDIR /var/www/html

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

CMD ["php-fpm"]


