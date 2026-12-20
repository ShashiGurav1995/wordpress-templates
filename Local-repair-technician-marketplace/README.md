# Benchcall local repair technician marketplace

Benchcall helps customers in Austin find independent repair technicians by device, neighborhood, date and time. Customers can request a quote, book a visit or arrange a drop-off. The customer pays the technician directly. The template does not process payments.

[Local preview](http://localhost/wordpress-templates/Local-repair-technician-marketplace/) · [WordPress admin](http://localhost/wordpress-templates/Local-repair-technician-marketplace/wp-admin/) · [Moderation](http://localhost/wordpress-templates/Local-repair-technician-marketplace/wp-admin/admin.php?page=benchcall) · [Desktop preview](desktop.png) · [Mobile preview](mobile.png)

[Find a tech](http://localhost/wordpress-templates/Local-repair-technician-marketplace/repairs/) · [Repair prices](http://localhost/wordpress-templates/Local-repair-technician-marketplace/pricing/) · [Compare repair options](http://localhost/wordpress-templates/Local-repair-technician-marketplace/compare/) · [Technician sign-up](http://localhost/wordpress-templates/Local-repair-technician-marketplace/join/?role=tech)

## Local preview

Start Apache and MySQL in WampServer. The configured local database is `wp_benchcall`. The local administrator login is stored outside the repository in `%USERPROFILE%\benchcall-local-admin.txt`. This demo includes 12 repairs from 9 fictional technicians. Ratings and reviews are illustrative.

## Install on another WordPress site

1. Use a fresh single-site WordPress installation with PHP 8.1 or later and the mbstring extension. Under **Settings**, set permalinks to **Post name**, the homepage to **Your latest posts** and the timezone to **Chicago**.
2. Under **Plugins → Add Plugin → Upload Plugin**, install and activate `benchcall-market.zip`. Activation creates the marketplace pages and roles.
3. Under **Appearance → Themes → Add Theme → Upload Theme**, install and activate `benchcall.zip`.
4. On an empty test site, enable **Discourage search engines** under **Settings → Reading**, then open **Benchcall → Sample listings** to load the optional demo. Remove it from the same screen before launch.
5. Assign the **Moderator** role to staff who review listings, reports and reviews. Before launch, configure HTTPS, email delivery, backups and privacy terms. Exclude account and sign-in pages from page caching.

## Check the workflow

1. Open **Find a tech** and choose a device, date and time. Save a listing, visit **Saved**, and remove it. The list should be empty if you saved only one repair. Saved repairs belong to this browser.
2. Choose a technician and a repair method. The estimate uses the device count, any discounted rate from three devices and one callout fee for a visit or pickup. Choose **Continue** to register or sign in. The selected options carry over.
3. Enter the device details and send the booking. Instant bookings are confirmed immediately. Other bookings wait for the technician. Check **Jobs & messages** for the status. Use **Ask for a quote** when you need a custom estimate.
4. In a separate browser profile, sign up as a technician, complete the profile, set availability and add a listing. Approve it from **Benchcall** in WordPress admin. Use this listing to test replies, completion, customer confirmation and reviews. Sample technicians do not reply.

## Customization

[The marketplace plugin](wp-content/plugins/benchcall-market/benchcall-market.php) defines neighborhoods, device categories, service methods, warranties, time windows and the 60-day booking horizon. A technician can have six listings. Change the Austin-specific copy and metadata in the theme if you serve another city.

[Sample photo credits](wp-content/plugins/benchcall-market/samples/credits.txt)

## Rebuild the installable files

The repository ignores ZIP files. From this template's directory, run these commands in PowerShell to package the [theme](wp-content/themes/benchcall/) and [plugin](wp-content/plugins/benchcall-market/). Each archive contains one folder. Local settings, accounts and database records stay on the original site.

```powershell
tar.exe -a -c -f benchcall.zip -C wp-content/themes benchcall
tar.exe -a -c -f benchcall-market.zip -C wp-content/plugins benchcall-market
```
