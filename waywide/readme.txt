=== Waywide ===
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

An accessible healthcare provider directory with measured access details, search by access need, a personal access card, display controls, consent-aware intake, booking requests and a staff workspace.

== Set up ==

1. Appearance, Themes, Add New, Upload Theme. Choose waywide.zip and activate it.
2. Press "Install Carekit" in the notice at the top of the dashboard.
3. Press "Set up site". This creates the pages, menus and sample content.
4. Copy the CAREKIT_KEY line shown there into wp-config.php before taking real requests. Keep a copy.
5. Carekit, Settings: set the email that receives requests, currency, notice time and reminders.
6. Add your own providers, then press "Remove sample content".

== Pages ==

* /providers/ : directory
* /access-card/ : personal access card
* /book/ : request form
* /compare/ : comparison
* /pricing/ : pricing
* /reviews/ : reviews
* /how-we-check/ : how listings are checked
* /for-providers/ : for providers
* /accessibility/ : accessibility statement
* /guides/ : articles
* /my-care/ : private page
* /workspace/ : staff workspace
* /contact/ : contact
* /privacy/ : privacy

== Staff ==

Give staff the "Care coordinator" role (all requests) or "Care provider" role (only their own profile's requests).
Link a provider login to a profile in the profile's "Linked login" field. Staff work at /workspace/.

== Reminders ==

Reminders go out by email through WordPress. Two things to set up on a live site:
* An SMTP plugin, so mail reaches the inbox.
* A real cron job every 5 to 10 minutes that calls wp-cron.php, so reminders are on time.
For SMS or WhatsApp, connect your provider to the carekit_send_reminder action.

== Privacy ==

Contact details, answers, messages, notes and saved tools are encrypted in the database.
Every permission is logged with its wording and time. People can withdraw or delete from their private page.
This helps with privacy law but does not make a site compliant by itself. Have the consent wording and the
privacy page checked by a lawyer for the places you serve.

== Changing the design ==

Appearance, Editor changes colours, fonts, header, footer and templates.
Page text is edited in Pages. Questions, permissions and sample data are in inc/carekit-config.php.

== Credits ==

Fonts: Atkinson Hyperlegible Next, SIL Open Font License 1.1.
All drawings and the logo were made for this theme.
