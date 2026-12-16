# syntax=docker/dockerfile:1

ARG PHP_VERSION=8.5
# Keep in sync with .nvmrc (the build fails if the major versions differ).
ARG NODE_VERSION=22

# --- PHP libraries: only rebuilt when composer.json or composer.lock change.
# The autoloader is generated later, on the PHP version that will run it.
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist \
    --no-interaction --no-progress --ignore-platform-reqs

# --- PHP + Node: Vite's Wayfinder plugin runs "php artisan wayfinder:generate".
FROM node:${NODE_VERSION}-bookworm-slim AS node

FROM serversideup/php:${PHP_VERSION}-cli AS toolchain
USER root
COPY --from=node /usr/local/bin/node /usr/local/bin/node
COPY --from=node /usr/local/lib/node_modules /usr/local/lib/node_modules
RUN ln -s ../lib/node_modules/npm/bin/npm-cli.js /usr/local/bin/npm
WORKDIR /var/www/html

# --- Local development only (compose.dev.yaml). Code is bind-mounted.
FROM toolchain AS dev

# --- Front-end assets.
FROM toolchain AS build
COPY .nvmrc .npmrc package.json package-lock.json ./
RUN test "$(node -v | sed -E 's/^v([0-9]+).*/\1/')" = "$(sed -E 's/^v?([0-9]+).*/\1/' .nvmrc)" \
    || { echo "NODE_VERSION in the Dockerfile does not match .nvmrc"; exit 1; }
RUN npm ci
COPY --from=vendor /app/vendor ./vendor
COPY . .
RUN mkdir -p bootstrap/cache storage/logs storage/framework/cache/data \
        storage/framework/sessions storage/framework/views \
    && composer dump-autoload --no-dev
ARG VITE_APP_NAME=Jalan2Eropa
ENV VITE_APP_NAME=${VITE_APP_NAME}
RUN npm run build

# --- Production image. Has every extension this app needs (pdo_mysql,
# mbstring, opcache, ...) out of the box, so none are added.
FROM serversideup/php:${PHP_VERSION}-fpm-nginx AS production
WORKDIR /var/www/html
COPY --chown=www-data:www-data --from=vendor /app/vendor ./vendor
COPY --chown=www-data:www-data . .
COPY --chown=www-data:www-data --from=build /var/www/html/public/build ./public/build
USER www-data
RUN mkdir -p bootstrap/cache storage/app/private storage/app/public storage/logs \
        storage/framework/cache/data storage/framework/sessions storage/framework/views \
    && composer dump-autoload --no-dev --optimize
EXPOSE 8080
