# Wattperch design notes and credits

## Identity

The [original logo](assets/mark.svg) cuts a white charging bolt through an orange location pin. Navy type, warm orange controls and a pale blue sky echo the landscape in [the Portland banner](assets/portland.webp). The illustration was generated for this theme using OpenAI image generation.

## Motion

- The headline, description and finder enter in sequence. A small pulse traces the cable and the status light blinks twice.
- The charger carousel scrolls one listing per click. Cards rise in sequence, the save heart pops and filter panels slide into view.
- Map pins and their cards highlight together. The booking meter, range estimate, total and host earnings respond to changes in the form.
- Reduced motion preferences disable these effects.

## Marketplace references

- [Airbnb](https://www.airbnb.com/) influenced the location and date search and separate host entry point.
- [Etsy](https://www.etsy.com/) informed the saved charger controls and photo-led results.
- [Upwork Project Catalog](https://support.upwork.com/hc/en-us/articles/4408644453395-How-we-review-your-Project-Catalog-project) informed listing moderation.
- [Fiverr](https://www.fiverr.com/) informed service filters and the upfront quote.

## Type, icons and libraries

- [DM Sans](https://fontsource.org/fonts/dm-sans) from Fontsource, under the SIL Open Font License ([license](assets/dm-sans-LICENSE.txt)).
- [Bricolage Grotesque](https://fontsource.org/fonts/bricolage-grotesque), a variable font from Fontsource with opsz, wdth and wght axes, under the SIL Open Font License ([license](assets/bricolage-LICENSE.txt)).
- [Lucide](https://lucide.dev/) icons, under the ISC License ([license](assets/Lucide-LICENSE.txt)).
- [Leaflet 1.9.4](https://leafletjs.com/), under the BSD 2-Clause License ([license](assets/leaflet-LICENSE.txt)). Map tiles come from [OpenStreetMap](https://www.openstreetmap.org/copyright) and need the attribution shown on the map. For heavy production traffic, use a tile provider that allows it.

## Photos

Found through [Openverse](https://openverse.org/), cropped to 3:2 and converted to WebP.

| File | Photo | Creator | License |
|---|---|---|---|
| `assets/plug.webp` | [Electric Car Charging Station](https://www.flickr.com/photos/29155878@N03/28116443138) | Open Grid Scheduler / Grid Engine | [CC0 1.0](https://creativecommons.org/publicdomain/zero/1.0/) |
| `assets/connectors.webp` | [Electric car charger](https://www.flickr.com/photos/65265630@N03/16498679991) | Janitors | [CC BY 2.0](https://creativecommons.org/licenses/by/2.0/) |

The sample listing images are credited in the plugin, at [plugkin-market/samples/credits.txt](../../plugins/plugkin-market/samples/credits.txt). Some of them show third-party charger hardware with its maker's logo. They illustrate fictional listings only.
