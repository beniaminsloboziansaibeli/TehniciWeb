#!/usr/bin/env bash
# Builds the static snapshot served by GitHub Pages.
# Renders each public PHP page with PHP's built-in server and saves it as
# <page>.html next to the source, with internal links rewritten to .html.
# The reservation form on the snapshot explains that it needs the PHP backend.
set -euo pipefail
cd "$(dirname "$0")/.."

PORT="${PORT:-8765}"
php -S "localhost:${PORT}" >/dev/null 2>&1 &
SERVER_PID=$!
trap 'kill "$SERVER_PID" 2>/dev/null || true' EXIT
sleep 1

for page in index about menu experience reserve; do
  curl -fsS "http://localhost:${PORT}/${page}.php" \
    | sed -E \
        -e 's/href="(index|about|menu|experience|reserve)\.php([?#"])/href="\1.html\2/g' \
        -e 's/action="reserve\.php"/action="reserve.html"/g' \
        -e '/name="_csrf_token"/d' \
        -e 's/<html lang="([a-z]+)">/<html lang="\1" data-static-site>/' \
        -e 's/^<!DOCTYPE html>$/<!DOCTYPE html>\n<!-- Static snapshot generated from '"${page}"'.php by scripts\/build-static.sh. Do not edit by hand. -->/' \
    > "${page}.html"
  echo "built ${page}.html"
done
