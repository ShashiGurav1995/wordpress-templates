# Vouchfold vendor onboarding and document portal

Vouchfold is a WordPress theme and companion plugin for onboarding vendors. It is built for small and mid-sized businesses that collect W-9s, insurance certificates, licenses and bank details by email today: restaurants, builders and property managers, clinics, manufacturers, shops, agencies and nonprofits. Prices are in US dollars.

A team member invites a vendor with a ready-made checklist. The vendor gets a private link to a portal, with no account or password. There they enter company and payment details, upload each document, sign the NDA or code of conduct, book a kickoff call and send everything for review. The team checks each document, sets its expiry date and approves the vendor. Vouchfold then watches expiry dates, reminds vendors before a certificate runs out and exports approved vendors for accounting software. Each business is a workspace with owners, admins, reviewers and requesters, on a Starter, Growth or Scale plan.

[Open the local site](http://localhost/wordpress-templates/Vendor-onboarding-and-document-portal/) · [Log in to the app](http://localhost/wordpress-templates/Vendor-onboarding-and-document-portal/login/) · [WordPress admin](http://localhost/wordpress-templates/Vendor-onboarding-and-document-portal/wp-admin/admin.php?page=vouchfold) · [Desktop screenshot](desktop.png) · [Mobile screenshot](mobile.png)

[Theme archive](vouchfold.zip) · [Plugin archive](vouchfold-portal.zip)

## Local preview

Start WampServer's Apache and MySQL services. The database is `wp_vouchfold`. The credentials are in `%USERPROFILE%\vouchfold-local-admin.txt`, outside the repository. The file holds the administrator login, the four sample workspace logins and two sample vendor portal links.

The sample workspace is *Juniper & Rye Restaurant Group*, a fictional Denver restaurant group on the Growth plan. It has twelve vendors at every stage:

| Stage | Vendors |
|---|---|
| Approved | 5: produce, linen, seafood, a farm and a bookkeeper |
| In review | 2 |
| In progress | 2 |
| Invited | 1, not opened yet |
| Changes requested | 1 |
| Rejected | 1 |

It also has documents to review, certificates about to expire, booked kickoff calls, alerts and a test invoice. Sample dates are relative to the day the sample data was loaded.

Log in as `demo_owner` to see everything. Then log in as `demo_reviewer` or `demo_requester` to see what each role can't do. Open the *Bluebird Coffee Roasters* portal link to see the vendor's side halfway through. Search indexing is turned off.

To try the whole flow from nothing:

1. Open **Start free** in a private window and create a workspace.
2. Invite a vendor and open the portal link shown on the vendor's page in another browser.
3. Fill the portal in and send it for review.
4. Approve the documents and the vendor from the app.

| Path | What it is |
|---|---|
| [wp-content/themes/vouchfold/](wp-content/themes/vouchfold/) | Theme: the marketing pages and guides, the app screens, the vendor portal, design, motion, SEO metadata and structured data. |
| [wp-content/plugins/vouchfold-portal/](wp-content/plugins/vouchfold-portal/) | Plugin: workspaces, roles and permissions, vendors, checklists, documents, e-signatures, kickoff and demo booking, alerts and reminders, plans and billing, private file storage, CSV export, the wp-admin overview and sample data. |
| `vouchfold.zip`, `vouchfold-portal.zip` | Installable copies of the theme and plugin. |

## Design references

Vouchfold is an original name and mark: a document with a folded corner and a wax seal. The homepage hero shows a vendor packet filling in, getting signed and being stamped approved.

- [Calendly](https://calendly.com/): the two-step day-then-time picker vendors use to book a kickoff call, and visitors use to book a demo.
- [QuickBooks](https://quickbooks.intuit.com/): the vendor record fields, W-9 and 1099 tracking, payment terms, bank details and the vendor CSV export for accounting software.
- [HubSpot](https://www.hubspot.com/): the free Starter plan, the monthly and yearly price toggle, the plan comparison table and the pricing FAQ.
- [Zoho](https://www.zoho.com/): the form-style portal, in-portal e-signatures and the approval steps.

## MVP feature map

| Requirement | Where it is |
|---|---|
| Sign-up and log-in | `/signup/` creates a user and a workspace in one step: name, work email, password, business name and industry. The form has a honeypot against bots and works whether or not WordPress's "Anyone can register" setting is on. `/login/` accepts an email or username and returns people to the app page they asked for. Members never see wp-admin or the admin bar. Vendors never need an account. |
| Organization and workspace | Each business is a workspace with its own team, vendors, checklists, documents, alerts, settings and plan. Every record is tagged with its workspace and every query is filtered by it, so one business can't open another's vendors or files, even by guessing IDs. A new workspace gets three ready-made checklists chosen by its industry. |
| Role permissions | Owner, Admin, Reviewer and Requester, each with a fixed set of permissions (see below). Owners and admins invite teammates by email with a role. An invite only works for the address it was sent to. The last owner can't be removed or demoted. |
| Dashboard | `/app/`: a setup checklist for new workspaces, counts of open, in-review and approved vendors and expiring documents, plan usage, a "waiting on you" list, a pipeline board by stage, documents expiring soon, upcoming kickoff calls, overdue vendors and recent activity. |
| Workflow CRUD | Vendors: invite, edit details, add or remove checklist items, resend or replace the portal link, add notes, approve, request changes, reject, reopen, archive, restore and delete. Each action is recorded in the vendor's timeline. Checklists, documents, teammates, invites and settings can be created, edited and removed. |
| The core workflow | A vendor from invited to approved. See *How a vendor moves* below. |
| Alerts | The bell and `/app/alerts/` list each portal opened, document uploaded, vendor sent for review, approval, rejection, document expiring or expired, overdue vendor, booked kickoff call, teammate joining and plan change. Unread counts are kept per person. Reviewers get an email when a vendor is ready. Vendors get an email when changes are requested or they are approved. |
| Subscription billing | Starter (free, up to 15 vendors, 2 teammates and 1 checklist), Growth ($49 a month, or $39 a month billed yearly, up to 200 vendors and 10 teammates) and Scale ($129 a month, or $103 a month billed yearly, unlimited vendors, 40 teammates, your brand color and welcome note in the portal). Growth and Scale add unlimited checklists, automatic expiry and follow-up reminders, kickoff calls and CSV export. New workspaces get a 14-day Growth trial. Limits are enforced on the server: vendors, teammates including pending invites, checklists, reminders, kickoff booking, export and branding. Owners upgrade, downgrade, switch billing cycle, cancel at period end and resume in `/app/billing/`. A downgrade is refused if the vendors, team or checklists wouldn't fit. Billing runs in test mode until a payment provider is connected (see *Connecting payments*). |

### Roles and permissions

| Permission | Owner | Admin | Reviewer | Requester |
|---|---|---|---|---|
| Invite vendors and send reminders | ✓ | ✓ | ✓ | ✓ |
| See the vendors they invited | ✓ | ✓ | ✓ | ✓ |
| See every vendor and document | ✓ | ✓ | ✓ | |
| Edit any vendor's details and payment terms | ✓ | ✓ | ✓ | |
| Approve or reject documents | ✓ | ✓ | ✓ | |
| Approve, reject or reopen vendors | ✓ | ✓ | ✓ | |
| Archive and delete vendors | ✓ | ✓ | | |
| Edit onboarding checklists | ✓ | ✓ | | |
| Invite teammates and change roles | ✓ | ✓ | | |
| Change workspace and portal settings | ✓ | ✓ | | |
| Export vendors and documents | ✓ | ✓ | | |
| Change plan and billing | ✓ | | | |

Permissions are checked on the server for every action, not only by hiding buttons. Two-person rule: whoever invited a vendor can't also approve it, unless nobody else in the workspace can approve. This stops one person from adding and paying a vendor alone.

### How a vendor moves

1. **Invite.** Choose a checklist, enter the company, the contact's name and email, a due date and an optional message. Payment terms and 1099 tracking are optional. A live preview shows the email the vendor will get. The vendor's private 32-character link is shown on their page to copy, so it works even before email is set up.
2. **Fill in.** The vendor opens the portal, with no password. They enter their legal name, business type and taxpayer ID, address, remittance email and bank details. Only the last four digits of the tax ID and account number are stored. The routing number's check digit is verified as they type. The account number is entered twice.
3. **Upload and sign.** Each checklist item has its own drop zone, which accepts PDF, JPG, PNG, Word and Excel files up to 10 MB. Files are checked by their contents, not just their name, and are limited to 30 uploads an hour per vendor. Items that expire, such as insurance, ask for the expiry date. Agreements are signed in the portal by typing a full name and title. The signature records the name, title, time, IP address and a fingerprint (SHA-256) of the agreement text.
4. **Book and send.** On Growth and Scale the vendor books a kickoff call from the times the workspace offers. Each time can only be taken once, even when two vendors click at the same moment. They send everything for review once every required item is in. Their details then lock.
5. **Review and approve.** Reviewers open each file, confirm or correct its expiry date, and approve it or reject it with a note the vendor sees. When every document is approved, an approver approves the vendor. A wax seal stamps the screen, the vendor is told, and they appear in the approved export. *Request changes* reopens the portal with a note. Reject closes it.

After approval, an hourly check keeps vendors current:

- Expired documents are marked expired, and vendors are reminded before expiry (30 days by default).
- Vendors who haven't finished are nudged every 4 days, up to 3 times, and marked overdue after their due date.
- Trials and cancelled plans end on time.

## Search visibility

The public pages target "vendor onboarding" and "vendor document portal" searches, plus the booking, pricing, reviews and comparison searches around them:

- [Home](http://localhost/wordpress-templates/Vendor-onboarding-and-document-portal/): the product, with the animated vendor packet, how it works and the features.
- [Pricing](http://localhost/wordpress-templates/Vendor-onboarding-and-document-portal/pricing/): plans with a monthly/yearly toggle, a calculator that picks a plan from vendors and teammates, a feature table and a billing FAQ.
- [Compare vendor onboarding tools](http://localhost/wordpress-templates/Vendor-onboarding-and-document-portal/compare/): Vouchfold against email and spreadsheets, form builders with e-signature, accounting software vendor lists and enterprise supplier management suites. Grouped by category, not named competitors, with a guide to switching.
- [Customer reviews](http://localhost/wordpress-templates/Vendor-onboarding-and-document-portal/reviews/): filterable by industry and clearly labelled as samples.
- [Book a demo](http://localhost/wordpress-templates/Vendor-onboarding-and-document-portal/book-a-demo/): a 25-minute walkthrough booked from open weekday slots up to 21 days ahead. Each slot can only be taken once. The host sends the meeting link separately using the contact details in the WordPress overview.
- [Vendor onboarding guides](http://localhost/wordpress-templates/Vendor-onboarding-and-document-portal/guides/), four guides with a working tool each:
  - a vendor onboarding checklist builder
  - a W-9 and 1099-NEC guide that says whether a vendor needs a 1099 for 2025 or 2026 payments ($600 or $2,000 threshold)
  - a certificate of insurance guide that plans the renewal reminders from an expiry date
  - a vendor onboarding email writer

  Each guide cites its sources (IRS, ACORD, NAIC and the FBI).

Every page has its own title, meta description, Open Graph tags and canonical URL.

Structured data:

- Home and pricing: SoftwareApplication, with the three plans as offers.
- Pricing: FAQPage.
- Guides: Article and BreadcrumbList.
- Demo page: Service.

The app, the vendor portal, log-in and sign-up are marked noindex and left out of the sitemap. The sample reviews and sample workspace never appear in structured data.

## Install on another WordPress site

1. Use a fresh single-site WordPress install with PHP 8.1 or later. Then set these:
   - **Settings → Permalinks**: *Post name*.
   - **Settings → Reading**: *Your latest posts*.
   - **Settings → General → Timezone**: your city (the local copy uses Denver). Kickoff and demo times, due dates and expiry reminders all use this time zone.
2. Upload and activate **vouchfold-portal.zip** under **Plugins → Add Plugin → Upload Plugin**. This creates the pages `pricing`, `compare`, `reviews`, `book-a-demo`, `guides` (with four child guides), `login` and `signup`, and the private folder `wp-content/uploads/vouchfold-private/`. The app lives at `/app/` and each vendor's portal at `/portal/<32-character code>/`.
3. Upload and activate **vouchfold.zip** under **Appearance → Themes → Add Theme → Upload Theme**.
4. Optional, on a test site only: turn on *Discourage search engines* under **Settings → Reading**. Then go to **Vouchfold → Overview → Sample data → Load sample data**. The four sample passwords and two portal links are shown once on that screen. Remove the samples from the same screen before going live.
5. **Vouchfold → Overview** lists every workspace with its plan, status, vendors and documents waiting for review, test-mode monthly recurring revenue, and upcoming demo calls.

Uploaded documents are kept in `wp-content/uploads/vouchfold-private/` under random names. They are only served through PHP, after checking the vendor's link or the teammate's workspace. The folder's `.htaccess` blocks direct access on Apache. On nginx, add a rule that denies `/wp-content/uploads/vouchfold-private/`. The 10 MB upload limit is lowered automatically to whatever PHP allows. The local copy raises PHP's limits in `.htaccess`.

## Connecting payments

Plan changes take effect immediately in test mode. Paid plans create an invoice marked *Paid (test mode)*, and no card is charged. A live integration must handle checkout, recurring payments, cancellation, verified webhooks and duplicate events with your provider. The plugin has these hooks for that:

```php
// 1. Send the owner to your provider's checkout instead of applying the change.
add_filter('vouchfold_checkout_url', function ($url, $org, $plan, $cycle) {
    return my_provider_checkout_url($org, $plan, $cycle); // your code
}, 10, 4);

// 2. In the provider's webhook, once payment succeeds:
vf_change_plan($org, $plan, $cycle, true); // records a Paid invoice
```

`vf_charge($plan, $cycle)` returns the amount to charge. The `vouchfold_plan_changed` action fires after every change.

## Local verification

**Scripted HTTP checks** run against the local site:

- Every app screen as each of the four sample roles, including which screens and buttons each role gets. The pages are also scanned for PHP warnings and missing icons.
- A full run from sign-up to approval:
  - invite, then the portal profile with a bad routing number and mismatched account numbers
  - a disguised file rejected, uploads and signatures
  - two vendors booking the same kickoff time at once (exactly one wins), then submit and lock
  - review and approval
- Access checks:
  - file downloads from the right and wrong links, and the private folder blocked
  - the two-person rule after a second approver joins
  - another workspace's vendor, file and forged form posts blocked, and posts without a valid form token ignored
- Plan limits: the Starter downgrade, the seat and vendor caps, no export or kickoff on Starter, then yearly upgrade, cancel and resume.
- Demo booking.

**Headless Chrome** loads every public page, app screen and portal page at desktop and phone widths. It checks for JavaScript errors and horizontal overflow, and exercises the mobile menu, pricing toggle and calculator, review filter, demo picker, 1099 tool, invite preview, app sidebar and routing check.

Test mail uses addresses ending in .invalid. Live email delivery, payments and video calls need setting up before launch.

## Adapting it and launching

- **Industries, document types and checklists:** `VF_INDUSTRIES`, `VF_DOC_TYPES`, `VF_AGREEMENTS`, `VF_PACKETS` and `VF_INDUSTRY_PACKETS` at the top of [vouchfold-portal.php](wp-content/plugins/vouchfold-portal/vouchfold-portal.php). Workspaces can also add their own checklist items.
- **Plans and roles:** `VF_PLANS`, `VF_TRIAL_DAYS`, `VF_ROLES` and `VF_PERMISSIONS` in the same file. Each role is a list of permission keys, so adding one is a single line.
- **Booking windows:** kickoff calls up to 14 days ahead (`VF_KICK_DAYS`, `VF_KICK_TIMES`; each workspace picks its own days and times in Settings) and demos up to 21 days ahead (`VF_DEMO_DAYS`, `VF_DEMO_TIMES`).
- **Guides:** `VF_GUIDES` and `VF_GUIDE_SOURCES` in [guides.php](wp-content/plugins/vouchfold-portal/guides.php). The guide text and tools are in the theme's `view-guides.php`. The 1099-NEC threshold is indexed for inflation after 2026, so update the guide each year.
- **Before public launch:**
  - Set up HTTPS, working email (invites, reminders and decisions are sent with `wp_mail`), backups that include the private uploads folder, and a real cron trigger for the hourly reminder check.
  - Add log-in rate limiting and spam protection on sign-up and demo booking.
  - Have your terms, privacy policy and the NDA and code of conduct texts reviewed by a lawyer.
  - Connect a payment provider and replace the sample reviews with real ones.
  - Keep `/app/` and `/portal/` out of full-page caching, and turn indexing back on.

[Design notes, motion and asset credits](wp-content/themes/vouchfold/CREDITS.md)
