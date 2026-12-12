# Wyndwares (animated edition): a local handmade marketplace

This is the animated edition of `wyndwares-local-makers`. The marketplace, plugin, pages and SEO are the same. The theme adds a motion layer themed on walking down a lane. See [Motion layer](#motion-layer) below.

**Wyndwares** is an original WordPress theme with a companion plugin for a marketplace of handmade goods and craft workshops from makers in one town. A *wynd* is an old word for a narrow lane between houses. The site is for the things made along those lanes.

Buyers browse by craft or by neighbourhood. They can request to buy a finished piece, ask for a quote on a commission, or book a seat at a workshop. Makers accept each request before anything is sold. Every new maker is reviewed by a person, and every review is tied to a completed order.

The logo is an enamel street plate with a winding lane drawn as a **W**, with a dashed marigold centre line. The same plates are used across the site as neighbourhood navigation and filters.

| Folder | What it is |
|---|---|
| `wyndwares/` | A complete WordPress install. |
| `wyndwares/wp-content/themes/wyndwares/` | The theme: design, templates, SEO meta and structured data, filter rail, compare tray and fee calculator. The motion layer is in `assets/css/motion.css` and `assets/js/motion.js`. |
| `wyndwares/wp-content/plugins/wyndwares-core/` | The plugin: roles, listings, maker profiles, search filters, requests and bookings, messaging, reviews, saved items, moderation, emails, the dashboard and one-click demo setup. It works without WooCommerce. |

## How the reference sites shaped it

The design borrows patterns from each reference site. No branding, copy or assets were copied.

- **Airbnb**: browsing by place, a sticky booking card on the listing page, dated sessions with seats left, and an inbox that is part of the booking.
- **Etsy**: maker shop pages with a cover, avatar, tagline, policies and reviews, saved items (the heart), and "more from this maker".
- **Upwork**: commissions as requests for a quote. The buyer sends a brief, the maker sends a price, and the buyer can then accept.
- **Fiverr**: clear provider profiles with a rating, the year they started making, and a verified badge, plus simple pricing for providers.

## MVP feature map

| Requirement | Where it lives |
|---|---|
| User roles | **Buyer**, **Maker** and **Moderator** roles (`includes/roles.php`). Buyers and makers never see wp-admin and are sent to their dashboard. Administrators can do everything. |
| Buyer and seller signup | `[wynd_signup]` on the **Join** page. Visitors pick *Buy handmade* or *Sell what I make*, and `?as=maker` preselects selling. Makers add a shop name, craft, neighbourhood, a short pitch and a "made by me, based locally" pledge. Signup has a honeypot and a timing check against bots. Buyers can open a shop later from their dashboard. |
| Provider profiles | Maker shop pages (`single-wynd_maker.php`) with a cover, avatar, tagline, neighbourhood plate, crafts, the year they started making, verified badge, listings, workshop dates, collection, payment and policy notes, reviews, an "Ask the maker" form and a report link. Makers edit the profile in **Dashboard → Shop profile**. |
| Listings | Three kinds. **Ready to buy** pieces have stock. **Made to order** pieces have a lead time and are quoted. **Workshops** have dates and a seat limit for each date. Makers add photos, materials, size, care notes, and how buyers can get the item (collection, local delivery with a fee, or post with a fee). Makers can pause, resume and delete listings. |
| Search and filters | Listings archive at `/listings/`. Buyers can filter by keyword, neighbourhood (as street plates), craft, type, price range, how they get it, rating and verified makers only. Results can be sorted by recommended, price, top rated or soonest workshop. Active filters show as removable chips. On mobile the filters open in a drawer. Craft pages (`/handmade/ceramics/`) and neighbourhood pages (`/near/mill-lane/`) use the same layout. The makers directory (`/makers/`) has its own filters. |
| Enquiry and booking flow | **Ask the maker** messages from any listing or shop page. **Request to buy / Request a quote / Request to book** puts the order or booking in the *Awaiting maker* state. From there the maker can **accept** it (stock is reduced and seats are held), **decline** it with a note, or send a **quote** for a commission. The maker can then mark it **ready**, and the maker or buyer marks it **completed**. Buyers can cancel while a request is awaiting the maker or accepted. Every change posts a note into the conversation and sends an email. |
| Messaging | One conversation per buyer and maker, in **Dashboard → Messages**. It shows unread counts in the header and dashboard, links each conversation to the listing it is about, lets either side report a conversation, and allows at most 20 messages per 10 minutes. |
| Ratings | Star reviews come only from completed orders and are marked *Verified order*. Makers can reply publicly. Reviews that contain links are held for a moderator. Averages are kept for each listing and each maker. |
| Admin moderation | **Marketplace → Moderation** has a queue of new makers, listings waiting for review, open reports and held reviews, with a count shown in the admin menu. Moderators can approve, verify, unverify, decline, reject a listing with a reason (the maker sees the reason), hide reported content, resolve reports, approve reviews and delete reviews. Listings from unverified makers wait for review. When the setting is on, listings from verified makers go live immediately. Moderators can also cancel any open order. |
| Payment model | Payment is offline (request first, then pay the maker). The buyer pays the maker directly after the maker accepts, using the payment notes in the maker's profile. The plugin records commission on completed orders: Starter at 6%, or Studio at £9 a month plus 3%, and both rates can be changed in settings. See *Before launch* for adding card payments. |

## SEO pages

| Page | Template | Angle |
|---|---|---|
| Craft workshops in Hollinsford | `template-workshops.php` | Booking. A dated list of upcoming sessions with craft filters, seats left and a Book button. Each session gets `Event` schema on its listing page. |
| Pricing & fees | `template-pricing.php` | Pricing. Shows the buyer, Starter and Studio plans, a live fee calculator that recommends a plan, and an FAQ with `FAQPage` schema. |
| Reviews of local makers in Hollinsford | `template-reviews.php` | Reviews. Shows the site-wide average, a star breakdown you can filter by, craft filters and pagination. |
| Compare: ways to buy handmade locally | `template-compare.php` | Comparison. Compares a local marketplace with global online marketplaces, craft fairs and buying through social media, in a table and a "when to choose what" section. The same page shows up to 3 listings side by side (`?ids=1,2,3`), filled from the compare tray. |
| How it works | `template-how.php` | Explains buying, selling, moderation and the FAQ, with `FAQPage` schema. |
| Sell your handmade work in Hollinsford | `template-sell.php` | A landing page for recruiting makers. |

Craft pages and neighbourhood pages are the long-tail pages. Their titles follow patterns such as *"Handmade ceramics & pottery in Hollinsford, from local makers"* and *"Makers and handmade goods in Mill Lane, Hollinsford"*. They include keyword-rich descriptions, related workshops and makers, and `ItemList` schema.

The theme outputs:

- titles, meta descriptions, canonical URLs and Open Graph tags
- `Organization` and `WebSite` with SearchAction on the home page
- `Product` with `Offer`, `AggregateRating` and `Review` on listings, or `Event` for each workshop date
- `LocalBusiness` with ratings on maker pages
- `BreadcrumbList` everywhere

Filtered and sorted URLs, search results, compare results and the account pages are `noindex`. The meta tags step aside when Yoast, Rank Math, AIOSEO or The SEO Framework is active.

## Install

1. Create an empty MySQL database called **`wp_wyndwares_local_makers_animated`**. `wp-config.php` already points at it, using the same database user as the other templates in this repo.
2. Open `http://localhost/wordpress-templates/wyndwares-local-makers-animated/wyndwares/` and complete the WordPress installer.
3. Go to **Appearance → Themes** and activate **Wyndwares**. Activate the theme *before* running setup so the menus are assigned to it.
4. Go to **Plugins** and activate **Wyndwares Core**.
5. Go to **Tools → Wyndwares setup** and click **Run setup**. It takes a minute while it imports the photos. Setup creates:
   - 7 crafts, 6 neighbourhoods, 7 maker shops (two of them unverified, so you can see the difference the badge makes) and 30 listings, including workshops dated from today
   - every page above, plus Join, Sign in, Dashboard, Marketplace rules & safety, About, Contact and a Journal with 3 guides
   - all four menus and `/%postname%/` permalinks
   - sample data: a buyer account (**robin**) with orders in every state, a conversation, saved items, and 20 reviews tied to completed orders
6. The setup screen shows the shared demo password. Sign in at **/sign-in/** as `robin` (buyer) or `fernhollow` (maker) to try each side. Sign in as an administrator to use the moderation queue. To see it fill up, join as a new maker from a private window: the new shop waits there for approval.
7. Go to **Marketplace → Settings** to change the town name, the "within 15 miles" wording, the currency, the commission rates, the Studio plan, whether signups are open, auto-publishing for verified makers, whether every review is held, and the moderation email. Go to **Appearance → Customize → Wyndwares home page** to change the hero text and the footer note.

## Motion layer

Every effect is drawn from the brand: enamel street plates, the winding lane in the logo and its dashed marigold centre line.

| Where | What moves |
|---|---|
| First visit to the home page | A short intro (about 2 seconds, once per browser session). The plate frame and the **W** lane draw themselves, the dashes start walking, the name rises letter by letter, then the plate splits open onto the page. Visitors can skip it by clicking, pressing any key or using **Skip intro**. |
| Moving between pages | An enamel plate slides across while the next page loads, then slides away when it arrives. This applies to internal links and to form submissions. It skips new tabs, downloads, hash links, wp-admin and the login/logout pages. |
| Header | Items drop in on load. The logo's lane draws itself, and its dashes walk when hovered. A dashed lane line under the header shows how far down the page you are. A pill glides between menu links. The unread-messages badge pings. |
| Home hero | The headline rises word by word. The finder and the street plates follow, and the plates swing on their nails. The lane draws, then a marigold lantern walks along it as you scroll and lights each stop it passes. The stops drift with the pointer and the scroll. The search box types example searches while it is empty. Faint dashed lanes drift in the background, and a ticker of streets and crafts runs below the hero. |
| Scrolling | Section headings wipe in over a dashed underline. Cards rise in 3D, and their photos "develop" from soft and faded to sharp. Review cards land like postcards. Workshop dates flip down like a desk calendar. Step numbers stamp in and their connecting lines draw. Trust icons and comparison ticks draw themselves. Stars fill, review bars grow, and averages, prices and dashboard figures count up. |
| Hover and touch | Listing and craft photos tilt toward the pointer, with a glare. Plates wobble on a loose rivet and catch a shine. Buttons pull toward the pointer and leave an ink ripple when pressed. Maker and plan cards lift. |
| Marketplace actions | Saving a listing makes the heart thump and burst into small hearts. Adding a listing to compare flies its photo into the tray, which springs up. Prices, totals and the fee calculator tick when they change, and the calculator's verdict flashes. The featured plan and the booking card get a marching dashed border. |
| Pages | FAQs open and close smoothly. Listing galleries crossfade between photos, and hovering the main photo zooms in like a loupe. Maker shop covers move with scroll. A tab line follows the section you are reading. Messages pop into conversations. Notices slide in, and error notices shake. Requests awaiting a maker show a breathing dot. A back-to-top button fills a ring as you scroll. |

**Accessibility and safety**

- Visitors whose system asks for reduced motion get the static design. No intro, no wipe and nothing hidden.
- **Pause animations** in the footer turns everything off immediately and remembers the choice. **Play animations** turns it back on.
- Content starts hidden only while `html.wy-motion` is set. If `motion.js` hasn't started within 4 seconds, the page falls back to the static design. Each effect runs on its own, so one failure can't block the rest.
- Tilt, magnetic buttons and the loupe run only with a mouse or trackpad. Scroll work shares one listener per frame, and the lantern loop stops when the hero is off screen.
- The theme version is 1.1.0. The original `wyndwares-local-makers` theme is unchanged.

This copy also fixes three layout bugs that are still in the original theme:

- the header search icon overlapped the placeholder;
- the hero search field had a stray border;
- on phones the hero was wider than the screen.

## Shortcodes

| Shortcode | Purpose |
|---|---|
| `[wynd_signup]`, `[wynd_login]`, `[wynd_dashboard]` | The account screens. |
| `[wynd_listings craft="" area="" kind="" maker="" limit="8" sort="" ids=""]` | A grid of listings. |
| `[wynd_makers craft="" area="" limit="6"]` | A grid of maker cards. |
| `[wynd_workshops limit="12" craft=""]` | A dated list of upcoming workshop sessions. |

The plugin's front-end forms work with any theme. `assets/core.js` handles their behaviour, and `assets/core.css` gives fallback styling when Wyndwares is not the active theme.

## Before launch

- [ ] **Remove the sample reviews, orders and buyer accounts** (Tools → Wyndwares setup → **Remove sample activity**, with the option to delete the demo accounts too). They are only for previewing the design. Publishing invented reviews misleads buyers and is illegal in many countries.
- [ ] Replace the demo makers, listings and photos with real ones. Rewrite the template copy about moderation times, reply times, monthly commission invoices and plan switching so it matches how you actually run the marketplace.
- [ ] Decide how commission is collected. The plugin records it for each completed order, but sending invoices is up to you.
- [ ] Online card payments are a phase-2 step. A typical route is Stripe Connect, so buyers pay at acceptance and makers are paid out automatically. The plugin's `accepted` and `completed` status changes are the natural points to add payment capture and payout.
- [ ] Set up a real email sender (SMTP, with SPF and DKIM), because requests, messages and moderation all rely on email.
- [ ] Add privacy and terms pages, and link them in the footer menus.
- [ ] Run a trademark search on the name "Wyndwares" before commercial use. The name and logo are original concepts, but they have not been cleared.

## Credits

- Font: [Bricolage Grotesque](https://fonts.google.com/specimen/Bricolage+Grotesque) from Google Fonts (SIL Open Font License).
- The logo, favicon, icons and street-plate motif are original work for this template.
- Demo photos are from [Unsplash](https://unsplash.com) under the [Unsplash License](https://unsplash.com/license). They are free to use; credit is appreciated but not required.

| File | Source |
|---|---|
| `b-baskets.jpg` | https://images.unsplash.com/photo-1601330862030-1e08c703ac04 |
| `b-flowers.jpg` | https://images.unsplash.com/photo-1586802005224-03286636cbca |
| `b-gray.jpg` | https://images.unsplash.com/photo-1626037235530-fe56de7d6459 |
| `b-weaving.jpg` | https://images.unsplash.com/photo-1768902406144-a348c559c73c |
| `b-wicker.jpg` | https://images.unsplash.com/photo-1455669175216-9017c9b02fc6 |
| `c-amber.jpg` | https://images.unsplash.com/photo-1572726729207-a78d6feb18d7 |
| `c-group.jpg` | https://images.unsplash.com/photo-1643122966676-29e8597257f7 |
| `c-jar.jpg` | https://images.unsplash.com/photo-1668112037360-900ff60ef6f7 |
| `c-light.jpg` | https://images.unsplash.com/photo-1634391922288-1a8e9661ee18 |
| `c-pillars.jpg` | https://images.unsplash.com/photo-1613068431228-8cb6a1e92573 |
| `c-soap.jpg` | https://images.unsplash.com/photo-1454873019514-eae2f086587a |
| `j-bracelets.jpg` | https://images.unsplash.com/photo-1766560360281-d3c264734a1f |
| `j-bracelets2.jpg` | https://images.unsplash.com/photo-1766560359809-3a727c487fe6 |
| `j-earrings.jpg` | https://images.unsplash.com/photo-1573227895118-8f8fa1172a09 |
| `j-leather.jpg` | https://images.unsplash.com/photo-1573227890085-12ab5d68a170 |
| `j-making.jpg` | https://images.unsplash.com/photo-1715374033196-0ff662284a7e |
| `j-necklaces.jpg` | https://images.unsplash.com/photo-1523252012848-c22188792c27 |
| `k-artclass.jpg` | https://images.unsplash.com/photo-1757085242652-f8cd4d3de889 |
| `k-potclass.jpg` | https://images.unsplash.com/photo-1682868067843-11fbc221174a |
| `k-vase.jpg` | https://images.unsplash.com/photo-1673339065092-e01d53e6a3a3 |
| `l-belts.jpg` | https://images.unsplash.com/photo-1531415379234-6af0a43b26aa |
| `l-handbag.jpg` | https://images.unsplash.com/photo-1637759292654-a12cb2be085e |
| `l-satchel.jpg` | https://images.unsplash.com/photo-1473188588951-666fce8e7c68 |
| `l-tools.jpg` | https://images.unsplash.com/photo-1647502210988-19681f03a7a0 |
| `l-walletkit.jpg` | https://images.unsplash.com/photo-1628483211662-9bcc692c46dc |
| `l-wallets.jpg` | https://images.unsplash.com/photo-1632107727999-8c23443472cb |
| `m-deco.jpg` | https://images.unsplash.com/photo-1769425158985-8452c0e54194 |
| `m-forge.jpg` | https://images.unsplash.com/photo-1528717384022-f8d665c86909 |
| `m-sign.jpg` | https://images.unsplash.com/photo-1766933330352-81ff095ad04a |
| `m-stall.jpg` | https://images.unsplash.com/photo-1766932140828-ba193068fdd1 |
| `p-bowls.jpg` | https://images.unsplash.com/photo-1577576223085-3eb295cd414f |
| `p-mug.jpg` | https://images.unsplash.com/photo-1495100497150-fe209c585f50 |
| `p-mugs.jpg` | https://images.unsplash.com/photo-1597696929644-a2157a251a43 |
| `p-plate.jpg` | https://images.unsplash.com/photo-1598815272841-4e85a77e0a67 |
| `p-vases.jpg` | https://images.unsplash.com/photo-1597696929736-6d13bed8e6a8 |
| `p-wheel.jpg` | https://images.unsplash.com/photo-1595351298020-038700609878 |
| `p-white.jpg` | https://images.unsplash.com/photo-1520408222757-6f9f95d87d5d |
| `t-beanie.jpg` | https://images.unsplash.com/photo-1544967919-44c1ef2f9e7a |
| `t-bear.jpg` | https://images.unsplash.com/photo-1704966030514-0fa48f1e6c5e |
| `t-knits.jpg` | https://images.unsplash.com/photo-1598871956091-1b9681ae2bf0 |
| `t-knitting.jpg` | https://images.unsplash.com/photo-1632649027900-389e810204e6 |
| `t-orange.jpg` | https://images.unsplash.com/photo-1773747203069-50170091264e |
| `t-yarn.jpg` | https://images.unsplash.com/photo-1513890333407-6f85205e8ef2 |
| `w-bench.jpg` | https://images.unsplash.com/photo-1444208393177-b2a88904ed8d |
| `w-bowl.jpg` | https://images.unsplash.com/photo-1558649332-07f21970d309 |
| `w-carve.jpg` | https://images.unsplash.com/photo-1444069788560-6ae1deb4c0d4 |
| `w-heart.jpg` | https://images.unsplash.com/photo-1765120827286-5bf71b7c50e0 |
| `w-hold.jpg` | https://images.unsplash.com/photo-1651589822716-2bb531112b8a |
| `w-set.jpg` | https://images.unsplash.com/photo-1645205441056-895632a8f5d9 |

- Licence: GPL-2.0-or-later.
