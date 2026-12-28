#!/usr/bin/env bash
set -e

cd /app

# Ensure required writable directories exist
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs storage/app/public bootstrap/cache database

# Ensure SQLite file exists when using sqlite connection
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    DB_FILE="${DB_DATABASE:-/app/database/database.sqlite}"
    mkdir -p "$(dirname "$DB_FILE")"
    touch "$DB_FILE"
fi

# Ensure a valid 32-byte Laravel APP_KEY exists
if [ -z "${APP_KEY:-}" ]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
    echo "[entrypoint] Generated temporary APP_KEY (set APP_KEY in host dashboard for persistent sessions)."
elif [[ "$APP_KEY" != base64:* ]] && [ "${#APP_KEY}" -ne 32 ]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(hash("sha256", getenv("APP_KEY"), true));')"
    echo "[entrypoint] Normalized APP_KEY to valid 32-byte base64 key."
fi

# Link public storage so uploaded/seeded CMS media loads cleanly
if [ ! -L public/storage ]; then
    rm -rf public/storage
    php artisan storage:link --no-interaction || true
fi

# Run migrations cleanly
php artisan migrate --force --no-interaction

# Auto-seed database once if empty (preserves edits on subsequent restarts)
NEEDS_SEED=$(php -r '
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
echo App\Models\Service::count() === 0 ? "yes" : "no";
')

if [ "$NEEDS_SEED" = "yes" ]; then
    echo "[entrypoint] Database empty — seeding Smartnet Informatics content..."
    php artisan db:seed --force --no-interaction
elif [ ! -f storage/app/public/cms/brand/logo-light.svg ]; then
    echo "[entrypoint] Regenerating seeded SVG media files..."
    php -r '
    require "vendor/autoload.php";
    $app = require "bootstrap/app.php";
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    Database\Seeders\SeedMediaGenerator::generateAll();
    '
fi

# Cache config/routes/views for fast responses
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "[entrypoint] Starting Laravel server on 0.0.0.0:${PORT:-10000}"
exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}" --no-reload
