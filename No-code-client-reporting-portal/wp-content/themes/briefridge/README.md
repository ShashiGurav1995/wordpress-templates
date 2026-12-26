# Briefridge

Briefridge is a self-contained WordPress theme for small teams publishing client reports. No external account, frontend build or additional WordPress plugin is needed.

## Install

Use WordPress with PHP 8.1 or later, mbstring, and MySQL or MariaDB. The local preview was tested with WordPress 7.2. Upload briefridge.zip through Appearance → Themes, or put the briefridge folder in wp-content/themes and activate it.

Use a dedicated site. Activation creates pages at /signup/, /login/, /dashboard/, /report/, /pricing/, /compare/ and /demo/ if those slugs are available. The theme renders its own content at those paths and on the front page. If the server needs new rewrite rules, save Settings → Permalinks. Activation also provisions two prefixed tables, ridge_reports and ridge_events. Workspace membership and plan selections use WordPress user metadata. Changing the theme preserves records and disables the application endpoints.

## Create and publish a report

1. Choose Get started free, enter your workspace name and create an account. This is the workspace owner. Change the workspace name from the sidebar to update the brand shown on published reports.
2. Choose New report or browse Templates. Enter a client, reporting period and summary. Replace all example measurements before publishing.
3. Paste two to 52 measurements per metric, oldest first. Use spaces, commas or newlines between values. Omit currency symbols and thousands separators. Choose number, USD or percent. Each report supports up to eight metrics. The first metric supplies the primary chart. Growth compares the final value to the first when the initial value is nonzero.
4. Save the draft. Choose Publish and copy the read-only link. Anyone with that link can view this single report and print or save a PDF through their browser. The client sees saved updates on refresh. Revoke under Reports to stop future visits. Republishing creates a new link.
5. Open Team to create a private 48-hour invitation for a new email address. Share the link with the intended recipient. Owners manage access and plans. Editors manage all reports. Viewers see all published workspace reports. Use individual report links for clients.
6. The dashboard checks for activity every 15 seconds while visible. Open Alerts to mark recent activity as seen.

The homepage and demo use sample data, including an illustrative traffic breakdown. Demo edits disappear on reload. Real reports use manually entered figures. There is no external data sync.

## Billing and deployment

Free, Studio and Agency limits and illustrative USD amounts are in ridge_plans() in portal.php. Monthly and annual selections persist on the owner under ridge_subscription. Paid plans currently grant the selected limits in preview mode without charging. Switching back to Free requires usage within its limits.

A provider integration can use the briefridge_checkout_url filter. It receives the default empty URL, workspace ID, desired plan selection and existing subscription. Return an HTTPS hosted checkout URL to defer the local plan update. The integration must handle verified provider events and persist subscription changes, cancellations and renewals. The briefridge_plan_changed action runs after a local preview change.

For public deployment, use a reachable HTTPS WordPress address and configure site email for password resets. Exclude authenticated pages and pages containing request tokens from full-page caching. Treat report URLs as private bearer links. This MVP does not verify the identity of clients opening shared links. Review signup controls, backups, data retention and server logs before putting sensitive reports online.

## Assets and credits

The original logo is assets/mark.svg. Charts are rendered in the browser with SVG and CSS. The interface bundles [Inter](https://fontsource.org/fonts/inter), [Instrument Serif](https://fontsource.org/fonts/instrument-serif) and a subset of [Lucide](https://lucide.dev/) icons, with licenses in assets. The demo account uses a [sample portrait from Unsplash](https://images.unsplash.com/photo-1494790108377-be9c29b29330).

The built-in image generation tool produced the landscape, stored as assets/alpine.webp. The final prompt follows.

> A premium fine art landscape background wallpaper for an elegant software brand, full bleed wide panoramic LANDSCAPE 16:9. A beautifully art directed, soft sunlit photographic view of lush green alpine hills framing a distant misty blue valley under a glorious vast pastel light baby blue morning sky. Airy high key contemporary nature photography, subtle fine grain, feels like a premium Apple desktop wallpaper. Composition is crucial: upper 65 percent of this image is mostly a clean pale sky, soft powder blue at top fading to nearly white bluish haze at the distant horizon, mostly clear and very light in the center. A few fine white feathery, sunlit cumulus clouds along the far LEFT AND RIGHT margins only at middle height. Keep the middle of the sky pristine clear pale blue. In the bottom 40% beautiful overlapping mountains recede into soft powder blue haze in the distance, deep blue pine forest ridgelines and vivid sunlit velvety grass green hills sweeping diagonally downwards from the left and right edges toward a low valley at center. At left edge start the hills a little higher, at 53 percent from top, at right at 57 percent. Delicious close detail on the foreground green meadows with natural clusters of dark evergreen fir trees on each edge, beautiful sunlight, tiny wildflowers. Nature looks real, sophisticated, lush, tranquil. No humans, no buildings, no road, no objects, no graphic elements, absolutely no text or letters or UI. Only the alpine landscape, very wide shot.
