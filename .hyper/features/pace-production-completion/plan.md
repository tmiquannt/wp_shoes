# Pace Shoes Production Completion

## Discovery

### Original Request
- "len plan xay dung hoan thien he thong"

### Interview Summary
- Phạm vi được chốt: **Production end-to-end**.
- Mục tiêu: hoàn thiện toàn bộ hệ thống bán giày Pace Shoes, không chỉ storefront; bao gồm vận hành WooCommerce, cá nhân hóa, bảo mật, chất lượng và triển khai.
- Nguyên tắc giữ nguyên: WordPress/WooCommerce rendering, mobile-first tiếng Việt, recommendation phải giải thích được, tracking chỉ sau consent, WCAG AA.

### Research Findings
- `PRODUCT.md:8-32`: người dùng cần tìm theo hoạt động, size, giá; recommendation cần lý do rõ ràng; yêu cầu consent, data minimization và WCAG AA.
- `docker-compose.yml:1-42`: local stack hiện chỉ có MySQL và WordPress, dữ liệu dùng named volumes; chưa có health/backup/deploy production.
- `wp-content/themes/pace-shoes/functions.php:1-14`: theme đã bật WooCommerce và enqueue asset cơ bản.
- `wp-content/themes/pace-shoes/front-page.php:1-32` và `woocommerce/*`: storefront shell, homepage, catalog, product và cart đã được xây dựng ở feature trước; cần harden thay vì viết lại.
- `wp-content/plugins/shoe-personalization/src/TrackingService.php:1-40`, `EventRepository.php:1-60`, `RecommendationService.php:1-60`: đã có nền tracking/event/recommendation nhưng cần kiểm tra consent, retention, fallback và hiệu quả vận hành.
- `wp-content/plugins/shoe-personalization/src/AdminPage.php:1-40`, `Installer.php:1-40`: đã có điểm mở rộng admin/schema; cần hoàn thiện quyền hạn, migration và màn hình điều khiển.
- `wp-content/themes/pace-shoes/assets/consent.js:1-10` và plugin `assets/tracking.js:1-30`: consent/tracking tồn tại nhưng cần kiểm thử end-to-end trước production.

---

## Non-Goals (What we're NOT building)
- Không thay WooCommerce bằng backend thương mại điện tử tự viết.
- Không xây payment gateway riêng; chỉ tích hợp gateway được chọn và cấu hình qua WooCommerce.
- Không huấn luyện ML/recommendation engine mới trong phase đầu; dùng rule/service hiện tại, bổ sung explainability và đo lường.
- Không xây native mobile app, SPA riêng hoặc microservices.
- Không sao chép thương hiệu, layout, tài sản hay mã nguồn của Nike/On/HOKA.
- Không đưa secret, dữ liệu khách hàng thật hoặc database dump vào git.

## Ghost Diffs
- Giữ PHP/WooCommerce server-rendered thay vì SPA để bảo toàn SEO, hooks và khả năng vận hành.
- Giữ plugin personalization hiện tại thay vì thay schema; chỉ bổ sung migration, consent guard, admin controls và observability.
- Dùng Docker cho local/staging nhưng production deployment phải có backup/rollback rõ ràng, không phụ thuộc named volume thủ công.
- Ưu tiên PHPUnit/WordPress integration và browser smoke tests; không thêm framework test frontend nặng nếu không cần.

---

## Tasks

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

### 4. Hoàn thiện admin controls và observability

**Depends on**: 3

**Files:**
- Modify: `wp-content/plugins/shoe-personalization/src/AdminPage.php`
- Modify: `wp-content/plugins/shoe-personalization/src/RecommendationService.php`
- Modify: `wp-content/plugins/shoe-personalization/shoe-personalization.php`
- Create: `wp-content/plugins/shoe-personalization/src/Settings.php`
- Create: `docs/production/admin-runbook.md`

**What to do**:
- Thêm capability check, nonce, sanitization/escaping cho admin settings.
- Cho phép bật/tắt recommendation, chỉnh giới hạn/strategy và xem event aggregate tối thiểu; không hiển thị raw PII.
- Thêm structured logs cho lỗi tracking/recommendation với rate limit và context an toàn.
- Cung cấp thông tin plugin version/schema version và migration status.

**Must NOT do**:
- Không cho admin nhập PHP/query tùy ý.
- Không expose endpoint/event data cho unauthenticated users.

**References**:
- `wp-content/plugins/shoe-personalization/src/AdminPage.php:1-40` — current admin surface.
- `wp-content/plugins/shoe-personalization/src/Installer.php:1-40` — installation/migration.

**Verify**:
- [ ] `phpunit --filter Admin` → PASS.
- [ ] Người dùng không có capability → HTTP 403/không thấy menu; admin hợp lệ → settings lưu được.

### 5. Bảo mật, hiệu năng, SEO và khả năng phục hồi

**Depends on**: 2, 3, 4

**Files:**
- Modify: `docker-compose.yml`
- Modify: `.env.example`
- Modify: `wp-content/themes/pace-shoes/functions.php`
- Modify: `wp-content/themes/pace-shoes/style.css`
- Create: `scripts/backup-wordpress.sh`
- Create: `scripts/restore-wordpress.sh`
- Create: `docs/production/security-performance.md`

**What to do**:
- Tắt debug/đổi secret production, kiểm tra file permissions, HTTPS/proxy headers, least privilege DB và admin hardening.
- Tối ưu image loading, enqueue asset, cache headers và tránh query N+1 trong recommendation/catalog.
- Xác định sitemap/robots/canonical/structured data và noindex cho account/cart/checkout phù hợp.
- Tạo backup database + wp-content, checksum, restore rehearsal và rollback procedure.
- Thiết lập healthcheck, log rotation và cảnh báo lỗi 5xx/DB/plugin.

**Must NOT do**:
- Không xóa dữ liệu để “tối ưu” nếu chưa backup.
- Không bật cache phá nonce/cart/session.
- Không dùng backup script với credential hardcode.

**References**:
- `docker-compose.yml:10-42` — persistence and service health.
- `wp-content/themes/pace-shoes/functions.php:1-14` — asset loading.

**Verify**:
- [ ] `bash scripts/backup-wordpress.sh` → tạo archive có checksum.
- [ ] `bash scripts/restore-wordpress.sh <archive>` → restore vào môi trường disposable thành công.
- [ ] Lighthouse/HTTP smoke không có blocker P0/P1; không có secret trong tracked files.

### 6. Automated QA và accessibility regression suite

**Depends on**: 2, 3, 4, 5

**Files:**
- Create: `tests/php/ThemeAndPluginTest.php`
- Create: `tests/browser/storefront.smoke.js`
- Create: `tests/browser/accessibility.smoke.js`
- Create: `phpunit.xml.dist`
- Create: `package.json`
- Modify: `README.md`

**What to do**:
- Test PHP syntax, plugin activation/migration, shortcode fallback, WooCommerce hooks, admin permissions và consent guard.
- Browser-test desktop/mobile cho homepage, search, shop, product, cart, checkout, account, menu, consent, keyboard focus và reduced motion.
- Kiểm tra không horizontal overflow, không 5xx, form action/nonce còn nguyên và recommendation rationale hiển thị đúng.
- Thêm CI command chạy lint + unit/integration + browser smoke; artifact lưu screenshot/log khi fail.

**Must NOT do**:
- Không coi `php -l` là đủ để kết luận production-ready.
- Không bỏ qua test do WooCommerce catalog rỗng; phải có fixture/empty-state assertion.

**References**:
- `wp-content/themes/pace-shoes/header.php:1-40` — navigation/accessibility.
- `wp-content/themes/pace-shoes/assets/navigation.js:1-80` — menu behavior.
- `PRODUCT.md:25-32` — WCAG expectations.

**Verify**:
- [ ] `php -l` trên mọi PHP custom file → không syntax error.
- [ ] `vendor/bin/phpunit -c phpunit.xml.dist` → PASS.
- [ ] `node tests/browser/storefront.smoke.js` và `node tests/browser/accessibility.smoke.js` → PASS.

### 7. Staging, deployment, migration và vận hành

**Depends on**: 1, 2, 3, 4, 5, 6

**Files:**
- Create: `docs/production/deployment-runbook.md`
- Create: `docs/production/rollback-runbook.md`
- Create: `scripts/preflight-production.sh`
- Modify: `README.md`
- Modify: `.env.example`

**What to do**:
- Định nghĩa pipeline: build/validate → backup → deploy code → migrate → smoke test → promote/rollback.
- Ghi rõ thứ tự cập nhật plugin/theme, database migration, cache purge và maintenance window.
- Thiết lập staging data anonymization, access control và smoke URLs.
- Tạo preflight kiểm tra env, PHP/WP/WooCommerce versions, disk, DB connectivity, HTTPS và backup freshness.
- Ghi owner/on-call, incident severity, rollback trigger và post-deploy checklist.

**Must NOT do**:
- Không deploy trực tiếp bằng cách sửa named volume production thủ công.
- Không chạy destructive migration không có backup và rollback.

**References**:
- `docker-compose.yml:1-42` — current local deployment assumptions.
- `README.md:1-30` — developer setup/documentation entry point.

**Verify**:
- [ ] `bash scripts/preflight-production.sh` → PASS trên staging-like env.
- [ ] Deployment rehearsal hoàn tất với backup, migration, smoke và rollback log.
- [ ] `git diff --check` → không whitespace error.

### 8. Go-live gate và sign-off

**Depends on**: 7

**Files:**
- Create: `docs/production/go-live-checklist.md`
- Create: `docs/production/known-limitations.md`

**What to do**:
- Tổng hợp evidence từ acceptance matrix, security/performance, accessibility, restore rehearsal và browser smoke.
- Chốt các metric ban đầu: checkout success, 5xx, recommendation CTR/coverage, consent rate, page performance và order email delivery.
- Ghi known limitations và kế hoạch post-launch 7/30 ngày.
- Chỉ đánh dấu release ready khi mọi P0/P1 đóng hoặc có owner/deadline được phê duyệt.

**Must NOT do**:
- Không tuyên bố hoàn thiện chỉ dựa trên static inspection.
- Không bật personalization production nếu consent, retention hoặc rollback chưa được xác nhận.

**References**:
- `docs/production/acceptance-matrix.md` — release acceptance.
- `PRODUCT.md:14-32` — success and inclusion constraints.

**Verify**:
- [ ] Checklist có evidence link/command output cho mọi gate.
- [ ] `bash scripts/healthcheck.sh` và toàn bộ test suite → PASS.
- [ ] Go-live decision được ghi rõ: READY hoặc BLOCKED, cùng lý do.
