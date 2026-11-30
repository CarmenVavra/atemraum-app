#!/usr/bin/env bash
# =====================================================================
#  Atemraum – Deployment (z. B. netcup Webhosting / vServer mit SSH)
#
#  Konfiguration über Umgebungsvariablen oder eine lokale .deploy.env:
#    DEPLOY_HOST=ssh-user@example.netcup.net
#    DEPLOY_PATH=/var/www/vhosts/example.de/atemraum   # App-Root (NICHT der Webroot)
#    DEPLOY_PHP=php                                    # ggf. /usr/bin/php8.3
#    DEPLOY_COMPOSER=composer                          # ggf. "php composer.phar"
#
#  Der Webroot der Domain muss auf  $DEPLOY_PATH/public  zeigen.
#  Ablauf: Tests → Assets bauen → rsync → composer/migrate/cache auf dem Server.
# =====================================================================
set -euo pipefail

cd "$(dirname "$0")"
[ -f .deploy.env ] && set -a && . ./.deploy.env && set +a

: "${DEPLOY_HOST:?Bitte DEPLOY_HOST setzen (z. B. in .deploy.env)}"
: "${DEPLOY_PATH:?Bitte DEPLOY_PATH setzen (z. B. in .deploy.env)}"
DEPLOY_PHP="${DEPLOY_PHP:-php}"
DEPLOY_COMPOSER="${DEPLOY_COMPOSER:-composer}"

echo "▶ Tests & Code-Stil prüfen"
php artisan test
./vendor/bin/pint --test

echo "▶ Frontend bauen"
npm ci
npm run build
rm -f public/hot

echo "▶ Dateien übertragen nach $DEPLOY_HOST:$DEPLOY_PATH"
rsync -az --delete \
  --exclude='.git' \
  --exclude='.env' \
  --exclude='.deploy.env' \
  --exclude='node_modules' \
  --exclude='vendor' \
  --exclude='storage/logs/*' \
  --exclude='storage/framework/sessions/*' \
  --exclude='storage/framework/cache/data/*' \
  --exclude='storage/framework/views/*' \
  --exclude='database/database.sqlite' \
  --exclude='UI_Mockups' \
  --exclude='tests' \
  ./ "$DEPLOY_HOST:$DEPLOY_PATH/"

echo "▶ Server: Abhängigkeiten, Migrationen, Caches"
ssh "$DEPLOY_HOST" bash -s <<EOF
set -euo pipefail
cd "$DEPLOY_PATH"
$DEPLOY_COMPOSER install --no-dev --optimize-autoloader --no-interaction
$DEPLOY_PHP artisan down --retry=30 || true
$DEPLOY_PHP artisan migrate --force
$DEPLOY_PHP artisan optimize:clear
$DEPLOY_PHP artisan config:cache
$DEPLOY_PHP artisan route:cache
$DEPLOY_PHP artisan view:cache
$DEPLOY_PHP artisan storage:link || true
$DEPLOY_PHP artisan up
EOF

echo "✓ Deployment abgeschlossen."
