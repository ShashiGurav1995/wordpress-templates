# Kitroam

Kitroam is a WordPress theme for local, peer-to-peer camera gear rentals. It uses USD, calendar days and direct pickup. There is no payment gateway, escrow, verification service or insurance integration.

## Install the theme

1. In a fresh WordPress installation running PHP 8.1 or newer with mbstring and MySQL or MariaDB, upload kitroam.zip under Appearance → Themes. Activate Kitroam. No plugin is required.
2. Choose Post name under Settings → Permalinks. Under Settings → General choose a local timezone and enable Anyone can register with Subscriber as the default. The front-end signup form creates Gear renter and Gear owner accounts.
3. Activation creates the marketplace pages. Keep the generated slugs. Check for existing pages with those names before installing on a populated site.
4. On a test site only, use Appearance → Kitroam demo to create four fictional owners, nine gear listings and nine sample reviews. The local preview already has these. Demo accounts have random passwords. Use fresh accounts for two-sided testing.
5. For a public launch start with a clean installation, real inventory and working email. Use HTTPS, review site registration protections, confirm search visibility and exclude account, login, signup and submission forms from page caching.

## Try a rental

- In one browser sign up to list gear. Fill out the public profile, then add a photo, area, description and price through List your gear.
- An administrator publishes pending items through Gear listings in WordPress. Move a listing to draft or trash to take it offline. The admin can edit photos, rates and pickup information.
- In a second browser sign up to rent gear. Search for your listing by model or city, pick today for both dates and request a booking. Message owner starts an enquiry without requiring dates. The heart saves favorites locally in the browser.
- Both parties use My account → Messages & bookings. The owner can accept or decline. Accepted rentals block conflicting dates. Either party can cancel before the return is recorded. Both pickup and return count toward the total. The daily rate is captured at the time of the request.
- On or after the return date, the owner selects Mark returned. The renter can then submit a review. An administrator publishes or removes reviews in Gear reviews. Rental inbox lets administrators inspect conversations for moderation. There are no automatic email or SMS notifications.

## Data and assets

WordPress stores listings, conversations and reviews as custom post types with metadata. The theme registers the roles and post types. Switching themes keeps the data but disables these features. Search and sorting are intended for a small local catalog. The pricing comparison, reviews and listing detail pages use live data. Demo item pages and private account screens discourage indexing.

The vector shutter mark is in assets/mark.svg. The locally hosted DM Sans font and Lucide icons have license files in assets. See IMAGE-SOURCES.md for the illustrative photography and generation prompts.
