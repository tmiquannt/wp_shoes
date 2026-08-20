# WooCommerce configuration and catalog import

## Required catalog contract

- Use stable SKU values; never use database IDs in theme or import scripts.
- Define product categories for activity and audience, plus attributes for size, fit and gender where the catalog needs them.
- Enter price, sale price, stock status, stock quantity and variations in WooCommerce; templates must only render values returned by WooCommerce.
- Configure shipping zones, tax behavior, coupons and transactional email in staging before production promotion.
- Keep checkout, payment, notices, nonce fields and order processing owned by WooCommerce.

## Import checklist

1. Export a versioned CSV with SKU, title, description, category slugs, attributes, price, stock and image URLs.
2. Validate unique SKUs, valid numeric prices, supported attribute terms and reachable images.
3. Import into a disposable/staging site first; confirm variable products and stock transitions.
4. Verify shop, search, product, cart and checkout smoke paths.
5. Back up production before import and record the import batch/version.

## Demo data isolation

Demo catalog data must be imported only into local/staging using a separate CSV and database. Production credentials, orders, customers and media must never be used as fixtures. A production deploy ships code and configuration documentation, not demo products.

## Required operational settings

Configure the WooCommerce pages (shop, cart, checkout and account), site currency, permalink structure, tax display, stock reservation, shipping zones, payment gateway and transactional email sender. The exact values are environment/business decisions and must be recorded in the deployment checklist rather than invented in PHP.
