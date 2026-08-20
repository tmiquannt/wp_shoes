# Task: 03-add-woocommerce-catalog-search-product-detail-and-cart-ux

## Feature: pace-storefront-redesign

## Dependencies

- **1. establish-pace-design-system-and-responsive-shell** (01-establish-pace-design-system-and-responsive-shell)

## Plan Section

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

## Task Type

modification

## Context

## execution-decisions

User chose sequential execution for homepage then WooCommerce templates to reduce CSS/template conflicts. Worker delegation is unavailable in this environment; orchestrator is applying changes directly.

---

## research-and-decisions

## Discovery

**Q: Which storefront scope?**
A: User selected the full storefront: homepage, catalog, product detail, search, cart, and personalization.

**Q: Design direction?**
A: Use research-informed patterns from Nike, On, and HOKA without copying their brand assets. Keep Pace identity: athletic, energetic, confident, Vietnamese/mobile-first.

**External research:**
- Nike UX research highlights activity/category discovery, clear hierarchy, visual category navigation, sticky/filterable catalog controls, search suggestions, and no auto-advancing carousels.
- On product pages emphasize concise use-case descriptors, image gallery, size selection, add-to-bag, fit/shipping sections, technical feature storytelling, and related products.
- HOKA promotes a short Shoe Finder flow, clear activity-specific choice paths, and visible size/fit/stock guidance.

**Codebase research:**
- Theme files: `wp-content/themes/pace-shoes/{style.css,header.php,front-page.php,footer.php,functions.php}`.
- Current homepage has hero, activity image links, and `[shoe_recommendations]` shortcode.
- Current theme already supports WooCommerce and enqueues one stylesheet plus consent script.
- Recommendation plugin adds shortcode output and a product-page recommendation rail via WooCommerce hooks; tracking supports product views/search/cart/purchase/recommendation clicks.
- Existing asset set contains hero and four activity images.
- Current CSS is compressed into one long line and already uses OKLCH tokens, dark ink, lime accent, and reduced-motion handling.

**Implementation direction:**
- Preserve WooCommerce/plugin compatibility and improve theme-level templates/hooks/styles rather than changing recommendation data logic.
- Build responsive navigation/search affordance, richer homepage discovery, WooCommerce shop/archive controls, product detail enhancements, cart/account surfaces, and explainable recommendation presentation.


## Completed Tasks

- 01-establish-pace-design-system-and-responsive-shell: Đã triển khai design system OKLCH, responsive shell, accessible skip link, mobile navigation, search panel, footer/support links, consent presentation và reduced-motion rules. Homepage trả HTTP 200, PHP lint không lỗi và Impeccable detector không còn cảnh báo sau khi bỏ font generic. Worker agent không khả dụng nên đã thực hiện trực tiếp.
- 02-redesign-homepage-discovery-and-personalization-surfaces: Đã nâng cấp homepage với hero/CTA rõ hơn, discovery theo hoạt động có query context, featured product section an toàn khi chưa có sản phẩm, recommendation rail, trust/support strip và anchor guidance. PHP lint, homepage HTTP 200 và Impeccable detector đều đạt. Worker agent không khả dụng nên đã thực hiện trực tiếp.
