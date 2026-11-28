# Plumbline Motion: the animated edition

This is a copy of the **Plumbline** home-office ergonomics shop (theme and plugin) with a full motion layer added on top. Every shop feature from the original is unchanged: catalogue, filters, product page, cart and checkout, booking, pricing, reviews, compare, order tracking, emails and the one-click demo setup. See `../plumbline-ergonomics-shop/README.md` for those.

| Folder | What it is |
|---|---|
| `plumbline/` | The theme, renamed **Plumbline Motion** and set to version 1.1.0 |
| `plumbline-core/` | The companion plugin, identical to the original |
| `plumbline.zip`, `plumbline-core.zip` | Upload-ready packages |

## The animations

The animations follow one idea: **alignment and physics** (plumb bobs, levels, sit-stand motion). None of them repeat the float, orbit, pulse, rise, shimmer or tilt-card effects used in the Brimloop and Rhythm Form animated templates.

| # | Effect | Where |
|---|---|---|
| 1 | **Pendulum preloader.** A plumb bob swings and settles, a level line draws, the wordmark letters spring up, then the curtain splits. It plays once per browser session. | Every page, first visit |
| 2 | **Gravity headline.** Each letter tumbles in from a random angle and bounces to rest. | Home hero, page, shop and post titles |
| 3 | **Living sit-stand scene.** The desk rises and lowers on telescoping legs in a 10-second loop. The chair rolls away while you "stand", an anti-fatigue mat appears, the lamp flickers on, the screen text types, the plant sways and the plumb bob swings. | Home hero |
| 4 | **Pointer depth.** The window, desk and chair layers shift at different depths as the pointer moves. | Home hero |
| 5 | **Spirit level.** The bubble follows the pointer (or phone tilt) and the label shows **ALIGNED** when it is centred. | Home hero |
| 6 | **Hanging hero tags.** They swing in and keep gently dangling. | Home hero |
| 7 | **Plumb-line cursor.** The cursor ring trails a string and bob driven by real pendulum physics. It grows over links and turns into a **VIEW** badge over products and categories. Desktop only. | Site-wide |
| 8 | **Plumb-line scroll gauge.** A brass line grows down the left edge as you scroll, and its bob swings with scroll speed. | Site-wide (≥ 760px) |
| 9 | **Laser-level sweep.** A red laser line scans down a section once when it comes into view. | Dark, cream, page and shop heroes |
| 10 | **Self-assembling illustrations.** Product drawings build themselves piece by piece. | Product cards, category tiles, gallery |
| 11 | **Per-product hover physics.** The chair swivels, the desk lifts, the arm swings, the lamp switches on, the keyboard types, the mouse clicks, the footrest rocks, the stand tilts, the cushion squishes and the mat ripples. | Product cards, category tiles |
| 12 | **Drop-and-bounce grid.** Product cards fall into place in a stagger. | Shop, category pages, related products, home |
| 13 | **Reveal vocabulary.** Category tiles **unfold**, reviews **flip** like index cards, posts are **masked** upward, panels open with a circular **iris wipe**, FAQ rows **skate** in, list items **tick** in, prices **pop**, tables slide in **row by row**. | All templates |
| 14 | **Focus-pull headings.** Letters sharpen from blur, like a lens focusing. | Section headings |
| 15 | **Readout scramble.** Eyebrow labels decode from measuring glyphs. | Everywhere |
| 16 | **Odometer counters.** Digits roll on drums. | Mission stats, review score, prices |
| 17 | **Self-drawing icons.** Line icons draw on reveal and redraw on hover. | Body-focus cards, trust rows |
| 18 | **Liquid-level buttons.** A rotating wave fills the button on hover. | All buttons |
| 19 | **Magnetic pull.** Buttons, chips and icon buttons lean toward the pointer. | All buttons, chips and icon buttons |
| 20 | **Click ripple.** A ripple spreads from the press point. | Buttons, quiz options, chips |
| 21 | **Fly to cart.** The product image arcs into the header bag, the bag swings, the count pops and confetti bursts. | AJAX add to cart |
| 22 | **Card-turn quiz steps.** Each step turns over like a card, the progress bar fills, results cascade, and confetti fires on the result. | Fit quiz |
| 23 | **Confetti on success.** | Booking confirmed, newsletter joined, order found, thank-you page |
| 24 | **Marquee bars.** The announcement and trust strip become endless tickers that pause on hover. | Site-wide |
| 25 | **Smart header.** The header hides on scroll down, returns on scroll up and shrinks once you scroll. The logo swings on hover. | Site-wide |
| 26 | **Height-animated FAQ.** Answers open and close smoothly instead of snapping. | Home, pricing |
| 27 | **Commerce micro-motion.** The free-shipping bar fills, the fit-checker marker springs into place, rating bars and stars sweep in, the order-tracking timeline fills stage by stage, the best compare cells flash, tab panels focus in, and notices drop in. | Shop pages and order tracking |
| 28 | **Giant footer wordmark.** Outline letters tip up from a hinge, and each letter lifts and fills brass on hover. | Footer |
| 29 | **Cross-page view transitions.** The old page blurs away and the new one rises like a filling level. The product image morphs from its card into the product page. The header stays fixed. | Chrome, Edge, Safari 18+ |

## Accessibility and safety

- **Reduced motion is respected.** If the device asks for reduced motion, none of the animation runs and the page looks like the original theme.
- **Visitor toggle.** A **"Motion: on/off"** button in the footer lets any visitor switch animation off. The choice is remembered in their browser.
- **Nothing hides without a fallback.** Starting states only apply once the motion script has marked the page as ready to animate. A fail-safe shows all content after 6 seconds, and the preloader removes itself after 5 seconds, even if a script fails.
- **Split text stays readable.** Headlines split into letters keep their full text as an accessible label, and odometer numbers keep a screen-reader copy.
- **Touch devices get a lighter version.** The custom cursor and magnetic pull are off, and the spirit level uses device tilt where the browser allows it.
- **Fast and lightweight.** Animations use transforms, opacity and clip-path, with one shared animation loop. There are no libraries and nothing extra to download.

## Files added or changed (compared with the original theme)

- `assets/css/motion.css`: new. The whole animation stylesheet.
- `assets/js/motion.js`: new. The engine for reveals, physics, cursor, marquees, odometers, fly-to-cart and confetti.
- `functions.php`: loads the motion files and adds the `<head>` motion check and the product view-transition name.
- `header.php`: preloader markup.
- `front-page.php`: spirit level markup.
- `footer.php`: giant wordmark and motion toggle.
- `inc/template-tags.php`: hero, mission and session illustrations regrouped into animatable layers.
- `inc/woocommerce.php`: view-transition names on product card images.

## Install

The steps are the same as for the original. Upload `plumbline.zip` (Appearance → Themes) and `plumbline-core.zip` (Plugins), activate WooCommerce, then run **Tools → Plumbline setup**.

Install **either** this edition **or** the original, not both. They share the `plumbline` theme folder name so that the plugin pairs with either one.
