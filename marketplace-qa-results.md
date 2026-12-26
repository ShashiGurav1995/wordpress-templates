# Marketplace QA results

23 December 2026 · Local WampServer · Chrome on Windows

All nine installed marketplaces passed the final checks below. Each has one theme. Normal and reduced motion were tested as browser preferences within that theme. The unavailable used-office-furniture site and separate theme copies were skipped.

| Local preview | Published listings | Search or filter tested |
| --- | ---: | --- |
| [Fashion resale](http://localhost/wordpress-templates/rovefold-fashion-resale/rovefold/) | 9 | bomber |
| [Video editors](http://localhost/wordpress-templates/cutrove-video-marketplace/cutrove/) | 12 | Lucas |
| [Home tutors](http://localhost/wordpress-templates/tutorplume-home-tutors/tutorplume/) | 8 | Olivia |
| [Wedding vendors](http://localhost/wordpress-templates/vowfern-wedding-marketplace/vowfern/) | 18 | Venues |
| [Pet care](http://localhost/wordpress-templates/waggleby-pet-care/waggleby/) | 9 | Sophie |
| [Sports rentals](http://localhost/wordpress-templates/rovebolt-sports-rentals/rovebolt/) | 12 | mountain |
| [Local experiences](http://localhost/wordpress-templates/outlark-local-experiences/outlark/) | 16 | Sintra |
| [Surplus inventory](http://localhost/wordpress-templates/B2B-surplus-inventory-marketplace/) | 16 | headphones |
| [Specialty food](http://localhost/wordpress-templates/Specialty-food-maker-marketplace/) | 18 | sourdough |

## Fixes verified

- Larderwick's category cards overflowed at 320 pixels. The grid now stacks at widths up to 375 pixels and allows labels to wrap above that breakpoint.
- Rovefold's image zoom ignored reduced motion. On the home and shop pages, Chrome now shows a 1.055 scale on hover with normal motion and no zoom with reduced motion.

## Checks performed

- Checked 43 page and query combinations at 320, 375, 390, 768, 1024 and 1440 CSS pixels under both motion preferences. The set included home, listing detail, directory or search, and login or booking information pages. Checked document overflow, JavaScript exceptions and missing local assets.
- Opened mobile navigation, dismissed it with Escape, saved a listing, refreshed the page, verified persistence and removed the saved listing in both modes on all nine sites.
- Used live localhost requests for searches and filters. Verified client-side filtering on Rovebolt and Tutorplume, including empty results. Checked all five linked Larderwick maker profiles.
- Verified each WordPress database and active theme, listing metadata and search. Created, updated, read and removed temporary options. All 113 tables returned OK with no warnings on the final MySQL quick check.
- Parsed 109 PHP files and nine JavaScript files in the custom themes and companion plugins.

## Limits

Chrome layout checks used locally rendered WordPress HTML and local assets. External services and remote media were excluded. The checks covered guest browsing. They did not submit bookings, contact providers, take payments, send email, or exercise authenticated dashboards. Physical devices, other browser engines and load testing were outside this run.
