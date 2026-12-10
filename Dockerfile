FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json ./
RUN composer install --no-dev --no-interaction --no-progress --ignore-platform-reqs --no-autoloader \
 && mkdir -p src
COPY src ./src
RUN composer dump-autoload --optimize

FROM php:8.3-apache
RUN docker-php-ext-install pdo_mysql && a2enmod rewrite \
 && sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf
WORKDIR /var/www/html
COPY --from=vendor /app/vendor ./vendor
COPY . .
RUN chown -R www-data:www-data /var/www/html
