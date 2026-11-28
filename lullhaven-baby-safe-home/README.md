# Lullhaven — Baby-Safe Home Products Storefront

An original WooCommerce theme + companion plugin for a focused, baby-safe home products store (nursery, feeding, bath, play, babyproofing). It is built for parents who want a short, trustworthy range and a simple buying experience, and it can launch as a narrow MVP.

**Brand:** *Lullhaven* (lullaby + safe haven). The logo is a soft house holding a crescent moon and a star (`lullhaven/assets/images/logo.svg`). Palette: haven teal `#24564f`, peach `#f6c9a8`, cream `#fbf7f0`, clay `#b94f31`. Type: Fraunces (headings) + Nunito Sans (body).

## What's in the package

| Folder | What it is |
|---|---|
| `lullhaven/` | The theme: layout, templates, styling, header/footer, homepage, shop and product presentation, cart drawer, live search, Customizer options. |
| `lullhaven-core/` | The companion plugin: store features that should survive a theme change (safety data, filters, compare, booking, Shipped status, emails, reviews, SEO, demo installer). |
| `dist/` | Upload-ready `lullhaven.zip` (theme) and `lullhaven-core.zip` (plugin). |

## Install (about 5 minutes)

1. Install and activate **WooCommerce**.
2. **Appearance → Themes → Add New → Upload** `dist/lullhaven.zip`, then activate it.
3. **Plugins → Add New → Upload** `dist/lullhaven-core.zip`, then activate it.
4. Go to **Lullhaven → Store setup** and click **Install demo store**. This creates:
   - 8 categories, 20 products with photos, prices, stock, SKUs and safety passports
   - 62 sample parent reviews
   - The homepage, journal, compare, booking, pricing, reviews, track-order, safety-standards, 3 SEO comparison pages, shipping and FAQ pages, plus 3 journal posts
   - Header, utility and footer menus
   - Classic cart and checkout, branded order emails, review settings
5. Work through the **Launch checklist** on the same screen:
   - Enable a real payment method (WooPayments, Stripe or PayPal) under **WooCommerce → Settings → Payments**.
   - Turn off WooCommerce **"Coming soon"** mode (**Settings → Site visibility**). While it is on, logged-out visitors cannot reach the cart or checkout.
   - Use pretty permalinks (**Settings → Permalinks → Post name**).
6. Optional: under **Appearance → Customize → Lullhaven**, change the announcement bar, hero, consult banner, free-shipping threshold, footer text, fonts and homepage meta description.

**Remove demo content** (on the same setup screen) deletes everything the installer created.

## Core features → where they live

| Requirement | How it's delivered |
|---|---|
| **Product catalogue** | WooCommerce products. Cards show a category label, a safety badge, an age range, a "free from N concerns" line, the rating and a sale % (`lullhaven/inc/woocommerce.php`, `lullhaven-core/includes/product-safety.php`). |
| **Search / filter** | Search bar in the header with **live results** from the WooCommerce Store API. Filter sidebar (a drawer on mobile) covers category, age, safety standard (must match all selected), "made without" (must match all selected), price, rating and in-stock. Active filters show as removable chips (`lullhaven-core/includes/filters.php`). |
| **Product detail** | Gallery and summary, plus a **Safety passport** panel (standards, made-without list, ages, materials), a "Safety & materials" tab (tested by, test report, care tips, specs), trust list, compare button and rating histogram. |
| **Cart** | Slide-out mini-cart drawer that opens after add-to-cart, free-shipping progress bar, styled classic cart page. |
| **Checkout / payment** | Classic WooCommerce checkout in a two-column layout with a secure-checkout note. Payments use any WooCommerce gateway. |
| **Order status** | New **Shipped** status (with bulk action) and a **Shipment tracking** box on the order screen (USPS/UPS/FedEx/DHL/custom). Customers see a 4-step progress timeline on the thank-you page, My Account → View order, and the **Track Your Order** page (guest lookup). Works with both HPOS and legacy order storage. |
| **Order emails** | All standard WooCommerce emails, styled in the brand colours with the logo, plus a new **"Order shipped"** email (carrier, tracking button, editable under WooCommerce → Settings → Emails). Customer emails also get a "Check order status" button and per-product care & safe-use tips. |
| **Reviews** | WooCommerce star reviews with verified-buyer labels, a rating histogram, and an optional "child's age when used" field. A **Parent Reviews** hub page uses `[lullhaven_reviews]`. |
| **Admin product management** | WooCommerce product editor plus a **Safety passport** tab, Age / Safety standard / Free-from checkboxes, a "Passport complete" column, a filter by safety standard, and a **dashboard widget** (orders to pack, in transit, new consult requests, low stock). |
| **Responsive home & category pages** | Homepage: hero, category circles, product tabs, promise section, shop by age and by certification, consult banner, comparison guides, reviews, journal. Category and landing pages have a hero header. Tested at 390 px and 1366 px. |

## SEO angle: booking, pricing, reviews and comparison pages

- **Comparison:** `[lullhaven_compare ids="1,2,3" title="…"]` renders a crawlable side-by-side table with ItemList schema and an "only show differences" toggle. Three ready-made articles are included, e.g. *Best Organic Crib Sheets & Sleep Gear, Compared* and *Wooden vs. Plastic Baby Toys*. Shoppers can also build their own comparison from any product card; that page is set to noindex.
- **Booking:** the *Free Nursery Safety Consult* page (`[lullhaven_booking]`). Requests are saved under **Lullhaven → Safety consults**, and both the team and the parent get an email. Setting a request to **Confirmed** emails the parent the time and meeting link.
- **Pricing:** `[lullhaven_pricing ids="…" featured="…"]` builds pricing cards from real products (bundles and the in-home audit service), including the % saved.
- **Reviews:** the `[lullhaven_reviews]` hub with a store-wide rating summary.
- **Landing URLs from taxonomies:** `/safety-standard/greenguard-gold/`, `/free-from/pvc/`, `/age/newborn/`. Each gets a keyword-shaped title (e.g. "GREENGUARD Gold Certified Baby Products") and its description as intro copy.
- **Built-in meta:** meta description, Open Graph and Twitter tags, Organization + WebSite search schema, FAQPage schema from `[lullhaven_faq]`, and noindex on filtered/sorted views. All of this switches off automatically when Yoast, Rank Math, AIOSEO, SEOPress or The SEO Framework is active. WooCommerce supplies Product, Offer, Review and Breadcrumb schema.

## Inspiration (patterns only, nothing copied)

- **Warby Parker:** a warm, image-led hero and the free "try before you commit" idea, turned here into the free safety consult.
- **Patagonia:** transparency about materials and standards (the safety passport and the "Our Promise" and "Our Safety Standards" pages).
- **Etsy:** a search-first header with live suggestions, round category tiles and visible reviews.
- **Chewy:** a free-shipping threshold bar, "real humans, 7 days a week" support messaging, and bundles that save money.

## Shortcodes

`[lullhaven_compare ids="" title=""]` · `[lullhaven_booking]` · `[lullhaven_pricing ids="" featured="" free_consult="yes"]` · `[lullhaven_reviews limit="12" min_rating="0" summary="yes"]` · `[lullhaven_order_status]` · `[lullhaven_standards]` · `[lullhaven_faq title=""][lullhaven_faq_item question=""]…[/lullhaven_faq_item][/lullhaven_faq]` · `[lullhaven_newsletter]`

## Before going live

- **Demo safety data is illustrative.** Product names are fictional and every "Tested by" field says *(demo data)*. Only list certifications you can document, and link real certificates in each product's Test report field.
- **Photos:** demo and default images come from Unsplash (free to use under the Unsplash License). The Customizer defaults load them from images.unsplash.com. Replace them with your own photography before launch.
- **Shipping:** the free-shipping bar only displays the threshold you set in the Customizer. Create a matching **Free shipping** method in WooCommerce → Settings → Shipping.
- **Payments:** if you used the demo's "Cash on delivery" option for test orders, disable it before launch.
- **Newsletter:** sign-ups are stored under **Lullhaven → Subscribers** (with CSV export). To connect an email platform, hook into `lhc_newsletter_subscribed`.
- **Fonts:** Google Fonts are on by default. To use system fonts instead (e.g. for GDPR), untick the option in the Customizer.

## Requirements

WordPress 6.3+, PHP 7.4+, WooCommerce 8.0+. Verified on WordPress latest + WooCommerce latest + PHP 8.3.
