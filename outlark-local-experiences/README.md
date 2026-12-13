# Outlark

A WordPress marketplace for small-group activities with independent local hosts. The starter market covers Lisbon, Sintra and Cascais. Prices are in euros per person. Each activity has a weekly schedule and a capacity for each available day.

[Local site](http://localhost/wordpress-templates/outlark-local-experiences/outlark/) · [Administrator login](http://localhost/wordpress-templates/outlark-local-experiences/outlark/wp-admin/) · [Desktop](preview-desktop.png) · [Mobile](preview-mobile.png)

## Install on a WordPress site

1. Upload **outlark-market.zip** in Plugins → Add Plugin → Upload Plugin and activate it. The plugin creates Guest and Experience host roles, a public activity type, private requests and six pages.
2. Upload **outlark.zip** in Appearance → Themes → Add Theme → Upload Theme and activate it. The theme supplies its own front page. For a dedicated marketplace select Your latest posts in Settings → Reading.
3. Set the site timezone in Settings → General. The local copy uses Europe/Lisbon. Save the Post name structure in Settings → Permalinks.
4. In Experiences → Sample activities, select Load examples to add 16 fictional activities with 32 sample reviews. They are already loaded on the local site. Choose Hide examples before taking real bookings.
5. Test with guest and host accounts in separate browser profiles. The theme offers guest and host registration independently of the default WordPress registration setting.

The local site uses the database `outlark_market`. Its admin credentials are in `outlark-local.txt` under the current Windows user's home directory, outside the web root. The two ZIPs contain theme and plugin files only. Keep both components active. Use PHP 8 or later with MySQL or MariaDB.

## How to run the marketplace

**Hosts** can register, upload photos, describe themselves, and add multiple activities. Set a price, location, duration, group capacity and weekdays for each listing. A new listing or an edited listing waits for approval. Each profile shows the introduction supplied for that listing and the host's other published experiences.

**Moderators** can open Experiences → Pending in WordPress, check the listing and publish or save it as draft. Review feedback under Comments. A Top pick badge requires the editor's checkbox, two or more reviews and a 5.0 displayed average. Administrators can access booking conversations and respond to enquiries on example listings.

**Guests** can search by destination, date, group size, category, price, rating, keywords or host name. The heart saves an activity on the current browser. The experience page shows the host, remaining spots and the total for the group. Guests can send an enquiry and turn it into a booking later, or request a date straight away.

**Bookings** appear in My account → Messages & bookings. Guests and hosts can reply in a private thread. A host can confirm or decline a request. Only confirmed and completed groups use capacity. Decisions on the same activity are serialized to prevent two groups claiming the last spots. Guests can cancel a requested or confirmed booking. After the activity date arrives, the host can mark the booking completed. The guest can then submit one review for moderation.

## Pages and design

- [Find activities](http://localhost/wordpress-templates/outlark-local-experiences/outlark/outlark-activities/)
- [Compare prices, duration and group sizes](http://localhost/wordpress-templates/outlark-local-experiences/outlark/outlark-pricing/)
- [Read guest reviews](http://localhost/wordpress-templates/outlark-local-experiences/outlark/outlark-reviews/)
- [Booking guide](http://localhost/wordpress-templates/outlark-local-experiences/outlark/outlark-booking/)

The theme supplies page titles, descriptions, and Service and Offer structured data for real activities. Demo detail pages, host views, account screens, saved lists and filtered results request no indexing. Pricing, reviews and the guide accept extra page content in the WordPress editor.

Motion includes a drawn headline accent, zoom and crossfades between destinations, subtle scroll and pointer parallax, swipe navigation, staggered card reveals and feedback on saves. Reduced-motion preferences disable these effects.

[Artwork and generation prompt](ARTWORK.md) · [Photography credits](outlark/wp-content/plugins/outlark-market/photos/credits.txt)

[Fiverr](https://www.fiverr.com/) informed category browsing. [Turo](https://turo.com/) informed destination and date search. [Taskrabbit](https://www.taskrabbit.com/) informed the short path from a service to a provider. [StockX](https://stockx.com/) informed compact cards and price comparison. Outlark has its own logo and artwork. Plus Jakarta Sans and Lucide icons are bundled with licenses in the theme's assets directory.

## Scope and launch preparation

The MVP handles a single shared capacity per activity per day. Confirm start times and meeting points through messages. Hosts and guests handle payment and refunds directly. No card processing, external calendar synchronization, SMS or automatic booking emails are configured. For production, set a real admin email, test password resets and mail delivery, enable HTTPS and abuse controls, review privacy and cancellation terms, remove examples and check name availability in your intended market. Exclude signed-in and availability responses from shared caches.

The source is in `outlark/wp-content/themes/outlark/` and `outlark/wp-content/plugins/outlark-market/`. The original local WordPress settings and uploaded files are excluded from the packages.
