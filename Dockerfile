FROM php:8.3-fpm

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
       libfreetype6-dev libjpeg62-turbo-dev libpng-dev libonig-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql mbstring gd \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html
COPY . /var/www/html

RUN mkdir -p /var/www/html/storage/comprovantes \
    && chown -R www-data:www-data /var/www/html/storage \
    && chmod -R u=rwX,g=rX,o= /var/www/html/storage

EXPOSE 9000
CMD ["php-fpm", "-F"]
