# --- base: PHP with the extensions Laravel needs. Every other stage builds on this one. ---
FROM php:8.3-fpm-alpine AS base

# Small helper script that installs PHP extensions and their system packages.
COPY --from=mlocati/php-extension-installer:2 /usr/bin/install-php-extensions /usr/local/bin/

# pcntl lets queue workers finish their current job before they shut down.
RUN install-php-extensions pdo_pgsql redis pcntl

# Run as a normal user instead of root. 1000 is the usual user id on Linux,
# so files created in the container stay editable on the host.
RUN adduser -D -u 1000 app

WORKDIR /var/www/html


# --- dev: used by compose.yaml. The code is mounted from your machine, not copied in. ---
FROM base AS dev

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

# compose.yaml mounts a volume here. It copies this folder's owner, so Composer can write to it.
RUN mkdir vendor && chown app:app vendor

USER app


# --- vendor: installs the production packages only. ---
FROM base AS vendor

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

# Copy only these two files first, so Docker can reuse this step until they change.
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

COPY . .
RUN composer dump-autoload --no-dev --optimize


# --- app: the final production image. No Composer, no dev packages. ---
FROM base AS app

RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY --from=vendor --chown=app:app /var/www/html ./

USER app
