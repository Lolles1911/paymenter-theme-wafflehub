#!/bin/sh
set -eu
cd "$(dirname "$0")"
container="${1:-Paywarr}"
tmp="$(mktemp -d)"
trap 'rm -rf "$tmp"' EXIT
paths='app/Admin/Resources/UserResource/Pages/ListUsers.php
app/Admin/Resources/ServiceResource/Pages/ListService.php
app/Admin/Resources/OrderResource/Pages/ListOrders.php
app/Admin/Resources/InvoiceResource/Pages/ListInvoices.php
app/Admin/Resources/ProductResource/Pages/ListProducts.php
app/Admin/Resources/TicketResource/Pages/ListTickets.php'
# Refuse to overwrite locally customized resource classes.
for p in $paths; do
  mkdir -p "$tmp/$(dirname "$p")"
  docker cp "$container:/app/$p" "$tmp/$p"
  if ! cmp -s "$tmp/$p" "resources-original/$p" && ! cmp -s "$tmp/$p" "resources/$p"; then
    echo "Unexpected installed source: $p; no changes made" >&2
    exit 1
  fi
  docker exec -i "$container" php -l < "resources/$p"
done
rollback() {
  for p in $paths; do docker cp "$tmp/$p" "$container:/app/$p" || true; done
}
for p in $paths; do
  if ! docker cp "resources/$p" "$container:/app/$p"; then rollback; exit 1; fi
done
if ! docker exec "$container" sh -c 'cd /app; . /usr/local/bin/paywarr-env; su-exec nginx php artisan optimize:clear'; then rollback; exit 1; fi
docker restart "$container"
echo "Resource tabs installed. Reapply after container recreation."
