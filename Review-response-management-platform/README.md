# Replyvale

Replyvale is a WordPress theme and companion plugin for small teams managing replies to customer reviews.

[Open the local site](http://localhost/wordpress-templates/Review-response-management-platform/) · [Create an account](http://localhost/wordpress-templates/Review-response-management-platform/signup/) · [Log in](http://localhost/wordpress-templates/Review-response-management-platform/login/) · [Pricing](http://localhost/wordpress-templates/Review-response-management-platform/pricing/) · [Book a demo](http://localhost/wordpress-templates/Review-response-management-platform/book-a-demo/)

## Local preview

Start WampServer Apache and MySQL. The website uses the dedicated database `wp_replyvale`. The installation-specific `wp-config.php` is ignored by Git. The local WordPress administrator is `valeadmin`. The generated local password is stored outside the web root in `%USERPROFILE%\.codex\replyvale-local-admin.txt`. You can use the public signup flow without administrator access.

The sample inbox on the homepage uses fictional reviews and local state. Open a different review, filter the list, try a suggested reply or choose See how it works. Changes to the sample reset on refresh. See [desktop](desktop.png) and [mobile](mobile.png) previews.

## Install on a fresh site

1. Use PHP 8.1 or newer with mbstring and a MySQL or MariaDB database with InnoDB. The local build was tested with WordPress 7.2.
2. In Settings → Permalinks select Post name and enable URL rewriting. Use the default latest posts front page.
3. Install and activate `replyvale-core.zip` under Plugins → Add Plugin → Upload Plugin. Then install and activate `replyvale.zip` under Appearance → Themes → Add Theme → Upload Theme. Alternatively copy the two source directories under `wp-content` into the matching directories on the destination site and activate both.
4. The theme creates the pages `pricing`, `reviews`, `compare`, `book-a-demo`, `signup`, `login` and `workspace`. Keep those slugs. The design and marketing copy live in PHP templates in `wp-content/themes/replyvale`. Use `landing.php` for the homepage and `pages.php` for the public pages. No JavaScript build is required.
5. For deployment use HTTPS, configure WordPress outgoing mail and a real administration email, provide privacy terms for storing customer data and exclude login, signup, demo requests and workspace routes from page caching. Keep credentials outside the theme, plugin and version control.

## Review workflow

- Create a free workspace with a business name. Each WordPress account belongs to one workspace. Owners can rename the workspace, change roles and remove teammates.
- In Team, create a private invitation for an unregistered email. Copy and share the link securely with that person. The link is shown to the owner for ten minutes and works once within seven days. Remove and recreate a lost invitation. There is no automatic invite email.
- Add a review by pasting its text, star rating, platform and optional original URL. Choose who should draft the response. The inbox can be searched and filtered by status, low rating and assignment.
- Contributors draft replies for assigned or unassigned reviews. A manager or owner approves or returns a submitted draft. Editing the source resets approval. The person posting copies the approved text to the original review site and then marks the review replied. The MVP has no live platform synchronization or automatic posting.
- Open the dashboard to see response rate, open cases, low ratings and approvals. Alerts record workspace changes and maintain a separate read state for each person.
- Booking requests appear in WordPress admin → Replyvale requests for manual scheduling and follow-up. The form does not reserve a calendar slot.

## Subscription configuration

The example plans are Free for three people, Team for ten and Business for thirty. Amounts are in USD. Monthly prices are $29 and $69 for paid plans. The annual totals are $288 and $684. Update the price display and seat limits in `wp-content/plugins/replyvale-core/billing.php` alongside the corresponding Stripe prices. Without Stripe, plan requests are recorded privately under Replyvale requests. They do not charge anyone or change plan access.

For online billing, create four recurring Stripe prices, enable the hosted customer portal and configure the following values in server-side WordPress configuration before WordPress loads. Use environment variables from the host.

```php
define('REPLYVALE_STRIPE_KEY', getenv('REPLYVALE_STRIPE_KEY'));
define('REPLYVALE_WEBHOOK_SECRET', getenv('REPLYVALE_WEBHOOK_SECRET'));
define('REPLYVALE_PRICES', [
    'team_month' => getenv('TEAM_MONTH_PRICE_ID'),
    'team_year' => getenv('TEAM_YEAR_PRICE_ID'),
    'business_month' => getenv('BUSINESS_MONTH_PRICE_ID'),
    'business_year' => getenv('BUSINESS_YEAR_PRICE_ID'),
]);
```

Point Stripe at the public HTTPS route `/wp-json/replyvale/v1/billing` under the site's base URL. Subscribe to `customer.subscription.created`, `customer.subscription.updated` and `customer.subscription.deleted`. Allow only the configured recurring prices in the customer portal. Signed events retrieve the latest subscription and update workspace access. Active and trialing subscriptions enable the paid plan. Other states fall back to Free. Downgrades retain existing members and block additional seats once the limit is reached.

Verify the complete flow in Stripe test mode, including checkout, webhook delivery and cancellation, before enabling live payments. This installation has no Stripe keys. Only simulated subscription events were tested here.

See [Stripe Checkout](https://docs.stripe.com/api/checkout/sessions/create), [webhook signatures](https://docs.stripe.com/webhooks/signature) and the [customer portal](https://docs.stripe.com/api/customer_portal/sessions/create).

## Files

- `wp-content/plugins/replyvale-core` holds WordPress account actions, review permissions, workflow transitions, event history, request storage and Stripe integration.
- `wp-content/themes/replyvale` holds the templates, design, interactive preview, responsive layouts and locally served assets.
- The generated archives contain the theme and plugin only. They contain no database dump, account data or WordPress configuration.
- See [credits](wp-content/themes/replyvale/CREDITS.md) for fonts, icons, illustration and design references.
