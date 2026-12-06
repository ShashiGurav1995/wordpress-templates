# Fretkeep: strings and small parts for guitar, bass and ukulele

**Fretkeep** is an original WooCommerce theme with a companion plugin. It is built for a shop that sells guitar, bass and ukulele strings, picks, capos, straps, tuners, cables and setup tools, and that runs a setup bench in the back. The name joins the *fret* with the *keep*, the stronghold of a castle. The logo is a guitar pick whose top edge has the battlements of a keep, with a sound hole and three strings running over it. The brand idea is *keep playing*: small parts, chosen well, and strings that are fresh when you need them.

| Folder | What it is |
|---|---|
| `fretkeep/` | The WordPress install. The theme is in `wp-content/themes/fretkeep/` and the plugin is in `wp-content/plugins/fretkeep-core/`. |
| `fretkeep.zip`, `fretkeep-core.zip` | Upload-ready packages of the theme and the plugin. |

The **theme** handles the design: templates, WooCommerce overrides, catalogue filters, the compare tray, SEO meta and structured data, and original SVG illustrations used as fallbacks. The **plugin** handles the store logic: gear-spec admin fields, the instrument taxonomy, gauge and size choices, engraving, the Restring Club, Setup Bench booking, the compare table, the review hub, order tracking with a "Shipped" status, branded emails, the newsletter and one-click demo setup.

## Design

- **Palette:** rosewood and ebony for the dark bands, wound-string brass (`#e39a2d`) as the single accent, pickguard mint for quiet sections, and nickel for rules and frets.
- **Type:** Big Shoulders Display for headlines, which echoes the printed gauge on a string packet, and Instrument Sans for body text.
- **Signature element:** the home page navigates by category along a **fretboard**. The six categories are strings of a standard 10–46 electric set, from low E at the top, and each one is drawn at its real gauge.
- **Photography:** the demo store ships with 25 product photos, 3 journal photos and 7 theme images (hero, setup bench, four instrument tiles and the Open Graph image). All of them are original. When a product has no photo, the theme draws an original SVG illustration for its gear type.

## Feature map

| Requirement | Where it lives |
|---|---|
| Product catalogue | WooCommerce, with a custom product card (`woocommerce/content-product.php`). The card shows the badge, maker, rating, headline spec, how many gauges or sizes there are, and a Compare tick. Products that need a gauge choice show a **Choose gauge** button in place of AJAX add-to-cart. |
| Search and filter | `woocommerce/archive-product.php`. Filters cover **instrument**, **gear type**, price band, rating, handmade, Restring Club, engraving and in stock. There are removable filter chips and a product-only search. On mobile the filters open in a drawer. |
| Product detail | A spec strip, a **required gauge or size choice**, optional **engraving** (+$5, free on the hand-stamped strap), the **Restring Club** option, promises, *Materials & features* and *Choosing a gauge* (or *Fit & returns*) tabs, and a sticky add-to-cart bar on mobile. |
| Restring Club | Choose "Join the Restring Club" on a string set to pay 10% less and pick a reminder interval (6, 8 or 12 weeks). When the order is paid, a reminder email is scheduled. It carries a one-click reorder link (same set, same gauge, club price) and a one-click stop link. Both links are signed with the order key. **Nothing is ever charged automatically.** |
| Cart and checkout | WooCommerce (classic or block checkout), plus a free-shipping progress bar, a secure-checkout note, empty-cart suggestions and a "what happens next" panel on the thank-you page. Gauge, engraving and club choices travel to the order, the emails, the admin screen and **Order again**. |
| Payment | Any WooCommerce gateway (Stripe, PayPal, WooPayments and others). |
| Order status | A custom **Shipped** status with a bulk action and carrier tracking fields. It sends a "your order has shipped" email and shows a progress timeline in My Account. The **Track order** page lets guests look up an order by number and email, limited to 10 attempts per 10 minutes. |
| Setup Bench booking | A free 15-minute video gear consult, restring and clean, or a full setup. Full slots and closed days are blocked live, capacity is counted per instrument, and the customer and the shop both get an email. Bookings appear under **Setup Bench** in the admin menu. |
| Reviews | WooCommerce reviews, plus a **review hub** with the average rating, a star breakdown you can filter by, and pagination. |
| Order emails | WooCommerce emails in brand colours, with tracking in every customer email. |
| Admin product management | A **Gear specs** tab in Product data (gear type, badge, headline spec, choice label and choices, maker, features, materials, engraving and club switches), an *Instruments* taxonomy, a column in the product list and an instrument filter. |
| Home page | `front-page.php`: hero, fretboard category navigation, *What do you play?* instrument tiles, best sellers, the Restring Club band, *Setlists from players*, the setup bench, handmade gear, reviews, the journal and the newsletter. |

## SEO landing pages

| Page | Template | Angle |
|---|---|---|
| Book a Guitar Setup, Restring or Free Gear Consult | `template-booking.php` | Booking. Three service types, a booking form, an FAQ and `Service` + `FAQPage` schema. |
| Guitar Setup Prices & Restring Club Savings | `template-pricing.php` | Pricing. Club prices on every string set, Setup Bench prices and `FAQPage` schema. |
| Guitar Strings & Accessories Reviews from Real Players | `template-reviews.php` | Reviews. |
| Compare Guitar Strings, Picks & Accessories Side by Side | `template-compare.php` | Comparison. Has category tabs and highlights the lowest price and the top rating. |
| Track Your Order | `template-track-order.php` | Customer service. Set to `noindex`. |

The setup tool also creates a **Fretkeep Promise** page (returns, strap repairs and string recycling), and every instrument has its own archive at `/instrument/electric-guitar/`, `/acoustic-guitar/`, `/bass/` and `/ukulele/`. Category descriptions are written to rank (for example *"Electric, acoustic, bass and ukulele strings in every common gauge"*).

The theme outputs meta descriptions, canonical URLs, Open Graph tags, `OnlineStore` and `WebSite` (with SearchAction) schema, and breadcrumbs with `BreadcrumbList` schema. Filtered, sorted and search URLs get `noindex`. **All of this switches off automatically when Yoast, Rank Math, AIOSEO, SEOPress or The SEO Framework is active.** WooCommerce provides the product, offer and rating schema.

## Install

1. In **Appearance → Themes → Add New → Upload**, upload `fretkeep.zip` and activate it.
2. In **Plugins → Add New → Upload**, upload `fretkeep-core.zip` and activate it.
3. Install and activate **WooCommerce** (8.0 or later), and let it create its default pages.
4. Go to **Tools → Fretkeep setup** and click **Run setup**. It is safe to run more than once, because items that already exist are left alone. It creates:
   - 8 categories, 4 instruments and 25 products with full gear specs and product photos (imported into the Media Library)
   - the Setup Bench, prices, reviews, compare, track-order and promise pages, a static home page and a *Journal* blog page
   - 3 journal posts with featured images, plus all three menus
   - default shipping: a $3.95 flat rate, with free shipping over the threshold
   - sample reviews, if you leave the box ticked
5. Go to **Appearance → Customize → Fretkeep store** to edit the announcement bar, hero text, free-shipping threshold, Setup Bench prices, Restring Club discount, engraving fee, contact details, social links and the home page meta description.

## Shortcodes (from Fretkeep Core)

| Shortcode | Purpose |
|---|---|
| `[fretkeep_booking]` | Setup Bench booking form. |
| `[fretkeep_compare group="strings" limit="4" tabs="1"]` | Comparison table. Also accepts `?ids=1,2,3` from the compare tray and `?group=slug`. |
| `[fretkeep_reviews per_page="12"]` | Review hub. Accepts `?stars=5`. |
| `[fretkeep_track_order]` | Guest order lookup. |

Newsletter **Subscribers** (with CSV export) appear under Setup Bench in the admin menu. Changing a booking to *Confirmed* or *Cancelled* emails the customer.

**Filters:** `fretkeep_booking_types`, `fretkeep_booking_slots`, `fretkeep_booking_workdays`, `fretkeep_carriers`, `fretkeep_club_discount`, `fretkeep_club_intervals`, `fretkeep_personal_fee`, `fretkeep_personal_max`, `fretkeep_price_buckets`, `fretkeep_compare_skip_categories`, `fretkeep_default_categories`, `fretkeep_instruments`, `fretkeep_string_rack` and `fretkeep_player_lists`.
**Actions:** hook `fretkeep_new_subscriber` to send signups to Mailchimp, Klaviyo or a similar service.

## Before launch

- [ ] **Remove the sample reviews** (Tools → Fretkeep setup). They are only for previewing the design. Publishing invented reviews misleads customers and is illegal in many countries.
- [ ] Replace the demo photos with photos of your real stock.
- [ ] Replace the demo makers, the player setlists and the template copy about returns, strap repairs, string recycling and response times with your real policies.
- [ ] Restring Club reminders use WP-Cron. On a low-traffic site, set up a real server cron that calls `wp-cron.php` so reminders go out on time.
- [ ] Configure a payment gateway, taxes, shipping zones and the email sender domain (SPF/DKIM).
- [ ] Add privacy, terms and returns pages and link them in the footer menus.
- [ ] Run a trademark search on the name "Fretkeep" before commercial use. The name and logo are original concepts, but they have not been cleared.

## Credits

- Fonts: [Big Shoulders Display](https://fonts.google.com/specimen/Big+Shoulders+Display) and [Instrument Sans](https://fonts.google.com/specimen/Instrument+Sans) from Google Fonts (SIL Open Font License).
- The logo, icons and fallback illustrations are original inline SVG. The demo photographs are original images made for this template.
- Licence: GPL-2.0-or-later.
