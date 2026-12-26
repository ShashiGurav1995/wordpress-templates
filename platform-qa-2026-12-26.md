# WordPress template QA · 26 December 2026

Tested ten local WampServer installations in Chrome. Each has one custom theme. The two modes were normal motion and the browser’s reduced-motion preference.

| Local site | Database | Tables | Routes | Interaction checked |
| --- | --- | ---: | ---: | --- |
| [Loopmunk](http://localhost/wordpress-templates/Coding-practice-platform-for-beginners/) | wp_loopmunk | 12 | 10 | Guest course save links to signup with the course ID |
| [Dishlark](http://localhost/wordpress-templates/Digital-menu-and-order-management-SaaS/) | wp_dishlark | 14 | 8 | Sample order advances to Mark ready |
| [Kitvane](http://localhost/wordpress-templates/Equipment-booking-and-asset-tracking-SaaS/) | wp_kitvane | 17 | 8 | Calendar advances one week across the year boundary |
| [PrepKip](http://localhost/wordpress-templates/Exam-preparation-question-bank/) | wp_prepkip | 12 | 8 | Bookmark state and accessible label change |
| [Nibloom](http://localhost/wordpress-templates/Micro-course-platform-for-working-professionals/) | wp_nibloom | 12 | 10 | Monthly billing toggles and the lesson demo settles at step six |
| [Briefridge](http://localhost/wordpress-templates/No-code-client-reporting-portal/) | wp_briefridge | 14 | 8 | FAQ opens and the incomplete report URL gives guidance |
| [Bolipip](http://localhost/wordpress-templates/Regional-language-learning-portal/) | wp_bolipip | 12 | 11 | Language carousel advances |
| [Replyvale](http://localhost/wordpress-templates/Review-response-management-platform/) | wp_replyvale | 16 | 8 | Drafts filter displays the matching sample review |
| [Chalkmoth](http://localhost/wordpress-templates/Teacher-created-worksheet-marketplace/) | wp_chalkmoth | 12 | 12 | Choosing 1/2 gives correct-answer feedback |
| [Drillwren](http://localhost/wordpress-templates/Training-compliance-tracker-for-employers/) | wp_drillwren | 12 | 11 | Industry tab changes and the renewal demo finishes |

## Browser coverage

- Checked 94 requested paths, including redirects. The homepage and two linked pages per site ran at 320, 390, 768, 1024 and 1440 pixels. The remaining 64 paths ran at 320, 768 and 1280 pixels. Both passes used both motion settings. Homepages also ran at 360, 414, 820 and 1920 pixels.
- Checked page width, script exceptions, failed HTTP responses, loaded image failures and long-running animations. Reviewed 390-pixel homepage screenshots. Checked mobile menus, Escape dismissal and landscape navigation at 667 × 320. Interaction tests used locally captured homepage HTML with the installed assets in Chrome.
- Checked signup or account forms at 320 pixels with reduced motion enabled before loading. Required fields rejected empty input. Signed-out dashboard, workspace, desk and studio requests led to login where applicable.
- All 125 checked local homepage asset references resolved. Found no duplicate IDs or missing local fragment and aria-controls targets on the homepages.

## Corrections and retests

- Nibloom now stops automatic slides and finishes the lesson demo when motion is reduced. Keyboard focus pauses automatic slides. Drillwren finishes its renewal sequence and suppresses transitions when motion is reduced.
- Drillwren and Chalkmoth menus now scroll on short screens. Their last links were reachable in landscape. The Chalkmoth session pricing table originally extended 23 pixels beyond a 320-pixel viewport. The corrected page passed both motion settings at seven widths from 320 to 1440 pixels.
- Briefridge now explains how to open a complete shared report link without sending an empty key to the server. Retested the report and demo pages.
- Updated the affected local ZIPs, normalized Chalkmoth theme and plugin archive paths and built the missing PrepKip theme ZIP. Checked PHP, CSS and JavaScript contents of all ten theme and six plugin archives against the installed files. Parsed 150 PHP and 16 JavaScript files.

## Database and performance

All 133 tables returned OK from MySQL CHECK TABLE QUICK. Each installation created and updated a uniquely named temporary WordPress option, verified its value directly in MySQL, deleted it and confirmed removal. The test did not create business records.

Initial simultaneous Chrome requests timed out after 30 seconds. PHP logged execution timeouts in WordPress background checks during that period. All ten homepages returned HTTP 200 on the final sequential request pass in 1.33 to 2.02 seconds each. Concurrent performance remains unverified. No WampServer or WordPress core settings were changed.

## Limits

This was a signed-out Chrome test with simulated viewport sizes. It did not exercise authenticated business workflows, custom-table writes, live payments, outbound email, external integrations or physical devices. ZIP contents were checked locally without a fresh WordPress installation.
