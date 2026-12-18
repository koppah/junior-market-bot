#!/bin/sh
set -eu

PORT="${PORT:-10000}"
sed -i "s/:10000>/:$PORT>/" /etc/apache2/sites-available/000-default.conf
sed -i "s/^Listen 10000$/Listen $PORT/" /etc/apache2/ports.conf

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwx storage bootstrap/cache

exec apache2-foreground
