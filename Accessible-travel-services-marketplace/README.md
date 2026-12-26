# Levelwend

A WordPress theme and marketplace plugin for booking accessible travel services from independent providers.

[Local marketplace](http://localhost/wordpress-templates/Accessible-travel-services-marketplace/) · [WordPress admin](http://localhost/wordpress-templates/Accessible-travel-services-marketplace/wp-admin/) · [Desktop preview](desktop.png) · [Mobile preview](mobile.png)

## Local installation

The WampServer site uses the `levelwend_market` database and Europe/London time. Local administrator sign-in details are outside the web root in `%USERPROFILE%\levelwend-local-admin.txt`. The active installation has 17 sample services and 34 published reviews.

## Install elsewhere

1. Use WordPress with PHP 8.1 or newer and MySQL or MariaDB. Back up any existing site.
2. Copy [the marketplace plugin](wp-content/plugins/levelwend-market/) to `wp-content/plugins/levelwend-market/` and activate Levelwend Market. Activation registers the Traveller, Provider and Moderator roles and creates the marketplace pages.
3. Copy [the theme](wp-content/themes/levelwend/) to `wp-content/themes/levelwend/` and activate Levelwend. Use the latest posts setting for the homepage.
4. Set the site timezone, save the Post name permalink structure and check the administrator email and password reset delivery.
5. For a demonstration site, open Sample data under Levelwend in WordPress admin.

## Marketplace operations

- Travellers can [find services](http://localhost/wordpress-templates/Accessible-travel-services-marketplace/services/), [compare access details](http://localhost/wordpress-templates/Accessible-travel-services-marketplace/compare/), check [prices](http://localhost/wordpress-templates/Accessible-travel-services-marketplace/prices/) and read [reviews](http://localhost/wordpress-templates/Accessible-travel-services-marketplace/reviews/). Saved services and access preferences are stored in the browser.
- Providers can [list a service](http://localhost/wordpress-templates/Accessible-travel-services-marketplace/list-your-service/) and manage requests through [their account](http://localhost/wordpress-templates/Accessible-travel-services-marketplace/account/). See [how booking works](http://localhost/wordpress-templates/Accessible-travel-services-marketplace/how-booking-works/) for the booking process. Travellers arrange payment directly with providers.
- Use [Levelwend moderation](http://localhost/wordpress-templates/Accessible-travel-services-marketplace/wp-admin/admin.php?page=levelwend) to review services, reviews and reports. Verify access claims and measurements before publishing.

## Design and assets

The theme bundles Atkinson Hyperlegible Next, Atkinson Hyperlegible Mono and Lucide icons with [their licenses](wp-content/themes/levelwend/assets/). The theme respects reduced-motion preferences.

## Before public launch

Replace fictional content and images with provider-approved material. Confirm business and brand rights, verify accessibility details, set up HTTPS, backups and abuse controls for open signup, and publish privacy and booking terms. Keep account and booking pages out of full-page caches. Test with assistive technology and travelers who use the offered services. This is a small-directory MVP with a single site timezone, browser-local favorites and no integrated card processing.
