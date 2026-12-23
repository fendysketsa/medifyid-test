#!/usr/bin/env bash
# Menjalankan aplikasi untuk development lokal (database + web server).
set -euo pipefail

cd "$(dirname "$0")"

./.localdb/start.sh

PHP_BIN="${PHP_BIN:-/www/server/php/83/bin/php}"

exec "$PHP_BIN" artisan serve --host=0.0.0.0 --port=8000
