# Lotfold

Lotfold pairs a classic WordPress theme with the Lotfold Market plugin. The plugin owns business accounts, inventory, private requests, messages, reservations and ratings. The theme presents the marketplace and supplies the front-end forms. Prices are in USD. One reservation covers an entire lot.

## Open the local site

- [Storefront](http://localhost/wordpress-templates/B2B-surplus-inventory-marketplace/)
- [Administration](http://localhost/wordpress-templates/B2B-surplus-inventory-marketplace/wp-admin/)

The local WampServer preview has its own database and includes 16 sample lots, six fictional suppliers and nine example reviews. Demo accounts are unattended. To exercise the full workflow, register a seller and a buyer in separate browser profiles. Use a third profile for WordPress administration.

## Install on another WordPress site

1. Use PHP 8.1 or later with MySQL or MariaDB and support for named database locks. A fresh site avoids conflicts with existing page slugs.
2. Under Plugins, upload and activate the Lotfold Market plugin ZIP. It registers two roles and creates the marketplace pages, reusing any page with a matching slug.
3. Under Appearance, upload and activate the Lotfold theme ZIP. Leave the homepage set to latest posts. Select Post name in Permalinks and save. Ensure your server has working WordPress rewrite rules.
4. For an optional demo on an empty test site, run `php wp-content/plugins/lotfold-market/demo.php` from the WordPress installation root. This creates fictional users and sample records once. Omit this step on a live marketplace.

The archives contain source and assets. They exclude the local database, credentials, WordPress core and uploads.

## Manage inventory

Sellers can edit their public profile in Account. The directory includes sellers once they have a published lot. Use Sell inventory to upload one lot photo and submit a listing. In WordPress Admin, open Inventory lots and inspect the submitted details. Publish to approve or move to Trash to reject. Sellers can withdraw an unreserved listing from their account.

Buyers can search, compare, save lots in their browser, send enquiries or request a reservation. Messages are visible in Account. Administrators can inspect conversations under Trade requests. Sellers confirm, decline, or mark the handover complete. A confirmed reservation holds the lot until cancellation or completion. A completed lot stays unavailable. Buyers can submit a rating after completion. Publish approved reviews under Seller reviews.

## Scope and launch preparation

The MVP supports full-lot reservations with manual fulfillment. Payments, freight, tax and delivery arrangements take place between the parties. Messaging is an on-site inbox. It has no live push or email notifications. Favorites are local to each browser. Search filters the available catalog in memory, intended for a small inventory.

Before launching, use real stock, a working administrator email, HTTPS and password-reset mail delivery. Review registration controls, upload limits, backups, privacy terms and seller onboarding for your operation. Keep dynamic forms and logged-in pages out of full-page caches. The sample records are for demonstration only.

## Assets

The Lotfold logo is original SVG artwork. The hero and sample product photographs are AI-generated. DM Sans and Lucide icons are bundled locally with their licenses in the theme assets directory.
