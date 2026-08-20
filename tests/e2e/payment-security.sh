#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
cd "$ROOT_DIR"

if git grep -nE '(sk_live|sk_test|webhook_secret|Apikey[[:space:]]+[A-Za-z0-9_-]{20,})' -- \
  ':!tests/e2e/payment-security.sh' ':!tests/php/CoreCommerceTest.php'; then
  printf '%s\n' 'FAIL: possible payment secret found in tracked/configuration surfaces' >&2
  exit 1
fi

BASE_URL="${BASE_URL:-http://127.0.0.1:8080}" bash tests/e2e/commerce-smoke.sh
printf '%s\n' 'PASS: no payment secret pattern and commerce endpoints are reachable'
