# Bidwren automated quotation tool for contractors

Bidwren is a WordPress theme and companion plugin for a small SaaS product: an automated quotation tool for contractors. It is aimed at small and mid-sized painting, remodeling, roofing, deck, concrete, drywall and electrical businesses that still write quotes by hand. Prices are in US dollars.

An estimator picks a job template and enters one measurement, such as wall area, deck area or the number of lights. Bidwren prices every line from the company's own price book and adds tax, discount and deposit. The client gets a private link, signs on their phone and picks a start date from the days the crew has free. The contractor sees when the quote is opened, accepted, declined or about to expire. Each company is a workspace with owners, admins, estimators and viewers, on a Starter, Crew or Company plan.

[Open the local site](http://localhost/wordpress-templates/Automated-quotation-tool-for-contractors/) · [Log in to the app](http://localhost/wordpress-templates/Automated-quotation-tool-for-contractors/login/) · [WordPress admin](http://localhost/wordpress-templates/Automated-quotation-tool-for-contractors/wp-admin/admin.php?page=bidwren) · [Desktop screenshot](desktop.png) · [Mobile screenshot](mobile.png)

## Local preview

Start WampServer's Apache and MySQL services. The database is `wp_bidwren`. The administrator login and the four sample workspace logins are in `%USERPROFILE%\bidwren-local-admin.txt`, outside the repository.

The sample workspace is *Harbor & Pine Remodeling*, a fictional Austin contractor on the Crew plan. It has 13 quotes, one or more in every state, plus alerts, held start dates and a test invoice. Log in as `demo_owner` to see everything, then as `demo_estimator` or `demo_viewer` to see what each role can't do. Search indexing is turned off.

To try the whole flow from nothing, open **Start free** in a private window, create a workspace, send a quote to yourself and open the client link in another browser.

| Path | What it is |
|---|---|
| [wp-content/themes/bidwren/](wp-content/themes/bidwren/) | Theme: the marketing pages, the app screens, the client quote page, design, motion, SEO metadata and structured data. |
| [wp-content/plugins/bidwren-quotes/](wp-content/plugins/bidwren-quotes/) | Plugin: workspaces, roles and permissions, quotes, the price book and job templates, alerts, plans and billing, start-date and demo booking, the wp-admin overview and sample data. |
| `bidwren.zip`, `bidwren-quotes.zip` | Installable copies of the theme and plugin. |

## Design references

The name, the wren-and-ruler mark, the copy and the artwork are original. The product borrows patterns from four SaaS sites:

- **Calendly:** a booking flow without back-and-forth. Clients pick a start date from day chips when they sign, limited to the crew's work days, lead time and jobs per day. The [book a demo](http://localhost/wordpress-templates/Automated-quotation-tool-for-contractors/book-a-demo/) page has the same day-then-time picker.
- **monday.com:** a board of work by status and automations that run without anyone pressing a button. The dashboard groups open quotes by state, and a daily job expires old quotes, warns three days before expiry and ends trials.
- **Intercom:** a notification bell with unread counts and a feed of what clients did, confirmation toasts, and a pricing page with a monthly or yearly switch and a full comparison table.
- **Asana:** a home screen that tells each person what to do next. New workspaces get a setup checklist, and the dashboard shows the week's numbers, jobs starting soon and recent alerts.

## MVP feature map

| Requirement | Where it is |
|---|---|
| Sign-up and log-in | `/signup/` creates a user and a workspace in one step: name, email, password, company name and trade. The trade decides which job templates are loaded. The form has a honeypot against bots and works whether or not WordPress's "Anyone can register" setting is on. `/login/` logs in by email or username. Members never see wp-admin or the admin bar. |
| Organization and workspace | Each company is a workspace with its own quotes, price book, templates, alerts, settings and plan. Every record is tagged with its workspace and every query is filtered by it, so one company can't open another's quotes, even by guessing IDs. |
| Role permissions | Owner, Admin, Estimator and Viewer, each with a fixed set of permissions (see below). Owners and admins invite people by email. An invite only works for the address it was sent to. The last owner can't be removed or demoted. |
| Dashboard | `/app/`: setup checklist, open pipeline value, value won this month, win rate over 90 days, average time to accept, quote value sent per week for the last 8 weeks, jobs starting soon, a board of open quotes by state and the latest alerts. |
| Workflow CRUD | Quotes: create from a template, edit lines, send, duplicate, move back to draft and delete. Accepted quotes are locked. Price book items and job templates can be created, edited and deleted. Every change to a quote is recorded in its timeline. |
| The core workflow | Measurement in, priced quote out, signed quote back. See *How a quote moves* below. |
| Alerts | The bell and `/app/alerts/` list quotes opened, accepted, declined or with changes requested, quotes about to expire or expired, team changes and billing events, with unread counts per person. Owners and admins also get an email when a client accepts or asks for changes. |
| Subscription billing | Starter (free), Crew ($49 a month, or $39 a month billed yearly) and Company ($119 a month, or $95 a month billed yearly). New workspaces get a 14-day Crew trial. Limits are enforced: seats, quotes a month, job templates, start-date booking and brand color. Owners upgrade, downgrade, switch billing cycle, cancel at period end and resume in `/app/billing/`. A downgrade is refused if the team or the templates wouldn't fit. Billing runs in test mode until a payment provider is connected (see *Connecting payments*). |

### Roles and permissions

| Permission | Owner | Admin | Estimator | Viewer |
|---|---|---|---|---|
| See quotes and the dashboard | ✓ | ✓ | ✓ | ✓ |
| Create and send quotes | ✓ | ✓ | ✓ (their own) | |
| Edit or delete anyone's quotes | ✓ | ✓ | | |
| Edit the price book and job templates | ✓ | ✓ | | |
| Invite people and change roles | ✓ | ✓ | | |
| Change workspace settings | ✓ | ✓ | | |
| Change plan and billing | ✓ | | | |

Permissions are checked on the server for every action, not only by hiding buttons. An estimator who edits the form to post a new price-book rate is refused.

### How a quote moves

1. **Draft.** Pick a template and enter the measurement. Lines fill in from the price book, scaled by the measurement or fixed per job. Change quantities, add a price-book item or a custom line, and add a discount. Totals, tax, deposit and the margin against your costs update as you type. The client never sees costs or margin.
2. **Sent.** Sending emails the client a private link (`/quote/<32-character code>/`) and starts the validity period.
3. **Viewed.** The first time the client opens the link, the quote moves to *Viewed* and the team gets an alert.
4. **Accepted, declined or changes requested.** The client types their name to sign, ticks the acceptance box and picks a start date. That date is reserved with one conditional database update, so two clients can't take the last slot on the same day. Or they decline with a reason, or ask for changes, which sends the quote back to the estimator.
5. **Expired.** Unanswered quotes expire when their validity period ends, with a warning three days before.

Quote numbers are allocated atomically, so two estimators saving at once never get the same number.

## Search visibility

The public pages target "automated quotation tool for contractors" and the booking, pricing, reviews and comparison searches around it:

- [Home](http://localhost/wordpress-templates/Automated-quotation-tool-for-contractors/): the product, with a working quote pad in the hero.
- [Pricing](http://localhost/wordpress-templates/Automated-quotation-tool-for-contractors/pricing/): plans, a feature table and a billing FAQ.
- [Compare quoting tools](http://localhost/wordpress-templates/Automated-quotation-tool-for-contractors/compare/): Bidwren against spreadsheets, word-processor templates and all-in-one field service suites, by category rather than by named competitor.
- [Contractor reviews](http://localhost/wordpress-templates/Automated-quotation-tool-for-contractors/reviews/): filterable by trade.
- [Book a demo](http://localhost/wordpress-templates/Automated-quotation-tool-for-contractors/book-a-demo/): a 30-minute call booked from open slots. Each slot can only be taken once.
- [Contractor cost guides](http://localhost/wordpress-templates/Automated-quotation-tool-for-contractors/cost-guides/): six 2026 price guides (interior painting, drywall, deck building, roof replacement, concrete patio and fence installation), each with a calculator that prices a job from the same templates the app uses, and a cited source.

Every page has its own title, meta description, Open Graph tags and canonical URL. The home and pricing pages carry SoftwareApplication structured data with the three plans as offers. Pricing adds FAQPage, cost guides carry Article and BreadcrumbList, and the demo page carries Service. The app, client quote links, log-in and sign-up are marked noindex and left out of the sitemap. The sample reviews and the sample workspace never appear in structured data.

## Install on another WordPress site

1. Use a fresh single-site WordPress install with PHP 8.1 or later. Set **Settings → Permalinks** to *Post name*, **Settings → Reading** to *Your latest posts*, and **Settings → General → Timezone** to your city (the local copy uses Chicago).
2. Upload and activate **bidwren-quotes.zip** under **Plugins → Add Plugin → Upload Plugin**. This creates the pages `pricing`, `compare`, `reviews`, `book-a-demo`, `cost-guides` (with six child guides), `login` and `signup`. The app lives at `/app/` and client quotes at `/quote/<code>/`.
3. Upload and activate **bidwren.zip** under **Appearance → Themes → Add Theme → Upload Theme**.
4. Optional, on a test site only: turn on *Discourage search engines* under **Settings → Reading**, then go to **Bidwren → Overview → Sample data → Load sample data**. The four sample passwords are shown once on that screen. Remove the samples from the same screen before going live.
5. **Bidwren → Overview** lists every workspace with its plan, members, quotes and open value, test-mode monthly recurring revenue, and upcoming demo calls.

## Connecting payments

Plan changes run in test mode: they apply at once and record an invoice marked *Paid (test mode)*. To take real payments, a developer adds two things:

```php
// 1. Send the owner to your provider's checkout instead of applying the change.
add_filter('bidwren_checkout_url', function ($url, $org, $plan, $cycle) {
    return my_provider_checkout_url($org, $plan, $cycle); // your code
}, 10, 4);

// 2. In the provider's webhook, once payment succeeds:
bw_change_plan($org, $plan, $cycle, true); // records a Paid invoice
```

`bw_charge($plan, $cycle)` returns the amount to charge, and the `bidwren_plan_changed` action fires after every change.

## Local verification

These flows were run end to end against the local copy with a scripted HTTP test that signs up, logs in and posts the real forms (32 checks, all passing):

1. Sign up a painting company, check the workspace, trial and painting templates are created, and that the sign-up form rejects missing fields.
2. Build a quote from the interior painting template and send it. Check the server's total matches the editor's ($3,061.80 for the test job).
3. Open the client link, check the quote moves to *Viewed*, check that accepting without a name is refused, then accept with a start date. Check a second accept is refused, the alerts are recorded and the accepted quote can no longer be edited.
4. Invite an estimator, check the invite fails for a different email address, then join. As the estimator, check the price book is read-only, a forged price change is refused, the owner's quote can't be edited, a draft can be created and billing can't be changed.
5. As the owner, check a downgrade to Starter is refused while the team is too big, upgrade to Company yearly ($1,140 test invoice), cancel and resume.
6. Check another workspace's quote can't be opened or deleted.
7. Book the same demo slot from two sessions at once and check exactly one succeeds and the other is asked to pick another time.
8. Check `/app/` sends logged-out visitors to log in, and unknown app screens return 404.

## Adapting it and launching

- **Trades, items and templates:** `BW_TRADES` in [bidwren-quotes.php](wp-content/plugins/bidwren-quotes/bidwren-quotes.php), and `BW_ITEMS`, `BW_TEMPLATES` and `BW_GUIDES` in [catalog.php](wp-content/plugins/bidwren-quotes/catalog.php). A new workspace gets the templates listed for its trade, and the price-book items those templates use.
- **Plans and roles:** `BW_PLANS`, `BW_TRIAL_DAYS`, `BW_ROLES` and `BW_PERMISSIONS` at the top of the plugin. Each role is a list of permission keys, so adding one is a single line.
- **Booking windows:** clients can pick a start date up to 45 days ahead (`BW_BOOK_DAYS`) and demo calls up to 21 days ahead (`BW_DEMO_DAYS`, `BW_DEMO_TIMES`).
- **Before public launch:** set up HTTPS, working email (quotes, invites and alerts are sent with `wp_mail`), backups and a real cron trigger for the daily sweep. Add log-in rate limiting and spam protection on sign-up and demo booking. Publish terms and a privacy policy, connect a payment provider, replace the sample reviews with real ones, leave `/app/` and `/quote/` out of full-page caching, and turn indexing back on.

[Design notes, motion and asset credits](wp-content/themes/bidwren/CREDITS.md)
