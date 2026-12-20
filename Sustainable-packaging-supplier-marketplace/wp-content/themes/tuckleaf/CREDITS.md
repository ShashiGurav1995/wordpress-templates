# Tuckleaf design notes and credits

## Identity

The name joins *tuck*, the flap that folds into a carton to close it, with *leaf*. The [original logo](assets/mark.svg) is a dark shipping carton with a strip of kraft tape, closed by a tuck flap shaped like a green leaf. The wordmark is set in Archivo at its narrowest width and heaviest weight, in lowercase.

| Color | Hex | Used for |
|---|---|---|
| Unbleached paper | `#F4EFE6` | Page background |
| Card stock | `#FBF8F2` | Cards and panels |
| Ink | `#1F2A24` | Text, outlines, the price board and the footer band |
| Kraft | `#C9A87C` | Price ladder bars, tape, underlines |
| Leaf | `#2F7A4B` | "Claims checked", the active price tier, the claims band |
| Signal | `#E4572E` (buttons `#C9441D`) | Main buttons, stamps, the best price step |
| Moss gray | `#4C5750` | Secondary text |

The hero background has faint vertical flutes, like the inside of corrugated board, and ends on a torn-paper edge.

## The price board

The home page opens on a dark unit price board, like a trading screen. Each row is a listing with its volume tiers drawn as falling steps. The best tier's price ticks down from the minimum-order price, a discount chip pops in, and a "Claims checked" stamp lands on the corner. Every card and listing page carries the same price ladder, so buyers always see what the next tier costs.

## Motion

- On load, the board's rows slide in, the tier steps grow, the prices tick down and the stamp lands. This is the only motion that plays without anyone doing anything, apart from the slow certificate marquee in the claims band.
- Elsewhere, motion answers what someone does or scrolls to: price ladders and stock gauges draw in when they come into view, the save heart pops, the compare tray slides up when the first listing is picked, and the price spreads, price-guide dots, rating bars, review cards and certificate cards appear once.
- On a listing, changing the quantity lights the price tier that applies, with a small bump when the tier changes. The total counts to its new value, a note says how many more units reach the next tier, and the stock gauge previews what will be left. Service time slots pop when picked. The supplier calculator on the sell page counts up the same way.
- The filter sheet slides up on phones, order statuses stamp in, meeting details unfold once a booking is confirmed, FAQ chevrons turn, and pages cross-fade with view transitions where the browser supports them.
- When the system asks for reduced motion, all of this is turned off, the marquee stops, and everything appears in its final state.

## Marketplace references

- [StockX](https://stockx.com/) informed the price board, price ladders, the price guide's low, typical and high prices, the side-by-side compare, the quote request with a target price, and checking claims before a listing gets a badge.
- [Faire](https://www.faire.com/) informed low minimum orders, case packs, sample requests and paying the supplier on agreed invoice terms.
- [Taskrabbit](https://www.taskrabbit.com/) informed the packaging pro cards: hourly rate, rating, jobs done and the next open time, and picking a time slot to book.
- [Airbnb](https://www.airbnb.com/) informed the category icon bar, the "Buyer favorite" badge, saved listings, the sticky booking card, and showing the meeting details only after confirmation.

## Type and icons

- [Archivo](https://fontsource.org/fonts/archivo), a variable font with width and weight axes, from Fontsource, for headings and text, under the SIL Open Font License ([license](assets/archivo-LICENSE.txt)).
- [IBM Plex Mono](https://fontsource.org/fonts/ibm-plex-mono) for prices, quantities and labels, from Fontsource, under the SIL Open Font License ([license](assets/plex-mono-LICENSE.txt)).
- [Lucide](https://lucide.dev/) icons, under the ISC License ([license](assets/Lucide-LICENSE.txt)).

## Photos

Cropped and converted to WebP.

| File | Photo | Creator | License |
|---|---|---|---|
| `assets/sell.webp` | [Box Boxes](https://stocksnap.io/photo/box-boxes-WP1KHDXGOY) | Bench Accounting | [CC0 1.0](https://creativecommons.org/publicdomain/zero/1.0/) |
| `assets/flatlay.webp` | [Gift Present Celebrate Party Wrapped Simple Concept](https://www.flickr.com/photos/147875007@N03/32965451966) | Rawpixel Ltd | [CC0 1.0](https://creativecommons.org/publicdomain/zero/1.0/) |

The sample listing photos are credited in the plugin, at [tuckleaf-market/samples/credits.txt](../../plugins/tuckleaf-market/samples/credits.txt). They illustrate fictional suppliers and listings only.
