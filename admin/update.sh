#!/bin/sh
# Stage changes outside the live bind mounts, lint, then stop before replacing files.
set -eu
cd "$(dirname "$0")/.."
container="${1:-Paywarr}"
branch="$(git branch --show-current)"
[ "$branch" = feature/admin-3-preview ] || { echo "Wrong branch: $branch"; exit 1; }
[ -z "$(git status --porcelain)" ] || { echo "Working tree is dirty; aborting"; exit 1; }
git fetch origin "$branch"
target="$(git rev-parse FETCH_HEAD)"
old="$(git rev-parse HEAD)"
git merge-base --is-ancestor "$old" "$target" || { echo "Not a fast-forward"; exit 1; }
tmp="$(mktemp -d)"
trap 'rm -rf "$tmp"' EXIT
for file in Dashboard Overview; do
 git show "$target:overrides/$file.php" > "$tmp/$file.php"
 docker exec -i "$container" php -l < "$tmp/$file.php"
done
docker stop "$container"
if ! git merge --ff-only "$target"; then docker start "$container"; exit 1; fi
docker start "$container"
echo "Previous revision: $old"
echo "Updated to $target. Check admin after startup."
