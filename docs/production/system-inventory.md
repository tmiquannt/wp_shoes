# Pace Shoes production system inventory

## Runtime components

| Component | Current implementation | Production concern |
| --- | --- | --- |
| Web | WordPress official image, exposed through `WORDPRESS_PORT` | Pin image/PHP versions and terminate TLS at the proxy |
| Database | MySQL 8 named volume `pace-shoes-db-data` | Credentials, backups, restore rehearsal and least privilege |
| Commerce | WooCommerce hooks and templates in `wp-content/themes/pace-shoes/` | Configure pages, tax, shipping, stock and payment in staging first |
| Storefront | Custom Pace theme with responsive navigation, homepage and WooCommerce overrides | Smoke test after every theme/plugin update |
| Personalization | `wp-content/plugins/shoe-personalization/` tracking, events and recommendations | Consent gate, retention, capability checks and PII minimization |

## Persistent data and files

- Database: WordPress, WooCommerce orders/products, users and personalization events.
- `wordpress_data`: WordPress core uploads and files not supplied by the repository.
- Repository-mounted `wp-content`: custom themes/plugins and their assets.
- Required backup set: database dump plus `wp-content`, `.htaccess`/web config where applicable, and checksum manifest.

## Configuration contract

Local defaults are documented in `.env.example`; `.env` is ignored and must never be committed. Staging and production must provide unique database credentials, an explicit site URL, HTTPS/proxy configuration, mail delivery settings and backup destinations through the deployment secret store.

## Application surfaces

The acceptance surface is `/`, `/shop/`, search results, product detail, `/cart/`, `/checkout/`, `/my-account/`, consent UI and recommendation rails. WooCommerce remains the source of truth for prices, stock, variations, cart state, checkout and order processing.

## Operational prerequisites

Before launch, pin versions, enable HTTPS, configure transactional email, schedule database/file backups, define log retention and assign an incident owner. Production promotion is blocked until the disposable-environment restore rehearsal succeeds.
