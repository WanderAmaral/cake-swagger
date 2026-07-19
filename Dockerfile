FROM php:8.4-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends libicu-dev libzip-dev unzip \
    && docker-php-ext-install intl pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY . .

RUN composer install --prefer-dist --no-interaction --no-progress --optimize-autoloader

RUN mkdir -p tmp/cache/models tmp/cache/persistent tmp/cache/views tmp/sessions tmp/tests logs \
    && chown -R www-data:www-data tmp logs

EXPOSE 8080

CMD ["bin/cake", "server", "-H", "0.0.0.0", "-p", "8080"]
