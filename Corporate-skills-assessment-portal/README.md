# Skilvane

[Open the local learner dashboard](http://localhost/wordpress-templates/Corporate-skills-assessment-portal/) · [WordPress admin](http://localhost/wordpress-templates/Corporate-skills-assessment-portal/wp-admin/)

This WordPress installation uses the Skilvane theme, Skilvane Core plugin and local database `wp_skilvane`. The configuration file, database and login details stay outside version control.

## Install on a fresh site

1. Use WordPress with PHP 8.1 or newer. Set permalinks to Post name. Keep the default latest posts homepage. This is a dedicated portal theme.
2. In Plugins, upload and activate `skilvane-core.zip`. In Appearance, upload and activate `skilvane.zip`. You can also copy both folders directly from wp-content.
3. Save Permalinks once. Let WordPress generate rewrite rules for your own URL. The .htaccess here is specific to the local installation.
4. Keep the page slugs created by the plugin. Review the seven sample courses, five free and two Pro. The curriculum is introductory and intended for practice. Quizzes are self-paced and repeatable.
5. Configure a working admin email and mail delivery for password resets. The portal registration form accepts public learner registrations independent of the WordPress registration checkbox. Review sign-up, privacy and retention settings before launch. Exclude portal pages from shared page caching.

## Learners

Visitors see a sample dashboard for Alex. Preview activity is held in a signed browser cookie for up to 30 days. Each registered learner starts fresh. Accounts store completed lessons, quiz answers and best scores, bookmarks and weekly goals in WordPress user metadata. The counter resets on Monday in the site's timezone.

Complete all lessons and score at least 66% to print a certificate. These are in-house completion records. No external accreditation is implied.

## Instructors and admins

Assign the Instructor role in WordPress Users. Open Courses to add a title, summary, category, level and illustration. Complete every field of at least one lesson and one quiz question. Each question has three options and the correct answer is numbered 1 through 3. Save to publish changes. Empty or incomplete rows are omitted. Progress follows lesson and question positions, so publish a new course for major changes after learners have started.

Courses → Learner progress shows saved records for courses the current instructor can edit. Administrators can edit all courses. Demo requests are private entries under Demo requests. Staff confirm the preferred date directly using the supplied contact email. The form does not reserve a calendar slot or send mail.

## Payments

The sample Pro pass costs $29 USD once. Update both the pricing copy in pages.php and the amount checks in billing.php if changing this price. Editors and instructors have access for course review.

For hosted checkout, use HTTPS and configure the server environment. Add this line to private wp-config.php before WordPress loads.

```php
define('SKILVANE_STRIPE_KEY', getenv('SKILVANE_STRIPE_KEY') ?: '');
```

Test with a Stripe test key and a separate learner first. The site checks the Checkout Session with Stripe against the stored ID, account, amount, currency, payment status and mode. Test access stays separate from live access. Pricing has a manual recheck link for the latest session. WP-Cron also rechecks at five minutes, one hour, one day and three days. Configure a reliable cron runner before taking payments. Keep an eye on unconfirmed payments, handle refunds manually and remove the user's `_sv_paid` metadata when revoking a purchase. With no key configured the page offers a demo request.

## Design references

Course discovery drew on [Coursera](https://www.coursera.org/) and [Udemy](https://www.udemy.com/). [Codecademy](https://www.codecademy.com/) informed guided learning and [Khan Academy's mastery documentation](https://support.khanacademy.org/hc/en-us/articles/115002552631-What-are-Course-and-Unit-Mastery) informed progress feedback. Skilvane uses an original logo and locally hosted artwork. See the theme credits.
