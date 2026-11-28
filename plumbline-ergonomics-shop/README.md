# Plumbline: a home office ergonomics shop

**Plumbline** is an original WooCommerce theme with a companion plugin for a home-office ergonomics shop with a short, focused product range. The name and logo come from the plumb bob, a weight on a string that shows a true vertical. Here the bob touches a level line and forms an upright figure, which stands for the brand idea: *work aligned*.

| Folder | What it is |
|---|---|
| `plumbline/` | The theme. Contains the design, templates, WooCommerce overrides, SEO meta and structured data, the fit quiz, the fit checker and the compare UI. |
| `plumbline-core/` | The plugin. Contains ergonomic product fields, the body-focus taxonomy, fit-session booking, the compare table, the review hub, order tracking with a "Shipped" status, email branding, the newsletter and one-click demo setup. |
| `plumbline.zip`, `plumbline-core.zip` | Upload-ready packages. |

## How the reference sites shaped it

The design borrows patterns from each reference site. No branding or assets were copied.

- **Faire**: a warm editorial palette, a serif display font, and a category tile grid where one large tile leads.
- **Warby Parker**: a 3-question **fit quiz**, a free **video fit session** (in place of home try-on), a 30-night home trial and plain promises.
- **Patagonia**: the "Buy it once. Fix it forever." repair message, long warranties, spare parts sold for life and trade-in.
- **Etsy**: dense filters, removable filter chips, star ratings on product cards, and a store-wide reviews page you can filter by rating.

## MVP feature map

| Requirement | Where it lives |
|---|---|
| Product catalogue | WooCommerce, with a custom card (`woocommerce/content-product.php`). Products without a photo get an original SVG illustration. |
| Search and filter | `woocommerce/archive-product.php`. Filters cover search, category, **body focus**, price, 4★ and up, and in-stock. Active filters show as chips, and the filter panel becomes a drawer on mobile. |
| Product detail | Single product page with a **"Will it fit me?" height checker**, trust promises, an *Ergonomic specs* tab and a sticky add-to-cart bar on mobile. |
| Cart and checkout | WooCommerce (classic or block checkout), plus a free-shipping progress bar and a secure-checkout note. |
| Payment | Any WooCommerce gateway (Stripe, PayPal, Woo Payments and others). |
| Order status | A custom **Shipped** status with tracking fields on the order and a "your order has shipped" email. The **Track order** page lets guests look up an order by number and email and shows a timeline. Signed-in customers see their orders in My Account. |
| Reviews | WooCommerce reviews, plus a **Reviews page** with the average rating, a star breakdown, a rating filter and pagination. |
| Order emails | WooCommerce emails in brand colours, with "what happens next", setup tips, review links and tracking added. |
| Admin product management | WooCommerce products, plus an **Ergonomics** tab in product data (fit range, height range, capacity, warranty, trial and more) and a *Fit range* column in the product list. |
| Responsive home and category pages | `front-page.php` and the archive template. Built mobile-first with a 16px minimum side gutter. |

## SEO landing pages

Each of these is a page template under `plumbline/page-templates/`.

| Page | Template | Angle |
|---|---|---|
| Book a Free Ergonomic Fit Session | `template-booking.php` | Booking. Uses `Service` + `Offer` schema. |
| Home Office Ergonomics Pricing & Kits | `template-pricing.php` | Pricing. Shows kits, services and what every order includes, with `FAQPage` schema. |
| Ergonomic Chair & Desk Reviews | `template-reviews.php` | Reviews. |
| Compare Ergonomic Chairs, Desks & Monitor Arms | `template-compare.php` | Comparison. Highlights the best value in each row. |
| Track Your Order | `template-track-order.php` | Customer service. Set to `noindex`. |

There are also **body-focus landing pages** at `/ergonomics-for/lower-back/` and similar URLs, with their own titles and meta descriptions.

The theme adds meta descriptions, Open Graph tags, `OnlineStore` and `WebSite` (with SearchAction) schema, breadcrumbs and `FAQPage` schema. Filtered and search URLs get `noindex`. **All of this switches off automatically when Yoast, Rank Math, AIOSEO, SEOPress or The SEO Framework is active.** Product, offer and rating schema come from WooCommerce.

## Install

1. In **Appearance → Themes → Add New → Upload**, upload `plumbline.zip` and activate it.
2. In **Plugins → Add New → Upload**, upload `plumbline-core.zip` and activate it.
3. Install and activate **WooCommerce**.
4. Go to **Tools → Plumbline setup** and click **Run setup**. This creates:
   - 8 categories, 5 body-focus areas and 17 products (3 of them kits) with ergonomic specs
   - the booking, pricing, reviews, compare and track-order pages, a static front page and the menus
   - 3 starter setup guides
   - default shipping: a flat rate, with free shipping over the threshold
5. Go to **Appearance → Customize → Plumbline store** to edit the announcement bar, hero text, free-shipping threshold, trial length, consultation price, contact details and the home page meta description.

## Shortcodes (from Plumbline Core)

| Shortcode | Purpose |
|---|---|
| `[plumbline_booking]` | Booking form for fit sessions. Weekend days and taken slots are blocked, and the customer and admin both get an email. |
| `[plumbline_compare group="chairs" limit="4" tabs="1"]` | Comparison table. Also accepts `?ids=1,2,3` in the URL, which is what the "Compare" ticks on product cards produce. |
| `[plumbline_reviews per_page="12"]` | Review hub. Accepts `?stars=5` in the URL. |
| `[plumbline_track_order]` | Guest order lookup, limited to 10 attempts per 10 minutes. |

Fit-session bookings appear under **Fit sessions** in the admin menu. Changing a booking to *Confirmed* or *Cancelled* emails the customer, and you can attach a video link. Time slots and working days can be changed with the `plumbline_booking_slots` and `plumbline_booking_workdays` filters. Pricing-page kits can be changed with `plumbline_pricing_plans`.

## Before launch

- [ ] **Remove the placeholder reviews** (Tools → Plumbline setup). They are only for previewing the design, and publishing invented reviews is misleading.
- [ ] Add real product photos. The SVG illustrations are fallbacks.
- [ ] Configure a payment gateway, taxes, shipping zones and the email sender domain (SPF/DKIM).
- [ ] Add privacy, terms and returns pages and link them in the footer menus.
- [ ] Replace the demo contact details and the template copy about warranties and trial lengths with your real policies.
- [ ] Run a trademark search on the name "Plumbline" before commercial use. The name and logo are original concepts, but they have not been cleared.

## Credits

- Fonts: [Fraunces](https://fonts.google.com/specimen/Fraunces) and [Manrope](https://fonts.google.com/specimen/Manrope) from Google Fonts (SIL Open Font License).
- The logo, icons and product illustrations are original inline SVG made for this template.
- Licence: GPL-2.0-or-later.
