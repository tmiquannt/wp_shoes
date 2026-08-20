#!/usr/bin/env bash
set -euo pipefail

BASE_URL="${BASE_URL:-http://127.0.0.1:8080}"
failed=0

check_page() {
  local path="$1"
  local code
  code="$(curl -sS -o /tmp/pace-commerce-smoke.html -w '%{http_code}' "${BASE_URL}${path}")"
  if [[ "$code" =~ ^5 ]]; then
    printf 'FAIL %s returned HTTP %s\n' "$path" "$code" >&2
    failed=1
  else
    printf 'PASS %s returned HTTP %s\n' "$path" "$code"
  fi
}

for path in /shop/ /cart/ /checkout/ /my-account/; do
  check_page "$path"
done

if [[ "${SEPAY_E2E:-0}" != "1" ]]; then
  printf '%s\n' 'SKIP SePay transaction simulation: set SEPAY_E2E=1 after sandbox is configured.'
else
  : "${SEPAY_TEST_ORDER_ID:?SEPAY_TEST_ORDER_ID is required for SePay E2E mode}"
  printf 'INFO SePay E2E order %s must be created and paid through Test Mode; no database/status shortcut is allowed.\n' "$SEPAY_TEST_ORDER_ID"
fi

exit "$failed"
