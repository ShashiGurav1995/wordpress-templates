# Riffloft

Riffloft is a WordPress marketplace for hourly studio and rehearsal space rentals. The local preview uses New York City, US dollars and the America/New_York time zone. Its 16 listings, six hosts, ratings and reviews are fictional. Public search indexing is off for this local installation.

[Open the marketplace](http://localhost/wordpress-templates/Short-term-studio-and-rehearsal-space-marketplace/) · [Compare rates](http://localhost/wordpress-templates/Short-term-studio-and-rehearsal-space-marketplace/?view=pricing) · [Moderation](http://localhost/wordpress-templates/Short-term-studio-and-rehearsal-space-marketplace/wp-admin/edit.php?post_type=rl_space&page=riffloft) · [Desktop](desktop.png) · [Mobile](mobile.png)

## Use the local installation

Start WampServer's Apache and MySQL services. The local database is `wp_riffloft`. Local administrator credentials are stored separately at `%USERPROFILE%\riffloft-local-admin.txt`. The local WordPress configuration is excluded from version control.

## Install on another WordPress site

1. Use WordPress with PHP 8.1 or newer, MySQL or MariaDB and image support. Set the site's local time zone under Settings → General.
2. Upload and activate [riffloft-market.zip](riffloft-market.zip) via Plugins → Add Plugin → Upload Plugin.
3. Upload and activate [riffloft.zip](riffloft.zip) via Appearance → Themes → Add Theme → Upload Theme.
4. Save Settings → Permalinks to refresh studio links. Use the latest posts setting for the front page.
5. For a preview, select Spaces → Marketplace → Install sample data. Leave this step out on a live site.

The [theme](wp-content/themes/riffloft/) provides the interface, original SVG mark, motion, local fonts, listing metadata and Service structured data. The [plugin](wp-content/plugins/riffloft-market/) stores accounts, listing details, conversations, bookings and reviews. Neither ZIP contains credentials or a database.

## Try the marketplace

- Choose Sign up → Book spaces for a creator account. Search by location, space type and date. Filters cover price, capacity, amenities and sorting. Hearts save spaces in the current browser.
- Use a second browser profile and choose List your space to register as a host. Complete the profile in Dashboard → Edit profile. Submit a listing with hourly price, capacity, daily hours, description, amenities and a cover photo.
- As administrator, open Spaces → Marketplace → Pending spaces. Inspect the details, then publish the space or return it to draft. Edits also require approval. Administrators can manage conversations and respond for the sample hosts from Dashboard.
- As a creator, message a host or request a booking. Hosts can accept, decline or reply from Dashboard. Sessions start on the hour, last up to 12 hours and must fit within the daily opening hours. Confirmation rechecks availability under a database lock. A pending request does not reserve the time.
- After a confirmed session ends, its guest can submit one review. Approve or remove reviews under Comments. Published reviews update the listing's rating.

## Scope

Booking requests show the hourly total in USD. Payment is arranged directly between guest and host. There is no payment processor, external calendar sync or real-time message delivery. Reload the dashboard to see new replies. Each space has one cover photo and daily operating hours in the site time zone. Use real inventory and configure mail delivery, signup abuse controls, backups and site policies before opening registration to the public. Enable indexing only on the live site.

## Design and assets

The navigation and comparison flow draw on [StockX](https://stockx.com/), [Faire](https://www.faire.com/), [Airbnb](https://www.airbnb.com/) and [Etsy](https://www.etsy.com/). The name, mark, icon paths, layout and example copy were created for Riffloft. The homepage uses user-controlled crossfades, entrance motion, heart feedback and hover states. Reduced-motion preferences are respected.

- [Photo sources](wp-content/plugins/riffloft-market/Photos.md)
- [DM Sans license](wp-content/themes/riffloft/assets/LICENSE)
- [Instrument Serif license](wp-content/themes/riffloft/assets/LICENSE-InstrumentSerif)
