#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"
PHP="php -d disable_functions="
git fetch --quiet origin main
git reset --hard origin/main
$PHP "$(command -v composer)" install --no-dev --optimize-autoloader --no-interaction --no-progress
rm -rf .claude .mcp.json .github tests storage/app/public/livewire-tmp
rm -f bootstrap/cache/config.php
$PHP artisan migrate --force
$PHP artisan optimize:clear
$PHP artisan config:cache
$PHP artisan route:cache
$PHP artisan view:cache
$PHP artisan storage:link 2>/dev/null || true
ps -u "$(id -u)" -o pid=,comm= | awk '$2=="lsphp"{print $1}' | xargs -r kill || true
echo "Deployed $(git log --oneline -1)"
