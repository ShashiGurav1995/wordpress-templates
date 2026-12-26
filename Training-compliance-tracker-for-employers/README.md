# Drillwren training compliance tracker for employers

Drillwren is a WordPress theme and companion plugin for tracking the training that employees must keep in date. It is built for small and mid-sized businesses that track certificates in a spreadsheet, a binder in the shift office or a folder of phone photos today: warehouses and logistics, construction and trades, restaurants and food production, clinics and care homes, cleaning, security and manufacturing. Prices are in US dollars.

Each position has required courses, and each course has a renewal interval and a grace period for new starters. Drillwren works out which training each person needs, what they have done and when it runs out. Managers are warned before a certificate expires. Sessions can be scheduled with a fixed number of seats, people booked onto them, and attendance taken afterwards to renew everyone who came. Employees upload their own certificates and a compliance admin checks and accepts each one. Each person can have a read-only training passport link to hand to a client site or an inspector. Each business is a workspace with owners, compliance admins, managers and employees, on a Starter, Team or Business plan.

[Open the local site](http://localhost/wordpress-templates/Training-compliance-tracker-for-employers/) · [Log in to the app](http://localhost/wordpress-templates/Training-compliance-tracker-for-employers/login/) · [WordPress admin](http://localhost/wordpress-templates/Training-compliance-tracker-for-employers/wp-admin/admin.php?page=drillwren) · [Desktop screenshot](desktop.png) · [Mobile screenshot](mobile.png)

[Theme archive](drillwren.zip) · [Plugin archive](drillwren-core.zip)

## Local preview

Start WampServer's Apache and MySQL services. The database is `wp_drillwren` with the table prefix `dw_`. The credentials are in `%USERPROFILE%\drillwren-local-admin.txt`, outside the repository. That file holds the administrator login and the four sample workspace logins.

The sample workspace is *Fernhaven Freight & Storage*, a fictional warehouse and delivery business near Tacoma, on the Team plan in test mode with four paid test invoices. It has 24 people at two sites (Tacoma warehouse and Kent depot), five positions and eight required courses:

| Course | Renewal | Who needs it |
|---|---|---|
| Forklift operator | Every 3 years | Forklift operators, warehouse leads |
| First aid, CPR and AED | Every 2 years | Warehouse leads, office |
| Hazard communication (GHS) | Once | Warehouse leads, forklift operators, picker packers |
| Fire extinguisher use | Every year | Everyone |
| Harassment prevention | Every 2 years | Everyone |
| Defensive driving | Every 2 years | Delivery drivers |
| Manual handling and lifting | Every year | Forklift operators, picker packers, delivery drivers |
| Loading dock safety | Every year | Everyone on the floor |

The roster shows every state a requirement can be in:

| State | Example |
|---|---|
| Expiring soon | Jordan Ellis's forklift card runs out in 12 days. He is booked on the next forklift session. |
| Expired | Luis Romero's forklift card expired 9 days ago, and Victor Mensah's fire extinguisher card expired 3 days ago. |
| Waiting for a check | Jordan's harassment prevention upload, and Marisol Vega's first aid renewal. |
| Sent back | Owen Price's defensive driving upload, returned with a note. |
| Overdue | Sam Whitaker never completed manual handling, and Mei Lin's is overdue. |
| Due | Ben Carter is a new starter with courses due within his grace period. |

There are seven sessions: a past fire extinguisher class with six of six attended, yesterday's loading dock class still waiting for its attendance to be taken, and five upcoming sessions with people booked. Sample dates are relative to the day the sample data was loaded.

| Login | Person | Role |
|---|---|---|
| `demo_owner` | Maya Okafor | Owner |
| `demo_admin` | Grace Lindqvist | Compliance admin |
| `demo_manager` | Tomás Herrera | Manager, warehouse lead at Tacoma |
| `demo_employee` | Jordan Ellis | Employee, forklift operator |

Log in as `demo_admin` to see the whole workspace and accept Jordan's upload. Log in as `demo_manager` to see only Tomás's team. Log in as `demo_employee` to see the employee's own training page. Search indexing is turned off.

To try the whole flow from nothing:

1. Open **Start free** in a private window and create a workspace.
2. Add a few required courses from the course library and paste in a roster of people with positions.
3. Open the training matrix to see who needs what, then record a certificate for someone.
4. Schedule a session for a course, book people onto it, and take attendance after it.
5. Invite a teammate as an employee, upload a certificate from their account, and accept it from yours.

| Path | What it is |
|---|---|
| [wp-content/themes/drillwren/](wp-content/themes/drillwren/) | Theme: the marketing pages and guides, the app screens, the training passport page, design, motion, SEO metadata and structured data. |
| [wp-content/plugins/drillwren-core/](wp-content/plugins/drillwren-core/) | Plugin: workspaces, roles and permissions, people, courses and renewal rules, training records and checks, sessions and seat booking, alerts and reminders, passports, demo booking, plans and billing, private file storage, CSV export, the wp-admin overview and sample data. |
| `drillwren.zip`, `drillwren-core.zip` | Installable copies of the theme and plugin. |

## Design references

Drillwren is an original name and mark: a teal tile with a white tick whose end turns into a wren's tail. The look borrows from the workplace itself: an ID badge in a clip slot, the orange of hi-vis tape, and an inspector's *Renewed* stamp. Display type is Bricolage Grotesque, and body text is Instrument Sans.

- [Calendly](https://calendly.com/): the day-then-time demo picker, the add-to-calendar file after booking, and the session seat picker.
- [QuickBooks](https://quickbooks.intuit.com/): the dashboard summary cards, the plan usage meters and the invoice list on the billing page.
- [HubSpot](https://www.hubspot.com/): the free Starter plan, the monthly and yearly price toggle, the plan comparison table and the pricing FAQ.
- [Zoho](https://www.zoho.com/): roles with fixed permissions, the people directory, and the check-and-accept step for uploaded documents.

Motion is kept to a few moments:

- **The homepage hero.** An alert rings because Jordan's forklift card runs out in 12 days. A session appears and a seat is booked. The new certificate drops in, the *Renewed* stamp lands and the site's ring fills to 100%. *Play again* replays it.
- **How it works.** The screen beside the steps changes as each step reaches the middle of the window.
- **The look-ahead slider** on the homepage changes which cells of the sample matrix turn amber.
- **Rings and bars** fill once when they come into view. The course ticker scrolls slowly.
- **Price flip** when switching between monthly and yearly prices.
- **In the app:** the *Renewed* stamp lands when a certificate is accepted, a row slides away when it leaves the review queue, the bell nods when there are new alerts, a person's row is highlighted when you follow a link to it, the expiry date fills in as you choose a course and date, and confirmations appear as a toast.

Everything respects the browser's reduced-motion setting, which shows each final state at once.

## MVP feature map

| Requirement | Where it is |
|---|---|
| Sign-up and log-in | `/signup/` creates a user and a workspace in one step: name, work email, password, business name and team size. The form has a honeypot against bots and works whether or not WordPress's "Anyone can register" setting is on. `/login/` accepts an email or username and returns people to the app page they asked for. Members never see wp-admin or the admin bar. |
| Organization and workspace | Each business is a workspace with its own people, sites, positions, courses, records, sessions, alerts, settings and plan. Every record is tagged with its workspace and every query is filtered by it, so one business can't open another's people or files, even by guessing IDs. |
| Role permissions | Owner, Compliance admin, Manager and Employee, each with a fixed set of permissions (see below). Owners and admins invite teammates by email with a role. An invite only works for the address it was sent to. The last owner can't be removed or demoted. |
| Dashboard | `/app/`: the share of requirements in date, what's expiring in 30 days, what's expired or overdue, uploads waiting for a check, new starters with training due, a *Needs action now* list with one-click booking, progress by course and by site, upcoming sessions and recent activity. Employees see their own training page instead. |
| Workflow CRUD | People: add, paste a roster, edit, mark as left, delete. Courses: add from the library or by hand, edit, archive. Records: record, upload, accept with an expiry correction, send back with a note, delete. Sessions: schedule, edit, book, unbook, take attendance, cancel with a note. Teammates, invites, sites, positions and settings can be created, edited and removed. Each change is kept in the person's or session's history. |
| The core workflow | A requirement from due to renewed. See *How training moves* below. |
| Alerts | The bell and `/app/alerts/` list training expiring soon, expired and overdue, uploads to check, uploads accepted or sent back, session reminders the day before, cancelled sessions, teammates joining and plan changes. Unread counts are kept per person. People get an email when their training is about to run out or has lapsed, with the next session for that course. |
| Subscription billing | Starter (free: 15 people, 2 staff logins, 5 courses, 1 site), Team ($49 a month, or $39 a month billed yearly: 75 people, 10 staff logins, unlimited courses, 3 sites, sessions with seat booking, employee self-service, email reminders, passports and the audit CSV) and Business ($129 a month, or $103 a month billed yearly: 300 people, 40 staff logins, unlimited sites, your own warning window and brand color, and the printable audit report). The price is per workspace. Employee logins never use a staff login. New workspaces get a 14-day Team trial. Limits are enforced on the server. Owners upgrade, downgrade, switch billing cycle, cancel at period end and resume in `/app/billing/`. A downgrade is refused, with the reason, if the roster, staff logins, courses, sites or upcoming sessions wouldn't fit. Billing runs in test mode until a payment provider is connected (see *Connecting payments*). |

### Roles and permissions

| Permission | Owner | Compliance admin | Manager | Employee |
|---|---|---|---|---|
| See their own training and upload certificates | ✓ | ✓ | ✓ | ✓ |
| Book themselves onto sessions for their courses | ✓ | ✓ | ✓ | ✓ |
| See, record and check training for their team | ✓ | ✓ | ✓ | |
| Add and edit people on their team, book them onto sessions | ✓ | ✓ | ✓ | |
| Schedule sessions and take attendance | ✓ | ✓ | ✓ | |
| See, record and check training for everyone | ✓ | ✓ | | |
| Change required courses and renewal intervals | ✓ | ✓ | | |
| Invite teammates and change roles | ✓ | ✓ | | |
| Change workspace settings and export the audit CSV | ✓ | ✓ | | |
| Change plan and billing | ✓ | | | |

Permissions are checked on the server for every action, not only by hiding buttons. A manager's team is the people whose manager they are. Nobody accepts their own upload: an admin's own certificate waits for another admin or owner.

### How training moves

1. **Require.** A course says who needs it (everyone, or chosen positions), how often it renews, and how many days a new starter has to complete it. The course library adds common courses in one click, each with a note on where to check the rule that applies to you.
2. **Track.** For each person and course Drillwren works out one state: *valid*, *expiring soon* (inside the warning window, 30 days by default), *expired*, *due* (a new starter inside the grace period), *overdue* or *waiting for a check*. The matrix shows every person against every course, filtered by site, position, manager or state.
3. **Warn.** An hourly check alerts the person's manager and the admins when a requirement starts expiring, lapses or becomes overdue, and emails the person once for each change with the next session for that course. It also sends session reminders the day before, and ends trials and cancelled plans on time.
4. **Book.** Sessions have a date, time, place, trainer and a number of seats. People are booked from the session page, from a person's page or straight from the dashboard. Two people booking the last seat at the same moment never both get it. Only people whose position needs the course can be booked.
5. **Renew.** After the session, whoever ran it ticks who came and a record is created for each of them, with the expiry worked out from the course. People who trained elsewhere upload a PDF or photo of their certificate. A manager or admin checks it against the course and dates, corrects the expiry if needed, and accepts it or sends it back with a note.
6. **Prove.** A person's training passport is a private 32-character link showing their accepted, in-date training. It can be replaced or turned off at any time. The audit CSV lists every requirement with its state. On Business, the printable audit report adds totals by course, open gaps and records on file in your brand color.

## Search visibility

The public pages target "training compliance tracker for employers" and "employee training tracking software" searches, plus the booking, pricing, reviews and comparison searches around them:

- [Home](http://localhost/wordpress-templates/Training-compliance-tracker-for-employers/): the product, with the animated training board, how it works, a sample matrix with a look-ahead slider, the course ticker and industries.
- [Pricing](http://localhost/wordpress-templates/Training-compliance-tracker-for-employers/pricing/): plans with a monthly and yearly toggle, a plan finder that picks a plan from headcount, sites and the features you need, a feature table and a billing FAQ.
- [Compare training compliance software](http://localhost/wordpress-templates/Training-compliance-tracker-for-employers/compare/): Drillwren against spreadsheets and binders, learning management systems and HR and payroll suites. Grouped by category, not named competitors.
- [Customer reviews](http://localhost/wordpress-templates/Training-compliance-tracker-for-employers/reviews/): filterable by industry and clearly labelled as samples.
- [Book a demo](http://localhost/wordpress-templates/Training-compliance-tracker-for-employers/book-a-demo/): a 30-minute walkthrough booked from open weekday times up to 21 days ahead. Each time can only be taken once. The booking page offers a calendar file to download.
- [Training compliance guides](http://localhost/wordpress-templates/Training-compliance-tracker-for-employers/guides/), three guides with a working tool each:
  - how to build a training matrix, with a matrix builder that saves in the browser and exports CSV
  - training renewal intervals, with an expiry date calculator
  - a training records audit checklist that remembers your progress and prints

Every page has its own title, meta description, Open Graph tags and canonical URL.

Structured data:

- Every page: Organization.
- Home and pricing: SoftwareApplication, with the three plans as offers.
- Pricing: FAQPage.
- Guides: Article and BreadcrumbList.
- Demo page: Service.

The app, passport pages, log-in and sign-up are marked noindex and left out of the sitemap. The sample reviews and sample workspace never appear in structured data.

## Install on another WordPress site

1. Use a fresh single-site WordPress install with PHP 8.1 or later. Then set these:
   - **Settings → Permalinks**: *Post name*.
   - **Settings → Reading**: *Your latest posts*.
   - **Settings → General → Timezone**: your city (the local copy uses Los Angeles). Expiry dates, warnings, session times and demo times all use this time zone.
2. Upload and activate **drillwren-core.zip** under **Plugins → Add Plugin → Upload Plugin**. This creates the pages `pricing`, `compare`, `reviews`, `book-a-demo`, `guides` (with three child guides), `login` and `signup`, and the private folder `wp-content/uploads/drillwren-private/`. The app lives at `/app/` and each passport at `/passport/<32-character code>/`.
3. Upload and activate **drillwren.zip** under **Appearance → Themes → Add Theme → Upload Theme**.
4. Optional, on a test site only: turn on *Discourage search engines* under **Settings → Reading**. Then go to **Drillwren → Overview → Sample data → Load sample data**. The four sample passwords are shown once on that screen. Remove the samples from the same screen before going live.
5. **Drillwren → Overview** lists every workspace with its plan, status, staff logins, people tracked, courses, share in date and how many requirements are overdue or expired, plus test-mode monthly recurring revenue and upcoming demo calls.

Certificates are kept in `wp-content/uploads/drillwren-private/` under random names. They are only served through PHP, after checking that the person can see that record. The folder's `.htaccess` blocks direct access on Apache. On nginx, add a rule that denies `/wp-content/uploads/drillwren-private/`. The 10 MB upload limit is lowered automatically to whatever PHP allows. The local copy raises PHP's limits in `.htaccess`.

## Connecting payments

Plan changes take effect immediately in test mode. Paid plans create an invoice marked *Paid (test mode)*, and no card is charged. A live integration must handle checkout, recurring payments, cancellation, verified webhooks and duplicate events with your provider. The plugin has these hooks for that:

```php
// 1. Send the owner to your provider's checkout instead of applying the change.
add_filter('drillwren_checkout_url', function ($url, $org, $plan, $cycle) {
    return my_provider_checkout_url($org, $plan, $cycle); // your code
}, 10, 4);

// 2. In the provider's webhook, once payment succeeds:
dw_change_plan($org, $plan, $cycle, true); // records a Paid invoice
```

`dw_charge($plan, $cycle)` returns the amount to charge. The `drillwren_plan_changed` action fires after every change.

## Local verification

Every PHP file passes `php -l` on PHP 8.2 and 8.5. **Scripted HTTP checks** were run against the local site:

- Every public page, and every app screen as each of the four sample roles, scanned for PHP warnings with debug logging on. The log stayed empty.
  - Managers get 403 on billing, the audit report and the export.
  - Employees get 403 on the matrix, people, courses, review queue, team, billing, report, export and other people's pages.
- A certificate run:
  - an employee's upload waits for a check
  - uploading for someone else, a wrong file type, and accepting your own upload are refused
  - a manager can't open or check someone outside their team
  - sending back without a note is refused
  - accepting with a corrected expiry works, and accepting twice is refused
  - a forged form token is refused
- Certificate files download for the person and the admin. They are refused to other employees, to logged-out visitors and through the private folder's URL.
- A session run:
  - two people booking the last seat at the same moment: exactly one wins
  - double booking, an employee booking someone else, and booking someone whose position doesn't need the course are refused
  - cancelling without a note is refused, and cancelling with a note frees the seats
  - taking attendance creates a record for each person who came
- Replacing a passport link retires the old one, and a wrong link returns 404.
- A manager can't change the plan. Downgrading to Starter with 24 people is refused with the reason. Moving to Business yearly works.
- An admin can't invite an owner, a manager can't invite anyone, and the only owner can't be removed.
- Renaming a site moves everyone on it. The audit CSV exports every requirement.
- Logged-out visits to `/app/` go to the log-in page and come back afterwards.

**Headless Chrome** loads every public page, app screen and the passport page at 1440 and 390 pixels wide. It checks for JavaScript errors and horizontal overflow, and exercises the mobile menu and app sidebar, the hero sequence, the pricing toggle and plan finder, the demo picker and the guide tools.

Test mail uses addresses ending in .invalid. Live email delivery and payments need setting up before launch.

## Adapting it and launching

- **Roles, plans and states:** `DW_ROLES`, `DW_PERMISSIONS`, `DW_PLANS`, `DW_TRIAL_DAYS` and `DW_STATES` at the top of [drillwren-core.php](wp-content/plugins/drillwren-core/drillwren-core.php). Each role is a list of permission keys, so adding one is a single line.
- **Defaults for new workspaces:** `DW_POSITIONS`, `DW_SITES`, `DW_CATEGORIES`, `DW_RENEWALS`, `DW_WARN_DAYS` and `DW_NEW_HIRE_DAYS` in the same file. The one-click course library is `DW_LIBRARY`.
- **Uploads:** `DW_UPLOAD_TYPES` and `DW_MAX_UPLOAD`.
- **Demo booking:** `DW_DEMO_DAYS`, `DW_DEMO_MINUTES` and `DW_DEMO_TIMES`.
- **Guides:** `DW_GUIDES` in [guides.php](wp-content/plugins/drillwren-core/guides.php). The guide text and tools are in the theme's `view-guides.php`.
- **Before public launch:**
  - Set up HTTPS, working email (reminders and invites are sent with `wp_mail`), backups that include the private uploads folder, and a real cron trigger for the hourly check.
  - Add log-in rate limiting and spam protection on sign-up and demo booking.
  - Have your terms and privacy policy reviewed by a lawyer. The renewal intervals in the course library are common practice, not legal advice; each course says where to check the rule.
  - Connect a payment provider and replace the sample reviews with real ones.
  - Keep `/app/` and `/passport/` out of full-page caching, and turn indexing back on.

[Asset credits](wp-content/themes/drillwren/CREDITS.md)
