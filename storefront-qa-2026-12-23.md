# Local WooCommerce storefront checks

Tested on 23 December 2026 using Chrome, WordPress and the local WampServer databases listed in [the preview catalog](README.md). Each row covers two installations. Product counts are shown in standard and animated order.

| Category | Store | Published products | Local checkout changes |
| --- | --- | --- | --- |
| Refillable cleaning products | Brimloop | 21 / 21 | Added cash on delivery to standard |
| Artisan tea and coffee | Hearth & Hollow | 15 / 8 | Added cash on delivery and free shipping to standard |
| Adaptive clothing | Hemkind | 13 / 13 | Added cash on delivery and free shipping to standard |
| Personalized gifts | Luma & Lore | 12 / 12 | Added cash on delivery to standard and free shipping to both |
| Sustainable pet supplies | Moss & Mutt | 6 / 6 | Existing methods retained |
| Home office | Plumbline | 17 / 17 | Added cash on delivery to both |
| Home office | Rhythm Form | 6 / 6 | Added cash on delivery and free shipping to both |
| Organic gardening | Seedlark | 28 / 28 | Added cash on delivery and free shipping to both |

The regional snacks, eco-friendly stationery and custom mechanical keyboard pairs could not be located in this checkout or local database inventory. The two home-office designs are separate projects.

## Data and checkout

- All 856 tables returned OK from MySQL quick checks. The 190 open-table warnings cleared on recheck. This checks table health without running a full recovery or restore exercise.
- All 229 published product records had a positive lookup price and a product category. The different Hearth & Hollow catalogs were preserved.
- All 16 stores calculated shipping and offered an offline gateway for a sample cart with a San Francisco address. The new methods are marked as local demos. They live in the local databases. Configure actual payment and shipping terms before deploying a copy.
- The changes used WooCommerce settings and shipping zones. Existing methods were retained. For rollback, disable the methods labeled “local demo” under WooCommerce settings for the installations listed above. The added free shipping methods are in the rest-of-world zone.

## Browser checks and fixes

- Checked the homepage, shop, a product, cart, checkout and account page in Chrome. Checked horizontal overflow at 320, 390, 768 and 1440 CSS pixels. Used a separate 360-pixel touch viewport with reduced motion to open mobile menus. Retested personalized checkout at 320 pixels.
- Luma & Lore Motion now uses the parent theme’s small-screen footer layout. Both stores rejected empty personalization and retained the sample name on the bracelet in the cart.
- Both Plumbline headers now hide the booking button through 1080 pixels, including WooCommerce pages. The animated FAQ contains the off-screen portion of the entrance animation.
- Both Rhythm Form menus now show Shop, Find your fit and Guides on mobile. Escape hides the menu and returns focus to its toggle.
- Seedlark Motion uses vertical entrances for cards and tabs on smaller screens. The mobile marquee uses a vertical skew so the corners stay within the screen.

## Limits

Chrome used local resources with external requests blocked. Third-party media, live payments, order fulfillment, email delivery and authenticated administration were outside these checks. No order was submitted. WordPress scheduled Site Health checks exceeded the 120-second PHP limit on standard Hemkind and both Seedlark installations during concurrent local testing. Their storefronts loaded successfully. Background job reliability and load capacity remain unverified.
