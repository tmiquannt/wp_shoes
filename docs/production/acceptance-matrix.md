# Production acceptance matrix

| Surface | Acceptance criteria | Evidence command/check |
| --- | --- | --- |
| Homepage | HTTP 200, Pace header/main content, meaningful image alt text, safe recommendation empty state | `curl -fsS "$BASE_URL/"` |
| Shop/catalog | HTTP 200, result/sort context, empty catalog is graceful, product links preserve WooCommerce URLs | `curl -fsS "$BASE_URL/shop/"` |
| Search | Search form keeps native WordPress/WooCommerce query and returns a usable no-results state | `curl -fsS "$BASE_URL/?s=running&post_type=product"` |
| Product | Price/stock/variation values come from WooCommerce; add-to-cart keeps nonce and notices | Browser smoke + form inspection |
| Cart | Quantity/remove/summary/checkout controls use WooCommerce actions and retain session | Browser smoke |
| Checkout | Checkout page loads without 5xx and payment/order fields are provided by configured gateways | `curl -fsS "$BASE_URL/checkout/"` |
| Account | Account page loads and unauthenticated users receive the expected login flow | `curl -fsS "$BASE_URL/my-account/"` |
| Consent | No non-essential tracking request before consent; revoke stops future tracking | Browser network assertions |
| Recommendations | Rationale is understandable; visitor, consent-denied and empty-catalog fallbacks render safely | PHP/browser tests |
| Accessibility | Keyboard navigation, visible focus, reduced motion, WCAG AA contrast and no horizontal overflow | Accessibility smoke suite |
| Security | No secrets tracked, admin permissions enforced, no unauthenticated personalization data | `git diff --check` + auth tests |
| Recovery | Database and `wp-content` backup has checksum and restores in disposable environment | Backup/restore rehearsal |
| SePay sandbox | Exact payment updates one order; invalid/duplicate webhooks do not pay order | SePay Test Mode logs + WooCommerce order notes |

## Release gate

Any P0/P1 failure, 5xx on a core commerce surface, checkout regression, tracking before consent, missing backup, or failed restore blocks go-live.
