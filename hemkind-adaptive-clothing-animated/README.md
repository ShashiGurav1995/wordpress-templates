# Hemkind Motion — Animated Adaptive Clothing & Accessories Shop

The motion edition of **Hemkind**. It has the same adaptive-clothing store, features, SEO pages and Hemkind Core plugin as `hemkind-adaptive-clothing/`, plus a heavy animation layer built around the brand's own vocabulary: **zippers, stitches, magnets and fabric**.

The animations deliberately avoid the effects used in the other animated templates in this folder. There is no floating, orbiting, pulsing, shimmer, sun motion or mouse-tilt.

## Folders

```
hemkind-motion/   Theme "Hemkind Motion" (activate in Appearance → Themes)
hemkind-core/     Same companion plugin as the original Hemkind (identical files)
```

The motion layer is two added files, `assets/css/motion.css` and `assets/js/motion.js`, plus `inc/motion.php`. The base templates are unchanged apart from a feature marquee on the home page. Diff this folder against `hemkind-adaptive-clothing/` to see exactly what was added.

## The animations

| # | Effect | Where |
|---|---|---|
| 1 | **Zipper intro**: the logo is stitch-drawn, the magnet dot snaps on, then a zipper pull runs down and the curtain unzips to reveal the page (first page of each session; click to skip) | Every page, once |
| 2 | **Cross-page view transitions**: the old page blurs back and the new one unzips from the centre | All navigation (Chromium browsers) |
| 3 | **Zipper scroll progress**: a toothed bar with a pull tab tracks reading progress | Every page |
| 4 | **Thread canvas**: flowing, partly dashed "thread" lines behind the hero that bend toward the pointer | Home hero |
| 5 | **Kinetic headlines**: every heading's words rise out of masks with a tilt | All headings |
| 6 | **Decoder eyebrows**: small labels scramble then resolve; screen readers get the real text | Section labels |
| 7 | **Swatch deal-in and hanger swing**: hero cards fly in like a hand of cards, then the shirt sways on its hanger and the side cards "click" like magnets | Home hero |
| 8 | **Magnet-snap labels**: hero tags fly in from the edges, snap into place with an overshoot, and send out a magnetic field ring | Home hero |
| 9 | **Stitch-drawn illustrations**: garment outlines draw themselves, fills flood in, dashed seams appear, magnet dots drop on; seams march when hovered | Every illustration |
| 10 | **Velocity marquee**: an endless feature ticker that follows scroll direction, speeds up and leans with scroll speed (with a Pause button) | Home |
| 11 | **Fabric-fold reveals**: "Shop by need" cards unfold in 3D from the top edge like folded cloth | Home |
| 12 | **Button-spin reveals**: category circles spin in like buttons being sewn on, and spin again on hover | Home |
| 13 | **Garment-drop reveals**: product cards drop onto the pile with a random tilt and settle | Home, shop, related products |
| 14 | **Magnet snap**: closure cards slam in from alternate sides with an elastic wobble | Home |
| 15 | **Stitched connector**: a running stitch line draws between the "How it works" steps; number badges spin in | Home |
| 16 | **Iris reveals**: page heroes, the newsletter and the promo art open from a circle | Landing pages, shop |
| 17 | **Scroll-scrubbed bands**: full-width coloured sections expand from inset rounded cards to edge-to-edge as you scroll | Ink, sage and cream sections |
| 18 | **Velocity jelly**: product grids lean slightly with scroll speed | Grids |
| 19 | **Magnetic buttons**: buttons and icons are pulled toward the cursor and spring back, with a press ripple | Everywhere |
| 20 | **Cursor ring**: a lagging ring that grows over links and turns into a "View" or "Shop" badge over products (the native cursor stays visible) | Desktop |
| 21 | **Fabric ripple**: product images ripple like cloth on hover (SVG displacement) | Product cards |
| 22 | **Pointer spotlight**: a soft light follows the pointer across cards | Need cards, plans, info cards |
| 23 | **Fly-to-cart**: on add-to-cart, a magnet flies along an arc into the bag, the bag jiggles and threads burst out | AJAX add to cart |
| 24 | **Count-ups, meters and stitch underlines**: ratings and ease scores count up, meters fill, checkmarks draw, and link underlines are running stitches | PDP, reviews, links |
| 25 | **Header choreography**: the header hides on scroll-down and returns on scroll-up, compacts, and the logo tilts; the menu gets stitch underlines and the mobile drawer cascades in | Header |

## Accessibility (motion you can switch off)

Motion is a known trigger for vestibular disorders, and that matters for this audience. So:

- Every animation is scoped to `html.hk-motion`. That class is added **before first paint**, and only when the OS doesn't request reduced motion and the visitor hasn't chosen **Reduce motion** in the header's display panel (the ♿ button).
- Turning on Reduce motion, in the panel or in the OS, **stops everything live**. Loops, canvas, cursor, marquee and progress bar are removed, and all content is revealed instantly. This was tested: running animations went from 18 to 0 and hidden elements from 66 to 0.
- The marquee has a Pause button and pauses on hover or focus (WCAG 2.2.2).
- Content is never hidden without JavaScript, and the intro removes itself through CSS even if JavaScript fails. Printing shows everything.
- Screen readers get real words: split headings keep whole words, and scrambled labels keep the true text in a hidden span.

## Performance

- One scroll handler and one animation-frame loop.
- The canvas and marquee pause when off-screen or when the tab is hidden.
- Animations use `transform`, `opacity` and `clip-path`.
- No libraries: about 30 KB of uncompressed CSS and JavaScript for the motion layer.

## Install

Same as Hemkind:

1. Install WooCommerce.
2. Copy `hemkind-motion` to `wp-content/themes/` and activate **Hemkind Motion**.
3. Copy `hemkind-core` to `wp-content/plugins/` and activate **Hemkind Core**.
4. Run **Tools → Hemkind setup**.
5. Set **WooCommerce → Settings → Site visibility → Live**.

`hemkind-core` is the same plugin used by the non-animated Hemkind, so install only one copy.

See `../hemkind-adaptive-clothing/README.md` for the full feature list: catalogue and filters, booking, pricing, reviews, comparison, order tracking, emails, admin tools and SEO.

## Tested

Tested on WordPress + WooCommerce (PHP 8.3), driven in real time through Edge DevTools:
- All PHP files lint clean.
- All page types return 200 with no PHP notices.
- No JavaScript errors.
- The hero settles about 2.2 seconds after load.
- Scroll reveals and illustration drawing trigger progressively on desktop and on a true 390px mobile viewport.
- The live reduce-motion switch works.

## Browser notes

- View transitions need Chromium 126+.
- Smooth FAQ height needs Chromium 131+.
- Other browsers simply skip those two effects.
- Everything else works in current Chrome, Edge, Firefox and Safari.

The name and logo are original concepts; run a trademark search before commercial use. License: GPL-2.0-or-later.
