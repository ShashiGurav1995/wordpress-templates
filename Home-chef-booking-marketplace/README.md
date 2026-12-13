# Supperlark home chef booking marketplace

Supperlark is a WordPress theme and companion plugin for a marketplace where people book independent home chefs to cook in their own kitchen. A chef can offer a private dinner, a family-style feast, a cooking class or a week of meal prep. The starter market is Chicago, with 12 neighborhoods, and prices are in US dollars per guest.

Guests search by date, lunch or dinner, guest count and neighborhood. They can book instantly, send a booking request, or ask a question and get a custom quote. Chefs publish menus, set prices and the days they cook, and accept bookings. Moderators approve every new or edited menu and every review, and handle reports.

[Open the local site](http://localhost/wordpress-templates/Home-chef-booking-marketplace/) · [WordPress admin](http://localhost/wordpress-templates/Home-chef-booking-marketplace/wp-admin/) · [Moderation queue](http://localhost/wordpress-templates/Home-chef-booking-marketplace/wp-admin/admin.php?page=supperlark) · [Desktop screenshot](desktop.png) · [Mobile screenshot](mobile.png)

## Local preview

Start WampServer's Apache and MySQL services. The database is `wp_supperlark`. The administrator username and password are in `%USERPROFILE%\supperlark-local-admin.txt`, outside this repository.

The site holds 12 fictional sample menus from 11 fictional chefs, each with illustrative ratings and two sample reviews. Search engine indexing is turned off.

To try both sides of the marketplace:

1. Sign up as a guest in one browser profile and as a chef in another.
2. Use the administrator account to approve the chef's menu.

| Path | What it is |
|---|---|
| [wp-content/themes/supperlark/](wp-content/themes/supperlark/) | Theme: templates, design, motion, SEO metadata and structured data, booking quote, price estimator and earnings calculator. |
| [wp-content/plugins/supperlark-market/](wp-content/plugins/supperlark-market/) | Plugin: roles, menus, availability and meal reservation, messaging and quotes, reviews, reports, moderation and sample data. |
| `supperlark.zip`, `supperlark-market.zip` | Installable copies of the theme and plugin. |

This folder also contains an earlier, unrelated theme, Tavolune, at `wp-content/themes/tavolune/` and in `tavolune.zip`. Supperlark doesn't use it, and it was left unchanged.

## Design references

The name, logo, illustrations and copy are original. The features borrow familiar patterns from four marketplaces:

- **Airbnb:** a single finder for date, meal, guests and neighborhood, with format tabs above the results. Each menu has a sticky booking card with a live total and Instant book. The guest's address is shown to the chef only after the booking is confirmed. Chefs get their own "Cook with us" entry point.
- **Etsy:** saved favorites, maker-style chef profiles that list the chef's other menus, and reviews limited to completed purchases.
- **Upwork:** a guest can ask a question first, and the chef replies with a custom quote that the guest accepts or declines. New and edited menus wait for review, as in Upwork's [Project Catalog review](https://support.upwork.com/hc/en-us/articles/4408644453395-How-we-review-your-Project-Catalog-project).
- **Faire:** tiered pricing. A menu can set a lower price per guest from 8 guests, shown as "$72 from 8".

## MVP feature map

| Requirement | Where it is |
|---|---|
| User roles | **Guest**, **Chef** and **Moderator** roles. Administrators also get the moderation capability. Guests and chefs never see wp-admin; they are sent to My account instead. |
| Buyer and seller sign-up | `/join/`. Visitors choose *Book a chef* or *Cook as a chef*, and `?role=chef` preselects the chef option. The form has a honeypot field and a timing check against bots. It works whether or not WordPress's "Anyone can register" setting is on. A new chef goes straight to their profile, then to their first menu. |
| Provider profiles | Public chef pages at `/chef/<name>/` show a specialty, story, cooking-since year, reply time, combined rating, certificate badge, neighborhoods, menus and reviews. Chefs edit their profile under **My account → Profile**. The certificate badge appears only after a moderator ticks "I checked the chef's certificate" while approving a menu. Changing the certificate removes the badge. |
| Listings | Each chef can publish up to 6 menus. A menu has: a title, description, cuisine and format, courses, price per guest, optional group price, minimum and maximum guests, diets and what's included, the chef's hours on site, notice period, days, lunch and/or dinner, neighborhoods, a cancellation policy (Flexible, Moderate or Firm), an Instant book switch and a photo. Chefs can pause, resume, edit and delete menus. |
| Search and filters | `/chefs/` filters by date, meal, guests, neighborhood, cuisine, format, diets, what's included, maximum price, minimum rating, Instant book and keyword. Results sort by recommended, lowest price, highest rated or newest, and active filters appear as removable chips. With a date and meal selected, only chefs who are free then appear, and the total shown covers the whole party. Each menu page shows a 14-day strip of open meals. |
| Enquiry or booking flow | From a menu, choose **Book now** (on Instant book menus), **Request booking** or **Ask for a quote**. Instant book menus confirm straight away; otherwise the request stays *Requested* until the chef accepts or declines. A question becomes *Offered* when the chef sends a quote, and the guest accepts it to book. Each chef can take one booking per date and meal, reserved with an atomic option insert, so two guests can't book the same meal. The chef can also block dates. Cancelling or declining frees the meal again. After the date, the chef marks the meal *Completed*. |
| Messaging | Each booking or question has its own private conversation. The header and inbox show unread counts, every status change posts a system note, and email notifications are sent. Senders are rate-limited (20 messages per 10 minutes). The guest's street address appears in the thread only once the booking is confirmed. |
| Ratings | Only the guest on a completed meal can review it, and only once. A moderator approves the review before it's published. Menus and chef pages show average ratings. |
| Admin moderation | In wp-admin, **Supperlark → Moderation** lists pending menus, pending reviews and open reports, with a count badge on the menu. Moderators can: <br>• approve a menu (optionally confirming the chef's certificate), or reject it with a reason the chef sees; <br>• publish or delete reviews; <br>• hide a reported menu with a reason, or close the report. <br>Any edit sends a menu back to the queue. |
| Payment model | Payment is offline. The guest sees the total before booking and pays the chef directly by whatever method they agree in messages. This MVP doesn't process cards or take a commission. |

## Search visibility

Each public page targets the "home chef booking marketplace" angle with its own search intent:

- [Find a chef](http://localhost/wordpress-templates/Home-chef-booking-marketplace/chefs/): booking intent, by cuisine, format and neighborhood.
- [Private chef prices](http://localhost/wordpress-templates/Home-chef-booking-marketplace/pricing/): median price per guest by format and cuisine, a group estimator, every menu in price order and a price FAQ.
- [Private chef vs catering vs restaurant](http://localhost/wordpress-templates/Home-chef-booking-marketplace/compare/): comparison intent.
- [Guest reviews](http://localhost/wordpress-templates/Home-chef-booking-marketplace/reviews/): review intent.
- [How booking works](http://localhost/wordpress-templates/Home-chef-booking-marketplace/how-it-works/): steps, booking statuses and a FAQ.
- [Cook with Supperlark](http://localhost/wordpress-templates/Home-chef-booking-marketplace/cook-with-us/): the chef side, with an earnings calculator.

Every page has its own title, meta description, Open Graph tags and canonical URL. Structured data:

- **Home page:** Organization and WebSite, with a SearchAction.
- **Real menus:** BreadcrumbList and Service, with a per-guest price and an AggregateRating from published reviews.
- **Real chef pages:** ProfilePage.
- **Guides:** FAQPage.

Filtered results, account pages, the saved list, and sample menus and chefs are marked noindex. Sample menus and member accounts are also left out of the sitemap.

## Install on another WordPress site

1. Use a fresh single-site WordPress install with PHP 8.1 or later. Set **Settings → Permalinks** to *Post name*, **Settings → Reading** to *Your latest posts*, and **Settings → General → Timezone** to your city. The local copy uses Chicago.
2. Upload and activate **supperlark-market.zip** under **Plugins → Add Plugin → Upload Plugin**. This creates the roles and the pages `chefs`, `pricing`, `compare`, `reviews`, `how-it-works`, `cook-with-us`, `saved`, `login`, `join` and `account`. Menus live at `/menu/<name>/` and chef pages at `/chef/<name>/`.
3. Upload and activate **supperlark.zip** under **Appearance → Themes → Add Theme → Upload Theme**.
4. Optional, on a test site only: turn on *Discourage search engines* under **Settings → Reading**, then go to **Supperlark → Sample menus → Load sample menus**. Remove the samples from the same screen before going live. With WP-CLI installed, `wp supperlark demo` does the same.
5. To give someone moderation access without full admin rights, create a user with the **Moderator** role.

## Local verification

This checklist was run end to end with scripted HTTP tests (39 checks, all passing), then the database was reset to clean sample data.

1. Search with a date, meal and guest count, then open a menu. Check that the day strip and the meal list only offer open meals. Check that the total follows the guest minimum and the group price, and that the selection survives sign-up.
2. As a new chef, save a profile and submit a menu with a photo. Check that it stays hidden until it's approved under **Supperlark → Moderation**.
3. As a guest, request a meal, then confirm it as the chef. Check the address appears in the chef's thread and the meal disappears from search. Cancel it and check the meal comes back.
4. Ask a question, send a quote as the chef, and accept it as the guest.
5. For a past booking, mark the meal served as the chef. Review it as the guest, approve the review as a moderator, and check the rating on the menu and chef pages.

## Adapting it and launching

- **Another city:** edit `SLK_AREAS` and `SLK_CITY` in [supperlark-market.php](wp-content/plugins/supperlark-market/supperlark-market.php). Replace the Chicago copy in the theme templates, and set the site timezone.
- **Business rules:** constants at the top of the plugin set cuisines, formats, diets, inclusions, meal times, cancellation policies, the group price threshold (8 guests), the 24-guest cap, the 90-day booking window and the 6-menu limit.
- **Before public launch:**
  - Set up HTTPS, working email for password resets and notifications, backups, and spam protection on sign-up.
  - Publish terms, a privacy policy and chef requirements.
  - Check local rules on cooking for pay in private homes, food handler certificates and liability insurance.
  - Keep logged-in pages out of full-page caching.
  - Add a payment provider if Supperlark should collect money.
  - Turn indexing back on.

[Design notes, motion and asset credits](wp-content/themes/supperlark/CREDITS.md) · [Sample photo credits](wp-content/plugins/supperlark-market/samples/credits.txt)
