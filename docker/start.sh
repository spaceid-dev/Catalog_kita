#!/usr/bin/env bash
set -euo pipefail

# Configure Apache to listen on Render's dynamic $PORT (default 10000)
PORT="${PORT:-10000}"
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure writable storage directories & storage symlink
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs
chown -R www-data:www-data storage bootstrap/cache
php artisan storage:link --force || true

# Run database migrations
php artisan migrate --force

# Seed initial admin & content once if users table is empty
USER_COUNT=$(php -r '
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
echo App\Models\User::count();
' 2>/dev/null || echo "1")

if [ "${USER_COUNT}" = "0" ]; then
    php artisan db:seed --force
fi

# Cache config, routes, and views for fast production response
php artisan optimize

exec apache2-foreground
