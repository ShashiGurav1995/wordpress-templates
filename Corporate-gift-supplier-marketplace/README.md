# Bowfolk

Bowfolk is a WordPress marketplace for corporate gifts. Independent suppliers quote bulk orders in USD. A buyer accepts a quote to book the order and arranges payment directly with the supplier.

## Local preview

- [Storefront](http://localhost/wordpress-templates/Corporate-gift-supplier-marketplace/)
- [WordPress administration](http://localhost/wordpress-templates/Corporate-gift-supplier-marketplace/wp-admin/)
- [Compare gifts](http://localhost/wordpress-templates/Corporate-gift-supplier-marketplace/compare/)
- [Supplier directory](http://localhost/wordpress-templates/Corporate-gift-supplier-marketplace/suppliers/)
- [Supplier reviews](http://localhost/wordpress-templates/Corporate-gift-supplier-marketplace/reviews/)

The WampServer installation uses its own database, bowfolk_market. Local administrator credentials are stored outside the project in the Windows user's home directory in `bowfolk-local-access.txt`. Keep this file private. The preview discourages search engine indexing and uses an example administrator email address. Its six suppliers, 12 gifts, 10 reviews and sales badges are fictional. The sample suppliers do not reply.

## Install on a fresh WordPress site

1. Use PHP 8.1 or newer and MySQL or MariaDB with named lock support. Configure WordPress permalinks to **Post name** with working rewrite rules. Leave the homepage set to the latest posts.
2. Upload `bowfolk-downloads/bowfolk-market.zip` under Plugins and activate it. The plugin creates roles and marketplace pages. Use a fresh site to avoid reusing existing page slugs.
3. Upload `bowfolk-downloads/bowfolk.zip` under Appearance → Themes and activate it. Keep Bowfolk Market active when using this theme.
4. For a test catalog only, run `php wp-content/plugins/bowfolk-market/demo.php` from the installation root. Use an empty catalog. This optional CLI script seeds example accounts and listings once. Skip it on a live site.

The ZIPs exclude WordPress core, configuration, uploads and database records. The plugin stores records in WordPress posts and metadata. Keep the database and uploads when migrating real marketplace records.

## Run a booking

1. Register as a supplier. Enter a public company name, location and description. Open **List a gift**, supply one photo and the order details, and submit it.
2. As an administrator in another browser session, review the pending **Suppliers** and **Gifts** records. Inspect **Marketplace details** below the editor. Publish both to show the gift, or move a submission to Trash. The supplier can withdraw a gift from My account.
3. Register a buyer in another session. Filter by category, budget per gift, quantity, rating and lead time. Hearts save gifts in that browser. Open Saved gifts to compare at least two.
4. On a gift page, request a quote. Give a quantity, delivery date and message. Open **My account** for private messages and booking status. The supplier replies with a total that includes taxes, customization and shipping. Messages are available on site. Email notifications are outside this MVP.
5. The buyer accepts the quote to book. Either participant can cancel before completion. The supplier marks a delivered order complete. The buyer can then submit one review. Publish it from **Gift reviews** to update the supplier's rating. Administrators can inspect conversations under **Bookings**.

## Search and launch

Gift pages provide product and offer structured data. The directory, individual supplier pages, pricing catalog, reviews and comparison page are intended for discovery. Account, saved and filtered views are excluded from indexing. The preview's site-wide visibility setting takes precedence. For production use real business records, change the administrator email, configure HTTPS and password reset email, and review the site's indexing, privacy, cancellation and payment arrangements. No card payment, stock reservation, shipping integration or tax calculation is included.

## Design and checks

The theme uses an original SVG bow, local DM Sans and Source Serif 4 fonts with their licenses, and local WebP photography. [Artwork notes](ARTWORK.md) include the generation prompts. The hero, category icons, gift photos, favorites and dialogs use CSS animation with reduced-motion support.

The local Chrome checks covered layout widths from 320 to 1920 pixels, signup for both roles, photo submission, admin publication, filters and search, saves, comparison, messaging, quote acceptance, completion, review moderation and a signed-out conversation request. The PHP files were syntax checked. The shared WampServer PHP opcode cache reported full during testing, so some local WordPress requests were slow. No global server settings were changed.
