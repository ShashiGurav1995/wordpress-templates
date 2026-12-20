# Rivetloop

[Open the local site](http://localhost/wordpress-templates/Recurring-maintenance-management-software/) with WampServer running. This installation uses the database `wp_rivetloop` and the Asia/Kolkata site timezone.

## Install on another WordPress site

Use PHP 8.1 or newer and MySQL or MariaDB with InnoDB. Activate the **Rivetloop Core** plugin from `wp-content/plugins/rivetloop-core` first. Activate **Rivetloop** from `wp-content/themes/rivetloop` second. The plugin creates its tables and the pricing, comparison, tour, industries, workspace, signup and login pages. Keep these slugs. Save post-name permalinks in Settings to generate rewrite rules for the new site. Use the theme and plugin packages for transfers. Local WordPress configuration, credentials and the database are machine-specific.

## Try the workflow

1. Sign up with an email address, name, workspace and password. A new workspace starts on Starter.
2. In Team, create a private one-use signup link for a technician or manager. Share it directly. Each link works for one new account within 24 hours. Open in a different browser profile to test both roles.
3. Create a job, select an assignee, set the due date and choose a repeat interval. Jobs can be edited or deleted under Jobs. Completing one advances its due date by one interval and adds a history entry. A January 31 monthly schedule uses February's last day and returns to March 31. Late completions keep the original cadence.
4. Alerts shows overdue jobs and visits due today or within the next seven calendar days. Alerts run inside the app. They do not send email or SMS.

An account belongs to one workspace. An owner manages billing, invitations, access and jobs. Managers see all jobs and the most recent 100 completions. Technicians only see and complete their own assigned jobs. Removing a member returns their jobs to the owner and leaves the WordPress account intact.

## Optional Stripe subscriptions

Starter works without Stripe. The monthly USD amounts, job counts and member limits in `wp-content/plugins/rivetloop-core/billing.php` are suggested settings. Create matching recurring Stripe prices for Team ($29) and Business ($79) or edit the plan settings to match your prices.

Set `RL_STRIPE_SECRET`, `RL_PRICE_TEAM`, `RL_PRICE_BUSINESS` and `RL_STRIPE_WEBHOOK` as PHP constants in the site's private configuration before WordPress loads. Use test-mode values first. Enable the Stripe customer portal for invoices, switching plans and cancellation. Send customer.subscription.created, customer.subscription.updated and customer.subscription.deleted to `/wp-json/rivetloop/v1/stripe` under the site URL. For localhost use a Stripe CLI webhook forwarder and its signing secret.

Test checkout, portal changes, renewal and cancellation before enabling live payments. Stripe handles payment details. Workspace limits follow the subscription status. Existing jobs and members are retained after downgrading. New additions are restricted until usage falls below the plan limits.

## Deployment notes

Use HTTPS and a working mail transport for WordPress password resets. Exclude login, signup and workspace from page caching. Configure the site administrator email and timezone. Review signup abuse protections and your privacy and retention requirements before opening registration publicly.

## Assets

The brand mark, industry artwork and technician illustration were made for this theme. DM Sans and the Lucide SVG icons are bundled locally with licenses under `assets`. The example companies, people and jobs in the tour are fictional.
