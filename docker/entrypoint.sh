#!/bin/sh
set -e

# Run database migrations
php artisan migrate --force

# Run database seeders (safe to run multiple times)
php artisan db:seed --force

# Create storage link for local images (ignore if already exists)
php artisan storage:link 2>/dev/null || true

# Create PHP-FPM socket directory
mkdir -p /var/run/php
chown www-data:www-data /var/run/php

# Start supervisor (manages nginx + php-fpm)
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf