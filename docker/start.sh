#!/usr/bin/env bash
set -e

php artisan optimize
php artisan migrate --force

exec apache2-foreground