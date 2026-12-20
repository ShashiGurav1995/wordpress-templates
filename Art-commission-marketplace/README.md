# Gessowren art commission marketplace

Gessowren is a WordPress theme and companion plugin for a marketplace where people commission original, hand-made art from independent artists. The first niche is personal commissions: pet portraits, people and family portraits, house portraits, landscapes, botanical studies, characters and ink illustration. Prices are in US dollars, and artists can be anywhere.

Every listing is priced as one picture at three stages: a sketch, a colour study and a finished piece. Clients pick a stage, add extra subjects, a commercial licence or rush delivery, and choose how to receive the art: a digital file, a print or the original. They then book a slot in one of the artist's next three months. Each artist sets how many commissions they take a month, and every listing shows how many slots are left. The artist accepts, shares a sketch for approval, delivers the finished piece and handles revisions in one conversation. Moderators approve every new or changed listing and every review, check artists' portfolios, and handle reports, including reports of traced or AI-generated work.

[Open the local site](http://localhost/wordpress-templates/Art-commission-marketplace/) · [WordPress admin](http://localhost/wordpress-templates/Art-commission-marketplace/wp-admin/) · [Moderation queue](http://localhost/wordpress-templates/Art-commission-marketplace/wp-admin/admin.php?page=gessowren) · [Desktop screenshot](desktop.png) · [Mobile screenshot](mobile.png)

## Local preview

Start WampServer's Apache and MySQL services. The database is `wp_gessowren`. The administrator login is in `%USERPROFILE%\gessowren-local-admin.txt`, outside the repository.

The site has 16 fictional sample listings from 10 fictional artists, with illustrative ratings and sample reviews. Their example images are public-domain paintings and drawings by historical artists, each credited on its listing. Search indexing is turned off. One sample artist, Hearthlight Portraits, has their portfolio left unchecked on purpose, so you can see the moderation queue with something in it. Kennel & Easel is fully booked this month, so you can see how a full month looks.

When a guest follows a sign-up or login link on the request form, Gessowren keeps their quote choices in this browser tab for up to 30 minutes. The brief and photo fields appear after sign-in. The available months and the price are checked again when the client sends the request.

To try every side, sign up as a client and as an artist in two browser profiles. Then use the administrator account to approve the artist's listing and check their portfolio.

| Path | What it is |
|---|---|
| [wp-content/themes/gessowren/](wp-content/themes/gessowren/) | Theme: templates, design, motion, the commission sheet, the live request quote, the price guide, comparison pages, the income calculator, SEO metadata and structured data. |
| [wp-content/plugins/gessowren-market/](wp-content/plugins/gessowren-market/) | Plugin: roles, listings, tiers and add-ons, monthly slots, commission workflow, messaging with images, reviews, reports, moderation and sample data. |
| `gessowren.zip`, `gessowren-market.zip` | Installable copies of the theme and plugin. |

## Design references

The name, the wren-and-brushstroke mark and the layout are original. The features borrow from four marketplaces:

- **Fiverr:** packages. Each listing has up to three tiers that say what's included, how many days it takes and how many revisions come with it, plus add-ons for extra subjects, a commercial licence and rush delivery. On Gessowren the tiers are the same picture at three stages, shown side by side as a commission sheet.
- **Turo:** availability you can see before you ask. Instead of a calendar of days, artists set how many commissions they take a month, and listings show paint-well meters with the slots left in each of the next three months. Artist pages work like host profiles, with reply time, years taking commissions, what they will and won't draw, and every listing.
- **Taskrabbit:** choosing between providers. The compare tray holds up to three listings for a side-by-side view with a *Choose this artist* button, and every listing shows its rating and the artist's checked portfolio.
- **StockX:** a market view of prices. The [price guide](http://localhost/wordpress-templates/Art-commission-marketplace/prices/) shows the lowest, typical and highest price for each stage in every style, and slots that are running out are shown the way StockX shows what's left at a price.

## MVP feature map

| Requirement | Where it is |
|---|---|
| User roles | **Client**, **Artist** and **Moderator** roles. Administrators get the moderation capability too. Clients and artists don't see wp-admin or the admin bar. |
| Buyer and seller sign-up | `/join/`. Visitors choose *Commission art* or *Take commissions*. The form has a honeypot and a timing check against bots, and it works whether or not WordPress's "Anyone can register" setting is on. A client can later become an artist from **My account → Take commissions**. |
| Provider profiles | Public artist pages at `/artist/<name>/` show the studio, bio, location, reply time, the years they've taken commissions, what they will and won't draw, the media they work in, a "Portfolio checked" badge, slots for the next three months, every listing and reviews. They exist only for artists with a live listing. Artists edit theirs in **My account → Artist profile**. Changing the portfolio link sends it back for checking. |
| Listings | Up to 8 per artist. Each has a style, medium, an example image, a description, and up to three tiers (sketch, colour study, finished piece) with a price, days of work, revisions and what's included. Tiers can't cost less than the tier before. Listings can offer extra subjects, a commercial licence, rush delivery (40% more for 40% fewer days) and up to three delivery formats. Shipping an original isn't offered for digital work. Artists must confirm each listing is hand-made, without generative AI, and can pause, resume, edit and delete listings. |
| Search and filters | `/commissions/` filters by keyword, style, medium, delivery format, turnaround, maximum price, artist country, rating, open slots this month, commercial licence and rush. Sort by recommended, price, fastest turnaround, rating, most slots open or newest. Active filters appear as removable chips, and on phones the filters open as a bottom sheet. Any listing can be saved or added to a compare tray of up to three. |
| Enquiry or booking flow | From a listing, pick a tier on the commission sheet, set the subjects, format and add-ons, choose a month, describe the piece and attach a reference photo. The total and the 50% deposit are shown before sending. Sending a request holds a slot in that month with one conditional SQL update, so two clients can't take the last slot, and a refused request names the next month with room. Or ask the artist a question first. The artist accepts or declines. After that the commission moves through *Sketch review*, *In progress*, *Delivered* and *Completed*. Sketches and deliveries need an image, and clients can ask for as many revisions as the tier includes. Declining or cancelling releases the slot. |
| Messaging | Each commission or question has a private conversation that accepts text and images, with unread counts in the header and inbox, system notes on each status change, and email notifications. Members can start 8 conversations and send 20 messages per 10 minutes. |
| Ratings | Only the client on a completed commission can leave a review, once each. A moderator approves it before it's published. Listings and artists show average ratings, and `/reviews/` shows the distribution. |
| Admin moderation | **Gessowren → Moderation** in wp-admin lists pending listings, portfolios to check, pending reviews and open reports, with a count badge in the menu. Moderators approve a listing or return it with a reason, check a portfolio or ask for a correction, publish or delete reviews, and hide a reported listing with a reason or close the report. Report reasons include stolen or traced artwork and generative AI presented as hand-made. Any edit sends a listing back to the queue. |
| Payment model | Payment is offline. When an artist accepts, they invoice the 50% deposit, and the client pays the balance on delivery. This MVP doesn't process cards or take a commission. |

## Search visibility

These public pages target the "art commission marketplace" angle, each with a matching search intent:

- [Art commissions](http://localhost/wordpress-templates/Art-commission-marketplace/commissions/), filterable by style such as [pet portraits](http://localhost/wordpress-templates/Art-commission-marketplace/commissions/?style=pet): buying and booking intent.
- [Art commission price guide](http://localhost/wordpress-templates/Art-commission-marketplace/prices/): what a sketch, colour study and finished piece cost in each style, and what changes the price.
- [Compare artists and prices](http://localhost/wordpress-templates/Art-commission-marketplace/compare/): per-style tables, plus a side-by-side view of up to three listings.
- [Client reviews](http://localhost/wordpress-templates/Art-commission-marketplace/reviews/): review intent.
- [Artist directory](http://localhost/wordpress-templates/Art-commission-marketplace/artists/) and [how commissioning works](http://localhost/wordpress-templates/Art-commission-marketplace/how-it-works/), which has FAQ structured data.
- [Open commissions on Gessowren](http://localhost/wordpress-templates/Art-commission-marketplace/sell/): supply side, with a monthly income calculator and what moderators check.

Every page has its own title, meta description, Open Graph tags and a canonical URL. The home page carries Organization and WebSite structured data, with a SearchAction. Real listings carry BreadcrumbList and Product structured data, with an AggregateOffer across the tiers and an AggregateRating from published reviews. Real artist pages carry ProfilePage. Filtered results, account pages, the saved list, sample listings and sample artist pages are all marked noindex. Sample listings and member accounts are also left out of the sitemap.

## Install on another WordPress site

1. Use a fresh single-site WordPress install with PHP 8.1 or later. Set **Settings → Permalinks** to *Post name*, **Settings → Reading** to *Your latest posts*, and **Settings → General → Timezone** to your city (the local copy uses New York). Slot months follow the site timezone.
2. Upload and activate **gessowren-market.zip** under **Plugins → Add Plugin → Upload Plugin**. This creates the roles and the pages `commissions`, `artists`, `prices`, `compare`, `reviews`, `how-it-works`, `sell`, `saved`, `login`, `join` and `account`. Listings live at `/commission/<name>/` and artist pages at `/artist/<name>/`.
3. Upload and activate **gessowren.zip** under **Appearance → Themes → Add Theme → Upload Theme**.
4. Optional, on a test site only: turn on *Discourage search engines* under **Settings → Reading**, then go to **Gessowren → Sample data → Load sample data**. Remove the samples from the same screen before going live.
5. To give someone moderation access without full admin, create them a user with the **Moderator** role.

## Manual verification

Use separate browser profiles for the artist and client. These checks cover the full commission workflow.

1. A filled honeypot and a form sent within two seconds are both refused, and no account is created.
2. Sign up as an artist, fill in the profile with one slot a month, and check that a listing without the hand-made confirmation is refused. Add a listing with a photo and check it stays hidden until a moderator approves it and checks the portfolio.
3. As a client, check that a brief under 20 characters, an add-on the listing doesn't offer and a month that isn't shown are all refused. Request the finished piece with a reference photo, and check it holds the month's only slot. A second client is refused and told the next month has room. The artist declines, the slot comes back, and the second client books it.
4. Check that a client can't skip to *Completed* and can't open another client's commission. The artist accepts, then tries to send a sketch without an image and is refused. They share a sketch, the client approves it, the artist delivers, the client asks for the one included revision, and after the second delivery *Revision* is no longer offered. The client accepts the artwork.
5. The client posts a review, it waits for a moderator, a second review is refused, and once approved it shows on the listing. Book next month, withdraw, and check the slot returns. Ask a question, get a reply with an image, report the listing, close the report, and pause the listing to take it off the site.

## Adapting it and launching

- **Another niche:** edit `GSW_STYLES`, `GSW_MEDIA` and `GSW_FORMATS` in [gessowren-market.php](wp-content/plugins/gessowren-market/gessowren-market.php), and the matching copy in the theme templates. The commission sheet works for any service sold in stages, such as tattoo designs, logos or illustrated maps.
- **Business rules:** constants at the top of the plugin set the 8-listing limit, the three bookable months, the rush rate, the 50% deposit, the 5-subject maximum, print and original shipping fees, and the artist countries.
- **Before public launch:** set up HTTPS, working email for password resets and notifications, backups, and spam protection on sign-up. Publish terms that cover copyright and usage rights, refunds on deposits and acceptable subjects, plus a privacy policy. Leave logged-in pages out of full-page caching. Add a payment provider if Gessowren should collect deposits, then turn indexing back on.

[Design notes, motion and asset credits](wp-content/themes/gessowren/CREDITS.md) · [Sample image credits](wp-content/plugins/gessowren-market/samples/credits.txt)

## Rebuild the installable files

The repository ignores ZIP files. From this template's directory, run these commands in PowerShell to package the [theme](wp-content/themes/gessowren/) and [plugin](wp-content/plugins/gessowren-market/). Each archive contains one folder. Local settings, accounts and database records stay on the original site.

```powershell
tar.exe -a -c -f gessowren.zip -C wp-content/themes gessowren
tar.exe -a -c -f gessowren-market.zip -C wp-content/plugins gessowren-market
```
