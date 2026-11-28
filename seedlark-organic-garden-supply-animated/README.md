# Seedlark Organic Garden Supply — Motion edition

This is the animated replica of the Seedlark template. Every store feature below is identical to the static version. On top of it sits a garden-themed motion layer (`assets/css/motion.css` and `assets/js/motion.js`). None of it reuses the effects from the other animated templates in this folder: fade-and-rise reveals, floating art, sun pulse, orbit, button pulse, shimmer or 3D card tilt.

## Animation catalogue

| Area | Effect |
|---|---|
| **First visit** | A *germination* intro. A seed drops and squashes, its shell cracks, a sprout draws itself, and two leaves unfurl. The brand name rises letter by letter, then the screen closes in a circle onto the seed. It plays once per browser session, and clicking skips it. |
| **Every page** | Page-to-page transitions using the browser's View Transitions API (the old page blurs and lifts, the new one slides up). Browsers without support simply load normally. |
| **Scrolling** | A **vine progress bar** grows across the top of the screen, with a spinning leaf at its tip. The **header hides** when you scroll down, comes back when you scroll up, and turns to frosted glass. The hero illustration drifts at a different speed from the page. |
| **Announcement bar** | Three messages take turns, flipping in and out vertically. |
| **Hero text** | The eyebrow types itself out with a blinking caret. The heading's words slide up from behind a mask in sequence. A hand-drawn underline draws itself under the accent word. The intro paragraph comes into focus from a blur. The buttons spring in, and the trust pills drop in and bounce. The rating card swings open like a door. |
| **Hero garden** | The sun rises and its rays rotate slowly. Clouds drift, and the hills rise into place. The tomato plant grows from the soil, and its fruit ripens from green to amber to red, then dangles. Lettuces unfurl and carrot tops sway in the wind. The compost bag drops in and squashes on landing. The Seedlark bird hops in along an arc, then pecks and blinks. Two butterflies flap along curved flight paths. Moving the mouse shifts the scenery in depth layers. |
| **Particles** | Glowing pollen drifts up through the hero and scatters away from the cursor. Leaves tumble down through the dark green sections. The particle loops pause when off-screen. |
| **Marquee** | Two bands scroll in opposite directions, one solid italic and one outlined. They speed up the faster you scroll and slow down on hover. |
| **Scroll reveals** | Each content type enters differently. Headings slide out from behind a mask. Departments sprout from the soil. Goal cards are dealt in like playing cards. Products pop in with a spring. Shopping lists unfold like paper. Maker cards drop in like polaroids. Journal cards open in a widening circle. The newsletter box is wiped in from the side, and tables are unveiled from the top. Reviews come into focus from a blur. Plans flip in like doors, list items slide in, and booking/aside cards swing down. Items within a group arrive one after another. |
| **Counters and ratings** | The impact stats roll like a car's mileage counter (screen readers still hear the real number). Star ratings fill from empty when they scroll into view. |
| **Interactions** | A seed-shaped custom cursor ring trails the mouse and shows *View*, *Read* or *Add* over cards and buttons. Buttons are magnetic: they lean toward the cursor, and their fill colour spreads out from the point where the mouse entered. Every click scatters a burst of seeds. A soft spotlight follows the cursor across cards, and product illustrations wiggle on hover. |
| **Shopping** | When something is added to the cart, its picture **flies in an arc into the cart icon**, and the icon shakes while the count flips. The compare tray springs in, and the "Compare now" button nudges for attention. Active filter chips pop in, and the mobile menu and filter drawer cascade in item by item. |
| **Plans and booking** | A pill slides between Monthly and Season, and the prices flip over. The featured plan has a rotating multicolour border. Choosing a booking service makes a leaf grow in its corner, and the submit button turns into a spinning seed while sending. |
| **Order tracking** | The progress line fills step by step and the dots pop in. A small **delivery truck drives** to the current step, and the current step sends out ripple rings. |
| **Footer** | A strip of grass sways along the top edge, and fireflies wander and glow. |

## Accessibility and safety

- When the visitor's device is set to **reduced motion**, none of this runs: no animations, intro, cursor or particles.
- The footer has a **⏸ Pause animations** button. It stops everything immediately, and the choice is remembered. Pressing **▶ Play animations** turns motion back on.
- Content is never permanently hidden. If the motion script fails to load within 4.5 seconds, the page reveals everything and shows the static design.
- Moving content pauses when it is off-screen or the tab is hidden. Fewer particles run on small screens, the second butterfly is hidden on phones, and the custom cursor only appears with a mouse.
- The odometer counters keep the real number available to screen readers.

---

An original WooCommerce-first WordPress theme and companion plugin for a focused **organic gardening supplies store**. It is built as a narrow MVP: a short, trusted product range and a simple buying flow, with SEO landing pages for **booking, pricing, reviews and comparison**.

**Brand:** *Seedlark*. The logo is a lark whose body is a seed and whose wing is a leaf, with a sprout on its head. The tagline is "Organic Garden Supply". The palette is forest green, sprout green, sunflower yellow, tomato red, loam brown and paper cream. Headings use Fraunces and body text uses Manrope.

```
seedlark-organic-garden-supply/
├── seedlark/          ← theme      (wp-content/themes/seedlark)
└── seedlark-core/     ← plugin     (wp-content/plugins/seedlark-core)
```

## Install

1. Install and activate **WooCommerce**, and let it create its default pages.
2. Copy `seedlark` to `wp-content/themes/` and activate **Seedlark** under Appearance → Themes.
3. Copy `seedlark-core` to `wp-content/plugins/` and activate **Seedlark Core**.
4. Go to **Tools → Seedlark Setup → Create demo store**. One click creates:
   - 8 departments, 5 certifications and 4 garden types
   - 22 organic products with specs and grow guides, plus Autoship plan products
   - sample reviews and 3 journal posts
   - the Booking, Pricing, Reviews, Compare, Track Order and Shipping pages
   - menus, the static front page and branded email colours
5. Under WooCommerce → Settings, set up **Payments** (WooPayments, Stripe or PayPal), **Shipping** (a $6.95 flat rate, free shipping at a $49 minimum, and local pickup) and **Tax**.
6. Optional: under Appearance → Customize → *Seedlark storefront*, edit the announcement bar, hero copy and free-shipping threshold.

## What's included

| Requirement | Where it lives |
|---|---|
| Responsive home page | `front-page.php` has these sections: hero, departments, shop-by-goal, best sellers, Autoship band, grower shopping lists, small-batch makers, impact stats, reviews, journal and newsletter |
| Category pages and catalogue | `woocommerce.php` and `woocommerce/content-product.php` provide a grid with an illustrated card per product, certification pills, rating, N-P-K and size, Autoship label, sale and custom badges, and Compare |
| Search and filters | Header search can be limited to a department. The filter sidebar (`template-parts/shop-filters.php`) covers department, certification, garden type, price, rating and in-stock. It has removable filter chips, becomes a drawer on mobile, works without JS, and filtered URLs are set to `noindex` |
| Product detail | Certification pills, a trust box (shipping, Autoship, Grow Guarantee), Compare, "Ask a grower", and *Grow guide* and *Specs & certifications* tabs |
| Cart, checkout and payment | WooCommerce cart and checkout, classic or blocks, with Seedlark styling. Any WooCommerce payment gateway works |
| Order status | A new **Shipped** order status with a bulk action, carrier and tracking fields on the order screen, and a 4-step progress tracker on the thank-you, My Account and guest tracking pages. Customers also get a "Track your order" page |
| Order emails | Brand colours and styles, a "What happens next" block and a seasonal grow tip in customer emails, an automatic **Shipped** email with tracking link, and booking emails |
| Reviews | Native WooCommerce reviews with the verified-owner label, plus a store-wide review wall that filters by department and rating |
| Admin product management | A *Seedlark details* product tab (badge, N-P-K, size, coverage, season, Autoship, grow guide), Certification and Garden type taxonomies with admin columns, a certification filter on the product list, and a "Store pulse" dashboard widget (orders to pack, orders in transit, bookings to confirm, lowest stock) |
| SEO | Page excerpts are used as meta descriptions, with Open Graph and Twitter tags and Store, WebSite and SearchAction schema. FAQPage schema appears on every landing page. All of this turns off automatically if Yoast, Rank Math, AIOSEO, SEOPress or The SEO Framework is active |

### SEO landing pages (page templates)

| Template | Target intent |
|---|---|
| **Booking**: garden consult and pickup | "organic garden consultation", "soil test", "organic garden supplies pickup". Bookings are stored under **Bookings** in wp-admin, with double-booking protection, a honeypot, and confirm/cancel emails |
| **Pricing**: Autoship plans and shipping | "organic gardening subscription box", "garden supply shipping cost". Has a monthly/season toggle and links each plan to its product by SKU |
| **Reviews** | "Seedlark reviews", "best organic fertilizer reviews" |
| **Compare** | "OMRI vs USDA organic", "compost vs worm castings". Has a featured comparison, a shopper-built comparison of up to 4 products (the "+ Compare" tray), a label guide and head-to-head tables |
| **Order status** | Guest order lookup with progress tracker |

Shortcodes (they can be used on any page): `[seedlark_booking]`, `[seedlark_plans]`, `[seedlark_reviews]`, `[seedlark_compare]`, `[seedlark_order_status]`.

## What was borrowed from the reference sites

These are patterns only. All code, copy, artwork and branding here are original.

- **Chewy**: department search in the header, a category bar, "shop by need" goal tiles, the Autoship & save model, and a sticky header with the cart count.
- **Bookshop.org**: shopping lists curated by named staff ("Maya · Head grower"), and an editorial journal alongside the store.
- **Grove Collaborative**: sustainability credentials on every card (certifications, peat-free, plastic-light), an impact stats band, and a subscription box with skip/cancel messaging.
- **Faire**: a "small-batch makers" spotlight with maker location, and "Maker made" badges.

## Notes

- **Images:** to avoid licensing issues, products and categories without photos use built-in SVG illustrations matched to their category (soil bag, seed packet, feed bottle, spray, tools, raised bed, kit box). Upload product photos and they replace the illustrations automatically.
- **Subscriptions:** plan products are simple, hidden products, so checkout works out of the box. For true recurring billing, add WooCommerce Subscriptions and convert the `SL-PLAN-*` products. The pricing grid keeps working because it finds plans by SKU.
- **Newsletter:** sign-ups are stored in WordPress and can be exported as CSV from Tools → Seedlark Setup. Connect Mailchimp or Klaviyo when you outgrow this, using the `seedlark_newsletter_subscribed` hook.
- **Extending:** booking services, time slots, carriers, plans and the email grow tip can all be filtered (`seedlark_booking_services`, `seedlark_booking_slots`, `seedlark_carriers`, `seedlark_plans`, `seedlark_email_tip`).
- Compatible with WooCommerce HPOS and the Cart/Checkout blocks. Requires WordPress 6.2+, PHP 7.4+ and WooCommerce 8+.
- Before launch, replace the sample copy with your own policies, stats and maker stories: impact numbers, the Grow Guarantee and shipping rates.
