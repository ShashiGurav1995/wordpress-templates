# Swapfinch

Open the [local site](http://localhost/wordpress-templates/Returns-and-exchange-management-SaaS/) or the [interactive demo](http://localhost/wordpress-templates/Returns-and-exchange-management-SaaS/demo/). Demo changes live only in the current page. Signup creates a private workspace or joins a team through a one-use invitation.

## Install on another WordPress site

1. Use a fresh WordPress site with PHP 8.1 or later. Set the time zone and enable post-name permalinks.
2. Install and activate `swapfinch-core.zip` under Plugins. The plugin creates a private workspace table and pages at /demo/, /pricing/, /compare/, /login/, /signup/ and /dashboard/. Reserve those slugs for Swapfinch.
3. Install and activate `swapfinch.zip` under Appearance → Themes. The theme provides the landing page, account screens and workspace interface.
4. Before public deployment, set the administrator email, configure outgoing email for password resets, enable HTTPS and exclude login, signup, dashboard and authenticated REST requests from shared caches. Back up the WordPress database separately.

## Process a request

- Choose **New request**. Enter the original order, sales channel, customer information, product, reason and USD value. Choose a refund or an exchange. For an exchange, record the exact replacement item.
- Open the row to review the request. Move it from New to Approved, then Received, then Completed. You can decline a New or Approved request and reopen a declined request. The history shows who changed the status and when.
- Issue any refunds, labels or replacement shipments in your store. Swapfinch tracks those decisions through manual entries. It does not sync store accounts or initiate financial transactions.
- Check **Alerts** for open requests that have stayed in a stage beyond the configured limit. The default is 48 hours. Changing a note does not reset the timer.
- Filter by sales channel, status, customer, item or order number. **Export CSV** downloads the matching records, including customer details. Handle those files privately.

## Access and storage

Owners manage the workspace, settings, billing and invitations. Agents can create, update and delete requests. Viewers can read and export records. A one-use invitation gives a new account access to one workspace. The link expires in 24 hours. Share it privately or revoke it from Team.

This narrow MVP stores a workspace in a versioned database row. Concurrent edits trigger a refresh prompt. For large stores, migrate requests to indexed records and paginate results. The status history is part of the request and is removed when the request is deleted.

## Subscription setup

Free includes three seats. Growth includes fifteen seats at USD 29 per month per workspace. Downgrading preserves existing members and prevents new invitations over the seat limit.

To enable paid subscriptions, create a matching recurring price and enable the [Stripe customer portal](https://docs.stripe.com/customer-management). Set `SWF_STRIPE_SECRET`, `SWF_STRIPE_PRICE` and `SWF_STRIPE_WEBHOOK` in private WordPress configuration before WordPress loads. Use a secret API key, a monthly recurring price ID and a webhook signing secret from the same Stripe environment.

Register the site's HTTPS endpoint at `/wp-json/swapfinch/v1/stripe` including any WordPress subdirectory. Subscribe to `customer.subscription.created`, `customer.subscription.updated` and `customer.subscription.deleted`. Confirm [subscription checkout](https://docs.stripe.com/billing/subscriptions/build-subscriptions?ui=checkout), [signed webhook delivery](https://docs.stripe.com/webhooks/signature), portal access and cancellation in Stripe test mode before taking live payments. Return to Billing and refresh after webhook delivery.

## Credits

The brand, arrow mark and parcel artwork were created for this theme. Inter and Plus Jakarta Sans are served locally with Open Font Licenses under the theme's assets directory. Sales-channel marks from Wikimedia Commons identify the order source. Use of the marks does not imply endorsement.

- [Shopify](https://commons.wikimedia.org/wiki/File:Shopify_logo_2018.svg)
- [Amazon](https://commons.wikimedia.org/wiki/File:Amazon_logo.svg)
- [WooCommerce](https://commons.wikimedia.org/wiki/File:WooCommerce2025_logo.svg)
- [Etsy](https://commons.wikimedia.org/wiki/File:Etsy_logo.svg)
- [eBay](https://commons.wikimedia.org/wiki/File:EBay_logo.svg)
