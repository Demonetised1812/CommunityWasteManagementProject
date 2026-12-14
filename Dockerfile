# Production image for Vercel (or any container host).
#
# Based on Vercel's "Laravel with Docker" guide: FrankenPHP serves the app
# from /app/public. Configuration that depends on secrets (APP_KEY, database)
# is read at runtime from the host's environment variables, never baked in.

# 1. PHP dependencies -------------------------------------------------------
FROM dunglas/frankenphp:1-php8.4-bookworm AS base

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions intl zip pdo_pgsql

WORKDIR /app

FROM base AS dependencies

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --no-scripts --optimize-autoloader --prefer-dist

COPY . .
RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache \
    && composer dump-autoload --no-dev --classmap-authoritative

# 2. Front-end assets (needs vendor/ for Tailwind to scan pagination views) --
FROM node:22-bookworm-slim AS assets

WORKDIR /app
COPY --from=dependencies /app /app
RUN npm ci && npm run build && rm -rf node_modules

# 3. Runtime ----------------------------------------------------------------
FROM base AS runtime

COPY --from=assets --chown=www-data:www-data /app /app
COPY Caddyfile /etc/frankenphp/Caddyfile

RUN php artisan event:cache && php artisan view:cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp \
    && chown -R www-data:www-data /config/caddy /data/caddy

ENV PORT=80 \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr

USER www-data

CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
