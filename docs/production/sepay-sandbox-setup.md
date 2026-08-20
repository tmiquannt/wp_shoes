# SePay WooCommerce sandbox setup

This project uses the official **SePay Gateway for WooCommerce** plugin. The repository does not contain the plugin binary or merchant credentials.

## Setup in Test Mode

1. Enable **Test Mode** in SePay before connecting a bank account. Test credentials, bank accounts and webhooks are separate from Live.
2. In WordPress Admin, install and activate **SePay Gateway**, then open WooCommerce → Settings → Payments → SePay.
3. Connect the sandbox SePay account and select the sandbox bank account.
4. Enable the gateway and set a 2–5 character payment prefix, for example `PACE`. Transfer content must contain the prefix and WooCommerce order number.
5. Configure QR display, bank name, description and post-payment status. Use **Processing** for physical products after a fully matched payment.
6. Configure a public HTTPS webhook URL in SePay. Do not use localhost; use a protected staging URL or HTTPS tunnel.
7. Select API Key or HMAC-SHA256 webhook authentication. Store the secret in a secret manager, never in git.
8. Create a low-value test order. Confirm it starts On-hold, QR content is correct, and a simulated transaction updates exactly one order.

## Test cases

- Correct amount + prefix → one Processing transition and one payment note.
- Wrong amount, wrong prefix, outgoing transfer or unauthorized webhook → order remains unpaid.
- Same transaction delivered twice → second delivery is ignored by transaction ID.
- Webhook response must be HTTP 200/201 with `{"success":true}` within the provider timeout.

## Rollback

Disable SePay in WooCommerce, leave affected orders On-hold/Pending payment, reconcile them manually, and do not delete order history. Re-enable only after SePay webhook logs and WordPress order notes agree.

References: [WooCommerce integration](https://docs.sepay.vn/woocommerce.html), [Test Mode simulation](https://docs.sepay.vn/gia-lap-giao-dich.html), [Webhook security/idempotency](https://docs.sepay.vn/tich-hop-webhooks.html).
