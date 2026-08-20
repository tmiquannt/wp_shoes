# Task: 03-kim-th-lung-t-hng-v-sepay-webhook

## Feature: pace-core-ecommerce-sepay

## Dependencies

- **2. ci-t-v-cu-hnh-sepay-test-mode** (02-ci-t-v-cu-hnh-sepay-test-mode)

## Plan Section

### 3. Kiểm thử luồng đặt hàng và SePay webhook

**Depends on**: 2

**Files:**
- Create: `tests/e2e/commerce-smoke.sh`
- Create: `docs/production/sepay-test-cases.md`
- Modify: `scripts/validate-core-commerce.php`

**What to do**:
- Test guest/customer: xem sản phẩm → chọn variation → add cart → checkout → tạo order On-hold.
- Test SePay: QR hiển thị, mô phỏng giao dịch Test Mode đúng amount/content, webhook xác thực và chuyển order sang Processing/Completed.
- Test sai amount, sai prefix, duplicate transaction ID, giao dịch outgoing và webhook unauthorized; không đánh dấu paid.
- Test payment refresh/retry không tạo duplicate order hoặc duplicate purchase event.
- Kiểm tra customer nhận order confirmation/payment email và xem order trong My Account; admin xem notes/status trong WooCommerce.

**Must NOT do**:
- Không giả lập thành công bằng cách sửa trực tiếp database/order status.
- Không đánh dấu paid chỉ vì client redirect về thank-you page.

**References**:
- SePay webhook docs: `https://docs.sepay.vn/tich-hop-webhooks.html`.
- `TrackingService.php:16,71-83` — existing thank-you/purchase hook.

**Verify**:
- [ ] `bash tests/e2e/commerce-smoke.sh` → PASS cho local reachable endpoints.
- [ ] SePay Test Mode simulation produces exactly one paid transition.
- [ ] Duplicate/invalid webhook tests leave order unpaid.

## Task Type

modification

## Context

## discovery

User asked to implement essential e-commerce functions first. Payment choice: SePay, using https://docs.sepay.vn/ documentation and sandbox/Test Mode. Research: official SePay WooCommerce plugin supports QR bank transfer, webhook auto-confirmation and order status transition; SePay Test Mode supports simulated transactions and separates test credentials/webhooks from Live. Webhook docs require HTTP 200/201 with {success:true}, API key/HMAC/OAuth auth, idempotency by transaction id, and retries. Existing repo is WordPress + WooCommerce; custom theme delegates account/cart/checkout/order behavior to WooCommerce and has cart/product templates. WooCommerce plugin is gitignored/runtime-provided; no payment gateway config is committed. Existing Docker stack runs WordPress/MySQL. Need implement/verify auth, cart, checkout, order lifecycle, SePay sandbox setup/documentation, emails, account order history and admin workflow without inventing credentials or secrets.

## Completed Tasks

- 01-chun-ha-core-woocommerce-accountcartcheckout: Đã chuẩn hóa và ghi tài liệu native WooCommerce account/cart/checkout contract, thêm validator kiểm tra theme support, cart nonce/actions và endpoint shop/cart/checkout/account. Đã chạy PHP lint cho validator và custom templates, validator với local runtime, cùng git diff --check; tất cả đạt.
- 02-ci-t-v-cu-hnh-sepay-test-mode: Đã thêm hướng dẫn cấu hình SePay WooCommerce Test Mode, sandbox payment prefix, QR, webhook HTTPS/auth, idempotency, test cases và rollback; thêm metadata placeholders an toàn vào .env.example và README. Không đưa plugin binary hay credentials vào repo. git diff --check và secret scan đạt; bước kết nối merchant sandbox vẫn cần thực hiện trong WordPress/SePay Admin.
