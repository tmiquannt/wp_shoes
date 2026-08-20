# Email and order status matrix

| Event | WooCommerce status | Recipient | Required content |
| --- | --- | --- | --- |
| New order | Pending/On-hold | Store admin | Order number, items, amount, customer and payment method |
| Customer invoice/order | Pending/On-hold | Customer | Items, total, payment instructions and support link |
| Payment matched | Processing | Customer + admin as configured | Confirmation, order number and next fulfillment step |
| Completed | Completed | Customer | Fulfillment confirmation, support/returns link |
| Payment failed | Failed | Customer + admin | Retry/payment support instructions; never expose gateway secrets |
| Cancelled | Cancelled | Customer + admin | Cancellation reason and support/return policy |
| Refund completed | Refunded | Customer + admin as configured | Refund amount, order number and support contact |

Configure sender identity, SMTP/delivery provider and policy links in WooCommerce settings. Send a test email from staging for every enabled template before launch.
