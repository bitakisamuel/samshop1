# M-Pesa setup

SamShop uses Safaricom Daraja STK Push. The payment request is sent by the server; the customer approves it on their phone, and Daraja reports the final result to `mpesa-callback.php`. Orders and payment state are saved in the MySQL database.

## Requirements

- PHP with the cURL extension enabled.
- A Daraja app and the appropriate Safaricom sandbox or production shortcode and passkey.
- A publicly reachable HTTPS URL for the callback. A local XAMPP URL such as `localhost` is not reachable by Daraja.

## Configure the web server

Set these environment variables for the Apache process, then restart Apache:

| Variable | Value |
| --- | --- |
| `SAMSHOP_MPESA_ENV` | `sandbox` for testing, or `production` for live payments |
| `SAMSHOP_MPESA_CONSUMER_KEY` | Daraja app consumer key |
| `SAMSHOP_MPESA_CONSUMER_SECRET` | Daraja app consumer secret |
| `SAMSHOP_MPESA_SHORTCODE` | PayBill/Till shortcode configured for STK Push |
| `SAMSHOP_MPESA_PASSKEY` | STK Push passkey issued for that shortcode |
| `SAMSHOP_MPESA_CALLBACK_URL` | Public HTTPS URL ending in `/mpesa-callback.php?token=...` |
| `SAMSHOP_MPESA_CALLBACK_TOKEN` | Long random secret matching the `token` query parameter in the callback URL |
| `SAMSHOP_MPESA_TRANSACTION_TYPE` | `CustomerPayBillOnline` (default) or `CustomerBuyGoodsOnline` for a Till |

Keep the consumer secret, passkey, and callback token out of the web root, source control, and browser code. Use a long random callback token and keep it private. Use sandbox credentials and Safaricom's test numbers before enabling production credentials. Live payments require Safaricom approval and the matching live shortcode configuration.

On Windows, configure the variables in the system environment settings used by Apache (or the Apache service's environment), then restart the XAMPP Apache service so PHP can read them with `getenv()`.

The checkout creates the `orders` and `order_items` tables if they do not exist. A successful STK request leaves the order pending until its matching Daraja callback confirms payment; the callback marks a successful payment as paid and the order as processing. The admin dashboard displays recent orders and both statuses.
