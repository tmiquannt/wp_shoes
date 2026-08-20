# Core commerce go-live gate

## READY only when all are evidenced

- WooCommerce account login/register/lost-password and customer order history work.
- Cart, checkout, notices, nonces, billing/shipping and terms/privacy are verified.
- SePay Test Mode has a successful exact-amount transaction that updates one order.
- Wrong amount/prefix, outgoing, unauthorized and duplicate webhook cases do not mark an order paid.
- New order, payment, failed, completed and refund emails are delivered from staging.
- Admin can reconcile SePay transaction ID/prefix/order number and operate cancel/refund without deleting orders.
- PHP lint, contract tests, endpoint smoke and secret scan pass.

## BLOCKED conditions

Mark the gate **BLOCKED** if sandbox credentials/plugin are not configured, if successful and invalid webhook evidence is missing, if checkout returns 5xx, if payment secrets are in git, or if any order can be marked paid from a client redirect alone.

This repository currently provides the code contracts, validators, smoke tests and runbooks. The final SePay transaction evidence must be produced in WordPress/SePay Test Mode before any Live gateway configuration.
