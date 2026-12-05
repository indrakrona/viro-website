# Viro company profile — production image (Laravel 12 + Filament 3)
# Built by GitHub Actions to ghcr.io/indrakrona/viro-web, run on the Hostinger VPS behind Traefik.

FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json vite.config.js ./
RUN npm ci --no-audit --no-fund
COPY resources ./resources
COPY public ./public
RUN npm run build

FROM serversideup/php:8.3-fpm-nginx AS app
USER root
RUN install-php-extensions intl gd exif bcmath
ENV PHP_OPCACHE_ENABLE=1 \
    PHP_MEMORY_LIMIT=512M \
    PHP_UPLOAD_MAX_FILE_SIZE=256M \
    PHP_POST_MAX_SIZE=256M \
    NGINX_CLIENT_MAX_BODY_SIZE=256M \
    AUTORUN_ENABLED=false \
    SSL_MODE=off
WORKDIR /var/www/html
COPY --chown=www-data:www-data composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction
COPY --chown=www-data:www-data . .
COPY --from=assets --chown=www-data:www-data /app/public/build ./public/build
RUN composer dump-autoload --optimize --no-dev \
    && rm -f public/hot .env \
    && mkdir -p storage/app/public storage/framework/{cache,sessions,views} storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache
COPY --chmod=755 docker/entrypoint.d/ /etc/entrypoint.d/
USER www-data
