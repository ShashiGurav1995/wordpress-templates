# Crumbwright — Specialty Baking Pantry

An original WooCommerce-first WordPress theme and companion plugin for a focused **specialty baking ingredients store**. It is built as a narrow MVP: about 30 serious ingredients, a simple buying flow, and SEO landing pages for **booking, pricing, reviews and comparison**.

**Brand:** *Crumbwright* (a "wright" is a maker, so a maker of good crumb). The logo is an ear of wheat that curls into a **C**, with a sugar sparkle in its open side, set on a cocoa-brown tile. The tagline is "Specialty Baking Pantry". The palette is cocoa, caramel, butter, flour cream, raspberry and pistachio. Headings use Young Serif and body text uses Instrument Sans.

```
crumbwright-baking-pantry/
├── crumbwright/          ← theme   (wp-content/themes/crumbwright)
├── crumbwright-core/     ← plugin  (wp-content/plugins/crumbwright-core)
├── crumbwright.zip       ← theme, ready for Appearance → Themes → Upload
└── crumbwright-core.zip  ← plugin, ready for Plugins → Add New → Upload
```

## Install

1. Install and activate **WooCommerce**, and let it create its default pages.
2. Upload `crumbwright.zip` under Appearance → Themes → Add New → Upload, then activate **Crumbwright**.
3. Upload `crumbwright-core.zip` under Plugins → Add New → Upload, then activate **Crumbwright Core**.
4. Go to **Tools → Crumbwright Setup → Create demo store**. One click creates:
   - 9 departments, 6 dietary labels and 6 bake types
   - 30 specialty ingredients with baker details (origin, key spec, pack size, net grams for unit price, storage, shelf life, allergens, heat-sensitive flag, baker's notes), plus 6 hidden Pantry Box plan products
   - sample reviews that include a "What did you bake?" answer, and 3 journal posts
   - the Classes (booking), Pricing, Reviews, Compare, Track Order, Shipping & Cold Packs and Our Sourcing pages, each with an SEO excerpt
   - the category bar and footer menus, a static front page, and branded email colours
5. Click **Tools → Crumbwright Setup → Finish store setup**: it enables Cash on delivery and Bank transfer, switches Cart/Checkout to the classic templates the theme styles, publishes Privacy, Returns, Terms and Contact pages, and adds them to the Help menu.
6. Under WooCommerce → Settings, set up card **Payments** (WooPayments, Stripe or PayPal), **Shipping** (the copy assumes a $6.95 flat rate, free shipping over $59, and local pickup) and **Tax**.
7. Optional: under Appearance → Customize → *Crumbwright storefront*, edit the announcement bar, the hero copy and the free-shipping threshold. The threshold drives the copy and the cart progress bar. Set the real free-shipping rule in WooCommerce → Shipping.

## What's included

| Requirement | Where it lives |
|---|---|
| Responsive home page | `front-page.php` has these sections: hero with a live price-per-100 g tag, department circles, "What are you baking?" tiles, pantry favourites, Pantry Box band, baker lists, "Know where it grew" origins, Bake Lab classes, compare teasers, review summary, stats, journal and newsletter |
| Category pages and catalogue | `woocommerce.php` and `woocommerce/content-product.php` show department artwork and descriptions, and a card grid. Each card has dietary pills, the key spec and pack size, rating, price **and price per 100 g**, a ❄ heat-sensitive marker, a Restock label, badges and Compare. Dietary and bake-type archives (`/dietary/vegan/`, `/bake/viennoiserie/`) work as indexable landing pages |
| Search and filters | Header search can be limited to a department, and an exact SKU jumps straight to the product. The sidebar filters by department, dietary need (all chosen labels must match), bake type, price, rating, in stock, and "ships any weather". It has removable chips, becomes a drawer on mobile, works without JS, and filtered URLs are set to `noindex` |
| Product detail | Origin line, dietary pills, unit price, spec chips, a **bulk price table**, Compare, "Ask a pastry chef", trust list (heat-safe shipping, free-shipping threshold, Restock, Bake-Happy Promise), and *Baker's notes* and *Specs & allergens* tabs |
| Cart, checkout and payment | WooCommerce cart and checkout, classic or blocks, with Crumbwright styling and a free-shipping progress bar. **Bulk savings** (5% off 3+ of an item, 10% off 6+) and a **summer cold-pack fee** for heat-sensitive items are calculated server-side. Cart lines say "Add 1 more for 5% off". Any WooCommerce payment gateway works |
| Order status | A new **Shipped** status with a bulk action, carrier and tracking fields, and a 4-step tracker (Order received → Weighed & packed → Shipped → In your kitchen) on the thank-you, My Account and guest tracking pages |
| Order emails | Brand colours and styles. Customer emails get a "What happens next" block and a seasonal baker's tip. A **Shipped** email adds tracking and a "chocolate on board" note. The admin email gets a **packer note** that lists the heat-sensitive items, plus booking request, confirmation and cancellation emails |
| Reviews | Native WooCommerce reviews with the verified-owner label and a "What did you bake?" field. There is also a store-wide review wall with a rating histogram and filters by department and rating, and the store's AggregateRating appears in home-page schema |
| Admin product management | A *Baker details* product tab, Dietary and Bake type taxonomies, a "Key spec / unit price" column, dietary and heat-sensitive filters on the product list, and a **Bake pulse** dashboard widget (orders to pack, orders needing cold packs, orders in transit, upcoming bookings, lowest stock) |
| SEO | Page excerpts are used as meta descriptions, with Open Graph and Twitter tags, and Store, WebSite, SearchAction and AggregateRating schema. Every landing page has a FAQ with FAQPage schema. Filtered and sorted views and shopper comparisons are `noindex`. All of this turns off automatically if Yoast, Rank Math, AIOSEO, SEOPress or The SEO Framework is active |

### SEO landing pages (page templates)

| Template | Target intent |
|---|---|
| **Booking**: classes and chef consults | "baking classes near me", "croissant class", "sourdough starter help". It offers 5 sessions, each with a **seat capacity** (1-to-1 consults, 6-seat clinic, 8-seat lamination class) and its own time slots. It overbooks nothing, uses a honeypot, and sends confirm/cancel emails. Bookings are stored under **Bookings** in wp-admin |
| **Pricing**: Pantry Box, bulk savings and shipping | "baking ingredient subscription box", "vanilla bean price per gram". It has a monthly/quarterly toggle and links each plan to its product by SKU. It also shows the bulk tier table, a per-100 g vanilla comparison and the shipping rates |
| **Reviews** | "Crumbwright reviews", "best couverture chocolate for baking reviews" |
| **Compare** | "dutch process vs natural cocoa", "vanilla paste vs extract", "bread flour vs 00 vs T65". It has a shopper-built comparison of up to 4 products (the "+ Compare" tray), three editorial head-to-heads with verdicts, and a label guide (protein %, W, T number, bloom, fold, DE) |
| **Order status** | Guest order lookup with a progress tracker |

Shortcodes (they can be used on any page): `[crumbwright_booking]`, `[crumbwright_plans]`, `[crumbwright_bulk_table]`, `[crumbwright_reviews per_page="12"]`, `[crumbwright_compare skus="SKU1,SKU2" shopper="no"]`, `[crumbwright_order_status]`.

## What was borrowed from the reference sites

These are patterns only. All code, copy, artwork and branding here are original.

- **Patagonia**: a mission-led storefront. Every product shows where it comes from ("Know where it grew", the *Our Sourcing* page), the copy is plain and confident, and there is a no-fuss promise (Bake-Happy Promise).
- **Etsy**: circular department tiles, small-batch producer badges ("Small batch", "Maker made"-style labels), and editor-picked collections.
- **Chewy**: department-scoped header search, a category bar, "Restock & save" (their Autoship idea), a free-shipping threshold with a progress bar, and a sticky header with a live cart count.
- **Bookshop.org**: shopping lists curated by named staff ("Inès · Head pastry chef — My croissant pantry"), and an editorial journal alongside the store.

## Notes

- **Images:** to avoid licensing problems, the theme uses no stock photos. Products and departments without photos get built-in SVG illustrations matched to their department (flour sack, leavening tin, chocolate bar, vanilla bottle, sugar jar, nut pouch, sprinkle shaker, pastry tub, gift box). Upload product or category photos and they replace the illustrations automatically.
- **Unit price:** set *Net quantity (g or ml)* in the Baker details tab. Price per 100 g/ml is then shown on cards, product pages, comparisons and in the admin list.
- **Heat-sensitive items:** tick *Heat-sensitive* to get the ❄ marker, the cold-pack notice, the summer fee and the packer note. The warm months (May–September by default) and the fee ($3.95) can be changed with the `crumbwright_warm_months` and `crumbwright_cold_pack_fee` filters.
- **Subscriptions:** Pantry Box plan products are hidden simple products, so checkout works out of the box. For true recurring billing, add WooCommerce Subscriptions and convert the `CW-PLAN-*` products. The pricing grid keeps working because it finds plans by SKU. The member discounts in the sample plan copy, and "Restock & save 10%", need that plugin (or your own rule) before they apply automatically.
- **Newsletter & contact (custom tables):** sign-ups (with an "I mostly bake…" interest and the form they came from) are stored in `{prefix}cw_subscribers`; messages from the Contact page (`[crumbwright_contact]`) go to `{prefix}cw_messages`. Both are created by `includes/db.php` (dbDelta, versioned by `crumbwright_core_db_version`) and managed under **Crumbwright → Messages / Subscribers** in wp-admin, with CSV export. Connect Mailchimp or Klaviyo with the `crumbwright_newsletter_subscribed` hook.
- **Extending:** you can filter `crumbwright_booking_services`, `crumbwright_booking_slots`, `crumbwright_bulk_tiers`, `crumbwright_bulk_eligible`, `crumbwright_plans`, `crumbwright_carriers`, `crumbwright_email_tip` and `crumbwright_kind_map`.
- Compatible with WooCommerce HPOS and the Cart/Checkout blocks. Requires WordPress 6.2+, PHP 7.4+ and WooCommerce 8+.
- Before launch, replace the sample copy with your own: sourcing stories, stats, the kitchen address on the booking page, shipping rates and the Bake-Happy Promise.
