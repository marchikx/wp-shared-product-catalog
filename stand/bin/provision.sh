#!/usr/bin/env bash
# Brings up one market as a clean WordPress + WooCommerce + ACF install with its own database,
# the shared theme from this repo and a copy of the shared catalog.
#
# Usage: MARKET=fr stand/bin/provision.sh
# Env:   DB_HOST DB_PORT DB_USER DB_PASS   (defaults: CI service on 127.0.0.1:3306)
#        PORT (default 8080)               STAND_DIR (default .stand)
set -euo pipefail

: "${MARKET:?set MARKET=fr|se|ro}"
REPO_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
STAND_DIR="${STAND_DIR:-$REPO_DIR/.stand}"
DB_HOST="${DB_HOST:-127.0.0.1}"
DB_PORT="${DB_PORT:-3306}"
DB_USER="${DB_USER:-root}"
DB_PASS="${DB_PASS-root}"
PORT="${PORT:-8080}"
WP_DIR="$STAND_DIR/$MARKET/wp"
DB_NAME="wp_${MARKET}"
URL="http://localhost:${PORT}"

# Pinned versions (see README "Versions").
WP_VERSION="${WP_VERSION:-7.2}"
WC_VERSION="${WC_VERSION:-11.4.1}"
ACF_VERSION="${ACF_VERSION:-6.8.13.1}"

# One retry for steps that touch the network.
retry() { "$@" || { echo "retrying once: $*" >&2; sleep 5; "$@"; }; }
wp() { command wp --path="$WP_DIR" "$@"; }

rm -rf "${STAND_DIR:?}/${MARKET:?}"
mkdir -p "$WP_DIR" "$STAND_DIR/shared"
cp "$REPO_DIR/catalog/catalog.json" "$STAND_DIR/shared/catalog.json"

retry command wp core download --path="$WP_DIR" --version="$WP_VERSION" --force >/dev/null

wp config create --dbname="$DB_NAME" --dbuser="$DB_USER" --dbpass="$DB_PASS" --dbhost="$DB_HOST:$DB_PORT" --skip-check >/dev/null
wp config set DISABLE_WP_CRON true --raw >/dev/null
wp config set WP_DEBUG true --raw >/dev/null
wp config set WP_DEBUG_LOG true --raw >/dev/null
wp config set WP_DEBUG_DISPLAY false --raw >/dev/null
wp db create 2>/dev/null || wp db reset --yes >/dev/null
wp core install --url="$URL" --title="stand-$MARKET" --admin_user=admin \
  --admin_password="$(head -c 18 /dev/urandom | base64 | tr -d '/+=')" \
  --admin_email=admin@example.com --skip-email >/dev/null

retry wp plugin install woocommerce --version="$WC_VERSION" --activate
# WooCommerce schedules a one-off setup-wizard redirect on first load; in a CLI process it swallows the next command.
wp db query "DELETE FROM wp_options WHERE option_name IN ('_transient__wc_activation_redirect','_transient_timeout__wc_activation_redirect')"
retry wp plugin install advanced-custom-fields --version="$ACF_VERSION" --activate

# Site language: install the real language pack (WordPress ignores WPLANG for languages that are not installed).
LOCALE="$(php -r 'echo json_decode(file_get_contents($argv[1]), true)["locale"];' "$REPO_DIR/stand/markets/$MARKET.json")"
retry wp language core install "$LOCALE" --activate
retry wp language plugin install woocommerce "$LOCALE"
wp plugin is-active woocommerce
wp plugin is-active advanced-custom-fields
# A copy, not a symlink: the PHP built-in server does not serve static files through links.
cp -R "$REPO_DIR/theme/shared-shop" "$WP_DIR/wp-content/themes/shared-shop"
wp theme activate shared-shop >/dev/null

REPO_DIR="$REPO_DIR" STAND_DIR="$STAND_DIR" CATALOG_PATH="$STAND_DIR/shared/catalog.json" \
  wp eval-file "$REPO_DIR/stand/bin/seed.php" "$MARKET"

wp post list --post_type=product --field=url | head -n 1 | sed -E 's#^https?://[^/]+##' > "$STAND_DIR/$MARKET/product-path.txt"
echo "provisioned $MARKET: WordPress $(wp core version) / WooCommerce $(wp plugin get woocommerce --field=version) / ACF $(wp plugin get advanced-custom-fields --field=version)"
