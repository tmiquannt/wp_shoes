# Pace Core E-commerce with SePay Sandbox

## Discovery

### Original Request
- "ok truoc tien hay implement cac chuc nang can thiet di da"

### Interview Summary
- Ưu tiên MVP core e-commerce trước personalization nâng cao.
- Thanh toán: dùng SePay theo tài liệu chính thức, chạy Test Mode/Sandbox trước.
- Không tự viết payment gateway nếu plugin WooCommerce chính thức đáp ứng; không commit credentials.

### Research Findings
- `wp-content/themes/pace-shoes/functions.php:1-32`: theme đã bật WooCommerce và tạo URL cho account/cart.
- `wp-content/themes/pace-shoes/woocommerce/cart/cart.php:1-27`: cart template dùng native WooCommerce actions, nonce, quantity và cart URL.
- `wp-content/themes/pace-shoes/woocommerce/single-product.php:1-21`: product page giữ native single-product hooks/form.
- `wp-content/plugins/shoe-personalization/src/TrackingService.php:13-18,71-83`: purchase tracking dựa trên `woocommerce_thankyou`; cần tránh ghi nhận khi consent không hợp lệ.
- `docker-compose.yml:1-42`: WordPress/MySQL local runtime; WooCommerce plugin không nằm trong repository do `.gitignore`.
- SePay WooCommerce docs: plugin chính thức tạo QR chuyển khoản, nhận webhook và cập nhật đơn khi thanh toán đủ; Test Mode tách biệt với Live; webhook cần auth, trả HTTP 200/201 + `{success:true}` và xử lý idempotent theo transaction `id`.

---

## Non-Goals
- Không tự xây hệ thống auth/order/payment thay thế WooCommerce.
- Không commit SePay API key, webhook secret, bank account hoặc dữ liệu khách hàng.
- Không bật Live payment; chỉ sandbox/Test Mode trong phase này.
- Không triển khai Stripe, VNPay, MoMo, COD nâng cao hoặc tích hợp vận chuyển bên thứ ba.
- Không thay đổi recommendation algorithm ngoài việc bảo đảm purchase hook không vi phạm consent.

## Ghost Diffs
- Dùng plugin SePay WooCommerce chính thức thay vì tự tạo `WC_Payment_Gateway`; giảm rủi ro bảo mật và bám flow QR/webhook đã được nhà cung cấp hỗ trợ.
- Giữ account/cart/checkout/order lifecycle native WooCommerce thay vì custom REST backend.
- Tạo tài liệu và preflight/acceptance scripts trong repository; cấu hình merchant thật nằm trong WordPress/SePay sandbox, không nằm trong git.

---

## Tasks

### 1. Chuẩn hóa core WooCommerce account/cart/checkout

**Depends on**: none

**Files:**
- Modify: `wp-content/themes/pace-shoes/functions.php`
- Modify: `wp-content/themes/pace-shoes/header.php`
- Modify: `wp-content/themes/pace-shoes/woocommerce/cart/cart.php`
- Create: `docs/production/core-commerce-config.md`
- Create: `scripts/validate-core-commerce.php`

**What to do**:
- Xác nhận và cấu hình các page Shop, Cart, Checkout, My Account bằng WooCommerce; không hardcode ID.
- Bảo đảm account link dẫn đến My Account, hỗ trợ login/register/lost password và order history native.
- Bảo đảm cart giữ quantity, remove, nonce, notices, totals và checkout CTA native.
- Bảo đảm checkout giữ billing/shipping fields, order notes, terms/privacy, nonce và payment method output.
- Validator kiểm tra WooCommerce active, required pages/permalinks, theme support và endpoint HTTP không 5xx.

**Must NOT do**:
- Không thay WooCommerce checkout bằng custom form.
- Không lưu mật khẩu/thẻ thanh toán trong code hoặc log.

**References**:
- `functions.php:7-32` — current WooCommerce support and URLs.
- `woocommerce/cart/cart.php:5-26` — native cart contract.

**Verify**:
- [ ] `php -l` trên file PHP custom → no syntax errors.
- [ ] `php scripts/validate-core-commerce.php` → PASS hoặc báo lỗi cấu hình cụ thể.
- [ ] Smoke `/shop/`, `/cart/`, `/checkout/`, `/my-account/` → không 5xx.

### 2. Cài đặt và cấu hình SePay Test Mode

**Depends on**: 1

**Files:**
- Create: `docs/production/sepay-sandbox-setup.md`
- Modify: `.env.example` chỉ thêm tên biến placeholder không có secret
- Modify: `README.md`
- Modify: `.gitignore` nếu cần bảo vệ artifact test

**What to do**:
- Ghi từng bước cài plugin SePay Gateway chính thức, bật WooCommerce payment method và kết nối tài khoản sandbox.
- Ghi cấu hình bank account test, payment prefix 2–5 ký tự, QR display, trạng thái sau thanh toán và webhook URL.
- Tách rõ Test Mode credentials/webhooks khỏi Live; document không commit API key/webhook secret.
- Thiết lập tiền tệ/format, email sender, order status và hướng dẫn tạo test transaction nhỏ.
- Ghi rollback: disable gateway, giữ đơn pending/on-hold, không xóa order history.

**Must NOT do**:
- Không tải/commit plugin binary hoặc credentials nếu chưa có cơ chế artifact hợp lệ.
- Không dùng URL webhook localhost khi test SePay thật; dùng tunnel/staging HTTPS được bảo vệ.

**References**:
- SePay WooCommerce docs: `https://docs.sepay.vn/woocommerce.html`.
- SePay Test Mode docs: `https://docs.sepay.vn/gia-lap-giao-dich.html`.

**Verify**:
- [ ] `git diff --check` → pass.
- [ ] Scan tracked files không có API key/secret patterns.
- [ ] WordPress admin checklist xác nhận gateway hiển thị tại checkout trong Test Mode.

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
