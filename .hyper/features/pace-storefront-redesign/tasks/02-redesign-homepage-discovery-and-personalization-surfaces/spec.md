# Task: 02-redesign-homepage-discovery-and-personalization-surfaces

## Feature: pace-storefront-redesign

## Dependencies

- **1. establish-pace-design-system-and-responsive-shell** (01-establish-pace-design-system-and-responsive-shell)

## Plan Section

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
