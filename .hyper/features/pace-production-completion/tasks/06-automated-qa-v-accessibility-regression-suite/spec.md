# Task: 06-automated-qa-v-accessibility-regression-suite

## Feature: pace-production-completion

## Dependencies

- **2. Hoàn thiện dữ liệu và cấu hình WooCommerce** (02-hon-thin-d-liu-v-cu-hnh-woocommerce)
- **3. Harden consent, tracking và dữ liệu personalization** (03-harden-consent-tracking-v-d-liu-personalization)
- **4. Hoàn thiện admin controls và observability** (04-hon-thin-admin-controls-v-observability)
- **5. Bảo mật, hiệu năng, SEO và khả năng phục hồi** (05-bo-mt-hiu-nng-seo-v-kh-nng-phc-hi)

## Plan Section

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

## Task Type

modification
