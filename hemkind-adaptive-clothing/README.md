# Hemkind — Adaptive Clothing & Accessories Shop

An original, accessible, WooCommerce-first WordPress template for a focused adaptive-clothing store: magnetic-closure shirts, seated-cut trousers, open-back wraps, easy shoes and dressing aids. The brand name, logo, copy, garment illustrations and layout were made for this template. Nothing is copied from the stores that inspired it:

| Inspiration | What Hemkind borrows (as a pattern, not a look) |
|---|---|
| Bookshop.org | Curated "shop by need" lists instead of a flat catalogue |
| Grove Collaborative | "How it works" steps, first-order offer, clear value badges |
| Faire | Category rail and maker-style values section |
| Warby Parker | Book-a-consultation flow (fit call ≈ eye exam), try-at-home returns, comparison help |

## What's included

```
hemkind/        WordPress theme (activate in Appearance → Themes)
hemkind-core/   Companion plugin (store logic: taxonomies, bookings, emails, importer)
```

### Storefront (theme)
- **Responsive home page**: hero, trust strip, shop by need (6 needs), category rail, featured products, how it works, closure explainer, fit-call promo, real reviews, values, newsletter.
- **Catalogue**: shop, category, *shop-by-need* and *adaptive-feature* archives. The built-in filter sidebar covers need, closures/features, size (`pa_size`), price and category, with active-filter chips. It works without JavaScript and becomes a slide-in drawer on mobile.
- **Search**: product search with popular-search suggestions.
- **Product detail**: dressing-ease meter, "Designed for" chips, feature checklist, an *Adaptive design* tab with step-by-step dressing instructions, returns/fit-call reassurance, compare button.
- **Product comparison**: a compare tray lets shoppers pick up to 4 products and see them side by side on the Compare page.
- **Cart & checkout**: free-delivery progress bar, checkout step indicator, trust row, styled classic and block checkout.
- **Illustrated fallbacks**: products without photos show an on-brand garment illustration chosen by category, so the store looks finished from day one.
- **Accessibility**: Atkinson Hyperlegible body font, 44px+ touch targets, visible focus, skip link and a header **display panel** (text size A/A+/A++, high contrast, underline links, reduce motion), saved per device.

### SEO landing pages (page templates)
| Template | Purpose |
|---|---|
| Fit consultation booking | Booking angle: free 20-minute video/phone/text fit call |
| Pricing, shipping & returns | Live price ranges per category, membership tiers, shipping and returns tables |
| Customer reviews | Aggregated real reviews, filterable by star rating and reviewer role (wearer / carer / clinician) |
| Compare adaptive clothing | Product comparison table, closure guide, adaptive-vs-standard table |
| Track an order | WooCommerce order lookup with an explanation of each status |

SEO extras: meta description and Open Graph tags (skipped automatically if Yoast, Rank Math, AIOSEO, SEOPress or The SEO Framework is active), `OnlineStore` + `WebSite` search JSON-LD, `FAQPage` JSON-LD on landing pages, adaptive attributes added to WooCommerce's Product schema, and `noindex, follow` on filtered or sorted listing URLs.

### Store operations (Hemkind Core plugin)
- **Taxonomies**: *Shop by need* (`/shop-by-need/…`) and *Adaptive features* (`/adaptive-feature/…`).
- **Admin product management**: an *Adaptive details* tab on every product (badge, dressing-ease score, seated cut, one-handed, OT-reviewed, closures, sensory notes, care, dressing steps), an Adaptive column and need/feature filters in the product list, and a dashboard overview widget.
- **Reviews**: reviewer role and dressing-ease score added to WooCommerce reviews.
- **Bookings**: `[hemkind_booking_form]` with nonce, honeypot and rate limit. Requests appear under **Fit consultations** with Requested / Confirmed / Completed / Cancelled statuses. Confirming or cancelling emails the customer.
- **Order status & emails**: a **Shipped** order status (with bulk action), carrier and tracking-number fields on orders, tracking shown to customers, and a **Shipped order** email (editable under WooCommerce → Settings → Emails). Customer order emails get a help panel and brand styling.
- **Checkout field**: "Who is this order for?" (me / someone I care for / gift / client), on both classic and block checkout.
- **Newsletter**: sign-ups stored under Users → Newsletter sign-ups, with CSV export. The form can point at any email provider instead (see below).
- **Starter content**: Tools → Hemkind setup creates terms, 13 sample products, all landing pages, menus, classic cart/checkout and email colours. It is safe to run more than once, and the starter products can be removed with one click.

## Install

1. Install and activate **WooCommerce**.
2. Copy `hemkind` to `wp-content/themes/` and activate **Hemkind**.
3. Copy `hemkind-core` to `wp-content/plugins/` and activate **Hemkind Core**.
4. Go to **Tools → Hemkind setup** and click **Run setup**.
5. **WooCommerce → Settings → Site visibility → Live.** New WooCommerce installs start in "Coming soon" mode, which hides the shop from visitors.
6. Configure payments (Stripe, PayPal, etc.), shipping zones (make the free-shipping minimum match the threshold in Appearance → Customize → *Hemkind store*), tax, and your email sender.
7. Replace sample products and copy with your own. Add real photos and the illustrations disappear automatically.

### Customising
- **Appearance → Customize → Hemkind store**: announcement bar, hero text, free-delivery threshold, return window, support contact, home meta description.
- Landing-page copy lives in `hemkind/page-templates/`. Anything you type in a page's editor also appears on that page.
- **Use your own newsletter provider:** `add_filter( 'hemkind_newsletter_action', fn() => 'https://your-provider/form-endpoint' );`, or hook `hemkind_newsletter_subscribed`.
- **Add carriers:** filter `hemkind_carriers`.
- **Size filter:** create a global attribute **Size** (`pa_size`) and use variable products.
- The free-delivery bar and checkout trust row use classic cart/checkout hooks. The setup tool switches those pages to the classic shortcodes. If you prefer the block checkout, everything else still works.

## Tested

Smoke-tested on WordPress 6.x + current WooCommerce (SQLite, PHP 8.3):
- All 35 PHP files pass `php -l`.
- Every page type returns 200 with no PHP notices.
- Filters return the correct products.
- Booking validation, honeypot and rate limit work.
- Newsletter storage works.
- The Shipped status sends a tracking email.
- Layouts were checked at 1440px and 390px.

## Before launch

- The sample copy describes policies (60-day returns, free fit calls, price matching, the "Hemkind Circle" membership, OT co-design). Edit these to match what your business actually offers, and only tick "Reviewed by an occupational therapist" where that is true.
- "Hemkind" and its logo are original concepts. Run a trademark search before using them commercially.
- Fonts load from Google Fonts. Self-host them if your privacy policy requires it.

License: GPL-2.0-or-later.
