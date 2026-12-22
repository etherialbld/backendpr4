FROM php:8.4-apache
RUN docker-php-ext-install mysqli
COPY app.ini /usr/local/etc/php/conf.d/app.ini
COPY index.php session.php preferences.php download.php style.css /var/www/html/
COPY api/ /var/www/html/api/
