# Waggleby

Waggleby connects pet owners with independent dog walkers and sitters in Austin, Texas. It supports dogs and cats, US dollar rates, and availability by service start date.

## Local preview

[Open Waggleby](http://localhost/wordpress-templates/waggleby-pet-care/waggleby/) or [open WordPress administration](http://localhost/wordpress-templates/waggleby-pet-care/waggleby/wp-admin/). Start WampServer’s Apache and MySQL services. The database is `wp_waggleby`. The administrator login is stored outside the website in `%USERPROFILE%\waggleby-local-admin.txt`. The WordPress configuration, core, uploads and local database are separate from the distributable files.

The demo has nine fictional sitter accounts, sample pricing, illustrated aggregate ratings and sample reviews. These providers do not respond to messages. To try both sides, sign up as a sitter and an owner in different browser profiles, then use the administrator account to approve the sitter.

[Desktop screenshot](desktop.png) · [Mobile screenshot](mobile.png)

## Install elsewhere

1. Use a fresh, single-site WordPress installation running PHP 8.1 or later. Set **Settings → Permalinks → Post name**, **Settings → Reading → Your latest posts** and **Settings → General → Timezone → Chicago**.
2. Install and activate [waggleby-market.zip](waggleby-market.zip) under **Plugins → Add Plugin → Upload Plugin**. This creates the Pet owner and Pet sitter roles and pages. Reserve the page slugs `sitters`, `pricing`, `reviews`, `how-it-works`, `saved`, `join`, `login` and `account`. Sitter profiles use `sitter/<name>/`.
3. Install and activate [waggleby.zip](waggleby.zip) under **Appearance → Themes → Add Theme → Upload Theme**.
4. Under **Settings → General**, enable **Anyone can register** and keep the WordPress default role set to Subscriber. The Waggleby form assigns the selected marketplace role.
5. Optional for a test site only, discourage search indexing under **Settings → Reading**, then select **Tools → Waggleby → Import sample sitters**. The equivalent command is `wp waggleby demo`. Use a clean directory with real listings for production.

## Booking and moderation

- **Become a sitter** opens the provider registration form. Go to **My account → Sitter profile**. Add a photo and bio, choose a neighborhood, select pets and available weekdays, and enter a whole-dollar rate for each service you offer. Leave unused rates empty. Every change goes back to moderation and temporarily hides the public profile.
- Administrators use **Pet sitters** and **Care reviews** to inspect submissions, publish approved content or save it as draft to hide it. **Conversations** shows booking details and messages. Listing approval is editorial review and does not include background checks.
- Owners search by Austin neighborhood, service and dates. **Filters** adds pet type, name or keyword, rate limit, rating and sort order. Hearts save profiles in the current browser.
- Owners can send an enquiry or request a booking. A service covers one pet and one unit per selected date, up to 31 consecutive days. Walks and drop-ins are 30 minutes each. Day care is priced per day. House sitting and boarding use the start date of each night, excluding checkout. The last service date is inclusive. Leave it blank for one unit.
- Both parties check **My account → Bookings & messages**. Confirmation reserves a sitter’s dates across all services. Competing requests remain unconfirmed. Cancellation releases the dates. The sitter can mark care complete starting on the final service day, or on checkout day for overnight care. The owner may submit one review per completed booking.
- The site uses a conservative limit of one confirmed booking per sitter per service date. Times, special requirements and direct payment are arranged in messages. This MVP does not include hourly scheduling, card processing, identity verification or notification delivery.

## Search visibility and adaptation

Public pages include [booking guidance](http://localhost/wordpress-templates/waggleby-pet-care/waggleby/how-it-works/), [pricing comparison](http://localhost/wordpress-templates/waggleby-pet-care/waggleby/pricing/) and [sitter reviews](http://localhost/wordpress-templates/waggleby-pet-care/waggleby/reviews/). Real profiles include Service and Offer structured data with published review aggregates. Private pages, filtered results and fictional profiles request no indexing. The entire local demo discourages indexing.

To use another city, update `WGB_AREAS` in [the plugin](waggleby/wp-content/plugins/waggleby-market/waggleby-market.php), replace Austin references in [the theme](waggleby/wp-content/themes/waggleby/), adjust the timezone and review currency labels and structured data. Before public use, configure HTTPS, password-reset email, backups, registration abuse protection, privacy and service policies, screening arrangements and access controls. Exclude authenticated pages from full-page caching. Enable public indexing once real content is ready.

[Source code for the plugin](waggleby/wp-content/plugins/waggleby-market/) · [Design references, asset credits and image prompts](waggleby/wp-content/themes/waggleby/CREDITS.md)
