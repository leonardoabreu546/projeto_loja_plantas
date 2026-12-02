#!/bin/sh
set -e

# Run database migrations
php artisan migrate --force

# Run database seeders
php artisan db:seed --force

# Create storage link for local images
php artisan storage:link

# Create PHP-FPM socket directory
mkdir -p /var/run/php
chown www-data:www-data /var/run/php

# Start supervisor (manages nginx + php-fpm)
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf