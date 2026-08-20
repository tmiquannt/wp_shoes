# SePay sandbox test cases

These tests must run against a configured WordPress staging URL and SePay Test Mode. The smoke script intentionally does not mutate orders or mark payments as successful.

| Case | Action | Expected result |
| --- | --- | --- |
| Happy path | Create order, open QR, simulate exact amount with correct prefix/order number | One payment transition to Processing/Completed; one admin note; customer email sent |
| Wrong amount | Simulate a transfer with an amount different from order total | Order remains unpaid; no stock release as paid; webhook is logged for investigation |
| Wrong prefix | Simulate correct amount with a different payment prefix | Order remains unpaid |
| Outgoing transfer | Send a `transferType=out` webhook | Order remains unpaid |
| Unauthorized webhook | Send payload without valid API Key/HMAC | HTTP request rejected; no order update |
| Duplicate webhook | Deliver the same SePay `id` twice | First delivery may update order; second is idempotently ignored |
| Retry/refresh | Refresh return URL or retry checkout after webhook | No duplicate order and no duplicate purchase event |
| Account history | Login as customer after a successful order | Order appears only in that customer's My Account history |
| Admin operation | Inspect WooCommerce → Orders | Status, transaction note and order total match the test transaction |

## Evidence to retain

- WooCommerce order ID/status before and after payment.
- SePay Test Mode transaction ID and webhook log entry.
- HTTP response body/status from the webhook endpoint.
- Customer/admin email delivery evidence with sensitive values redacted.

Never make a test pass by editing the order database or calling a status transition manually. A payment is successful only when SePay's authenticated webhook has matched the order and amount.
