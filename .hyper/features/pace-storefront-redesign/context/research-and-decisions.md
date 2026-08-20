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
