# Vowfern

A WordPress wedding vendor directory for couples and independent businesses. The local example covers Northern California, with USD starting prices and one listing per vendor account.

[Open the local site](http://localhost/wordpress-templates/vowfern-wedding-marketplace/vowfern/) · [WordPress admin](http://localhost/wordpress-templates/vowfern-wedding-marketplace/vowfern/wp-admin/) · [Desktop preview](preview-desktop.png) · [Mobile preview](preview-mobile.png)

## Install on another WordPress site

Use PHP 8.0 or later with MySQL or MariaDB. The marketplace uses the WordPress user system and database. No paid plugin, API key, or build step is required.

1. Upload and activate **vowfern-market.zip** in Plugins → Add Plugin → Upload Plugin. This creates the couple and vendor roles and six pages.
2. Upload and activate **vowfern.zip** in Appearance → Themes → Add Theme → Upload Theme. The theme supplies its own front page. On a dedicated install use Settings → Reading → Your latest posts.
3. Choose the site timezone under Settings → General and save Settings → Permalinks → Post name. The local example uses America/Los_Angeles.
4. To try the directory, choose Wedding vendors → Sample vendors → Load examples. The local copy already contains 18 fictional listings and 36 sample reviews. Choose Hide examples before launch. Reloading restores the sample listings.
5. Use separate browser profiles for admin, couple and vendor accounts. The site accepts registration through the theme even when general WordPress registration is disabled.

The source install is under `vowfern/`. Theme code lives in `wp-content/themes/vowfern/` and marketplace code in `wp-content/plugins/vowfern-market/`. Local settings, uploads and credentials are excluded from the ZIPs. The local database is `vowfern_market`. The credentials for this machine are stored outside the web root in the current Windows user's `vowfern-local.txt`.

## Marketplace workflow

- **Vendors** choose Become a vendor, add business details, location, package description, starting price and a portfolio photograph, then submit for review. New submissions and edits are hidden until approved. The theme supports one public listing per vendor account.
- **Administrators** open Wedding vendors → Pending, review the photo, price and service details, then publish to approve. Save as draft to take down a listing. The Couples’ pick checkbox enables the badge for listings with two or more reviews and a 5.0 average. Open Comments to approve, unapprove or remove reviews.
- **Couples** use the category bar, search, date, budget, keywords and minimum rating. Hearts save a shortlist in the current browser. Pricing compares starting prices by category. Send an enquiry without a date or request a booking with a date.
- **Messages & bookings** holds private threads for each request. The couple, relevant provider and site administrators have access. Administrators handle demo listings. Both sides can reply. An enquiry can become a booking request. The provider can accept or decline a request. A couple can cancel a requested or confirmed booking.
- **Availability** excludes dates with confirmed or completed bookings through Vowfern. A database lock serializes competing decisions on one listing. Pending requests do not reserve a date. There is no external calendar sync.
- **Reviews** become available to the couple when the vendor marks a confirmed booking completed on or after the date. One review per completed request enters the moderation queue. Only approved reviews contribute to the displayed score.

## Public pages

- [Vendor directory](http://localhost/wordpress-templates/vowfern-wedding-marketplace/vowfern/vowfern-vendors/)
- [Wedding vendor pricing](http://localhost/wordpress-templates/vowfern-wedding-marketplace/vowfern/vowfern-pricing/)
- [Wedding vendor reviews](http://localhost/wordpress-templates/vowfern-wedding-marketplace/vowfern/vowfern-reviews/)
- [Wedding booking guide](http://localhost/wordpress-templates/vowfern-wedding-marketplace/vowfern/vowfern-booking/)

The theme adds titles and descriptions, plus Service and Offer structured data for real vendor profiles. Demo profiles, saved lists, account screens and filtered directory URLs request no indexing. WordPress pages can contain introductory copy for pricing, reviews and booking. The hero has manual controls, touch swiping, scroll parallax, gentle zoom, and crossfades. Cards and comparison rows animate as they enter view. Reduced-motion preferences turn motion off.

## Before a public launch

This is a request-based marketplace. Vendors and couples settle final prices, payments, deposits, refunds and contracts directly. Messages live in the account inbox. There are no automated booking emails or SMS. For production, set a real admin email and test password reset mail, use HTTPS, configure signup and upload abuse controls, and provide privacy, cancellation and vendor terms. Exclude signed-in pages from shared caches. Review business name and image rights for your intended use. Replace the examples with real listings.

## Visual sources and references

Vowfern's leaf-shaped V is an original vector mark in `assets/vowfern.svg`. DM Sans and Newsreader are bundled with their licenses, as are the Lucide interface icons. See [photo credits](vowfern/wp-content/plugins/vowfern-market/photos/credits.txt) and [hero generation details](ARTWORK.md).

The [Airbnb search](https://www.airbnb.com/) informed the location and date controls. [Etsy](https://www.etsy.com/) inspired saving favorites, and [Fiverr](https://www.fiverr.com/) informed service navigation. The [Upwork Project Catalog guide](https://support.upwork.com/hc/en-us/articles/4407886651283-How-to-purchase-a-project-in-Project-Catalog) informed package comparison and gathering request details. Upwork's homepage was inaccessible during research.
