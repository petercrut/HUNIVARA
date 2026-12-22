# syntax=docker/dockerfile:1

# ---------- Stage 1: dependensi composer ----------
FROM composer:2 AS build
WORKDIR /app

COPY composer.json composer.lock artisan ./
COPY app app
COPY bootstrap bootstrap
COPY config config
COPY database database
COPY public public
COPY resources resources
COPY routes routes

# --no-dev: dependensi produksi saja (phpunit dkk. tidak masuk image)
RUN composer install \
      --no-dev --no-interaction --no-ansi --no-progress --optimize-autoloader \
 && php artisan package:discover --no-ansi

# ---------- Stage 2: runtime ----------
FROM php:8.4.28-fpm

# nginx (web server) + supervisor (proses manager) + curl (healthcheck)
# pdo_mysql: driver Laravel -> MySQL 8.4 (mysqlnd sudah bundled di PHP)
RUN apt-get update \
 && apt-get install -y --no-install-recommends nginx supervisor curl \
 && docker-php-ext-install pdo_mysql \
 && apt-get clean \
 && rm -rf /var/lib/apt/lists/*

WORKDIR /app

COPY --from=build /app/vendor vendor
# composer.json/lock: Laravel PackageManifest membacanya saat manifest belum ter-cache
COPY composer.json composer.lock ./
COPY app app
COPY bootstrap bootstrap
# Manifest hasil package:discover dari build stage (menghindari rebuild saat boot)
COPY --from=build /app/bootstrap/cache/packages.php bootstrap/cache/packages.php
COPY --from=build /app/bootstrap/cache/services.php bootstrap/cache/services.php
COPY config config
COPY database database
COPY public public
COPY resources resources
COPY routes routes
COPY artisan .

# Konfigurasi
COPY docker/php.ini /usr/local/etc/php/conf.d/zz-app.ini
COPY docker/nginx-app.conf /etc/nginx/conf.d/app.conf
COPY docker/supervisord-app.conf /etc/supervisor/conf.d/app.conf
COPY docker/supervisord.conf /etc/supervisor/supervisord.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

RUN rm -f /etc/nginx/sites-enabled/default \
 && mkdir -p \
      storage/framework/cache/data \
      storage/framework/sessions \
      storage/framework/testing \
      storage/framework/views \
      storage/logs \
      storage/app/private \
      storage/app/public \
      bootstrap/cache \
 && chown -R www-data:www-data storage bootstrap/cache database \
 && chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/supervisord.conf"]
