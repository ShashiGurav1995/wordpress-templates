# Brimloop: a refillable home-cleaning storefront

**Brimloop** is an original WooCommerce theme with a companion plugin for a shop that sells plant-powered household cleaners in forever bottles, then keeps them topped up with tablets, pouches and concentrates. The name joins a bottle *brim* with a *loop*: fill it, use it, fill it again. The logo is a rounded bottle with a looping refill arrow. The brand idea is *made to stay out of the bin*.

| Folder | What it is |
|---|---|
| `brimloop/` | The theme. Contains the design, templates, WooCommerce overrides, SEO meta and structured data, the refill finder quiz, catalogue filters, the compare tray and the original SVG bottle illustrations. |
| `brimloop-core/` | The plugin. Contains the refill-specs admin fields, the scent taxonomy, consultation and workshop booking, the compare table, the review hub, order tracking with a "Shipped" status and email, branded order emails, the newsletter and one-click demo setup. |
| `brimloop.zip`, `brimloop-core.zip` | Upload-ready packages. |

## How the reference sites shaped it

The design borrows patterns from each reference site. No branding, copy or assets were copied.

- **Grove Collaborative**: forever bottles plus refills, the **Refill Club** delivery every 8 weeks with skip and pause, and "plastic saved" shown on every refill.
- **Warby Parker**: a 3-question **refill finder**, a free 30-minute **refill-plan video call**, and short, plain-language promises.
- **Patagonia**: the **Refill Promise** (bottles for life, pouches back free, plastic-free shipping) and a mission band in deep green.
- **Etsy**: dense filters, removable filter chips, star ratings on cards and a store-wide reviews page you can filter by rating.

## MVP feature map

| Requirement | Where it lives |
|---|---|
| Product catalogue | WooCommerce, with a custom card (`woocommerce/content-product.php`) that shows the scent swatch, format, size, rating, refills per pack, plastic saved and a Compare tick. Products without a photo get an original SVG bottle, pouch, tablet or tool illustration. |
| Search and filter | `woocommerce/archive-product.php`. Filters cover **scent**, **format** (spray, liquid, concentrate, tablet, powder, bar, tool, kit), price band, 4★ and up, and in stock. There are category chips, removable filter chips and a product-only search. On desktop the filters apply automatically, and on mobile they open in a drawer. |
| Product detail | The single product page with a scent eyebrow, a **refill stats strip** (format, size, refills per pack, plastic saved), *What's inside* and *Refills & returns* tabs, and a sticky add-to-cart bar on mobile. |
| Cart and checkout | WooCommerce (classic or block checkout), plus a free-shipping progress bar, a secure-checkout note, empty-cart suggestions and a "what happens next" panel on the thank-you page. |
| Payment | Any WooCommerce gateway (Stripe, PayPal, WooPayments and others). |
| Order status | A custom **Shipped** status with a bulk action and carrier tracking fields. It sends a "your refills have shipped" email and shows a progress timeline in My Account. The **Track order** page lets guests look up an order by number and email, limited to 10 attempts per 10 minutes. |
| Reviews | WooCommerce reviews, plus a **review hub** with the average rating, a star breakdown you can filter by, pagination and shop replies. |
| Order emails | WooCommerce emails in brand colours. The processing email adds "what happens next", the completed email adds refill tips and review links, and tracking appears in every customer email. |
| Admin product management | A **Refill specs** tab in Product data (badge, format, size, refills per pack, plastic saved, works on, key ingredients, subscription flag), a *Scents* taxonomy, a column in the product list and a scent filter. |
| Responsive home and category pages | `front-page.php` and the archive template. Built mobile-first with a 16px side gutter, and checked in a real browser at 390px and 1200px wide. |

## SEO landing pages

| Page | Template | Angle |
|---|---|---|
| Book a Free Low-Waste Home Consultation | `template-booking.php` | Booking. Has a free video call, a refill-bar workshop and on-site setup for offices and schools, a booking form, an FAQ and `Service` + `Offer` + `FAQPage` schema. |
| Refill Cleaning Prices & Refill Club Subscription | `template-pricing.php` | Pricing. Has forever bottles, pay-as-you-go refills, the Refill Club and starter kits, a "what every order includes" table and `FAQPage` schema. |
| Eco Cleaning Product Reviews from Real Homes | `template-reviews.php` | Reviews. |
| Compare Refillable Cleaning Products | `template-compare.php` | Comparison. Has room tabs, highlights the lowest price and the top rating, and includes a "how to choose" guide. |
| Track Your Order | `template-track-order.php` | Customer service. Set to `noindex`. |

There are also **scent landing pages** at `/scent/lemon-leaf/`, `/mint-mineral/`, `/bergamot-garden/` and `/fragrance-free/`, and keyword-rich category descriptions (for example *"refillable kitchen cleaning products"*).

The theme outputs meta descriptions, canonical URLs, Open Graph tags, `OnlineStore` and `WebSite` (with SearchAction) schema, and breadcrumbs with `BreadcrumbList` schema. Filtered, sorted and search URLs get `noindex`. **All of this switches off automatically when Yoast, Rank Math, AIOSEO, SEOPress or The SEO Framework is active.** WooCommerce provides the product, offer and rating schema.

## Install

1. In **Appearance → Themes → Add New → Upload**, upload `brimloop.zip` and activate it.
2. In **Plugins → Add New → Upload**, upload `brimloop-core.zip` and activate it.
3. Install and activate **WooCommerce**, and let it create its default pages.
4. Go to **Tools → Brimloop setup** and click **Run setup**. This creates:
   - 8 categories, 4 scents and 21 products (bottles, refills, kits and tools, plus the Refill Club) with full refill specs
   - the consultation, pricing, reviews, compare, track-order and refill-promise pages, a static home page and a *Journal* blog page
   - 3 starter journal posts and all three menus
   - default shipping: a flat rate, with free plastic-free delivery over the threshold
5. Go to **Appearance → Customize → Brimloop store** to edit the announcement bar, hero text, free-shipping threshold, workshop and Refill Club prices, contact details, refill-bar address, social links and the home page meta description.

## Shortcodes (from Brimloop Core)

| Shortcode | Purpose |
|---|---|
| `[brimloop_booking]` | Consultation and workshop booking form. Closed days and full slots are blocked live, and capacity is checked per session type. The customer and admin both get an email. |
| `[brimloop_compare group="kitchen" limit="4" tabs="1"]` | Comparison table. Also accepts `?ids=1,2,3` from the compare tray and `?group=slug`. |
| `[brimloop_reviews per_page="12"]` | Review hub. Accepts `?stars=5`. |
| `[brimloop_track_order]` | Guest order lookup. |

Bookings appear under **Consultations** in the admin menu, with newsletter **Subscribers** (with CSV export) beneath them. Changing a booking to *Confirmed* or *Cancelled* emails the customer, and you can add a video joining link. You can customise the plugin with these filters: `brimloop_booking_types` (label, price, capacity, max seats), `brimloop_booking_slots`, `brimloop_booking_workdays`, `brimloop_carriers`, `brimloop_pricing_plans`, `brimloop_price_buckets` and `brimloop_default_categories`. Hook `brimloop_new_subscriber` to send signups to Mailchimp, Klaviyo or a similar service.

## Before launch

- [ ] **Remove the sample reviews** (Tools → Brimloop setup). They are only for previewing the design, and publishing invented reviews misleads customers and is illegal in many countries.
- [ ] Add real product photos. The SVG illustrations are fallbacks.
- [ ] Check every **plastic saved** figure and ingredient list. Environmental claims must be accurate and supportable (for example under the FTC Green Guides or the UK CMA Green Claims Code).
- [ ] Replace the template copy about bottle replacement, free pouch returns, response times and refunds with your real policies.
- [ ] The Refill Club product is a normal one-off product. For true recurring billing, install WooCommerce Subscriptions (or a similar plugin) and convert it.
- [ ] Configure a payment gateway, taxes, shipping zones and the email sender domain (SPF/DKIM).
- [ ] Add privacy, terms and returns pages and link them in the footer menus.
- [ ] Run a trademark search on the name "Brimloop" before commercial use. The name and logo are original concepts, but they have not been cleared.

## Credits

- Fonts: [DM Serif Display](https://fonts.google.com/specimen/DM+Serif+Display) and [DM Sans](https://fonts.google.com/specimen/DM+Sans) from Google Fonts (SIL Open Font License).
- The logo, icons, hero scene and product illustrations are original inline SVG made for this template.
- Licence: GPL-2.0-or-later.
