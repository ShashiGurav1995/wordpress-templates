# Replyfern WhatsApp-first customer support inbox

Replyfern is a WordPress theme and companion plugin for a shared WhatsApp inbox. It is built for small and mid-sized businesses whose customers already message them on WhatsApp, and whose replies currently depend on one phone at the front desk: salons and spas, clinics and dental practices, shops, restaurants, tour operators and home services. Prices are in US dollars.

Customer messages land in inboxes such as Bookings or Orders, chosen by the words in the message. Each conversation has one owner, a ring showing how much of WhatsApp's 24-hour reply window is left, internal notes with @mentions, quick replies typed with `/`, and approved templates for after the window closes. A first-response target alerts the assignee and supervisors when a customer has waited too long. Resolving a conversation asks the customer for a 1 to 5 rating, and reports show response times and ratings by person. Each business is a workspace with owners, supervisors, agents and viewers, on a Starter, Growth or Scale plan.

[Open the local site](http://localhost/wordpress-templates/WhatsApp-first-customer-support-inbox/) · [Log in to the app](http://localhost/wordpress-templates/WhatsApp-first-customer-support-inbox/login/) · [WordPress admin](http://localhost/wordpress-templates/WhatsApp-first-customer-support-inbox/wp-admin/admin.php?page=replyfern) · [Desktop screenshot](desktop.png) · [Mobile screenshot](mobile.png)

[Theme archive](replyfern.zip) · [Plugin archive](replyfern-core.zip)

## Local preview

Start WampServer's Apache and MySQL services. The database is `wp_replyfern` with the table prefix `rf_`. The credentials are in `%USERPROFILE%\replyfern-local-admin.txt`, outside the repository. That file holds the administrator login and the five sample workspace logins.

The sample workspace is *Marigold Lane Salon & Spa*, a fictional salon in Austin on the Scale plan, billed yearly. It has three inboxes (Bookings, Products & orders, Questions), one test-mode number, eight quick replies, six templates and about thirty conversations in every state:

| State | Conversations |
|---|---|
| Unassigned | Ana asking for a Saturday slot, just arrived |
| Past the response target | Marcus, waiting longer than the 15-minute target |
| Window closing | Jade, under two hours left to reply freely |
| Window closed | Daniel, where only a template can be sent |
| Waiting on the customer | Emily, after a reply with *Send and wait* |
| Resolved and rated | Rosa (5), Tom (4) and Grace (2) |
| Opted out | Kevin, who replied STOP, so marketing templates are blocked |
| Other | a spam thread, Olivia at high priority with an @mention for Nadia, Hannah who got the away reply, Lucas assigned automatically, and Mei, started with a template |

Sixteen older conversations fill the reports. Sample dates are relative to the day the sample data was loaded.

| Login | Person | Role |
|---|---|---|
| `demo_owner` | Nadia Brooks | Owner |
| `demo_super` | Omar Haddad | Supervisor |
| `demo_agent` | Leah Park | Agent |
| `demo_agent2` | Sam Ortiz | Agent |
| `demo_viewer` | Priya Shah | Viewer |

Log in as `demo_agent` to take Ana's conversation and answer it with `/book`. Log in as `demo_super` to reassign Marcus and read the reports, or as `demo_viewer` to see a read-only inbox. Search indexing is turned off.

To try the whole flow from nothing:

1. Open **Start free** in a private window and create a workspace.
2. Under **Inboxes and numbers**, add your WhatsApp number. It stays in test mode until a provider is connected.
3. In the **Simulator**, send yourself "Hi, can I book Saturday?" as a customer.
4. Open it, type `/` and pick a quick reply, then send it with **Send and resolve**. Reply `5` from the simulator box beside the thread to record the rating.
5. Write a template, submit it, approve it in test mode, and send it to a customer whose window has closed.

| Path | What it is |
|---|---|
| [wp-content/themes/replyfern/](wp-content/themes/replyfern/) | Theme: the marketing pages and guides, the app screens, design, motion, SEO metadata and structured data. |
| [wp-content/plugins/replyfern-core/](wp-content/plugins/replyfern-core/) | Plugin: workspaces, roles and permissions, contacts, conversations, routing and assignment, the reply window, quick replies and templates, opt-outs, business hours, response targets, ratings, alerts, the webhook, demo booking, plans and billing, CSV export, the wp-admin overview and sample data. |
| `replyfern.zip`, `replyfern-core.zip` | Installable copies of the theme and plugin. |

## Design references

Replyfern is an original name and mark: an ink tile holding a white chat bubble with a green fern frond growing up and to the right, the way a reply goes out. A search for the name turned up no existing product. The palette avoids WhatsApp's own greens: ink `#1D1A33`, a cool white, violet `#5B3FD6` for actions, fern green for an open window and resolved conversations, amber for a closing window, and coral for a missed target. Bricolage Grotesque, set narrow, is used for headings, and Atkinson Hyperlegible for the interface, because agents read small text all day. The 24-hour ring is the one signature element and appears everywhere a conversation does.

- [Intercom](https://www.intercom.com/): the three-pane inbox (list, thread, details), assignment, internal notes shaded apart from replies, and `/` for saved replies.
- [Asana](https://asana.com/): the dashboard of what is waiting for you, the setup checklist and alerts for work handed to you.
- [monday.com](https://monday.com/): colored labels for inboxes and status, the monthly and yearly price toggle, the plan finder and the industries tabs.
- [Calendly](https://calendly.com/): the demo booking flow, with a day picker, open times and a calendar file once you're booked.

Motion is kept to a few moments:

- **The homepage hero.** A message from Ana arrives at the top of the inbox, is routed to Bookings, is assigned to Leah, she types `/book` and the quick reply menu opens, the reply goes out, Ana answers, and the conversation is resolved with a 5-star rating. *Play again* replays it.
- **How it works.** The card beside the five steps changes as each step reaches the middle of the window.
- **The window tryer.** Dragging the hours slider empties the ring, turns it amber after 22 hours, and swaps the reply box for templates after 24.
- **Prices** switch between monthly and yearly, and the plan finder's suggestion bumps when it changes.
- **In the app:** the `/` quick reply menu, composer tabs, confirmations and refusals as a toast, and the bell rings when there is something new.

Everything respects the browser's reduced-motion setting, which shows each final state at once. Without JavaScript the hero shows its final state and every form still works.

## MVP feature map

| Requirement | Where it is |
|---|---|
| Sign-up and log-in | `/signup/` creates a user and a workspace in one step: name, work email, password, business name and team size. The form has a honeypot against bots and works whether or not WordPress's "Anyone can register" setting is on. `/login/` accepts an email or username. Teammates never see wp-admin or the admin bar. |
| Organization and workspace | Each business is a workspace with its own team, numbers, inboxes, contacts, conversations, replies, templates, alerts, settings and plan. Every record is tagged with its workspace and every query is filtered by it, so one business can't open another's conversations, even by guessing IDs. A new workspace starts with Support and Sales inboxes, starter quick replies and Monday to Friday business hours. |
| Role permissions | Owner, Supervisor, Agent and Viewer, each with a fixed set of permissions (see below). A workspace can also limit agents to their own and unassigned conversations. Invites only work for the address they were sent to. |
| Dashboard | `/app/`: a setup checklist for new workspaces, counts of unassigned, yours, waiting and past-target conversations, who has waited longest, reply windows closing in the next 6 hours, the last 7 days' response times and ratings, and recent alerts. |
| Workflow CRUD | Conversations: receive, take, assign, move between inboxes, reply, send a template, note, set waiting or resolved, reopen, set priority and tags, mark as spam and delete. Contacts, quick replies, templates, inboxes, numbers, business hours, teammates, invites and settings can be created, edited and removed. |
| The core workflow | A customer message from arrival to a rated answer. See *How a conversation moves* below. |
| Alerts | The bell and `/app/alerts/` list new conversations, conversations assigned to you, customer replies, @mentions, missed response targets, closing reply windows, ratings, template decisions, teammates joining and plan changes. Unread counts are kept per person. @mentions are also emailed unless the person turns that off. Away teammates don't get new-conversation alerts. |
| Subscription billing | Starter (free: 3 teammates, 1 number, 2 inboxes, 15 quick replies and 3 templates), Growth ($39 a month, or $31 a month billed yearly: 10 teammates, 2 numbers, unlimited inboxes, replies and templates, response targets, business hours and away replies, ratings, reports and CSV export) and Scale ($99 a month, or $79 a month billed yearly: 30 teammates, 5 numbers, automatic assignment and the webhook). The price is per workspace, not per seat. New workspaces get a 14-day Growth trial. Limits are enforced on the server. Owners upgrade, downgrade, switch billing cycle, cancel at period end and resume in `/app/billing/`. A downgrade is refused if the team, numbers, inboxes, quick replies or templates wouldn't fit. Billing runs in test mode until a payment provider is connected (see *Connecting payments*). |

### Roles and permissions

| Permission | Owner | Supervisor | Agent | Viewer |
|---|---|---|---|---|
| Read conversations in the shared inbox | ✓ | ✓ | ✓ | ✓ |
| Add internal notes and @mention teammates | ✓ | ✓ | ✓ | ✓ |
| Reply to customers and send templates | ✓ | ✓ | ✓ | |
| Take unassigned conversations and change their status | ✓ | ✓ | ✓ | |
| Add and edit contacts | ✓ | ✓ | ✓ | |
| See reports on response times and ratings | ✓ | ✓ | | ✓ |
| Assign anyone's conversations and move them between inboxes | ✓ | ✓ | | |
| Block contacts, mark spam and delete conversations | ✓ | ✓ | | |
| Manage quick replies and message templates | ✓ | ✓ | | |
| Set up inboxes, numbers, routing and business hours | ✓ | ✓ | | |
| Invite teammates and change roles | ✓ | ✓ | | |
| Change workspace settings and export as CSV | ✓ | ✓ | | |
| Change plan and billing | ✓ | | | |

Permissions are checked on the server for every action, not only by hiding buttons. An agent can reply only in conversations that are theirs or unassigned. Replying to an unassigned conversation assigns it to you.

### How a conversation moves

1. **Arrive.** A message comes in from the webhook or the simulator. Replyfern finds or creates the contact and keeps one thread per customer and number, reopening it if it was resolved. The first inbox whose routing words appear in the message gets it, otherwise the number's inbox. On Scale, an inbox can assign it automatically to the available teammate with the fewest open conversations. Outside business hours the customer gets the away reply, at most once every 12 hours.
2. **Answer inside the window.** The ring counts down 24 hours from the customer's last message and turns amber in the last two. Type `/` for quick replies, with `{name}`, `{agent}` and `{business}` filled in. Free text is refused once the window has closed, and the reply box switches to approved templates. If the target passes without a reply, the assignee and supervisors are alerted. When a window is closing on a conversation that's waiting for you, the assignee is alerted.
3. **Hand over.** Assign it to someone else or move it to another inbox, and leave an internal note. @mentioning a teammate alerts them. The customer only ever sees replies.
4. **Wait or resolve.** *Send and wait* sets the conversation to waiting on the customer, and it closes itself after the workspace's chosen number of days. *Resolve* asks for a rating if the window is still open. A reply of 1 to 5 is recorded as the rating and doesn't reopen the conversation; anything else does.
5. **After the window.** Templates are written with `{{1}}`, `{{2}}` placeholders, checked for the rules WhatsApp applies, submitted, and approved or rejected. Marketing templates are never sent to a contact who replied STOP. START opts them back in. A new conversation can only be started with a template.

A check every 10 minutes sends target and window alerts, closes stale waiting conversations, and ends trials and cancelled plans on time.

## Search visibility

The public pages target "WhatsApp-first customer support inbox", "shared WhatsApp inbox" and "WhatsApp Business for teams" searches, plus the booking, pricing, reviews and comparison searches around them:

- [Home](http://localhost/wordpress-templates/WhatsApp-first-customer-support-inbox/): the product, with the animated inbox, how it works, the window tryer, features, industries, pricing and FAQ.
- [Pricing](http://localhost/wordpress-templates/WhatsApp-first-customer-support-inbox/pricing/): plans with a monthly and yearly toggle, a plan finder that picks a plan from team size, numbers and the features you need, a feature table and a billing FAQ.
- [Compare WhatsApp customer support tools](http://localhost/wordpress-templates/WhatsApp-first-customer-support-inbox/compare/): Replyfern against one shared phone with the WhatsApp Business app, email-first helpdesks and website chat widget tools. Grouped by category, not named competitors.
- [Customer reviews](http://localhost/wordpress-templates/WhatsApp-first-customer-support-inbox/reviews/): filterable by industry and clearly labelled as samples.
- [Book a demo](http://localhost/wordpress-templates/WhatsApp-first-customer-support-inbox/book-a-demo/): a 20-minute walkthrough booked from open weekday times up to 21 days ahead. Each time can only be taken once, and the confirmation offers a calendar file.
- [WhatsApp support guides](http://localhost/wordpress-templates/WhatsApp-first-customer-support-inbox/guides/), three guides with a working tool each:
  - the WhatsApp 24-hour customer service window, with a reply window calculator
  - WhatsApp quick replies with 24 examples, with a quick reply builder that previews and checks the message
  - WhatsApp response times and staffing, with a staffing planner

Every page has its own title, meta description, Open Graph tags and canonical URL.

Structured data:

- Every public page: Organization.
- Home and pricing: SoftwareApplication, with the three plans as offers.
- Pricing: FAQPage.
- Guides: Article and BreadcrumbList.
- Demo page: Service.

The app, log-in and sign-up are marked noindex and left out of the sitemap. The sample reviews and sample workspace never appear in structured data.

## Install on another WordPress site

1. Use a fresh single-site WordPress install with PHP 8.1 or later. Then set these:
   - **Settings → Permalinks**: *Post name*.
   - **Settings → Reading**: *Your latest posts*.
   - **Settings → General → Timezone**: your city (the local copy uses Chicago). Business hours, demo times and reports use this time zone.
2. Upload and activate **replyfern-core.zip** under **Plugins → Add Plugin → Upload Plugin**. This creates the pages `pricing`, `compare`, `reviews`, `book-a-demo`, `guides` (with three child guides), `login` and `signup`. The app lives at `/app/` and each workspace's webhook at `/rf-hook/<32-character token>/`.
3. Upload and activate **replyfern.zip** under **Appearance → Themes → Add Theme → Upload Theme**.
4. Optional, on a test site only: turn on *Discourage search engines* under **Settings → Reading**. Then go to **Replyfern → Overview → Sample data → Load sample data**. The five sample passwords are shown once on that screen. Remove the samples from the same screen before going live.
5. **Replyfern → Overview** lists every workspace with its plan, status, team size, numbers, open and unassigned conversations and contacts, and upcoming demo calls.

## Connecting WhatsApp

Replyfern doesn't talk to Meta directly. A WhatsApp provider, or your own bridge to the WhatsApp Business Platform, connects in three places:

```php
// 1. Incoming messages: POST JSON to the workspace's webhook (Scale plan), signed with its secret.
//    POST /rf-hook/<token>/
//    X-Replyfern-Signature: sha256=<HMAC-SHA256 of the raw body>
//    {"number":"+15125550142","from":"+15125550199","name":"Ana","text":"Are you open Saturday?"}

// 2. Outgoing messages: return "sent" (or a WP_Error) to deliver instead of recording in test mode.
add_filter('replyfern_send_message', function ($status, $org, $number, $to, $text, $extra) {
    return my_provider_send($number['phone'], $to, $text, $extra['tpl'] ?? null); // your code
}, 10, 6);

// 3. Templates: return true once submitted to the provider, then report the decision later.
add_filter('replyfern_submit_template', fn($r, $org, $template) => my_provider_submit($template), 10, 3);
rf_template_decided($org, $template_id, true, '');   // or false with the reason
```

The webhook answers 200 with the conversation ID, 202 for a blocked contact, 401 for a bad signature, 403 below Scale, 404 for an unknown token, 405 for anything but POST, 413 over 64 KB and 422 for an unknown business number. Numbers show *Test mode* until messages go out through the filter.

## Connecting payments

Plan changes take effect immediately in test mode. Paid plans create an invoice marked *Paid (test mode)*, and no card is charged. A live integration must handle checkout, recurring payments, cancellation, verified webhooks and duplicate events with your provider:

```php
// 1. Send the owner to your provider's checkout instead of applying the change.
add_filter('replyfern_checkout_url', function ($url, $org, $plan, $cycle) {
    return my_provider_checkout_url($org, $plan, $cycle); // your code
}, 10, 4);

// 2. In the provider's webhook, once payment succeeds:
rf_change_plan($org, $plan, $cycle, true); // records a Paid invoice
```

`rf_charge($plan, $cycle)` returns the amount to charge. The `replyfern_plan_changed` action fires after every change.

## Local verification

These checks were run against the local copy with two scripted HTTP tests that log in and post the real forms, plus a headless Chrome pass.

**Roles and screens (all passing).** Every app screen was opened as each of the five sample people (owner, supervisor, two agents, viewer), along with every conversation and contact they can see. Each page was checked for PHP errors and missing icons. Agents get 403 on reports, the simulator and billing. The viewer gets 403 on new conversation, the simulator and billing, and has no reply box. CSV export works for the owner and supervisor and returns 403 for everyone else. Logged-out visitors to `/app/` are sent to log in.

**The core workflow (47 checks, all passing):**

1. Sign up a new workspace and check that the setup checklist appears. Add a WhatsApp number and a second one on the Growth trial. Check that a third is refused.
2. Send a customer message through the simulator. Check that the thread shows it with an open 24-hour window, then reply and check that replying assigns the conversation to the sender. Add a note. Resolve the conversation and check that a rating request goes out. Check that a reply of "5" records the rating without reopening the conversation, and that a new question does reopen it.
3. Move the window past 24 hours. Check that the free-text panel is gone and a forced free-text reply is refused. Check that a template that starts with a placeholder is refused. Save, submit and approve a template. Check that an empty placeholder is refused, then send the template.
4. Send STOP. Check that the contact is opted out and that marketing templates to them are refused.
5. Check that another workspace's conversation returns 404 and posting into it is refused. Check that an agent can leave a note, but not reply, in a teammate's conversation. Check that the viewer can leave notes but can't reply or change the plan, even with a hand-built request.
6. Check that downgrading to Starter is refused while two numbers exist. Remove one, then check that the downgrade goes through, reports lock on Starter, and switching to Scale works.
7. Webhook: a bad or missing signature returns 401, and a signed message returns 200 and lands in the inbox. An unknown business number returns 422, an unknown token 404, and a GET 405.
8. Book the same demo slot from two sessions at once. Check that exactly one booking wins and the other visitor is asked to pick another time.
9. Check that a failed form never shows a success message beside its error.

**Browser pass.** Every public page and the main app screens were loaded in headless Chrome at 1440 px and 390 px. No page had script errors or sideways overflow, and the mobile menu and app sidebar both open. The pricing finder, review filter, demo scheduler, window calculator, quick reply builder and staffing planner each gave the expected result.

PHP files lint clean on PHP 8.2 and 8.5, and the sample data was reloaded after testing.

## Adapting it and launching

- **Roles, plans and states:** `RF_ROLES`, `RF_PERMISSIONS`, `RF_PLANS`, `RF_TRIAL_DAYS`, `RF_STATUSES` and `RF_PRIORITIES` at the top of [replyfern-core.php](wp-content/plugins/replyfern-core/replyfern-core.php). Each role is a list of permission keys, so adding one is a single line.
- **The window and targets:** `RF_WINDOW_HOURS` (24), `RF_WINDOW_WARN` (the 2-hour amber warning), `RF_SLA_TARGETS` and `RF_PENDING_DAYS`.
- **Defaults for new workspaces:** `RF_INBOXES`, `RF_COLORS`, `RF_STARTER_REPLIES` and `RF_TEMPLATE_CATS` in the same file.
- **Demo booking:** `RF_DEMO_DAYS` and `RF_DEMO_TIMES`.
- **Guides:** `RF_GUIDES` in [guides.php](wp-content/plugins/replyfern-core/guides.php). The guide text and tools are in the theme's `view-guides.php`.
- **Before public launch:**
  - Set up HTTPS, working email (mentions, invites and demo confirmations are sent with `wp_mail`), backups, and a real cron trigger for the 10-minute check.
  - Add log-in rate limiting and spam protection on sign-up and demo booking.
  - Have your terms and privacy policy reviewed by a lawyer. Conversations hold customers' personal data; check what your jurisdiction requires for keeping and deleting it, and follow WhatsApp's Business and Commerce policies.
  - Connect a WhatsApp provider and a payment provider, and replace the sample reviews with real ones.
  - Keep `/app/` and `/rf-hook/` out of full-page caching, and turn indexing back on.

Replyfern isn't affiliated with or endorsed by WhatsApp or Meta. WhatsApp is a trademark of WhatsApp LLC.

[Asset credits](wp-content/themes/replyfern/CREDITS.md)
