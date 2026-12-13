# Rovebolt

Rovebolt is a WordPress marketplace for local sports equipment rentals in and around Denver, Colorado. The starter market covers six pickup cities, eight sports and US dollar rates.

## Preview

- [Local marketplace](http://localhost/wordpress-templates/rovebolt-sports-rentals/rovebolt/) and [WordPress admin](http://localhost/wordpress-templates/rovebolt-sports-rentals/rovebolt/wp-admin/)
- [Desktop preview](rovebolt/wp-content/themes/rovebolt/screenshot.png) and [mobile preview](mobile-preview.png)
- [Booking guide](http://localhost/wordpress-templates/rovebolt-sports-rentals/rovebolt/booking/), [price comparison](http://localhost/wordpress-templates/rovebolt-sports-rentals/rovebolt/rental-prices/) and [renter reviews](http://localhost/wordpress-templates/rovebolt-sports-rentals/rovebolt/rental-reviews/)

The local preview uses WampServer, Apache and the MySQL database `wp_rovebolt`. The administrator sign-in is in `rovebolt-local-admin.txt` in the Windows user profile, outside the site. Local configuration, uploads and rewrite settings are excluded from Git.

The preview includes four fictional owners, twelve items and 36 sample reviews. Search indexing is discouraged. Sample accounts do not monitor their inboxes. Use fictitious details for test requests.

## Install on another site

1. Start with single-site WordPress, PHP 8.1 or later, image processing and a MySQL-compatible database with InnoDB support. Set the timezone to Denver, the homepage to your latest posts and permalinks to Post name.
2. Use **Plugins → Add Plugin → Upload Plugin** to activate [rovebolt-market.zip](rovebolt-market.zip). The plugin adds renter and owner roles, owner profiles, equipment, reviews, private messages and a booking calendar. Reserve the paths `owner`, `gear`, `booking`, `rental-prices`, `rental-reviews`, `account`, `login`, `join` and `saved`.
3. Use **Appearance → Themes → Add Theme → Upload Theme** to activate [rovebolt.zip](rovebolt.zip). Keep the plugin active. If profile URLs return 404, save Permalinks once more.
4. Fresh sites start empty. To recreate the example catalogue on an empty test installation, discourage search indexing under **Settings → Reading** and run `wp rovebolt sample` once in the WordPress root. Keep these examples separate from a real marketplace.

## Operate the marketplace

- **Owners** select List your gear, register, submit a public profile and create a listing for each item. Give each item one photo, sport, pickup city, description, condition and daily price. Profile edits temporarily hide the owner's catalogue. Listing edits hide that item until approval.
- **Administrators** use Gear owners and Gear listings to review submissions. Publish the owner and the item to make the listing bookable. Set either to Draft to hide it. Under Rental reviews, publish feedback after examining it.
- **Renters** can search by keyword, city, category or date range and refine results by price, rating and condition. Saved items are stored on the current browser. Opening a listing from date-filtered results carries the dates to the price calculator.
- **Booking** includes pickup and return days. A same-day rental costs one daily rate. Renters can request 1–30 days within a 180-day window. Requests stay pending until the owner accepts. A unique calendar entry per item and day prevents overlapping confirmations. Owners can decline requests. Either participant can cancel a confirmed rental to release the dates.
- **Messaging and handoff** happen through My account. Refresh the inbox to see replies. Agree on pickup details in private and pay the owner directly. On or after the return date the owner marks the item returned. The renter may then submit one public review for moderation.

To test both sides locally, use separate browser profiles for an owner, a renter and an administrator. Approve a new profile and listing, send two overlapping requests and confirm one. The second confirmation should be blocked. Try a same-day booking to test the return and review flow.

## Design and launch notes

The [theme source](rovebolt/wp-content/themes/rovebolt/) includes an original SVG mark, AI-generated action and equipment images, custom sport icons, and Inter and Barlow Condensed fonts with licenses from Fontsource. All assets are served locally. Motion respects the browser’s reduced-motion preference.

The [marketplace plugin](rovebolt/wp-content/plugins/rovebolt-market/) owns the records and roles. The theme supplies public pages, account forms, page titles and descriptions, and Product and Offer structured data for real listings. Sample equipment and private account screens request no indexing.

This MVP uses in-app messages, direct payments and local pickup. It does not process online payments, deposits, refunds or delivery. Before public use, set up HTTPS, email for password recovery, registration and upload abuse protection, marketplace policies, data retention, and real listings. The plugin has its own signup flow independent of WordPress’s standard membership setting. Exclude forms and availability pages from shared caches. The search loads the whole catalogue in the browser and is intended for a small local launch.

Design references include [Fiverr](https://www.fiverr.com/) for categories, [Turo](https://turo.com/) for location and dates, [Taskrabbit](https://www.taskrabbit.com/) for local discovery and [Upwork’s hiring guide](https://www.upwork.com/resources/how-to-hire-freelancers/) for provider profiles and conversations.
