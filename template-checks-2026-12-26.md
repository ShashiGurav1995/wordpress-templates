# Local WordPress checks for 26 December 2026

The first six rows cover five education installations added to Git today and the relocated Hearth & Hollow shop. The remaining 26 are themes created today. Frontdesk Care is a companion plugin used by five themes. The logos folder contains design assets.

Start Apache and MySQL in WampServer and follow the site links below. Each row lists the active theme, database, number of tables, published WordPress pages and successful internal link checks. Link counts include public links found on the homepage and exclude query strings, sign-out, checkout and other actions that could change state.

| Site | Database | Tables | Pages | Links passed |
| --- | --- | ---: | ---: | ---: |
| [skilvane](http://localhost/wordpress-templates/Corporate-skills-assessment-portal/) | `wp_skilvane` | 12 | 17 | 16 / 16 |
| [rifflark](http://localhost/wordpress-templates/Live-music-lesson-booking-platform/) | `wp_rifflark` | 13 | 10 | 12 / 12 |
| [chalkmoth](http://localhost/wordpress-templates/Teacher-created-worksheet-marketplace/) | `wp_chalkmoth` | 12 | 11 | 31 / 31 |
| [fizzloop](http://localhost/wordpress-templates/Interactive-science-experiments-website/) | `wp_fizzloop` | 12 | 9 | 12 / 12 |
| [fabletwig](http://localhost/wordpress-templates/Kids-reading-challenge-platform/) | `wp_fabletwig` | 12 | 14 | 14 / 14 |
| [hearth-hollow](http://localhost/wordpress-templates/hearth-hollow-drink-shop/hearth-hollow/) | `wp_hearth_hollow_drink_shop` | 56 | 17 | 34 / 34 |
| [cardamemo](http://localhost/template-previews/cardamemo/) | `preview_cardamemo` | 20 | 11 | 24 / 24 |
| [cuspwell](http://localhost/template-previews/cuspwell/) | `preview_cuspwell` | 18 | 11 | 23 / 23 |
| [daymoss](http://localhost/template-previews/daymoss/) | `preview_daymoss` | 17 | 14 | 28 / 28 |
| [dosedial](http://localhost/template-previews/dosedial/) | `preview_dosedial` | 17 | 14 | 27 / 27 |
| [farstill](http://localhost/template-previews/farstill/) | `preview_farstill` | 20 | 15 | 15 / 15 |
| [fridgeworthy](http://localhost/template-previews/fridgeworthy/) | `preview_fridgeworthy` | 20 | 10 | 30 / 30 |
| [gatebell](http://localhost/template-previews/gatebell/) | `preview_gatebell` | 25 | 13 | 15 / 15 |
| [hourloom](http://localhost/template-previews/hourloom/) | `preview_hourloom` | 25 | 14 | 16 / 16 |
| [houselights](http://localhost/template-previews/houselights/) | `preview_houselights` | 20 | 9 | 26 / 26 |
| [kindlatch](http://localhost/template-previews/kindlatch/) | `preview_kindlatch` | 17 | 15 | 28 / 28 |
| [kinporch](http://localhost/template-previews/kinporch/) | `preview_kinporch` | 18 | 11 | 24 / 24 |
| [ladlewise](http://localhost/template-previews/ladlewise/) | `preview_ladlewise` | 20 | 15 | 14 / 14 |
| [lampdown](http://localhost/template-previews/lampdown/) | `preview_lampdown` | 18 | 12 | 21 / 21 |
| [lamplane](http://localhost/template-previews/lamplane/) | `preview_lamplane` | 20 | 16 | 16 / 16 |
| [limbary](http://localhost/template-previews/limbary/) | `preview_limbary` | 20 | 14 | 30 / 30 |
| [matfolk](http://localhost/template-previews/matfolk/) | `preview_matfolk` | 18 | 12 | 30 / 30 |
| [mendstride](http://localhost/template-previews/mendstride/) | `preview_mendstride` | 17 | 14 | 29 / 29 |
| [nearvein](http://localhost/template-previews/nearvein/) | `preview_nearvein` | 20 | 14 | 25 / 25 |
| [nestweeks](http://localhost/template-previews/nestweeks/) | `preview_nestweeks` | 18 | 12 | 29 / 29 |
| [nextward](http://localhost/template-previews/nextward/) | `preview_nextward` | 20 | 15 | 15 / 15 |
| [noonfold](http://localhost/template-previews/noonfold/) | `preview_noonfold` | 20 | 13 | 25 / 25 |
| [papertuck](http://localhost/template-previews/papertuck/) | `preview_papertuck` | 20 | 14 | 24 / 24 |
| [porchbell](http://localhost/template-previews/porchbell/) | `preview_porchbell` | 20 | 10 | 25 / 25 |
| [vialane](http://localhost/template-previews/vialane/) | `preview_vialane` | 20 | 14 | 31 / 31 |
| [warmchair](http://localhost/template-previews/warmchair/) | `preview_warmchair` | 20 | 10 | 24 / 24 |
| [waywide](http://localhost/template-previews/waywide/) | `preview_waywide` | 17 | 15 | 28 / 28 |

## Checks performed

- Opened each homepage in Chrome at 1440, 768 and 390 CSS pixels with normal motion and at 320 pixels with reduced motion. Checked for horizontal page overflow, failed local requests, browser exceptions and broken images loaded during the test. Checked two linked pages per site at 320 pixels.
- Opened and closed mobile navigation at 390 pixels. Checked overflow with reduced motion at 360, 414, 600, 820, 1024 and 1280 pixels.
- Followed homepage links and checked the final HTTP response after redirects. A successful response can include a sign-in page for a protected feature.
- Checked the configured site URL, active theme and plugins. Ran MySQL CHECK TABLE QUICK and a temporary insert, read, update and delete inside a rolled-back transaction on each site's options table.
- On all 26 new previews, authenticated the local administrator through WordPress and created, updated, reloaded and deleted a draft page. Parsed 1,512 PHP files across the new themes and installed plugins with PHP 8.5.
- Fixed narrow layouts in Cardamemo, Ladlewise, Nestweeks, Noonfold and Papertuck. Restored the catalog route for Hearth & Hollow, included the bundled plugin archives in Git and refreshed directory routes in the new previews.

## Local preview setup

The 26 new sites run from C:\wamp64\www\template-previews with individual WordPress installations and databases. Each active theme is linked to its source folder in this checkout. The repository's Apache rules direct localhost requests to the matching preview only when it exists and the source folder has no wp-config.php. The preview installations, database contents and credentials are local to this machine.

Append /wp-admin/ to a preview URL to manage it. The new previews use the account previewadmin. Each password is in the matching theme's .pass file under %USERPROFILE%\.wp-cli\template-previews-20261226 outside the web root.

The previews contain sample data. Outgoing email, external WordPress HTTP calls and automatic cron are disabled there. Live payments, email delivery, scheduled reminders, external integrations, real-device testing and every role-specific booking, learning or clinical workflow remain unverified. Use synthetic data only.
