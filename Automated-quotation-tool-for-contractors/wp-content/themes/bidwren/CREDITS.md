# Bidwren design notes and credits

## Identity

A wren is a small, busy builder: it makes a dozen nests and lets its mate pick one. Bidwren does the same with quotes, and the name puts the bird next to the bid. The [original logo](assets/mark.svg) is a wren on a blue rounded tile, with its tail cocked up, a yellow check mark for a wing, and a tape-measure ruler for a perch.

The look comes from the job site rather than the office: graph-paper backgrounds like an estimator's pad, a pencil-yellow highlight for totals, and a single wide, heavy typeface that reads like stencilled lettering on a work truck.

| Color | Hex | Used for |
|---|---|---|
| Paper | `#F6F7F3` | Page background and the graph-paper grid |
| Ink | `#1C2430` | Text, the app sidebar and the footer |
| Bid blue | `#2354D3` | Main buttons, links and the logo tile |
| Pencil yellow | `#F3C13A` | Totals, the slider track, "Most crews pick this" and the logo's wing |
| Signed green | `#1F8A5B` | Accepted quotes, margins and the current plan |
| Red | `#C2412D` | Declined quotes and destructive actions |

Quote states each have a fixed color, used for the status pills, the dashboard board and the alerts: draft grey, sent blue, viewed yellow, changes amber, accepted green, declined red and expired grey.

## Type

One family, [Archivo](https://github.com/Omnibus-Type/Archivo), as a single variable file with width and weight axes. Headlines are set at 125% width and weight 800, body text at normal width. Numbers use tabular figures so totals line up in quote tables.

## Motion

- On load, the hero quote pad plays one sequence: the wall-area slider glides to 1,200 sq ft, each priced line drops in and the total counts up, then the "Send to client" button runs through *Sent*, *Opened twice* and *Signed* while a signature draws itself. This is the only motion that plays without anyone doing anything.
- In the "From tape measure to signed quote" section, the sample quote on the right follows the step being read, and the active step number fills in.
- The feature tabs slide an underline to the selected tab and respond to arrow keys. The monthly and yearly toggle flips the prices. Dashboard figures count up once when they come into view.
- In the app, a new quote line slides in and a removed one collapses, totals and margin update as you type, the alert bell rings once per session when there's something unread, and toasts confirm each saved change.
- On a client's quote page, the signature preview writes the typed name in a signing style.
- When the system asks for reduced motion, all of this is turned off and everything appears in its final state.

## Third-party assets

| Asset | Source | Licence |
|---|---|---|
| Archivo typeface | [Omnibus-Type/Archivo](https://github.com/Omnibus-Type/Archivo) | [SIL Open Font License 1.1](assets/Archivo-OFL.txt) |
| Interface icons | [Lucide](https://lucide.dev), stored as path data in `assets/icons.json` | [ISC](assets/Lucide-LICENSE.txt) |
| `assets/photos/roofer.webp` | [Roofing 003](https://commons.wikimedia.org/w/index.php?curid=174821468) by Jeuwre, Wikimedia Commons | [CC0 1.0](https://creativecommons.org/publicdomain/zero/1.0/) |
| `assets/photos/framing.webp` | [Worker safety gear uses hammer](https://www.rawpixel.com/image/11515783/photo-image-person-public-domain-man), rawpixel | CC0 1.0 |
| `assets/photos/electrician.webp` | [Electrician at work, Goa, India. 3](https://commons.wikimedia.org/w/index.php?curid=74352023) by Fredericknoronha, Wikimedia Commons | [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/) |

The photos were found through [Openverse](https://openverse.org), cropped and converted to WebP. The cropped electrician photo is shared under the same CC BY-SA 4.0 licence. The home page credits all three photos under the trade cards.

## Cost guide sources

The 2026 price ranges on the cost guide pages and the rates in the starter price book were checked against these public guides. They are typical ranges, not quotes.

| Guide | Range used | Source |
|---|---|---|
| Interior painting | $2 to $6 per sq ft of wall | [HouseCall Pro painting price guide](https://www.housecallpro.com/resources/painting-price-guide/), Angi 2026 room painting data |
| Drywall installation | $1.50 to $3.50 per sq ft | [Angi drywall installation cost](https://www.angi.com/articles/what-cost-install-drywall.htm), Inch Calculator drywall cost guide |
| Deck building | $15 to $43 per sq ft | 2026 homeowner deck guides ($4,500 to $13,000 for 300 sq ft), compiled at [remodelai.io](https://remodelai.io/guides) |
| Roof replacement | $8,500 to $22,000 for a 2,000 sq ft home | [Angi 2026 home trends and costs](https://www.angi.com/articles/2026-home-trends-and-costs.htm) |
| Concrete patio | $8 to $30 per sq ft | Angi 2026 home trends and costs |
| Fence installation | $15 to $75 per linear ft | Angi fence cost data |

## Fictional content

The reviews, the people quoted in them, the sample workspace *Harbor & Pine Remodeling*, its four users and its clients are all invented. Sample email addresses end in `.invalid`, so nothing can be sent to them. None of this appears in structured data or the sitemap, and the reviews page says the reviews are samples.
