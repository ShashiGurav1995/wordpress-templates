# Rifflark

Rifflark is a WordPress theme and companion plugin for booking one-to-one online music lessons. Open the [local site](http://localhost/wordpress-templates/Live-music-lesson-booking-platform/) or [WordPress admin](http://localhost/wordpress-templates/Live-music-lesson-booking-platform/wp-admin/). Local WampServer uses the dedicated database `wp_rifflark`. The local administrator credentials are in `%USERPROFILE%\.wp-cli\rifflark-local.txt`, outside the web root. Change the password and placeholder administrator email before deployment.

## Install on another WordPress site

1. Start with a fresh WordPress site running PHP 8.1 or later. Choose Post name in Settings → Permalinks. Keep the homepage set to the latest posts. Let WordPress generate its rewrite rules for that installation.
2. Install and activate `rifflark-core.zip` through Plugins, then `rifflark.zip` through Appearance → Themes. Alternatively, copy both directories from wp-content. The theme uses the plugin for its data and routes.
3. Activation creates the teacher, course, pricing, review, booking, studio, practice, login and signup pages. Keep their generated slugs. The sample catalogue is added once on a fresh install. Deactivation retains data.
4. Set the site time zone in Settings → General. All times use that zone, which is Asia/Kolkata locally. The studio uses WordPress sessions. Exclude signed-in users, account pages, bookings, practice and form submissions from shared caches.

## Operate the studio

- Under Music courses, edit the title, introduction, featured image, teacher details, weekly start hours, rate in whole US dollars, meeting URL, exercises, quiz choices and correct answer. Each course has three independent exercises and a single-choice quiz. Practice is free. Learners sign in to save progress. New learner signup creates a Subscriber even if general WordPress registration is disabled.
- Add a user with the Music instructor role and assign that account in the course editor. Instructors can edit their assigned courses and see the associated bookings. Administrators publish courses and manage all reservations. Assign one account consistently across each teacher’s courses. Unassigned courses share schedules by teacher name. Avoid reassigning teachers with future reservations.
- The booking form offers 45-minute sessions starting on the hour in a rolling two-week window with at least one hour of notice. The database prevents double booking the same start time for either participant. Pay-at-lesson reservations can be cancelled before the start from My studio. Instructors record receipt under Music courses → Bookings.
- Online teaching uses the HTTPS video room URL configured per course. Use a waiting room and admit only scheduled learners. Learners access the link from My studio. The site does not host video, send invitations or provision rooms.
- Replace all fictional profiles, ratings, sample reviews and times before public use. The reviews are maintained by administrators. Update the demo disclosures in index.php and catalogue.php when the site contains real data. The hero, instrument tiles and teacher artwork are local files. See [artwork prompts and credits](wp-content/themes/rifflark/CREDITS.md).
- Configure outgoing WordPress mail for account recovery and add signup abuse controls before launch. Confirm the site's privacy and retention settings for learner and booking data.

## Payments

Pay at the lesson is the default. For hosted card payment, configure `RIFFLARK_STRIPE_KEY` server-side in wp-config.php using a Stripe test secret first. Keep the key out of version control. Stripe Checkout handles card entry. The booking stays pending while the hosted checkout is available. Returning to My studio checks Stripe for payment status, session reference, amount and currency. The plugin also schedules a WP-Cron check after the 35-minute checkout window to reconcile paid or expired bookings. Keep WP-Cron running for abandoned sessions. Refunds and changes to paid bookings require manual handling.

The local installation has no Stripe key. Testing covered the pay-at-lesson flow and mocked Stripe reconciliation. Test a full payment and expiry with your own Stripe test account on HTTPS before enabling live charges.

## Design references and checks

The teacher directory takes cues from [Preply](https://preply.com/), guided practice from [Codecademy](https://www.codecademy.com/), and course browsing and price comparison from [Coursera](https://www.coursera.org/) and [Udemy](https://www.udemy.com/). The original waveform logo, generated imagery and synthesized guitar exercise are bundled with the theme.

Desktop and mobile previews are saved as [desktop.png](desktop.png) and [mobile.png](mobile.png). Browser checks covered audio playback controls, instrument filtering, signup with a selected time, reservations and cancellation, quiz retries, progress after login and WordPress course administration.
