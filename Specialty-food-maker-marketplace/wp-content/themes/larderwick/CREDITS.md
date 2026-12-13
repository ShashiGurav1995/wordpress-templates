# Larderwick design notes and credits

## Identity

The name joins *larder*, the cool room where preserves are kept, with *wick*, an old word for a village. The [original logo](assets/mark.svg) is a beet-red preserving jar with a mustard lid band, under a damson gabled roof, with a cream label shaped like an arched door: a jar that is also a small kitchen.

| Color | Hex | Used for |
|---|---|---|
| Celery | `#EEF0DC` | Page background |
| Whey | `#FAFBF1` | Cards and panels |
| Damson | `#2A1730` | Text, outlines and the footer |
| Beet | `#9E2350` | Main buttons and links |
| Dill | `#3F6134` | The tastings band and "Licence checked" |
| Mustard | `#E0A526` | Jar lids, stars and unread counts |
| Ash | `#62596A` | Secondary text |

Category colors tint each jar's fill and gauge, so a jar of kimchi reads red and a jar of honey reads gold.

## The batch board

The home page opens on a shelf of jars, one for each of the five freshest batches. A jar's fill level is the share of the batch still available, and the label carries the batch number. The same gauge appears on every card and listing, and fills in the maker's category color.

## Motion

- On load, the jars land on the shelf, the fill pours to its level, the lids screw on, the labels stamp and the counters below tick up. This is the only motion that plays without anyone doing anything.
- Elsewhere, motion answers what someone does or scrolls to: card gauges fill when they come into view, the save heart pops, the compare tray slides up when the first food is picked, and the price ranges, dots and rating bars draw in once.
- On a listing, the order total counts to its new value and the gauge previews what will be left after the order. The batch calculator on the sell page counts up the same way.
- The filter sheet slides up on phones, order statuses stamp in, FAQ chevrons turn, and pages cross-fade with view transitions where the browser supports them.
- When the system asks for reduced motion, all of this is turned off and everything appears in its final state.

## Marketplace references

- [StockX](https://stockx.com/) informed the price guide's lowest, typical and highest prices, the batch levels and the side-by-side compare.
- [Faire](https://www.faire.com/) informed wholesale cases and verified shop accounts.
- [Airbnb](https://www.airbnb.com/) informed dated tasting bookings, the sticky booking card and showing the address only after confirmation.
- [Etsy](https://www.etsy.com/) informed maker profiles, saved favorites and reviews from completed orders.

## Type and icons

- [Young Serif](https://fontsource.org/fonts/young-serif) for headings, from Fontsource, under the SIL Open Font License ([license](assets/young-serif-LICENSE.txt)).
- [Schibsted Grotesk](https://fontsource.org/fonts/schibsted-grotesk), a variable font from Fontsource, for text, under the SIL Open Font License ([license](assets/schibsted-LICENSE.txt)).
- [Lucide](https://lucide.dev/) icons, under the ISC License ([license](assets/Lucide-LICENSE.txt)).

## Photos

Found through [Openverse](https://openverse.org/), cropped to 4:3 and converted to WebP.

| File | Photo | Creator | License |
|---|---|---|---|
| `assets/sell.webp` | [Jam in the pan](https://www.flickr.com/photos/13071852@N00/4833468987) | treehouse1977 | [CC BY-SA 2.0](https://creativecommons.org/licenses/by-sa/2.0/) |
| `assets/shelf.webp` | [bird's nests in jars](https://www.flickr.com/photos/8047702@N07/5715552098) | j.o.h.n. walker | [CC BY 2.0](https://creativecommons.org/licenses/by/2.0/) |

The sample listing photos are credited in the plugin, at [larderwick-market/samples/credits.txt](../../plugins/larderwick-market/samples/credits.txt). They illustrate fictional makers and listings only.
