<?php
/**
 * Tools → Quillbyte setup: one-click demo store (idempotent) and sample-review removal.
 *
 * @package QuillbyteCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin page.
 */
add_action(
	'admin_menu',
	function () {
		add_management_page( __( 'Quillbyte setup', 'quillbyte-core' ), __( 'Quillbyte setup', 'quillbyte-core' ), 'manage_options', 'quillbyte-setup', 'quillbyte_core_setup_page' );
	}
);

/**
 * Render the setup page.
 */
function quillbyte_core_setup_page() {
	$done    = get_option( 'quillbyte_core_setup_done' );
	$samples = quillbyte_core_sample_review_ids();
	$msg     = isset( $_GET['qb_msg'] ) ? sanitize_key( wp_unslash( $_GET['qb_msg'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Quillbyte setup', 'quillbyte-core' ); ?></h1>
		<?php if ( 'setup' === $msg ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Done. Your demo store is ready: visit the site to have a look.', 'quillbyte-core' ); ?></p></div>
		<?php elseif ( 'reviews' === $msg ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Sample reviews removed.', 'quillbyte-core' ); ?></p></div>
		<?php elseif ( 'nowc' === $msg ) : ?>
			<div class="notice notice-error"><p><?php esc_html_e( 'Install and activate WooCommerce first, then run setup again.', 'quillbyte-core' ); ?></p></div>
		<?php endif; ?>

		<div class="card" style="max-width:760px">
			<h2><?php esc_html_e( 'Create the demo store', 'quillbyte-core' ); ?></h2>
			<p><?php esc_html_e( 'Creates 6 categories, 7 occasions and 20 personalised bundles (each with sample digital files); the Design Studio, pricing, reviews, compare, order status and promise pages; a static home page; 3 journal posts; menus; flat-rate and free shipping; the FIRSTNOTE welcome coupon; and sample reviews. Existing items with the same slug or SKU are left alone, so it is safe to run again.', 'quillbyte-core' ); ?></p>
			<p><?php esc_html_e( 'The sample files (a PDF, a short audio chime and a phone wallpaper) stand in for your real downloads. Replace them on each product under General → Downloadable files.', 'quillbyte-core' ); ?></p>
			<?php if ( $done ) : ?>
				<?php /* translators: %s: date */ ?>
				<p><em><?php echo esc_html( sprintf( __( 'Last run: %s', 'quillbyte-core' ), wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $done ) ) ); ?></em></p>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="quillbyte_setup">
				<?php wp_nonce_field( 'quillbyte_setup' ); ?>
				<p><label><input type="checkbox" name="with_reviews" value="1" checked> <?php esc_html_e( 'Add sample reviews (for previewing the design only)', 'quillbyte-core' ); ?></label></p>
				<?php submit_button( __( 'Run setup', 'quillbyte-core' ), 'primary', 'submit', false ); ?>
			</form>
		</div>

		<div class="card" style="max-width:760px">
			<h2><?php esc_html_e( 'Remove sample reviews', 'quillbyte-core' ); ?></h2>
			<?php /* translators: %d: count */ ?>
			<p><?php echo esc_html( sprintf( _n( '%d sample review is live.', '%d sample reviews are live.', count( $samples ), 'quillbyte-core' ), count( $samples ) ) ); ?> <strong><?php esc_html_e( 'Remove them before launch: publishing invented reviews misleads customers and breaks consumer-protection rules in many countries.', 'quillbyte-core' ); ?></strong></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="quillbyte_remove_samples">
				<?php wp_nonce_field( 'quillbyte_remove_samples' ); ?>
				<?php submit_button( __( 'Remove sample reviews', 'quillbyte-core' ), 'secondary', 'submit', false, $samples ? array() : array( 'disabled' => 'disabled' ) ); ?>
			</form>
		</div>
	</div>
	<?php
}

/**
 * Admin notice nudging towards setup / sample-review removal.
 */
add_action(
	'admin_notices',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ( isset( $_GET['page'] ) && 'quillbyte-setup' === $_GET['page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		$url = admin_url( 'tools.php?page=quillbyte-setup' );
		if ( ! get_option( 'quillbyte_core_setup_done' ) ) {
			echo '<div class="notice notice-info"><p>' . esc_html__( 'Quillbyte Core is active.', 'quillbyte-core' ) . ' <a href="' . esc_url( $url ) . '">' . esc_html__( 'Run the one-click demo setup', 'quillbyte-core' ) . '</a></p></div>';
		} elseif ( quillbyte_core_sample_review_ids() ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'Your store still shows Quillbyte sample reviews.', 'quillbyte-core' ) . ' <a href="' . esc_url( $url ) . '">' . esc_html__( 'Remove them before launch', 'quillbyte-core' ) . '</a></p></div>';
		}
	}
);

/**
 * IDs of sample reviews.
 *
 * @return int[]
 */
function quillbyte_core_sample_review_ids() {
	return get_comments(
		array(
			'fields'     => 'ids',
			'status'     => 'all',
			'meta_key'   => '_qb_sample', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value' => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
}

/**
 * Handle "Run setup".
 */
function quillbyte_core_handle_setup() {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'quillbyte_setup' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'quillbyte-core' ) );
	}
	if ( ! quillbyte_core_has_wc() ) {
		wp_safe_redirect( admin_url( 'tools.php?page=quillbyte-setup&qb_msg=nowc' ) );
		exit;
	}
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 180 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
	quillbyte_core_run_setup( ! empty( $_POST['with_reviews'] ) );
	wp_safe_redirect( admin_url( 'tools.php?page=quillbyte-setup&qb_msg=setup' ) );
	exit;
}
add_action( 'admin_post_quillbyte_setup', 'quillbyte_core_handle_setup' );

/**
 * Handle "Remove sample reviews".
 */
function quillbyte_core_handle_remove_samples() {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'quillbyte_remove_samples' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'quillbyte-core' ) );
	}
	$products = array();
	foreach ( quillbyte_core_sample_review_ids() as $cid ) {
		$c = get_comment( $cid );
		if ( $c ) {
			$products[] = (int) $c->comment_post_ID;
		}
		wp_delete_comment( $cid, true );
	}
	foreach ( array_unique( $products ) as $pid ) {
		if ( class_exists( 'WC_Comments' ) ) {
			WC_Comments::clear_transients( $pid );
		}
	}
	quillbyte_core_flush_rating_counts();
	wp_safe_redirect( admin_url( 'tools.php?page=quillbyte-setup&qb_msg=reviews' ) );
	exit;
}
add_action( 'admin_post_quillbyte_remove_samples', 'quillbyte_core_handle_remove_samples' );

/* ---------------------------------------------------------------------------
 * Demo data
 * ------------------------------------------------------------------------- */

/**
 * Categories: slug => [name, description].
 *
 * @return array
 */
function quillbyte_core_demo_categories() {
	return array(
		'prints-posters'     => array( __( 'Prints & posters', 'quillbyte-core' ), __( 'Personalised prints with a digital twin: soundwave prints of a voice message, star maps of a night that mattered and portraits, each linked to something you can play.', 'quillbyte-core' ) ),
		'books-journals'     => array( __( 'Books & journals', 'quillbyte-core' ), __( 'Personalised storybooks, guest books and memory journals that come with an audiobook, a video guestbook or a private digital album.', 'quillbyte-core' ) ),
		'engraved-keepsakes' => array( __( 'Engraved keepsakes', 'quillbyte-core' ), __( 'Engraved wooden boxes, pens and brass keyrings with a hidden tap tag or QR code that opens a recorded message or story page.', 'quillbyte-core' ) ),
		'cards-stationery'   => array( __( 'Cards & stationery', 'quillbyte-core' ), __( 'Letterpress cards, notecards and letter sets that pair a printed card with an animated version and a recorded message.', 'quillbyte-core' ) ),
		'home-textiles'      => array( __( 'Home & textiles', 'quillbyte-core' ), __( 'Embroidered blankets, photo cushions and engraved recipe boxes, each with a lullaby, slideshow or family recipe book to keep on your phone.', 'quillbyte-core' ) ),
		'digital-only'       => array( __( 'Digital-only gifts', 'quillbyte-core' ), __( 'Personalised digital gifts delivered by email: voice keepsakes, animated star maps, printable storybooks and group video tributes. Send now or schedule for the day.', 'quillbyte-core' ) ),
	);
}

/**
 * Products.
 *
 * Keys: name, slug, sku, cat, occ, price, sale, format, hold, play, files, days, ask (n = name, d = date,
 * m = message), max, style_label, styles, proof, studio, badge, featured, sales, short, features, materials.
 *
 * @return array
 */
function quillbyte_core_demo_products() {
	$all = array_keys( quillbyte_core_occasion_terms() );
	return array(
		// Prints & posters.
		array( 'name' => 'Voice Message Soundwave Print', 'slug' => 'voice-message-soundwave-print', 'sku' => 'QB-PR-001', 'cat' => 'prints-posters', 'occ' => array( 'wedding', 'anniversary', 'remembrance', 'birthday' ), 'price' => 64, 'format' => 'keepsake', 'hold' => 'A3 soundwave print of your recording, in an oak frame', 'play' => 'Your voice message (up to 60 seconds), played from a QR code on the print', 'files' => "MP3 audio\nPhone wallpaper\nPrint-at-home PDF", 'days' => 3, 'ask' => 'ndm', 'max' => 80, 'style_label' => 'Frame', 'styles' => "Natural oak\nBlack ash\nUnframed", 'proof' => true, 'studio' => 'Larkspur Print Co.', 'badge' => 'Best seller', 'featured' => true, 'sales' => 920,
			'short' => 'Record a message on your phone and we turn its soundwave into a print. Scan the code in the corner and the frame speaks in your voice.',
			'features' => "Record in our studio page or upload a voice note\nWe clean up background noise for free\nQR code printed small and neat, bottom right",
			'materials' => "Giclée print on 310 gsm cotton rag paper\nFSC oak or ash frame with UV-filtering glazing\n29.7 × 42 cm (A3)" ),
		array( 'name' => 'Night Sky Star Map & Animated Sky', 'slug' => 'night-sky-star-map-bundle', 'sku' => 'QB-PR-002', 'cat' => 'prints-posters', 'occ' => array( 'anniversary', 'wedding', 'birthday', 'new-baby' ), 'price' => 58, 'format' => 'keepsake', 'hold' => 'A3 star map of the sky on your date, in an oak frame', 'play' => 'A 30-second animated sky where the stars turn into their names', 'files' => "MP4 video\nPhone wallpaper\nPrint-at-home PDF", 'days' => 3, 'ask' => 'ndm', 'max' => 90, 'style_label' => 'Colour', 'styles' => "Midnight ink\nDusk violet\nPaper white", 'proof' => true, 'studio' => 'Larkspur Print Co.', 'badge' => 'Gift favourite', 'featured' => true, 'sales' => 640,
			'short' => 'The stars exactly as they were on the night you choose, printed in fine line, with an animated version made to share.',
			'features' => "Add the place in your message, for example Lisbon, 11pm\nConstellation names optional\nThe animation ends on your message",
			'materials' => "Giclée print on 310 gsm cotton rag paper\nFSC oak frame\n29.7 × 42 cm (A3)" ),
		array( 'name' => 'Illustrated Pet Portrait & Wallpapers', 'slug' => 'illustrated-pet-portrait', 'sku' => 'QB-PR-003', 'cat' => 'prints-posters', 'occ' => array( 'just-because', 'birthday', 'remembrance' ), 'price' => 48, 'format' => 'keepsake', 'hold' => 'Hand-drawn pet portrait, A4 print', 'play' => 'Matching phone and desktop wallpapers, plus a 5-second animated wag', 'files' => "Phone wallpaper\nDesktop wallpaper\nAnimated GIF", 'days' => 5, 'ask' => 'n', 'style_label' => 'Background', 'styles' => "Peach\nMint\nLilac", 'proof' => true, 'studio' => 'Moth & Ink Illustration', 'featured' => true, 'sales' => 410,
			'short' => 'Send a photo after checkout and an illustrator draws your pet by hand. You approve the sketch before it is printed.',
			'features' => "Drawn from your photo, not a filter\nSketch proof before colour\nPet's name lettered by hand",
			'materials' => "Giclée print on 240 gsm matte art paper\n21 × 29.7 cm (A4), frame not included" ),
		array( 'name' => 'Hometown Map Print & Audio Story', 'slug' => 'hometown-map-print-audio-story', 'sku' => 'QB-PR-004', 'cat' => 'prints-posters', 'occ' => array( 'anniversary', 'graduation', 'just-because' ), 'price' => 52, 'format' => 'keepsake', 'hold' => 'A2 map print of a place that matters, with up to 5 marked spots', 'play' => 'A spoken tour of the marked places, told by you or by our narrator', 'files' => "MP3 audio\nPrint-at-home PDF", 'days' => 3, 'ask' => 'nm', 'max' => 200, 'proof' => true, 'studio' => 'Larkspur Print Co.', 'sales' => 180,
			'short' => 'Mark where you met, the first flat and the café you still go to. Each spot has a short story to listen to.',
			'features' => "Up to 5 marked spots, listed in your message\nRecord the stories yourself or send them as text\nOpenStreetMap data, redrawn in our house style",
			'materials' => "Giclée print on 240 gsm matte art paper\n42 × 59.4 cm (A2), frame not included" ),
		// Books & journals.
		array( 'name' => 'Name Storybook & Narrated Audiobook', 'slug' => 'name-storybook-audiobook', 'sku' => 'QB-BK-001', 'cat' => 'books-journals', 'occ' => array( 'new-baby', 'birthday' ), 'price' => 39, 'format' => 'keepsake', 'hold' => '32-page hardback starring your child', 'play' => 'Narrated audiobook of their story and a read-along video', 'files' => "MP3 audiobook\nRead-along video\nPDF copy", 'days' => 4, 'ask' => 'nm', 'max' => 240, 'style_label' => 'Guide character', 'styles' => "Fox\nBear\nOwl", 'proof' => true, 'studio' => 'Bramble Bindery', 'badge' => 'Gift favourite', 'featured' => true, 'sales' => 780,
			'short' => 'A picture book where their name is part of the adventure, plus an audiobook for car journeys and bedtimes away from home.',
			'features' => "Name woven into the story and illustrations\nYour dedication printed on the first page\nAudiobook narrated by a professional reader",
			'materials' => "Hardback, 32 pages, 21 × 21 cm\nFSC paper, vegetable-based inks" ),
		array( 'name' => "Baby's First Year Journal & Digital Album", 'slug' => 'baby-first-year-journal', 'sku' => 'QB-BK-002', 'cat' => 'books-journals', 'occ' => array( 'new-baby' ), 'price' => 46, 'format' => 'keepsake', 'hold' => 'Linen-bound memory journal with their name in foil', 'play' => 'A private digital album with 12 monthly prompts and a year-end film', 'files' => "Digital album access\nYear-end film\nPrintable milestone cards (PDF)", 'days' => 4, 'ask' => 'nd', 'style_label' => 'Cover', 'styles' => "Oat linen\nSage linen\nDusk linen", 'proof' => false, 'studio' => 'Bramble Bindery', 'sales' => 350,
			'short' => 'Write the first year by hand and keep the videos in one private album. At the end, we cut the clips into a short film.',
			'features' => "Name and birth date in gold foil\nMonthly email prompts so nothing slips\nAlbum shared with family by invite",
			'materials' => "Linen cover, 120 pages of 120 gsm paper\n18 × 24 cm, lay-flat binding" ),
		array( 'name' => 'Wedding Guest Book & Video Guestbook', 'slug' => 'wedding-guest-book-video', 'sku' => 'QB-BK-003', 'cat' => 'books-journals', 'occ' => array( 'wedding' ), 'price' => 89, 'format' => 'heirloom', 'hold' => 'Cloth-bound guest book with your names and date', 'play' => 'Guests record video messages from a QR code; we cut them into one film', 'files' => "Edited film (MP4)\nAll original clips\nGuest message transcript (PDF)", 'days' => 5, 'ask' => 'nd', 'style_label' => 'Cover', 'styles' => "Ivory\nCharcoal\nForest", 'proof' => true, 'studio' => 'Bramble Bindery', 'featured' => true, 'sales' => 260,
			'short' => 'A guest book for the signatures and a video guestbook for the voices. Guests scan the card on the table and record from their phone.',
			'features' => "Table card with QR code included\nNo app for guests to install\nFilm delivered 2 weeks after the wedding",
			'materials' => "Cloth cover with foil names\n80 pages, 160 gsm, 25 × 20 cm\nGift box" ),
		// Engraved keepsakes.
		array( 'name' => 'Engraved Oak Memory Box with Tap-to-Play Tag', 'slug' => 'engraved-oak-memory-box', 'sku' => 'QB-EN-001', 'cat' => 'engraved-keepsakes', 'occ' => array( 'remembrance', 'wedding', 'new-baby', 'anniversary' ), 'price' => 120, 'format' => 'heirloom', 'hold' => 'Engraved solid oak box, 20 × 15 cm', 'play' => 'A story page of photos, voice and video, opened by tapping a phone on the lid', 'files' => "Story page access\nAll media as a ZIP\nPrintable index card (PDF)", 'days' => 6, 'ask' => 'ndm', 'max' => 60, 'proof' => true, 'studio' => 'Holloway Woodshop', 'badge' => 'Heirloom', 'featured' => true, 'sales' => 210,
			'short' => 'A box for the things you can hold, and a hidden tag for the things you cannot. Tap a phone on the lid to open the story page.',
			'features' => "NFC tag set under the lid, no battery\nStory page holds up to 50 photos and 10 minutes of audio or video\nHosted for at least 10 years",
			'materials' => "Solid FSC oak, oiled finish\nLaser engraving\n20 × 15 × 9 cm, felt-lined" ),
		array( 'name' => 'Engraved Fountain Pen & Recorded Letter', 'slug' => 'engraved-fountain-pen-recorded-letter', 'sku' => 'QB-EN-002', 'cat' => 'engraved-keepsakes', 'occ' => array( 'graduation', 'birthday', 'just-because' ), 'price' => 72, 'format' => 'keepsake', 'hold' => 'Engraved fountain pen in a gift tube', 'play' => 'A recorded letter (up to 3 minutes) opened from the gift card', 'files' => "MP3 audio\nLetter transcript (PDF)", 'days' => 2, 'ask' => 'nm', 'max' => 30, 'style_label' => 'Barrel', 'styles' => "Graphite\nOcean blue\nBurgundy", 'proof' => false, 'studio' => 'Holloway Woodshop', 'sales' => 300,
			'short' => 'A good pen with their name on the barrel and your voice in the box, for the graduate, the new job or the one who still writes letters.',
			'features' => "Name or short line engraved on the barrel\nConverter and 6 ink cartridges included\nLetter recorded on your phone or in a voice session",
			'materials' => "Brass barrel, steel medium nib\nRecycled card gift tube" ),
		array( 'name' => 'Engraved Brass Keyring & Voice Note', 'slug' => 'engraved-brass-keyring-voice-note', 'sku' => 'QB-EN-003', 'cat' => 'engraved-keepsakes', 'occ' => array( 'just-because', 'birthday', 'anniversary' ), 'price' => 24, 'format' => 'keepsake', 'hold' => 'Solid brass keyring, engraved on both sides', 'play' => 'A 10-second voice note that plays from a tap tag in the fob', 'files' => "MP3 audio", 'days' => 2, 'ask' => 'n', 'proof' => false, 'studio' => 'Holloway Woodshop', 'badge' => 'Under 25', 'sales' => 520,
			'short' => 'Small enough for every day, personal enough to keep for years. Tap a phone on it to hear ten seconds of you.',
			'features' => "Name on the front, a date or word on the back\nTap tag sealed in resin\nPatinas with use",
			'materials' => "Solid brass, 4 × 2.5 cm\nSteel split ring" ),
		// Cards & stationery.
		array( 'name' => 'Letterpress Birthday Card & Animated Card', 'slug' => 'letterpress-birthday-card-animated', 'sku' => 'QB-CD-001', 'cat' => 'cards-stationery', 'occ' => array( 'birthday' ), 'price' => 14, 'format' => 'keepsake', 'hold' => 'Letterpress card in a cotton envelope', 'play' => 'An animated card with their name and your recorded message', 'files' => "Animated card link\nMP4 copy", 'days' => 2, 'ask' => 'nm', 'max' => 160, 'style_label' => 'Design', 'styles' => "Confetti\nGarden\nRocket", 'proof' => false, 'studio' => 'Larkspur Print Co.', 'badge' => 'New', 'featured' => true, 'sales' => 690,
			'short' => 'A real card for the mantelpiece and an animated one for their phone, both with their name on.',
			'features' => "Printed on a 1960s Heidelberg press\nAnimated card opens in any browser\nSchedule the animated card for the morning of their birthday",
			'materials' => "600 gsm cotton card, 12.5 × 17.5 cm\nRecycled cotton envelope" ),
		array( 'name' => 'Personalised Thank-You Notecards & E-cards', 'slug' => 'thank-you-notecards-ecards', 'sku' => 'QB-CD-002', 'cat' => 'cards-stationery', 'occ' => array( 'wedding', 'just-because', 'new-baby' ), 'price' => 28, 'format' => 'keepsake', 'hold' => '10 personalised notecards with envelopes', 'play' => 'Matching e-cards to send by link to the people you cannot post to', 'files' => "E-card link\nPrintable extra cards (PDF)", 'days' => 2, 'ask' => 'n', 'style_label' => 'Ink colour', 'styles' => "Midnight\nForest\nRose", 'proof' => true, 'studio' => 'Larkspur Print Co.', 'sales' => 240,
			'short' => 'Thank-you cards with your names at the top, and the same design as an e-card for far-away friends.',
			'features' => "Names letterpressed at the top\nE-card version personalised for each person\nExtra cards printable at home",
			'materials' => "10 cards, 350 gsm recycled card\nRecycled kraft envelopes" ),
		array( 'name' => 'Graduation Letter Set & Message Wall', 'slug' => 'graduation-letter-set-message-wall', 'sku' => 'QB-CD-003', 'cat' => 'cards-stationery', 'occ' => array( 'graduation' ), 'price' => 49, 'format' => 'keepsake', 'hold' => 'Printed letters from family and friends in a keepsake folder', 'play' => 'A message wall of videos and notes from everyone who cheered them on', 'files' => "Message wall link\nAll videos (MP4)\nLetters (PDF)", 'days' => 3, 'ask' => 'nd', 'proof' => true, 'studio' => 'Larkspur Print Co.', 'sales' => 150,
			'short' => 'Collect letters and short videos from everyone who helped them get there. We print the letters and build the wall.',
			'features' => "One link to share with family and friends\nUp to 40 letters printed\nGentle reminders sent to anyone who has not added theirs",
			'materials' => "Letters printed on 120 gsm cream paper\nCloth-covered folder with foil name" ),
		// Home & textiles.
		array( 'name' => 'Embroidered Baby Blanket & Lullaby Recording', 'slug' => 'embroidered-baby-blanket-lullaby', 'sku' => 'QB-HM-001', 'cat' => 'home-textiles', 'occ' => array( 'new-baby' ), 'price' => 59, 'format' => 'keepsake', 'hold' => 'Embroidered organic cotton blanket, 80 × 100 cm', 'play' => 'A lullaby or story recorded in your voice, on a page with a sleep timer', 'files' => "MP3 audio\nSleep-timer page link", 'days' => 4, 'ask' => 'nd', 'style_label' => 'Colour', 'styles' => "Oat\nSage\nBlush", 'proof' => true, 'studio' => 'Wren Stitch Studio', 'featured' => true, 'sales' => 430,
			'short' => 'A soft cellular blanket with their name and birth date stitched in the corner, and your voice to fall asleep to.',
			'features' => "Name and date embroidered by machine, finished by hand\nRecord at home or in a voice session\nSleep-timer page fades the audio out",
			'materials' => "Organic cotton cellular weave\n80 × 100 cm, machine washable at 40°C" ),
		array( 'name' => 'Photo Cushion & Memory Slideshow', 'slug' => 'photo-cushion-memory-slideshow', 'sku' => 'QB-HM-002', 'cat' => 'home-textiles', 'occ' => array( 'remembrance', 'anniversary', 'just-because' ), 'price' => 54, 'format' => 'keepsake', 'hold' => 'Linen-look cushion printed with your favourite photo', 'play' => 'A slideshow of up to 30 photos, set to a song you choose', 'files' => "Slideshow (MP4)\nPhoto book PDF", 'days' => 3, 'ask' => 'm', 'max' => 60, 'proof' => true, 'studio' => 'Wren Stitch Studio', 'sales' => 280,
			'short' => 'One photo to hold on the sofa, thirty to watch together. Upload them after checkout.',
			'features' => "Short caption printed under the photo\nWe colour-correct every photo\nSlideshow music from our licensed library or your own track",
			'materials' => "Recycled polyester linen-look cover\n45 × 45 cm with feather-free insert" ),
		array( 'name' => 'Engraved Recipe Box & Family Recipe eBook', 'slug' => 'engraved-recipe-box-ebook', 'sku' => 'QB-HM-003', 'cat' => 'home-textiles', 'occ' => array( 'wedding', 'just-because' ), 'price' => 68, 'format' => 'heirloom', 'hold' => 'Engraved recipe box with 20 printed recipe cards', 'play' => 'A family recipe eBook and printable cards to add more', 'files' => "Recipe eBook (PDF)\nPrintable blank cards (PDF)", 'days' => 5, 'ask' => 'nm', 'max' => 40, 'proof' => true, 'studio' => 'Holloway Woodshop', 'sales' => 160,
			'short' => 'Send us up to 20 family recipes, handwritten photos welcome. We print them as cards and an eBook everyone can keep.',
			'features' => "Family name engraved on the lid\nHandwriting kept where we can\nAdd more recipes to the eBook later",
			'materials' => "Solid FSC beech box, 18 × 12 × 11 cm\n20 cards, 350 gsm recycled card" ),
		// Digital only.
		array( 'name' => 'Digital Voice Keepsake', 'slug' => 'digital-voice-keepsake', 'sku' => 'QB-DG-001', 'cat' => 'digital-only', 'occ' => $all, 'price' => 12, 'format' => 'digital', 'virtual' => true, 'hold' => '', 'play' => 'A playable keepsake page with your message, a soundwave wallpaper and an MP3', 'files' => "MP3 audio\nPhone wallpaper\nKeepsake page link", 'days' => 0, 'ask' => 'nm', 'max' => 120, 'proof' => false, 'badge' => 'Instant', 'sales' => 860,
			'short' => 'The fastest way to say it properly. Record a message, add their name and send it today or on the day.',
			'features' => "Schedule it for 9am on their birthday\nWorks on any phone, no app\nUpgrade to a framed print later",
			'materials' => "Digital delivery by email" ),
		array( 'name' => 'Digital Animated Star Map', 'slug' => 'digital-animated-star-map', 'sku' => 'QB-DG-002', 'cat' => 'digital-only', 'occ' => array( 'anniversary', 'wedding', 'birthday' ), 'price' => 19, 'format' => 'digital', 'virtual' => true, 'hold' => '', 'play' => 'Animated night-sky video and a print-at-home PDF of the star map', 'files' => "MP4 video\nPrint-at-home PDF\nPhone wallpaper", 'days' => 0, 'ask' => 'ndm', 'max' => 90, 'style_label' => 'Colour', 'styles' => "Midnight ink\nDusk violet\nPaper white", 'proof' => false, 'sales' => 330,
			'short' => 'The sky on your date, animated and ready to share, with a high-resolution file to print wherever you like.',
			'features' => "Print-ready up to A2\nSchedule it for the anniversary morning",
			'materials' => "Digital delivery by email" ),
		array( 'name' => 'Printable Name Storybook & Audio', 'slug' => 'printable-name-storybook', 'sku' => 'QB-DG-003', 'cat' => 'digital-only', 'occ' => array( 'new-baby', 'birthday' ), 'price' => 18, 'format' => 'digital', 'virtual' => true, 'hold' => '', 'play' => 'A personalised PDF storybook and the narrated audio version', 'files' => "PDF storybook\nMP3 audiobook", 'days' => 0, 'ask' => 'n', 'style_label' => 'Guide character', 'styles' => "Fox\nBear\nOwl", 'proof' => false, 'sales' => 290,
			'short' => 'The same story as our hardback, as a PDF to read on a tablet or print at home.',
			'features' => "Read on any device\nUpgrade to the hardback within 30 days and we deduct the price",
			'materials' => "Digital delivery by email" ),
		array( 'name' => 'Group Video Tribute', 'slug' => 'group-video-tribute', 'sku' => 'QB-DG-004', 'cat' => 'digital-only', 'occ' => array( 'wedding', 'graduation', 'remembrance', 'birthday' ), 'price' => 45, 'format' => 'digital', 'virtual' => true, 'hold' => '', 'play' => 'Friends record messages from one link; we edit them into a single film', 'files' => "Edited film (MP4)\nAll original clips", 'days' => 0, 'ask' => 'nd', 'proof' => true, 'badge' => 'Group gift', 'sales' => 200,
			'short' => 'One link for everyone, one film for them. We chase the stragglers and edit it together with titles and music.',
			'features' => "Up to 60 contributors\nPreview before we send it\nDeliver on the day, at 9am",
			'materials' => "Digital delivery by email" ),
	);
}

/**
 * Sample reviews (clearly flagged; removable in one click).
 *
 * @return array [author, rating, text]
 */
function quillbyte_core_demo_reviews() {
	return array(
		array( 'Hannah W.', 5, 'My nan scanned the code on the frame and heard my grandad singing. She played it four times. I did not expect to cry at a picture frame.' ),
		array( 'Marcus D.', 5, 'The proof caught a spelling mistake I had made in my own surname. Fixed in a day, print arrived the week after.' ),
		array( 'Aiko S.', 4, 'Beautiful paper and the animation is lovely. One star off because I wish there was a larger frame option.' ),
		array( 'Priya K.', 5, 'Scheduled the digital half for 9am on her birthday while the print was still in the post. She got both and loved the surprise twice.' ),
		array( 'Tom E.', 4, 'Good quality and the studio replied quickly. Shipping took a day longer than the estimate, but the tracking was clear.' ),
		array( 'Leila M.', 5, 'Booked the free design call because I could not decide between two bundles. Twenty minutes, no pressure, and she was right.' ),
		array( 'Sam R.', 3, 'The keepsake is lovely, but recording the voice note took me a few tries. The voice session would have been worth it.' ),
		array( 'Ines G.', 5, 'Our whole family added videos to the message wall. My son watched it on graduation night and called every single person.' ),
	);
}

/**
 * Write the sample digital files once and return their URLs.
 *
 * @return array kind => [label, url]
 */
function quillbyte_core_sample_files() {
	$up   = wp_upload_dir();
	$dir  = trailingslashit( $up['basedir'] ) . 'woocommerce_uploads/quillbyte-samples';
	$url  = trailingslashit( $up['baseurl'] ) . 'woocommerce_uploads/quillbyte-samples';
	$out  = array();
	wp_mkdir_p( $dir );

	// PDF printable.
	$pdf = $dir . '/quillbyte-sample-printable.pdf';
	if ( ! file_exists( $pdf ) ) {
		file_put_contents( $pdf, quillbyte_core_sample_pdf() ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	$out['pdf'] = array( __( 'Sample printable (PDF)', 'quillbyte-core' ), $url . '/quillbyte-sample-printable.pdf' );

	// Audio chime.
	$wav = $dir . '/quillbyte-sample-voice.wav';
	if ( ! file_exists( $wav ) ) {
		file_put_contents( $wav, quillbyte_core_sample_wav() ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	$out['audio'] = array( __( 'Sample audio (WAV)', 'quillbyte-core' ), $url . '/quillbyte-sample-voice.wav' );

	// Wallpaper.
	$png = $dir . '/quillbyte-sample-wallpaper.png';
	if ( ! file_exists( $png ) && function_exists( 'imagecreatetruecolor' ) ) {
		quillbyte_core_sample_png( $png );
	}
	if ( file_exists( $png ) ) {
		$out['wallpaper'] = array( __( 'Sample phone wallpaper (PNG)', 'quillbyte-core' ), $url . '/quillbyte-sample-wallpaper.png' );
	}

	// Make sure WooCommerce allows downloads from this folder (approved download directories, WC 6.4+).
	if ( function_exists( 'wc_get_container' ) && class_exists( '\Automattic\WooCommerce\Internal\ProductDownloads\ApprovedDirectories\Register' ) ) {
		try {
			$register = wc_get_container()->get( \Automattic\WooCommerce\Internal\ProductDownloads\ApprovedDirectories\Register::class );
			if ( ! $register->is_valid_path( $url . '/quillbyte-sample-printable.pdf' ) ) {
				$register->add_approved_directory( $url . '/' );
			}
		} catch ( Throwable $e ) { // phpcs:ignore Generic.CodeAnalysis.EmptyStatement
			// Approved directories are optional; products are saved without downloads if a file is refused.
		}
	}
	return $out;
}

/**
 * A one-page PDF placeholder.
 *
 * @return string
 */
function quillbyte_core_sample_pdf() {
	$lines  = array(
		array( 28, 'Quillbyte' ),
		array( 14, 'Sample printable' ),
		array( 11, 'This file stands in for the personalised printable your customer receives.' ),
		array( 11, 'Replace it on the product under General > Downloadable files.' ),
	);
	$stream = "0.153 0.145 0.329 rg\nBT\n";
	$y      = 760;
	foreach ( $lines as $l ) {
		$stream .= '/F1 ' . $l[0] . ' Tf 1 0 0 1 72 ' . $y . ' Tm (' . str_replace( array( '\\', '(', ')' ), array( '\\\\', '\\(', '\\)' ), $l[1] ) . ") Tj\n";
		$y      -= $l[0] + 16;
	}
	$stream .= "ET\n0.941 0.706 0.235 rg 72 600 225 8 re f\n0.486 0.545 1 rg 297 600 225 8 re f\n";
	$objs    = array(
		'<< /Type /Catalog /Pages 2 0 R >>',
		'<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
		'<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
		'<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
		'<< /Length ' . strlen( $stream ) . " >>\nstream\n" . $stream . 'endstream',
	);
	$pdf     = "%PDF-1.4\n";
	$offsets = array();
	foreach ( $objs as $i => $o ) {
		$offsets[] = strlen( $pdf );
		$pdf      .= ( $i + 1 ) . " 0 obj\n" . $o . "\nendobj\n";
	}
	$xref = strlen( $pdf );
	$pdf .= 'xref' . "\n0 " . ( count( $objs ) + 1 ) . "\n0000000000 65535 f \n";
	foreach ( $offsets as $off ) {
		$pdf .= sprintf( "%010d 00000 n \n", $off );
	}
	$pdf .= 'trailer << /Size ' . ( count( $objs ) + 1 ) . " /Root 1 0 R >>\nstartxref\n" . $xref . "\n%%EOF\n";
	return $pdf;
}

/**
 * A two-note chime as a 16-bit mono WAV (about 1.5 seconds).
 *
 * @return string
 */
function quillbyte_core_sample_wav() {
	$rate    = 16000;
	$samples = '';
	$notes   = array( array( 659.25, 0.0 ), array( 987.77, 0.35 ) );
	$total   = (int) ( $rate * 1.6 );
	for ( $n = 0; $n < $total; $n++ ) {
		$t = $n / $rate;
		$v = 0.0;
		foreach ( $notes as $note ) {
			if ( $t >= $note[1] ) {
				$dt = $t - $note[1];
				$v += sin( 2 * M_PI * $note[0] * $dt ) * exp( -3.2 * $dt ) * 0.35;
			}
		}
		$samples .= pack( 'v', (int) round( max( -1, min( 1, $v ) ) * 32767 ) & 0xFFFF );
	}
	$len = strlen( $samples );
	return 'RIFF' . pack( 'V', 36 + $len ) . 'WAVEfmt ' . pack( 'VvvVVvv', 16, 1, 1, $rate, $rate * 2, 2, 16 ) . 'data' . pack( 'V', $len ) . $samples;
}

/**
 * A two-tone phone wallpaper (1080 × 1920) in the brand colours.
 *
 * @param string $path File path.
 */
function quillbyte_core_sample_png( $path ) {
	$w   = 1080;
	$h   = 1920;
	$img = imagecreatetruecolor( $w, $h );
	$ink = imagecolorallocate( $img, 39, 37, 84 );
	imagefilledrectangle( $img, 0, 0, $w, $h, $ink );
	$foil   = imagecolorallocate( $img, 240, 180, 60 );
	$screen = imagecolorallocate( $img, 124, 139, 255 );
	$paper  = imagecolorallocate( $img, 241, 239, 246 );
	imagefilledrectangle( $img, 140, 560, 540, 1360, $foil );
	imagefilledrectangle( $img, 540, 560, 940, 1360, $screen );
	// Soundwave bars across the seam.
	for ( $i = 0; $i < 24; $i++ ) {
		$x  = 200 + $i * 29;
		$bh = (int) ( 60 + 220 * abs( sin( $i * 0.7 ) ) );
		imagefilledrectangle( $img, $x, 960 - intdiv( $bh, 2 ), $x + 14, 960 + intdiv( $bh, 2 ), $paper );
	}
	imagepng( $img, $path );
	imagedestroy( $img );
}

/**
 * Run the full setup.
 *
 * @param bool $with_reviews Add sample reviews.
 */
function quillbyte_core_run_setup( $with_reviews = true ) {
	quillbyte_core_register_taxonomy();

	// Digital delivery settings: grant access on payment, no login needed for gift recipients.
	update_option( 'woocommerce_downloads_grant_access_after_payment', 'yes' );
	update_option( 'woocommerce_downloads_require_login', 'no' );
	update_option( 'woocommerce_downloads_add_hash_to_filename', 'yes' );

	// Categories.
	$cat_ids = array();
	foreach ( quillbyte_core_demo_categories() as $slug => $c ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term ) {
			$res              = wp_insert_term(
				$c[0],
				'product_cat',
				array(
					'slug'        => $slug,
					'description' => $c[1],
				)
			);
			$cat_ids[ $slug ] = is_wp_error( $res ) ? 0 : (int) $res['term_id'];
		} else {
			$cat_ids[ $slug ] = (int) $term->term_id;
		}
	}

	// Occasions.
	foreach ( quillbyte_core_occasion_terms() as $slug => $s ) {
		if ( ! get_term_by( 'slug', $slug, 'qb_occasion' ) ) {
			wp_insert_term(
				$s[0],
				'qb_occasion',
				array(
					'slug'        => $slug,
					'description' => $s[1],
				)
			);
		}
	}

	// Products.
	$files       = quillbyte_core_sample_files();
	$product_ids = array();
	foreach ( quillbyte_core_demo_products() as $d ) {
		$d        = wp_parse_args(
			$d,
			array(
				'sale'        => '',
				'virtual'     => false,
				'max'         => 140,
				'style_label' => '',
				'styles'      => '',
				'studio'      => '',
				'badge'       => '',
				'featured'    => false,
				'proof'       => false,
				'ask'         => '',
			)
		);
		$existing = wc_get_product_id_by_sku( $d['sku'] );
		if ( $existing ) {
			$product_ids[] = $existing;
			continue;
		}
		$p = new WC_Product_Simple();
		$p->set_name( $d['name'] );
		$p->set_slug( $d['slug'] );
		$p->set_status( 'publish' );
		$p->set_sku( $d['sku'] );
		$p->set_regular_price( (string) $d['price'] );
		if ( '' !== $d['sale'] ) {
			$p->set_sale_price( (string) $d['sale'] );
		}
		$p->set_short_description( $d['short'] );
		$p->set_description( quillbyte_core_demo_description( $d ) );
		$p->set_category_ids( ! empty( $cat_ids[ $d['cat'] ] ) ? array( $cat_ids[ $d['cat'] ] ) : array() );
		$p->set_featured( ! empty( $d['featured'] ) );
		$p->set_reviews_allowed( true );
		$p->set_virtual( (bool) $d['virtual'] );
		if ( ! $d['virtual'] ) {
			$p->set_weight( 'engraved-keepsakes' === $d['cat'] || 'home-textiles' === $d['cat'] ? '0.9' : '0.5' );
		}
		$p->update_meta_data( '_qb_badge', $d['badge'] );
		$p->update_meta_data( '_qb_format', $d['format'] );
		$p->update_meta_data( '_qb_hold', $d['hold'] );
		$p->update_meta_data( '_qb_play', $d['play'] );
		$p->update_meta_data( '_qb_files', $d['files'] );
		$p->update_meta_data( '_qb_make_days', (int) $d['days'] );
		$p->update_meta_data( '_qb_ask_name', false !== strpos( $d['ask'], 'n' ) ? 'yes' : 'no' );
		$p->update_meta_data( '_qb_ask_date', false !== strpos( $d['ask'], 'd' ) ? 'yes' : 'no' );
		$p->update_meta_data( '_qb_ask_message', false !== strpos( $d['ask'], 'm' ) ? 'yes' : 'no' );
		$p->update_meta_data( '_qb_message_max', (int) $d['max'] );
		$p->update_meta_data( '_qb_style_label', $d['style_label'] );
		$p->update_meta_data( '_qb_styles', $d['styles'] );
		$p->update_meta_data( '_qb_proof', $d['proof'] ? 'yes' : 'no' );
		$p->update_meta_data( '_qb_studio', $d['studio'] );
		$p->update_meta_data( '_qb_features', $d['features'] );
		$p->update_meta_data( '_qb_materials', $d['materials'] );

		// Digital half: sample files picked to match what the bundle delivers.
		$downloads = array();
		$want      = strtolower( $d['files'] );
		$kinds     = array( 'pdf' );
		if ( preg_match( '/mp3|audio|audiobook/', $want ) ) {
			array_unshift( $kinds, 'audio' );
		}
		if ( false !== strpos( $want, 'wallpaper' ) ) {
			$kinds[] = 'wallpaper';
		}
		foreach ( array_unique( $kinds ) as $k ) {
			if ( isset( $files[ $k ] ) ) {
				$dl = new WC_Product_Download();
				$dl->set_id( wp_generate_uuid4() );
				$dl->set_name( $files[ $k ][0] );
				$dl->set_file( $files[ $k ][1] );
				$downloads[] = $dl;
			}
		}
		try {
			$p->set_downloadable( true );
			$p->set_downloads( $downloads );
		} catch ( Exception $e ) {
			$p->set_downloadable( false );
			$p->set_downloads( array() );
		}

		$id = $p->save();
		if ( $id ) {
			wp_set_object_terms( $id, $d['occ'], 'qb_occasion' );
			update_post_meta( $id, 'total_sales', (int) $d['sales'] );
			$product_ids[] = $id;
		}
	}

	// Sample reviews.
	if ( $with_reviews && ! quillbyte_core_sample_review_ids() ) {
		$reviews = quillbyte_core_demo_reviews();
		$n       = 0;
		foreach ( array_slice( $product_ids, 0, 16 ) as $i => $pid ) {
			$count = 2 + ( $i % 2 );
			for ( $k = 0; $k < $count; $k++ ) {
				$r   = $reviews[ $n % count( $reviews ) ];
				$cid = wp_insert_comment(
					array(
						'comment_post_ID'      => $pid,
						'comment_author'       => $r[0],
						'comment_author_email' => 'sample-review@example.com',
						'comment_content'      => $r[2],
						'comment_type'         => 'review',
						'comment_approved'     => 1,
						'comment_date'         => gmdate( 'Y-m-d H:i:s', time() - ( $n + 1 ) * 3 * DAY_IN_SECONDS ),
					)
				);
				if ( $cid ) {
					add_comment_meta( $cid, 'rating', $r[1] );
					add_comment_meta( $cid, 'verified', 0 );
					add_comment_meta( $cid, '_qb_sample', '1' );
				}
				++$n;
			}
			if ( class_exists( 'WC_Comments' ) ) {
				WC_Comments::clear_transients( $pid );
			}
		}
		quillbyte_core_flush_rating_counts();
	}

	// Pages.
	$pages    = array(
		'home'    => array( __( 'Home', 'quillbyte-core' ), 'home', '', '' ),
		'booking' => array( __( 'Book a Free Personalised Gift Design Call or Voice Recording Session', 'quillbyte-core' ), 'design-studio', 'page-templates/template-booking.php', '' ),
		'pricing' => array( __( 'Personalised Gift Bundle Prices: Digital, Keepsake & Heirloom', 'quillbyte-core' ), 'personalised-gift-bundle-prices', 'page-templates/template-pricing.php', '' ),
		'reviews' => array( __( 'Personalised Gift Reviews from Real Givers', 'quillbyte-core' ), 'personalised-gift-reviews', 'page-templates/template-reviews.php', '' ),
		'compare' => array( __( 'Compare Personalised Gift Bundles Side by Side', 'quillbyte-core' ), 'compare-personalised-gift-bundles', 'page-templates/template-compare.php', '' ),
		'status'  => array( __( 'Order Status', 'quillbyte-core' ), 'order-status', 'page-templates/template-order-status.php', '' ),
		'promise' => array( __( 'The Quillbyte Promise: Proofs, Free Reprints & 10-Year Hosting', 'quillbyte-core' ), 'quillbyte-promise', '', quillbyte_core_promise_content() ),
		'journal' => array( __( 'Journal', 'quillbyte-core' ), 'journal', '', '' ),
	);
	$page_ids = array();
	foreach ( $pages as $key => $pg ) {
		$existing = get_page_by_path( $pg[1] );
		if ( $existing ) {
			$page_ids[ $key ] = $existing->ID;
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $pg[0],
				'post_name'    => $pg[1],
				'post_content' => $pg[3],
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			if ( $pg[2] ) {
				update_post_meta( $id, '_wp_page_template', $pg[2] );
			}
			$page_ids[ $key ] = $id;
		}
	}
	if ( ! empty( $page_ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['home'] );
	}
	if ( ! empty( $page_ids['journal'] ) ) {
		update_option( 'page_for_posts', $page_ids['journal'] );
	}

	// Journal posts.
	foreach ( quillbyte_core_demo_posts() as $post ) {
		if ( ! get_page_by_path( $post[0], OBJECT, 'post' ) ) {
			wp_insert_post(
				array(
					'post_type'    => 'post',
					'post_status'  => 'publish',
					'post_name'    => $post[0],
					'post_title'   => $post[1],
					'post_excerpt' => $post[2],
					'post_content' => $post[3],
				)
			);
		}
	}

	// Trash the default "Hello world!" post, but only if nobody has edited it.
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello && 'publish' === $hello->post_status && $hello->post_modified === $hello->post_date ) {
		wp_trash_post( $hello->ID );
	}

	quillbyte_core_setup_menus( $page_ids, $cat_ids );
	quillbyte_core_setup_shipping();
	quillbyte_core_setup_coupon();
	quillbyte_core_classic_cart_checkout();
	quillbyte_core_setup_payments();

	// Review settings.
	update_option( 'woocommerce_enable_reviews', 'yes' );
	update_option( 'woocommerce_enable_review_rating', 'yes' );
	update_option( 'woocommerce_review_rating_required', 'yes' );
	update_option( 'woocommerce_review_rating_verification_label', 'yes' );

	quillbyte_core_brand_emails();
	flush_rewrite_rules();
	update_option( 'quillbyte_core_setup_done', time() );
}

/**
 * Turn on bank transfer when no payment method is enabled, so the demo store can take an order
 * end to end (cash on delivery is not offered for digital-only carts). Orders wait "On hold"
 * until you mark them paid. Connect a card gateway such as WooPayments or Stripe before launch.
 */
function quillbyte_core_setup_payments() {
	if ( ! function_exists( 'WC' ) || ! WC()->payment_gateways() ) {
		return;
	}
	foreach ( WC()->payment_gateways()->payment_gateways() as $gateway ) {
		if ( 'yes' === $gateway->enabled ) {
			return;
		}
	}
	$settings = get_option( 'woocommerce_bacs_settings', array() );
	$settings = is_array( $settings ) ? $settings : array();
	update_option(
		'woocommerce_bacs_settings',
		array_merge(
			$settings,
			array(
				'enabled'      => 'yes',
				'title'        => __( 'Bank transfer', 'quillbyte-core' ),
				'description'  => __( 'Pay by bank transfer. Use your order number as the reference. We start your proof as soon as the payment arrives.', 'quillbyte-core' ),
				'instructions' => __( 'Use your order number as the payment reference. Your proof and digital half are sent once the payment clears.', 'quillbyte-core' ),
			)
		)
	);
}

/**
 * Use the classic cart and checkout shortcodes: the personalisation reminder, delivery bar and
 * secure-checkout note hook into the classic templates. Only pages that are empty or still hold
 * the default WooCommerce block are switched.
 */
function quillbyte_core_classic_cart_checkout() {
	$swaps = array(
		'cart'     => array( 'wp:woocommerce/cart', '[woocommerce_cart]' ),
		'checkout' => array( 'wp:woocommerce/checkout', '[woocommerce_checkout]' ),
	);
	foreach ( $swaps as $page => $swap ) {
		$id = (int) wc_get_page_id( $page );
		if ( $id <= 0 ) {
			continue;
		}
		$content = (string) get_post_field( 'post_content', $id );
		if ( '' === trim( $content ) || false !== strpos( $content, $swap[0] ) ) {
			wp_update_post(
				array(
					'ID'           => $id,
					'post_content' => '<!-- wp:shortcode -->' . $swap[1] . '<!-- /wp:shortcode -->',
				)
			);
		}
	}
}

/**
 * Long description for a demo product.
 *
 * @param array $d Product data.
 * @return string
 */
function quillbyte_core_demo_description( $d ) {
	$html = '<p>' . esc_html( $d['short'] ) . '</p>';
	if ( $d['hold'] ) {
		$html .= '<h3>' . esc_html__( 'What you hold', 'quillbyte-core' ) . '</h3><p>' . esc_html( $d['hold'] ) . '.</p>';
	}
	$html .= '<h3>' . esc_html__( 'What you play', 'quillbyte-core' ) . '</h3><p>' . esc_html( $d['play'] ) . '.</p>';
	$html .= '<h3>' . esc_html__( 'Why people choose it', 'quillbyte-core' ) . '</h3><ul>';
	foreach ( quillbyte_core_split_lines( $d['features'] ) as $line ) {
		$html .= '<li>' . esc_html( $line ) . '</li>';
	}
	$html .= '</ul>';
	if ( ! empty( $d['studio'] ) ) {
		/* translators: %s: studio name */
		$html .= '<p>' . esc_html( sprintf( __( 'Made by %s, an independent studio we work with directly and pay fairly.', 'quillbyte-core' ), $d['studio'] ) ) . '</p>';
	}
	$html .= '<p>' . esc_html__( 'If we get a name, date or word wrong, we remake it free. The digital half stays in your account for good.', 'quillbyte-core' ) . '</p>';
	return $html;
}

/**
 * Promise page content (blocks).
 *
 * @return string
 */
function quillbyte_core_promise_content() {
	$sections = array(
		array( __( 'You see it before we make it', 'quillbyte-core' ), __( 'Most physical keepsakes come with a free proof. Check every name and date, ask for changes as many times as you need, and approve with one click.', 'quillbyte-core' ) ),
		array( __( 'Free reprints if we get it wrong', 'quillbyte-core' ), __( 'If what arrives does not match the proof you approved, or arrives damaged, we remake it and send it again at no cost. Send a photo within 30 days.', 'quillbyte-core' ) ),
		array( __( 'Digital halves hosted for at least 10 years', 'quillbyte-core' ), __( 'QR codes and tap tags point to pages we keep online for at least ten years, with nothing to renew. You can download every file to keep yourself.', 'quillbyte-core' ) ),
		array( __( 'Made by independent studios', 'quillbyte-core' ), __( 'Our prints, books, engraving and embroidery come from small studios we work with directly. They set their own prices, and their names are on every product page.', 'quillbyte-core' ) ),
		array( __( 'Lighter on the planet', 'quillbyte-core' ), __( 'Recycled and FSC papers, plastic-free packaging and print on demand, so nothing is made that nobody wanted. Digital-only gifts ship nothing at all.', 'quillbyte-core' ) ),
		array( __( 'Your photos and recordings stay yours', 'quillbyte-core' ), __( 'We use what you send only to make your order. Keepsake pages are unlisted, and you can ask us to delete them at any time.', 'quillbyte-core' ) ),
	);
	$html = '<!-- wp:paragraph {"className":"lede"} --><p class="lede">' . esc_html__( 'A personalised gift has one chance to be right. These are the promises behind every Quillbyte bundle, the part you hold and the part you play.', 'quillbyte-core' ) . '</p><!-- /wp:paragraph -->';
	foreach ( $sections as $s ) {
		$html .= '<!-- wp:heading --><h2>' . esc_html( $s[0] ) . '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html( $s[1] ) . '</p><!-- /wp:paragraph -->';
	}
	return $html;
}

/**
 * Demo posts: [slug, title, excerpt, content].
 *
 * @return array
 */
function quillbyte_core_demo_posts() {
	$p = static function ( $text ) {
		return '<!-- wp:paragraph --><p>' . esc_html( $text ) . '</p><!-- /wp:paragraph -->';
	};
	$h = static function ( $text ) {
		return '<!-- wp:heading --><h2>' . esc_html( $text ) . '</h2><!-- /wp:heading -->';
	};
	return array(
		array(
			'how-to-record-a-voice-message-gift',
			__( 'How to Record a Voice Message Gift That Sounds Good', 'quillbyte-core' ),
			__( 'A phone, a quiet room and three minutes. Here is how to record a message they will want to play again.', 'quillbyte-core' ),
			$p( __( 'You do not need a microphone. Modern phones record voices well, as long as the room is quiet and soft: a bedroom with curtains beats a kitchen with tiles.', 'quillbyte-core' ) )
			. $h( __( 'Before you press record', 'quillbyte-core' ) )
			. $p( __( 'Write three bullet points, not a script. Reading word for word sounds stiff; talking around three points sounds like you.', 'quillbyte-core' ) )
			. $h( __( 'While you record', 'quillbyte-core' ) )
			. $p( __( 'Hold the phone about a hand’s width from your mouth, slightly to the side. Smile on the first line, it carries. Pause before the last sentence.', 'quillbyte-core' ) )
			. $p( __( 'Not happy with it? Book a 30-minute voice session and our producer will help you get it right, then clean up the recording.', 'quillbyte-core' ) ),
		),
		array(
			'personalised-gift-ideas-by-occasion',
			__( 'Personalised Gift Ideas by Occasion, and What to Put in Them', 'quillbyte-core' ),
			__( 'Which keepsake suits a wedding, a new baby or a memorial, and what to record or write for each.', 'quillbyte-core' ),
			$h( __( 'Weddings and anniversaries', 'quillbyte-core' ) )
			. $p( __( 'A star map of the night you met, or the first-dance song as a soundwave. Record the story of how you met, in two voices if you can.', 'quillbyte-core' ) )
			. $h( __( 'New baby', 'quillbyte-core' ) )
			. $p( __( 'A blanket with their name and a lullaby in a grandparent’s voice. It will mean more in ten years than it does today.', 'quillbyte-core' ) )
			. $h( __( 'Remembrance', 'quillbyte-core' ) )
			. $p( __( 'A memory box with a story page of photos and recordings. Collect voice notes from family before you start; old voicemails can be rescued too.', 'quillbyte-core' ) ),
		),
		array(
			'digital-or-physical-gift',
			__( 'Digital or Physical Gift? Why the Best Ones Are Both', 'quillbyte-core' ),
			__( 'Physical gifts last on a shelf, digital ones travel in a pocket. A bundle gives them both, and lets you send each part at the right moment.', 'quillbyte-core' ),
			$p( __( 'A framed print is there every day; a recorded message is there when you need it. Pairing them means the keepsake on the wall can speak, and the voice in your pocket has a home.', 'quillbyte-core' ) )
			. $h( __( 'Two moments instead of one', 'quillbyte-core' ) )
			. $p( __( 'Schedule the digital half for 9am on the day and let the physical piece arrive a few days later. The surprise lands twice.', 'quillbyte-core' ) )
			. $h( __( 'When digital-only is the right call', 'quillbyte-core' ) )
			. $p( __( 'Last-minute gifts, family abroad and group tributes. You can always add the printed version later.', 'quillbyte-core' ) ),
		),
	);
}

/**
 * Create menus and assign locations.
 *
 * @param array $page_ids Page IDs.
 * @param array $cat_ids  Category term IDs.
 */
function quillbyte_core_setup_menus( $page_ids, $cat_ids ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );

	$make     = static function ( $name ) {
		$menu = wp_get_nav_menu_object( $name );
		if ( $menu ) {
			return array( (int) $menu->term_id, false );
		}
		$id = wp_create_nav_menu( $name );
		return array( is_wp_error( $id ) ? 0 : (int) $id, true );
	};
	$add_page = static function ( $menu_id, $page_id, $title = '' ) {
		if ( $menu_id && $page_id ) {
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => $title,
					'menu-item-object-id' => $page_id,
					'menu-item-object'    => 'page',
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				)
			);
		}
	};
	$page     = static function ( $key ) use ( $page_ids ) {
		return isset( $page_ids[ $key ] ) ? $page_ids[ $key ] : 0;
	};

	list( $primary, $new ) = $make( 'Quillbyte primary' );
	if ( $new && $primary ) {
		$add_page( $primary, wc_get_page_id( 'shop' ), __( 'Shop bundles', 'quillbyte-core' ) );
		$add_page( $primary, $page( 'booking' ), __( 'Design Studio', 'quillbyte-core' ) );
		$add_page( $primary, $page( 'pricing' ), __( 'Pricing', 'quillbyte-core' ) );
		$add_page( $primary, $page( 'compare' ), __( 'Compare', 'quillbyte-core' ) );
		$add_page( $primary, $page( 'reviews' ), __( 'Reviews', 'quillbyte-core' ) );
		$add_page( $primary, $page( 'journal' ), __( 'Journal', 'quillbyte-core' ) );
	}
	if ( $primary ) {
		$locations['primary'] = $primary;
	}

	list( $shop, $new ) = $make( 'Quillbyte footer shop' );
	if ( $new && $shop ) {
		foreach ( $cat_ids as $term_id ) {
			if ( $term_id ) {
				wp_update_nav_menu_item(
					$shop,
					0,
					array(
						'menu-item-object-id' => $term_id,
						'menu-item-object'    => 'product_cat',
						'menu-item-type'      => 'taxonomy',
						'menu-item-status'    => 'publish',
					)
				);
			}
		}
	}
	if ( $shop ) {
		$locations['footer-shop'] = $shop;
	}

	list( $help, $new ) = $make( 'Quillbyte footer help' );
	if ( $new && $help ) {
		$add_page( $help, $page( 'status' ), __( 'Order status', 'quillbyte-core' ) );
		$add_page( $help, $page( 'promise' ), __( 'Proofs & reprints', 'quillbyte-core' ) );
		$add_page( $help, $page( 'booking' ), __( 'Book a design call', 'quillbyte-core' ) );
		$add_page( $help, $page( 'pricing' ), __( 'Pricing', 'quillbyte-core' ) );
		$add_page( $help, wc_get_page_id( 'myaccount' ), __( 'My account', 'quillbyte-core' ) );
	}
	if ( $help ) {
		$locations['footer-help'] = $help;
	}

	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Flat rate + free shipping over the theme threshold on the "rest of world" zone.
 */
function quillbyte_core_setup_shipping() {
	if ( ! class_exists( 'WC_Shipping_Zone' ) ) {
		return;
	}
	$zone = new WC_Shipping_Zone( 0 );
	if ( $zone->get_shipping_methods() ) {
		return;
	}
	$min  = (float) quillbyte_core_opt( 'free_ship', 60 );
	$flat = $zone->add_shipping_method( 'flat_rate' );
	if ( $flat ) {
		update_option(
			'woocommerce_flat_rate_' . $flat . '_settings',
			array(
				'title'      => __( 'Tracked delivery', 'quillbyte-core' ),
				'tax_status' => 'taxable',
				'cost'       => '4.95',
			)
		);
	}
	$free = $zone->add_shipping_method( 'free_shipping' );
	if ( $free ) {
		update_option(
			'woocommerce_free_shipping_' . $free . '_settings',
			array(
				'title'      => __( 'Free tracked delivery', 'quillbyte-core' ),
				'requires'   => 'min_amount',
				'min_amount' => (string) $min,
			)
		);
	}
	WC_Cache_Helper::get_transient_version( 'shipping', true );
}

/**
 * FIRSTNOTE: 10% off a first order (the newsletter welcome code).
 */
function quillbyte_core_setup_coupon() {
	if ( ! class_exists( 'WC_Coupon' ) || wc_get_coupon_id_by_code( 'firstnote' ) ) {
		return;
	}
	$c = new WC_Coupon();
	$c->set_code( 'firstnote' );
	$c->set_description( __( 'Keepsake Letter welcome code: 10% off, one use per customer.', 'quillbyte-core' ) );
	$c->set_discount_type( 'percent' );
	$c->set_amount( 10 );
	$c->set_individual_use( true );
	$c->set_usage_limit_per_user( 1 );
	$c->save();
}
