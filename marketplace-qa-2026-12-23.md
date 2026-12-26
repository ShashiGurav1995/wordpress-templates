# Marketplace test report

Tested on 23 December 2026 against local WordPress installations in WampServer. Each site has one active theme. Chrome tested normal motion and the reduced-motion preference on that theme.

| Marketplace | Active theme | Active database | Published listings | Browser search or filter |
| --- | --- | --- | ---: | --- |
| Home chef | supperlark | wp_supperlark | 12 | Logan Square |
| EV charger | plugkin | wp_plugkin | 12 | Pearl District, two hours |
| Parking | spotwren | wp_spotwren | 15 | The Loop |
| Student housing | bunkfern | wp_bunkfern | 9 | Boston University |
| Art commissions | gessowren | wp_gessowren | 16 | Unmatched keyword |
| Local repair | benchcall | wp_benchcall | 12 | Downtown |
| Sustainable packaging | tuckleaf | wp_tuckleaf | 18 | Unmatched keyword |
| Studios and rehearsal spaces | riffloft | wp_riffloft | 16 | Recording |
| Corporate gifts | bowfolk | bowfolk_market | 12 | Unmatched keyword |
| Accessible travel | levelwend | levelwend_market | 17 | Bath |

## Checks

- The home, browse, sample listing and guest account routes on each site returned HTTP 200 after redirects. Chrome checked horizontal overflow at widths of 320, 390, 768 and 1440 pixels in both motion modes. Additional mobile tests used a 360-pixel touch viewport.
- Opened the mobile menus, saved one listing per site and checked the saved state on each saved page. Loaded a filtered or searched page per marketplace.
- All 126 database tables passed MySQL quick checks. The parking options table cleared its open-table warning on recheck. All ten sites passed a temporary WordPress option create, read, update and delete test. No test options remained.
- All 139 listing permalinks resolved to their original post IDs through WordPress. A published title search returned the expected record on each site. The PHP parser checked 148 theme and plugin files.

## Fixes

- Levelwend’s narrow header and wheelchair width control now fit a 320-pixel viewport. The preview catalog and setup guide now identify the installed theme, database and routes.
- Bowfolk’s mobile menu now binds to the navigation button. Tapping it at 320 and 360 pixels opened the navigation and updated the expanded state.
- Riffloft’s saved spaces page now has a main heading while preserving the existing section styling.

## Coverage limits

The tests used guest sessions and local assets. They did not send booking requests, messages, payments or emails, change real user records, or exercise authenticated moderation. Browser checks used Chrome emulation. Full visual, accessibility, cross-browser and load testing remain outside this run.
