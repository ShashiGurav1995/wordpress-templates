# Sopwren team knowledge base for operations

Sopwren is a WordPress theme and companion plugin for an operations team's knowledge base. It is built for small and mid-sized businesses whose procedures live in a binder, on laminated cards, in a shared drive or in one person's head today: restaurants and hotels, clinics and care homes, warehouses and logistics, property and facilities teams, shops and field services. Prices are in US dollars.

Procedures, checklists, policies and reference pages are written as a trigger, a short summary and numbered steps, with the dangerous steps marked as warnings. Each change goes to a reviewer before it replaces the current version, and earlier versions are kept. A document can be made required reading for everyone or for chosen people, who sign that they understood it and sign again when it changes. Each document has an owner and a review date, and anyone on the floor can flag a step that no longer matches the work. Each business is a workspace with owners, knowledge managers, editors and members, on a Starter, Team or Business plan.

[Open the local site](http://localhost/wordpress-templates/Team-knowledge-base-for-operations/) · [Log in to the app](http://localhost/wordpress-templates/Team-knowledge-base-for-operations/login/) · [WordPress admin](http://localhost/wordpress-templates/Team-knowledge-base-for-operations/wp-admin/admin.php?page=sopwren) · [Desktop screenshot](desktop.png) · [Mobile screenshot](mobile.png)

[Theme archive](sopwren.zip) · [Plugin archive](sopwren-core.zip)

## Local preview

Start WampServer's Apache and MySQL services. The database is `wp_sopwren` with the table prefix `sw_`. The credentials are in `%USERPROFILE%\sopwren-local-admin.txt`, outside the repository. The file holds the administrator login and the four sample workspace logins.

The sample workspace is *Larkspur Linen Service*, a fictional commercial laundry on the Business plan. It has five spaces, eight people and fifteen documents in every state:

| State | Documents |
|---|---|
| Current, required reading | Tunnel washer start-up checklist (version 4, 6 of 8 signed), chemical spill response, new driver first week (two named readers), driver end-of-day cash (version 3, people signing again) and breaks and meal periods (everyone signed) |
| Current | Damaged-goods claim (review due in 9 days), fire extinguisher monthly check (reviewed every month), forklift pre-shift inspection (flagged out of date by a member) and customer account codes (with a public share link) |
| Due for review | Lockout/tagout for flatwork ironers, past its review date |
| In review | Route-day truck loading (version 4 waiting for the owner, with the changes marked) and soiled linen sorting (a member's first version, waiting for the space lead) |
| Changes requested | Missed customer pickup, sent back with a note |
| Draft | Clearing an ironer jam |
| Archived | Holiday schedule 2026 |

Sample dates are relative to the day the sample data was loaded.

| Login | Person | Role |
|---|---|---|
| `demo_owner` | Dana Whitfield | Owner, and lead of Safety |
| `demo_manager` | Luis Ferreira | Knowledge manager, and lead of Delivery routes and Office & HR |
| `demo_editor` | Aisha Karim | Editor, and lead of Plant floor |
| `demo_member` | Tom Nguyen | Member |

Log in as `demo_owner` to review the truck loading changes and see the read reports. Log in as `demo_editor` to review the sorting procedure, or as `demo_member` to sign required reading and flag a step. Search indexing is turned off.

To try the whole flow from nothing:

1. Open **Start free** in a private window and create a workspace.
2. Start a procedure from a template, mark a warning step and send it for review.
3. Invite a teammate as an editor and approve it from their account.
4. Make it required reading for everyone, then sign it as another teammate.
5. Flag a step as out of date, start version 2, and see the changes marked for the reviewer.

| Path | What it is |
|---|---|
| [wp-content/themes/sopwren/](wp-content/themes/sopwren/) | Theme: the marketing pages and guides, the app screens, the public share page, design, motion, SEO metadata and structured data. |
| [wp-content/plugins/sopwren-core/](wp-content/plugins/sopwren-core/) | Plugin: workspaces, roles and permissions, spaces, documents with versions and review, read-and-sign, review dates, flags, share links, alerts and reminders, demo booking, plans and billing, CSV export, the wp-admin overview and sample data. |
| `sopwren.zip`, `sopwren-core.zip` | Installable copies of the theme and plugin. |

## Design references

Sopwren is an original name and mark: a slate tile holding a white sheet with three colored index tabs and an orange tick on its first line. The look borrows from the operations binder on a back-office shelf: each space is a colored divider tab, documents are white sheets, and warnings are printed in safety red. The palette is white, slate ink, burnt safety orange and a deep teal. Schibsted Grotesk is used for the interface and headings. Source Serif 4 is used for the documents themselves, so a procedure reads like a page rather than a form.

- [Zoho](https://www.zoho.com/): the workspace, its spaces and the role list with each role's permissions written out.
- [Freshworks](https://www.freshworks.com/): the knowledge base article layout, the library filters and search, and the free plan with paid tiers.
- [Asana](https://asana.com/): the dashboard of what is waiting for you, the review queue, and the activity timeline on each document.
- [monday.com](https://monday.com/): colored labels for state, the monthly and yearly price toggle, the plan finder and the industries tabs.

Motion is kept to a few moments:

- **The homepage hero.** A procedure card is edited as you watch: the old step is struck through and a new warning step types in, the card goes to review, Dana approves it, version 3 flips to version 4, six avatars tick as people sign, and the next review date appears. *Play again* replays it.
- **How it works.** The screen beside the five steps changes as each step reaches the middle of the window.
- **The steps tryer.** Steps slide in as you add them, and the warning toggle turns them red.
- **Price flip** when switching between monthly and yearly prices, and the plan finder's suggestion bumps when it changes.
- **In the app:** steps renumber as you move them, checklist ticks pop and strike the step through, confirmations and refusals appear as a toast, and the bell rings when there is something new.

Everything respects the browser's reduced-motion setting, which shows each final state at once. Without JavaScript the hero shows its final state.

## MVP feature map

| Requirement | Where it is |
|---|---|
| Sign-up and log-in | `/signup/` creates a user and a workspace in one step: name, work email, password, business name and team size. The form has a honeypot against bots and works whether or not WordPress's "Anyone can register" setting is on. `/login/` accepts an email or username and returns people to the app page they asked for. Members never see wp-admin or the admin bar. People opening a share link never need an account. |
| Organization and workspace | Each business is a workspace with its own team, spaces, documents, alerts, settings and plan. Every record is tagged with its workspace and every query is filtered by it, so one business can't open another's documents, even by guessing IDs. A new workspace starts with three spaces: Operations, Safety, and People & HR. |
| Role permissions | Owner, Knowledge manager, Editor and Member, each with a fixed set of permissions (see below). Owners and knowledge managers invite teammates by email with a role. An invite only works for the address it was sent to. The last owner can't be removed or demoted, a space lead must be able to review, and a document owner must be able to edit. |
| Dashboard | `/app/`: a setup checklist for new workspaces, what you have to read and review, how much of the library is inside its review date and how much required reading is signed, your documents that need attention, spaces, recently published versions and recent alerts. |
| Workflow CRUD | Documents: create from scratch or a template, edit, save as draft, send for review, pull back, approve and publish, ask for changes, discard, confirm still correct, sign, flag, resolve a flag, comment, copy, share, archive, restore and delete. Each action is recorded in the document's timeline. Spaces, teammates, invites and settings can be created, edited and removed. |
| The core workflow | A document from draft to signed and kept current. See *How a document moves* below. |
| Alerts | The bell and `/app/alerts/` list documents sent to you for review, approvals and returns, new versions to read, signatures completing, flags and their answers, review dates coming up and passed, comments, teammates joining and plan changes. Unread counts are kept per person. Reviewers get an email when a change is sent to them, and readers when a document needs their signature. |
| Subscription billing | Starter (free: 5 teammates, 50 documents in 3 spaces, review before publishing, the last 3 versions kept and outdated flags), Team ($49 a month, or $39 a month billed yearly: 25 teammates, unlimited documents and spaces, read-and-sign with reminders, review-date reminders, full version history and CSV export) and Business ($129 a month, or $103 a month billed yearly: 100 teammates, share links for temps and contractors, and your brand color on shared pages). The price is per workspace, not per seat. New workspaces get a 14-day Team trial. Limits are enforced on the server: teammates including pending invites, documents, spaces, read-and-sign, reminders, version history, export, share links and branding. Owners upgrade, downgrade, switch billing cycle, cancel at period end and resume in `/app/billing/`. A downgrade is refused if the team, documents or spaces wouldn't fit. Billing runs in test mode until a payment provider is connected (see *Connecting payments*). |

### Roles and permissions

| Permission | Owner | Knowledge manager | Editor | Member |
|---|---|---|---|---|
| Read published documents | ✓ | ✓ | ✓ | ✓ |
| Draft new documents and send them for review | ✓ | ✓ | ✓ | ✓ |
| Sign required reading and flag what's out of date | ✓ | ✓ | ✓ | ✓ |
| Edit any document and start new versions | ✓ | ✓ | ✓ | |
| Review other people's changes and publish them | ✓ | ✓ | ✓ | |
| See who has read and signed | ✓ | ✓ | ✓ | |
| Publish without a review, when the workspace allows it | ✓ | ✓ | | |
| Archive, restore and delete documents, and turn on share links | ✓ | ✓ | | |
| Make a document required reading | ✓ | ✓ | | |
| Create and change spaces | ✓ | ✓ | | |
| Invite teammates and change roles | ✓ | ✓ | | |
| Change workspace settings and export as CSV | ✓ | ✓ | | |
| Change plan and billing | ✓ | | | |

Permissions are checked on the server for every action, not only by hiding buttons. Nobody reviews their own change: it goes to the person they asked, the space lead, or the owners and knowledge managers. The only exception is a workspace with a single owner and no one else who can review.

### How a document moves

1. **Write.** Choose the space and the kind of document, then write the title, a one-line summary, when it applies and the steps. Each step is one action. Mark the ones that can hurt someone or break something as warnings, and move steps up and down. Four templates (an opening checklist, reporting an incident, a new starter's first day and equipment cleaning) give a starting point.
2. **Review.** Sending it for review notifies the reviewer. Members always send for review. Editors and above can publish directly only if the workspace has turned off *Review before publishing*. The reviewer sees exactly which steps were added, changed or removed against the current version, then approves it or asks for changes with a note. While a change is in review it is locked, and everyone keeps reading the current version.
3. **Publish.** The approved version replaces the current one. The version number goes up, the reviewer's name and the author's note about what changed are recorded, earlier versions stay readable (the last 3 on Starter), the review date is set from the document's interval, and open flags are closed.
4. **Read and sign.** A knowledge manager makes the document required reading for everyone or for chosen people. Each reader ticks that they read and understood it and signs. A new version can ask everyone to sign again. People who haven't signed are reminded up to twice, three days apart, and a knowledge manager can send a reminder once a day. The read report shows who signed which version and when, and exports as CSV for an inspector.
5. **Keep it current.** The owner is alerted 14 days before the review date and again when it passes. They either start a new version or confirm it is still correct, which sets the next date. Anyone can flag a step as out of date with a note, and the owner or an editor answers it.

An hourly check sends review-date and reading reminders, and ends trials and cancelled plans on time.

## Search visibility

The public pages target "team knowledge base for operations", "SOP software" and "standard operating procedure" searches, plus the booking, pricing, reviews and comparison searches around them:

- [Home](http://localhost/wordpress-templates/Team-knowledge-base-for-operations/): the product, with the animated procedure card, how it works, a steps tryer, features and industries.
- [Pricing](http://localhost/wordpress-templates/Team-knowledge-base-for-operations/pricing/): plans with a monthly and yearly toggle, a plan finder that picks a plan from team size, document count and the features you need, a feature table and a billing FAQ.
- [Compare knowledge base tools for operations](http://localhost/wordpress-templates/Team-knowledge-base-for-operations/compare/): Sopwren against binders and shared drives, general-purpose wikis and training platforms. Grouped by category, not named competitors.
- [Customer reviews](http://localhost/wordpress-templates/Team-knowledge-base-for-operations/reviews/): filterable by industry and clearly labelled as samples.
- [Book a demo](http://localhost/wordpress-templates/Team-knowledge-base-for-operations/book-a-demo/): a 25-minute walkthrough booked from open weekday times up to 21 days ahead. Each time can only be taken once. The booking page offers a calendar file to download.
- [Operations guides](http://localhost/wordpress-templates/Team-knowledge-base-for-operations/guides/), three guides with a working tool each:
  - how to write an SOP people follow, with an SOP builder you print or save as PDF
  - how often to review SOPs, with a review schedule planner that charts the reviews due each month and exports CSV
  - an employee onboarding checklist for operations teams, with a builder grouped by day

Every page has its own title, meta description, Open Graph tags and canonical URL.

Structured data:

- Every public page: Organization.
- Home and pricing: SoftwareApplication, with the three plans as offers.
- Pricing: FAQPage.
- Guides: Article and BreadcrumbList.
- Demo page: Service.

The app, share pages, log-in and sign-up are marked noindex and left out of the sitemap. The sample reviews and sample workspace never appear in structured data.

## Install on another WordPress site

1. Use a fresh single-site WordPress install with PHP 8.1 or later. Then set these:
   - **Settings → Permalinks**: *Post name*.
   - **Settings → Reading**: *Your latest posts*.
   - **Settings → General → Timezone**: your city (the local copy uses Los Angeles). Demo times, review dates and reminders use this time zone.
2. Upload and activate **sopwren-core.zip** under **Plugins → Add Plugin → Upload Plugin**. This creates the pages `pricing`, `compare`, `reviews`, `book-a-demo`, `guides` (with three child guides), `login` and `signup`. The app lives at `/app/` and each share link at `/d/<32-character code>/`.
3. Upload and activate **sopwren.zip** under **Appearance → Themes → Add Theme → Upload Theme**.
4. Optional, on a test site only: turn on *Discourage search engines* under **Settings → Reading**. Then go to **Sopwren → Overview → Sample data → Load sample data**. The four sample passwords are shown once on that screen. Remove the samples from the same screen before going live.
5. **Sopwren → Overview** lists every workspace with its plan, status, team size, documents, documents in review and due for review, test-mode monthly recurring revenue, and upcoming demo calls.

## Connecting payments

Plan changes take effect immediately in test mode. Paid plans create an invoice marked *Paid (test mode)*, and no card is charged. A live integration must handle checkout, recurring payments, cancellation, verified webhooks and duplicate events with your provider. The plugin has these hooks for that:

```php
// 1. Send the owner to your provider's checkout instead of applying the change.
add_filter('sopwren_checkout_url', function ($url, $org, $plan, $cycle) {
    return my_provider_checkout_url($org, $plan, $cycle); // your code
}, 10, 4);

// 2. In the provider's webhook, once payment succeeds:
sw_change_plan($org, $plan, $cycle, true); // records a Paid invoice
```

`sw_charge($plan, $cycle)` returns the amount to charge. The `sopwren_plan_changed` action fires after every change.

## Local verification

Every PHP file passes `php -l` on PHP 8.2 and 8.5. **Scripted HTTP checks** were run against the local site:

- Every public page, and every app screen and sample document as each of the four sample roles, scanned for PHP warnings. Editors and members get 403 on Billing. Members get 403 on drafts and first versions in review that aren't theirs, and on archived documents.
- A full document run:
  - a member writes a procedure with a warning step and sends it to the space lead
  - publishing without review, approving their own change and a forged form token are refused
  - asking for changes without a note is refused; the lead asks for changes, the member resends, editing while in review is refused, and the lead approves version 1
  - a knowledge manager sends version 2 as required reading for everyone, the lead approves it, and it appears on the member's reading list
  - signing without ticking the box is refused, the member signs once, and the read report CSV shows the signature
  - the member flags a step; the member can't resolve it, a knowledge manager does
  - a member can't archive, delete or share
- The owner confirms an overdue document is still correct, and its review date moves forward.
- A share link opens without an account, a replaced link stops working, and a turned-off link returns 404. A wrong link returns 404. Share links are refused on the Team trial.
- Members can't export, and knowledge managers get the register and read report as CSV.
- Downgrading the sample workspace to Starter is refused with the reason, and only the owner can change the plan.
- A new sign-up can't open, edit, sign, approve, flag, archive, search or export another workspace's documents.
- Two people booking the same demo time at once: exactly one wins, and the time leaves the picker.

**Headless Chrome** loads every public page, app screen and the share page at 1440 and 390 pixels wide. It checks for JavaScript errors and horizontal overflow, captures the hero sequence at each stage, and exercises the mobile menu and app sidebar, the checklist ticks, the pricing toggle and plan finder, and the demo picker. The sample data was reloaded after testing.

Test mail uses addresses ending in .invalid. Live email delivery, payments and video calls need setting up before launch.

## Adapting it and launching

- **Roles, plans and states:** `SW_ROLES`, `SW_PERMISSIONS`, `SW_PLANS`, `SW_TRIAL_DAYS` and `SW_STATES` at the top of [sopwren-core.php](wp-content/plugins/sopwren-core/sopwren-core.php). Each role is a list of permission keys, so adding one is a single line.
- **Defaults for new workspaces:** `SW_SPACES`, `SW_TYPES`, `SW_INTERVALS`, `SW_TABS` (the space colors) and `SW_TEMPLATES` in the same file.
- **Reminders:** `SW_DUE_SOON` (14 days before a review date) and `SW_NUDGE_DAYS` (3 days between reading reminders).
- **Demo booking:** `SW_DEMO_DAYS` and `SW_DEMO_TIMES`.
- **Guides:** `SW_GUIDES` in [guides.php](wp-content/plugins/sopwren-core/guides.php). The guide text and tools are in the theme's `view-guides.php`.
- **Before public launch:**
  - Set up HTTPS, working email (reviews and required reading are sent with `wp_mail`), backups, and a real cron trigger for the hourly check.
  - Add log-in rate limiting and spam protection on sign-up and demo booking.
  - Have your terms and privacy policy reviewed by a lawyer. Sopwren records who signed what; it isn't a legal or compliance guarantee.
  - Connect a payment provider and replace the sample reviews with real ones.
  - Keep `/app/` and `/d/` out of full-page caching, and turn indexing back on.

[Asset credits](wp-content/themes/sopwren/CREDITS.md)
