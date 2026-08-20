# Task: 01-chun-ha-core-woocommerce-accountcartcheckout

## Feature: pace-core-ecommerce-sepay

## Dependencies

_None_

## Plan Section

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

## Task Type

modification

## Context

## discovery

User asked to implement essential e-commerce functions first. Payment choice: SePay, using https://docs.sepay.vn/ documentation and sandbox/Test Mode. Research: official SePay WooCommerce plugin supports QR bank transfer, webhook auto-confirmation and order status transition; SePay Test Mode supports simulated transactions and separates test credentials/webhooks from Live. Webhook docs require HTTP 200/201 with {success:true}, API key/HMAC/OAuth auth, idempotency by transaction id, and retries. Existing repo is WordPress + WooCommerce; custom theme delegates account/cart/checkout/order behavior to WooCommerce and has cart/product templates. WooCommerce plugin is gitignored/runtime-provided; no payment gateway config is committed. Existing Docker stack runs WordPress/MySQL. Need implement/verify auth, cart, checkout, order lifecycle, SePay sandbox setup/documentation, emails, account order history and admin workflow without inventing credentials or secrets.
