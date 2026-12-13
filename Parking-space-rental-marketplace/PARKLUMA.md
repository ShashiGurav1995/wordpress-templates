# Parkluma

Parkluma is a Chicago parking space rental marketplace for WordPress. The theme and companion plugin retain the existing folders `spotwren` and `spotwren-market` so active installations, saved settings, page IDs, role names and booking records continue to work.

## Local site

Open [Parkluma](http://localhost/wordpress-templates/Parking-space-rental-marketplace/) with WampServer running. The local installation includes sample spaces, hosts, bookings and reviews. The photos illustrate the listings and do not verify addresses. Sample hosts do not answer messages.

## Install on another WordPress site

1. Use WordPress 6.4 or later with PHP 8 or later, mbstring, an image library with WebP support, and MySQL or MariaDB. Back up the destination site first.
2. In Plugins → Add Plugin → Upload Plugin, install and activate **Parkluma Market**. Activation creates roles, tables and pages. If the site has no static home page, activation also assigns the marketplace home page and posts page.
3. In Appearance → Themes → Add Theme → Upload Theme, install and activate **Parkluma**.
4. In Settings → General, set the site title to Parkluma and the time zone to Chicago. Under Settings → Permalinks, choose Post name and save. Check Settings → Reading for the homepage assignment.
5. For a preview on an empty installation, go to Moderation → Settings & demo → Load demo. Use this on a test installation only.

## Using the marketplace

- Drivers can search by neighborhood, date, price, vehicle type and amenities. The map uses approximate locations. Search results link to hourly, daily and monthly reservations. The booking panel checks availability for the selected time and quantity and shows service fees.
- Hosts sign up at `/join/?as=host`, upload photos and provide pricing, instructions and access information. Access hours are descriptive. Hosts with restricted hours should turn off instant booking and check each request before accepting it.
- Administrators and marketplace moderators review spaces, ratings, reports and verification requests under Moderation. Listing edits return to review. Completed bookings allow one driver review each.
- The price guide, booking guide, reviews and comparison pages are at `/parking-prices/`, `/how-it-works/`, `/parking-reviews/` and `/compare/`. The comparison page shows starting prices when there is no personal selection. Saved spaces and comparisons are stored in the browser.

## Before going live

- Remove the fictional catalog from a test copy before accepting real bookings. Review the starter marketplace rules, commission settings and cancellation terms. Confirm outbound WordPress mail delivery with a test account.
- This MVP records instant bookings and host-approved requests. It does not collect payments, transfer funds to hosts or process refunds. Confirm a payment arrangement before launch. Integrations can use the `spotwren_booking_created` action.
- The Chicago areas, landmarks and schematic map are built into this version. Changing the city label alone does not move the marketplace.
- Keep search indexing disabled on local and staging sites. Once real content is ready, check the production site's visibility in Settings → Reading. Account pages, filtered views, personal comparisons and sample listings have separate indexing restrictions.

## Assets

The parking-pin logo and animated skyline were created for Parkluma. The theme includes Plus Jakarta Sans and its SIL Open Font License under `assets/fonts`. Photo source links, credits and licenses are in the plugin's `assets/photos/credits.json`. Preserve attribution when reusing the photos.
