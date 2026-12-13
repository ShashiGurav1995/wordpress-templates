# Plugkin: EV charger sharing marketplace

Plugkin is a WordPress theme and companion plugin for a marketplace where neighbors and small businesses rent out their EV chargers by the hour. The starter market is Portland, Oregon, with 12 neighborhoods. Prices are in US dollars per hour.

Drivers search by neighborhood, date, start time, session length and connector, then request a booking or book instantly. Hosts list chargers, set hours and prices, and confirm drivers. Moderators approve every new listing and review, and handle reports.

[Open the local site](http://localhost/wordpress-templates/EV-charger-sharing-marketplace/) · [WordPress admin](http://localhost/wordpress-templates/EV-charger-sharing-marketplace/wp-admin/) · [Moderation queue](http://localhost/wordpress-templates/EV-charger-sharing-marketplace/wp-admin/admin.php?page=plugkin) · [Desktop screenshot](desktop.png) · [Mobile screenshot](mobile.png)

## Local preview

Start WampServer's Apache and MySQL services. The database is `wp_plugkin`. The administrator login is in `%USERPROFILE%\plugkin-local-admin.txt`, outside the web root. The site has 12 fictional sample chargers from 10 fictional hosts, with illustrative ratings and sample reviews, and search indexing is turned off.

To try both sides, sign up as a driver in one browser profile and as a host in another. Then use the administrator account to approve the host's listing.

| Path | What it is |
|---|---|
| [wp-content/themes/plugkin/](wp-content/themes/plugkin/) | Theme: templates, design, motion, SEO metadata and structured data, map, booking quote and earnings calculator. |
| [wp-content/plugins/plugkin-market/](wp-content/plugins/plugkin-market/) | Plugin: roles, listings, availability and slot reservation, messaging, reviews, reports, moderation and sample data. |
| `plugkin.zip`, `plugkin-market.zip` | Installable copies of the theme and plugin. |

## How the reference sites shaped it

The design borrows patterns, not branding, copy or assets.

- **Airbnb:** search by place, date and time. Results sit beside a map with price pins. Listings have a sticky booking card and Instant booking, and the exact address appears only after confirmation.
- **Etsy:** saved favorites, host profile pages showing each host's other listings, and reviews tied to completed sessions.
- **Upwork:** Ask a question before booking, and each host's usual reply time.
- **Fiverr:** a clear spec block and up-front total on each listing, plus a host earnings pitch.

## MVP feature map

| Requirement | Where it is |
|---|---|
| User roles | **Driver**, **Host** and **Moderator** roles. Administrators get the moderation capability too. Drivers and hosts never see wp-admin and are sent to My account. |
| Buyer and seller sign-up | `/join/`. Visitors choose *Charge my car* or *Share my charger*, and `?role=host` preselects hosting. The form has a honeypot and a timing check against bots. It works whether or not WordPress's "Anyone can register" setting is on. |
| Provider profiles | Public host pages at `/host/<name>/` show a bio, reply time, hosting-since year, combined rating, all of the host's chargers and their reviews. They exist only for hosts with a live listing. Hosts edit their profile in **My account → Host profile**. |
| Listings | Up to 5 per host. Each has a title, description, neighborhood, parking type, Level 2 or DC fast, kW output, connectors (J1772, NACS, CCS1, CHAdeMO), hourly price, open days and hours, amenities, cancellation policy, an Instant booking switch and a photo. The street address and arrival notes stay private until a booking is confirmed. Hosts can pause, resume, edit and delete listings. |
| Search and filters | `/chargers/` filters by neighborhood, date, start time, hours and connector, plus speed, parking type, maximum price, minimum kW, rating, amenities, Instant booking and keyword. Sort by recommended, price, power, rating or newest. Active filters appear as removable chips. When a time is given, results only include chargers free for the whole session. The map shows approximate price pins linked to the cards. |
| Enquiry or booking flow | From a listing, choose **Request booking** or **Ask a question**. Requests start as *Requested*, and the host confirms or declines. Instant booking listings go straight to *Confirmed*. Hours are reserved one at a time with atomic option inserts, so two drivers can't take the same hour. Drivers can cancel *Requested* or *Confirmed* bookings, and hosts can cancel *Confirmed* ones. Cancelling or declining frees the hours. After the session ends, the host marks it *Completed*. |
| Messaging | Each booking or question has a private conversation. It shows unread counts in the header and inbox, posts system notes on every status change, sends email notifications, and is limited to 20 messages per 10 minutes. |
| Ratings | Only the driver on a completed session can leave a review, once per session. A moderator approves it before it's published. Listings and hosts show average ratings. |
| Admin moderation | **Plugkin → Moderation** in wp-admin lists pending chargers, pending reviews and open reports, with a count badge in the menu. Moderators approve a listing, or reject it with a reason the host sees. They publish or delete reviews, and can hide a reported listing with a reason or close the report. Any edit sends a listing back to the queue. |
| Payment model | Payment is offline. The total is shown before booking, and the driver pays the host directly using the method agreed in messages. This MVP doesn't process cards or take a commission. |

## Search visibility

These public pages target the "EV charger sharing marketplace" angle, each with a matching search intent:

- [Find a charger](http://localhost/wordpress-templates/EV-charger-sharing-marketplace/chargers/): booking intent.
- [EV charging prices](http://localhost/wordpress-templates/EV-charger-sharing-marketplace/pricing/): price per hour, per kWh and per 100 miles.
- [Level 2 vs DC fast and connector guide](http://localhost/wordpress-templates/EV-charger-sharing-marketplace/compare/): comparison intent.
- [Driver reviews](http://localhost/wordpress-templates/EV-charger-sharing-marketplace/reviews/): review intent.
- [How booking works](http://localhost/wordpress-templates/EV-charger-sharing-marketplace/how-it-works/): includes FAQ structured data.
- [Share your charger](http://localhost/wordpress-templates/EV-charger-sharing-marketplace/host/): supply side, with an earnings calculator.

Every page has its own title, meta description, Open Graph tags and a canonical URL. The home page carries Organization and WebSite structured data, with a SearchAction. Real listings carry BreadcrumbList and Service structured data, with an hourly UnitPriceSpecification and AggregateRating from published reviews. Real host pages carry ProfilePage. Filtered results, account pages, the saved list, sample listings and sample host pages are all marked noindex. Sample listings and member accounts are also left out of the sitemap.

## Install on another WordPress site

1. Use a fresh single-site WordPress install with PHP 8.1 or later. Set **Settings → Permalinks** to *Post name*, **Settings → Reading** to *Your latest posts*, and **Settings → General → Timezone** to your city (the local copy uses Los Angeles).
2. Upload and activate **plugkin-market.zip** under **Plugins → Add Plugin → Upload Plugin**. This creates the roles and the pages `chargers`, `pricing`, `compare`, `reviews`, `how-it-works`, `host`, `saved`, `login`, `join` and `account`. Listings live at `/charger/<name>/` and host pages at `/host/<name>/`.
3. Upload and activate **plugkin.zip** under **Appearance → Themes → Add Theme → Upload Theme**.
4. Optional, on a test site only: turn on *Discourage search engines* under **Settings → Reading**, then go to **Plugkin → Sample listings → Load sample listings**. Remove the samples from the same screen before going live.
5. To give someone moderation access without full admin, create them a user with the **Moderator** role.

## Adapting it and launching

- **Another city:** edit `PKN_AREAS` (neighborhood names and approximate centers) and `PKN_CITY` in [plugkin-market.php](wp-content/plugins/plugkin-market/plugkin-market.php). Replace the Portland copy in the theme templates and set the timezone.
- **Business rules:** constants at the top of the plugin set connectors, parking types, amenities, cancellation policies, the 8-hour session limit and the 60-day booking window.
- **Before public launch:** set up HTTPS, working email for password resets and notifications, backups, and spam protection on sign-up. Publish terms, a privacy policy and host safety requirements. Check insurance and local rules on reselling electricity. Leave logged-in pages out of full-page caching. Add a payment provider if Plugkin should collect money, then turn indexing back on.
- **Map tiles:** OpenStreetMap's public tiles are fine for a demo. For production traffic, switch the tile URL in [site.js](wp-content/themes/plugkin/assets/site.js) to a provider that allows it.

[Design notes, motion and asset credits](wp-content/themes/plugkin/CREDITS.md) · [Sample photo credits](wp-content/plugins/plugkin-market/samples/credits.txt)
