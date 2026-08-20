# Task: 01-establish-pace-design-system-and-responsive-shell

## Feature: pace-storefront-redesign

## Dependencies

_None_

## Plan Section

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

## Task Type

modification

## Context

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

