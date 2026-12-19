# Cratevale CRM

Activate this plugin with the Cratevale theme. It uses WordPress users and user metadata for membership, options for workspace and plan settings, transients for invitations, and a prefixed cv_sales table. Back up the full database before moving installations. Deactivation leaves records in place.

## Plans and subscriptions

The default monthly USD prices per workspace are Starter $0 for 2 users, Team $29 for 10 and Business $79 for 30. The owner occupies one seat. Change CV_PLANS in cratevale-crm.php to change pricing and seat counts. Keep the Stripe prices in sync.

With WP_ENVIRONMENT_TYPE set to local and no Stripe credentials, owners can preview plan changes. Other environments disable paid changes until configured. Preview upgrades stop applying when Stripe is connected.

Use [Stripe Checkout for subscriptions](https://docs.stripe.com/billing/subscriptions/build-subscriptions) and [the customer portal](https://docs.stripe.com/customer-management). Create two recurring monthly USD prices, enable the portal for those products and configure a publicly reachable HTTPS endpoint at `/wp-json/cratevale/v1/stripe` relative to the WordPress site URL. Subscribe to customer.subscription.created, customer.subscription.updated and customer.subscription.deleted. For plain permalinks use `/?rest_route=/cratevale/v1/stripe`. Start with Stripe test mode.

Provide these constants via a private wp-config.php before wp-settings.php loads. Use environment values supplied by the server.

```php
define('CV_STRIPE_SECRET', getenv('CV_STRIPE_SECRET'));
define('CV_STRIPE_WEBHOOK', getenv('CV_STRIPE_WEBHOOK'));
define('CV_PRICE_TEAM', getenv('CV_PRICE_TEAM'));
define('CV_PRICE_BUSINESS', getenv('CV_PRICE_BUSINESS'));
```

The webhook verifies the signing secret, then queries Stripe for current active or trialing subscriptions. Keep the server clock accurate. A return from Checkout alone never grants a paid plan. Existing subscriptions are managed in the customer portal. The app blocks invitations above the seat limit. After a Stripe downgrade the owner must remove excess users manually. Test the complete hosted payment, portal and webhook cycle on a public test installation before enabling real transactions.
