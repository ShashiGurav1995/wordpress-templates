# Batchfolk

[Open the WampServer preview](http://localhost/wordpress-templates/Specialty-food-maker-marketplace/) or [manage the site](http://localhost/wordpress-templates/Specialty-food-maker-marketplace/wp-admin/).

The installed preview uses the batchfolk_market database, WordPress 7.2, the Batchfolk theme and Batchfolk Market plugin. The preview includes seven fictional makers, twelve foods and illustrative reviews. The admin owns all demo maker profiles and receives their requests. Each new maker receives requests for their own listings. Prices are USD and the site timezone is America/Los_Angeles.

## Install on a separate WordPress site

1. Use a fresh site with PHP 8.2 or newer. Set Permalinks to Post name and Reading to Your latest posts.
2. Under Plugins → Add Plugin → Upload Plugin, install and activate `batchfolk-market.zip`. Activation creates the buyer and maker roles, data types and marketplace pages. Keep the slugs shop, compare, makers, saved, bag, account and our-story.
3. Under Appearance → Themes → Add Theme → Upload Theme, install and activate `batchfolk.zip`.
4. To add fictional preview content on a development site, run `wp eval-file wp-content/plugins/batchfolk-market/demo.php` once from the WordPress root. Skip this step on a live site. The ZIPs contain code and assets only. Existing accounts, orders and uploaded files remain in the original installation.
5. Before opening to buyers, configure your domain, HTTPS, time zone, outgoing email for WordPress password resets, and privacy terms. Exclude sign-in, dashboard, booking and form responses from page caches. Replace all demo makers, foods and sample reviews before accepting real requests.

## Manage the market

- A seller signs up through Sell on Batchfolk, adds a pickup city and story, and submits listings from the maker dashboard. A buyer can also create a maker profile later.
- Administrators publish or return profiles and listings to draft under Makers and Foods. An approved food is visible in the store while its maker is published. Each listing needs a maker, category, price, pack size, photo and description. Reviews wait for approval under Comments.
- Visitors can search by food, maker or city. The shop filters by pickup city, category, maximum price and minimum rating. Compare prices shows pack sizes, ratings and pickup locations. Saved items and bags use browser storage on the current device.
- Buyers sign in to send enquiries, write reviews and book a preferred future pickup date. Requests are grouped by maker. Each party can reply in Account. Makers can confirm or decline a pending pickup and buyers can cancel while it is pending. Administrators can inspect the conversation under Pickup requests.
- This version coordinates bookings by message. A request does not reserve inventory. The maker arranges the exact pickup time and payment directly. There is no payment processor, shipping integration or automatic email notification for messages.
- The homepage and comparison page have search titles and descriptions. Product pages include Product and Offer JSON-LD. Only non-demo products with approved ratings include aggregate ratings.

## Design and assets

The layout references marketplace discovery patterns from [StockX](https://stockx.com/), [Faire](https://www.faire.com/), [Airbnb](https://www.airbnb.com/) and [Etsy](https://www.etsy.com/). The original sun and loaf mark is in `wp-content/themes/batchfolk/assets/mark.svg`. DM Sans and DM Serif Display are served locally with their license files. The hero supports navigation buttons, touch swipes and reduced motion.

[Image generation prompts and output paths](wp-content/themes/batchfolk/ARTWORK.md) · [Theme preview](wp-content/themes/batchfolk/screenshot.png)
