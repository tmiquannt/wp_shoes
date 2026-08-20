# Core commerce configuration

Pace uses WooCommerce as the source of truth for authentication, sessions, cart, checkout, payments, orders and customer order history. The custom theme only supplies presentation and keeps WooCommerce hooks, forms, notices and nonces intact.

## Required WooCommerce setup

1. Create/select the Shop, Cart, Checkout and My Account pages in **WooCommerce → Settings → Advanced**.
2. Enable customer account creation during checkout and on the My Account page if guest checkout is not the desired policy.
3. Set the site currency, country, tax display, stock management, hold-stock timeout and product permalink structure.
4. Configure at least one payment method in staging. SePay is configured separately in `sepay-sandbox-setup.md`.
5. Configure billing/shipping fields, terms/privacy pages and transactional email sender before accepting orders.

## Supported native flows

- Account: `/my-account/` handles login, registration, lost password, addresses and order history.
- Cart: `/cart/` retains WooCommerce quantity, remove, update, notices, totals and checkout actions.
- Checkout: `/checkout/` renders WooCommerce billing/shipping, order notes, terms, notices and payment methods.
- Order: WooCommerce creates and owns the order/status/payment records; admin operates them under WooCommerce → Orders.

Do not add credentials, card data, gateway secrets or hardcoded page IDs to the theme. Use WooCommerce settings and environment-specific secret management.
