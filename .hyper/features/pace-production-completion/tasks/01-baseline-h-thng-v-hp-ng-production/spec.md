# Task: 01-baseline-h-thng-v-hp-ng-production

## Feature: pace-production-completion

## Dependencies

_None_

## Plan Section

### 1. Baseline hệ thống và hợp đồng production

**Depends on**: none

**Files:**
- Read: `README.md`, `PRODUCT.md`, `docker-compose.yml`
- Create: `docs/production/system-inventory.md`
- Create: `docs/production/acceptance-matrix.md`
- Test: `scripts/healthcheck.sh`

**What to do**:
- Ghi inventory plugin/theme, URL WooCommerce, environment variables, cron, filesystem và dữ liệu persistent.
- Xác định acceptance matrix cho homepage, shop, search, product, cart, checkout, account, consent và recommendation.
- Chuẩn hóa healthcheck kiểm tra database, WordPress HTTP response và plugin/theme load.
- Tách rõ local, staging, production config; đặt placeholder cho mọi secret.

**Must NOT do**:
- Không thay đổi behavior ứng dụng trong task baseline.
- Không commit `.env` hoặc dữ liệu production.

**References**:
- `docker-compose.yml:1-42` — local services.
- `PRODUCT.md:8-32` — product and accessibility constraints.

**Verify**:
- [ ] `bash scripts/healthcheck.sh` → exit 0 khi stack chạy.
- [ ] `git status --short` → không có secret mới.

## Context

## discovery

User chose scope: Production end-to-end. Existing repository is WordPress + WooCommerce via docker-compose.yml, with custom theme wp-content/themes/pace-shoes and plugin wp-content/plugins/shoe-personalization. Prior storefront feature pace-storefront-redesign is marked completed with 4/4 tasks, but no broader production plan exists. Theme includes homepage, responsive shell, WooCommerce templates, consent.js and navigation.js. Personalization plugin contains TrackingService, EventRepository, RecommendationService, AdminPage, Installer and tracking.js. Product requirements in PRODUCT.md require Vietnamese mobile-first shoe discovery, explainable recommendations, consent/data minimization, WCAG AA. Plan should cover catalog/product/cart/checkout operations, seed/configuration, personalization consent/tracking/recommendations/admin, security/performance/backup/observability, automated QA and deployment/runbook. No code edits during planning.
