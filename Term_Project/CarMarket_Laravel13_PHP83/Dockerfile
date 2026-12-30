FROM php:8.3-cli
RUN apt-get update && apt-get install -y --no-install-recommends \
    unzip git libcurl4-openssl-dev libonig-dev libzip-dev libxml2-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev libsqlite3-dev \
    && docker-php-ext-install curl mbstring pdo_mysql pdo_sqlite zip dom \
    && apt-get clean && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /var/www/html
EXPOSE 8000
CMD ["sh","-lc","test -f .env || cp .env.example .env; composer install --no-interaction && php artisan serve --host=0.0.0.0 --port=8000"]
