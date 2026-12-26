# Storefront test results

23 December 2026 · Local WampServer · Chrome on Windows

The links open the tested WordPress installations on localhost. Benchwren is the catalog name for the hobby-kit pair.

| Storefront | Standard | Animated |
| --- | --- | --- |
| Premium hobby kits | [Preview](http://localhost/wordpress-templates/benchwren-hobby-kits/benchwren/) | [Preview](http://localhost/wordpress-templates/benchwren-hobby-kits-animated/benchwren/) |
| Second-hand books | [Preview](http://localhost/wordpress-templates/Second-hand-books-by-subject-store/) | [Preview](http://localhost/wordpress-templates/spine-subject-books-motion/) |
| Zero-waste bathroom | [Preview](http://localhost/wordpress-templates/Zero-waste-bathroom-products-shop/) | [Preview](http://localhost/wordpress-templates/morrow-bath-motion/morrow/) |
| Baking ingredients | [Preview](http://localhost/wordpress-templates/Specialty-baking-ingredients-store/) | [Preview](http://localhost/wordpress-templates/crumbwright-baking-pantry-animated/crumbwright/) |
| Outdoor gear | [Preview](http://localhost/wordpress-templates/Outdoor-adventure-gear-niche-shop/) | [Preview](http://localhost/wordpress-templates/cairnwild-outdoor-gear-animated/cairnwild-motion/) |
| Phone cases | [Preview](http://localhost/wordpress-templates/Custom-phone-cases-and-accessories-shop/) | [Preview](http://localhost/wordpress-templates/coverlore-motion/coverlore/) |
| Board games | [Preview](http://localhost/wordpress-templates/Independent-board-games-shop/) | [Preview](http://localhost/wordpress-templates/fableboard-motion/fableboard/) |
| Ethical skincare | [Preview](http://localhost/wordpress-templates/Ethical-skincare-ingredients-store/) | [Preview](http://localhost/wordpress-templates/orrisi-motion/) |
| Handmade decor | [Preview](http://localhost/wordpress-templates/Local-crafts-and-handmade-decor-shop/) | [Preview](http://localhost/wordpress-templates/mossmorrow-motion/) |
| Baby-safe home | [Preview](http://localhost/wordpress-templates/Baby-safe-home-products-storefront/) | [Preview](http://localhost/wordpress-templates/lullhaven-baby-safe-home-animated/lullhaven/) |

## Coverage

All 20 variants passed the final layout and cart checks. The browser checks covered 100 pages and 520 page and viewport combinations.

- Checked home pages at 320, 375, 390, 768, 1024 and 1440 CSS pixels. Opened each mobile menu with reduced motion enabled and checked its expanded state.
- Checked shop, one product, populated cart and checkout at 320, 390, 768, 1024 and 1440 CSS pixels. Checked for horizontal page overflow, JavaScript exceptions and missing local assets. Selected Pixel 9 for the phone case tests.
- Tested all 29 associated databases, including the separate standard previews that use the same theme files. Verified the active theme, product search, cart addition, quantity update and removal. Created, read, updated and deleted a temporary WordPress option. MySQL quick checks passed for all 116 options, posts, post metadata and WooCommerce session tables.
- Parsed 513 PHP files and 42 JavaScript files across the storefront themes and companion plugins.

## Repairs

- Benchwren and Cairnwild now keep animated cards inside the viewport during their entrance effects.
- Coverlore fits its header on small screens and contains the horizontal motion of the home-page lists.
- Fableboard keeps the related-products heading above the product grid.
- Orrisi exposes the mobile menu state to assistive technology and supports Escape to close and return focus. The journal links to the home-page section when no journal page is published. The orders link falls back to the WooCommerce account. Contact and returns links appear when the corresponding pages are published.

## Limits

Concurrent Apache requests timed out during the first run. Retests used sequential requests and locally rendered WordPress responses loaded in Chrome with local scripts and styles. These checks do not measure server capacity. External assets and services, real devices, other browser engines, order submission, payments, outbound email and administrative workflows were outside the verified coverage.

