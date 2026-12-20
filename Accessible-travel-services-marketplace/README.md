# Roambrio

A WordPress theme and marketplace plugin for booking accessible travel services from independent providers.

[Local marketplace](http://localhost/wordpress-templates/Accessible-travel-services-marketplace/) · [WordPress admin](http://localhost/wordpress-templates/Accessible-travel-services-marketplace/wp-admin/) · [Desktop preview](desktop.png) · [Mobile preview](mobile.png)

## Local installation

The WAMP site uses the database `roambrio_market` and the Europe/Rome timezone. Local administrator sign-in details are saved outside the web root in `%USERPROFILE%\roambrio-local.txt`. The theme, plugin, media and sample data loader are portable. WordPress core, the database, uploaded media and the local configuration stay outside version control.

## Install elsewhere

1. Use a WordPress installation with PHP 8 or newer and MySQL or MariaDB. Back up any existing site.
2. In Plugins → Add Plugin → Upload Plugin, upload `roambrio-market.zip` and activate it. This registers the Traveler and Provider roles, service listings, private requests and six pages.
3. In Appearance → Themes → Add Theme → Upload Theme, upload `roambrio.zip` and activate it. Keep both components active. The theme supplies the front page. Use the latest posts setting on a dedicated site.
4. Set the site timezone, choose Post name under Settings → Permalinks and save. Review the administrator address and configure mail for password resets.
5. Optionally go to Travel services → Sample services and load examples. The local site already has twelve fictional services and twenty-four sample reviews. Select Hide examples before taking real bookings. Administrators can answer demo requests in My account.

## Marketplace operations

- Travelers can search by location, service, access feature and date. Filters cover provider or keyword, price, group size and minimum rating. The heart saves a service in this browser.
- Providers choose Become a provider, then fill out My listings. Each listing has a public name, biography, photo, access features and limitations, weekdays, capacity, duration and price. A provider page groups their published listings and reviews. Submissions and edits wait for moderation.
- Administrators review pending listings under Travel services. Check access claims with the provider before publishing. Save as draft to keep a listing offline. Moderate ratings and written feedback under Comments.
- A traveler can ask a question or request a booking immediately. The provider can reply, confirm, decline or mark a visit complete on or after its date. Travelers can cancel before completion. One review per completed request goes to moderation. Private threads are visible to the traveler, provider and site administrators.
- Prices are in euros per person for one service date. Stays cover one night. Confirmed and completed bookings count toward daily capacity. Requests do not reserve a place. Providers collect payment directly. Timing, refunds and cancellation terms are agreed by message. The inbox requires a page refresh for new replies.

## Pages and design

[Service directory](http://localhost/wordpress-templates/Accessible-travel-services-marketplace/accessible-travel-services/) · [Compare prices](http://localhost/wordpress-templates/Accessible-travel-services-marketplace/pricing/) · [Traveler reviews](http://localhost/wordpress-templates/Accessible-travel-services-marketplace/reviews/) · [Booking guide](http://localhost/wordpress-templates/Accessible-travel-services-marketplace/booking/)

The theme adds titles, descriptions and Service and Offer structured data on live listings. Sample detail pages, filtered results, provider views, saved lists and accounts request no indexing. The booking guide, comparison and review pages accept extra copy in the WordPress editor. The hero and category art live in the theme. The photo entrance, underline, card reveals, hover effects and saved-item feedback respect reduced-motion preferences.

The search layout draws on [Airbnb](https://www.airbnb.com/). [Etsy](https://www.etsy.com/) informed favorites and visual browsing, [Upwork Project Catalog](https://support.upwork.com/hc/en-us/articles/4407894848659-How-to-find-a-project-in-Project-Catalog) informed provider comparison, and [Fiverr](https://www.fiverr.com/) informed service categories. Marketplace routines were adapted from the workspace’s Outlark project. Roambrio has an original vector logo and category illustrations. The alpine hero and listing photos are AI-generated examples. Plus Jakarta Sans and Lucide icons are bundled with license files in the theme assets.

## Before public launch

Replace fictional content and images with provider-approved material. Confirm business and brand rights, verify accessibility details, set up HTTPS, backups and abuse controls for open signup, and publish privacy and booking terms. Keep account and booking pages out of full-page caches. Test with assistive technology and travelers who use the offered services. This is a small-directory MVP with a single site timezone, browser-local favorites and no integrated card processing.
