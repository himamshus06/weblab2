FROM php:8.3-apache

WORKDIR /var/www/html
COPY index.php styles.css app.js tokens.css base.css ./

RUN sed -i 's/^Listen 80$/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:10000>/' /etc/apache2/sites-available/000-default.conf

EXPOSE 10000
