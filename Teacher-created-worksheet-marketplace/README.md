# Chalkmoth

A WordPress theme and companion plugin for a teacher-created worksheet marketplace. Teachers publish units of interactive, printable worksheets. Learners, parents and other teachers buy units or a yearly Classroom Pass, hand in worksheets online, track their progress, review units and book paid sessions with the teacher who wrote them.

Open [the local site](http://localhost/wordpress-templates/Teacher-created-worksheet-marketplace/) or [WordPress administration](http://localhost/wordpress-templates/Teacher-created-worksheet-marketplace/wp-admin/). The local WampServer database is `wp_chalkmoth`. Passwords for the administrator, a sample teacher, learner and moderator are in `chalkmoth-local-admin.txt` in your user folder. They are not stored in the project. `wp-config.php` is excluded from git.

## What is included

| Area | Where | What it does |
| --- | --- | --- |
| Course catalogue | `/worksheets/`, `/subject/<subject>/`, `/grade/<band>/` | Units filtered by subject, grade, price and search, sorted by newest, rating or price. Filters are plain links and forms, so subject and grade pages are crawlable landing pages. |
| Unit page | `/units/<unit>/` | Worksheets in order, length, grade, teacher, free sample sheet, buy or start button, progress, reviews and the review form. |
| Lesson viewer | `/worksheet/<sheet>/` | Instructions and example, then choice, fill-in and written questions. Hand-in checks answers on the server and draws red-pen ticks and crosses. Print gives a paper copy with name, date and answer lines. |
| Learner progress | `/desk/` | Units with progress bars, next worksheet, teacher feedback on written answers, sessions with pay and cancel, Classroom Pass status. |
| Quizzes and assignments | In each worksheet | Choice and fill-in questions are marked at once. A worksheet is complete at 70% of checked answers. Written answers become assignments the teacher marks with a note and either "Good work" or "Try again". |
| Teacher tools | `/studio/` | Earnings and sales, to-do list, unit editor, worksheet editor with a live question preview, learner progress per unit, marking queue, session hours and price, public profile. |
| Booking | `/teachers/`, `/teacher/<name>/` | Teacher directory with ratings and prices. Each teacher page shows units, reviews and the next two weeks of 30-minute times. |
| Pricing | `/pricing/` | Free, single unit and Classroom Pass plans, a calculator comparing units with the pass, session prices and a payment FAQ (FAQPage structured data). |
| Comparison | `/compare/` | Teacher-made units vs free printable sites vs course platforms, plus a table for teachers choosing where to sell. |
| Reviews | `/reviews/` | All reviews with a rating distribution filter. |
| Selling | `/teach/` | Landing page for teachers and the application form. |
| Moderation | wp-admin → Review queue | Publish or return units sent for review, approve or decline teacher applications, hide reviews. Learner progress report under the same menu. |

## Install on a fresh site

1. Use PHP 8.1 or newer and WordPress 6.5 or newer. The local preview uses WordPress 7.2 with PHP 8.5 (Apache).
2. Install and activate `chalkmoth-market.zip` from Plugins → Add New → Upload. Then install and activate `chalkmoth.zip` from Appearance → Themes → Add New → Upload. You can copy the two folders from `wp-content` instead.
3. Choose Post name in Settings → Permalinks and save. The bundled `.htaccess` only fits this local subfolder. On another server, let WordPress write its own rules.
4. Activation creates the pages Worksheets, Teachers, Pricing, Compare, Reviews, Sell your worksheets, My desk, Teacher studio, Log in, Create an account and Checkout. Keep their slugs. The theme draws their content. Leave Settings → Reading on "Your latest posts", so the theme's home page shows.
5. The first activation also loads sample content: six fictional teachers, eight published units with 24 worksheets, one unit waiting in the review queue, one teacher application, 13 reviews, a learner with progress, a booked session and a written answer waiting for marking. Sample units carry the `_cm_sample` field and stay out of the sitemap and structured data. Delete the sample units and users (all `@example.com`) before launch. Deleting a unit removes its worksheets, reviews and submissions with it.
6. Before launch, set a real administrator email and set up mail delivery, so password resets work. Review the copy, prices, refund terms in the pricing FAQ, and the 80% teacher share. Don't cache pages for logged-in visitors, or the desk, studio, worksheet and checkout pages. They already send no-cache headers.

## Roles

* **Learner** (Subscriber): signs up at `/signup/`, uses the desk, hands in worksheets, reviews and books.
* **Teacher**: applies at `/teach/`. A moderator approves the application. Teachers build units in the studio. New units start as drafts and go to the review queue when sent. Teachers can edit their own published units and worksheets, but can't publish new units themselves.
* **Moderator**: works the review queue, can edit and publish any unit, and hides reviews. Moderators reach wp-admin. Teachers and learners are sent to the front end.
* **Administrator**: everything above, plus site settings.

Teachers write questions as plain text in the studio or in wp-admin:

```
? Which fraction sits halfway between 0 and 1?
* 1/4
+ 1/2
* 3/4

? How many quarters make one whole?
= 4|four

? Explain how you would find 5/6 on a number line.
~
```

`?` starts a question, `*` adds a choice, `+` adds the correct choice, `=` gives fill-in answers separated by `|` (case and extra spaces are ignored), and `~` asks for a written answer the teacher marks.

## Payments

One checkout page sells a unit, the Classroom Pass ($79, 12 months, no auto-renewal) or a held session. Teachers are credited 80% of each unit and session sale in their studio. Payouts to teachers are made by the site owner outside WordPress. Classroom Pass revenue is not split automatically.

* With no Stripe key, purchases are simulated, and only when `WP_ENVIRONMENT_TYPE` is `local` and the site runs on localhost or 127.0.0.1. On any other host, checkout says payments are not set up.
* To take payments, use HTTPS and add `define('CHALKMOTH_STRIPE_KEY', getenv('CHALKMOTH_STRIPE_KEY') ?: '');` to `wp-config.php`, with the secret key in the server environment. Start with a test key (`sk_test_...`). Simulated, test and live purchases are stored under separate keys, so test purchases never unlock content on a live site.
* In Stripe, send the `checkout.session.completed` event to `/wp-json/chalkmoth/v1/stripe`. The notification only triggers a check: the site fetches the Checkout Session from Stripe and confirms its ID, buyer, payment status, amount and currency before granting anything. The success page does the same check. Each order can be granted once, even if the webhook and the success page arrive together.
* Booking a session holds the time for 20 minutes while the learner pays. Each time can be claimed by one booking only, enforced in the database, so two people pressing Book together can't both get it. If a hold expires and someone else takes the time before a late payment arrives, the booking is marked for a refund in both dashboards.
* Learners can cancel confirmed sessions more than 24 hours ahead. Teachers can cancel any time. Refunds are made by hand in Stripe.
* The local build was tested with simulated payments only. No Stripe transaction was made. Run a test-mode purchase and check webhook delivery before taking real payments.

## SEO

Each page type has its own title and description: subject and grade pages, unit pages ("Fractions on a number line worksheets for Grades 3–5"), teacher pages, pricing, comparison and reviews. Structured data covers the site search box, units as `Course` with an `Offer` and rating, and the pricing FAQ. The sitemap lists units, subject and grade pages, and public pages. It leaves out user archives, worksheets, private pages and sample units. Paid worksheet pages, the desk, studio, account, checkout and filtered catalogue URLs are marked noindex. Free sample worksheets stay indexable.

## Design

Chalkmoth looks like a teacher's desk: graph-paper backgrounds, ruled worksheet covers with punched holes and a red margin, a chalkboard band for teachers, yellow-pencil buttons and red-pen marking. The mark is a moth whose wings are ruled worksheet pages and whose body is a pencil. Animations: the hero worksheet fans in and fills in the learner's name, then answers a tap with a red-pen circle, tick and score. The moth flies onto the sheet. Hand-in marks draw in one by one, scores and "Done!" stamps land, progress bars fill, and the pricing calculator bars slide. Motion is off for visitors who prefer reduced motion. Fonts, icons and art are served from the theme. See [asset credits](wp-content/themes/chalkmoth/CREDITS.md). The [desktop](desktop.png) and [mobile](mobile.png) previews show the home page.
