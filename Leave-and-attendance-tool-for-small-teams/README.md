# Daysprig leave and attendance tool for small teams

Daysprig is a WordPress theme and companion plugin for a small SaaS product: a leave and attendance tool for small teams. It is aimed at small and mid-sized businesses with 3 to 50 people, such as cafés, restaurants, salons, clinics, shops, workshops, agencies and nonprofits, that still track time off on a wall calendar and hours on paper. Prices are in US dollars.

People request time off from their phone. Daysprig counts the working days, skips weekends and holidays, and shows the balance left before they send it. The right approver gets an alert, sees whether the coverage rule would be broken, and approves or declines in one tap. The team calendar and every balance update themselves. The same people clock in and out from a phone or, on the top plan, a shared tablet kiosk with a four-digit PIN, and admins export the hours for payroll. Each business is a workspace with owners, admins, managers and members, on a Sprout, Team or Grove plan.

[Open the local site](http://localhost/wordpress-templates/Leave-and-attendance-tool-for-small-teams/) · [Log in to the app](http://localhost/wordpress-templates/Leave-and-attendance-tool-for-small-teams/login/) · [WordPress admin](http://localhost/wordpress-templates/Leave-and-attendance-tool-for-small-teams/wp-admin/admin.php?page=daysprig) · [Desktop screenshot](desktop.png) · [Mobile screenshot](mobile.png)

## Local preview

Start WampServer's Apache and MySQL services. The database is `wp_daysprig`. The administrator login, the four sample workspace logins with their kiosk PINs, and the sample kiosk link are in `%USERPROFILE%\daysprig-local-admin.txt`, outside the repository.

The sample workspace is *Bramble & Bean Café*, a fictional Portland café and bakery on the Grove plan with nine people in three teams (Front of house, Kitchen and Bakery). It has leave in every state, last year's vacation for carry-over, two weeks of timesheets with late starts and one missed clock-out, alerts and a test invoice. Its dates are set relative to the day it was loaded, so the dashboard always looks current. Log in as `demo_owner` to see everything, then as `demo_manager` or `demo_member` to see what each role can't do. Search indexing is turned off.

To try the whole flow from nothing, open **Start free** in a private window, create a workspace, request a day off, then invite a second person from **Team** and approve their request.

| Path | What it is |
|---|---|
| [wp-content/themes/daysprig/](wp-content/themes/daysprig/) | Theme: the marketing pages, the app screens, the kiosk, design, motion, SEO metadata and structured data. |
| [wp-content/plugins/daysprig-leave/](wp-content/plugins/daysprig-leave/) | Plugin: workspaces, roles and permissions, leave requests and balances, holidays, timesheets and the kiosk, alerts, plans and billing, demo booking, the wp-admin overview and sample data. |
| `daysprig.zip`, `daysprig-leave.zip` | Installable copies of the theme and plugin. |

## Design references

The name, the calendar-and-sprig mark, the copy and the artwork are original. The product borrows patterns from four SaaS sites:

- **Calendly:** booking without back-and-forth. The [book a demo](http://localhost/wordpress-templates/Leave-and-attendance-tool-for-small-teams/book-a-demo/) page is a day-then-time picker showing only open slots, and the leave request form works the same way: pick the days, see the result straight away.
- **Intercom:** messages that come to you. The bell shows an unread count and a feed of requests, decisions, late starts and missed clock-outs, each sent only to the people who need it, with confirmation toasts after every action. The hero animation plays a request arriving as a chat-style card.
- **QuickBooks (QuickBooks Time):** time tracking priced per person, clock in from a phone, a shared kiosk where staff clock in with a PIN, and timesheets exported for payroll.
- **HubSpot:** tiered plans with a free tier, a monthly or yearly switch that flips every price, a price calculator, a full comparison table and a billing FAQ.

## MVP feature map

| Requirement | Where it is |
|---|---|
| Sign-up and log-in | `/signup/` creates a user and a workspace in one step: name, email, password, business name and kind of business. The form has a honeypot against bots and works whether or not WordPress's "Anyone can register" setting is on. `/login/` logs in by email or username and returns people to the app page they asked for. Members never see wp-admin or the admin bar. |
| Organization and workspace | Each business is a workspace with its own people, teams, leave types, holidays, work week, requests, timesheets, alerts, settings and plan. Every record is tagged with its workspace and every query is filtered by it, so one business can't open another's requests, even by guessing IDs. New workspaces start with four leave types and this year's and next year's US federal holidays. |
| Role permissions | Owner, Admin, Manager and Member, each with a fixed set of permissions (see below). Owners and admins invite people by email with a role and a team. An invite only works for the address it was sent to. The last owner can't be removed or demoted. |
| Dashboard | `/app/`: a greeting with a clock-in card, a setup checklist for new workspaces, the person's balance rings, a live "today" board of who is working, late, finished, not in or on leave, who's off today and this week, requests waiting for this person's approval with one-tap approve, their upcoming leave, coming holidays and recent alerts. |
| Workflow CRUD | Leave requests: create, change while pending, approve, decline with a reason, cancel and delete, each recorded in the request's history. Leave types, holidays, timesheet entries, balance adjustments, teams, invites and members can be created, edited and removed. |
| The core workflow | A leave request from ask to approved to back at work. See *How a request moves* below. |
| Alerts | The bell and `/app/alerts/` list new and changed requests, decisions, cancellations, leave logged by a manager, late clock-ins, missed clock-outs, timesheet fixes, people joining and plan changes, with unread counts per person. Approvers get an email for each new request and people get an email when theirs is decided. |
| Subscription billing | Sprout (free, up to 5 people and 3 leave types), Team ($4 per person a month, or $3.20 billed yearly, up to 50 people) and Grove ($7 per person a month, or $5.60 billed yearly, up to 250 people, adds the kiosk and vacation carry-over). New workspaces get a 14-day Team trial. Limits are enforced: people including pending invites, leave types, manager permissions, CSV export, the kiosk and carry-over. Owners upgrade, downgrade, switch billing cycle, cancel at period end and resume in `/app/billing/`. A downgrade is refused if the team or the leave types wouldn't fit. Billing runs in test mode until a payment provider is connected (see *Connecting payments*). |

### Roles and permissions

| Permission | Owner | Admin | Manager | Member |
|---|---|---|---|---|
| Request leave, see the team calendar, clock in and out | ✓ | ✓ | ✓ | ✓ |
| Approve leave and see timesheets for their own team | ✓ | ✓ | ✓ (Team and Grove) | |
| Approve leave and see timesheets for everyone | ✓ | ✓ | | |
| Fix timesheet entries | ✓ | ✓ | | |
| Edit leave types, allowances, the work week and holidays | ✓ | ✓ | | |
| Invite people and change roles | ✓ | ✓ | | |
| Change workspace settings and the kiosk link | ✓ | ✓ | | |
| Export leave and timesheets as CSV | ✓ | ✓ | | |
| Change plan and billing | ✓ | | | |

Permissions are checked on the server for every action, not only by hiding buttons. Nobody approves their own leave unless no one else in the workspace could. On Sprout, managers act as members.

### How a request moves

1. **Ask.** Pick a leave type and the first and last day, or a morning or afternoon. As you type, the form counts the working days (only the workspace's work days, skipping holidays), shows the balance before and after, lists who else is off and warns if the coverage limit is already reached.
2. **Check.** The server checks the dates, overlaps with the person's other leave, the 60-day back-dating and 400-day forward limits, and the balance. Two requests for the same person are saved one at a time behind a lock, so two tabs can't spend the same days twice.
3. **Route.** Leave types that need approval go to *Pending* and the person's approvers get an alert and an email. Types that don't (sick leave, by default) are approved straight away and approvers are told. An approver can also log leave for someone who called in.
4. **Decide.** The approver sees the balance maths, who else is off each day and the history. If approving would break the coverage rule ("no more than 2 people off at once"), they must tick *Approve anyway*. Declining needs a short reason. A request can only be decided once.
5. **Back at work.** The person clocks in from the top bar or the kiosk. Starts after the start time plus grace are marked late and approvers are alerted. Clocking out and back in counts the gap as a break. Shifts nobody clocked out of close at the end time and both sides are alerted. Admins fix entries; the person is told and the change is logged.

Balances are never stored: each is worked out from the allowance, any adjustment, carry-over (Grove) and the approved and pending requests for that year, so it can't drift.

## Search visibility

The public pages target "leave and attendance tool for small teams" and the booking, pricing, reviews and comparison searches around it:

- [Home](http://localhost/wordpress-templates/Leave-and-attendance-tool-for-small-teams/): the product, with an animated approval in the hero.
- [Pricing](http://localhost/wordpress-templates/Leave-and-attendance-tool-for-small-teams/pricing/): plans, a price calculator, a feature table and a billing FAQ.
- [Compare leave and attendance tools](http://localhost/wordpress-templates/Leave-and-attendance-tool-for-small-teams/compare/): Daysprig against spreadsheets, payroll add-on time clocks and full HR suites, by category rather than by named competitor.
- [Customer reviews](http://localhost/wordpress-templates/Leave-and-attendance-tool-for-small-teams/reviews/): filterable by kind of business.
- [Book a demo](http://localhost/wordpress-templates/Leave-and-attendance-tool-for-small-teams/book-a-demo/): a 20-minute call booked from open slots. Each slot can only be taken once.
- [Leave and attendance guides](http://localhost/wordpress-templates/Leave-and-attendance-tool-for-small-teams/guides/): a PTO accrual calculator, a leave policy template builder that writes a policy you can copy, this year's and next year's US federal holidays with observed dates, and what attendance records to keep. Each guide cites its sources (BLS, the Department of Labor, 5 U.S.C. 6103, OPM and 29 CFR 516).

Every page has its own title, meta description, Open Graph tags and canonical URL. The home and pricing pages carry SoftwareApplication structured data with the three plans as per-person offers. Pricing adds FAQPage, guides carry Article and BreadcrumbList, and the demo page carries Service. The app, the kiosk, log-in and sign-up are marked noindex and left out of the sitemap. The sample reviews and the sample workspace never appear in structured data.

## Install on another WordPress site

1. Use a fresh single-site WordPress install with PHP 8.1 or later. Set **Settings → Permalinks** to *Post name*, **Settings → Reading** to *Your latest posts*, and **Settings → General → Timezone** to your city (the local copy uses Los Angeles). Leave dates, late starts and the kiosk clock all use this time zone.
2. Upload and activate **daysprig-leave.zip** under **Plugins → Add Plugin → Upload Plugin**. This creates the pages `pricing`, `compare`, `reviews`, `book-a-demo`, `guides` (with four child guides), `login` and `signup`. The app lives at `/app/` and each workspace's kiosk at `/kiosk/<32-character code>/`.
3. Upload and activate **daysprig.zip** under **Appearance → Themes → Add Theme → Upload Theme**.
4. Optional, on a test site only: turn on *Discourage search engines* under **Settings → Reading**, then go to **Daysprig → Overview → Sample data → Load sample data**. The four sample passwords and kiosk PINs are shown once on that screen. Remove the samples from the same screen before going live.
5. **Daysprig → Overview** lists every workspace with its plan, status, people, pending requests and who is clocked in now, test-mode monthly recurring revenue, and upcoming demo calls.

## Connecting payments

Plan changes run in test mode: they apply at once and record an invoice marked *Paid (test mode)*. To take real payments, a developer adds two things:

```php
// 1. Send the owner to your provider's checkout instead of applying the change.
add_filter('daysprig_checkout_url', function ($url, $org, $plan, $cycle) {
    return my_provider_checkout_url($org, $plan, $cycle); // your code
}, 10, 4);

// 2. In the provider's webhook, once payment succeeds:
ds_change_plan($org, $plan, $cycle, true); // records a Paid invoice
```

`ds_charge($plan, $cycle, $people)` returns the amount to charge for that many people, and the `daysprig_plan_changed` action fires after every change.

## Local verification

These flows were run end to end against the local copy with a scripted HTTP test that logs in as each role and posts the real forms (CHECKS checks, all passing):

1. Render every public page and guide, check titles, descriptions, canonical links, structured data, `noindex` on log-in, the sitemap and the 404 page. Check `/app/` sends logged-out visitors to log in.
2. Log in as the owner, admin, manager and member and open all 15 app screens and tabs for each, with no PHP warnings. Unknown app screens return 404.
3. As a member, check that changing policies, inviting people and exporting CSVs are refused; as an admin, that changing the plan is refused; as a manager, that editing timesheets is refused; and that a forged form without a valid nonce is refused.
4. Request two days of vacation as a member. Check an overlapping request, one larger than the balance and one that runs into a new year are refused. Check the member can't approve it, the manager sees it, declining without a reason is refused, approving works, a second decision is refused, and the member gets the alert.
5. Log leave for two teammates on one day, then check a third person's request that day is blocked by the coverage rule until *Approve anyway* is ticked.
6. Send two requests at the same moment that together exceed the balance, and check exactly one is saved.
7. Sign up a new business and check it can't open, decide or see another workspace's requests. Check short passwords and duplicate emails are refused.
8. Clock in, out and back in from a break.
9. Check a downgrade to Sprout is refused while the workspace has more leave types than Sprout allows, upgrade to Team yearly ($38.40 test invoice for one person), add a type, change the work week, add a holiday, and check a Monday-to-Friday request then counts 3 days. Export attendance and leave as CSV.
10. Invite a manager, check the invite fails for another address, join, check the role and workspace, and check the invite can't be used twice.
11. On the kiosk, check a wrong PIN is refused, the right PIN clocks the member in and greets them by name once, and an unknown kiosk link is 404.
12. Book a demo slot, check the same slot can't be booked again and the honeypot stops bots.
13. Save settings and a profile, check a weak PIN is refused, and mark alerts as read.

## Adapting it and launching

- **Kinds of business, leave types and holidays:** `DS_INDUSTRIES`, `DS_DEFAULT_TYPES`, `DS_TYPE_ICONS` and `DS_COLORS` in [daysprig-leave.php](wp-content/plugins/daysprig-leave/daysprig-leave.php). The federal holiday rules are in `ds_federal_holidays()`; for another country, replace that function and the holidays guide.
- **Plans and roles:** `DS_PLANS`, `DS_TRIAL_DAYS`, `DS_ROLES` and `DS_PERMISSIONS` at the top of the plugin. Each role is a list of permission keys, so adding one is a single line.
- **Guides:** `DS_GUIDES` and the pay periods for the accrual calculator are in [guides.php](wp-content/plugins/daysprig-leave/guides.php); the guide text is in the theme's `view-guides.php`.
- **Demo windows:** demo calls can be booked up to 21 days ahead (`DS_DEMO_DAYS`, `DS_DEMO_TIMES`).
- **Before public launch:** set up HTTPS, working email (requests, decisions and invites are sent with `wp_mail`), backups and a real cron trigger for the hourly sweep that closes forgotten shifts and ends trials. Add log-in rate limiting and spam protection on sign-up and demo booking. Publish terms and a privacy policy, check your state's rules on paid sick leave and vacation payout, connect a payment provider, replace the sample reviews with real ones, leave `/app/` and `/kiosk/` out of full-page caching, and turn indexing back on.

[Design notes, motion and asset credits](wp-content/themes/daysprig/CREDITS.md)
