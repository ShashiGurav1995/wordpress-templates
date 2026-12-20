# Cratevale

[Open the local preview](http://localhost/wordpress-templates/Simple-CRM-for-niche-distributors/) or [create a workspace](http://localhost/wordpress-templates/Simple-CRM-for-niche-distributors/signup/).

The Cratevale theme and Cratevale CRM companion plugin are active on this WampServer installation. The local database is `wp_cratevale`. The local configuration and credentials are excluded from the archives. Use the signup page for a CRM account. WordPress administrator access is separate.

[Desktop](desktop.png) · [Mobile](mobile.png) · [Dashboard with a test sale](dashboard.png)

## Install on a fresh WordPress site

1. Use PHP 8.1 or newer with mbstring and MySQL or MariaDB. The local preview uses single-site WordPress and post-name permalinks.
2. Upload `cratevale-crm.zip` via Plugins → Add Plugin → Upload Plugin and activate it. Activation creates the sales table and publishes the pricing, comparison, industry, login, signup, invitation and workspace pages. Use a dedicated site because public CRM registration is enabled and these page slugs are reserved.
3. Upload `cratevale.zip` via Appearance → Themes → Add Theme → Upload Theme and activate it. Choose the latest posts homepage setting. Save Settings → Permalinks. Set the site timezone for the team’s follow-up dates.
4. Check the site email address, HTTPS and password reset mail before public use. Keep authenticated pages and all forms out of shared caches. Public signup is separate from the default WordPress registration setting.
5. Configure billing as described in the [plugin notes](wp-content/plugins/cratevale-crm/README.md). The local site is in preview mode. Live payments and outbound email were not tested.

## Using the CRM

Create a company account. Select **New sale** to enter a buyer, product quantities, total in USD and a follow-up date. The stages are Inquiry, Quoted, Ordered, Delivered and Lost. Due and overdue items appear inside the workspace. A follow-up on a delivered order acts as a reorder reminder. Clear or change the date after calling the buyer.

The Customers list groups sales by company name, ignoring case. Use the existing customer suggestions to keep history together. **Repeat order** copies the customer, contact, products and amount into a new order. No CRM sample records are added at signup. The public product tour uses fictional data.

An owner can rename a workspace, share a 24-hour invitation link, update roles, remove access and manage billing. Only one invitation is pending at a time. Share the link privately with the email recipient. An existing account without a workspace can sign in and reopen the link. Each user belongs to one workspace. Sales reps can read and change all sales in that workspace. Viewers have read-only access. Alerts are in-app only.

## Design and assets

The marketing site includes pricing, a spreadsheet comparison and five distributor examples. The product tour, heading stroke and scroll animations respect reduced motion. The original SVG mark is in `wp-content/themes/cratevale/assets/mark.svg`. The delivery scene was generated for this project and is served as a local WebP. The theme bundles [DM Sans](https://github.com/googlefonts/dm-fonts) and [Lucide](https://lucide.dev/) with their license files. No third-party asset requests are required.

Design references included [Freshworks](https://www.freshworks.com/), [Asana](https://asana.com/), [monday.com](https://monday.com/) and [Intercom](https://www.intercom.com/). The name and proposed pricing are project choices. Trademark clearance has not been performed.
