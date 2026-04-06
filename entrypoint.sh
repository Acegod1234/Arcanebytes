#!/bin/bash
set -e

DB_PATH="/var/www/html/src/challenge.sqlite"

if [ ! -f "$DB_PATH" ]; then
    echo "[*] Initializing challenge database..."
    php /var/www/html/src/init_db.php
    chown www-data:www-data "$DB_PATH"
    chmod 664 "$DB_PATH"
    echo "[*] Done."
fi

echo "[*] Starting Apache..."
exec apache2-foreground
