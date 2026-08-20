# Task: 05-regression-security-v-go-live-gate-cho-core-commerce

## Feature: pace-core-ecommerce-sepay

## Dependencies

- **1. chun-ha-core-woocommerce-accountcartcheckout** (01-chun-ha-core-woocommerce-accountcartcheckout)
- **2. ci-t-v-cu-hnh-sepay-test-mode** (02-ci-t-v-cu-hnh-sepay-test-mode)
- **3. kim-th-lung-t-hng-v-sepay-webhook** (03-kim-th-lung-t-hng-v-sepay-webhook)
- **4. hon-thin-order-lifecycle-email-v-vn-hnh-ti-thiu** (04-hon-thin-order-lifecycle-email-v-vn-hnh-ti-thiu)

## Plan Section

### 5. Regression, security và go-live gate cho core commerce

**Depends on**: 1, 2, 3, 4

**Files:**
- Create: `tests/php/CoreCommerceTest.php`
- Create: `tests/e2e/payment-security.sh`
- Create: `docs/production/core-commerce-go-live.md`
- Modify: `docs/production/acceptance-matrix.md`

**What to do**:
- Test nonce/permission, guest vs customer account, cart session, order ownership và checkout errors.
- Test không expose payment credentials, webhook unauthorized, duplicate webhook idempotency và no client-side payment trust.
- Chạy browser smoke mobile/desktop cho auth/cart/checkout/thank-you/order-history.
- Chốt evidence cho SePay sandbox trước khi cho phép chuyển sang Live configuration.

**Must NOT do**:
- Không tuyên bố payment production-ready nếu chưa có successful sandbox transaction và invalid/duplicate webhook evidence.
- Không bật Live gateway trong code hoặc tự động hóa deploy.

**References**:
- `PRODUCT.md:25-32` — accessibility/privacy.
- SePay webhook docs — authentication, response and retries.

**Verify**:
- [ ] `phpunit -c phpunit.xml.dist --filter CoreCommerceTest` → PASS.
- [ ] `bash tests/e2e/payment-security.sh` → PASS.
- [ ] `git diff --check` và secret scan → PASS.
- [ ] Go-live checklist ghi rõ READY/BLOCKED cho sandbox.

## Task Type

modification

## Context

## discovery

User asked to implement essential e-commerce functions first. Payment choice: SePay, using https://docs.sepay.vn/ documentation and sandbox/Test Mode. Research: official SePay WooCommerce plugin supports QR bank transfer, webhook auto-confirmation and order status transition; SePay Test Mode supports simulated transactions and separates test credentials/webhooks from Live. Webhook docs require HTTP 200/201 with {success:true}, API key/HMAC/OAuth auth, idempotency by transaction id, and retries. Existing repo is WordPress + WooCommerce; custom theme delegates account/cart/checkout/order behavior to WooCommerce and has cart/product templates. WooCommerce plugin is gitignored/runtime-provided; no payment gateway config is committed. Existing Docker stack runs WordPress/MySQL. Need implement/verify auth, cart, checkout, order lifecycle, SePay sandbox setup/documentation, emails, account order history and admin workflow without inventing credentials or secrets.

## Completed Tasks

- 01-chun-ha-core-woocommerce-accountcartcheckout: Đã chuẩn hóa và ghi tài liệu native WooCommerce account/cart/checkout contract, thêm validator kiểm tra theme support, cart nonce/actions và endpoint shop/cart/checkout/account. Đã chạy PHP lint cho validator và custom templates, validator với local runtime, cùng git diff --check; tất cả đạt.
- 02-ci-t-v-cu-hnh-sepay-test-mode: Đã thêm hướng dẫn cấu hình SePay WooCommerce Test Mode, sandbox payment prefix, QR, webhook HTTPS/auth, idempotency, test cases và rollback; thêm metadata placeholders an toàn vào .env.example và README. Không đưa plugin binary hay credentials vào repo. git diff --check và secret scan đạt; bước kết nối merchant sandbox vẫn cần thực hiện trong WordPress/SePay Admin.
- 03-kim-th-lung-t-hng-v-sepay-webhook: Đã thêm commerce smoke script cho shop/cart/checkout/my-account và tài liệu test SePay happy path, sai amount/prefix, outgoing, unauthorized, duplicate webhook, retry và account/admin verification. Local endpoint smoke đạt; SePay transaction simulation được skip có chủ đích vì sandbox merchant chưa cấu hình.
- 04-hon-thin-order-lifecycle-email-v-vn-hnh-ti-thiu: Đã bổ sung order lifecycle, quy trình admin đối soát SePay, xử lý retry/refund/stock và email/status matrix; thêm validator kiểm tra tài liệu và toàn bộ status cốt lõi. PHP lint, validator và git diff --check đều đạt.
