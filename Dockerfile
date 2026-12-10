FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql \
 && a2enmod rewrite headers \
 && sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf \
 && printf 'ServerName localhost\nServerTokens Prod\nServerSignature Off\n' > /etc/apache2/conf-enabled/hardening.conf \
 && printf 'expose_php = Off\nupload_max_filesize = 2M\npost_max_size = 8M\n' > /usr/local/etc/php/conf.d/app.ini

WORKDIR /var/www/html
COPY . .
RUN chown -R www-data:www-data assets/img/picture/uploads
