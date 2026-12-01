
#!/bin/sh

set -eu

PORT="${PORT:-8080}"

case "$PORT" in
    *[!0-9]*|'')
        echo "Puerto no válido"
        exit 1
        ;;
esac

sed -i \
    "s/Listen 80/Listen ${PORT}/" \
    /etc/apache2/ports.conf

sed -i \
    "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" \
    /etc/apache2/sites-available/000-default.conf

php artisan storage:link >/dev/null 2>&1 || true

# VOLUNTHUB: almacenamiento y Apache

cd /var/www/html

mkdir -p storage/app/public

chown -R www-data:www-data storage/app/public
chmod -R u+rwX,g+rwX storage/app/public

if [ ! -e public/storage ] && [ ! -L public/storage ]; then
    php artisan storage:link
fi

a2dismod mpm_event mpm_worker
a2enmod mpm_prefork rewrite

apache2ctl configtest

exec apache2-foreground
