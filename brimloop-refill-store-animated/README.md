# Brimloop Motion: the animated edition

This is a copy of the **Brimloop** refillable home-cleaning store (theme and plugin) with an animation layer added on top. Every shop feature is unchanged: catalogue, scent and format filters, product page, cart and checkout, consultation booking, Refill Club pricing, reviews, compare, order tracking, emails and the one-click demo setup. See `../brimloop-refill-store/README.md` for those.

| Folder | What it is |
|---|---|
| `brimloop/` | The theme, renamed **Brimloop Motion** and set to version 1.1.0 |
| `brimloop-core/` | The companion plugin, identical to the original |
| `brimloop.zip`, `brimloop-core.zip` | Upload-ready packages |

## The animations

The theme is **pour and refill**: bottles, liquid, foam, fizz, spray and a squeegee. It keeps the float, rise, tilt and sheen ideas from the original Brimloop motion draft, and avoids the effects that belong to the other animated templates in this folder (liquid-fill and magnetic buttons, fly-to-cart, scroll progress bars, oven, flap or View-Transition page changes, typing or scramble text, cursor trails and confetti).

| # | Effect | Where |
|---|---|---|
| 1 | **Fill-up intro.** A forever bottle fills with lime liquid, its surface rippling, while bubbles rise. The refill loop draws itself around the bottle, a leaf sprouts from the cap and the wordmark bubbles up letter by letter. The stage then lifts away like a draining tank. It plays once per browser session, and a click, Escape or the **Skip intro** button ends it at once. | First page of a visit |
| 2 | **Pour transitions.** Clicking an in-site link pours a wave of deep green up over the page. The next page starts covered and drains away. New-tab links, downloads, add-to-cart, cart removal and admin links are left alone. | Every page |
| 3 | **Windowsill hero.** The forever bottles bob, the plant's leaves sway from the stem, the sun breathes, the refill tablets fizz bubbles and the sparkles twinkle. On desktop the scene tilts towards the pointer. | Home hero |
| 4 | **Bubble-rise headlines.** Each word of the main headings rises and settles with a little spring. | Home hero, section headings |
| 5 | **Reveal vocabulary.** Room tiles are wiped on left to right like a **squeegee** pass. Products and reviews rise, scent cards pop, how-it-works steps slide in while their numbers **drip** into place, and pricing, booking and guide cards rise in turn. | All templates |
| 6 | **Soap-foam buttons.** Hovering a button lifts a froth of soap bubbles off its top edge. Pressing it squeezes it slightly. | All buttons (mouse only) |
| 7 | **Depth and slosh on product cards.** The card image tilts towards the pointer, a glass sheen sweeps across, and the bottle artwork sloshes on its base. Room tiles slosh too. | Shop, home, related products |
| 8 | **Spray-mist add to cart.** The button spritzes a cone of fine mist. When the item is in the bag, the cart icon squashes, two **squeaky-clean sparkles** flash on it, the count pops and an "Added to your bag" note slides up. | Every AJAX add to cart |
| 9 | **Squeegee free-shipping bar.** The progress bar is wiped on by a squeegee blade, which lifts away, and a glint then runs along the clean surface. | Cart |
| 10 | **Refill-finder bottle.** A bottle beside the three questions fills a third with each answer and sloshes when full. On submit it shakes ("Mixing your refills…") and pours into the results page. | Home refill finder |
| 11 | **Turning refill loop.** The dashed loop behind the how-it-works pouch turns as you scroll past it. | Home |
| 12 | **Corner bottle.** A small bottle in the corner drains as you scroll down the page. Tap it to go back to the top. | Every page |
| 13 | **Liquid stars.** Star ratings fill left to right like a glass being poured. | Product cards, reviews |
| 14 | **Logo loop.** The refill arrow spins once when the page opens and again on hover, and the leaf waves. | Header |
| 15 | **Small touches.** Trust-strip icons bob in turn, WooCommerce notices bubble up, chosen finder answers pop, the compare tray and sticky add-to-cart bar float up, and booking, newsletter and order-lookup successes show a short confirmation note. | Site-wide |

## Accessibility and performance

- **Reduced motion.** If the visitor's system asks for reduced motion, none of the layer runs and the site looks exactly like the static Brimloop theme.
- **Pause toggle.** A **Pause animations** button in the footer stops everything at once and remembers the choice in this browser. **Play animations** turns it back on.
- **Never stuck hidden.** A tiny boot script in `<head>` sets the start states before the first paint. If `motion.js` has not started 4.5 seconds in (or shortly after the page finishes loading on a slow connection, 10.5 seconds at most), all content is shown as normal.
- **Lightweight.** There are no libraries. Each effect runs inside its own error guard, reveals share one IntersectionObserver, and scroll work is throttled to one update per animation frame.
- The headline word animation keeps the real text in the heading, so screen readers and search engines read it normally.

## Files changed from the original theme

- `style.css`: theme name, version and description.
- `functions.php`: enqueues the motion files, passes the translatable labels to JavaScript, and adds the boot script.
- `header.php`: the intro stage, the pour overlay and the corner bottle.
- `footer.php`: the pause toggle.
- `inc/illustrations.php`: the hero scene and product artwork are grouped and classed so their parts can move.
- `inc/template-tags.php`: the logo's loop and leaf are classed.
- `template-parts/refill-finder.php`: the finder bottle.
- `assets/css/motion.css` and `assets/js/motion.js`: new.

## Install

Install it the same way as the original (see `../brimloop-refill-store/README.md`): upload `brimloop.zip` as a theme and `brimloop-core.zip` as a plugin, activate WooCommerce, then run **Tools → Brimloop setup**. Use either Brimloop or Brimloop Motion on a site, not both, because they share the `brimloop` folder name.

## Before launch

The checklist in the original README applies here too. In particular, remove the sample reviews and check every environmental claim before going live.
