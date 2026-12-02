#!/bin/sh
set -e

# Run database migrations
php artisan migrate --force

# Create admin user if not exists
php artisan tinker --execute="
    \$user = App\Models\User::firstOrCreate(
        ['email' => 'admin@lojadeplantas.pt'],
        [
            'name' => 'Admin',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]
    );
    echo 'Admin criado/atualizado: ' . \$user->email;
"

# Create PHP-FPM socket directory
mkdir -p /var/run/php
chown www-data:www-data /var/run/php

# Start supervisor (manages nginx + php-fpm)
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf