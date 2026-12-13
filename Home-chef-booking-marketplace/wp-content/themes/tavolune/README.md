# Tavolune

A self-contained classic WordPress theme for booking private chefs. Requires PHP 8.0+ and WordPress on MySQL or MariaDB. The theme uses the WordPress database, user sessions and media library. No paid extensions or external image services are required.

## Setup

Install the ZIP under Appearance → Themes → Add Theme → Upload Theme and activate it. Use the site homepage for discovery. Enable Post name under Settings → Permalinks for readable profile links. The theme creates guest and private chef roles, a price comparison page, and eight fictional demo listings on first activation. Theme switching retains the records in WordPress.

## Run the marketplace

- A guest can filter the directory, save chefs in the current browser, message a chef or request a booking. My account contains booking history and conversations. Open a conversation or use Refresh for new replies.
- A chef signs up under Become a chef and submits one listing with a portrait, city, cuisine, price in USD, guest limit, biography and menu. Editing a published profile returns it to pending review.
- Administrators review submissions under Chefs → Pending. Publish approved listings or move them to drafts or trash. Check Guest reviews → Pending to publish feedback. Bookings and Messages have separate admin lists. The administrator can also use My account on the front end to handle demo bookings.
- Bookings use the WordPress site timezone and allow one confirmed dinner per chef per day. Accepting a request blocks the date. A chef marks dinner completed from the date of service onward. Only the guest for a completed booking can submit a rating and review.
- This MVP has no payment integration. Guests and chefs agree on time, final costs and settlement in the inbox. Prices are estimates. Availability is based on confirmed bookings. Messaging is asynchronous and the site does not send booking notifications.

## Before public launch

Remove the eight demo profiles in Chefs, including their fictional sample ratings and reviews. Configure site URL, timezone, mail, HTTPS, anti-spam, moderation processes and appropriate privacy and booking terms for your market. The theme provides its own public registration forms independently of the WordPress general membership option. Test on a staging site before deploying.

The bundled fonts are DM Sans and Source Serif 4 from Fontsource under the accompanying SIL Open Font Licenses. The cloche mark and interface icons are custom SVGs. See IMAGES.md for the original photography prompts.
