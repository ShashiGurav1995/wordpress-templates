# Plugkin design notes and credits

## Identity

The Plugkin mark ([assets/mark.svg](assets/mark.svg)) is an original SVG: a house outline whose face is a power socket, with an amber status light in the gable. The wordmark is set in Bricolage Grotesque, condensed to 76% width at weight 800.

The palette is drawn from rainy Portland driveways and charger status lights:

| Token | Hex | Use |
|---|---|---|
| Paper | `#F2F5F1` | Page background |
| Ink | `#15232B` | Text, outlines, primary buttons |
| Moss | `#24513F` | Charge buttons, host band, available hours |
| Porch amber | `#F4C042` | Charging state: LED, battery cells, button fill, badges |
| Rain | `#5B6E75` | Secondary text |

## Motion

- **Hero, once on load:** the charging cable draws itself from the wall unit to the car. Then the plug clicks in, a spark ring fires, the LED switches on and breathes, current flows along the cable, the battery cells fill one by one and the kWh counter ticks up to 7.2. A light drizzle falls a few times, then stops.
- **Responding to people:** charge buttons fill with amber from left to right on hover. Result cards rise in sequence. Map pins drop in, and a pin and its card highlight together. The heart pops when you save. The filter sheet slides up. In the booking quote, the battery meter fills and the kWh, miles and total count to their new values. On the host page, the earnings estimate counts as you drag. The address panel unlocks when a booking is confirmed.
- **Between pages:** a cross-document view transition fades between pages in browsers that support it.
- Everything above is turned off when the visitor asks for reduced motion. Those visitors see the final state straight away.

## Marketplace references

The design borrows patterns, not branding, copy or assets, from:

- [Airbnb](https://www.airbnb.com/): search by place, date and time, results beside a map with price pins, a sticky booking card, Instant booking, the address shown only after confirmation, and an inbox tied to each booking.
- [Etsy](https://www.etsy.com/): saved favorites (the heart), host profile pages showing each host's other listings, and reviews tied to completed orders.
- [Upwork](https://www.upwork.com/): Ask a question before committing, and a host's reply time on their profile.
- [Fiverr](https://www.fiverr.com/): a clear spec block and up-front pricing on each listing, plus the seller-side earnings pitch.

## Type, icons and libraries

- [Bricolage Grotesque](https://fontsource.org/fonts/bricolage-grotesque), a variable font from Fontsource with opsz, wdth and wght axes, under the SIL Open Font License ([license](assets/bricolage-LICENSE.txt)).
- [Lucide](https://lucide.dev/) icons, under the ISC License ([license](assets/Lucide-LICENSE.txt)).
- [Leaflet 1.9.4](https://leafletjs.com/), under the BSD 2-Clause License ([license](assets/leaflet-LICENSE.txt)). Map tiles come from [OpenStreetMap](https://www.openstreetmap.org/copyright) and need the attribution shown on the map. For heavy production traffic, use a tile provider that allows it.

## Photos

Found through [Openverse](https://openverse.org/), cropped to 3:2 and converted to WebP.

| File | Photo | Creator | License |
|---|---|---|---|
| `assets/plug.webp` | [Electric Car Charging Station](https://www.flickr.com/photos/29155878@N03/28116443138) | Open Grid Scheduler / Grid Engine | [CC0 1.0](https://creativecommons.org/publicdomain/zero/1.0/) |
| `assets/connectors.webp` | [Electric car charger](https://www.flickr.com/photos/65265630@N03/16498679991) | Janitors | [CC BY 2.0](https://creativecommons.org/licenses/by/2.0/) |

The 12 sample listing photos are credited in the plugin, at [plugkin-market/samples/credits.txt](../../plugins/plugkin-market/samples/credits.txt). Some of them show third-party charger hardware with its maker's logo. They illustrate fictional listings only.
