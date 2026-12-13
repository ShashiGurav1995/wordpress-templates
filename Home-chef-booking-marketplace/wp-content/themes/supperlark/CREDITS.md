# Supperlark design notes and credits

## Name and identity

Supperlark is an invented name: *supper* plus *lark*, a songbird and an old word for a bit of fun. Before adopting it we searched the web for food, chef and marketplace uses and found none.

The [original logo](assets/mark.svg) is a paprika rounded square with a linen lark. The lark's body is a serving cloche resting on a saffron plate. The wordmark sets "supper" in Instrument Serif and "lark" in its italic.

| Token | Hex | Used for |
|---|---|---|
| Linen | `#F6EFE4` | Page background |
| Crust | `#EDE3D3` | Panels, chips, message bubbles |
| Ink | `#241A15` | Text, outlines, dark bands |
| Paprika | `#B8452A` | Primary buttons, links, mark |
| Saffron | `#E9A83B` | Instant book tags, highlights, earnings panel |
| Basil | `#3F5A3A` | Confirmed states, open meals, verified badge |
| Plum, Sea | `#7A2B3A`, `#2F5D66` | Chef monograms |

Cards use thin rounded borders. Key panels (the menu card, booking card, sign-up form) carry a hard offset ink shadow, like a printed menu laid on a table.

## Motion

- **Home hero:** an illustrated table scene. The lark flies in and lands on the cloche, which lifts to show the dish. Steam rises, sparks twinkle, the candle flickers, wine pours, and the pendant lamp glows. The price tag swings in while its price counts up.
- **Headline:** the last words rotate between occasions ("date night", "birthdays", "Sunday supper" and others).
- **Cuisine strip:** a slow marquee that pauses on hover or keyboard focus.
- **Results:** cards rise in sequence as they scroll into view. The save heart pops with a small burst. The filter sheet slides up.
- **Menu page:** the hero photo settles in and the 14-day strip pops in day by day. In the booking card, a table drawing adds or removes a seat for every guest, and the total recounts.
- **Guides:** blocks reveal as you scroll, with stat count-ups. On the price guide, the estimator bars grow with the guest count. The earnings calculator updates live.
- **Account:** unread threads pulse, new messages pop in, and the private address panel unlocks with a key turn once a booking is confirmed. Notices drop in.
- **Navigation:** view transitions run between pages, and the header shrinks after scrolling.

With *reduce motion* switched on, the page goes straight to each animation's final state. The marquee becomes a wrapped list, and page transitions are turned off.

## Marketplace references

The theme borrows interaction patterns from these sites. It copies none of their names, art or code.

- [Airbnb](https://www.airbnb.com/): a pill-shaped finder (date, meal, guests, neighborhood). Format tabs above the results, a sticky booking card with a live total, Instant book, a private address revealed only after confirmation, and a chef-side "Cook with us" entry point.
- [Etsy](https://www.etsy.com/): saved favorites with the heart, maker-style chef profiles listing their other menus, and reviews tied to a completed purchase.
- [Upwork](https://www.upwork.com/): ask a question first, then a custom quote the guest can accept. Every new or edited menu goes through moderator review before it is listed.
- [Faire](https://www.faire.com/): tiered pricing. Each menu can set a lower price per guest from 8 guests, shown as "$72 from 8".

## Type, icons and libraries

- [Instrument Serif](https://github.com/Instrument/instrument-serif), regular and italic, under the SIL Open Font License 1.1 ([license](assets/instrument-serif-LICENSE.txt)).
- [Schibsted Grotesk](https://github.com/schibsted/schibsted-grotesk), variable weight, under the SIL Open Font License 1.1 ([license](assets/schibsted-LICENSE.txt)).
- [Lucide](https://lucide.dev/) icons, stored as path data in `assets/icons.json`, under the ISC License ([license](assets/Lucide-LICENSE.txt)).

No JavaScript libraries are used. `assets/site.js` is plain JavaScript.

## Photos

These were found through [Openverse](https://openverse.org/), then cropped, resized and converted to WebP.

| File | Photo | Creator | License |
|---|---|---|---|
| `assets/plating.webp` | [Chef Cook](https://stocksnap.io/photo/chef-cook-J2W0D3CO2L) | Fabrizio Magoni (StockSnap) | [CC0 1.0](https://creativecommons.org/publicdomain/zero/1.0/) |
| `assets/table.webp` | [Person sitting at a long gourmet meal](https://www.rawpixel.com/image/3282419/free-photo-image-restaurant-table-lunch) | rawpixel | [CC0 1.0](https://creativecommons.org/publicdomain/zero/1.0/) |
| `assets/spread.webp` | [Sharing restaurant dinner](https://www.rawpixel.com/image/5970543/sharing-restaurant-dinner) | rawpixel | [CC0 1.0](https://creativecommons.org/publicdomain/zero/1.0/) |

The sample menu photos are credited in the plugin, at [supperlark-market/samples/credits.txt](../../plugins/supperlark-market/samples/credits.txt). Five are CC0. The other seven are CC BY 2.0 and need that attribution kept wherever they are shown. They illustrate fictional menus and chefs and have no connection to the people or places pictured.

The hero scene and the logo were drawn for this theme in SVG.
