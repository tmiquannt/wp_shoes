# Order operations

## Status lifecycle

1. **Pending payment** — order created, payment not yet matched.
2. **On hold** — bank transfer/SePay awaiting confirmation; do not fulfill.
3. **Processing** — payment matched; reserve/prepare physical items.
4. **Completed** — fulfillment has been completed and tracking/hand-off is recorded.
5. **Cancelled/Failed** — customer or gateway will not complete payment; release stock according to WooCommerce settings.
6. **Refunded** — refund is recorded through WooCommerce, never by deleting the order.

## Admin procedure

- Verify order number, amount, customer and payment prefix against the SePay webhook log.
- For a valid matched transaction, let the gateway transition the order and record the transaction ID in the order note.
- For duplicate or invalid webhooks, leave the order On-hold and investigate; do not manually mark paid.
- Handle cancellation, refund and stock adjustment from WooCommerce → Orders so audit history remains intact.
- Reconcile unmatched transfers daily using the SePay transaction ID and payment prefix.

Initial support target: acknowledge payment/order issues within one business day; escalate suspected duplicate payment or privacy/security incidents immediately.
