# Cairnwild Outfitters: Outdoor Adventure Gear Shop

An original WooCommerce theme and companion plugin for a **niche outdoor adventure gear shop**. It keeps a deliberately small, guide-tested range and makes buying simple. It is built to launch as a narrow MVP and grow.

**Brand:** *Cairnwild Outfitters.* A cairn is the stack of stones that marks a trail. The logo shows three cairn stones in front of a ridge with an ember sun (`cairnwild/assets/img/logo.svg`, `favicon.svg`). Palette: pine `#1e3a2f`, ember `#e2622b`, sand `#f3ede1`, basalt `#1b211e`. Type: Archivo + Inter.

```
cairnwild-outdoor-gear/
├── cairnwild/          ← theme   (wp-content/themes/)
└── cairnwild-core/     ← plugin  (wp-content/plugins/)
```

## Patterns adapted from the reference sites

| Reference | Pattern adapted for Cairnwild |
|---|---|
| Etsy | Search with a department scope as the main header element; circular "Shop by adventure" category tiles; curated discovery |
| Chewy | Promo announcement bar; free-shipping progress meter in the cart; "Refuel on repeat" band for fuel, food and filters; slide-out cart that opens on add-to-cart |
| Bookshop.org | Guide-curated "Field notes" kit lists with a named curator; editorial blog |
| Grove Collaborative | "Build your kit" bundles with savings; values (repair, plastic-free, 1% for trails); calm, trustworthy layout |

## MVP feature map

| Requirement | Where it lives |
|---|---|
| Product catalogue | WooCommerce plus theme cards (spec line, Guide-tested badge, Compare tick) |
| Search / filter | Header search scoped by category; shop sidebar filters for category, price ranges, 4★ & up, in stock and deals. Mobile filter drawer. Add widgets to the *Shop filters* area to replace the built-in filters. |
| Product detail | Spec chips under the price, Specs tab, buying perks, Compare button, rating breakdown above reviews |
| Cart | Slide-out cart drawer (AJAX), free-shipping meter, step indicator on cart and checkout |
| Checkout & payment | WooCommerce checkout (classic or blocks), styled. Payments come from any WooCommerce gateway (Stripe, PayPal, WooPayments…). |
| Order status | `[cairnwild_order_status]`: guest lookup by order number + email, 3-step timeline, tracking number. Carrier and tracking fields on the admin order screen (HPOS-compatible). Tracking also shows in My Account. |
| Order emails | WooCommerce emails, plus one-click Cairnwild colours, a status note for each email type, tracking, a "Track your order" link and a review request on completed orders |
| Reviews | WooCommerce reviews, rating histogram, a reviewer prompt asking for trip details, and real store-wide rating plus recent reviews on the homepage |
| Admin product management | WooCommerce products, plus a **Gear specs** tab (weight, capacity, temperature, seasons, packed size, materials, best for, warranty, guide tested) and a weight/capacity column in the product list |
| Booking + pricing | `[cairnwild_rental_pricing]` cards plus `[cairnwild_booking]` request form with a live estimate. Requests are saved under **Bookings**, with an admin email, a customer receipt and an automatic email when you mark a booking Confirmed or Cancelled. |
| Comparison | Compare ticks on cards and product pages feed a floating tray and `[cairnwild_compare]`, which flags "Lightest", "Best value" and "Top rated" |
| Responsive home/category pages | Mobile-first layouts, off-canvas menu and filters, category hero with sub-category chips, and buying-guide copy below the grid |

## SEO angle: outdoor gear + booking, pricing, reviews and comparison

- **Comparison pages:** *Best Backpacking Tents Compared* uses `[cairnwild_compare category="tents-shelter" limit="3"]` plus editorial copy. Clone it for packs, bags and stoves. Personal `?ids=` comparisons are set to `noindex`.
- **Booking/pricing page:** *Gear Rentals & Skills Clinics* has visible prices aimed at "tent rental near me" style searches.
- **Category pages:** keyword-led titles ("Shop Tents & Shelter – Trail-Tested Outdoor Gear"). The first paragraph of the category description is the intro; later paragraphs render as a "Buying guide" under the products.
- **Structured data:** WooCommerce Product + Breadcrumb, enriched with spec `additionalProperty` and `weight`; OnlineStore + WebSite SearchAction; FAQPage on the homepage; ItemList on comparison tables.
- Meta description and Open Graph tags are built in. They switch off automatically when Yoast, Rank Math, AIOSEO, SEOPress or The SEO Framework is active.
- Filtered and sorted shop URLs are set to `noindex, follow` to avoid thin duplicates.

## Install

1. Copy `cairnwild/` to `wp-content/themes/` and `cairnwild-core/` to `wp-content/plugins/`.
2. Install and activate **WooCommerce**, then activate the theme and **Cairnwild Core**.
3. Go to **Cairnwild → Setup** and run:
   1. **Create starter pages:** Compare, Tents Compared, Rentals, Track Order, Shipping & Returns, Fit Guide. This also sets a static homepage and a *Field Notes* blog page.
   2. **Import starter catalogue:** 8 categories with buying-guide copy and 13 products with specs and photos.
   3. **Brand order emails.**
4. Under **Appearance → Customize → Cairnwild Outfitters**, set the announcement, hero, free-shipping threshold and contact details.
5. Optional: **Appearance → Menus** has *Category bar*, *Footer: Shop / Help / Company*. Sensible fallbacks show until you assign menus.
6. Set up a payment gateway and shipping zones (WooCommerce → Settings). Match the free-shipping rule to the theme's meter threshold.

Requires WordPress 6.3+, PHP 7.4+ and WooCommerce 8+. The plugin declares HPOS and Cart/Checkout Blocks compatibility.

## Before launch: replace placeholder content

- **Photos** are hot-linked from Unsplash (free licence) until you upload your own. The importer downloads copies into the Media Library.
- **Brand claims** such as "30+ nights of testing", "1,200+ items repaired", "1% for trail crews", repair and returns terms, and rental prices (filter `cairnwild_booking_services`) are template copy. Edit them to match what your business actually does.
- **Social proof:** the homepage rating and review quotes come from your real WooCommerce reviews. Sample quotes (labelled "Sample review (demo content)") appear only before any product is published. Once you have products the section stays hidden until real reviews exist. The Customizer rating override is only for a rating you can verify, such as from a third-party review platform.
- **Newsletter** emails are stored by the plugin (CSV export on the Setup screen). Hook `cairnwild_new_subscriber` to send them to your email platform.

## Developer hooks

`cairnwild_categories`, `cairnwild_faqs`, `cairnwild_spec_fields`, `cairnwild_booking_services`, `cairnwild_lookup_order_id` (custom order-number plugins), `cairnwild_new_subscriber`.
