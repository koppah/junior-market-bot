
#!/bin/sh
set -eu

PORT="${PORT:-10000}"
sed -i "s/:10000>/:$PORT>/" /etc/apache2/sites-available/000-default.conf
sed -i "s/^Listen 80$/Listen $PORT/" /etc/apache2/ports.conf

mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs storage/app/private storage/app/public bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwx storage bootstrap/cache

if [ -z "${APP_KEY:-}" ]; then
    export APP_KEY="$(php artisan key:generate --show)"
fi

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    echo "===== DEBUT DES MIGRATIONS ====="
    php artisan migrate --force -vvv 2>&1 || {
        echo "===== ECHEC MIGRATION : DIAGNOSTIC ====="
        php artisan migrate:status -vvv 2>&1 || true
        exit 1
    }
fi

exec apache2-foreground
