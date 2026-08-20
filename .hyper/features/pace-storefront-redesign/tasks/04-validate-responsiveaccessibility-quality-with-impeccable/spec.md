# Task: 04-validate-responsiveaccessibility-quality-with-impeccable

## Feature: pace-storefront-redesign

## Dependencies

- **2. redesign-homepage-discovery-and-personalization-surfaces** (02-redesign-homepage-discovery-and-personalization-surfaces)
- **3. add-woocommerce-catalog-search-product-detail-and-cart-ux** (03-add-woocommerce-catalog-search-product-detail-and-cart-ux)

## Plan Section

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
- 03-add-woocommerce-catalog-search-product-detail-and-cart-ux: Đã thêm WooCommerce archive/product card/single product/cart templates, giữ native hooks, nonce, cart URLs/actions và recommendation hook; bổ sung catalog/search/sort, fit/assurance, cart summary styling. Tất cả PHP lint không lỗi; `/shop/` và `/cart/` trả HTTP 200. Worker agent không khả dụng nên đã thực hiện trực tiếp.
