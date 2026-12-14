#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

mkdir -p \
    storage/framework/sessions \
    storage/framework/views \
    storage/framework/cache/data \
    storage/logs \
    bootstrap/cache \
    public/images/uploads

if [[ "${DB_CONNECTION:-mysql}" == "mysql" && -n "${DB_HOST:-}" ]]; then
    echo "Waiting for MySQL at ${DB_HOST}:${DB_PORT:-3306}..."
    for _ in $(seq 1 30); do
        if php -r '
            $dsn = sprintf("mysql:host=%s;port=%s;dbname=%s", getenv("DB_HOST"), getenv("DB_PORT") ?: "3306", getenv("DB_DATABASE"));
            try { new PDO($dsn, getenv("DB_USERNAME"), getenv("DB_PASSWORD"), [PDO::ATTR_TIMEOUT => 2]); exit(0); }
            catch (Throwable $e) { exit(1); }
        '; then
            echo "MySQL is ready."
            break
        fi
        sleep 2
    done
fi

php artisan migrate --force --no-interaction

TRACK_COUNT=$(php -r '
    require "vendor/autoload.php";
    $app = require "bootstrap/app.php";
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    echo App\Models\EventTrack::count();
' 2>/dev/null || echo "0")

if [[ "${TRACK_COUNT}" == "0" ]]; then
    echo "Seeding initial CUBE-IT 2026 event tracks..."
    php artisan db:seed --class=EventTrackSeeder --force --no-interaction
fi

ITEM_COUNT=$(php -r '
    require "vendor/autoload.php";
    $app = require "bootstrap/app.php";
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    echo App\Models\Merchandise::count();
' 2>/dev/null || echo "0")

if [[ "${ITEM_COUNT}" == "0" ]]; then
    echo "Seeding initial CUBE-IT 2026 dataset..."
    php artisan db:seed --force --no-interaction
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
