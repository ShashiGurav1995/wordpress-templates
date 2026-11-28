# Coverlore: a custom phone case and accessories storefront

**Coverlore** is an original WooCommerce theme with a companion plugin for a shop that sells protective phone cases, personalised cases and small accessories (wallets, straps, MagSafe chargers and screen protectors). The name joins the *cover* with *lore*, the story you carry. The logo is a phone case with its camera ring, circled by an orbit and a small peach moon. The brand idea is *designed to protect, made to be seen*.

| Folder | What it is |
|---|---|
| `coverlore/` | The theme. Contains the design, templates, WooCommerce overrides, SEO meta and structured data, the case finder quiz, catalogue filters, the compare tray and the original SVG case illustrations. |
| `coverlore-core/` | The plugin. Contains the case-specs admin fields, the phone-model taxonomy, the phone-model and personalisation options on product pages, Case Studio booking, the compare table, the review hub, order tracking with a "Shipped" status and email, branded order emails, the newsletter and one-click demo setup. |
| `coverlore.zip`, `coverlore-core.zip` | Upload-ready packages. |

## How the reference sites shaped it

The design borrows patterns from each reference site. No branding, copy or assets were copied.

- **Warby Parker**: a 3-question **case finder**, a free 20-minute **Case Studio** design session (in place of home try-on), and short, plain-language promises.
- **Etsy**: personalisation as a first-class option (initials or a name on the product page), dense filters with removable chips, star ratings on cards and a filterable reviews page.
- **Patagonia**: the **Coverlore Promise** (free model swaps, a one-year wear warranty, old cases taken back and recycled) and the **Upgrade Pass**, which swaps your case free when you change phones.
- **Faire**: a warm editorial palette, a serif display font, and a category grid where one large tile leads.

## MVP feature map

| Requirement | Where it lives |
|---|---|
| Product catalogue | WooCommerce, with a custom card (`woocommerce/content-product.php`) that shows the phones it fits, the style, colour and finish, drop protection, rating and a Compare tick. Products without a photo get an original SVG illustration for their category, tinted to match the product's finish. |
| Phone model choice | Products cut for specific models show a required **Your phone** select on the product page. The choice is validated, stored on the cart item and the order line, and shown in the cart, checkout, emails and admin. Shop cards for these products say **Choose model** and open the product page (with the phone pre-selected when you came from a phone filter). |
| Personalisation | Products marked as personalisable show an optional **Personalise it** field (up to 12 characters, letters, numbers, spaces, & and full stops only). It adds a fee set in the Customizer, except on the Monogram Case where it is included. |
| Search and filter | `woocommerce/archive-product.php`. Filters cover **your phone**, **style** (slim, everyday, rugged, clear, wallet, strap, charger), price band, 4★ and up, can be personalised, and in stock. There are category chips, removable filter chips and a product-only search. On desktop the filters apply automatically, and on mobile they open in a drawer. |
| Product detail | The single product page with a collection eyebrow, a **case stats strip** (style, finish, drop-tested height, recycled content), *Materials & features* and *Fit & returns* tabs (including how to check your model), and a sticky add-to-cart bar on mobile. |
| Cart and checkout | WooCommerce (classic or block checkout), plus a free-shipping progress bar, a secure-checkout note, empty-cart suggestions and a "what happens next" panel on the thank-you page. |
| Payment | Any WooCommerce gateway (Stripe, PayPal, WooPayments and others). |
| Order status | A custom **Shipped** status with a bulk action and carrier tracking fields. It sends a "your order has shipped" email and shows a progress timeline in My Account. The **Track order** page lets guests look up an order by number and email, limited to 10 attempts per 10 minutes. |
| Reviews | WooCommerce reviews, plus a **review hub** with the average rating, a star breakdown you can filter by, pagination and studio replies. |
| Order emails | WooCommerce emails in brand colours. The processing email adds "what happens next" and a design-session button, the completed email adds case-care tips and review links, and tracking appears in every customer email. |
| Admin product management | A **Case specs** tab in Product data (badge, style, colour and finish, drop protection, recycled content, features, materials, personalisable flag), a *Devices* taxonomy for phone models, a *Case* column in the product list and a phone-model filter. |
| Responsive home and category pages | `front-page.php` and the archive template. Built mobile-first with a 16px side gutter, and checked in a real browser at 390px and 1200px wide. |

## SEO landing pages

| Page | Template | Angle |
|---|---|---|
| Book a Free Custom Phone Case Design Session | `template-booking.php` | Booking. Has a free video design session, a studio print night and team or event orders, a booking form, an FAQ and `Service` + `Offer` + `FAQPage` schema. |
| Custom Phone Case Prices & the Upgrade Pass | `template-pricing.php` | Pricing. Has everyday, personalised, rugged and wallet price bands, the Upgrade Pass, a "what every order includes" table and `FAQPage` schema. |
| Phone Case Reviews from Real Customers | `template-reviews.php` | Reviews. |
| Compare Phone Cases Side by Side | `template-compare.php` | Comparison. Has collection tabs, highlights the lowest price, the top rating and the most recycled material, and includes a "how to choose" guide. |
| Track Your Order | `template-track-order.php` | Customer service. Set to `noindex`. |

There are also **phone-model landing pages** at `/device/iphone-16-pro/`, `/device/iphone-16/`, `/device/galaxy-s25/` and `/device/pixel-9/`, and keyword-rich category descriptions (for example *"rugged phone cases drop-tested up to 20 ft"*).

The theme outputs meta descriptions, canonical URLs, Open Graph tags, `OnlineStore` and `WebSite` (with SearchAction) schema, and breadcrumbs with `BreadcrumbList` schema. Filtered, sorted and search URLs get `noindex`. **All of this switches off automatically when Yoast, Rank Math, AIOSEO, SEOPress or The SEO Framework is active.** WooCommerce provides the product, offer and rating schema.

## Install

1. In **Appearance → Themes → Add New → Upload**, upload `coverlore.zip` and activate it.
2. In **Plugins → Add New → Upload**, upload `coverlore-core.zip` and activate it.
3. Install and activate **WooCommerce**, and let it create its default pages.
4. Go to **Tools → Coverlore setup** and click **Run setup**. This creates:
   - 8 categories, 4 phone models and 21 products (cases, wallets, straps, chargers and screen protectors, plus the Upgrade Pass) with full case specs
   - the Case Studio, pricing, reviews, compare, track-order and promise pages, a static home page and a *Journal* blog page
   - 3 starter journal posts and all three menus
   - default shipping: a $3.95 tracked rate, with free shipping over the threshold
5. Go to **Appearance → Customize → Coverlore store** to edit the announcement bar, hero text, free-shipping threshold, print-night price, Upgrade Pass price, personalisation fee, contact details, studio address, social links and the home page meta description.

To add a phone model, add a term under **Products → Devices**, then tick it on each product that fits. Add it to `coverlore_devices` (filter) to give it a home-page card and a finder option.

## Shortcodes (from Coverlore Core)

| Shortcode | Purpose |
|---|---|
| `[coverlore_booking]` | Case Studio booking form. Closed days and full slots are blocked live, and capacity is checked per session type. The customer and admin both get an email. |
| `[coverlore_compare group="everyday-cases" limit="4" tabs="1"]` | Comparison table. Also accepts `?ids=1,2,3` from the compare tray and `?group=slug`. |
| `[coverlore_reviews per_page="12"]` | Review hub. Accepts `?stars=5`. |
| `[coverlore_track_order]` | Guest order lookup. |

Bookings appear under **Case Studio** in the admin menu, with newsletter **Subscribers** (with CSV export) beneath them. Changing a booking to *Confirmed* or *Cancelled* emails the customer, and you can add a video joining link. You can customise the plugin with these filters: `coverlore_booking_types` (label, price, capacity, max seats), `coverlore_booking_slots`, `coverlore_booking_workdays`, `coverlore_carriers`, `coverlore_pricing_plans`, `coverlore_price_buckets`, `coverlore_default_categories`, `coverlore_devices`, `coverlore_core_styles`, `coverlore_personal_fee` and `coverlore_personal_max`. Hook `coverlore_new_subscriber` to send signups to Mailchimp, Klaviyo or a similar service.

## Before launch

- [ ] **Remove the sample reviews** (Tools → Coverlore setup). They are only for previewing the design, and publishing invented reviews misleads customers and is illegal in many countries.
- [ ] Add real product photos. The SVG illustrations are fallbacks.
- [ ] Check every **drop-test height** and **recycled content** figure against your supplier's test reports. Protection and environmental claims must be accurate and supportable.
- [ ] Check the phone models you list. The demo uses iPhone 16 Pro, iPhone 16, Galaxy S25 and Pixel 9; add or retire models as phones change.
- [ ] Photo print cases collect the photo after checkout by email. If you want uploads at checkout, add a file-upload plugin and update the product copy.
- [ ] Replace the template copy about swaps, warranty, print times and returns with your real policies. The Upgrade Pass is a normal one-off product; record and honour passes from the order list.
- [ ] Configure a payment gateway, taxes, shipping zones and the email sender domain (SPF/DKIM).
- [ ] Add privacy, terms and returns pages and link them in the footer menus.
- [ ] Run a trademark search on the name "Coverlore" before commercial use. The name and logo are original concepts, but they have not been cleared. Phone model names are trademarks of their owners and are used only to describe compatibility.

## Credits

- Fonts: [DM Serif Display](https://fonts.google.com/specimen/DM+Serif+Display) and [DM Sans](https://fonts.google.com/specimen/DM+Sans) from Google Fonts (SIL Open Font License).
- The logo, icons, hero scene and product illustrations are original inline SVG made for this template. The stub's hot-linked stock photos were removed.
- Licence: GPL-2.0-or-later.
