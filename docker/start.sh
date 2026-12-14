#!/bin/sh
# Container start-up: prepare the database, then start the web server.
#
# Migrations only apply what is missing, so running them on every start is
# safe. In demo mode a brand-new database gets the demo dataset; a database
# that already has accounts is never touched.
set -e

php artisan migrate --force --no-interaction

if [ "$WASTEWISE_DEMO_MODE" = "true" ]; then
    php artisan demo:reset --force --if-empty --no-interaction
fi

exec frankenphp run --config /etc/frankenphp/Caddyfile
