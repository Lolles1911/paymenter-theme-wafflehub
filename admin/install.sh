#!/bin/sh
set -eu
cd "$(dirname "$0")"
container="${1:-Paywarr}"
docker exec "$container" mkdir -p /app/public/wafflehub-admin
docker cp interactive.js "$container:/app/public/wafflehub-admin/interactive.js"
docker cp admin.css "$container:/app/public/wafflehub-admin/admin.css"
docker cp patch.php "$container:/tmp/wafflehub-admin-patch.php"
docker exec "$container" php /tmp/wafflehub-admin-patch.php
if ! docker exec "$container" php -l /app/app/Providers/Filament/AdminPanelProvider.php; then
 docker exec "$container" cp /app/app/Providers/Filament/AdminPanelProvider.php.wafflehub-backup /app/app/Providers/Filament/AdminPanelProvider.php
 exit 1
fi
docker exec "$container" php /app/artisan view:clear
docker restart "$container"
