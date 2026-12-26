# Fabletwig Reading Club

[Local site](http://localhost/wordpress-templates/Kids-reading-challenge-platform/) · [WordPress administration](http://localhost/wordpress-templates/Kids-reading-challenge-platform/wp-admin/) · [Story Library](http://localhost/wordpress-templates/Kids-reading-challenge-platform/library/)

Fabletwig includes nine illustrated reading courses, 18 chapters and 27 comprehension questions. The local WampServer preview uses the database `wp_fabletwig`. WordPress core, database configuration and passwords are excluded from version control.

## Fresh installation

1. Install WordPress with PHP 8.1 or newer. Choose Post name permalinks and leave the homepage set to the latest posts. The included .htaccess is specific to the local subdirectory.
2. Upload and activate fabletwig-core.zip in Plugins, then fabletwig.zip in Appearance → Themes. Alternatively copy the two folders from wp-content into the corresponding WordPress directories.
3. Save Permalinks once. Leave the plugin-created page slugs intact. The theme renders the portal pages. Activation seeds stories only once.
4. Configure a real admin email, password recovery and HTTPS for a hosted deployment. Exclude portal pages from shared page caching. Review the public registration flow, parental consent, data retention and privacy arrangements before using this template with children.

## Experience

The guest preview starts with Mia’s sample log, three stories, a three-day streak and 120 stars. Changes stay in a signed browser cookie for up to 30 days. A family account starts fresh and stores one nickname, progress, quiz choices, favorites and rewards in WordPress. Registration requires an adult email and an adult confirmation checkbox. This is self-attestation. It does not verify identity or guardianship. Public registration through the theme is independent of the WordPress registration checkbox.

Read each chapter and complete the quiz. Each story earns 30 stars once and a perfect quiz adds 10 more. At least 66% earns a story badge. The weekly challenge awards Forest Explorer for reading five different stories in a week, starting Monday in the site timezone. Rereading all chapters during a new week counts again. Finish a chapter or submit a quiz on consecutive days to extend the streak.

Listen uses the browser's speech synthesis and available device voices. Text size can be changed with Aa. The interface honors reduced-motion preferences.

## Instructor tools

An administrator can assign the Instructor role in Users. Open Reading courses to create or edit a story. Use the main editor for the teaser and an optional featured image for a custom cover. Select a topic, reading level and access tier. Complete all fields of at least one lesson and one quiz question. A correct answer uses option number 1, 2 or 3. Empty or incomplete rows are omitted. Add a new course for major changes because progress follows lesson and question positions.

Reading courses → Learner progress shows registered learners’ completion and best score for courses the instructor can edit. Admins see all courses. Editors and instructors can access Plus lessons for review.

## Family checkout

The example offer includes seven free stories and two Plus stories. Plus is a one-time USD 12 purchase. Online payments remain unavailable without a Stripe key. To configure a hosted site set the server secret and add the following to private wp-config.php before WordPress loads.

```php
define('FABLETWIG_STRIPE_KEY', getenv('FABLETWIG_STRIPE_KEY') ?: '');
```

Use Stripe test mode with a family account first. Checkout requires re-entering the grown-up password. The server checks the stored session ID, buyer, amount, currency, mode and payment status with Stripe before granting access. Test and live grants use separate metadata. The return page checks payment, Pricing provides a manual recheck, and WP-Cron retries after five minutes, an hour, a day and three days. Configure reliable cron execution, test the hosted purchase and arrange manual refund handling before launch. Remove the buyer’s `_ftw_paid` metadata to revoke a live grant. If changing prices, edit both the pricing template and the amount checks in billing.php.

## References

The library draws on topic browsing in [Udemy](https://www.udemy.com/) and [Skillshare](https://www.skillshare.com/en/). The progress and quest designs draw on [Khan Academy’s mastery overview](https://support.khanacademy.org/hc/en-us/articles/115002552631-What-are-Course-and-Unit-Mastery) and [Duolingo’s description of quests and practice](https://blog.duolingo.com/time-spent-learning-well/). The theme includes its own stories, branding and illustrations.
