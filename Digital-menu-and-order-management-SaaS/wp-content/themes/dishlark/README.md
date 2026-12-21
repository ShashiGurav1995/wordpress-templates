# Dishlark

Dishlark is a standalone WordPress theme for QR menus and kitchen tickets. The landing page, demo, comparison and pricing pages work without an account. The interactive demo uses local sample data. It never writes a kitchen order.

## Installation

Install the dishlark folder in wp-content/themes or upload dishlark.zip from Appearance → Themes. Activate Dishlark. Use PHP 8.1 or later with mbstring and MySQL or MariaDB. The local installation was tested with WordPress 7.2.

Activation creates two prefixed tables, dl_dishes and dl_orders, and publishes pages at /pricing/, /compare/, /signup/, /login/, /dashboard/, /demo/ and /menu/ when those slugs are free. Use a dedicated site. Existing pages with those slugs will be rendered by the theme. The theme also renders the site's front page. Save Settings → Permalinks if your server needs new rewrite rules.

Switching themes preserves records but stops the application endpoints. Back up the WordPress database before migrating. Keep the menu URL stable after printing QR codes.

## First service

1. Open Get started free and create the restaurant owner's account. Each account belongs to one restaurant.
2. Choose Menu → Add dish. The optional photo field takes a publicly accessible image URL. Uncheck Available to order to hide a sold-out dish.
3. Choose Share QR menu. Open the link in another browser session and submit an order. A phone needs an address it can reach. QR codes from localhost point to the device that scans them.
4. Leave Orders open in the foreground. The dashboard checks for updates every six seconds. Accept an order, mark it ready and mark it served. Closed tickets are shown for the current site day. Service totals are item totals, without tax, tip or payment processing. Guests pay the restaurant directly.
5. Under Team, create and privately share a 48-hour invitation link. The recipient signs up with the specified new email. Kitchen staff manage tickets. Managers also maintain the menu. Owners alone can manage roles, the restaurant name and billing.

## Billing and launch

Plans and USD prices are in dl_plans() in service.php. The free tier is functional. Paid plan previews apply the chosen limits without charging. The owner's dl_subscription metadata stores plan, cycle and status. The dishlark_checkout_url filter receives the default empty URL, workspace ID, desired selection and current subscription. A provider integration can return a hosted HTTPS checkout URL. In that case the theme skips the local preview update. The integration must handle verified provider events, renewals and cancellation and update the stored subscription. The dishlark_plan_changed action runs after a local preview change.

Before public use, set the public HTTPS WordPress address, configure outgoing mail for password resets and review open registration, guest ordering and privacy settings. Exclude authenticated pages and pages with request tokens from page caches. A shared QR link allows anyone with that link to submit a ticket. The MVP does not verify physical table presence. Test a real phone scan and configure a payment provider before selling subscriptions.

## Assets

- The custom cloche logo is in assets/mark.svg. Venue icons and hero accents are inline SVG.
- DM Sans is bundled via [Fontsource](https://fontsource.org/fonts/dm-sans) under the SIL Open Font License in assets/DM-Sans-LICENSE.txt.
- [QR Code Generator 2.0.4](https://www.npmjs.com/package/qrcode-generator) by Kazuhiko Arase is bundled under MIT in assets/qrcode.js.
- Demo photos from Unsplash are stored locally. [Pizza](https://images.unsplash.com/photo-1574071318508-1cdbab80d002), [salad](https://images.unsplash.com/photo-1512621776951-a57141f2eefd) and [lemon drink](https://images.unsplash.com/photo-1621263764928-df1444c5e859).
- The built-in image generation tool produced the transparent hero photograph, stored as assets/rigatoni.webp.

### Hero image prompt

Create a single isolated photorealistic food photography cutout asset for an upscale, playful Italian restaurant website hero. Square image, fully transparent background. Strictly overhead exactly 90 degrees flat lay, a perfectly circular beautiful glossy warm white Italian trattoria ceramic dinner plate with two very thin handpainted cobalt blue concentric hairline stripes around its outer rim. The whole plate is visible with 6% transparent margin on each side, centered and large. Plate is generous and full of incredibly appetizing rigatoni in glossy chunky rich orange-red San Marzano tomato sauce, tossed with small halved roasted cherry tomatoes, fresh grated parmesan cheese, black pepper flecks, a few gorgeous bright emerald-green fresh basil leaves of varying sizes loosely placed on the pasta, glossy olive oil highlights. The pasta is the star. Let individual ridged rigatoni tubes show, irregular real food styling, satisfying, colorful. Airy modern editorial food photo, sunlit from upper left, natural soft directional shadow on plate with bright juicy highlights, precise, realistic detailed textures. Keep the clean white rim visible but fairly narrow, beautifully composed. No objects outside the plate whatsoever. No cutlery, napkin, table or props. No words or typography. No mockup. Transparent background outside the circular plate.
