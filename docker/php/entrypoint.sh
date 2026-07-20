#!/bin/sh
set -e

cd /var/www/html

wait_for_postgres() {
    if [ -z "${DB_HOST:-}" ]; then
        echo "DB_HOST is not set; skipping PostgreSQL wait."
        return 0
    fi

    echo "Waiting for PostgreSQL at ${DB_HOST}:${DB_PORT:-5432}..."

    until pg_isready -h "${DB_HOST}" -p "${DB_PORT:-5432}" -U "${DB_USERNAME:-schedulepro}" -d "${DB_DATABASE:-schedulepro}" >/dev/null 2>&1; do
        sleep 1
    done

    echo "PostgreSQL is ready."
}

ensure_permissions() {
    mkdir -p storage bootstrap/cache
    chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
    chmod -R ug+rwx storage bootstrap/cache 2>/dev/null || true
}

wait_for_postgres
ensure_permissions

if [ ! -d vendor ] || [ ! -f vendor/autoload.php ]; then
    echo "Installing Composer dependencies..."
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

if [ -z "${APP_KEY:-}" ] || [ "${APP_KEY}" = "base64:" ]; then
    echo "Generating application key..."
    php artisan key:generate --force --no-interaction
fi

if [ ! -L public/storage ]; then
    echo "Creating storage symlink..."
    php artisan storage:link --force --no-interaction 2>/dev/null || true
fi

if [ "${SKIP_BOOTSTRAP:-false}" != "true" ]; then
    echo "Running migrations..."
    php artisan migrate --force --no-interaction

    if [ "${SEED_ON_START:-false}" = "true" ]; then
        echo "Seeding database..."
        php artisan db:seed --force --no-interaction
    fi
fi

if [ "${APP_ENV:-local}" != "local" ] || [ "${CACHE_CONFIG_ON_START:-false}" = "true" ]; then
    echo "Caching configuration..."
    php artisan config:cache --no-interaction
    php artisan route:cache --no-interaction 2>/dev/null || true
    php artisan view:cache --no-interaction 2>/dev/null || true
fi

echo "Starting: $*"
exec "$@"
