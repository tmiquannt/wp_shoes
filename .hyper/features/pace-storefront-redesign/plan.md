# Pace Storefront Redesign

## Discovery

### Original Request
- "research các trang tương tự, sử dụng imcappable thực hiện thiết kế giao diện và chức năng tương tự"

### Interview Summary
- Scope: toàn bộ storefront gồm homepage, catalog, product detail, search, cart/account và personalization.
- Direction: học pattern UX từ Nike, On, HOKA nhưng không sao chép thương hiệu/tài sản; giữ Pace Shoes khác biệt, mobile-first, tiếng Việt.
- Design tool: áp dụng `impeccable` và `PRODUCT.md` register `product`.

### Research Findings
- `PRODUCT.md:8-32`: người dùng Việt cần tìm nhanh theo hoạt động, size, giá; recommendation phải giải thích được; cần consent và WCAG AA.
- `wp-content/themes/pace-shoes/front-page.php:1-5`: homepage hiện chỉ có hero, activity links và shortcode recommendation.
- `wp-content/themes/pace-shoes/header.php:1`: header hiện có brand, menu, tài khoản, giỏ hàng nhưng chưa có search/mobile menu state.
- `wp-content/themes/pace-shoes/functions.php:4-14`: theme đã bật WooCommerce và chỉ enqueue stylesheet/consent script.
- `wp-content/plugins/shoe-personalization/src/RecommendationService.php:13-60`: shortcode và product-page recommendation rail đã tồn tại; cần giữ tương thích.
- External research: Nike nổi bật ở activity/category discovery, search suggestions, filter/sort rõ; On ở product gallery, use-case descriptor, size/add-to-bag và feature storytelling; HOKA ở Shoe Finder ngắn theo activity và fit/stock guidance.

---

## Non-Goals (What we're NOT building)
- Không sao chép layout, logo, copy, hình ảnh hoặc mã nguồn của Nike/On/HOKA.
- Không thay đổi thuật toán recommendation, database schema hoặc REST tracking của plugin.
- Không xây payment gateway/checkout backend riêng; dùng WooCommerce.
- Không thêm thư viện frontend nặng nếu CSS/JS vanilla đáp ứng được.
- Không tạo admin dashboard mới trong đợt storefront này.

## Ghost Diffs
- Loại bỏ ý tưởng SPA riêng: giữ PHP/WooCommerce rendering để không phá SEO, plugin hooks và deployment hiện tại.
- Không dùng carousel tự chạy: dùng grid/scroll-snap và controls rõ ràng vì nghiên cứu UX cho thấy auto-advance làm giảm khả năng đọc.
- Không dùng modal Shoe Finder nhiều bước ngay đợt đầu: trước mắt đưa activity shortcuts, filter và recommendation có lý do; flow finder riêng có thể mở rộng sau.

## Tasks

### 1. Establish Pace design system and responsive shell

**Depends on**: none

**Files:**
- Modify: `wp-content/themes/pace-shoes/style.css`
- Modify: `wp-content/themes/pace-shoes/header.php`
- Modify: `wp-content/themes/pace-shoes/footer.php`
- Modify: `wp-content/themes/pace-shoes/functions.php`
- Create: `wp-content/themes/pace-shoes/assets/navigation.js`

**What to do**:
- Refactor compressed CSS into maintainable sections while preserving the existing OKLCH ink/lime identity.
- Define typography, spacing, control, focus, z-index, container and responsive tokens; avoid gradients, oversized rounded cards, decorative glass, and side-stripe accents.
- Build a responsive header with clear search trigger, primary navigation, account/cart links, mobile menu button, accessible labels, and keyboard/focus behavior.
- Add a compact mobile bottom action rail only when it improves thumb reach; do not duplicate every header action.
- Improve footer with useful shop/support links and consent banner that remains dismissible and respects reduced motion.
- Enqueue navigation JS and ensure scripts are loaded only on the frontend.

**Must NOT do**:
- Do not break WooCommerce URLs or existing consent script.
- Do not hide navigation/content from keyboard users.

**References**:
- `header.php:1` — current shell.
- `footer.php:1` — current consent/footer structure.
- `PRODUCT.md:25-32` — brand and accessibility constraints.

**Verify**:
- [ ] `php -l wp-content/themes/pace-shoes/functions.php` and all changed PHP files → no syntax errors.
- [ ] `docker compose ps` → WordPress/database healthy.
- [ ] `curl -fsS http://localhost:8081/` → HTML contains the Pace header and main content.

### 2. Redesign homepage discovery and personalization surfaces

**Depends on**: 1

**Files:**
- Modify: `wp-content/themes/pace-shoes/front-page.php`
- Modify: `wp-content/themes/pace-shoes/style.css`

**What to do**:
- Create a more editorial hero with one clear promise, primary shop CTA, secondary finder/discovery CTA, and performance-led image treatment.
- Replace identical activity cards with a varied activity navigation band using the existing running/training/basketball/streetwear imagery and concise Vietnamese labels.
- Add a curated product discovery section that renders WooCommerce products when available, with graceful empty state otherwise.
- Keep `[shoe_recommendations context="visitor"]` but frame the recommendation reason and consent state clearly.
- Add trust/support strip for size guidance, shipping/returns, and explainable recommendations without badge clutter.
- Ensure hierarchy works at mobile width and all images have meaningful alt text.

**Must NOT do**:
- Do not hardcode product IDs or assume WooCommerce has products.
- Do not auto-rotate hero content.

**References**:
- `front-page.php:2-4` — existing hero/activity/recommendation flow.
- `RecommendationService.php:24-60` — shortcode contract.

**Verify**:
- [ ] `php -l wp-content/themes/pace-shoes/front-page.php` → no syntax errors.
- [ ] Homepage response includes hero, activity links, recommendation shortcode output or safe empty state.
- [ ] `curl -fsS http://localhost:8081/` → 200 response.

### 3. Add WooCommerce catalog, search, product detail and cart UX

**Depends on**: 1

**Files:**
- Create: `wp-content/themes/pace-shoes/woocommerce/archive-product.php`
- Create: `wp-content/themes/pace-shoes/woocommerce/content-product.php`
- Create: `wp-content/themes/pace-shoes/woocommerce/single-product.php`
- Create: `wp-content/themes/pace-shoes/woocommerce/cart/cart.php`
- Modify: `wp-content/themes/pace-shoes/style.css`
- Modify: `wp-content/themes/pace-shoes/functions.php`

**What to do**:
- Add catalog layout with breadcrumb/context, result count, sort control and mobile filter trigger; use WooCommerce hooks for product query and pagination.
- Add product cards with image, name, price, sale state, activity/use-case metadata when available, and accessible add-to-cart affordance.
- Add product detail layout with image gallery, title/price/short description, variation/size selector, stock messaging, add-to-cart, shipping/returns and fit guidance.
- Keep plugin recommendation rail after the main product content and style its reason as explanatory copy.
- Add search result context and a lightweight accessible search form; preserve native WooCommerce search behavior.
- Improve cart line items, quantity controls, summary and checkout CTA without replacing WooCommerce endpoints.
- Use WooCommerce template overrides only where necessary and avoid copying stale internals beyond the supported hooks.

**Must NOT do**:
- Do not invent prices, inventory, variation IDs, or product attributes.
- Do not disable WooCommerce notices, nonce handling, or accessibility labels.

**References**:
- `functions.php:7` — WooCommerce theme support.
- `RecommendationService.php:14-21` — recommendation rail hook.
- External On/HOKA research — product gallery, fit, stock and feature hierarchy.

**Verify**:
- [ ] `php -l` on all created/changed PHP templates → no syntax errors.
- [ ] Homepage/shop/product/cart URLs return HTTP 200 or expected WooCommerce redirect with empty catalog.
- [ ] `grep`/inspection confirms all forms retain WooCommerce actions/nonces.

### 4. Validate responsive/accessibility quality with Impeccable

**Depends on**: 2, 3

**Files:**
- Modify: `wp-content/themes/pace-shoes/style.css`
- Modify: any storefront files only for defects found during audit.

**What to do**:
- Run the Impeccable detector/audit against the theme surface and address high-severity findings.
- Use browser checks at mobile and desktop widths; verify no horizontal overflow, clipped dropdowns, unreadable contrast, or hidden focus state.
- Test reduced-motion behavior and keyboard navigation for menu, search, filters, quantity controls and consent banner.
- Confirm recommendation/consent copy remains understandable and no tracking event is triggered before consent.

**Must NOT do**:
- Do not call the storefront complete based only on PHP lint or static inspection.
- Do not introduce arbitrary animation or accessibility regressions while polishing.

**References**:
- `PRODUCT.md:25-32` — accessibility and personalization principles.
- `style.css` — design tokens and motion rules.
- `assets/consent.js` — existing consent interaction.

**Verify**:
- [ ] `node ../.agents/skills/impeccable/scripts/detect.mjs --json wp-content/themes/pace-shoes/style.css wp-content/themes/pace-shoes/front-page.php` → review findings and resolve actionable P0/P1 issues.
- [ ] `docker compose ps` → services healthy.
- [ ] Browser/curl smoke checks for `/`, `/shop/`, `/cart/`, `/my-account/` → no server errors.
