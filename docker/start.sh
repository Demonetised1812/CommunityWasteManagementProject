#!/bin/sh
# Container start-up: prepare the database, then start the web server.
#
# Migrations only apply what is missing and demo data only goes into an empty
# database, so this is safe on every start. Neon recommends running
# migrations on the direct (unpooled) connection, so that is used here when
# available; the web server itself keeps the pooled DATABASE_URL.
set -e

(
    if [ -n "$DATABASE_URL_UNPOOLED" ]; then
        export DB_URL="$DATABASE_URL_UNPOOLED"
    fi
    php artisan app:prepare-database --no-interaction
)

exec frankenphp run --config /etc/frankenphp/Caddyfile
