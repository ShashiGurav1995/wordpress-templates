# Branchlume

A WordPress theme and operations plugin for multi-location franchise teams.

[Local homepage](http://localhost/wordpress-templates/Multi-location-franchise-operations-dashboard/) · [Interactive demo](http://localhost/wordpress-templates/Multi-location-franchise-operations-dashboard/demo/) · [Signup](http://localhost/wordpress-templates/Multi-location-franchise-operations-dashboard/signup/) · [Pricing](http://localhost/wordpress-templates/Multi-location-franchise-operations-dashboard/pricing/) · [Comparison](http://localhost/wordpress-templates/Multi-location-franchise-operations-dashboard/compare/) · [Checklist guide](http://localhost/wordpress-templates/Multi-location-franchise-operations-dashboard/checklists/)

The local site uses WampServer, the dedicated `wp_branchlume` database and the WordPress timezone Asia/Kolkata. Public demo numbers are illustrative. The demo runs in browser memory and resets on reload. The signed-in dashboard reads actual workspace data.

## First run

1. Sign up with your franchise name and first location. The first user of each new workspace becomes its owner.
2. Add another branch under Locations. Use Team to create a private signup link for a new email address and share it directly. Single-use links expire in 48 hours. Open the link in another browser profile for testing.
3. Select New checklist, choose a location and due date, and enter one task per line.
4. The location lead can save progress, describe a problem and flag the checklist. Managers see the issue under Issues and in Alerts.
5. Complete every task and submit for review. A manager or owner can approve or reopen the checklist. Edit checklist also allows deletion.

| Role | Scope |
| --- | --- |
| Owner | All branches, checklists, approvals, invitations, roles and billing |
| Manager | All branches, checklists, reports, issues and approvals |
| Location lead | One assigned location, its reports and alerts, task updates, issues and review submissions |

Each account belongs to one workspace. Alerts are in-app and update when the page loads. Reports use the selected due dates. Task completion counts checked items. Compliance measures approved checklists as a percentage of all checklists in scope. The dashboard shows a dash for percentages without records.

## Install on another WordPress site

Use a dedicated WordPress site with PHP 8.1 or later, mbstring and MySQL or MariaDB. Install and activate `branchlume-ops.zip` under Plugins first. Install and activate `branchlume.zip` under Appearance → Themes. Alternatively copy the matching folders under `wp-content/plugins` and `wp-content/themes`. Use the latest posts homepage setting and save Settings → Permalinks → Post name.

The plugin creates checklists and alerts tables and uses WordPress accounts, user metadata and workspace options. Reserve the slugs `demo`, `checklists`, `compare`, `pricing`, `signup`, `login` and `workspace`. Site administration and franchise ownership are separate. Register a franchise account with an unused email to start using the dashboard.

Before public deployment set the correct timezone, use HTTPS, configure mail for password resets, add rate limits on public forms and exclude private or invitation pages from shared caches. Generate new WordPress salts and database credentials for each installation. The ZIPs exclude local configuration, test data and accounts.

## Subscription setup

Starter includes three users for free. Team includes ten for $39 per month and Business includes thirty for $99 per month. These are example USD prices, with unlimited locations. Edit `BL_PLANS` in the plugin if the pricing changes. Seat limits apply to invitations as well as acceptance.

By default a workspace owner can preview plan changes locally. Preview mode does not charge money. To connect Stripe, configure recurring monthly prices, the [customer portal](https://docs.stripe.com/customer-management/integrate-customer-portal) and server-side values for all four constants before WordPress loads.

| Constant | Required value |
| --- | --- |
| BL_STRIPE_SECRET | Stripe secret key |
| BL_PRICE_TEAM | Team recurring price ID |
| BL_PRICE_BUSINESS | Business recurring price ID |
| BL_STRIPE_WEBHOOK | Endpoint signing secret |

Configure the HTTPS endpoint at `/wp-json/branchlume/v1/stripe` relative to the WordPress site for customer.subscription.created, customer.subscription.updated and customer.subscription.deleted. [Stripe signatures](https://docs.stripe.com/webhooks/signature) are verified before syncing the active or trialing price. Preview upgrades do not grant a paid subscription when Stripe is configured. Downgrades preserve existing users and restrict additional invitations.

Verify [Checkout](https://docs.stripe.com/billing/subscriptions/build-subscriptions?ui=checkout), subscription changes, failed payments, cancellation and delivery of real test events in a Stripe sandbox before using live keys. Local verification used a mocked subscription response, a signed simulated event and an unsigned request rejection.

## Design and assets

Branchlume has a custom four-leaf mark and an AI-generated storefront panorama. The location pins, chart animation and section entrances respect reduced-motion preferences. [Inter](https://github.com/rsms/inter), [Plus Jakarta Sans](https://github.com/tokotype/PlusJakartaSans) and [Lucide](https://lucide.dev/) are served locally with their licenses in the theme assets folder. The demo avatar uses an [Unsplash photograph](https://images.unsplash.com/photo-1494790108377-be9c29b29330) for an illustrative profile.

The public product navigation, demo placement and signup flow draw on the supplied references from [Asana](https://asana.com/), [monday.com](https://monday.com/), [Intercom](https://www.intercom.com/) and [Calendly](https://calendly.com/).
