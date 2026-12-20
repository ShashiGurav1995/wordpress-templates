# Coverlark

Open [the local site](http://localhost/wordpress-templates/Warranty-registration-and-claims-portal/) with WampServer running. The database is `wp_coverlark`. The theme and companion plugin are independent of the other templates.

## Using the portal

1. Choose **Get started** to make an owner account. Each account belongs to one workspace. Use a different email for each test account.
2. Select **Register product** to create a staff-managed warranty. The issue date and coverage term determine the expiry. Staff-managed records stay with the team. Entering an email alone never grants access to a record.
3. For customer self-service, share the link under **Team → Customer registration**. Customers sign up through this link and register their products. Owners or agents review pending registrations and verify coverage. Only active warranties accept new claims.
4. Open a warranty and choose **New claim**. Owners and agents can edit the issue, status and customer-facing note. Customers can review the decision and history in their own account. The staff **Alerts** page shows the last 100 events. Alerts are in-app only.
5. Create private staff invitation links under **Team**. Share a link directly with the intended recipient. Each invitation is valid for seven days and one use. Viewers have read-only access to records. Only the owner can manage seats and billing, or delete records. Remove related claims before deleting a warranty.

## Installing elsewhere

Use WordPress with PHP 8.1 or later, mbstring and MySQL or MariaDB. Activate the **Coverlark Portal** plugin in `wp-content/plugins/coverlark-portal` first. It creates the prefixed coverlark table and the pricing, compare, signup, join, login and workspace pages. Activate the **Coverlark** theme in `wp-content/themes/coverlark`. Set the homepage to latest posts and save post-name permalinks. Regenerate rewrite rules for your own URL. Install with a fresh WordPress configuration and database or migrate the local database separately.

Use HTTPS and configure WordPress mail for password resets before launch. Exclude authenticated pages, registration links and invitation URLs from page caching. Use new WordPress salts and environment-specific secrets. The local preview uses generated admin credentials stored outside the web root. Do not deploy the local wp-config.php file.

## Subscription setup

The sample monthly plans are Starter ($0, two staff), Team ($29, eight staff) and Business ($79, thirty staff). Customer accounts do not use staff seats. Edit CLK_PLANS in coverlark-portal.php to change the catalog. Keep Stripe prices consistent with that catalog.

With WP_ENVIRONMENT_TYPE set to local and no Stripe credentials, changing the preview plan updates seat limits without a payment. Other environments require a configured checkout for paid plans.

For a Stripe test deployment, define CLK_STRIPE_SECRET, CLK_STRIPE_WEBHOOK, CLK_PRICE_TEAM and CLK_PRICE_BUSINESS in the private server configuration. Use monthly recurring price IDs, configure the billing portal and set the endpoint to `/wp-json/coverlark/v1/stripe` under the WordPress site URL. Subscribe to customer.subscription.created, customer.subscription.updated and customer.subscription.deleted. Test the complete checkout, plan changes and cancellation with test credentials before switching to live keys. See [Stripe subscription webhooks](https://docs.stripe.com/billing/subscriptions/webhooks).

## Design and assets

The custom shield and check mark is an SVG. The headphone artwork was generated for this project. DM Sans and Lucide icons are served locally with their licenses in the theme assets directory. Design references were [Intercom](https://www.intercom.com/), [Calendly](https://calendly.com/), [QuickBooks](https://quickbooks.intuit.com/) and [HubSpot](https://www.hubspot.com/).
