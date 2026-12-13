# Cutrove

Cutrove is a WordPress marketplace for freelance video editors. The initial release gives each editor one bookable service, one showreel and a profile. It uses USD, whole-day delivery estimates and manually confirmed requests. Clients and editors agree on final prices and exchange delivery links in their conversation. Payment happens directly between them.

## Open the local demo

[Open Cutrove](http://localhost/wordpress-templates/cutrove-video-marketplace/cutrove/) or [open WordPress administration](http://localhost/wordpress-templates/cutrove-video-marketplace/cutrove/wp-admin/). WampServer’s Apache and MySQL services must be running. The database is `wp_cutrove`. The local administrator sign-in is saved in `%USERPROFILE%\cutrove-local-admin.txt` outside the web directory.

The local WordPress core, configuration, database and uploads are separate from the tracked theme and plugin. This demo discourages indexing. The 12 sample profiles, account identities, reviews, aggregate ratings and prices are fictional. Sample editors do not reply. Create a seller and buyer in separate browser profiles to test real conversations.

## Install on another site

1. Use a fresh single-site WordPress installation with PHP 8.1 or later. Set **Settings → Permalinks → Post name**, **Settings → Reading → Your latest posts** and the desired timezone under **Settings → General**.
2. Upload `cutrove-market.zip` through **Plugins → Add Plugin → Upload Plugin** and activate. It registers roles, content types and the pages `editors`, `pricing`, `reviews`, `how-it-works`, `saved`, `join`, `login` and `account`. Keep those slugs free. Public profiles use `editor/<name>/`.
3. Upload `cutrove.zip` through **Appearance → Themes → Add Theme → Upload Theme** and activate. The archive includes local videos. If your upload limit is smaller than the ZIP, extract its `cutrove` directory into `wp-content/themes/` and activate it under Appearance.
4. In **Settings → General**, enable **Anyone can register** and keep the default role at **Subscriber**. The marketplace signup form assigns its own buyer and video editor roles.
5. For a demo only, discourage indexing in **Settings → Reading** and use **Tools → Cutrove → Import sample editors** on an empty directory. The equivalent command is `wp cutrove demo`. For a public launch, start with a separate clean installation and real profiles.

## Operate the marketplace

- Use **Become an editor** to sign up. In **My workspace → Editor profile**, enter the service details and a publicly playable HTTPS MP4 link, then upload a portrait and landscape cover. Include the deliverables and revision policy in the description. Submissions and edits go to moderation.
- In WordPress, review **Video editors** and **Editor reviews**. Inspect the media and details, then publish to approve. Save as draft to hide a profile or review. Only approved profiles appear in discovery. Administrators can inspect private threads in **Conversations**.
- Buyers can preview reels, use hearts to save editors in their browser, search by skill or editor and combine category, price, turnaround and rating filters. Open a profile to send an enquiry or request a booking. The earliest requested deadline is today plus the advertised turnaround.
- Both parties check **My workspace → Bookings & messages** for replies. The editor confirms or declines a request, then marks delivery. The buyer can cancel before delivery, accept a delivery and submit one review per completed booking. Reviews appear after approval.
- The public starting pages include [price comparison](http://localhost/wordpress-templates/cutrove-video-marketplace/cutrove/pricing/), [reviews](http://localhost/wordpress-templates/cutrove-video-marketplace/cutrove/reviews/) and [booking guidance](http://localhost/wordpress-templates/cutrove-video-marketplace/cutrove/how-it-works/). Real editor profiles include Service and Offer structured data. Filters, private pages and sample profiles request no indexing.

## Launch considerations

This MVP has no payment processing, file delivery hosting, automated availability calendar or message notifications. A seller needs an externally hosted MP4. Keep account and authenticated pages out of full-page caches. Set up HTTPS, backups, working password-reset email, abuse prevention, appropriate privacy and service policies, and review rights to all media. Enable indexing only when public content is ready.

The plugin source is in [cutrove-market](cutrove/wp-content/plugins/cutrove-market/). Theme source, original logo, artwork prompts, font and icon licenses, and footage sources are in [cutrove](cutrove/wp-content/themes/cutrove/) and its [credits](cutrove/wp-content/themes/cutrove/CREDITS.md).
