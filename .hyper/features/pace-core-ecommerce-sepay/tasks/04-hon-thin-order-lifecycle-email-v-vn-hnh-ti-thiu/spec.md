# Task: 04-hon-thin-order-lifecycle-email-v-vn-hnh-ti-thiu

## Feature: pace-core-ecommerce-sepay

## Dependencies

- **3. kim-th-lung-t-hng-v-sepay-webhook** (03-kim-th-lung-t-hng-v-sepay-webhook)

## Plan Section

### 4. Hoàn thiện order lifecycle, email và vận hành tối thiểu

**Depends on**: 3

**Files:**
- Create: `docs/production/order-operations.md`
- Create: `docs/production/email-and-status-matrix.md`
- Create: `scripts/validate-order-operations.php`
- Modify: `wp-content/themes/pace-shoes/footer.php` only if support/returns links are missing

**What to do**:
- Chuẩn hóa trạng thái Pending payment → On hold → Processing → Completed, cùng Cancelled/Failed/Refunded.
- Ghi quy trình admin xử lý, hoàn tiền, hủy, điều chỉnh stock và xử lý webhook retry.
- Cấu hình email new order, processing, completed, cancelled, failed và customer invoice; không gửi credential/order secrets.
- Thêm support/returns/privacy/terms links cần cho checkout và hậu mãi.
- Ghi SLA phản hồi và cách đối soát giao dịch SePay với order number/prefix.

**Must NOT do**:
- Không tự động chuyển Completed nếu sản phẩm vật lý chưa giao, trừ khi business xác nhận.
- Không xóa đơn để xử lý lỗi thanh toán; dùng status/notes/refund của WooCommerce.

**References**:
- `docs/production/acceptance-matrix.md` — existing release criteria.
- SePay WooCommerce docs — status transition and payment verification.

**Verify**:
- [ ] Validator kiểm tra email settings và order status mapping → PASS/diagnostics.
- [ ] Tạo test order qua sandbox, nhận đúng email và status transition.

## Task Type

modification

## Context

## discovery

User asked to implement essential e-commerce functions first. Payment choice: SePay, using https://docs.sepay.vn/ documentation and sandbox/Test Mode. Research: official SePay WooCommerce plugin supports QR bank transfer, webhook auto-confirmation and order status transition; SePay Test Mode supports simulated transactions and separates test credentials/webhooks from Live. Webhook docs require HTTP 200/201 with {success:true}, API key/HMAC/OAuth auth, idempotency by transaction id, and retries. Existing repo is WordPress + WooCommerce; custom theme delegates account/cart/checkout/order behavior to WooCommerce and has cart/product templates. WooCommerce plugin is gitignored/runtime-provided; no payment gateway config is committed. Existing Docker stack runs WordPress/MySQL. Need implement/verify auth, cart, checkout, order lifecycle, SePay sandbox setup/documentation, emails, account order history and admin workflow without inventing credentials or secrets.

## Completed Tasks

- 01-chun-ha-core-woocommerce-accountcartcheckout: Đã chuẩn hóa và ghi tài liệu native WooCommerce account/cart/checkout contract, thêm validator kiểm tra theme support, cart nonce/actions và endpoint shop/cart/checkout/account. Đã chạy PHP lint cho validator và custom templates, validator với local runtime, cùng git diff --check; tất cả đạt.
- 02-ci-t-v-cu-hnh-sepay-test-mode: Đã thêm hướng dẫn cấu hình SePay WooCommerce Test Mode, sandbox payment prefix, QR, webhook HTTPS/auth, idempotency, test cases và rollback; thêm metadata placeholders an toàn vào .env.example và README. Không đưa plugin binary hay credentials vào repo. git diff --check và secret scan đạt; bước kết nối merchant sandbox vẫn cần thực hiện trong WordPress/SePay Admin.
- 03-kim-th-lung-t-hng-v-sepay-webhook: Đã thêm commerce smoke script cho shop/cart/checkout/my-account và tài liệu test SePay happy path, sai amount/prefix, outgoing, unauthorized, duplicate webhook, retry và account/admin verification. Local endpoint smoke đạt; SePay transaction simulation được skip có chủ đích vì sandbox merchant chưa cấu hình.
