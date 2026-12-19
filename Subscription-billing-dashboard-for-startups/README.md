# Recurveil

[Open the local site](http://localhost/wordpress-templates/Subscription-billing-dashboard-for-startups/) · [Sign up](http://localhost/wordpress-templates/Subscription-billing-dashboard-for-startups/signup/) · [Log in](http://localhost/wordpress-templates/Subscription-billing-dashboard-for-startups/login/) · [Pricing](http://localhost/wordpress-templates/Subscription-billing-dashboard-for-startups/pricing/)

Recurveil is a WordPress subscription billing dashboard for startups. The theme renders the public pages, dashboard and invoice pages. The companion plugin manages WordPress accounts, private workspace records, roles, billing events, alerts and demo reservations. The original directory names and integration hooks remain compatible with the WampServer installation.

## Install on another WordPress site

1. Use PHP 8.1 or newer with mbstring, WordPress 6.5 or newer, and a server configured for WordPress permalinks. Set **Settings → Permalinks** to **Post name**.
2. Install and activate **Recurveil Billing** under Plugins. Activation creates the public pages and schedules the daily billing job.
3. Install and activate **Recurveil** under Appearance → Themes. Set the site title, time zone and administration email in Settings. If application links return a 404, save the permalink settings again.
4. Open the homepage in a signed-out browser. **View demo** opens an interactive preview with illustrative figures. **Start for free** creates a real WordPress user and a private workspace.

The installable folders are `wp-content/plugins/tallyloop-billing` and `wp-content/themes/tallyloop`. No build step, remote font service or external JavaScript library is required.

## Try the billing workflow

- Under **New subscription**, choose **Add a new customer**. Enter a test address ending in `.invalid`, select a test payment method, choose a plan and set a quantity. Clear the free trial checkbox to invoice immediately.
- Check the invoice and MRR, then change the quantity, pause or resume the subscription. Cancel now or at the end of its period. Deleting a subscription also deletes its invoice and movement history.
- Use the declining test card to exercise past-due alerts and scheduled retries. The no-card option creates an invoice payable by private link. Test actions simulate payment.
- Under **Team**, invite a colleague as Viewer for read-only access, Finance for daily billing, or Admin for workspace management. Only Owners can change the workspace plan. An account belongs to one workspace.
- Under **Billing**, compare the Seed, Growth and Scale tiers. Prices are per workspace in USD. Growth is the default 14-day trial. Choosing Scale at signup starts its trial. Unconverted trials fall back to Seed.

## Before publishing

- **Payments are simulated by default.** Implement a provider integration for the existing `tallyloop_collect`, `tallyloop_pay_url` and `tallyloop_checkout_url` filters. See the WordPress admin Recurveil screen for callback details. Use the provider for real recurring charges and verified, idempotent payment notifications. The template does not store actual card details.
- Configure reliable WordPress email delivery and check confirmations, reminders, password resets and invites. Demo bookings are saved locally under Recurveil. They use the WordPress time zone and do not sync with a third-party calendar.
- Ensure WP-Cron runs the `tl_daily` event regularly. Exclude authenticated application pages and private payment links from public caching.
- Review the example copy, pricing and sample reviews before publishing. The public preview and the named reviews are fictional. See [credits](wp-content/themes/tallyloop/CREDITS.md) for asset and benchmark sources.
- The local site discourages indexing. On the public site, review **Settings → Reading → Search engine visibility** before launch. The public templates include titles, descriptions, canonical links and JSON-LD. The app, authentication pages and private invoices request no indexing.

