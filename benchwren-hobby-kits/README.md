# Benchwren: a premium hobby-kit storefront

**Benchwren** is an original WooCommerce theme with a companion plugin for a shop that sells a short, curated range of premium hobby kits for adults: mechanical wood models, ship models, miniature painting, embroidery, leathercraft, terrariums and watercolour. The name joins the *workbench* with the *wren*, a small, busy bird that builds intricate nests. The logo is a wren made of flat, faceted panels, as if it had been built from a kit, perched on a workbench. The brand idea is *made to be finished*.

| Folder | What it is |
|---|---|
| `benchwren/` | The theme. Contains the design, templates, WooCommerce overrides, SEO meta and structured data, the kit finder quiz, catalogue filters, the compare tray and the original SVG illustrations. |
| `benchwren-core/` | The plugin. Contains the kit-specs admin fields, the skill-level taxonomy, build-along session booking, the compare table, the review hub, order tracking with a "Shipped" status and email, branded order emails, the newsletter and one-click demo setup. |
| `benchwren.zip`, `benchwren-core.zip` | Upload-ready packages. |

## How the reference sites shaped it

The design borrows patterns from each reference site. No branding, copy or assets were copied.

- **Grove Collaborative**: refills and consumables (paints, threads, blades) so kits keep going, the **Bench Club** monthly membership with skip and pause, and plastic-free packaging as a visible promise.
- **Faire**: discovery led by independent makers. Every kit shows the studio that designed it, there is a "Meet the makers" section, and the category grid opens with one large tile.
- **Warby Parker**: a 3-question **kit finder**, a free **live build-along** with every kit (in place of home try-on), and short, plain-language promises.
- **Patagonia**: the **Bench Promise**, which covers spare parts for life, help within one working day, and a mission band in a deep, outdoorsy green.

## MVP feature map

| Requirement | Where it lives |
|---|---|
| Product catalogue | WooCommerce, with a custom kit card (`woocommerce/content-product.php`) that shows the skill badge, designer, rating, build time, piece count, a build-along flag and a Compare tick. Products without a photo get an original SVG illustration for their craft. |
| Search and filter | `woocommerce/archive-product.php`. Filters cover **skill level**, **build time**, price band, 4★ and up, and in stock. There are category chips, removable filter chips and a product-only search. On desktop the filters apply automatically, and on mobile they open in a drawer. |
| Product detail | The single product page with a designer eyebrow, a **kit stats strip** (skill, build time, pieces, age), promises, *In the box* and *Build-along & help* tabs, and a sticky add-to-cart bar on mobile. |
| Cart and checkout | WooCommerce (classic or block checkout), plus a free-shipping progress bar, a secure-checkout note, empty-cart suggestions and a "what happens next" panel on the thank-you page. |
| Payment | Any WooCommerce gateway (Stripe, PayPal, WooPayments and others). |
| Order status | A custom **Shipped** status with a bulk action and carrier tracking fields. It sends a "your kit has shipped" email and shows a progress timeline in My Account. The **Track order** page lets guests look up an order by number and email, limited to 10 attempts per 10 minutes. |
| Reviews | WooCommerce reviews, plus a **review hub** with the average rating, a star breakdown you can filter by, pagination and studio replies. |
| Order emails | WooCommerce emails in brand colours. The processing email adds "what happens next" and a build-along button, the completed email adds build tips and review links, and tracking appears in every customer email. |
| Admin product management | A **Kit specs** tab in Product data (designer, build hours, pieces, age, finished size, in the box, tools needed, build-along flag), a *Skill levels* taxonomy, a *Kit* column in the product list and a skill-level filter. |
| Responsive home and category pages | `front-page.php` and the archive template. Built mobile-first with a 16px side gutter, and checked in a real browser at 390px and 1200px wide. |

## SEO landing pages

| Page | Template | Angle |
|---|---|---|
| Book a Hobby Kit Build-Along Session | `template-booking.php` | Booking. Has three session types, a booking form, an FAQ and `Service` + `Offer` + `FAQPage` schema. |
| Hobby Kit Prices & Bench Club Membership | `template-pricing.php` | Pricing. Has starter, signature and heirloom tiers, the membership, a "what every kit includes" table and `FAQPage` schema. |
| Hobby Kit Reviews from Real Builders | `template-reviews.php` | Reviews. |
| Compare Hobby Kits Side by Side | `template-compare.php` | Comparison. Has craft tabs, highlights the lowest price and the top rating, and includes a "how to choose" guide. |
| Track Your Order | `template-track-order.php` | Customer service. Set to `noindex`. |

There are also **skill-level landing pages** at `/skill-level/first-build/`, `/weekend-maker/` and `/master-bench/`, and keyword-rich category descriptions (for example *"wooden ship model kits for adults"*).

The theme outputs meta descriptions, canonical URLs, Open Graph tags, `OnlineStore` and `WebSite` (with SearchAction) schema, and breadcrumbs with `BreadcrumbList` schema. Filtered, sorted and search URLs get `noindex`. **All of this switches off automatically when Yoast, Rank Math, AIOSEO, SEOPress or The SEO Framework is active.** WooCommerce provides the product, offer and rating schema.

## Install

1. In **Appearance → Themes → Add New → Upload**, upload `benchwren.zip` and activate it.
2. In **Plugins → Add New → Upload**, upload `benchwren-core.zip` and activate it.
3. Install and activate **WooCommerce**, and let it create its default pages.
4. Go to **Tools → Benchwren setup** and click **Run setup**. This creates:
   - 8 categories, 3 skill levels and 19 products (18 kits and tools, plus the Bench Club membership) with full kit specs
   - the build-along, pricing, reviews, compare, track-order and bench-promise pages, a static home page and a *Build notes* blog page
   - 3 starter build-notes posts and all three menus
   - default shipping: a $6.95 flat rate, with free shipping over the threshold
5. Go to **Appearance → Customize → Benchwren store** to edit the announcement bar, hero text, free-shipping threshold, bench-night and Bench Club prices, contact details, social links and the home page meta description.

## Shortcodes (from Benchwren Core)

| Shortcode | Purpose |
|---|---|
| `[benchwren_booking]` | Build-along booking form. Closed days and full slots are blocked live, and capacity is checked per session type. The customer and admin both get an email. |
| `[benchwren_compare group="ship-scale-models" limit="4" tabs="1"]` | Comparison table. Also accepts `?ids=1,2,3` from the compare tray and `?group=slug`. |
| `[benchwren_reviews per_page="12"]` | Review hub. Accepts `?stars=5`. |
| `[benchwren_track_order]` | Guest order lookup. |

Bookings appear under **Build-alongs** in the admin menu, with newsletter **Subscribers** (with CSV export) beneath them. Changing a booking to *Confirmed* or *Cancelled* emails the customer, and you can add a video joining link. You can customise the plugin with these filters: `benchwren_booking_types` (label, price, capacity, max seats), `benchwren_booking_slots`, `benchwren_booking_workdays`, `benchwren_carriers`, `benchwren_pricing_plans`, `benchwren_price_buckets` and `benchwren_default_categories`. Hook `benchwren_new_subscriber` to send signups to Mailchimp, Klaviyo or a similar service.

## Before launch

- [ ] **Remove the sample reviews** (Tools → Benchwren setup). They are only for previewing the design, and publishing invented reviews misleads customers and is illegal in many countries.
- [ ] Add real product photos. The SVG illustrations are fallbacks.
- [ ] Replace the demo studios (Cog & Quill, Halyard & Pine and the others) and the template copy about royalties, warranties, response times and returns with your real policies.
- [ ] The Bench Club product is a normal one-off product. For true recurring billing, install WooCommerce Subscriptions (or a similar plugin) and convert it.
- [ ] Configure a payment gateway, taxes, shipping zones and the email sender domain (SPF/DKIM).
- [ ] Add privacy, terms and returns pages and link them in the footer menus.
- [ ] Run a trademark search on the name "Benchwren" before commercial use. The name and logo are original concepts, but they have not been cleared.

## Credits

- Fonts: [Young Serif](https://fonts.google.com/specimen/Young+Serif) and [Figtree](https://fonts.google.com/specimen/Figtree) from Google Fonts (SIL Open Font License).
- The logo, icons, hero scene and product illustrations are original inline SVG made for this template.
- Licence: GPL-2.0-or-later.
