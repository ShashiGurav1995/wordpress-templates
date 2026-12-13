# Rovefold

An independent fashion resale marketplace for one-off pieces. Rovefold pairs a responsive WordPress theme with a companion marketplace plugin. The red folded R, wordmark treatment, and storefront design were made for this project.

## Open the local demo

- [Storefront](http://localhost/wordpress-templates/rovefold-fashion-resale/rovefold/)
- [Moderation queue](http://localhost/wordpress-templates/rovefold-fashion-resale/rovefold/wp-admin/admin.php?page=rovefold)
- [Seller signup](http://localhost/wordpress-templates/rovefold-fashion-resale/rovefold/sell/)
- [Buyer signup](http://localhost/wordpress-templates/rovefold-fashion-resale/rovefold/join/)

WampServer hosts the local copy in `rovefold/` using the separate `rovefold_market` database. The local administrator sign-in is stored outside the web root in `%USERPROFILE%\rovefold-local.txt`. Keep that file private. The database, WordPress core, uploaded files, and local configuration are excluded from version control.

## Install on another WordPress site

Use a fresh single-site WordPress installation with PHP 8.1 or newer and MySQL or MariaDB. Use a database connection that supports MySQL named locks. WooCommerce and build tools are unnecessary.

1. Upload **rovefold-market.zip** through Plugins → Add Plugin and activate it.
2. Upload **rovefold.zip** through Appearance → Themes → Add Theme and activate it.
3. In Settings → Reading, use the default latest posts homepage. In Settings → Permalinks, choose Post name and save.
4. Optionally select Rovefold → Moderation → Add sample inventory. The three shops and nine examples are fictional. The administrator who adds them receives their messages in the storefront inbox. Remove these shops and listings before going live.

When installing from source, copy `rovefold/wp-content/themes/rovefold` and `rovefold/wp-content/plugins/rovefold-market` to the corresponding WordPress directories. The plugin creates or reuses pages with slugs listed in `RF_PAGES`. The theme renders marketplace views for those pages, so check for conflicting page slugs before activating on an existing site.

## Try a sale

1. Create a seller account. Use a separate browser session for the administrator. Open the Rovefold moderation queue, select **Review and publish** for the seller profile and publish it.
2. As the seller, use **Sell now** to add a listing. Upload a JPEG, PNG or WebP up to 5 MB. The seller dashboard also allows withdrawing and resubmitting listings. Publish the pending listing in the moderation queue.
3. Sign up as a buyer in another browser session. Search by brand, seller or item, filter and compare. Heart selections are stored in that browser. Use a listing to ask a question or request a reservation.
4. Respond in Messages as the seller. Accepting a reservation holds the piece for one buyer. Either party can cancel an active hold. Payment, delivery and returns are agreed directly between the parties. Prices are whole US dollars with no platform commission.
5. Mark the sale completed as the seller. Submit a one-to-five-star review from the buyer conversation. Publish it in the admin queue to update seller ratings.

## Discovery

The public booking, pricing, reviews and comparison pages are linked from the footer. Individual pieces have product and offer structured data. Account and filtered pages request no indexing. Seller reviews are tied to a completed reservation recorded by the seller. Rovefold does not independently verify payment.

## Launch notes

This is a local MVP. The catalogue filters run in memory and suit a small inventory. Before public deployment, configure HTTPS, backups, transactional email for WordPress account recovery, anti-spam controls, and terms for account data, returns and payments. Registration is handled by the plugin. Add a payment service separately if integrated checkout or payouts are needed. The local admin email uses a test domain. Replace it before relying on password recovery.

## Design and assets

- [Taskrabbit](https://www.taskrabbit.com/) informed the enquiry sequence, [StockX](https://stockx.com/) the category and price browsing, [Faire](https://www.faire.com/) the independent seller directory, and [Airbnb](https://www.airbnb.com/) the reservation and saved-item interactions.
- Campaign and sample product imagery was generated for the demo. The catalog names and prices illustrate the template and do not authenticate the pictured goods.
- Sample portrait sources from Unsplash are [Studio Miri](https://images.unsplash.com/photo-1534528741775-53994a69daeb), [Off Hours](https://images.unsplash.com/photo-1500648767791-00dcc994a43e) and [The Iris Edit](https://images.unsplash.com/photo-1531123897727-8f129e1688ce). The people pictured are illustrative.
- DM Sans is bundled from [Fontsource](https://fontsource.org/fonts/dm-sans) with its SIL Open Font License in `assets/font-license.txt`. The original SVG mark and interface icons are included with the theme.
