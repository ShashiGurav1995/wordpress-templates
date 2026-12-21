# Bolipip

Bolipip is a standalone WordPress theme for an Indian regional language learning portal. It provides a searchable catalogue, illustrated course overviews, lessons, automatically graded quizzes, a personal dashboard, instructor tools, pricing and language comparisons.

## Installation

Upload bolipip.zip under Appearance → Themes or install the bolipip folder in wp-content/themes. Activate on a dedicated WordPress site with PHP 8.1 or later, mbstring and MySQL or MariaDB. Tested locally with WordPress 7.2. Save Settings → Permalinks if the web server requires updated rewrite rules.

Activation creates courses, course, lesson, compare, signup, login, my-learning, teach, studio and pricing pages where those slugs are available. The theme renders the front page and those routes. It also registers an instructor role and seeds eight beginner courses once. The courses are stored as non-public WordPress posts. Learner records use WordPress user metadata. Switching themes keeps the records and disables the app interface.

## Learning

Hindi, Tamil, Bengali, Marathi, Punjabi, Telugu, Malayalam and Kannada each have three lessons. Greetings and tea-shop vocabulary are free. Counting is included in Plus. Every lesson has three phrases and a quiz. Two correct answers complete a lesson. A learner can retry to improve their score. The last guest quiz in the current tab can carry over to the learner dashboard after signup or login.

The comparison page pairs each language with a greeting and pronunciation. The lesson audio is synthetic. Roman spellings are pronunciation aids. Regional usage varies. Have native speakers review the introductory content and pronunciations before public teaching.

## Instructor studio

Assign the Bolipip Instructor role in WordPress Users. Instructors publish and update their own courses under Instructor studio. Administrators can manage every course. The first lesson is free. Add up to 30 lessons per course. Each requires three unique terms and English meanings. The instructor supplies the native script and pronunciation guides. New words use a matching browser voice when available. Editing a word set resets that lesson's displayed score.

## Payment configuration

The one-time Plus price is an illustrative ₹499. Without a Stripe secret, pricing offers a clearly labelled, reversible preview. It collects no card information. This preview stops granting access when Stripe is enabled.

The server integration in checkout.php uses [Stripe Checkout](https://docs.stripe.com/api/checkout/sessions/create) for a one-time INR card payment. Define BOLIPIP_STRIPE_SECRET outside the theme in wp-config.php using the site's Stripe secret. Test on HTTPS with test credentials first. The purchase action creates a hosted Checkout Session. The server retrieves that session when the learner returns, when they check a pending payment or when WP-Cron runs. It checks the paid state, product, account reference, amount and currency before granting access. Test entitlements are separate from live purchases.

No provider credentials are included. Live processing has not been tested. Configure provider eligibility, scheduled jobs and [provider event handling](https://docs.stripe.com/checkout/fulfillment) for production. Automatic refunds and disputes are outside this starter. Configure email for password recovery, privacy and retention policies, and exclude authenticated and nonce-bearing pages from full-page caching.

## Credits

The custom logo is assets/mark.svg. Nunito and DM Sans are bundled from Fontsource. Lucide icons and fonts have licenses in assets. The 72 bundled pronunciation clips use Google Translate synthetic speech. Review usage rights or substitute your own recordings before commercial distribution. Phrase checks used [Omniglot](https://www.omniglot.com/language/phrases/). Original illustrations were produced with the built-in image generation tool. The exact prompts appear below.

### assets/pip.webp

Create an original, highly appealing 2D cartoon mascot illustration for a modern Indian language learning brand. Isolated asset on a completely transparent background. Roughly square composition. A single VERY CUTE lively leaf-green Indian ringneck PARROT, perched on two chunky stacked colorful closed school books, greeting the viewer, waving its wing on the viewer's left, facing slightly to the LEFT. Rounded oversized head and small plump body, TWO big gleaming dark oval eyes with little white highlights, eyebrows, short swept green crest tuft, sunny orange curved open beak with a joyful expressive smile, pale chartreuse cheeks with warm pink blush spots, little orange feet. It wears a bright golden yellow small backpack with two shoulder straps, a pocket and visible straps. A few layered beautiful blue green tail feathers point down and to the right. The two books are balanced horizontally under its feet, with visible cream page edges and simple stripe details, one rich indigo blue and one warm coral orange. No words or letters. Superb graphic polish and oodles of charm, a lovable character appealing to all ages. Smooth bold hand-inked near-black outlines, rich flat cheerful contemporary vector illustration, a few elegant cel-shaded shapes, crisp edges, strong silhouette, modern character design. NO photographic realism, NO 3D, NO gradients, NO sketchy textures, NO cast shadow, NO sticker border, no text, no speech bubbles or extra objects. The bird is big, about 80 percent of total height, and the books about 20 percent. Entire subject fully visible with a small transparent margin.

### assets/places.webp

A perfectly aligned print sheet of EIGHT beautiful, bold, flat vector Indian landmark travel illustrations in a strict grid of FOUR columns by TWO rows. Exactly 4 equal images across and 2 rows down. Overall sheet is wide landscape 2:1 aspect ratio. Eight equally sized SQUARE tiles seamlessly touching edge to edge, no gaps, NO borders, NO captions or text, NO labels, NO typography anywhere. Every tile has an even flat pastel colored sky, single very recognizable big foreground landmark, two or three fluffy stylized white cloud shapes high in sky, golden round sun, small silhouetted flying birds, a little framing lush foliage at lower corners. Architecture fills most of each tile but leave 10 percent at the top, all details clean iconic, all consistent, charming cheerful bright color palettes, editorial mid-century flat screenprinted vector travel poster style with clean chunky shapes, simplified details, slight soft paper grain. All landmarks front view with beautifully illustrated colorful details, balanced and centered, head on.
TOP ROW left to right exactly:
1. Pink ornate Hawa Mahal Palace in Jaipur with pale peach sky, warm pink terracotta facade and many arched windows.
2. Tall colorful ornate Tamil South Indian Madurai Meenakshi temple gopuram tower with turquoise mint green sky and palm trees.
3. White marble Victoria Memorial domed building in Kolkata with a bright powder blue sky and greenery.
4. The sandstone Gateway of India arch in Mumbai with a golden light butter yellow sky and little blue water at the bottom.
BOTTOM ROW left to right exactly:
5. The Golden Temple in Amritsar reflecting in blue water with a soft lavender sky.
6. White and ochre Charminar in Hyderabad with four tall minarets, pale coral pink sky.
7. An elegant wooden Kerala thatched houseboat on teal backwaters, coconut palms, pale green sky.
8. Majestic Mysore Palace with red domes, pale lilac-blue sky and garden.
Make the 4x2 grid precise: each row is one half the total image height, each tile exactly one quarter of total width. No gutters or white space between tiles.
