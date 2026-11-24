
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

exec apache2-foreground
