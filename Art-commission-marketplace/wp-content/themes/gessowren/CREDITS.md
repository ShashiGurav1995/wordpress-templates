# Gessowren design notes and credits

## Identity

The name joins *gesso*, the white primer painters lay on a canvas or panel before they start, with *wren*, a small bird that is busy all day. The [original logo](assets/mark.svg) is a phthalo-blue primed panel crossed by a cadmium-yellow brushstroke and a rose dot of paint, with a Payne's-grey wren perched on the top edge, tail cocked.

The palette is a painter's set of pigments:

| Color | Hex | Used for |
|---|---|---|
| Primed canvas | `#ECEDE8` | Page background |
| Paper | `#FBFBF8` | Mats, cards and panels |
| Payne's grey | `#26303A` | Text, the steps band and the footer rule |
| Phthalo blue | `#1C3D73` | Main buttons, links and the request card |
| Cadmium yellow | `#F4C542` | Open slots, masking tape and keyboard focus |
| Quinacridone rose | `#C23B6B` | The last slot in a month, and warnings |
| Sap green | `#4F6B31` | "Portfolio checked" and finished steps |

Each style also has its own pigment, used for its icon, its row in the price guide and its initials badge, so pet portraits read burnt sienna and botanical work reads green.

## The commission sheet

Every listing is shown as one picture at three stages, side by side: a sketch, a colour study and the finished piece, each with its price written in a handwritten note. The sketch and colour study are made in the browser from the same example image with two SVG filters, so artists upload one image per listing:

- **Sketch:** the image is turned grey, and the difference between a fine and a coarse blur keeps only the edges, which are drawn as graphite lines on paper.
- **Colour study:** the image is softened slightly and flattened into five bands per channel, like a quick study in flat colour.

On a listing, the three stages are the tier picker. The chosen stage gets a strip of masking tape, the way artists pin up the piece they're working on.

Monthly slots are shown as paint wells: one circle per slot, filled cadmium when the slot is open. When only one is left, the label turns rose.

## Motion

- On load, the home page's sheet paints itself in. Each stage is brushed across from left to right, then its price is written in, then its details fade up, one stage after another. This is the only motion that plays without anyone doing anything.
- Elsewhere, motion answers what someone does or scrolls to: slot wells fill when they come into view, the price ranges draw in once, the save heart pops, and the compare tray slides up when the first listing is picked.
- On a listing, the masking tape unrolls onto the chosen stage, picking a month bumps the slot it will take, and the total counts to its new value as options change. The income calculator on the sell page counts up the same way.
- In a commission, the progress line draws to the current step. The filter sheet slides up on phones.
- When the system asks for reduced motion, all of this is turned off and everything appears in its final state.

## Marketplace references

- [Fiverr](https://www.fiverr.com/) informed the three packages per listing, the add-ons, and showing days and revisions on every tier.
- [Turo](https://turo.com/) informed showing availability before anyone asks, here as monthly slots, and host-style artist profiles with reply times.
- [Taskrabbit](https://www.taskrabbit.com/) informed comparing providers side by side and the *Choose this artist* step.
- [StockX](https://stockx.com/) informed the price guide's lowest, typical and highest prices, and showing scarcity next to each price.

## Type and icons

- [Bricolage Grotesque](https://fontsource.org/fonts/bricolage-grotesque), a variable font from Fontsource, for all headings and text, under the SIL Open Font License ([license](assets/bricolage-LICENSE.txt)).
- [Caveat](https://fontsource.org/fonts/caveat), from Fontsource, only for the handwritten price notes and step numbers, under the SIL Open Font License ([license](assets/caveat-LICENSE.txt)).
- [Lucide](https://lucide.dev/) icons, under the ISC License ([license](assets/Lucide-LICENSE.txt)).

## Images

Public-domain artworks from [Wikimedia Commons](https://commons.wikimedia.org/), resized and converted to WebP.

| File | Artwork | Artist | License |
|---|---|---|---|
| `assets/hero.webp` | [Cat Nap](https://commons.wikimedia.org/wiki/File:Henriette_ronner-knip_cat_nap.jpg) | Henriëtte Ronner-Knip | Public domain |
| `assets/studio.webp` | [The Studio, from *A Home*](https://commons.wikimedia.org/wiki/File:The_Studio._From_A_Home_(26_watercolours)_(Carl_Larsson)_-_Nationalmuseum_-_24212.tif) | Carl Larsson | Public domain |

The sample listing images are credited in the plugin, at [gessowren-market/samples/credits.txt](../../plugins/gessowren-market/samples/credits.txt). They illustrate fictional artists and listings only, and none of them were made by the artists they illustrate.
