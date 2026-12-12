<?php
/**
 * Demo store content used by setup.php.
 *
 * @package PairloomCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Product categories.
 *
 * @return array slug => [name, description, image key]
 */
function pairloom_demo_categories() {
	return array(
		'keepsake-prints'  => array( 'Keepsake prints', 'Star maps, sound waves, portraits and birth prints, each with a digital twin that plays: the sky moving, the voice speaking, the moment shared.', 'star-map' ),
		'storybooks'       => array( 'Storybooks & albums', 'Hardback books and linen albums made around one person, paired with an audiobook, slideshow or e-book they can carry everywhere.', 'storybook' ),
		'sound-and-voice'  => array( 'Sound & voice', 'Keepsakes built from a voice note or a playlist, with the recording or streaming page as the digital half.', 'vow' ),
		'celebration-kits' => array( 'Celebration kits', 'Everything for the party in one box, plus animated invites, printables and a thank-you video wall.', 'party' ),
		'learning-boxes'   => array( 'Learning boxes', 'Hands-on kits with the child\'s name on the tin and short video lessons that walk them through every build.', 'learning' ),
		'desk-and-home'    => array( 'Desk & home', 'Engraved everyday pieces with a digital planner, wallpaper, e-card or letters to match.', 'journal' ),
	);
}

/**
 * Custom taxonomy terms.
 *
 * @return array taxonomy => [slug => [name, description]]
 */
function pairloom_demo_terms() {
	return array(
		'pl_occasion'  => array(
			'birthday'    => array( 'Birthday', 'Personalised birthday gifts that pair a keepsake with a video, voice note or playlist that plays on the day.' ),
			'anniversary' => array( 'Anniversary', 'Anniversary gifts with two halves: a print or book to keep, and the song, sky or story of your years to replay.' ),
			'wedding'     => array( 'Wedding', 'Wedding gifts made from vows, first-dance songs and the night sky of the day itself.' ),
			'new-baby'    => array( 'New baby', 'New baby gifts: birth prints, first-year albums and animated announcements to share.' ),
			'graduation'  => array( 'Graduation', 'Graduation gifts with an engraved keepsake and a video of messages from everyone who helped.' ),
			'holidays'    => array( 'Holidays', 'Holiday gifts that arrive boxed, with an e-card or storybook scheduled for the morning itself.' ),
			'thank-you'   => array( 'Thank you', 'Thank-you gifts for teachers, teams and helpers, with a shared video wall as the digital half.' ),
			'remembrance' => array( 'Remembrance', 'Gentle remembrance keepsakes with a tribute page where family can add photos and words.' ),
		),
		'pl_recipient' => array(
			'partners'   => array( 'Partners', 'Personalised gifts for partners, husbands, wives and anyone you share a sky with.' ),
			'parents'    => array( 'Parents & grandparents', 'Gifts for parents and grandparents: recipe books, albums and voice keepsakes.' ),
			'kids'       => array( 'Kids', 'Storybooks, learning boxes and party kits with their name on them.' ),
			'friends'    => array( 'Friends', 'Mixtapes, journals and party boxes for the friends who get it.' ),
			'teams'      => array( 'Teams', 'Team and corporate thank-you gifts with volume pricing.' ),
			'pet-lovers' => array( 'Pet lovers', 'Pet portraits and wallpapers of the best boy or girl.' ),
		),
		'pl_format'    => array(
			'video'         => array( 'Video', 'Pairs whose digital half is a video: animated skies, slideshows, montages and invitations.' ),
			'audio'         => array( 'Audio', 'Pairs with an audio half: narrated stories, voice notes and recordings.' ),
			'web-page'      => array( 'Private web page', 'Pairs with a private web page or playlist that opens from the QR card.' ),
			'printable-pdf' => array( 'Printable PDF', 'Pairs with printables: colouring pages, place cards, planners and recipe cards.' ),
			'e-book'        => array( 'E-book', 'Pairs with an e-book for phones and tablets.' ),
			'wallpaper'     => array( 'Wallpaper & stickers', 'Pairs with phone and desktop wallpapers or sticker packs.' ),
		),
	);
}

/**
 * Products.
 *
 * @return array[]
 */
function pairloom_demo_products() {
	$p = array();

	$p[] = array(
		'sku'        => 'PL-STAR-01',
		'name'       => 'Night We Met Star Map Pair',
		'price'      => '68',
		'cat'        => 'keepsake-prints',
		'occasion'   => array( 'anniversary', 'wedding', 'birthday' ),
		'recipient'  => array( 'partners', 'parents' ),
		'format'     => array( 'video', 'web-page' ),
		'image'      => 'star-map',
		'gallery'    => array( 'black-box' ),
		'featured'   => true,
		'short'      => 'The exact sky above you on the night that mattered, printed to keep and animated to replay.',
		'about'      => 'Tell us a date and a place and we chart the stars, moon and constellations exactly as they were overhead. The print is giclée on heavy cotton rag; the digital half is a 60-second film of that same sky turning slowly towards sunrise, set to a song you choose.',
		'physical'   => "A3 star map of your date and place, giclée printed on cotton rag\nSolid oak frame with UV-safe glass, ready to hang",
		'digital'    => "60-second animated night-sky film (MP4) of the same moment\nPrivate web page with a QR card to play it",
		'note'       => 'Plays on any phone. No app or account needed.',
		'lead'       => 4,
		'ask_name'   => 'Names on the print',
		'name_max'   => 32,
		'ask_date'   => 'Date of the moment',
		'message'    => 90,
		'styles'     => 'Midnight, Spruce, Sand',
		'wrap'       => '6',
		'rush'       => '12',
		'schedule'   => true,
		'files'      => array( 'guide' ),
		'weight'     => '1.6',
		'reviews'    => array( 5, 5, 5, 4, 5 ),
	);
	$p[] = array(
		'sku'        => 'PL-STORY-01',
		'name'       => 'Little Hero Storybook Pair',
		'price'      => '49',
		'sale'       => '44',
		'cat'        => 'storybooks',
		'occasion'   => array( 'birthday', 'new-baby', 'holidays' ),
		'recipient'  => array( 'kids' ),
		'format'     => array( 'audio', 'printable-pdf' ),
		'image'      => 'storybook',
		'gallery'    => array( 'story-stack' ),
		'featured'   => true,
		'short'      => 'A hardback adventure starring your child by name, with a narrated audiobook for the car and bedtime.',
		'about'      => 'Your child is the hero of a 32-page illustrated story about courage, kindness and a very lost dragon. Their name is woven through every page, not just printed on the cover, and your dedication opens the book. The audiobook is narrated by a professional storyteller and says their name too.',
		'physical'   => "32-page illustrated hardback starring your child\nDedication page in your own words",
		'digital'    => "Narrated audiobook (12 minutes) that says their name\nPrintable colouring pages from the story (PDF)",
		'note'       => 'Works offline once downloaded. Perfect for long car journeys.',
		'lead'       => 5,
		'ask_name'   => "Child's first name",
		'name_max'   => 14,
		'message'    => 200,
		'message_l'  => 'Dedication',
		'styles'     => 'Forest, Ocean, Space',
		'wrap'       => '6',
		'schedule'   => true,
		'files'      => array( 'audio', 'guide' ),
		'weight'     => '1.2',
		'reviews'    => array( 5, 5, 4, 5, 5, 5 ),
	);
	$p[] = array(
		'sku'        => 'PL-WAVE-01',
		'name'       => 'Say It Back Sound-Wave Pair',
		'price'      => '58',
		'cat'        => 'sound-and-voice',
		'occasion'   => array( 'wedding', 'anniversary', 'remembrance' ),
		'recipient'  => array( 'partners', 'parents' ),
		'format'     => array( 'audio', 'web-page' ),
		'image'      => 'vow',
		'gallery'    => array( 'kraft' ),
		'featured'   => true,
		'short'      => 'A voice note turned into a sound-wave print. Scan it and it says the words out loud.',
		'about'      => 'Send us up to 60 seconds of audio: vows, a first "I love you", a grandparent\'s laugh. We clean up the recording, draw its sound wave by hand into a print, and add a tiny QR mark that plays the original voice on any phone. Book a free voice-note session if you want help recording.',
		'physical'   => "Sound-wave print of your recording, up to 60 seconds\nWalnut frame with a linen mount",
		'digital'    => "The original recording, cleaned up and levelled (MP3)\nScan-to-play page hosted for at least ten years",
		'note'       => 'Upload your audio after checkout. We email a secure link.',
		'lead'       => 4,
		'ask_name'   => 'Names or words under the wave',
		'name_max'   => 40,
		'ask_date'   => 'Date it was said',
		'styles'     => 'Ink, Spruce, Persimmon',
		'wrap'       => '6',
		'rush'       => '12',
		'schedule'   => true,
		'files'      => array( 'audio' ),
		'weight'     => '1.4',
		'reviews'    => array( 5, 5, 5, 5, 4 ),
	);
	$p[] = array(
		'sku'        => 'PL-ALBUM-01',
		'name'       => 'First Year Memory Album Pair',
		'price'      => '89',
		'cat'        => 'storybooks',
		'occasion'   => array( 'new-baby', 'anniversary' ),
		'recipient'  => array( 'parents', 'partners' ),
		'format'     => array( 'video' ),
		'image'      => 'memories',
		'gallery'    => array( 'kraft' ),
		'short'      => 'A lay-flat linen album of the year, and a slideshow film of the same photos to share with family far away.',
		'about'      => 'Upload up to 80 photos and a designer lays out a 40-page album with captions where you want them. We cut the same photos into a two-minute slideshow set to music, ready to send to grandparents in one link.',
		'physical'   => "40-page lay-flat linen photo album\nDebossed name or title on the cover",
		'digital'    => "Two-minute slideshow film set to music (MP4)\nFull-resolution photo pack to download",
		'note'       => 'Upload photos after checkout from your order page.',
		'lead'       => 6,
		'ask_name'   => 'Name or title on the cover',
		'name_max'   => 24,
		'ask_date'   => 'Year it covers (any date in it)',
		'styles'     => 'Oat linen, Sage linen, Navy linen',
		'wrap'       => '8',
		'schedule'   => true,
		'files'      => array( 'guide' ),
		'weight'     => '2.2',
		'reviews'    => array( 5, 4, 5, 5 ),
	);
	$p[] = array(
		'sku'        => 'PL-PARTY-01',
		'name'       => 'Party-in-a-Box Birthday Pair',
		'price'      => '54',
		'cat'        => 'celebration-kits',
		'occasion'   => array( 'birthday' ),
		'recipient'  => array( 'kids', 'friends' ),
		'format'     => array( 'video', 'printable-pdf' ),
		'image'      => 'party',
		'featured'   => true,
		'short'      => 'Decor for the day in your colours, plus an animated video invite you can text to every guest.',
		'about'      => 'One box decorates a living room or a back garden: a balloon garland, bunting, table confetti and a two-metre banner with their name. The digital half is an animated invitation with the name, date and place, and printables for place cards and thank-you notes.',
		'physical'   => "Balloon garland, bunting and table confetti in your colours\nTwo-metre name banner",
		'digital'    => "Animated video invitation to text or email (MP4)\nPrintable place cards and thank-you notes (PDF)",
		'note'       => 'The video invite arrives within 1 business day, before the box.',
		'lead'       => 3,
		'ask_name'   => 'Name on the banner',
		'name_max'   => 16,
		'ask_date'   => 'Party date',
		'styles'     => 'Confetti, Pastel, Jungle',
		'rush'       => '12',
		'files'      => array( 'guide' ),
		'weight'     => '1.8',
		'reviews'    => array( 5, 4, 5, 4, 5 ),
	);
	$p[] = array(
		'sku'        => 'PL-GRAD-01',
		'name'       => "Graduate's Next Chapter Pair",
		'price'      => '72',
		'cat'        => 'desk-and-home',
		'occasion'   => array( 'graduation' ),
		'recipient'  => array( 'friends', 'kids' ),
		'format'     => array( 'video', 'web-page' ),
		'image'      => 'grad',
		'gallery'    => array( 'bookshelf' ),
		'short'      => 'Engraved bookends for the first bookshelf, and a film of messages from everyone who got them there.',
		'about'      => 'We send you a link to share with family, teachers and friends. Everyone records a short clip on their phone; we edit them into one film and a message page. The bookends are solid ash, engraved with their name and the year.',
		'physical'   => "Engraved solid ash bookends\nLetterpress card for your note",
		'digital'    => "Video montage of messages from friends and family (we collect the clips)\nPrivate message page they can revisit",
		'note'       => 'Allow 10 days to collect clips. We remind everyone for you.',
		'lead'       => 7,
		'ask_name'   => "Graduate's name",
		'name_max'   => 24,
		'ask_date'   => 'Graduation day',
		'message'    => 160,
		'wrap'       => '6',
		'schedule'   => true,
		'files'      => array( 'guide' ),
		'weight'     => '3.1',
		'reviews'    => array( 5, 5, 4 ),
	);
	$p[] = array(
		'sku'        => 'PL-RECIPE-01',
		'name'       => 'Family Recipe Book Pair',
		'price'      => '64',
		'cat'        => 'storybooks',
		'occasion'   => array( 'holidays', 'wedding', 'birthday' ),
		'recipient'  => array( 'parents', 'partners' ),
		'format'     => array( 'e-book', 'printable-pdf' ),
		'image'      => 'recipe',
		'short'      => 'The family recipes, finally in one hardback for the kitchen and one e-book for every phone.',
		'about'      => 'Type recipes into our simple form or send photos of the handwritten cards, and we typeset up to 30 into a wipe-clean hardback. The same book arrives as a searchable e-book, so the whole family can cook Grandma\'s stew from anywhere.',
		'physical'   => "Printed hardback for up to 30 family recipes\nWipe-clean cover with your family name",
		'digital'    => "Searchable e-book for phones and tablets (EPUB and PDF)\nPrintable recipe cards (PDF)",
		'note'       => 'Add more recipes later: we update the e-book for free for a year.',
		'lead'       => 8,
		'ask_name'   => 'Family name for the cover',
		'name_max'   => 24,
		'message'    => 160,
		'message_l'  => 'Opening note',
		'styles'     => 'Tomato, Olive, Butter',
		'wrap'       => '6',
		'schedule'   => true,
		'files'      => array( 'guide' ),
		'weight'     => '1.7',
		'reviews'    => array( 5, 5, 5, 4 ),
	);
	$p[] = array(
		'sku'        => 'PL-JOURNAL-01',
		'name'       => 'Pocket Journal & Planner Pair',
		'price'      => '42',
		'sale'       => '36',
		'cat'        => 'desk-and-home',
		'occasion'   => array( 'graduation', 'birthday', 'thank-you' ),
		'recipient'  => array( 'friends', 'teams' ),
		'format'     => array( 'printable-pdf', 'wallpaper' ),
		'image'      => 'journal',
		'short'      => 'A lay-flat journal with their initials, and a matching digital planner for the tablet.',
		'about'      => 'The paper journal is A5, lay-flat and dot-grid, with debossed initials and a brass pen clip. The digital planner is undated with linked tabs, so it works in any year and any note-taking app that opens PDFs.',
		'physical'   => "A5 lay-flat dot-grid journal with debossed initials\nBrass pen clip",
		'digital'    => "Undated digital planner with linked tabs (PDF)\nMatching phone and desktop wallpapers",
		'note'       => 'Works with any app that opens PDFs.',
		'lead'       => 2,
		'ask_name'   => 'Initials or short name',
		'name_max'   => 12,
		'styles'     => 'Spruce, Persimmon, Ink',
		'wrap'       => '6',
		'rush'       => '10',
		'files'      => array( 'guide', 'wallpaper' ),
		'weight'     => '0.9',
		'reviews'    => array( 4, 5, 4, 5, 5 ),
	);
	$p[] = array(
		'sku'        => 'PL-PET-01',
		'name'       => 'Best Boy Pet Portrait Pair',
		'price'      => '46',
		'cat'        => 'keepsake-prints',
		'occasion'   => array( 'birthday', 'remembrance' ),
		'recipient'  => array( 'pet-lovers' ),
		'format'     => array( 'wallpaper' ),
		'image'      => 'pet',
		'short'      => 'A hand-illustrated portrait of the best boy (or girl), plus a wallpaper and sticker pack of the same drawing.',
		'about'      => 'Send a few photos and an illustrator draws your pet by hand in the style you pick. You get the print, and the same drawing as a phone wallpaper and a pack of animated stickers for your messaging apps.',
		'physical'   => "Hand-illustrated A4 pet portrait print\nRecycled card mount",
		'digital'    => "Phone wallpaper and animated sticker pack\nHi-res portrait file for sharing",
		'note'       => 'Upload photos after checkout. Three is plenty.',
		'lead'       => 5,
		'ask_name'   => "Pet's name",
		'name_max'   => 16,
		'styles'     => 'Watercolour, Line art, Pop',
		'wrap'       => '6',
		'schedule'   => true,
		'files'      => array( 'wallpaper' ),
		'weight'     => '0.6',
		'reviews'    => array( 5, 5, 5, 5, 5, 4 ),
	);
	$p[] = array(
		'sku'        => 'PL-STEM-01',
		'name'       => 'Little Maker STEM Box Pair',
		'price'      => '39',
		'cat'        => 'learning-boxes',
		'occasion'   => array( 'birthday', 'holidays' ),
		'recipient'  => array( 'kids' ),
		'format'     => array( 'video', 'printable-pdf' ),
		'image'      => 'learning',
		'short'      => 'Three hands-on builds in a tin with their name on it, and four short video lessons from a real teacher.',
		'about'      => 'Inside the tin: everything for a paper-cup speaker, a marble run and a wind-powered car, for ages 6 to 10. Each build has a 6-minute video lesson that explains the science without talking down to them.',
		'physical'   => "Hands-on kit for 3 builds, ages 6 to 10\nName-stamped storage tin",
		'digital'    => "4 short video lessons by a primary teacher (MP4)\nPrintable challenge cards (PDF)",
		'note'       => 'Videos have captions and work offline once downloaded.',
		'lead'       => 2,
		'ask_name'   => "Maker's name",
		'name_max'   => 14,
		'wrap'       => '6',
		'schedule'   => true,
		'files'      => array( 'guide' ),
		'weight'     => '1.5',
		'reviews'    => array( 5, 4, 5, 4 ),
	);
	$p[] = array(
		'sku'        => 'PL-TEAM-10',
		'name'       => 'Team Thank-You Pair (set of 10)',
		'price'      => '189',
		'cat'        => 'celebration-kits',
		'occasion'   => array( 'thank-you' ),
		'recipient'  => array( 'teams' ),
		'format'     => array( 'video', 'web-page', 'printable-pdf' ),
		'image'      => 'team',
		'short'      => 'Ten engraved coasters with each person\'s name, and one video wall where the whole team says thanks.',
		'about'      => 'Made for teachers, volunteers and teams. Each person gets an engraved bamboo coaster and a card; the team gets a shared video wall where colleagues add short clips. Order 10 or more Pairs in one go and volume pricing applies automatically.',
		'physical'   => "10 engraved bamboo coasters, one per name\n10 cards in your company colours",
		'digital'    => "Shared thank-you video wall where everyone adds a clip\nPrintable certificate set (PDF)",
		'note'       => 'Send names after checkout, or book a team call and we set it up with you.',
		'lead'       => 6,
		'ask_name'   => 'Team or company name',
		'name_max'   => 30,
		'message'    => 300,
		'message_l'  => 'Names (one per line) or your message',
		'rush'       => '25',
		'schedule'   => true,
		'files'      => array( 'guide' ),
		'weight'     => '3.4',
		'reviews'    => array( 5, 5, 4 ),
	);
	$p[] = array(
		'sku'        => 'PL-MIX-01',
		'name'       => 'Mixtape Pair',
		'price'      => '52',
		'cat'        => 'sound-and-voice',
		'occasion'   => array( 'anniversary', 'birthday', 'holidays' ),
		'recipient'  => array( 'partners', 'friends' ),
		'format'     => array( 'audio', 'web-page' ),
		'image'      => 'mixtape',
		'gallery'    => array( 'black-box' ),
		'short'      => 'A printed tape-style keepsake with your track list, and a private playlist page that opens with your voice.',
		'about'      => 'Pick up to 20 songs and write the liner notes. We print a tape-style case with the track list and your notes, and build a private playlist page that opens with a short voice intro you record. Songs stream from the services they already use.',
		'physical'   => "Tape-style keepsake case printed with your track list\nLiner-notes card in your words",
		'digital'    => "Private playlist page (up to 20 songs)\nYour recorded voice intro (MP3)",
		'note'       => 'Works with the major streaming services. No account needed to listen to the intro.',
		'lead'       => 3,
		'ask_name'   => 'Mixtape title',
		'name_max'   => 28,
		'message'    => 200,
		'message_l'  => 'Liner notes',
		'styles'     => 'Persimmon, Cobalt, Spruce',
		'wrap'       => '6',
		'schedule'   => true,
		'files'      => array( 'audio' ),
		'weight'     => '0.5',
		'reviews'    => array( 5, 4, 5, 5 ),
	);
	$p[] = array(
		'sku'        => 'PL-BABY-01',
		'name'       => 'Hello Baby Arrival Pair',
		'price'      => '52',
		'cat'        => 'keepsake-prints',
		'occasion'   => array( 'new-baby' ),
		'recipient'  => array( 'parents', 'kids' ),
		'format'     => array( 'video', 'printable-pdf' ),
		'image'      => 'baby',
		'short'      => 'A linen birth print for the nursery, and an animated announcement to send everyone at once.',
		'about'      => 'Name, date, time and weight, set in soft type on a linen-textured print. The animated announcement reveals the name one letter at a time and is sized for messaging apps and social posts.',
		'physical'   => "Linen-textured birth print with name, date, time and weight\n10 printed announcement cards",
		'digital'    => "Animated name-reveal announcement (MP4 and GIF)\nPrintable thank-you notes (PDF)",
		'note'       => 'The announcement arrives in 1 business day, well before the print.',
		'lead'       => 3,
		'ask_name'   => "Baby's name",
		'name_max'   => 20,
		'ask_date'   => 'Birthday',
		'message'    => 60,
		'message_l'  => 'Weight and time',
		'styles'     => 'Sage, Blush, Sand',
		'wrap'       => '6',
		'schedule'   => true,
		'files'      => array( 'guide' ),
		'weight'     => '0.8',
		'reviews'    => array( 5, 5, 5, 4 ),
	);
	$p[] = array(
		'sku'        => 'PL-TRIBUTE-01',
		'name'       => 'Always Here Remembrance Pair',
		'price'      => '48',
		'cat'        => 'keepsake-prints',
		'occasion'   => array( 'remembrance' ),
		'recipient'  => array( 'parents', 'friends' ),
		'format'     => array( 'web-page', 'video' ),
		'image'      => 'tribute',
		'short'      => 'A night-sky print for a date to remember, and a tribute page where family can add photos and words.',
		'about'      => 'A quiet, gentle Pair. The print shows the sky over a place that mattered on a date you choose. The tribute page is private, with a link you share; family and friends can add photos, memories and messages, and we export everything into a slideshow you keep.',
		'physical'   => "Night-sky print for a remembered date\nEngraved oak keepsake block",
		'digital'    => "Private tribute page where family can add photos and words\nDownloadable photo slideshow (MP4)",
		'note'       => 'We handle these orders with extra care. Call us any time.',
		'lead'       => 5,
		'ask_name'   => 'Their name',
		'name_max'   => 30,
		'ask_date'   => 'Date to remember',
		'message'    => 140,
		'wrap'       => '6',
		'schedule'   => true,
		'files'      => array( 'guide' ),
		'weight'     => '1.3',
		'reviews'    => array( 5, 5, 5 ),
	);
	$p[] = array(
		'sku'        => 'PL-ORN-01',
		'name'       => 'Holiday Ornament & E-Card Pair',
		'price'      => '28',
		'sale'       => '24',
		'cat'        => 'desk-and-home',
		'occasion'   => array( 'holidays' ),
		'recipient'  => array( 'friends', 'parents', 'kids' ),
		'format'     => array( 'video' ),
		'image'      => 'ornament',
		'featured'   => false,
		'short'      => 'An engraved birch ornament in a kraft box, and an animated e-card that lands on the morning you pick.',
		'about'      => 'A small Pair that travels well. The ornament is laser-engraved birch with a cotton ribbon, boxed and ready to give. The e-card is a short animation with their name and your message, scheduled for the morning you choose.',
		'physical'   => "Engraved birch ornament with cotton ribbon\nKraft gift box",
		'digital'    => 'Animated e-card with their name, scheduled for the morning you choose',
		'note'       => 'Order by 18 December for delivery before the holidays.',
		'lead'       => 2,
		'ask_name'   => 'Name on the ornament',
		'name_max'   => 18,
		'message'    => 120,
		'styles'     => 'Natural, Red ribbon, Green ribbon',
		'schedule'   => true,
		'files'      => array( 'guide' ),
		'weight'     => '0.3',
		'reviews'    => array( 5, 4, 5, 5, 4 ),
	);
	$p[] = array(
		'sku'        => 'PL-LETTERS-01',
		'name'       => 'A Year of Letters Pair',
		'price'      => '66',
		'cat'        => 'desk-and-home',
		'occasion'   => array( 'anniversary', 'birthday' ),
		'recipient'  => array( 'partners', 'friends' ),
		'format'     => array( 'printable-pdf', 'audio' ),
		'image'      => 'letters',
		'short'      => 'Twelve sealed letters to open one a month, and audio readings of every letter in your voice.',
		'about'      => 'You write (or we help you write) twelve short letters, one for each month of the year ahead. We typeset and seal them in a linen box, each envelope marked with its month. The digital half has every letter as a PDF and, if you like, your own voice reading them.',
		'physical'   => "12 sealed letters, one to open each month\nLinen keepsake box",
		'digital'    => "Digital copies of all 12 letters (PDF)\nAudio readings in your voice (MP3), optional",
		'note'       => 'Writing help is included: book a free consult.',
		'lead'       => 7,
		'ask_name'   => "Recipient's name",
		'name_max'   => 24,
		'ask_date'   => 'Month of the first letter',
		'message'    => 300,
		'message_l'  => 'Your first letter (we help with the rest)',
		'wrap'       => '6',
		'schedule'   => true,
		'files'      => array( 'guide', 'audio' ),
		'weight'     => '1.1',
		'reviews'    => array( 5, 5, 4, 5 ),
	);
	return $p;
}

/**
 * Review pool: [author, text by star rating].
 *
 * @return array
 */
function pairloom_demo_review_pool() {
	return array(
		'names' => array( 'Maya R.', 'Tom H.', 'Priya S.', 'Jordan K.', 'Elena M.', 'Sam O.', 'Grace L.', 'Dev P.', 'Hannah W.', 'Luis C.', 'Aisha B.', 'Noah F.', 'Chloe D.', 'Ben T.', 'Ines V.', 'Marcus J.' ),
		5       => array(
			'Opened it, scanned the card and the whole room went quiet. The digital half is what made it.',
			'The proof came the next morning and caught a spelling mistake I had made. Beautifully made and arrived two days early.',
			'Scheduled the digital part for her birthday morning while the box arrived the day before. She called me crying, in the good way.',
			'Better quality than I expected for the price. The frame is solid and the print is gorgeous.',
			'We play the recording every anniversary now. It is the gift we will keep longest.',
			'The order page showed every step, from proof to shipped. No chasing, no guessing.',
			'Grandparents abroad got the video the same day the box arrived here. Perfect.',
		),
		4       => array(
			'Lovely gift and the digital half works on every phone we tried. Took a day longer than the estimate.',
			'Really nice keepsake. I wish there were a couple more style options, but the designer was very helpful.',
			'Good value and well packed. The QR card is a clever touch; my dad needed a hand the first time.',
		),
	);
}

/**
 * Pages.
 *
 * @return array key => [title, slug, content, template, excerpt]
 */
function pairloom_demo_pages() {
	$b = 'pairloom_blocks';
	return array(
		'home'         => array( 'Home', 'home', '', '', 'Personalised digital-physical gift bundles: a keepsake to hold and a digital half to play. Free proof before we make it, scheduled digital delivery and tracking at every step.' ),
		'how'          => array(
			'How it works',
			'how-it-works',
			$b(
				array(
					array( 'p', 'Every Pairloom gift is a Pair: one half you can hold, one half that plays. Here is what happens between "Personalise" and the moment it is unwrapped.' ),
					array( 'h2', '1. Personalise it' ),
					array( 'p', 'Add the name, the date, the words. The live preview on the product page shows how it sits. Choose a style, gift wrap and when the digital half should arrive.' ),
					array( 'h2', '2. Approve your free proof' ),
					array( 'p', 'Within one business day a designer sends a proof to your order page. Approve it with one click or ask for changes. Nothing is printed, engraved or bound until you say yes.' ),
					array( 'h2', '3. We make it in the studio' ),
					array( 'p', 'Prints, books and engraving are made in small batches and packed in plastic-free boxes. Every product page shows the date it ships by.' ),
					array( 'h2', '4. Unwrap, scan, play' ),
					array( 'p', 'A QR card in the box opens the digital half on any phone. Or schedule it: we email it to them at 9am on the day you pick, with your message and no prices.' ),
					array( 'shortcode', '[pairloom_faq group="pairs"]' ),
				)
			),
			'',
			'How Pairloom personalised digital-physical gift bundles work: personalise, approve a free proof, we make it, then unwrap and play the digital half.',
		),
		'pricing'      => array(
			'Pricing',
			'pricing',
			$b(
				array(
					array( 'p', 'Simple, all-in pricing. Every Pair includes the physical keepsake, the digital half, a free proof and ten years of hosting for any web page or playlist.' ),
				)
			),
			'template-pricing.php',
			'Pairloom pricing: personalised Pairs from $24, free proofs, add-ons from $5, free US shipping over $75 and automatic team discounts from 10 Pairs.',
		),
		'booking'      => array(
			'Book a design call',
			'book-a-design-call',
			$b(
				array(
					array( 'p', 'Not sure what to make, or how to word it? Book a free call with a Pairloom designer. We will help with ideas, wording, photos or recording a voice note.' ),
					array( 'shortcode', '[pairloom_booking]' ),
				)
			),
			'template-booking.php',
			'Book a free 15-minute design call with Pairloom for help personalising a gift, recording a voice note or planning team gifts.',
		),
		'reviews'      => array(
			'Reviews',
			'reviews',
			$b( array( array( 'shortcode', '[pairloom_reviews]' ) ) ),
			'template-reviews.php',
			'Read reviews of Pairloom personalised gift bundles from customers who gave star maps, storybooks, sound-wave prints and more.',
		),
		'compare'      => array(
			'Compare Pairs',
			'compare',
			$b( array( array( 'shortcode', '[pairloom_compare]' ) ) ),
			'template-compare.php',
			'Compare Pairloom personalised gift bundles side by side, and see how a digital-physical Pair compares with a gift card or a regular personalised gift.',
		),
		'order_status' => array(
			'Track your order',
			'order-status',
			$b( array( array( 'shortcode', '[pairloom_order_status]' ) ) ),
			'template-order-status.php',
			'Track your Pairloom order: see your proof, approve it, and follow your Pair through the studio to your door.',
		),
		'faq'          => array(
			'FAQ',
			'faq',
			$b(
				array(
					array( 'h2', 'About Pairs' ),
					array( 'shortcode', '[pairloom_faq group="pairs"]' ),
					array( 'h2', 'Ordering and proofs' ),
					array( 'shortcode', '[pairloom_faq group="ordering"]' ),
					array( 'h2', 'Shipping and returns' ),
					array( 'shortcode', '[pairloom_faq group="shipping"]' ),
					array( 'h2', 'Teams' ),
					array( 'shortcode', '[pairloom_faq group="teams"]' ),
				)
			),
			'',
			'Answers about Pairloom personalised digital-physical gifts: proofs, scheduled digital delivery, shipping times, returns and team orders.',
		),
		'shipping'     => array(
			'Shipping & returns',
			'shipping-returns',
			$b(
				array(
					array( 'h2', 'Shipping' ),
					array( 'list', array( 'Standard US shipping (3 to 5 days after dispatch): $6.95, free over $75.', 'Express US shipping (1 to 2 days after dispatch): $14.95.', 'International tracked shipping: $18.', 'Every product page shows the date your Pair ships by.' ) ),
					array( 'h2', 'Returns and remakes' ),
					array( 'p', 'If we made a mistake or your Pair arrives damaged, we remake it free. Send a photo within 30 days. Because each Pair is personalised to your approved proof, we cannot accept returns for change of mind, but get in touch and we will always try to help.' ),
				)
			),
			'',
			'Pairloom shipping and returns: $6.95 US shipping, free over $75, express and international options, and free remakes if anything is wrong.',
		),
		'about'        => array(
			'About Pairloom',
			'about',
			$b(
				array(
					array( 'p', 'Pairloom started with a voice note. A grandmother\'s laugh, saved on a phone, turned into a print that plays it back. We have been making Pairs ever since: gifts with one half to hold and one half to play.' ),
					array( 'h2', 'What we believe' ),
					array( 'list', array( 'Personal beats expensive. A name, a date and a few true words do more than any price tag.', 'The digital half should outlive the app it was made in, so every file is yours to download.', 'Packaging should be paper, not plastic. Our boxes are recycled and recyclable.' ) ),
				)
			),
			'',
			'Pairloom makes personalised digital-physical gifts: keepsakes to hold paired with a digital half to play, made in small batches with plastic-free packaging.',
		),
		'terms'        => array(
			'Terms',
			'terms',
			$b(
				array(
					array( 'p', 'These sample terms are a starting point. Replace them with terms reviewed for your business and country before launch.' ),
					array( 'h2', 'Orders' ),
					array( 'p', 'Your contract with us starts when we confirm your order by email. Personalised items are made to your approved proof.' ),
					array( 'h2', 'Digital content' ),
					array( 'p', 'Digital halves are licensed for personal use by you and your recipient. Hosted pages stay online for at least ten years.' ),
				)
			),
			'',
			'Pairloom terms of sale.',
		),
	);
}

/**
 * Journal posts.
 *
 * @return array[] [title, slug, image key, excerpt, content]
 */
function pairloom_demo_posts() {
	$b = 'pairloom_blocks';
	return array(
		array(
			'What is a digital-physical gift bundle?',
			'what-is-a-digital-physical-gift-bundle',
			'kraft',
			'A gift with two halves: one you can hold and one that plays. Here is why the pairing works better than either half alone.',
			$b(
				array(
					array( 'p', 'A digital-physical gift bundle pairs a keepsake with a piece of digital content made for the same person and the same moment. A star map with a film of that sky. A storybook with the audiobook. A sound-wave print that plays the voice it shows.' ),
					array( 'h2', 'Why two halves?' ),
					array( 'p', 'Physical gifts last on a shelf but stay silent. Digital gifts move and speak, but get lost in a phone. Together, the object becomes the way back to the moment, and the digital half gives the object a voice.' ),
					array( 'h2', 'What makes a good Pair' ),
					array( 'list', array( 'Both halves are about the same moment.', 'The digital half opens without an app or an account.', 'The files can be downloaded and kept forever.', 'There is a proof before anything is made.' ) ),
				)
			),
		),
		array(
			'12 personalised gift ideas that pair a keepsake with a digital surprise',
			'personalised-gift-ideas-keepsake-digital-surprise',
			'black-box',
			'From star maps to mixtapes: twelve ideas, sorted by who they are for, with what the digital half adds to each one.',
			$b(
				array(
					array( 'p', 'Stuck for an idea? These twelve Pairs cover partners, parents, kids, friends and teams. Each one pairs something to keep with something to play.' ),
					array( 'h2', 'For partners' ),
					array( 'list', array( 'A star map of the night you met, with a film of the sky turning.', 'A sound-wave print of your vows that plays them back.', 'A mixtape case with a private playlist page that opens with your voice.' ) ),
					array( 'h2', 'For parents and grandparents' ),
					array( 'list', array( 'A family recipe book, with the e-book on every phone.', 'A first-year album with a slideshow film for relatives far away.', 'Twelve letters to open one a month, with audio readings.' ) ),
					array( 'h2', 'For kids' ),
					array( 'list', array( 'A storybook starring them, with a narrated audiobook.', 'A STEM box with video lessons from a teacher.', 'A party box with an animated invite.' ) ),
				)
			),
		),
		array(
			'How to schedule a digital gift so it lands on the day',
			'how-to-schedule-a-digital-gift',
			'bookshelf',
			'The box can arrive early. The surprise should not. Here is how to time the digital half to the morning that matters.',
			$b(
				array(
					array( 'p', 'Parcels are unpredictable, birthdays are not. Scheduling the digital half means the moment lands exactly when it should, even if the box arrived days before.' ),
					array( 'h2', 'Step by step' ),
					array( 'list', array( 'On the product page, choose "Schedule it for them".', 'Pick the date. We send at 9am in our studio\'s time zone.', 'Add their first name and email. They get your message and the download links, never the price.', 'You can follow the status on your order page.' ) ),
					array( 'p', 'Tip: if the gift is a surprise, ask a friend for their email rather than the recipient\'s partner. Nobody likes a spoiler.' ),
				)
			),
		),
	);
}

/**
 * Build block markup from simple rows.
 *
 * @param array $rows [type, content].
 * @return string
 */
function pairloom_blocks( $rows ) {
	$out = '';
	foreach ( $rows as $row ) {
		list( $type, $content ) = $row;
		switch ( $type ) {
			case 'h2':
				$out .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( $content ) . "</h2>\n<!-- /wp:heading -->\n\n";
				break;
			case 'list':
				$out .= "<!-- wp:list -->\n<ul class=\"wp-block-list\">";
				foreach ( $content as $li ) {
					$out .= "<!-- wp:list-item -->\n<li>" . esc_html( $li ) . "</li>\n<!-- /wp:list-item -->";
				}
				$out .= "</ul>\n<!-- /wp:list -->\n\n";
				break;
			case 'shortcode':
				$out .= "<!-- wp:shortcode -->\n" . $content . "\n<!-- /wp:shortcode -->\n\n";
				break;
			default:
				$out .= "<!-- wp:paragraph -->\n<p>" . esc_html( $content ) . "</p>\n<!-- /wp:paragraph -->\n\n";
		}
	}
	return $out;
}
