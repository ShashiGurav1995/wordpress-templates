# Larderwick specialty food maker marketplace

Larderwick is a WordPress theme and companion plugin for a marketplace where licensed small-batch food makers sell to people nearby. The starter market is the Hudson Valley in New York, with 12 towns. Prices are in US dollars.

Buyers order jars, loaves and bottles from a specific batch and pick them up at the maker's kitchen, have them delivered locally, or have them shipped within New York. They can also book seats at tastings and classes. Shops, cafés and restaurants apply once, and after a moderator verifies them they can order by the case at wholesale prices. Makers list each batch with its size and made date, and every listing shows how much of that batch is left. Moderators check maker licences, approve every new or changed listing and every review, verify shops, and handle reports.

[Open the local site](http://localhost/wordpress-templates/Specialty-food-maker-marketplace/) · [WordPress admin](http://localhost/wordpress-templates/Specialty-food-maker-marketplace/wp-admin/) · [Moderation queue](http://localhost/wordpress-templates/Specialty-food-maker-marketplace/wp-admin/admin.php?page=larderwick) · [Desktop screenshot](desktop.png) · [Mobile screenshot](mobile.png)

## Local preview

Start WampServer's Apache and MySQL services. The database is `wp_larderwick`. The administrator login is in `%USERPROFILE%\larderwick-local-admin.txt`, outside the repository.

The site has 14 fictional sample foods and 4 tastings from 10 fictional makers, with illustrative ratings and sample reviews. Search indexing is turned off. One sample maker, Milltown Pickle Works, has its licence left unchecked on purpose, so you can see the moderation queue with something in it.

To try every side, sign up as a buyer, a shop and a maker in three browser profiles. Then use the administrator account to check the maker's licence, approve the listing and verify the shop.

| Path | What it is |
|---|---|
| [wp-content/themes/larderwick/](wp-content/themes/larderwick/) | Theme: templates, design, motion, the batch board, order and booking quotes, the price guide, comparison pages, the batch calculator, SEO metadata and structured data. |
| [wp-content/plugins/larderwick-market/](wp-content/plugins/larderwick-market/) | Plugin: roles, listings, licence rules, batch stock and seat reservation, orders, bookings, messaging, reviews, reports, moderation and sample data. |
| `larderwick.zip`, `larderwick-market.zip` | Installable copies of the theme and plugin. |

## Design references

The name, the jar-and-cottage mark and the artwork are original. The features borrow from four marketplaces:

- **StockX:** a market view of prices. The [price guide](http://localhost/wordpress-templates/Specialty-food-maker-marketplace/prices/) shows the lowest, typical and highest price per ounce for each category, and every listing shows a live gauge of how much of its batch is left, the way StockX shows what's left at a price.
- **Faire:** wholesale for independent shops. Shops apply once, a moderator verifies them, and then listings that offer cases show a wholesale price and let them order whole cases.
- **Airbnb:** dated bookings with a sticky booking card. Tastings and classes have date chips with seats left, and the kitchen address is shown only after the maker confirms.
- **Etsy:** maker profile pages with a story and every listing from that kitchen, saved favorites, and reviews tied to a completed order.

## MVP feature map

| Requirement | Where it is |
|---|---|
| User roles | **Buyer**, **Maker** and **Moderator** roles. A shop is a buyer with a wholesale application. Administrators get the moderation capability too. Buyers and makers don't see wp-admin or the admin bar. |
| Buyer and seller sign-up | `/join/`. Visitors choose *Buy food*, *Buy for a business* or *Sell what I make*. The form has a honeypot and a timing check against bots, and it works whether or not WordPress's "Anyone can register" setting is on. A buyer can later become a maker from **My account → Wholesale**. |
| Provider profiles | Public maker pages at `/maker/<name>/` show the kitchen story, licence and whether it's been checked, pickup days, reply time, combined rating, every listing and tasting, and reviews. They exist only for makers with a live listing. Makers edit theirs in **My account → Maker profile**. Changing the licence sends it back for checking. |
| Listings | Up to 12 per maker, either a food or a tasting. A food has a pack, weight in ounces, price, batch number, made date, batch size, ingredients, allergens, shelf life, diet tags, how buyers can get it, and an optional wholesale price and case size. A tasting has seats per session, days, start time, length, what's included and a private address. Each category needs a matching licence: cheese needs a licensed dairy plant, cured meats a USDA-inspected facility, and hot sauce, ferments and pickles an Article 20-C kitchen. Makers can pause, resume, edit and delete listings. |
| Search and filters | `/shop/` filters by keyword, category, town, how to get it, diet, maximum price, rating, in stock and wholesale cases. Sort by recommended, running low, price, price per ounce, rating or newest batch. `/tastings/` adds a date filter and sorts by soonest date. Active filters appear as removable chips, and on phones the filters open as a bottom sheet. Any listing can be saved or added to a compare tray of up to three. |
| Order or booking flow | From a listing, choose a quantity, pickup, delivery or shipping, and a day, then send an order request. Or pick a tasting date and seats, or ask a question. The total is shown before sending. Stock and seats are reserved with one conditional SQL update, so two buyers can't take the last jar or seat. Requests start as *Requested*, and the maker confirms or declines. Buyers can cancel requests, and confirmed bookings. Makers can cancel confirmed orders. Cancelling or declining returns the jars or seats. When a maker lists a new batch number, the batch level resets, and jars held from the old batch don't flow into the new one. |
| Messaging | Each order, booking or question has a private conversation, with unread counts in the header and inbox, system notes on each status change, and email notifications. Members can start 8 conversations and send 20 messages per 10 minutes. |
| Ratings | Only the buyer on a completed order or booking can leave a review, once each. A moderator approves it before it's published. Listings and makers show average ratings. |
| Admin moderation | **Larderwick → Moderation** in wp-admin lists pending listings, maker licences to check, shop applications, pending reviews and open reports, with a count badge in the menu. Moderators approve a listing or reject it with a reason, check or uncheck a licence, verify or decline a shop, publish or delete reviews, and hide a reported listing with a reason or close the report. Any edit sends a listing back to the queue. |
| Payment model | Payment is offline. Buyers pay the maker at pickup or on delivery, and shops agree invoice terms in messages. This MVP doesn't process cards or take a commission. |

## Search visibility

These public pages target the "specialty food maker marketplace" angle, each with a matching search intent:

- [Shop small-batch food](http://localhost/wordpress-templates/Specialty-food-maker-marketplace/shop/) and [book tastings and classes](http://localhost/wordpress-templates/Specialty-food-maker-marketplace/tastings/): buying and booking intent.
- [Specialty food price guide](http://localhost/wordpress-templates/Specialty-food-maker-marketplace/prices/): price per ounce by category.
- [Compare makers](http://localhost/wordpress-templates/Specialty-food-maker-marketplace/compare/): per-category tables, plus a side-by-side view of up to three foods.
- [Buyer reviews](http://localhost/wordpress-templates/Specialty-food-maker-marketplace/reviews/): review intent.
- [Food makers directory](http://localhost/wordpress-templates/Specialty-food-maker-marketplace/makers/), [wholesale for shops](http://localhost/wordpress-templates/Specialty-food-maker-marketplace/wholesale/) and [how ordering works](http://localhost/wordpress-templates/Specialty-food-maker-marketplace/how-it-works/), which has FAQ structured data.
- [Sell on Larderwick](http://localhost/wordpress-templates/Specialty-food-maker-marketplace/sell/): supply side, with a batch earnings calculator and the licence each category needs.

Every page has its own title, meta description, Open Graph tags and a canonical URL. The home page carries Organization and WebSite structured data, with a SearchAction. Real foods carry BreadcrumbList and Product structured data, with an Offer and an AggregateRating from published reviews. Tastings carry Service structured data, and real maker pages carry ProfilePage. Filtered results, account pages, the saved list, sample listings and sample maker pages are all marked noindex. Sample listings and member accounts are also left out of the sitemap.

## Install on another WordPress site

1. Use a fresh single-site WordPress install with PHP 8.1 or later. Set **Settings → Permalinks** to *Post name*, **Settings → Reading** to *Your latest posts*, and **Settings → General → Timezone** to your city (the local copy uses New York).
2. Upload and activate **larderwick-market.zip** under **Plugins → Add Plugin → Upload Plugin**. This creates the roles and the pages `shop`, `tastings`, `makers`, `prices`, `compare`, `reviews`, `how-it-works`, `sell`, `wholesale`, `saved`, `login`, `join` and `account`. Listings live at `/food/<name>/` and maker pages at `/maker/<name>/`.
3. Upload and activate **larderwick.zip** under **Appearance → Themes → Add Theme → Upload Theme**.
4. Optional, on a test site only: turn on *Discourage search engines* under **Settings → Reading**, then go to **Larderwick → Sample data → Load sample data**. Remove the samples from the same screen before going live.
5. To give someone moderation access without full admin, create them a user with the **Moderator** role.

## Local verification

The flows below were run end to end against the local copy:

1. Sign up as a maker who holds a home processor registration. Check that the cheese category is closed, list a jam with a photo, and check it stays hidden until approved in **Larderwick → Moderation**.
2. As a buyer, order 3 jars of a 5-jar batch. Check the gauge drops to 2, and that a second buyer can't order 3. Decline one order as the maker and check the jars come back.
3. Confirm and complete an order, post a review as the buyer, approve it as a moderator, and check that a second review for the same order is refused.
4. Book 2 seats at a tasting, cancel, and check the seats return.
5. Sign up as a shop, verify it as a moderator, and order 2 cases. Check the stock drops by the case size and the order records the wholesale price.

## Adapting it and launching

- **Another region:** edit `LWK_TOWNS` and `LWK_REGION` in [larderwick-market.php](wp-content/plugins/larderwick-market/larderwick-market.php), replace the Hudson Valley copy in the theme templates, and set the timezone.
- **Licences and categories:** `LWK_CATEGORIES` and `LWK_LICENCES` follow New York's rules for home processors, Article 20-C kitchens, dairy plants and USDA-inspected meat. Replace them with your state's rules, and have someone who knows them check the wording.
- **Business rules:** constants at the top of the plugin set diet tags, delivery and shipping fees, the 12-listing limit, the 21-day order window and the 60-day booking window.
- **Before public launch:** set up HTTPS, working email for password resets and notifications, backups, and spam protection on sign-up. Publish terms, a privacy policy and food safety requirements for makers, and check cottage food and shipping rules. Leave logged-in pages out of full-page caching. Add a payment provider if Larderwick should collect money, then turn indexing back on.

[Design notes, motion and asset credits](wp-content/themes/larderwick/CREDITS.md) · [Sample photo credits](wp-content/plugins/larderwick-market/samples/credits.txt)
