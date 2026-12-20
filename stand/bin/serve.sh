#!/usr/bin/env bash
# Starts the provisioned market on localhost:$PORT (background) and waits until the product page answers.
set -euo pipefail
: "${MARKET:?set MARKET=fr|se|ro}"
REPO_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
STAND_DIR="${STAND_DIR:-$REPO_DIR/.stand}"
PORT="${PORT:-8080}"
WP_DIR="$STAND_DIR/$MARKET/wp"
PRODUCT_PATH="$(cat "$STAND_DIR/$MARKET/product-path.txt")"

# Several workers: WooCommerce makes loopback requests that would deadlock a single-threaded server.
PHP_CLI_SERVER_WORKERS=4 nohup wp --path="$WP_DIR" server --host=127.0.0.1 --port="$PORT" \
  >"$STAND_DIR/$MARKET/server.log" 2>&1 &
echo $! >"$STAND_DIR/$MARKET/server.pid"

code=000
for _ in $(seq 1 60); do
  code="$(curl -s -o /dev/null -w '%{http_code}' "http://localhost:${PORT}${PRODUCT_PATH}" || true)"
  if [ "$code" = "200" ]; then echo "up: http://localhost:${PORT}${PRODUCT_PATH}"; exit 0; fi
  sleep 1
done
echo "server did not answer 200 (last: $code)" >&2
tail -n 30 "$STAND_DIR/$MARKET/server.log" >&2 || true
exit 1
