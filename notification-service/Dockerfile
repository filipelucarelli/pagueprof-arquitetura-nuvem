FROM php:8.3-cli-alpine
RUN docker-php-ext-install pdo_mysql
WORKDIR /srv/notification
COPY src/ /srv/notification/src/
EXPOSE 8080
CMD ["php", "-S", "0.0.0.0:8080", "/srv/notification/src/router.php"]
