# Task: 02-hon-thin-d-liu-v-cu-hnh-woocommerce

## Feature: pace-production-completion

## Dependencies

- **1. baseline-h-thng-v-hp-ng-production** (01-baseline-h-thng-v-hp-ng-production)

## Plan Section

### 2. Hoàn thiện dữ liệu và cấu hình WooCommerce

**Depends on**: 1

**Files:**
- Create: `docs/production/woocommerce-configuration.md`
- Create: `scripts/validate-woocommerce-config.php`
- Modify: `.env.example`
- Modify: `docker-compose.yml` only if staging services need explicit config

**What to do**:
- Định nghĩa taxonomy/category/activity, attributes size/fit/gender, SKU, giá, stock, shipping zone, tax, coupon và email order.
- Thiết lập checklist import catalog không hardcode product IDs và không phá variation/nonce.
- Viết validator kiểm tra các page WooCommerce, currency, stock behavior, permalink và required pages.
- Ghi quy trình seed dữ liệu demo riêng khỏi production data.

**Must NOT do**:
- Không phát sinh giá, tồn kho hoặc variation giả trong code theme.
- Không sửa checkout/payment bằng template override ngoài phạm vi cần thiết.

**References**:
- `wp-content/themes/pace-shoes/woocommerce/content-product.php:1-40` — product card contract.
- `wp-content/themes/pace-shoes/woocommerce/single-product.php:1-60` — product detail contract.

**Verify**:
- [ ] `php scripts/validate-woocommerce-config.php` → PASS hoặc báo lỗi cấu hình cụ thể.
- [ ] Smoke URLs `/shop/`, `/cart/`, `/checkout/`, `/my-account/` không trả 5xx.

## Task Type

modification

## Context

## discovery

User chose scope: Production end-to-end. Existing repository is WordPress + WooCommerce via docker-compose.yml, with custom theme wp-content/themes/pace-shoes and plugin wp-content/plugins/shoe-personalization. Prior storefront feature pace-storefront-redesign is marked completed with 4/4 tasks, but no broader production plan exists. Theme includes homepage, responsive shell, WooCommerce templates, consent.js and navigation.js. Personalization plugin contains TrackingService, EventRepository, RecommendationService, AdminPage, Installer and tracking.js. Product requirements in PRODUCT.md require Vietnamese mobile-first shoe discovery, explainable recommendations, consent/data minimization, WCAG AA. Plan should cover catalog/product/cart/checkout operations, seed/configuration, personalization consent/tracking/recommendations/admin, security/performance/backup/observability, automated QA and deployment/runbook. No code edits during planning.

## Completed Tasks

- 01-baseline-h-thng-v-hp-ng-production: Đã tạo inventory hệ thống, acceptance matrix và script healthcheck tự phát hiện published WordPress port, kiểm tra HTTP storefront, WordPress marker và MySQL readiness. Đã chạy bash -n, git diff --check và bash scripts/healthcheck.sh thành công; không thêm secret.
