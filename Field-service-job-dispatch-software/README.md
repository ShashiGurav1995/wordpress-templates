# Routefinch

[Open the local WordPress site](http://localhost/wordpress-templates/Field-service-job-dispatch-software/) · [Sign up](http://localhost/wordpress-templates/Field-service-job-dispatch-software/signup/) · [Pricing](http://localhost/wordpress-templates/Field-service-job-dispatch-software/pricing/) · [Booking](http://localhost/wordpress-templates/Field-service-job-dispatch-software/booking/) · [Compare](http://localhost/wordpress-templates/Field-service-job-dispatch-software/compare/)

Routefinch is a WordPress theme and companion plugin for small field service teams. The local installation uses the dedicated `wp_routefinch` database. Apache and MySQL need to be running. The scheduling timezone follows WordPress Settings → General, currently Asia/Kolkata.

## Try a dispatch

1. Register a new email and business on Sign up. Each new registration creates a separate owner workspace unless it uses an invitation.
2. Open Team, create a technician invite and share the private link directly. It is valid once for 48 hours. Use a second browser profile to accept with a different email.
3. Copy the customer booking link on Dashboard. Open it in a private window and submit a future visit. Requests are pending until the business confirms the time with the customer.
4. Open Jobs, expand the request, edit it and assign the technician. The technician can now advance the visit through En route, On site and Completed. Refresh the office view to see updates.
5. Check Alerts. Dispatchers can manage all jobs. Owners also manage roles, workspace settings and subscription plans. Technicians can only see their own jobs and update their progress.

Alerts are in-app. The route illustration demonstrates a status update and does not use live GPS. Booking requests do not reserve calendar capacity. Each WordPress account belongs to one workspace.

## Install on another WordPress site

Use PHP 8.1 or newer with mbstring, MySQL or MariaDB and a dedicated WordPress site. Install the `routefinch-dispatch.zip` plugin first, then the `routefinch.zip` theme. Alternatively copy the matching folders from `wp-content/plugins` and `wp-content/themes`. Activate both. Keep the homepage set to latest posts and save Settings → Permalinks → Post name to regenerate the rewrite rules for your domain.

Activation adds the jobs and alerts tables, and provisions the pages `booking`, `pricing`, `compare`, `login`, `signup`, `request-service` and `workspace`. Reserve these slugs for Routefinch. Job records remain in the plugin tables across theme switches. The WordPress administrator and the dispatch workspace owner use separate accounts.

For a public deployment use a fresh WordPress configuration, HTTPS, private database credentials, working password-reset mail and appropriate abuse protection on signup, login and public booking. Keep account, invitation, booking and workspace responses out of page caches. Never deploy the local WAMP configuration or reuse local authentication salts.

## Plans and Stripe

The example monthly plans are Starter ($0, 2 members), Team ($29, 10 members) and Business ($79, 30 members). Change names, seat limits and prices in `RF_PLANS` in the plugin and keep Stripe prices consistent. Until Stripe is fully configured, owners can preview local seat limits without charges. Preview selections do not activate paid subscriptions once Stripe is connected.

For a Stripe sandbox, configure two recurring monthly prices and the [billing portal](https://docs.stripe.com/customer-management/integrate-customer-portal) for plan changes and cancellations. Set the following server-side constants before WordPress loads, using environment variables or a private configuration file outside version control.

| Constant | Value |
| --- | --- |
| RF_STRIPE_SECRET | Stripe secret key |
| RF_PRICE_TEAM | Team recurring price ID |
| RF_PRICE_BUSINESS | Business recurring price ID |
| RF_STRIPE_WEBHOOK | Signing secret for this endpoint |

Register the HTTPS endpoint `/wp-json/routefinch/v1/stripe` under the WordPress site URL for customer.subscription.created, customer.subscription.updated and customer.subscription.deleted events. The endpoint verifies [Stripe signatures](https://docs.stripe.com/webhooks/signature) and reads the current subscription from Stripe. Active and trialing subscriptions grant plan seats. A downgrade limits new invitations and leaves existing accounts intact.

Validate [Checkout](https://docs.stripe.com/billing/subscriptions/build-subscriptions?ui=checkout), portal changes, cancellations, failed payments and webhook delivery in the sandbox before collecting real payments. Local checks covered preview switching, unsigned webhook rejection and a simulated signed event with a mocked subscription response.

## Design and assets

Routefinch uses a custom finch mark, a schematic route and an AI-generated technician photograph. The site self-hosts [DM Sans](https://github.com/googlefonts/dm-fonts) and [Lucide](https://lucide.dev/) icons with licenses in the theme assets folder. The homepage and tour respect the device reduced motion setting.

The reference sites were [QuickBooks](https://quickbooks.intuit.com/), [HubSpot](https://www.hubspot.com/), [Zoho](https://www.zoho.com/) and [Freshworks](https://www.freshworks.com/). The layout uses outcome-led product copy, industry examples and separate signup and tour actions.
