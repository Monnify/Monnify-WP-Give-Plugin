=== Give - Monnify Gateway ===
Contributors: monnify
Tags: give, givewp, donations, monnify, payments
Requires at least: 6.6
Tested up to: 7.1
Stable tag: 1.0.0
Requires PHP: 7.4
Requires Give: 4.10.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Accept donations via Monnify (card, bank transfer, and USSD) on your GiveWP donation forms.

== Description ==

Give - Monnify Gateway adds Monnify as a payment gateway option for GiveWP donation forms. Donors are redirected to Monnify's hosted checkout to complete their card, bank transfer, or USSD payment, then returned to your site once payment is verified.

= Plugin Features =

* Hosted-checkout (redirect) payment flow - no card data ever touches your server
* Supports both GiveWP's classic (option-based) and visual form builder donation forms
* Test/Live mode with separate API credentials for each
* Server-side transaction verification on return - donation status is never trusted from the redirect alone
* Webhook listener for asynchronous bank-transfer/USSD payment confirmation
* Refund support from the donation details screen

== Installation ==

1. Make sure GiveWP is installed and activated.
2. Upload the plugin files to the `/wp-content/plugins/give-monnify-gateway` directory, or install the plugin through the WordPress plugins screen directly.
3. Activate the plugin through the 'Plugins' screen in WordPress.
4. Go to Give > Settings > Payment Gateways > Monnify and enter your Monnify API Key, Secret Key, and Contract Code (for Test and/or Live mode).
5. Copy the generated Webhook URL into your Monnify dashboard's webhook settings.

== External Services ==

This plugin connects to Monnify's API to process donations made through GiveWP donation forms. This connection is necessary to initialize payment transactions, verify payment status, and process refunds.

**What data is sent:**
- Donor information (name and email address)
- Payment details (amount, currency, donation description, and transaction reference)
- Payment status queries and refund requests using transaction references
- Authentication credentials (API Key and Secret Key configured in plugin settings)

**When data is sent:**
- Donor name and email are sent when a donor starts a donation on a form that uses Monnify
- Payment amounts and currency information are sent when the donor is redirected to Monnify's checkout
- Transaction status is queried when donors return from Monnify's checkout, and Monnify sends webhook notifications for asynchronous payments
- Refund requests are sent when an administrator refunds a donation

**Service provider:**
This service is provided by Monnify (https://monnify.com/):
- Terms of Service: https://www.monnify.com/terms
- Privacy Policy: https://monnify.com/privacy

== Changelog ==

= 1.0.0 =
* Initial release.
