# Floatgrove

[Open the WampServer preview](http://localhost/wordpress-templates/Small-business-cash-flow-dashboard/) or [try the sample workspace](http://localhost/wordpress-templates/Small-business-cash-flow-dashboard/demo/).

## Install on another WordPress site

1. Use a fresh WordPress installation with PHP 8.1 or newer. Enable post-name permalinks and select your time zone.
2. Upload and activate the Floatgrove Core plugin first. It creates a workspace table and pages at /signup/, /login/, /dashboard/, /demo/, /pricing/ and /compare/. Reserve those slugs for Floatgrove.
3. Upload and activate the Floatgrove theme. It supplies the homepage and renders those pages. Both packages are needed for account features.
4. Set the administrator email, configure email delivery for password resets and use HTTPS before opening registration to the public. Exclude authenticated requests, login, signup, dashboard and REST endpoints from page caches.

## Try the workflow

The homepage and demo use disposable sample data in the current tab. Sign up with an email address to save real changes. Each new account owns a workspace unless it joins through an invitation. A member belongs to one workspace.

1. In Settings, set the balance before the first recorded payment and your low balance threshold. Amounts are in USD.
2. Add a transaction. Choose Cash in or Cash out and enter a payment date or a pending due date. Open any row to edit, mark paid or delete it.
3. The balance includes all paid entries. The date range filters the totals and charts. The percentages compare with the preceding period. The forecast applies pending payments through the next 30 days, including overdue items. Alerts appear in the app.
4. In Team, create a one-use link for a new member. Share it privately. Anyone with the link can claim the seat until it expires after 24 hours or is revoked. Editors manage transactions. Viewers have read access. Owners also control settings, membership and subscriptions.

This MVP stores each workspace in one versioned database record. Concurrent edits require a refresh. It has no bank connection, payment initiation, reconciliation or audit history. Back up the database separately. For large ledgers, migrate to indexed transaction rows and paginated queries.

## Optional Stripe billing

Free includes three seats. Growth is configured in the interface as USD 29 per month per workspace with 15 seats. Downgrades retain existing members and block additional invitations at the lower limit.

Create a matching monthly recurring price, enable the [Stripe customer portal](https://docs.stripe.com/customer-management) and set these constants in the private WordPress configuration before WordPress loads. Use test credentials first.

- `FG_STRIPE_SECRET` holds the secret API key.
- `FG_STRIPE_PRICE` holds the recurring price ID.
- `FG_STRIPE_WEBHOOK` holds the webhook signing secret.

Register the site's HTTPS endpoint under `/wp-json/floatgrove/v1/stripe` for `customer.subscription.created`, `customer.subscription.updated` and `customer.subscription.deleted`. Include the WordPress installation path. Consult [Stripe Checkout subscriptions](https://docs.stripe.com/billing/subscriptions/build-subscriptions?ui=checkout) and [webhook signatures](https://docs.stripe.com/webhooks/signature). Verify checkout, cancellation and portal access in Stripe test mode before accepting payments. The workspace changes plans after a verified webhook. Refresh Billing after delivery.

## Assets

The Floatgrove mark and valley artwork were created for this project. DM Sans and Newsreader are self-hosted with their Open Font Licenses under the theme's assets folder. The interface uses original SVG icons and respects reduced motion.
