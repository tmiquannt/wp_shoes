#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT_DIR"

if ! command -v docker >/dev/null 2>&1; then
  printf '%s\n' 'healthcheck: docker is required' >&2
  exit 1
fi

docker compose ps --status running >/dev/null

if [[ -z "${BASE_URL:-}" ]]; then
  PUBLISHED_PORT="$(docker compose port wordpress 80 2>/dev/null | awk -F: 'END {print $NF}')"
  PORT="${PUBLISHED_PORT:-${WORDPRESS_PORT:-8080}}"
  BASE_URL="http://127.0.0.1:${PORT}"
else
  BASE_URL="$BASE_URL"
fi
HTTP_CODE="$(curl -sS -o /tmp/pace-healthcheck.html -w '%{http_code}' "$BASE_URL/")"
if [[ "$HTTP_CODE" != "200" ]]; then
  printf 'healthcheck: homepage returned HTTP %s\n' "$HTTP_CODE" >&2
  exit 1
fi

if ! grep -Eiq 'Pace|pace|wp-content' /tmp/pace-healthcheck.html; then
  printf '%s\n' 'healthcheck: homepage does not look like the WordPress storefront' >&2
  exit 1
fi

docker compose exec -T db mysqladmin ping -h localhost -u root -p"${MYSQL_ROOT_PASSWORD:-root_dev_password}" --silent >/dev/null
printf 'healthcheck: OK (%s)\n' "$BASE_URL"
