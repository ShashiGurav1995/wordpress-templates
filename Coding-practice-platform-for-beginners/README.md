# Loopmunk

A WordPress theme and companion plugin for short, guided coding practice. Open [the local site](http://localhost/wordpress-templates/Coding-practice-platform-for-beginners/) or [WordPress administration](http://localhost/wordpress-templates/Coding-practice-platform-for-beginners/wp-admin/). The local WampServer database is `wp_loopmunk`. WordPress configuration and passwords are excluded from the project files.

## Install on a fresh site

1. Use PHP 8.1 or newer and WordPress with pretty permalinks. The local preview uses WordPress 7.2 with PHP 8.5.
2. Install and activate `loopmunk-core.zip` from Plugins. Install and activate `loopmunk.zip` from Appearance → Themes. Alternatively, copy the matching folders from `wp-content` to their respective directories.
3. Choose Post name in Settings → Permalinks and save. The bundled `.htaccess` is specific to the local subdirectory. Let WordPress generate its own rules when installing elsewhere.
4. Use a fresh front page with the default latest-posts setting. Activation creates the courses, practice, pricing, progress, login, signup, instructors and checkout pages. Keep their slugs. The theme renders their content. The first activation also publishes six courses with 23 code exercises and six quizzes. Deactivating preserves the content.
5. Before launch, set a working administrator address and configure mail delivery for password resets. Review the sample price, site copy, registration policy and payment settings. The custom signup form allows public learner accounts independently of the WordPress registration checkbox. Avoid shared page caching for authenticated visitors, lesson and account pages, and requests carrying the lm_guest cookie.

## Learn and teach

Use [Practice](http://localhost/wordpress-templates/Coding-practice-platform-for-beginners/practice/) to try a lesson. Code questions check a missing term against accepted answers. They never execute arbitrary programs. Quizzes accept one selected option. The server records correct completions only. Repeat attempts cannot add duplicate credit. Guest progress is temporary for up to 24 hours after the last new completion. Signing up or logging in on the same browser transfers it to the account.

Administrators can edit all published material. Assign the Instructor role in Users to let an educator create their own courses, lessons and quizzes. Instructors only manage their own material. Publish the course first. In Lessons, select the course, set display order and minutes, and add instructions, a code example, feedback, a hint and the accepted answer. Use one `___` marker for a missing term. Use a vertical bar between accepted alternatives. A list of choices, one per line, makes a quiz. Answers are case sensitive after trimming. Use Courses → Learner progress for completion and quiz totals.

## Billing

The sample Free plan includes four starter courses. The $19 USD one-time Plus plan also unlocks Python Loops and CSS Layouts. The pricing page compares both plans. Pricing and Stripe amounts are in the theme's plans.php and the plugin's billing.php.

* With no key, simulated purchases only work on localhost or 127.0.0.1 when WP_ENVIRONMENT_TYPE is local. Preview access is isolated from paid accounts. On other hosts, an unconfigured checkout shows an unavailable message.
* For a hosted site, use HTTPS and provide the Stripe secret using the server environment. In the site's private wp-config.php before WordPress loads, add `define('LOOPMUNK_STRIPE_KEY', getenv('LOOPMUNK_STRIPE_KEY') ?: '');`. Start with a Stripe test key. Test grants are stored separately from live purchases.
* Register the site's `/wp-json/loopmunk/v1/checkout` URL for the Stripe event `checkout.session.completed`. The endpoint uses the notification only as a trigger. The handler fetches the saved Checkout Session from Stripe and checks its ID, owner, payment status, amount and currency before granting access. The success page uses the same verification. Run a hosted test checkout and verify webhook delivery before accepting real payments. Refunds and revocations require manual handling.
* The local build was checked with a simulated purchase and mocked Stripe responses. No live transaction was made.

## Design

The original Loopmunk chipmunk mark accompanies a pixel landscape and animated interactions. Motion follows the device's reduced-motion preference. The theme serves its art, fonts and icons locally. See [asset credits](wp-content/themes/loopmunk/CREDITS.md). The [desktop](desktop.png) and [mobile](mobile.png) previews show the first screen.
