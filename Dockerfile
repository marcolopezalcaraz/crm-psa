# syntax=docker/dockerfile:1

FROM node:22-bookworm-slim AS frontend
WORKDIR /build
COPY package.json package-lock.json ./
RUN npm ci --omit=dev --ignore-scripts --no-audit --no-fund

FROM composer:2 AS vendor
WORKDIR /build
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --prefer-dist \
    --no-interaction \
    --no-progress \
    --optimize-autoloader \
    --ignore-platform-req=ext-pdo_mysql

FROM php:8.5-apache-bookworm

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        cron \
        curl \
        libcurl4-openssl-dev \
        libonig-dev \
        libzip-dev \
        unixodbc \
        unixodbc-dev \
        unzip \
    && docker-php-ext-configure pdo_odbc --with-pdo-odbc=unixODBC,/usr \
    && docker-php-ext-install -j"$(nproc)" curl mbstring pdo_mysql pdo_odbc zip \
    && a2enmod rewrite headers expires \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html
COPY . /var/www/html
COPY --from=vendor /build/vendor /var/www/html/vendor
COPY --from=frontend /build/node_modules/jquery/dist/jquery.min.js /var/www/html/vendor/jquery/jquery.min.js
COPY --from=frontend /build/node_modules/bootstrap/dist/js/bootstrap.bundle.min.js /var/www/html/vendor/bootstrap/js/bootstrap.bundle.min.js
COPY --from=frontend /build/node_modules/jquery.easing/jquery.easing.min.js /var/www/html/vendor/jquery-easing/jquery.easing.min.js
COPY --from=frontend /build/node_modules/@fortawesome/fontawesome-free/css/all.min.css /var/www/html/vendor/fontawesome-free/css/all.min.css
COPY --from=frontend /build/node_modules/@fortawesome/fontawesome-free/webfonts/ /var/www/html/vendor/fontawesome-free/webfonts/
COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/99-crm.ini
COPY docker/entrypoint.sh /usr/local/bin/crm-entrypoint
COPY docker/cron-run.sh /usr/local/bin/crm-cron-run
COPY docker/cron /etc/cron.d/crm

RUN chmod 0755 /usr/local/bin/crm-entrypoint /usr/local/bin/crm-cron-run \
    && chmod 0644 /etc/cron.d/crm \
    && mkdir -p logs storage/private storage/media/tutoriales /var/lib/php/sessions \
    && chown -R www-data:www-data logs storage/private storage/media/tutoriales /var/lib/php/sessions

EXPOSE 80
ENTRYPOINT ["crm-entrypoint"]
CMD ["apache2-foreground"]
