# Furrowkin

Furrowkin is a WordPress marketplace for independent farms. The starter market serves the Hudson Valley in New York, uses US dollars and offers pickup requests with payment directly to the farm.

## Local preview

[Visit Furrowkin](http://localhost/wordpress-templates/furrowkin-farm-market/furrowkin/) or open [WordPress administration](http://localhost/wordpress-templates/furrowkin-farm-market/furrowkin/wp-admin/). WampServer needs Apache and MySQL running. The database is `wp_furrowkin`. The local configuration and administrator credentials are excluded from the repository. The local administrator sign-in is in the Windows user profile in `furrowkin-local-admin.txt`.

The local demo has four fictional farms, sixteen sample listings and four example reviews. Sample sellers do not monitor messages. To try both sides, sign up as a new seller and use a separate browser profile as a buyer. WordPress search visibility is disabled on this demo.

## Install on another WordPress site

1. Use a fresh WordPress installation with PHP 8.1 or later. Select **Settings → Permalinks → Post name**, **Settings → Reading → Your latest posts** and the **New York** timezone under General.
2. Install and activate `furrowkin-market.zip` using **Plugins → Add Plugin → Upload Plugin**. It creates the marketplace roles, post types and pages. Reserve the page slugs `farms`, `how-it-works`, `produce-prices`, `farm-reviews`, `saved`, `join`, `login` and `account` for the marketplace.
3. Install and activate `furrowkin.zip` using **Appearance → Themes → Add Theme → Upload Theme**. The source is in `furrowkin/wp-content/themes/furrowkin` and `furrowkin/wp-content/plugins/furrowkin-market`.
4. For an empty test site only, run `wp furrowkin sample` from the WordPress root to populate the fictional catalog. Skip this on a public store. New sites start without demo data.

## Operate the market

- Sellers can use **Sell on Furrowkin** to register. Under **My account**, complete the farm profile, choose recurring pickup days and submit products with a price, unit and photo. Existing buyers can open a seller profile. Profile and listing changes go back to the review queue.
- Administrators open **Farms**, **Produce** and **Farm reviews** in WordPress. Select a pending entry to inspect the submission and choose **Publish** to approve. Set an item to draft to hide it. A farm must be published before its produce can appear. Administrators can inspect requests and replies under **Conversations**.
- Buyers can browse by product, farm, town, price, rating and pickup day. Hearts save items on this device for guests and to the account for members. Choose a listing, date within the next fourteen days and quantity. **Request pickup** creates a conversation with the seller. **Message the farm** opens an enquiry without a reservation.
- Both parties check **My account → Bookings & messages** for replies. The seller confirms or declines a request and marks it collected after handoff. A buyer can cancel before pickup and submit one review after collection. Each review needs administrator approval. Availability is confirmed manually. There is no automatic stock deduction, payment gateway or delivery service.
- Public discovery pages include [price comparison](http://localhost/wordpress-templates/furrowkin-farm-market/furrowkin/produce-prices/), [reviews](http://localhost/wordpress-templates/furrowkin-farm-market/furrowkin/farm-reviews/) and [pickup booking](http://localhost/wordpress-templates/furrowkin-farm-market/furrowkin/how-it-works/). Real listings include Product and Offer structured data. Guest filters and private pages use noindex.

## Before public launch

Use HTTPS, real farm information, working WordPress email for password recovery, registration abuse protection and appropriate policies for the marketplace. Enable search visibility when the live catalog is ready. Keep the example site separate from real orders. The sample names, images and ratings are illustrative. For another region, adapt `FK_TOWNS` and `FK_UNITS` in the plugin, timezone, pricing, currency and regional text in the theme.

## Design and assets

The original field-and-sun logo is in `assets/mark.svg`. The scenic photos, category paintings and sample product imagery are AI-generated and exported as local WebP assets. DM Sans and Fraunces are bundled with their licenses via Fontsource. No remote font or imagery requests are needed.

The interaction references were [Turo](https://turo.com/) for location and pickup planning, [Taskrabbit](https://www.taskrabbit.com/) for service categories and provider discovery, [StockX](https://stockx.com/) for browsable product and pricing grids and [Faire](https://www.faire.com/) for product and seller discovery.
