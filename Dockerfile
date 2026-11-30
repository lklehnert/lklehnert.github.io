FROM php:8.5-cli AS build

WORKDIR /site

COPY lib lib
COPY scripts scripts
COPY www www

RUN scripts/build

FROM php:8.5-apache

RUN a2enmod headers \
    && sed -ri 's/^Listen 80$/Listen 443/' /etc/apache2/ports.conf \
    && sed -ri 's/<VirtualHost \*:80>/<VirtualHost *:443>/' /etc/apache2/sites-available/000-default.conf \
    && printf 'ServerName localhost\n' >/etc/apache2/conf-available/server-name.conf \
    && a2enconf server-name

COPY --from=build /site/dist/ /var/www/html/

EXPOSE 443
