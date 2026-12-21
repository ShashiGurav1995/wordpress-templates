# Kitvane

[Local site](http://localhost/wordpress-templates/Equipment-booking-and-asset-tracking-SaaS/) · [Sign up](http://localhost/wordpress-templates/Equipment-booking-and-asset-tracking-SaaS/signup/) · [Pricing](http://localhost/wordpress-templates/Equipment-booking-and-asset-tracking-SaaS/pricing/) · [Compare](http://localhost/wordpress-templates/Equipment-booking-and-asset-tracking-SaaS/compare/) · [Equipment booking](http://localhost/wordpress-templates/Equipment-booking-and-asset-tracking-SaaS/booking/)

Run WampServer Apache and MySQL. The independent installation uses database `wp_kitvane`. Configuration is ignored by Git. The local WordPress administrator is `kitadmin` with the generated password in `%USERPROFILE%\.codex\kitvane-local-admin.txt` outside the web root. Anyone can create their own workspace through signup.

## Installation elsewhere

Use a dedicated WordPress site, PHP 8.1+ with mbstring, InnoDB and Post name permalinks with URL rewriting. Leave the home setting on latest posts. Activate `kitvane-core.zip` through Plugins, then `kitvane.zip` through Appearance → Themes. The theme creates the booking, pricing, compare, book-a-demo, login, signup and workspace page slugs. Leave these intact. Edit the marketing templates in `wp-content/themes/kitvane` and application logic in `wp-content/plugins/kitvane-core`. No build step is required.

## How to try it

1. Create an account and workspace. In Equipment, add a name, unique asset tag and home location.
2. Open Calendar and select + under a date. Pick the borrower, start and end times and optional project. All times use the WordPress time zone, locally Asia/Kolkata. Overlaps are blocked for the same asset. The public calendar is a separate interactive sample and resets on reload.
3. Open Bookings to edit or cancel a reservation. For an immediate checkout use the default current start time. Managers and owners can check gear out during its reservation and record its return. Alerts and the dashboard flag overdue checkouts on page load. The asset register retains equipment with booking history. Tracking uses handover records, without GPS or automated hardware scanning.
4. In Team, owners create private invite links for unregistered emails. Share the link directly. It's displayed for ten minutes and expires after seven days. Each user belongs to one workspace. Contributors manage their own reservations. Managers can manage equipment, make reservations for others and handle handovers. Owners also manage team roles and billing.
5. Demo requests and offline plan requests are private entries under WordPress admin → Kitvane requests. Staff schedule demos manually. There is no automatic email delivery for these requests or invites.

## Billing

The example US dollar plans support 3, 10 or 30 people. Team costs $29 monthly or $288 annually. Business costs $69 monthly or $684 annually. Without Stripe, an upgrade request records interest and does not grant paid access or take payment.

Set server-side constants in wp-config.php before WordPress loads. Use your own protected environment variables.

```php
define('KITVANE_STRIPE_KEY', getenv('KITVANE_STRIPE_KEY'));
define('KITVANE_WEBHOOK_SECRET', getenv('KITVANE_WEBHOOK_SECRET'));
define('KITVANE_PRICES', [
    'team_month'=>getenv('TEAM_MONTH_PRICE_ID'),
    'team_year'=>getenv('TEAM_YEAR_PRICE_ID'),
    'business_month'=>getenv('BUSINESS_MONTH_PRICE_ID'),
    'business_year'=>getenv('BUSINESS_YEAR_PRICE_ID'),
]);
```

Use corresponding recurring Stripe prices and enable the customer portal. Send customer.subscription.created, customer.subscription.updated and customer.subscription.deleted events to the HTTPS endpoint at `/wp-json/kitvane/v1/billing` relative to the site. The handler verifies signed events and checks the current subscription. Active and trialing plans grant paid access. Downgrades preserve members and restrict additional invitations. Only simulated subscription updates have been tested. Verify real Stripe test-mode checkout, portal and webhook delivery before going live.

Before public deployment configure a real administrator email, password reset mail delivery, SSL, backups and privacy notices. Exclude workspace, account and booking request pages from full-page caching. Review the [asset credits](wp-content/themes/kitvane/CREDITS.md).

[Desktop preview](desktop.png) · [Mobile preview](mobile.png)
