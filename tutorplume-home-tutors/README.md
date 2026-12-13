# Tutorplume

Tutorplume is a WordPress marketplace for one-to-one home lessons in London. The MVP uses GBP, eight neighbourhoods, one listing per tutor, one main subject and one-hour lessons. The site runs on a custom theme and a companion plugin.

## Local demo

Open [Tutorplume](http://localhost/wordpress-templates/tutorplume-home-tutors/tutorplume/) or [WordPress administration](http://localhost/wordpress-templates/tutorplume-home-tutors/tutorplume/wp-admin/). WampServer needs Apache and MySQL running. The database is `wp_tutorplume`. The generated local administrator sign-in is in `tutorplume-local-admin.txt` in the Windows user profile outside the website. Local WordPress configuration, uploads and rewrite settings are excluded from Git.

See the [desktop preview](tutorplume/wp-content/themes/tutorplume/screenshot.png) and [mobile preview](mobile-preview.png). The local catalogue includes eight fictional tutors and illustrative ratings. Sample tutors have no one monitoring their inboxes. Use sample information when trying these profiles. For a two-sided test, register separate tutor and family accounts in different browsers, then approve the new profile in WordPress.

## Install on a fresh site

1. Use a single-site WordPress installation with PHP 8.1 or later, a MySQL-compatible database, image processing and JavaScript enabled in the browser. Set **Settings → General → Timezone** to London, **Reading** to your latest posts and **Permalinks** to Post name.
2. Under **Plugins → Add Plugin → Upload Plugin**, upload and activate [tutorplume-market.zip](tutorplume-market.zip). This creates the Family and Tutor roles, the booking and message tables, tutor and review post types, and the pages for `booking`, `tutor-prices`, `tutor-reviews`, `saved`, `join`, `login` and `account`. Reserve those paths and `tutor` for this site.
3. Under **Appearance → Themes → Add Theme → Upload Theme**, upload and activate [tutorplume.zip](tutorplume.zip). The theme supplies the layouts and navigation. Keep the plugin active. If a new profile returns a 404, save Permalinks again.
4. A fresh install starts empty. For a disposable demo with search indexing discouraged and no existing profiles, run `wp tutorplume sample` once from the WordPress root. Keep the fictional data off a live marketplace.

## Run the marketplace

- **Families** can search by name, subject or speciality. Filters cover subject, area, level, teaching day, price and rating. Saved tutors are local to the browser. On a profile, send an enquiry or choose a date within the next four weeks and a London time. A draft started before sign-in can be restored in the same tab for up to 15 minutes.
- **Tutors** register through Become a tutor. Under My account, submit a public profile, optional portrait, qualification, hourly price and weekly availability. Edits return the listing to pending and remove it from discovery until approved again.
- **Administrators** open Tutors in WordPress. Contact each applicant using their account email and independently verify the person and their qualification outside the site. Check both confirmations in the verification panel and publish. Use Draft to hide a profile. The badge records manual approval. The plugin provides no background screening service or document vault. Never collect identity documents through the portrait field.
- **Bookings and messages** appear under My account. Refresh the inbox to see new messages. Tutors can confirm or decline. Only one confirmation is allowed per tutor and time. Either party can cancel a confirmed lesson. After the scheduled end the tutor can mark it complete. Payment is arranged directly with the tutor. There is no online charge, refund handling or email delivery of messages.
- **Reviews** require a completed booking. A family may submit one review per booking. Administrators publish or remove reviews under Tutor reviews. Only published reviews contribute to public ratings.

## Search and design

The [booking guide](http://localhost/wordpress-templates/tutorplume-home-tutors/tutorplume/booking/), [prices](http://localhost/wordpress-templates/tutorplume-home-tutors/tutorplume/tutor-prices/) and [reviews](http://localhost/wordpress-templates/tutorplume-home-tutors/tutorplume/tutor-reviews/) have their own titles and descriptions. Real tutor profiles include Service and Offer structured data. The local demo discourages indexing. Account and filter views request no indexing.

The original graduation-cap bird and subject icons are SVGs. The hero and fictional portraits are AI-generated and bundled as WebP. DM Sans is bundled via Fontsource with its license. The hero includes a drawn underline, animated flight path and pointer and scroll effects. Results, profiles and reviews use motion with reduced-motion support.

Design references include [Faire](https://www.faire.com/) for buyer and seller entry points, [Airbnb](https://www.airbnb.com/) for segmented search, [Etsy](https://www.etsy.com/) for category discovery and [Upwork’s tutor pricing guide](https://www.upwork.com/hire/teacher-tutors/cost/) for comparing rates.

## Before going public

Use a fresh installation with HTTPS, working password recovery email, abuse protection and a named administrator. Set your verification, privacy, safeguarding, retention, cancellation and payment procedures before accepting real requests. Keep private pages out of shared caches. Enable search visibility on the public site when ready. The plugin provides custom registration independently of the standard WordPress membership setting. Tutor photos are public uploads. Account deletion and retention of booking and message records need an operator-managed process. The catalogue loads all profiles for browser filtering and is intended for a small launch.

Source folders are [the theme](tutorplume/wp-content/themes/tutorplume/) and [the marketplace plugin](tutorplume/wp-content/plugins/tutorplume-market/). For another area, adapt the location, subject and level constants in the plugin along with timezone, currency, structured data and copy in the theme.
