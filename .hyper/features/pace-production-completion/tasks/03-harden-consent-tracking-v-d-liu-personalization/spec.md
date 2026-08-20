# Task: 03-harden-consent-tracking-v-d-liu-personalization

## Feature: pace-production-completion

## Dependencies

- **1. Baseline hệ thống và hợp đồng production** (01-baseline-h-thng-v-hp-ng-production)
- **2. Hoàn thiện dữ liệu và cấu hình WooCommerce** (02-hon-thin-d-liu-v-cu-hnh-woocommerce)

## Plan Section

### 3. Harden consent, tracking và dữ liệu personalization

**Depends on**: 1, 2

**Files:**
- Modify: `wp-content/plugins/shoe-personalization/src/TrackingService.php`
- Modify: `wp-content/plugins/shoe-personalization/src/EventRepository.php`
- Modify: `wp-content/plugins/shoe-personalization/src/RecommendationService.php`
- Modify: `wp-content/plugins/shoe-personalization/assets/tracking.js`
- Modify: `wp-content/themes/pace-shoes/assets/consent.js`
- Create: `wp-content/plugins/shoe-personalization/tests/ConsentAndTrackingTest.php`

**What to do**:
- Chặn mọi event không thiết yếu trước consent; xử lý revoke consent và không gửi event cũ tồn đọng.
- Whitelist event/schema, sanitize payload, giới hạn retention và tránh lưu PII không cần thiết.
- Bảo đảm recommendation có fallback visitor/empty catalog và trả về rationale ngắn, ổn định.
- Thêm cơ chế version/migration cho bảng event nếu schema thay đổi.
- Ghi tài liệu data flow, retention và xóa dữ liệu theo user/session.

**Must NOT do**:
- Không dùng cookie/local storage như consent mặc định.
- Không log email, địa chỉ, token hoặc payment data.
- Không thay đổi public shortcode contract `[shoe_recommendations ...]`.

**References**:
- `wp-content/plugins/shoe-personalization/src/TrackingService.php:1-40` — event entry point.
- `wp-content/plugins/shoe-personalization/src/EventRepository.php:1-60` — persistence.
- `wp-content/themes/pace-shoes/assets/consent.js:1-10` — consent state.

**Verify**:
- [ ] `phpunit --filter ConsentAndTrackingTest` → PASS.
- [ ] Browser smoke test xác nhận 0 tracking request trước consent và request hợp lệ sau consent.

## Task Type

modification
