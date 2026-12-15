# Tuckleaf sustainable packaging supplier marketplace

Tuckleaf connects US buyers with packaging suppliers and packaging professionals. Buyers can compare volume prices, request samples, order in whole cases and book a consultation. Suppliers invoice buyers directly. The template does not process payments.

[Local preview](http://localhost/wordpress-templates/Sustainable-packaging-supplier-marketplace/) · [WordPress admin](http://localhost/wordpress-templates/Sustainable-packaging-supplier-marketplace/wp-admin/) · [Moderation](http://localhost/wordpress-templates/Sustainable-packaging-supplier-marketplace/wp-admin/admin.php?page=tuckleaf) · [Desktop preview](desktop.png) · [Mobile preview](mobile.png)

[Packaging](http://localhost/wordpress-templates/Sustainable-packaging-supplier-marketplace/shop/) · [Book a pro](http://localhost/wordpress-templates/Sustainable-packaging-supplier-marketplace/services/) · [Suppliers](http://localhost/wordpress-templates/Sustainable-packaging-supplier-marketplace/suppliers/) · [Claims we check](http://localhost/wordpress-templates/Sustainable-packaging-supplier-marketplace/certifications/) · [Supplier sign-up](http://localhost/wordpress-templates/Sustainable-packaging-supplier-marketplace/join/?role=supplier)

## Local preview

Start Apache and MySQL in WampServer. The configured local database is `wp_tuckleaf`. The local administrator login is stored outside the repository in `%USERPROFILE%\tuckleaf-local-admin.txt`. This demo includes 13 packaging products and 5 services from 9 fictional providers. Ratings and reviews are illustrative.

## Install on another WordPress site

1. Use a fresh single-site WordPress installation with PHP 8.1 or later and the mbstring extension. Under **Settings**, set permalinks to **Post name**, the homepage to **Your latest posts** and the timezone to **New York**.
2. Under **Plugins → Add Plugin → Upload Plugin**, install and activate `tuckleaf-market.zip`. Activation creates the marketplace pages and roles.
3. Under **Appearance → Themes → Add Theme → Upload Theme**, install and activate `tuckleaf.zip`.
4. On an empty test site, enable **Discourage search engines** under **Settings → Reading**, then open **Tuckleaf → Sample data** to load the optional demo. Remove it from the same screen before launch.
5. Assign the **Moderator** role to staff who review listings, reports and reviews. Before launch, configure HTTPS, email delivery, backups and privacy terms. Exclude account and sign-in pages from page caching.

## Check the workflow

1. Find packaging and compare two or three products. Review the minimum order, unit price, case size and fulfillment options. Saved items and comparison choices belong to this browser.
2. Sign in as a buyer, choose a quantity and check the price, delivery fee and projected stock. Freight is quoted separately. Request the order or try a sample where available. Review its status in **Orders & messages**.
3. Under **Book a pro**, choose an available start time in Eastern time and request a booking. Selecting a time previews it. Sending the request holds the session while the provider responds.
4. In a separate browser profile, sign up to sell packaging or offer services. Complete the supplier profile, add applicable certificates and submit a listing. Use **Tuckleaf** in WordPress admin to review the listing and supporting certificates. Use this provider account to test replies and fulfillment. Sample providers do not reply.

## Customization

[The marketplace plugin](wp-content/plugins/tuckleaf-market/tuckleaf-market.php) defines product categories, environmental claims, case and order limits, shipping methods and the 45-day booking horizon. Each supplier can publish up to 15 listings. Review the claim definitions and verification process before accepting real suppliers.

[Design notes and theme credits](wp-content/themes/tuckleaf/CREDITS.md) · [Sample image credits](wp-content/plugins/tuckleaf-market/samples/credits.txt)

## Rebuild the installable files

The repository ignores ZIP files. From this template's directory, run these commands in PowerShell to package the [theme](wp-content/themes/tuckleaf/) and [plugin](wp-content/plugins/tuckleaf-market/). Each archive contains one folder. Local settings, accounts and database records stay on the original site.

```powershell
tar.exe -a -c -f tuckleaf.zip -C wp-content/themes tuckleaf
tar.exe -a -c -f tuckleaf-market.zip -C wp-content/plugins tuckleaf-market
```
