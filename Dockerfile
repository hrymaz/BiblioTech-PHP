
FROM php:8.4-apache

RUN docker-php-ext-install pdo pdo_mysql

RUN sed -ri 's!/var/www/html!/var/www/html/src!g' /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html

COPY . /var/www/html

RUN chown -R www-data:www-data /var/www/html
