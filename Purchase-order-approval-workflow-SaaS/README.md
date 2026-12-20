# Nodquill purchase order approval workflow

Nodquill is a WordPress theme and companion plugin for approving purchase orders. It is built for small and mid-sized businesses that approve purchases by email, a spreadsheet or a carbon-copy PO pad today: breweries and restaurants, contractors and trades, clinics, shops and small manufacturers, agencies and nonprofits. Prices are in US dollars.

Anyone on the team raises a purchase request with a vendor, a department and line items. The workspace's approval rules decide who signs it, by amount and department. Each approver sees the department's budget left for the month and signs with their name, sends the order back with a note, or rejects it. The approved order goes to the vendor as a private link, with no account needed, and the vendor acknowledges it with a ship date. Whoever takes the delivery records what arrived, finance enters the vendor's invoice, and Nodquill holds the invoice if it doesn't match what was received. Each business is a workspace with owners, finance admins, approvers and requesters, on a Starter, Team or Business plan.

[Open the local site](http://localhost/wordpress-templates/Purchase-order-approval-workflow-SaaS/) · [Log in to the app](http://localhost/wordpress-templates/Purchase-order-approval-workflow-SaaS/login/) · [WordPress admin](http://localhost/wordpress-templates/Purchase-order-approval-workflow-SaaS/wp-admin/admin.php?page=nodquill) · [Desktop screenshot](desktop.png) · [Mobile screenshot](mobile.png)

[Theme archive](nodquill.zip) · [Plugin archive](nodquill-core.zip)

## Local preview

Start WampServer's Apache and MySQL services. The database is `wp_nodquill` with the table prefix `nq_`. The credentials are in `%USERPROFILE%\nodquill-local-admin.txt`, outside the repository. The file holds the administrator login and the four sample workspace logins.

The sample workspace is *Copperline Brewing Co.*, a fictional Portland brewery on the Team plan. It has five departments with monthly budgets, three approval steps, eight vendors and twelve purchase orders at every stage:

| Stage | Orders |
|---|---|
| Closed | 2: canning labels and hops |
| Received, invoice held | 1: base malt, billed more than was delivered |
| Sent to vendor | 1: chiller service, acknowledged by the vendor |
| Partly received | 1: cleaning chemicals, approved automatically and late |
| Approved | 1: POS terminals, ready to send |
| Waiting for approval | 3: pint glasses (department head), kegs (finance, reminded) and a brite tank (owner sign-off, with a quote PDF and a budget alert) |
| Changes requested | 1: menu boards |
| Rejected | 1: a banner |
| Draft | 1: printer toner |

The approval steps are *Department head* from $500, *Finance review* from $2,500 and *Owner sign-off* from $10,000. Sample dates are relative to the day the sample data was loaded.

| Login | Person | Role |
|---|---|---|
| `demo_owner` | Rosa Delgado | Owner, and head of Taproom and Marketing |
| `demo_finance` | Marcus Bell | Finance admin, and head of Facilities and Office |
| `demo_approver` | Priya Natarajan | Approver, and head of Brewing |
| `demo_requester` | Jamie Okoro | Requester |

Log in as `demo_owner` to see everything and sign the brite tank. Log in as `demo_approver` to approve the pint glasses' first step, or as `demo_requester` to see what a requester can and can't do. Search indexing is turned off.

To try the whole flow from nothing:

1. Open **Start free** in a private window and create a workspace.
2. Add a vendor, then raise a purchase order above $500 and send it for approval.
3. Invite a teammate as an approver and approve the order from their account.
4. Send it to the vendor, open the vendor link in another browser and acknowledge it.
5. Record the delivery and the invoice, then close the order.

| Path | What it is |
|---|---|
| [wp-content/themes/nodquill/](wp-content/themes/nodquill/) | Theme: the marketing pages and guides, the app screens, the vendor order page, design, motion, SEO metadata and structured data. |
| [wp-content/plugins/nodquill-core/](wp-content/plugins/nodquill-core/) | Plugin: workspaces, roles and permissions, purchase orders, the approval rules engine, budgets, vendors, vendor links, receiving and invoice matching, alerts and reminders, demo booking, plans and billing, private file storage, CSV export, the wp-admin overview and sample data. |
| `nodquill.zip`, `nodquill-core.zip` | Installable copies of the theme and plugin. |

## Design references

Nodquill is an original name and mark: a blue tile with a canary tick that ends in a quill nib. The look borrows from carbonless triplicate PO pads, with white, canary and pink copies, ballpoint blue ink and a rubber approval stamp. Display type is Archivo at its wide setting. Caveat is used only for signatures.

- [Calendly](https://calendly.com/): the day-then-time demo picker and the add-to-calendar file after booking.
- [QuickBooks](https://quickbooks.intuit.com/): the purchase order fields, vendor records with payment terms, and matching the bill to the order and the delivery.
- [HubSpot](https://www.hubspot.com/): the free Starter plan, the monthly and yearly price toggle, the plan comparison table and the pricing FAQ.
- [Zoho](https://www.zoho.com/): the approval steps by amount and the signed approval record on each order.

Motion is kept to a few moments:

- **The homepage hero.** A purchase order fills in, its total counts up, two approvers sign the routing slip, the owner step is skipped because the order is under $10,000, the stamp lands and the order is sent. *Play again* replays it.
- **How it works.** The screen beside the five steps changes as each step reaches the middle of the window.
- **The route tryer.** Steps slide in as you change the amount or department.
- **Budget bars** fill once when they come into view.
- **Price flip** when switching between monthly and yearly prices.
- **In the app:** approval steps slide into the order form as the total changes, the signature writes itself as you type, the stamp lands on an order the moment you approve it, and confirmations appear as a toast.

Everything respects the browser's reduced-motion setting, which shows each final state at once.

## MVP feature map

| Requirement | Where it is |
|---|---|
| Sign-up and log-in | `/signup/` creates a user and a workspace in one step: name, work email, password, business name and team size. The form has a honeypot against bots and works whether or not WordPress's "Anyone can register" setting is on. `/login/` accepts an email or username and returns people to the app page they asked for. Members never see wp-admin or the admin bar. Vendors never need an account. |
| Organization and workspace | Each business is a workspace with its own team, departments, rules, vendors, orders, alerts, settings and plan. Every record is tagged with its workspace and every query is filtered by it, so one business can't open another's orders or files, even by guessing IDs. A new workspace starts with three departments and three approval steps. |
| Role permissions | Owner, Finance admin, Approver and Requester, each with a fixed set of permissions (see below). Owners and finance admins invite teammates by email with a role. An invite only works for the address it was sent to. The last owner can't be removed or demoted. |
| Dashboard | `/app/`: a setup checklist for new workspaces, orders waiting for you, open orders and the value committed this month, late approvals and deliveries, budgets by department, plan usage and recent activity. |
| Workflow CRUD | Purchase orders: create, edit, save as draft, send for approval, withdraw, approve, send back, reject, send to the vendor, replace the vendor link, receive in part or in full, record the invoice, close, cancel, copy, comment and delete. Each action is recorded in the order's timeline. Vendors, approval rules, departments and budgets, teammates, invites and settings can be created, edited and removed. |
| The core workflow | A purchase order from request to closed. See *How an order moves* below. |
| Alerts | The bell and `/app/alerts/` list orders sent for approval, approvals, returns and rejections, late approvals, orders sent to and acknowledged by vendors, deliveries, late deliveries, held invoices, budget warnings, delegation, teammates joining and plan changes. Unread counts are kept per person. Approvers get an email when an order reaches their step. Requesters get an email when their order is decided. |
| Subscription billing | Starter (free, 3 teammates, 20 orders a month and 1 approval step), Team ($39 a month, or $31 a month billed yearly: 15 teammates, unlimited orders and steps, department budgets, reminders for late approvals and CSV export) and Business ($99 a month, or $79 a month billed yearly: 60 teammates, out-of-office delegation, your own PO number prefix, terms, color and approval deadline). The price is per workspace, not per seat. New workspaces get a 14-day Team trial. Limits are enforced on the server: teammates including pending invites, monthly orders, approval steps, budgets, reminders, export, delegation and branding. Owners upgrade, downgrade, switch billing cycle, cancel at period end and resume in `/app/billing/`. A downgrade is refused if the team or rules wouldn't fit. Billing runs in test mode until a payment provider is connected (see *Connecting payments*). |

### Roles and permissions

| Permission | Owner | Finance admin | Approver | Requester |
|---|---|---|---|---|
| Raise purchase requests | ✓ | ✓ | ✓ | ✓ |
| See the orders they requested or sign | ✓ | ✓ | ✓ | ✓ |
| Receive deliveries for their own orders | ✓ | ✓ | ✓ | ✓ |
| See every order | ✓ | ✓ | ✓ | |
| Approve orders routed to them | ✓ | ✓ | ✓ | |
| Receive any delivery | ✓ | ✓ | ✓ | |
| Add and edit vendors | ✓ | ✓ | ✓ | |
| Edit anyone's draft or returned order | ✓ | ✓ | | |
| Send approved orders to vendors, match invoices, cancel orders | ✓ | ✓ | | |
| Change approval rules, departments and budgets | ✓ | ✓ | | |
| Invite teammates and change roles | ✓ | ✓ | | |
| Change workspace settings and export orders | ✓ | ✓ | | |
| Change plan and billing | ✓ | | | |

Permissions are checked on the server for every action, not only by hiding buttons. Nobody approves their own order: if the requester would sign a step, the step goes to the department's other approvers, or to the owners and finance admins. The only exception is a workspace with a single owner and no one else who can approve.

### How an order moves

1. **Request.** Choose the vendor, department, category and the date it's needed, then add line items with quantities and prices, tax and shipping, and attach the vendor's quote. The form totals the order as you type, shows who will need to approve it, and shows how much of the department's monthly budget it uses. Each order gets the next number in the workspace's sequence (PO-1001, PO-1002), and two people saving at the same moment never get the same number.
2. **Route.** On submit the order is matched against the approval rules. A step applies when the total reaches its amount, for every department or just one. Approvers are a department's head, anyone with a role, or a named person. Orders under every step are approved at once. If the order takes a department over budget, finance is told.
3. **Approve.** Each step's approvers get an alert and an email. One of them signs by typing their name, sends the order back with a note, or rejects it with a reason. The next step starts as soon as one is signed, and a step whose approver already signed is passed automatically. An approver on leave can hand their approvals to a teammate until a date (Business). An order that waits past the deadline (24 hours, or your own on Business) is nudged, up to three times, a day apart.
4. **Send.** A finance admin or owner sends the approved order. The vendor gets a private 32-character link by email, which is also shown to copy. The vendor page shows the order with the workspace's terms and brand color, can be printed or saved as PDF, and asks the vendor to acknowledge it with a ship date. The link can be replaced if it was sent to the wrong person.
5. **Receive and match.** Whoever takes the delivery records the quantities that arrived, all at once or in parts. Finance enters the vendor's invoice number, amount and file. If the bill is more than 2% away from the value received, the invoice is held and finance is alerted. A held order can only be closed by ticking *Close anyway* to confirm the difference was agreed.

An hourly check reminds late approvers, flags deliveries past their needed-by date, and ends trials and cancelled plans on time.

## Search visibility

The public pages target "purchase order approval software" and "PO approval workflow" searches, plus the booking, pricing, reviews and comparison searches around them:

- [Home](http://localhost/wordpress-templates/Purchase-order-approval-workflow-SaaS/): the product, with the animated purchase order, how it works, a route tryer, budgets, the controls auditors ask about and industries.
- [Pricing](http://localhost/wordpress-templates/Purchase-order-approval-workflow-SaaS/pricing/): plans with a monthly and yearly toggle, a plan finder that picks a plan from team size, order volume and the features you need, a feature table and a billing FAQ.
- [Compare purchase order approval tools](http://localhost/wordpress-templates/Purchase-order-approval-workflow-SaaS/compare/): Nodquill against email and spreadsheets, accounting software purchase orders, general workflow tools and procurement suites. Grouped by category, not named competitors.
- [Customer reviews](http://localhost/wordpress-templates/Purchase-order-approval-workflow-SaaS/reviews/): filterable by industry and clearly labelled as samples.
- [Book a demo](http://localhost/wordpress-templates/Purchase-order-approval-workflow-SaaS/book-a-demo/): a 25-minute walkthrough booked from open weekday times up to 21 days ahead. Each time can only be taken once. The booking page offers a calendar file to download.
- [Purchasing guides](http://localhost/wordpress-templates/Purchase-order-approval-workflow-SaaS/guides/), three guides with a working tool each:
  - how to set purchase approval limits, with an approval matrix builder that tests an amount and exports CSV
  - three-way matching, with a checker that flags lines outside your tolerance
  - purchase order templates, with a generator you print or save as PDF

Every page has its own title, meta description, Open Graph tags and canonical URL.

Structured data:

- Every page: Organization.
- Home and pricing: SoftwareApplication, with the three plans as offers.
- Pricing: FAQPage.
- Guides: Article and BreadcrumbList.
- Demo page: Service.

The app, vendor order pages, log-in and sign-up are marked noindex and left out of the sitemap. The sample reviews and sample workspace never appear in structured data.

## Install on another WordPress site

1. Use a fresh single-site WordPress install with PHP 8.1 or later. Then set these:
   - **Settings → Permalinks**: *Post name*.
   - **Settings → Reading**: *Your latest posts*.
   - **Settings → General → Timezone**: your city (the local copy uses Los Angeles). Demo times, needed-by dates, budgets by month and approval deadlines all use this time zone.
2. Upload and activate **nodquill-core.zip** under **Plugins → Add Plugin → Upload Plugin**. This creates the pages `pricing`, `compare`, `reviews`, `book-a-demo`, `guides` (with three child guides), `login` and `signup`, and the private folder `wp-content/uploads/nodquill-private/`. The app lives at `/app/` and each vendor's order page at `/po/<32-character code>/`.
3. Upload and activate **nodquill.zip** under **Appearance → Themes → Add Theme → Upload Theme**.
4. Optional, on a test site only: turn on *Discourage search engines* under **Settings → Reading**. Then go to **Nodquill → Overview → Sample data → Load sample data**. The four sample passwords are shown once on that screen. Remove the samples from the same screen before going live.
5. **Nodquill → Overview** lists every workspace with its plan, status, team size, orders waiting for approval, test-mode monthly recurring revenue, and upcoming demo calls.

Quotes and invoices are kept in `wp-content/uploads/nodquill-private/` under random names. They are only served through PHP, after checking that the person can see the order. The folder's `.htaccess` blocks direct access on Apache. On nginx, add a rule that denies `/wp-content/uploads/nodquill-private/`. The 10 MB upload limit is lowered automatically to whatever PHP allows. The local copy raises PHP's limits in `.htaccess`.

## Connecting payments

Plan changes take effect immediately in test mode. Paid plans create an invoice marked *Paid (test mode)*, and no card is charged. A live integration must handle checkout, recurring payments, cancellation, verified webhooks and duplicate events with your provider. The plugin has these hooks for that:

```php
// 1. Send the owner to your provider's checkout instead of applying the change.
add_filter('nodquill_checkout_url', function ($url, $org, $plan, $cycle) {
    return my_provider_checkout_url($org, $plan, $cycle); // your code
}, 10, 4);

// 2. In the provider's webhook, once payment succeeds:
nq_change_plan($org, $plan, $cycle, true); // records a Paid invoice
```

`nq_charge($plan, $cycle)` returns the amount to charge. The `nodquill_plan_changed` action fires after every change.

## Local verification

Every PHP file passes `php -l` on PHP 8.2 and 8.5. **Scripted HTTP checks** were run against the local site:

- Every public page, and every app screen and sample order as each of the four sample roles, scanned for PHP warnings. Approvers and requesters get 403 on Billing. Requesters get 403 on orders they neither raised nor sign.
- A full order run:
  - a requester raises a $3,000 order and sends it
  - the requester's own approval, an out-of-turn approval and a forged form token are refused
  - the department head signs, then finance, and finance sends it
  - the vendor opens the link and acknowledges it, and a wrong link returns 404
  - the requester receives it in two parts
  - finance records an invoice $150 over, the order is held, closing is refused until *Close anyway* is ticked, then it closes
- An order under $500 is approved as soon as it's sent.
- Requesters can't edit rules or export, and finance gets the CSV.
- A new sign-up can't open, approve, delete or use another workspace's orders, vendors or files.
- Quotes download for the owner and are refused to the requester, to logged-out visitors and through the private folder's URL.
- Downgrading to Starter with two approval steps on is refused with the reason.
- Two people booking the same demo time at once: exactly one wins, and the time leaves the picker.

**Headless Chrome** loads every public page, app screen and the vendor page at 1440 and 390 pixels wide. It checks for JavaScript errors and horizontal overflow, and exercises the mobile menu and app sidebar, the hero sequence, the pricing toggle and plan finder, and the demo picker.

Test mail uses addresses ending in .invalid. Live email delivery, payments and video calls need setting up before launch.

## Adapting it and launching

- **Roles, plans and statuses:** `NQ_ROLES`, `NQ_PERMISSIONS`, `NQ_PLANS`, `NQ_TRIAL_DAYS` and `NQ_STATUS` at the top of [nodquill-core.php](wp-content/plugins/nodquill-core/nodquill-core.php). Each role is a list of permission keys, so adding one is a single line.
- **Defaults for new workspaces:** `NQ_DEPARTMENTS`, `NQ_CATEGORIES`, `NQ_TERMS` and the starting approval steps in the same file. Who can be an approver is listed in `NQ_APPROVERS`.
- **Controls:** the invoice tolerance (`NQ_MATCH_TOLERANCE`, 2%) and the approval deadline (`NQ_SLA_HOURS`, 24 hours).
- **Demo booking:** `NQ_DEMO_DAYS` and `NQ_DEMO_TIMES`.
- **Guides:** `NQ_GUIDES` in [guides.php](wp-content/plugins/nodquill-core/guides.php). The guide text and tools are in the theme's `view-guides.php`.
- **Before public launch:**
  - Set up HTTPS, working email (approvals, vendor links and decisions are sent with `wp_mail`), backups that include the private uploads folder, and a real cron trigger for the hourly check.
  - Add log-in rate limiting and spam protection on sign-up and demo booking.
  - Have your terms, privacy policy and default purchase order terms reviewed by a lawyer.
  - Connect a payment provider and replace the sample reviews with real ones.
  - Keep `/app/` and `/po/` out of full-page caching, and turn indexing back on.

[Asset credits](wp-content/themes/nodquill/CREDITS.md)
