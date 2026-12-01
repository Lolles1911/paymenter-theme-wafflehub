#!/bin/sh
set -eu
cd "$(dirname "$0")"
container="${1:-Paywarr}"
docker exec "$container" mkdir -p /app/public/wafflehub-admin
tmp="$(mktemp -d)"
trap 'rm -rf "$tmp"' EXIT
curl -fsSL --retry 2 https://cdn.jsdelivr.net/npm/gridstack@11.3.0/dist/gridstack-all.js -o "$tmp/gridstack.js"
curl -fsSL --retry 2 https://cdn.jsdelivr.net/npm/gridstack@11.3.0/dist/gridstack.min.css -o "$tmp/gridstack.css"
docker cp "$tmp/gridstack.js" "$container:/app/public/wafflehub-admin/gridstack.js"
docker cp "$tmp/gridstack.css" "$container:/app/public/wafflehub-admin/gridstack.css"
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
