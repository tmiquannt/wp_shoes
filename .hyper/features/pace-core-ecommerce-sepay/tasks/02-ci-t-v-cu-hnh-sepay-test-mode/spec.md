# Task: 02-ci-t-v-cu-hnh-sepay-test-mode

## Feature: pace-core-ecommerce-sepay

## Dependencies

- **1. chun-ha-core-woocommerce-accountcartcheckout** (01-chun-ha-core-woocommerce-accountcartcheckout)

## Plan Section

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

## Task Type

modification

## Context

## discovery

User asked to implement essential e-commerce functions first. Payment choice: SePay, using https://docs.sepay.vn/ documentation and sandbox/Test Mode. Research: official SePay WooCommerce plugin supports QR bank transfer, webhook auto-confirmation and order status transition; SePay Test Mode supports simulated transactions and separates test credentials/webhooks from Live. Webhook docs require HTTP 200/201 with {success:true}, API key/HMAC/OAuth auth, idempotency by transaction id, and retries. Existing repo is WordPress + WooCommerce; custom theme delegates account/cart/checkout/order behavior to WooCommerce and has cart/product templates. WooCommerce plugin is gitignored/runtime-provided; no payment gateway config is committed. Existing Docker stack runs WordPress/MySQL. Need implement/verify auth, cart, checkout, order lifecycle, SePay sandbox setup/documentation, emails, account order history and admin workflow without inventing credentials or secrets.

## Completed Tasks

- 01-chun-ha-core-woocommerce-accountcartcheckout: Đã chuẩn hóa và ghi tài liệu native WooCommerce account/cart/checkout contract, thêm validator kiểm tra theme support, cart nonce/actions và endpoint shop/cart/checkout/account. Đã chạy PHP lint cho validator và custom templates, validator với local runtime, cùng git diff --check; tất cả đạt.
