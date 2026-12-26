=== Cardamemo ===
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Version: 1.0.0
License: GPLv2 or later

Cardamemo is a WordPress theme for a digital flashcard and spaced repetition app.

== Install ==
1. Appearance > Themes > Add New > Upload Theme. Choose cardamemo.zip and activate it.
2. Press "Finish set-up". This installs the bundled Learncore Engine plugin, creates the pages and, if you leave the box ticked, adds sample content.
3. Learning > Settings: choose your currency and turn on payments.
4. Appearance > Customize: change the home page text, logo and button colour.
5. Learning > Settings > Remove sample content, once you have your own.

== Cards ==
Edit a deck and add one card per line: Front | Back | Hint. You can also paste two columns from a spreadsheet.
Boxes come back after 1, 3, 7, 16 and 35 days. Developers can change that with the lce_box_days filter.

== Changing the design safely ==
Make a child theme. To change a course card, lesson page or any other part, copy the file from
wp-content/plugins/learncore-engine/templates/ into a folder named lce/ in your child theme.

== Credits ==
Logo, drawings and icons were made for this theme and are GPLv2 or later.
Fonts are under the SIL Open Font License 1.1. See assets/fonts/OFL.txt.
