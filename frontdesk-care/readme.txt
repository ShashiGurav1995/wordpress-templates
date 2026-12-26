=== Frontdesk Care ===
Contributors: frontdeskcare
Tags: booking, directory, appointments, clinic, reviews
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Provider directory, appointment requests, consent-aware intake, reminders, private messages, reviews and a staff workspace.

== Description ==

* Directory with service and city pages, filters, comparison and a price guide
* Appointment times from weekly hours, with protection against double booking
* Weekly classes with a limited number of places
* Intake questions that only open when the person agrees to share health details
* Consent ledger: purpose, version, exact wording and time for every yes, no and change of mind
* Private booking page: messages, reminders, consent switches, cancel, review
* Workspace for providers and coordinators, with an activity log
* Reviews only from completed bookings

Roles: Care provider sees bookings for their own listing. Care coordinator sees all bookings and checks reviews.

== Before you take real bookings ==

1. Use HTTPS.
2. Add define( 'FDC_KEY', 'a long random string' ); to wp-config.php and back it up.
3. Set up SMTP so emails arrive.
4. Run a real cron job for wp-cron.php every five minutes so reminders are on time.
5. Remove the sample content in Workspace > Settings.
6. Have someone qualified check your legal duties (HIPAA, GDPR, DPDP or others). This plugin gives you tools; it does not make a site compliant by itself.

== For developers ==

* Override any template by copying it to your theme's /frontdesk/ folder.
* `fdc_reminder` action: connect a text-message service.
* `fdc_profile` filter: change nouns, intake questions, consents and modes.
