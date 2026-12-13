<?php
/**
 * One-click demo setup: families, members, listings, pro services, deals, reviews, pages, posts and menus.
 *
 * @package BoomyardCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_menu',
	function () {
		add_submenu_page( 'boomyard', __( 'Demo setup', 'boomyard-core' ), __( 'Demo setup', 'boomyard-core' ), 'manage_options', 'boomyard-setup', 'boomyard_setup_page' );
	},
	20
);

/**
 * Setup screen.
 */
function boomyard_setup_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$done = get_option( 'boomyard_demo_done' );
	$pass = get_option( 'boomyard_demo_password' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Boomyard demo setup', 'boomyard-core' ); ?></h1>
		<?php if ( isset( $_GET['ran'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Demo content is ready.', 'boomyard-core' ); ?> <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'View the site', 'boomyard-core' ); ?></a></p></div>
		<?php endif; ?>
		<?php if ( isset( $_GET['removed'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Sample content removed.', 'boomyard-core' ); ?></p></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'Creates instrument families, service types, demo members, 29 listings with photos, 6 pro services, deals in every state, messages, sample reviews, all marketplace pages, 3 journal posts and the menus. Safe to run more than once: existing items are left alone.', 'boomyard-core' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="boomyard_setup">
			<?php wp_nonce_field( 'boomyard_setup' ); ?>
			<p><label><input type="checkbox" name="with_reviews" value="1" checked> <?php esc_html_e( 'Add sample deals and reviews (for previewing only)', 'boomyard-core' ); ?></label></p>
			<?php submit_button( $done ? __( 'Run setup again', 'boomyard-core' ) : __( 'Run setup', 'boomyard-core' ), 'primary', 'submit', false ); ?>
		</form>
		<?php if ( $done && $pass ) : ?>
			<h2><?php esc_html_e( 'Demo member accounts', 'boomyard-core' ); ?></h2>
			<p><?php esc_html_e( 'Sign in on the front end as any demo member to try the buyer, seller and pro flows. Demo members never receive email.', 'boomyard-core' ); ?></p>
			<table class="widefat striped" style="max-width:720px"><thead><tr><th><?php esc_html_e( 'Member', 'boomyard-core' ); ?></th><th><?php esc_html_e( 'Role', 'boomyard-core' ); ?></th><th><?php esc_html_e( 'Email', 'boomyard-core' ); ?></th></tr></thead><tbody>
			<?php foreach ( get_users( array( 'meta_key' => '_by_demo', 'meta_value' => 1 ) ) as $u ) : // phpcs:ignore WordPress.DB.SlowDBQuery ?>
				<tr><td><?php echo esc_html( boomyard_member_name( $u->ID ) ); ?></td><td><?php echo esc_html( boomyard_member_kind( $u->ID ) ); ?></td><td><code><?php echo esc_html( $u->user_email ); ?></code></td></tr>
			<?php endforeach; ?>
			</tbody></table>
			<p><?php esc_html_e( 'Password for every demo account:', 'boomyard-core' ); ?> <code><?php echo esc_html( $pass ); ?></code></p>
		<?php endif; ?>
		<hr>
		<h2><?php esc_html_e( 'Before launch', 'boomyard-core' ); ?></h2>
		<p><?php esc_html_e( 'Sample reviews exist only to preview the design. Publishing invented reviews misleads customers and is illegal in many countries. Remove them, and the demo members, deals and listings, before you open the marketplace.', 'boomyard-core' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Delete all demo members, their listings, services, deals, messages and reviews?', 'boomyard-core' ) ); ?>')">
			<input type="hidden" name="action" value="boomyard_remove_demo">
			<?php wp_nonce_field( 'boomyard_remove_demo' ); ?>
			<?php submit_button( __( 'Remove demo members and sample reviews', 'boomyard-core' ), 'delete', 'submit', false ); ?>
		</form>
	</div>
	<?php
}

add_action(
	'admin_post_boomyard_setup',
	function () {
		check_admin_referer( 'boomyard_setup' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'boomyard-core' ) );
		}
		if ( function_exists( 'set_time_limit' ) ) {
			set_time_limit( 300 ); // phpcs:ignore Squiz.PHP.DiscouragedFunctions.Discouraged
		}
		boomyard_run_setup( ! empty( $_POST['with_reviews'] ) );
		wp_safe_redirect( admin_url( 'admin.php?page=boomyard-setup&ran=1' ) );
		exit;
	}
);

add_action(
	'admin_post_boomyard_remove_demo',
	function () {
		check_admin_referer( 'boomyard_remove_demo' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'boomyard-core' ) );
		}
		boomyard_remove_demo();
		wp_safe_redirect( admin_url( 'admin.php?page=boomyard-setup&removed=1' ) );
		exit;
	}
);

/**
 * Remove demo members and everything they own, plus sample reviews and messages.
 */
function boomyard_remove_demo() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/user.php';
	$users = get_users( array( 'meta_key' => '_by_demo', 'meta_value' => 1, 'fields' => 'ID' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	foreach ( $users as $uid ) {
		$uid = (int) $uid;
		foreach ( get_posts( array( 'post_type' => array( 'by_listing', 'by_service', 'by_deal' ), 'author' => $uid, 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids' ) ) as $pid ) {
			wp_delete_post( $pid, true );
		}
		// phpcs:disable WordPress.DB.DirectDatabaseQuery
		$wpdb->delete( boomyard_table( 'reviews' ), array( 'reviewer_id' => $uid ) );
		$wpdb->delete( boomyard_table( 'reviews' ), array( 'reviewee_id' => $uid ) );
		$wpdb->delete( boomyard_table( 'messages' ), array( 'sender_id' => $uid ) );
		$wpdb->delete( boomyard_table( 'messages' ), array( 'recipient_id' => $uid ) );
		$wpdb->delete( boomyard_table( 'reports' ), array( 'reporter_id' => $uid ) );
		// phpcs:enable
		wp_delete_user( $uid );
	}
	foreach ( get_posts( array( 'post_type' => 'by_deal', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_by_demo', 'meta_value' => 1 ) ) as $pid ) { // phpcs:ignore WordPress.DB.SlowDBQuery
		wp_delete_post( $pid, true );
	}
	delete_option( 'boomyard_demo_password' );
	delete_transient( 'by_price_guide' );
}

/**
 * Import a bundled demo image once and return its attachment ID.
 *
 * @param string $file   File name in assets/demo.
 * @param string $title  Title and alt text.
 * @param int    $parent Parent post.
 * @return int
 */
function boomyard_demo_attachment( $file, $title = '', $parent = 0 ) {
	$map = (array) get_option( 'boomyard_demo_media', array() );
	if ( ! empty( $map[ $file ] ) && get_post( $map[ $file ] ) ) {
		if ( $parent && ! wp_get_post_parent_id( $map[ $file ] ) ) {
			wp_update_post( array( 'ID' => $map[ $file ], 'post_parent' => $parent ) );
		}
		return (int) $map[ $file ];
	}
	$path = BOOMYARD_CORE_DIR . 'assets/demo/' . $file;
	if ( ! is_readable( $path ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$upload = wp_upload_bits( $file, null, file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/jpeg',
			'post_title'     => $title ? $title : $file,
			'post_status'    => 'inherit',
		),
		$upload['file'],
		$parent
	);
	if ( is_wp_error( $id ) || ! $id ) {
		return 0;
	}
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $title );
	$map[ $file ] = $id;
	update_option( 'boomyard_demo_media', $map );
	return (int) $id;
}

/**
 * Instrument families with SEO descriptions.
 *
 * @return array slug => [name, description, parent slug]
 */
function boomyard_demo_categories() {
	return array(
		'guitars'            => array( __( 'Guitars', 'boomyard-core' ), __( 'Used electric, acoustic and bass guitars from players and small shops, each graded for condition, with play-tests and rent-to-try on many.', 'boomyard-core' ), '' ),
		'electric-guitars'   => array( __( 'Electric guitars', 'boomyard-core' ), __( 'Pre-owned electric guitars: solid bodies, semi-hollows and archtops, with honest condition grades and photos of every ding.', 'boomyard-core' ), 'guitars' ),
		'acoustic-guitars'   => array( __( 'Acoustic guitars', 'boomyard-core' ), __( 'Used acoustic guitars, from parlour sizes to dreadnoughts. Ask for a play-test before you buy.', 'boomyard-core' ), 'guitars' ),
		'bass-guitars'       => array( __( 'Bass guitars', 'boomyard-core' ), __( 'Second-hand bass guitars in four and five strings, short and long scale.', 'boomyard-core' ), 'guitars' ),
		'ukuleles-folk'      => array( __( 'Ukuleles and folk', 'boomyard-core' ), __( 'Used ukuleles, mandolins and banjos.', 'boomyard-core' ), 'guitars' ),
		'keys-synths'        => array( __( 'Keys and synths', 'boomyard-core' ), __( 'Used pianos, synthesizers and stage keyboards, with piano tuners on hand to check one before you buy.', 'boomyard-core' ), '' ),
		'pianos'             => array( __( 'Pianos', 'boomyard-core' ), __( 'Pre-owned upright pianos for local pickup, with a tuner inspection available before you commit.', 'boomyard-core' ), 'keys-synths' ),
		'synths-keyboards'   => array( __( 'Synths and keyboards', 'boomyard-core' ), __( 'Second-hand synthesizers, stage pianos and workstations.', 'boomyard-core' ), 'keys-synths' ),
		'drums-percussion'   => array( __( 'Drums and percussion', 'boomyard-core' ), __( 'Used drum kits, snares and cymbals from drummers who looked after them.', 'boomyard-core' ), '' ),
		'brass'              => array( __( 'Brass', 'boomyard-core' ), __( 'Used trumpets, cornets, trombones and horns, many serviced before sale.', 'boomyard-core' ), '' ),
		'woodwinds'          => array( __( 'Woodwinds', 'boomyard-core' ), __( 'Pre-owned saxophones, flutes and clarinets. Check pad condition with a repair pro before you buy.', 'boomyard-core' ), '' ),
		'orchestral-strings' => array( __( 'Orchestral strings', 'boomyard-core' ), __( 'Used violins, violas and cellos, from student outfits to old workshop instruments.', 'boomyard-core' ), '' ),
		'amps-effects'       => array( __( 'Amps and effects', 'boomyard-core' ), __( 'Second-hand guitar amps, pedals and pedalboards.', 'boomyard-core' ), '' ),
		'dj-studio'          => array( __( 'DJ and studio', 'boomyard-core' ), __( 'Used turntables, microphones and studio monitors.', 'boomyard-core' ), '' ),
	);
}

/**
 * Service types.
 *
 * @return array slug => [name, description]
 */
function boomyard_demo_skills() {
	return array(
		'setups-repairs' => array( __( 'Setups and repairs', 'boomyard-core' ), __( 'Book a luthier for a guitar or bass setup, fret work or repair.', 'boomyard-core' ) ),
		'inspections'    => array( __( 'Pre-purchase inspections', 'boomyard-core' ), __( 'Have a pro check a used instrument before you pay for it.', 'boomyard-core' ) ),
		'piano-tuning'   => array( __( 'Piano tuning', 'boomyard-core' ), __( 'Piano tuners for tuning, pitch raises and used piano checks.', 'boomyard-core' ) ),
		'wind-repair'    => array( __( 'Brass and woodwind repair', 'boomyard-core' ), __( 'Pad work, cleaning and overhauls for brass and woodwinds.', 'boomyard-core' ) ),
		'drum-tuning'    => array( __( 'Drum tuning', 'boomyard-core' ), __( 'Drum tuning, head changes and hardware fixes.', 'boomyard-core' ) ),
		'lessons'        => array( __( 'Lessons and buying help', 'boomyard-core' ), __( 'Trial lessons, and teachers who come to a play-test with you.', 'boomyard-core' ) ),
	);
}

/**
 * Demo members.
 *
 * @return array key => data.
 */
function boomyard_demo_members() {
	return array(
		'mara'  => array( 'Mara Lindqvist', 'by_seller', 'Portland, OR', 'Second Verse Guitars', 'Guitars that already have a few gigs in them', "I run a one-room guitar shop out of my garage and restring everything before it's listed. Every guitar gets a setup check and photos in daylight.", 'verified', 1.2 ),
		'theo'  => array( 'Theo Okafor', 'by_seller', 'Austin, TX', '', 'Producer clearing out the studio', 'Session keys player and producer. Selling gear I have replaced, all from a smoke-free studio, all with original boxes where I still have them.', 'pending', 2.5 ),
		'ines'  => array( 'Ines Carvalho', 'by_seller', 'Chicago, IL', 'Bellfront Brass & Winds', 'Serviced brass and woodwinds for students and pros', 'Former band director. Every horn I sell has been cleaned and checked by a repair tech, and I say exactly what was done.', 'verified', 3 ),
		'jun'   => array( 'Jun Park', 'by_seller', 'Seattle, WA', '', 'Drummer and part-time DJ', 'Twenty years behind a kit and a few behind decks. Happy to show anything working before you buy.', '', 5 ),
		'rosa'  => array( 'Rosa Delgado', 'by_seller', 'Denver, CO', '', 'Violin teacher selling family and studio instruments', 'I teach violin and piano. Most of what I list has been used by students and kept in good adjustment.', 'verified', 1.6 ),
		'callum'=> array( 'Callum Reid', 'by_pro', 'Portland, OR', 'Reid Fretworks', 'Luthier: setups, fret work and pre-purchase checks', 'Fourteen years at the bench. I do setups, fret levels, nut work and electronics, and I will look over a used guitar before you hand over money.', 'verified', 0.8 ),
		'hana'  => array( 'Hana Sato', 'by_pro', 'Austin, TX', 'Sato Piano Care', 'Piano tuner and technician', 'Registered piano technician. I tune, regulate and inspect pianos, including used uprights before you buy and move one.', 'verified', 2 ),
		'dev'   => array( 'Dev Malhotra', 'by_pro', 'Chicago, IL', 'Windworks Repair', 'Brass and woodwind repair bench', 'Repair tech for saxophones, flutes, clarinets and brass. Clear quotes, photos of every pad I replace.', '', 4 ),
		'oskar' => array( 'Oskar Brandt', 'by_pro', 'Seattle, WA', 'Brandt Drum Tuning', 'Drum tuning and head changes', 'Touring drum tech. I tune kits for studio and stage, swap heads, and fix rattles and hardware.', '', 3 ),
		'priya' => array( 'Priya Nair', 'by_pro', 'Denver, CO', 'Nair Music Studio', 'Guitar and piano teacher', 'I teach beginners and returning players, and I can come to a play-test to help you choose your first good instrument.', 'verified', 1 ),
		'sam'   => array( 'Sam Whitley', 'by_buyer', 'Portland, OR', '', '', 'Weekend guitarist in a covers band.', '', 0 ),
		'alex'  => array( 'Alex Moreno', 'by_buyer', 'Austin, TX', '', '', 'Learning piano at 40 and loving it.', '', 0 ),
		'jordan'=> array( 'Jordan Blake', 'by_buyer', 'Chicago, IL', '', '', 'High school sax player.', '', 0 ),
		'riley' => array( 'Riley Chen', 'by_buyer', 'Denver, CO', '', '', 'Parent of two young violinists and one drummer.', '', 0 ),
		'kit'   => array( 'Kit Sorensen', 'by_seller', 'Boise, ID', '', '', '', '', 0 ),
	);
}

/**
 * Demo listings.
 *
 * Each: image, title, family, maker, model, year, condition, price, price new, seller, delivery, shipping,
 * offers, lowest offer, play-test, rental, rent/day, deposit, specs, known issues, description, sold price, inspected.
 *
 * @return array
 */
function boomyard_demo_listings() {
	return array(
		'archtop-electric' => array( 'by-archtop-electric', 'Semi-hollow archtop electric, dark cherry burst, with hard case', 'electric-guitars', 'Halden', 'HA-335', '2011', 'excellent', 1150, 1900, 'mara', 'both', 45, 1, 950, 1, 1, 18, 300, "Body: Laminated maple, semi-hollow\nNeck: Mahogany, medium C\nPickups: Two humbuckers\nScale: 24.75 in\nWeight: 3.9 kg\nCase: Hard case included", 'Two small finish checks on the lower horn, shown in the photos.', 'A warm, woody semi-hollow that does clean jazz and crunchy blues equally well. Fresh 10-46 strings, low action with no buzz, and the electronics were cleaned last month. Comes in a fitted hard case. Try it at the shop in Portland or rent it for a weekend gig first.', 0, 1 ),
		'sstyle-flame'     => array( 'by-sstyle-flame', 'S-style electric, flame maple top, tremolo, upgraded pickups', 'electric-guitars', 'Corvin', 'Vista S', '2017', 'very-good', 780, 1250, 'mara', 'both', 40, 1, 650, 1, 1, 12, 200, "Body: Alder with flame maple cap\nNeck: Maple, modern C, 22 frets\nPickups: Three single coils, noiseless\nBridge: Two-point tremolo\nWeight: 3.5 kg", 'Light buckle rash on the back and a chip on the headstock edge.', 'Bright, glassy and very playable. I swapped the stock pickups for a noiseless set, so it is quiet under stage lights. Stays in tune with moderate trem use. Gig bag included.', 0, 0 ),
		'sstyle-pearl'     => array( 'by-sstyle-pearl', 'HSS electric with pearl pickguard, locking tuners', 'electric-guitars', 'Corvin', 'Vista HSS', '2019', 'excellent', 540, 899, 'mara', 'both', 35, 1, 450, 1, 0, 0, 0, "Body: Poplar\nNeck: Maple, rosewood board\nPickups: Humbucker, two single coils\nTuners: Locking\nWeight: 3.4 kg", '', 'A great first serious guitar or a reliable backup. The bridge humbucker handles rock and the single coils keep it versatile. Set up with 9-42 strings.', 0, 0 ),
		'cutaway-acoustic' => array( 'by-cutaway-acoustic', 'Black cutaway acoustic-electric with built-in tuner', 'acoustic-guitars', 'Marlowe & Pike', 'D-10CE', '2018', 'very-good', 390, 620, 'mara', 'both', 40, 1, 320, 1, 0, 0, 0, "Top: Laminated spruce\nBack and sides: Laminated mahogany\nElectronics: Preamp with tuner\nBody: Dreadnought cutaway", 'Small scratch near the soundhole.', 'Loud and even dreadnought that plugs straight into a PA. Good for open mics and campfires. Fresh strings, battery replaced.', 0, 0 ),
		'vintage-archtop'  => array( 'by-vintage-archtop', '1950s archtop acoustic, sunburst, original case', 'acoustic-guitars', 'Unlabelled (US workshop)', '', '1950s', 'good', 1600, 0, 'mara', 'both', 60, 1, 1350, 1, 0, 0, 0, "Top: Carved spruce\nBack and sides: Maple\nNeck: Mahogany, V profile\nTailpiece: Trapeze\nCase: Original chipboard case", 'Old professional neck reset and one sealed top crack. Frets dressed in 2023.', 'Plays like a charm with the dry, punchy voice these old archtops are loved for. Perfect for rhythm in a swing band. Come and play it: you will know in two chords.', 0, 1 ),
		'spruce-dread'     => array( 'by-spruce-dread', 'Solid spruce dreadnought, all-solid woods, hard case', 'acoustic-guitars', 'Marlowe & Pike', 'D-40', '2015', 'excellent', 1250, 2100, 'theo', 'both', 50, 1, 1050, 1, 0, 0, 0, "Top: Solid Sitka spruce\nBack and sides: Solid rosewood\nNut width: 1.75 in\nCase: Hard case", '', 'Recorded on three albums and kept humidified in the studio. Big bass, clear trebles, and it has opened up beautifully.', 0, 0 ),
		'sparkle-bass'     => array( 'by-sparkle-bass', 'Short-scale bass, gold sparkle, lightweight', 'bass-guitars', 'Brightwater', 'Shorty', '2016', 'very-good', 620, 0, 'jun', 'both', 45, 1, 520, 1, 1, 15, 200, "Scale: 30 in\nBody: Basswood, sparkle finish\nPickup: Single humbucker\nWeight: 3.1 kg", 'Small sparkle chip on the lower edge.', 'Thumpy short-scale with a big personality and an easy reach. Flatwounds fitted. Great for players with smaller hands or sore shoulders.', 0, 0 ),
		'pstyle-bass'      => array( 'by-pstyle-bass', 'P-style 4-string bass, wine red, rosewood board', 'bass-guitars', 'Brightwater', 'P4', '2014', 'good', 680, 1100, 'jun', 'both', 45, 1, 600, 1, 0, 0, 0, "Scale: 34 in\nBody: Alder\nPickup: Split single coil\nWeight: 4.1 kg", 'Honest wear on the edges and a replaced output jack.', 'The sound everyone wants in the mix. Neck is straight, frets have plenty left, and it sits right in a band.', 0, 0 ),
		'concert-ukulele'  => array( 'by-concert-ukulele', 'Concert ukulele, solid mahogany top, with gig bag', 'ukuleles-folk', 'Linden Acoustics', 'C-20', '2020', 'mint', 180, 260, 'rosa', 'both', 15, 0, 0, 1, 0, 0, 0, "Size: Concert\nTop: Solid mahogany\nStrings: Fluorocarbon\nBag: Padded gig bag", '', 'Barely played, bought for a student who moved on to guitar. Sweet, warm tone and stays in tune.', 0, 0 ),
		'teal-upright'     => array( 'by-teal-upright', 'Upright piano, hand-painted teal, tuned this spring', 'pianos', 'Kessler', 'Studio 48', '1978', 'good', 1900, 0, 'rosa', 'pickup', 0, 1, 1500, 1, 0, 0, 0, "Height: 48 in\nKeys: 88, plastic tops\nPedals: Three\nLast tuned: April", 'Paint wear around the key slip. Middle pedal is weak.', 'A sturdy studio upright with an even touch, repainted by a previous owner. It holds a tune well and was checked by a technician this spring. Pickup only: you arrange piano movers; I can recommend two.', 0, 1 ),
		'analog-synth'     => array( 'by-analog-synth', '61-key analog-modelling synth with aftertouch', 'synths-keyboards', 'Arden', 'Polaris 61', '2019', 'excellent', 980, 1499, 'theo', 'both', 55, 1, 850, 1, 1, 25, 400, "Keys: 61, semi-weighted, aftertouch\nVoices: 16\nOutputs: Stereo, headphone, MIDI and USB\nPower: Original supply", '', 'Deep, characterful synth with hands-on knobs for everything. Studio use only, never gigged. Factory and my own patch banks included.', 0, 0 ),
		'stage-keys'       => array( 'by-stage-keys', 'Stage keyboard workstation, 76 keys, with soft case', 'synths-keyboards', 'Arden', 'Stage 76', '2017', 'very-good', 1450, 2400, 'theo', 'both', 70, 1, 1250, 1, 0, 0, 0, "Keys: 76, semi-weighted\nSounds: Pianos, organs, synths\nSplits and layers: Yes\nCase: Padded soft case", 'Worn lettering on two buttons.', 'My touring board for four years. Every key and slider works, and it comes with my gig set already programmed.', 0, 0 ),
		'cream-upright'    => array( 'by-cream-upright', 'Vintage cream upright piano with candle sconces', 'pianos', 'Kessler', 'Parlour', '1950s', 'fair', 900, 0, 'rosa', 'pickup', 0, 1, 600, 1, 0, 0, 0, "Height: 52 in\nKeys: 88\nFinish: Painted cream", 'Several keys stick in damp weather. Needs a pitch raise.', 'A beautiful old piano with a lot of character. It will need a technician visit to play its best: honest price for that reason. Pickup only.', 0, 0 ),
		'five-piece-kit'   => array( 'by-five-piece-kit', '5-piece drum kit, black, with hardware and cymbals', 'drums-percussion', 'Tamsin', 'Studio Pro', '2015', 'very-good', 1100, 1800, 'jun', 'pickup', 0, 1, 950, 1, 1, 30, 300, "Shells: Birch\nSizes: 22, 10, 12, 16, 14 snare\nHardware: Full set, double-braced\nCymbals: Hi-hats, crash, ride", 'Some stick marks on the rims.', 'Punchy birch kit with fresh heads and every piece of hardware. Come and play it in my rehearsal space, or rent it for a recording weekend.', 0, 0 ),
		'cymbal-set'       => array( 'by-cymbal-set', 'Cymbal set: 14 in hi-hats, 16 in crash, 20 in ride', 'drums-percussion', 'Tamsin', 'B20 Set', '2019', 'excellent', 420, 700, 'jun', 'both', 25, 1, 0, 0, 0, 0, 0, "Alloy: B20 bronze\nSizes: 14, 16, 20 in\nCase: Padded cymbal bag", '', 'Warm, dark set that records beautifully. No cracks or keyholing.', 400, 0 ),
		'alto-sax'         => array( 'by-alto-sax', 'Alto saxophone, gold lacquer, serviced, with case', 'woodwinds', 'Elmstead', 'A-600', '2012', 'excellent', 1350, 2300, 'ines', 'both', 50, 1, 1150, 1, 1, 20, 400, "Key: E flat\nFinish: Gold lacquer\nService: New pads 2024\nIncludes: Case, neck strap, mouthpiece", '', 'Freshly serviced with new pads and corks, plays in tune top to bottom. A step-up horn that will last a student through college.', 0, 1 ),
		'tenor-sax'        => array( 'by-tenor-sax', 'Tenor saxophone, vintage lacquer, big warm sound', 'woodwinds', 'Elmstead', 'T-50', '1985', 'good', 1700, 0, 'ines', 'both', 60, 1, 1450, 1, 0, 0, 0, "Key: B flat\nFinish: Original lacquer, worn\nService: Repadded 2022", 'Lacquer wear on the bell and keys, typical for its age.', 'A player’s horn with the fat, gritty sound people chase. Mechanically tight after a repad.', 0, 0 ),
		'silver-trumpet'   => array( 'by-silver-trumpet', 'B flat trumpet, silver plate, first valve trigger', 'brass', 'Voss', 'T-180', '2010', 'very-good', 520, 950, 'ines', 'both', 30, 1, 420, 1, 1, 10, 150, "Key: B flat\nBore: Medium-large\nFinish: Silver plate\nIncludes: Case and 7C mouthpiece", 'Small dent on the bell rim, does not affect playing.', 'Smooth valves, free slides and a clear, centred sound. A great upgrade from a student horn.', 0, 0 ),
		'vintage-cornet'   => array( 'by-vintage-cornet', 'Vintage cornet, brass, shepherd’s crook, display or play', 'brass', 'Voss', 'Bandmaster', '1940s', 'fair', 340, 0, 'ines', 'ship', 25, 1, 280, 0, 0, 0, 0, "Key: B flat\nFinish: Raw brass\nValves: Work, slightly slow", 'Patina throughout and a soldered brace. Valves would benefit from a clean.', 'Charming old cornet that still plays. Lovely on a shelf, better in a trad jazz band.', 0, 0 ),
		'concert-flute'    => array( 'by-concert-flute', 'Silver concert flute, open holes, B foot', 'woodwinds', 'Elmstead', 'F-300', '2016', 'excellent', 760, 1350, 'ines', 'both', 25, 1, 650, 1, 0, 0, 0, "Headjoint: Solid silver\nKeys: Open hole, offset G\nFoot: B foot\nService: Pads checked 2024", '', 'Responsive flute with a solid silver headjoint. Ready for an intermediate student or adult returner.', 0, 0 ),
		'violin-outfit'    => array( 'by-violin-outfit', '4/4 violin outfit with bow and case, set up by a luthier', 'orchestral-strings', 'Nordlicht', 'Student II', '2018', 'very-good', 650, 1100, 'rosa', 'both', 30, 1, 550, 1, 1, 8, 150, "Size: 4/4\nTop: Solid spruce\nBack: Solid maple\nIncludes: Bow, case, rosin", 'Small varnish chip near the chinrest.', 'Warm, even student violin. The bridge and soundpost were fitted by a luthier, and the strings are new. Try it at my studio in Denver.', 0, 0 ),
		'antique-violin'   => array( 'by-antique-violin', 'Antique German workshop violin, c. 1900, restored', 'orchestral-strings', 'Unlabelled (Saxony workshop)', '', 'c. 1900', 'good', 2400, 0, 'rosa', 'both', 60, 1, 2100, 1, 0, 0, 0, "Size: 4/4\nTop: Spruce, one-piece back\nRestoration: Seams reglued, new fingerboard 2021", 'Two old repaired cracks, both stable and documented.', 'A complex, singing violin with the depth that only age brings. Restored by a respected Denver luthier, with paperwork. Play-tests welcome.', 0, 1 ),
		'tube-combo'       => array( 'by-tube-combo', 'Studio bundle: 1x12 tube combo with two guitars', 'amps-effects', 'Greyfield', 'GC-30', '2016', 'good', 690, 0, 'mara', 'pickup', 0, 1, 600, 1, 0, 0, 0, "Amp: 30 W, 1x12, spring reverb\nGuitars: Offset electric and J-style bass\nTubes: Replaced 2023", 'The guitars have visible play wear. Amp has a torn corner on the tolex.', 'Everything you need to start a home studio in one pickup: the amp has sweet reverb and the guitars play well. Pickup only.', 0, 0 ),
		'pedalboard'       => array( 'by-pedalboard', 'Pedalboard with six pedals, power supply and cables', 'amps-effects', 'Assorted', '', '2021', 'very-good', 450, 780, 'mara', 'both', 25, 1, 380, 0, 0, 0, 0, "Pedals: Tuner, overdrive, fuzz, delay, reverb, looper\nPower: Isolated supply\nBoard: Aluminium with soft case", '', 'Plug in and play. Everything is cabled and powered, and the looper has never been used.', 0, 0 ),
		'direct-turntable' => array( 'by-direct-turntable', 'Direct-drive DJ turntable with new cartridge', 'dj-studio', 'Orbit Audio', 'DD-1200', '2013', 'very-good', 520, 0, 'jun', 'both', 40, 1, 450, 1, 0, 0, 0, "Drive: Direct\nPitch: ±8 and ±16\nCartridge: New, fitted 2024", 'Dust cover has light scratches.', 'Rock-solid deck with high torque. Stable pitch and smooth fader. One of a pair; ask if you want both.', 0, 0 ),
		'belt-turntable'   => array( 'by-belt-turntable', 'Belt-drive hi-fi turntable, silver, new belt', 'dj-studio', 'Orbit Audio', 'BT-2', '1984', 'good', 260, 0, 'jun', 'both', 30, 1, 220, 0, 0, 0, 0, "Drive: Belt\nSpeeds: 33 and 45\nCartridge: Moving magnet", 'Lid hinge is stiff.', 'Classic silver deck, serviced with a new belt. Lovely warm sound for a home listening setup.', 0, 0 ),
		'condenser-mic'    => array( 'by-condenser-mic', 'Vintage-style microphone collection (four mics)', 'dj-studio', 'Assorted', '', '2010s', 'very-good', 980, 0, 'theo', 'both', 35, 1, 850, 1, 0, 0, 0, "Included: Two ribbon-style, one condenser, one dynamic\nMounts: Shock mounts for all\nCase: Flight case", '', 'My vocal and room mic collection. All tested, quiet and working. Sold together.', 0, 0 ),
		'studio-monitors'  => array( 'by-studio-monitors', 'Pair of 5 in studio monitors with isolation pads', 'dj-studio', 'Orbit Audio', 'M5', '2020', 'excellent', 360, 520, 'theo', 'both', 30, 1, 300, 1, 0, 0, 0, "Drivers: 5 in woofer, 1 in tweeter\nInputs: XLR and TRS\nIncludes: Isolation pads", '', 'Clear, honest monitors from my mix room. Selling because I moved to larger speakers.', 0, 0 ),
		'parlour-acoustic' => array( 'by-parlour-acoustic', 'Parlour acoustic, all-mahogany, small and loud', 'acoustic-guitars', 'Marlowe & Pike', 'P-12', '2017', 'very-good', 310, 450, 'rosa', 'both', 30, 1, 0, 0, 0, 0, 0, "Body: Parlour\nTop: Mahogany\nNut width: 1.75 in", '', 'Lovely couch and travel guitar with a focused, woody voice.', 290, 0 ),
	);
}

/**
 * Demo services.
 *
 * @return array key => data.
 */
function boomyard_demo_services() {
	return array(
		'setup'      => array( 'callum', 'by-svc-setup', 'Guitar and bass setup, from restring to fret level', 'setups-repairs', 'Portland, OR', 1, 0, 1,
			'A good setup makes a cheap guitar play well and a great guitar play like it should. I adjust the neck, action, intonation and nut, clean and condition the fretboard, and polish the frets. Drop off at my workshop or book a pickup with your purchase.',
			array(
				'basic'    => array( 'Restring and adjust', 65, 2, "New strings\nNeck relief and action\nTune and stretch" ),
				'standard' => array( 'Full setup', 110, 3, "Everything in Restring and adjust\nIntonation\nNut slot check\nFret polish and board clean\nElectronics clean" ),
				'premium'  => array( 'Setup and fret level', 260, 7, "Everything in Full setup\nFret level, crown and polish\nBuzz-free low action\nBefore and after report" ),
			)
		),
		'inspection' => array( 'callum', 'by-svc-inspection', 'Pre-purchase guitar inspection before you buy used', 'inspections', 'Portland, OR', 1, 1, 1,
			'Buying a used guitar? I check neck straightness, fret wear, cracks, repairs, electronics and originality, then tell you plainly what it needs and whether the price is fair. In person at a play-test, or over video.',
			array(
				'basic'    => array( 'Video check', 45, 1, "30-minute video call during your play-test\nWhat to look at, live" ),
				'standard' => array( 'Meet at the play-test', 75, 1, "I come to the play-test in Portland\nHands-on check\nVerbal verdict on condition and price" ),
				'premium'  => array( 'Written report', 120, 2, "Hands-on check\nWritten report with photos\nRepair estimate if needed" ),
			)
		),
		'piano'      => array( 'hana', 'by-svc-piano', 'Piano tuning and used piano inspection', 'piano-tuning', 'Austin, TX', 0, 1, 0,
			'Tuning, pitch raises and light regulation for uprights and grands. Thinking of buying a used piano? I check the pinblock, soundboard, action and hammers before you pay for movers.',
			array(
				'basic'    => array( 'Tuning', 140, 0, "Fine tuning to A440\nMinor fixes" ),
				'standard' => array( 'Pitch raise and tuning', 220, 0, "Pitch raise for pianos left untuned\nFine tuning\nSticking key fixes" ),
				'premium'  => array( 'Used piano inspection', 160, 0, "Full inspection before you buy\nPinblock and soundboard check\nWritten notes and a fair-price opinion" ),
			)
		),
		'brass'      => array( 'dev', 'by-svc-brass', 'Saxophone, flute and brass service and repad', 'wind-repair', 'Chicago, IL', 1, 0, 1,
			'From a quick leak check to a full overhaul. I photograph every pad I replace and give a fixed quote before starting.',
			array(
				'basic'    => array( 'Clean and check', 70, 2, "Leak test\nOil keys and valves\nClean and adjust" ),
				'standard' => array( 'Service', 150, 5, "Everything in Clean and check\nReplace worn pads and corks\nRegulation" ),
				'premium'  => array( 'Overhaul', 420, 14, "Full repad\nDent work on brass\nChemical clean\nPlay-tested and adjusted" ),
			)
		),
		'drums'      => array( 'oskar', 'by-svc-drums', 'Drum kit tuning and head change, at your space', 'drum-tuning', 'Seattle, WA', 0, 1, 0,
			'I tune kits for studio and stage and teach you how to keep them there. Bring heads or I supply them at cost.',
			array(
				'basic'    => array( 'Tune', 60, 0, "Tune all drums\nFix rattles" ),
				'standard' => array( 'Tune and heads', 120, 0, "Fit new heads (supplied at cost)\nTune and seat\nHardware check" ),
				'premium'  => array( 'Studio prep', 220, 0, "New heads\nMuffling and tuning for your session\nTwo hours on call during the session" ),
			)
		),
		'lessons'    => array( 'priya', 'by-svc-lessons', 'Trial lessons and help choosing your first good instrument', 'lessons', 'Denver, CO', 1, 1, 1,
			'I teach guitar and piano to beginners and returning players. I also come along to play-tests so you can hear the instrument played and get an honest second opinion.',
			array(
				'basic'    => array( 'Trial lesson', 30, 0, "45-minute lesson\nPlan for your first month" ),
				'standard' => array( 'Four lessons', 160, 0, "Four 45-minute lessons\nPractice plan and materials" ),
				'premium'  => array( 'Buying help', 90, 0, "I join your play-test\nPlay the instrument for you\nHonest advice on fit and price" ),
			)
		),
	);
}

/**
 * Sample completed deals with reviews: [kind, item key, buyer, days ago, amount, buyer review [stars, text], seller review [stars, text], package].
 *
 * @return array
 */
function boomyard_demo_completed() {
	return array(
		array( 'buy', 'cymbal-set', 'riley', 38, 400, array( 5, 'Exactly as described and packed like they were made of glass. My son has not stopped playing since.' ), array( 5, 'Paid right away and confirmed delivery the same day. Easy deal.' ) ),
		array( 'offer', 'parlour-acoustic', 'sam', 26, 290, array( 5, 'Rosa answered every question and sent extra photos of the neck. The guitar is lovely.' ), array( 5, 'Friendly, fair offer and quick payment.' ) ),
		array( 'rental', 'archtop-electric', 'alex', 55, 54, array( 5, 'Rented it for a wedding gig. Set up perfectly and Mara even threw in a spare set of strings.' ), array( 5, 'Brought it back spotless. Welcome back any time.' ) ),
		array( 'rental', 'analog-synth', 'jordan', 44, 75, array( 4, 'Great synth and clear instructions. Pickup took a bit to arrange but Theo was flexible.' ), array( 5, 'Careful renter, returned on time.' ) ),
		array( 'rental', 'violin-outfit', 'riley', 70, 56, array( 5, 'Perfect way to see if my daughter would stick with it. She did, and we are now looking at buying.' ), array( 5, 'Returned in the same condition with a thank-you card!' ) ),
		array( 'rental', 'alto-sax', 'jordan', 63, 100, array( 5, 'The horn played better than my school one. Ines gave me a reed and tips too.' ), array( 5, 'Lovely young player, looked after the horn.' ) ),
		array( 'rental', 'sstyle-flame', 'sam', 31, 36, array( 4, 'Played great. A little more neck wear than I expected from the photos, but still a good rental.' ), array( 5, 'Smooth as always, thanks Sam.' ) ),
		array( 'rental', 'silver-trumpet', 'sam', 18, 30, array( 5, 'Valves are like butter. Ines is great to deal with.' ), array( 5, 'On time and careful.' ) ),
		array( 'rental', 'five-piece-kit', 'alex', 22, 60, array( 5, 'Jun helped me load it and tuned it before I left. Sounded huge on the recording.' ), array( 4, 'Returned with one missing wing nut, replaced right away. All good.' ) ),
		array( 'service', 'setup', 'sam', 90, 110, array( 5, 'My old guitar plays like new. Callum explained everything he changed.' ), array( 5, 'Dropped off and picked up on time.' ), 'standard' ),
		array( 'service', 'setup', 'alex', 47, 260, array( 5, 'The fret level fixed a buzz two other shops could not. Worth every cent.' ), array( 5, 'Great customer.' ), 'premium' ),
		array( 'service', 'inspection', 'riley', 12, 75, array( 5, 'Callum spotted a hidden neck repair and saved me from overpaying. Brilliant service.' ), array( 5, 'Clear about what she wanted to know.' ), 'standard' ),
		array( 'service', 'piano', 'alex', 75, 160, array( 5, 'Hana inspected a used upright before I bought it and gave me a fair price to offer. Then she tuned it.' ), array( 5, 'Lovely to work with.' ), 'premium' ),
		array( 'service', 'piano', 'jordan', 20, 140, array( 4, 'Good tuning, arrived a little late but called ahead.' ), array( 5, 'Easy appointment.' ), 'basic' ),
		array( 'service', 'brass', 'jordan', 35, 150, array( 5, 'My sax had a leak nobody could find. Dev found it and sent photos of the pads he replaced.' ), array( 5, 'Clear about the problem, quick to approve the quote.' ), 'standard' ),
		array( 'service', 'drums', 'riley', 16, 120, array( 5, 'Our garage kit finally sounds like a real kit. Oskar taught my son how to tune it too.' ), array( 5, 'Great family, great drummer.' ), 'standard' ),
		array( 'service', 'lessons', 'riley', 52, 30, array( 5, 'Patient, fun and organised. Booked four more.' ), array( 5, 'Lovely student.' ), 'basic' ),
		array( 'service', 'lessons', 'sam', 9, 90, array( 5, 'Priya came to a play-test with me and played the guitar so I could hear it from the front. Bought it with confidence.' ), array( 5, 'Fun afternoon!' ), 'premium' ),
	);
}

/**
 * Run the demo setup.
 *
 * @param bool $with_reviews Add sample deals and reviews.
 */
function boomyard_run_setup( $with_reviews = true ) {
	global $wpdb;
	boomyard_core_install_tables();
	boomyard_core_add_roles();
	boomyard_register_content_types();

	// Families and skills.
	$fam_ids = array();
	foreach ( boomyard_demo_categories() as $slug => $f ) {
		$exists = get_term_by( 'slug', $slug, 'by_category' );
		if ( $exists ) {
			$fam_ids[ $slug ] = $exists->term_id;
			continue;
		}
		$t = wp_insert_term( $f[0], 'by_category', array( 'slug' => $slug, 'description' => $f[1], 'parent' => $f[2] ? (int) ( $fam_ids[ $f[2] ] ?? 0 ) : 0 ) );
		if ( ! is_wp_error( $t ) ) {
			$fam_ids[ $slug ] = $t['term_id'];
		}
	}
	$skill_ids = array();
	foreach ( boomyard_demo_skills() as $slug => $s ) {
		$exists = get_term_by( 'slug', $slug, 'by_skill' );
		if ( $exists ) {
			$skill_ids[ $slug ] = $exists->term_id;
			continue;
		}
		$t = wp_insert_term( $s[0], 'by_skill', array( 'slug' => $slug, 'description' => $s[1] ) );
		if ( ! is_wp_error( $t ) ) {
			$skill_ids[ $slug ] = $t['term_id'];
		}
	}

	// Members.
	$pass = get_option( 'boomyard_demo_password' );
	if ( ! $pass ) {
		$pass = wp_generate_password( 14, false );
		update_option( 'boomyard_demo_password', $pass );
	}
	$users = array();
	foreach ( boomyard_demo_members() as $key => $m ) {
		$email = 'demo-' . $key . '@example.com';
		$u     = get_user_by( 'email', $email );
		if ( $u ) {
			$users[ $key ] = $u->ID;
			continue;
		}
		$id = wp_insert_user(
			array(
				'user_login'      => 'demo_' . $key,
				'user_email'      => $email,
				'user_pass'       => $pass,
				'display_name'    => $m[0],
				'first_name'      => strtok( $m[0], ' ' ),
				'role'            => $m[1],
				'user_registered' => 'kit' === $key ? gmdate( 'Y-m-d H:i:s' ) : gmdate( 'Y-m-d H:i:s', time() - wp_rand( 200, 900 ) * DAY_IN_SECONDS ),
			)
		);
		if ( is_wp_error( $id ) ) {
			continue;
		}
		$users[ $key ] = $id;
		update_user_meta( $id, '_by_demo', 1 );
		update_user_meta( $id, '_by_city', $m[2] );
		update_user_meta( $id, '_by_shop', $m[3] );
		update_user_meta( $id, '_by_tagline', $m[4] );
		update_user_meta( $id, '_by_bio', $m[5] );
		update_user_meta( $id, '_by_verified', $m[6] );
		if ( 'pending' === $m[6] ) {
			update_user_meta( $id, '_by_phone_private', '+1 512 555 0142' );
			update_user_meta( $id, '_by_verify_requested', gmdate( 'Y-m-d H:i:s', time() - DAY_IN_SECONDS ) );
		}
		if ( $m[7] ) {
			update_user_meta( $id, '_by_reply_hours', $m[7] );
		}
		update_user_meta( $id, '_by_notify', array( 'messages' => 0, 'deals' => 0 ) );
	}

	// Listings.
	$listing_ids = array();
	$i           = 0;
	foreach ( boomyard_demo_listings() as $key => $l ) {
		++$i;
		$found = get_posts( array( 'post_type' => 'by_listing', 'post_status' => 'any', 'meta_key' => '_by_demo_key', 'meta_value' => $key, 'fields' => 'ids', 'numberposts' => 1 ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( $found ) {
			$listing_ids[ $key ] = $found[0];
			continue;
		}
		if ( empty( $users[ $l[9] ] ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'by_listing',
				'post_status'  => 'publish',
				'post_title'   => $l[1],
				'post_content' => $l[20],
				'post_excerpt' => wp_trim_words( $l[20], 28, '…' ),
				'post_author'  => $users[ $l[9] ],
				'post_date'    => gmdate( 'Y-m-d H:i:s', time() - ( 2 + $i * 19 ) * HOUR_IN_SECONDS ),
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		$listing_ids[ $key ] = $id;
		$meta                = array(
			'demo_key'   => $key,
			'maker'      => $l[3],
			'model'      => $l[4],
			'year'       => $l[5],
			'condition'  => $l[6],
			'price'      => $l[7],
			'orig_price' => $l[8],
			'city'       => boomyard_demo_members()[ $l[9] ][2],
			'fulfil'     => $l[10],
			'ship_cost'  => $l[11],
			'offers'     => $l[12],
			'min_offer'  => $l[13],
			'playtest'   => $l[14],
			'rental'     => $l[15],
			'rent_day'   => $l[16],
			'deposit'    => $l[17],
			'specs'      => $l[18],
			'flaws'      => $l[19],
			'inspected'  => $l[22],
			'views'      => 40 + ( $i * 37 ) % 260,
			'saves'      => ( $i * 7 ) % 23,
		);
		foreach ( $meta as $k => $v ) {
			update_post_meta( $id, '_by_' . $k, $v );
		}
		if ( $l[21] ) {
			update_post_meta( $id, '_by_sold', 1 );
			update_post_meta( $id, '_by_sold_price', $l[21] );
			update_post_meta( $id, '_by_sold_at', gmdate( 'Y-m-d H:i:s', time() - 20 * DAY_IN_SECONDS ) );
		}
		wp_set_object_terms( $id, array( (int) $fam_ids[ $l[2] ] ), 'by_category' );
		wp_set_object_terms( $id, array( $l[3] ), 'by_make' );
		$img = boomyard_demo_attachment( $l[0] . '.jpg', $l[1], $id );
		if ( $img ) {
			set_post_thumbnail( $id, $img );
		}
	}

	// A listing waiting in the moderation queue, from a brand-new member.
	if ( ! empty( $users['kit'] ) && ! get_posts( array( 'post_type' => 'by_listing', 'post_status' => 'any', 'meta_key' => '_by_demo_key', 'meta_value' => 'pending-amp', 'fields' => 'ids' ) ) ) { // phpcs:ignore WordPress.DB.SlowDBQuery
		$pid = wp_insert_post(
			array(
				'post_type'    => 'by_listing',
				'post_status'  => 'pending',
				'post_title'   => 'Practice amp, barely used, quick sale',
				'post_content' => 'Selling my practice amp, barely used. Quick sale, I am moving next week. Text me on WhatsApp to arrange, can ship anywhere if you pay a deposit first.',
				'post_author'  => $users['kit'],
			)
		);
		foreach ( array( 'demo_key' => 'pending-amp', 'price' => 45, 'condition' => 'excellent', 'city' => 'Boise, ID', 'fulfil' => 'ship', 'ship_cost' => 20 ) as $k => $v ) {
			update_post_meta( $pid, '_by_' . $k, $v );
		}
		wp_set_object_terms( $pid, array( (int) $fam_ids['amps-effects'] ), 'by_category' );
	}

	// Services.
	$service_ids = array();
	foreach ( boomyard_demo_services() as $key => $s ) {
		$found = get_posts( array( 'post_type' => 'by_service', 'post_status' => 'any', 'meta_key' => '_by_demo_key', 'meta_value' => $key, 'fields' => 'ids', 'numberposts' => 1 ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( $found ) {
			$service_ids[ $key ] = $found[0];
			continue;
		}
		if ( empty( $users[ $s[0] ] ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'by_service',
				'post_status'  => 'publish',
				'post_title'   => $s[2],
				'post_content' => $s[8],
				'post_excerpt' => wp_trim_words( $s[8], 26, '…' ),
				'post_author'  => $users[ $s[0] ],
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		$service_ids[ $key ] = $id;
		$pk                  = array();
		foreach ( $s[9] as $tier => $p ) {
			$pk[ $tier ] = array( 'name' => $p[0], 'price' => $p[1], 'days' => $p[2], 'includes' => $p[3] );
		}
		update_post_meta( $id, '_by_demo_key', $key );
		update_post_meta( $id, '_by_packages', $pk );
		update_post_meta( $id, '_by_from', min( wp_list_pluck( $pk, 'price' ) ) );
		update_post_meta( $id, '_by_area', $s[4] );
		update_post_meta( $id, '_by_dropoff', $s[5] );
		update_post_meta( $id, '_by_onsite', $s[6] );
		update_post_meta( $id, '_by_remote', $s[7] );
		wp_set_object_terms( $id, array( (int) $skill_ids[ $s[3] ] ), 'by_skill' );
		$img = boomyard_demo_attachment( $s[1] . '.jpg', $s[2], $id );
		if ( $img ) {
			set_post_thumbnail( $id, $img );
		}
	}

	// Sample deals, reviews and messages.
	if ( $with_reviews && ! get_option( 'boomyard_demo_deals_done' ) ) {
		boomyard_demo_deals( $users, $listing_ids, $service_ids );
		update_option( 'boomyard_demo_deals_done', 1 );
	}

	// A sample report and the pages, posts and menus.
	if ( ! empty( $users['sam'] ) && ! empty( $listing_ids['sstyle-pearl'] ) && ! $wpdb->get_var( 'SELECT id FROM ' . boomyard_table( 'reports' ) . ' LIMIT 1' ) ) { // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery
		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			boomyard_table( 'reports' ),
			array(
				'object_type' => 'listing',
				'object_id'   => $listing_ids['sstyle-pearl'],
				'reporter_id' => $users['sam'],
				'reason'      => 'misdescribed',
				'details'     => 'At the play-test the neck pickup crackled. That is not in the listing. The seller said she would fix it, so maybe just a check.',
				'status'      => 'open',
				'created_at'  => gmdate( 'Y-m-d H:i:s', time() - 5 * HOUR_IN_SECONDS ),
			)
		);
	}
	$page_ids = boomyard_demo_pages();
	boomyard_demo_posts();
	boomyard_demo_menus( $page_ids, $fam_ids );

	update_option( 'boomyard_test_payments', get_option( 'boomyard_test_payments', 1 ) );
	update_option( 'boomyard_demo_done', 1 );
	delete_transient( 'by_price_guide' );
	flush_rewrite_rules();
}

/**
 * Create a demo deal with history.
 *
 * @param array $a kind, item, buyer, seller, status, amount, days_ago, extra meta.
 * @return int
 */
function boomyard_demo_make_deal( $a ) {
	$item  = get_post( $a['item'] );
	$kinds = boomyard_deal_kinds();
	$when  = time() - $a['days'] * DAY_IN_SECONDS;
	$id    = wp_insert_post(
		array(
			'post_type'   => 'by_deal',
			'post_status' => 'publish',
			'post_title'  => $kinds[ $a['kind'] ] . ': ' . $item->post_title,
			'post_author' => $a['buyer'],
			'post_date'   => gmdate( 'Y-m-d H:i:s', $when ),
		)
	);
	$meta = array_merge(
		array(
			'kind'   => $a['kind'],
			'item'   => $a['item'],
			'buyer'  => $a['buyer'],
			'seller' => (int) $item->post_author,
			'amount' => $a['amount'],
			'total'  => $a['amount'],
			'status' => $a['status'],
			'fee'    => $a['amount'] > 0 ? boomyard_fee_for( $a['amount'], 'service' === $a['kind'] ? 'service' : 'buy' ) : 0,
			'demo'   => 1,
		),
		$a['meta'] ?? array()
	);
	foreach ( $meta as $k => $v ) {
		update_post_meta( $id, '_by_' . $k, $v );
	}
	$path = array( 'requested' );
	if ( in_array( $a['status'], array( 'accepted', 'paid', 'shipped', 'completed' ), true ) ) {
		$path[] = 'accepted';
	}
	if ( in_array( $a['status'], array( 'paid', 'shipped', 'completed' ), true ) && 'playtest' !== $a['kind'] ) {
		$path[] = 'paid';
	}
	if ( in_array( $a['status'], array( 'shipped', 'completed' ), true ) && 'playtest' !== $a['kind'] ) {
		$path[] = 'shipped';
	}
	if ( 'completed' === $a['status'] ) {
		$path[] = 'completed';
	}
	if ( 'countered' === $a['status'] ) {
		$path[] = 'countered';
	}
	$log = array();
	foreach ( $path as $n => $s ) {
		$log[] = array(
			't' => gmdate( 'Y-m-d H:i:s', $when + $n * 9 * HOUR_IN_SECONDS ),
			's' => $s,
			'a' => 'requested' === $s || 'completed' === $s || 'paid' === $s ? $a['buyer'] : (int) $item->post_author,
			'n' => '',
		);
	}
	update_post_meta( $id, '_by_log', $log );
	if ( 'shipped' === $a['status'] ) {
		update_post_meta( $id, '_by_shipped_at', gmdate( 'Y-m-d H:i:s', time() - HOUR_IN_SECONDS ) );
	}
	return $id;
}

/**
 * Insert a message with a set time.
 *
 * @param int    $from   Sender.
 * @param int    $to     Recipient.
 * @param int    $obj    Item.
 * @param string $body   Text.
 * @param int    $ago    Minutes ago.
 * @param bool   $read   Read.
 * @param string $kind   text|event.
 * @param int    $deal   Deal.
 */
function boomyard_demo_message( $from, $to, $obj, $body, $ago, $read = true, $kind = 'text', $deal = 0 ) {
	global $wpdb;
	$t = gmdate( 'Y-m-d H:i:s', time() - $ago * MINUTE_IN_SECONDS );
	$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		boomyard_table( 'messages' ),
		array(
			'thread'       => boomyard_thread_key( $obj, $from, $to ),
			'object_id'    => $obj,
			'deal_id'      => $deal,
			'sender_id'    => $from,
			'recipient_id' => $to,
			'body'         => $body,
			'kind'         => $kind,
			'created_at'   => $t,
			'read_at'      => $read ? $t : null,
		)
	);
}

/**
 * Sample deals in every state, reviews and message threads.
 *
 * @param array $u Users.
 * @param array $l Listings.
 * @param array $s Services.
 */
function boomyard_demo_deals( $u, $l, $s ) {
	global $wpdb;
	$sample = array();
	foreach ( boomyard_demo_completed() as $row ) {
		$item = 'service' === $row[0] ? ( $s[ $row[1] ] ?? 0 ) : ( $l[ $row[1] ] ?? 0 );
		if ( ! $item || empty( $u[ $row[2] ] ) ) {
			continue;
		}
		$extra = array();
		if ( 'service' === $row[0] ) {
			$extra = array( 'package' => $row[7], 'date' => gmdate( 'Y-m-d', time() - ( $row[3] - 2 ) * DAY_IN_SECONDS ) );
		} elseif ( 'rental' === $row[0] ) {
			$extra = array( 'start' => gmdate( 'Y-m-d', time() - ( $row[3] - 3 ) * DAY_IN_SECONDS ), 'end' => gmdate( 'Y-m-d', time() - ( $row[3] - 5 ) * DAY_IN_SECONDS ), 'days' => 3, 'fulfil' => 'pickup' );
		} else {
			$extra = array( 'fulfil' => 'ship' );
		}
		$deal   = boomyard_demo_make_deal(
			array(
				'kind'   => $row[0],
				'item'   => $item,
				'buyer'  => $u[ $row[2] ],
				'status' => 'completed',
				'amount' => $row[4],
				'days'   => $row[3],
				'meta'   => $extra,
			)
		);
		$seller = (int) get_post_field( 'post_author', $item );
		$when   = time() - ( $row[3] - 4 ) * DAY_IN_SECONDS;
		foreach ( array( array( $u[ $row[2] ], $seller, $row[5], 'service' === $row[0] ? 'pro' : 'seller' ), array( $seller, $u[ $row[2] ], $row[6], 'buyer' ) ) as $rv ) {
			$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				boomyard_table( 'reviews' ),
				array(
					'deal_id'     => $deal,
					'object_id'   => $item,
					'reviewer_id' => $rv[0],
					'reviewee_id' => $rv[1],
					'role'        => $rv[3],
					'rating'      => $rv[2][0],
					'body'        => $rv[2][1],
					'status'      => 'approved',
					'created_at'  => gmdate( 'Y-m-d H:i:s', $when ),
				)
			);
			$sample[] = (int) $wpdb->insert_id;
		}
		update_user_meta( $seller, '_by_sales', (int) get_user_meta( $seller, '_by_sales', true ) + 1 );
	}
	update_option( 'boomyard_demo_reviews', $sample );
	foreach ( $u as $uid ) {
		boomyard_recalc_rating( $uid );
	}

	// Open deals so every dashboard has something to do.
	if ( ! empty( $l['sstyle-pearl'] ) ) {
		$d = boomyard_demo_make_deal( array( 'kind' => 'offer', 'item' => $l['sstyle-pearl'], 'buyer' => $u['sam'], 'status' => 'requested', 'amount' => 470, 'days' => 0, 'meta' => array( 'fulfil' => 'pickup', 'total' => 470 ) ) );
		boomyard_demo_message( $u['sam'], $u['mara'], $l['sstyle-pearl'], 'Hi Mara, I played this at the shop on Saturday. Would you take $470 if I pick it up?', 300, true );
		boomyard_demo_message( $u['mara'], $u['sam'], $l['sstyle-pearl'], 'Hi Sam! Good to see you again. I had the neck pickup crackle fixed on Monday, it was a loose ground. Let me think about the price.', 240, true );
		boomyard_demo_message( $u['sam'], $u['mara'], $l['sstyle-pearl'], 'Sam Whitley offered $470 for HSS electric with pearl pickguard, locking tuners.', 200, false, 'event', $d );
	}
	if ( ! empty( $l['stage-keys'] ) ) {
		$d = boomyard_demo_make_deal( array( 'kind' => 'playtest', 'item' => $l['stage-keys'], 'buyer' => $u['alex'], 'status' => 'accepted', 'amount' => 0, 'days' => 1, 'meta' => array( 'date' => gmdate( 'Y-m-d', time() + 3 * DAY_IN_SECONDS ), 'slot' => '14:00' ) ) );
		boomyard_demo_message( $u['alex'], $u['theo'], $l['stage-keys'], 'Could I come and try the Stage 76 on Thursday afternoon? I mostly play piano sounds.', 1500, true );
		boomyard_demo_message( $u['theo'], $u['alex'], $l['stage-keys'], 'Thursday at 2 works. I will have it set up with the piano patches and a sustain pedal.', 1380, false );
	}
	if ( ! empty( $l['vintage-cornet'] ) ) {
		$d = boomyard_demo_make_deal( array( 'kind' => 'buy', 'item' => $l['vintage-cornet'], 'buyer' => $u['jordan'], 'status' => 'shipped', 'amount' => 340, 'days' => 3, 'meta' => array( 'fulfil' => 'ship', 'ship' => 25, 'total' => 365, 'carrier' => 'USPS', 'tracking' => '9400 1000 0000 0000 0000 00' ) ) );
		update_post_meta( $l['vintage-cornet'], '_by_reserved', $d );
		boomyard_demo_message( $u['ines'], $u['jordan'], $l['vintage-cornet'], 'It is on its way, wrapped in two layers of bubble wrap. Enjoy it!', 90, false );
	}
	if ( ! empty( $s['inspection'] ) ) {
		boomyard_demo_make_deal( array( 'kind' => 'service', 'item' => $s['inspection'], 'buyer' => $u['alex'], 'status' => 'requested', 'amount' => 45, 'days' => 0, 'meta' => array( 'package' => 'basic', 'date' => gmdate( 'Y-m-d', time() + 4 * DAY_IN_SECONDS ) ) ) );
	}
	if ( ! empty( $l['antique-violin'] ) ) {
		boomyard_demo_message( $u['riley'], $u['rosa'], $l['antique-violin'], 'Is the restoration paperwork from the luthier included? My daughter is moving up to a full-size instrument.', 2900, true );
		boomyard_demo_message( $u['rosa'], $u['riley'], $l['antique-violin'], 'Yes, the invoice and photos from 2021 come with it. You are welcome to bring her teacher to the play-test.', 2700, true );
	}
}

/**
 * Pages.
 *
 * @return array key => ID.
 */
function boomyard_demo_pages() {
	$pages = (array) get_option( 'boomyard_pages', array() );
	$defs  = array(
		'home'      => array( __( 'Home', 'boomyard-core' ), '', '' ),
		'journal'   => array( __( 'Journal', 'boomyard-core' ), '', '' ),
		'account'   => array( boomyard_page_keys()['account'], '[boomyard_account]', 'page-templates/template-app.php' ),
		'dashboard' => array( boomyard_page_keys()['dashboard'], '[boomyard_dashboard]', 'page-templates/template-app.php' ),
		'sell'      => array( boomyard_page_keys()['sell'], '[boomyard_sell]', 'page-templates/template-app.php' ),
		'how'       => array( boomyard_page_keys()['how'], '<p>Boomyard is a marketplace for pre-owned instruments, run for players by players. Sellers list what they no longer play, buyers try before they buy, and local pros check, set up and service instruments along the way.</p>', 'page-templates/template-how.php' ),
		'pricing'   => array( boomyard_page_keys()['pricing'], '<p>Listing on Boomyard is free. Sellers pay a fee only when an instrument sells, and buyers pay the price they see plus any shipping. Below are our fees and a live guide to what used instruments sell for on Boomyard.</p>', 'page-templates/template-pricing.php' ),
		'compare'   => array( boomyard_page_keys()['compare'], '<p>Put up to four used instruments side by side: price, condition, year, delivery, whether you can try it first, and how the seller is rated.</p>', 'page-templates/template-compare.php' ),
		'reviews'   => array( boomyard_page_keys()['reviews'], '<p>Every review on Boomyard comes from a completed deal. Buyers review sellers and pros, and sellers review buyers, so everyone knows who they are dealing with.</p>', 'page-templates/template-reviews.php' ),
		'booking'   => array( boomyard_page_keys()['booking'], '<p>Hear it, hold it and play it before you pay. Book a free play-test with the seller, rent an instrument for a few days, or have a local pro check it for you.</p>', 'page-templates/template-booking.php' ),
		'safety'    => array( boomyard_page_keys()['safety'], boomyard_demo_safety_content(), '' ),
	);
	$ids   = array();
	foreach ( $defs as $key => $d ) {
		if ( ! empty( $pages[ $key ] ) && get_post( $pages[ $key ] ) && 'trash' !== get_post_status( $pages[ $key ] ) ) {
			$ids[ $key ] = (int) $pages[ $key ];
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $d[0],
				'post_content' => $d[1],
				'post_name'    => array(
					'home'      => 'home',
					'journal'   => 'journal',
					'account'   => 'account',
					'dashboard' => 'dashboard',
					'sell'      => 'sell',
					'how'       => 'how-it-works',
					'pricing'   => 'fees-and-price-guide',
					'compare'   => 'compare-used-instruments',
					'reviews'   => 'reviews',
					'booking'   => 'book-a-play-test',
					'safety'    => 'trust-and-safety',
				)[ $key ],
			)
		);
		if ( $d[2] ) {
			update_post_meta( $id, '_wp_page_template', $d[2] );
		}
		$ids[ $key ] = $id;
	}
	update_option( 'boomyard_pages', $ids );
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ids['home'] );
	update_option( 'page_for_posts', $ids['journal'] );
	return $ids;
}

/**
 * Trust and safety page content.
 *
 * @return string
 */
function boomyard_demo_safety_content() {
	return '<h2>Pay on Boomyard, always</h2><p>When you pay through Boomyard, your money is held until you confirm the instrument arrived as described. If it did not, report a problem within the inspection window and the payment stays held while our support team sorts it out. We never ask you to pay by wire, gift card or crypto, and neither should a seller.</p>'
		. '<h2>Contact details stay hidden until you agree a deal</h2><p>Phone numbers, emails and links are hidden in messages until a deal is accepted. It keeps conversations on Boomyard, where we can help if something goes wrong.</p>'
		. '<h2>Meeting for a play-test</h2><ul><li>Meet in a public place or a shop when you can, and bring a friend.</li><li>Do not carry cash. Pay through Boomyard after you have played it.</li><li>Check the serial number against the listing photos.</li></ul>'
		. '<h2>What we check</h2><p>A moderator reviews every new listing and service before it goes live. We look for stolen or counterfeit instruments, misleading photos and attempts to take payment elsewhere. Members can request an ID check for a verified badge.</p>'
		. '<h2>Not allowed</h2><p>Instruments you do not own, items made from protected species without paperwork (such as some rosewoods and ivory), counterfeits, and anything not related to making music.</p>'
		. '<h2>Report something</h2><p>Use “Report this” on any listing, service or profile. A moderator looks at every report within one working day.</p>';
}

/**
 * Journal posts.
 */
function boomyard_demo_posts() {
	$posts = array(
		'used-guitar-checklist' => array(
			'by-journal-guitar.jpg',
			'How to check a used guitar before you buy: a 10-minute checklist',
			'<p>You can learn most of what you need to know about a used guitar in ten minutes, without tools. Here is what to look at during a play-test, in order.</p><h2>1. Sight down the neck</h2><p>Hold the guitar like a rifle and look from the headstock towards the body. A slight dip in the middle is normal. A twist, a hump near the body, or a neck bowed like a banana needs a luthier.</p><h2>2. Look at the frets</h2><p>Grooves under the strings in the first five frets mean wear. Light wear is fine; deep grooves mean a fret level soon.</p><h2>3. Check for cracks and repairs</h2><p>Look around the headstock join, the heel and, on acoustics, the top near the bridge. A well-done repair is not a deal-breaker, but it should be in the listing and in the price.</p><h2>4. Play every fret on every string</h2><p>Listen for buzzes and dead spots. Then check tuning up the neck at the 12th fret.</p><h2>5. Electronics</h2><p>Turn every knob and flick every switch while playing. Crackles usually mean a cheap fix, but they are a fair point for an offer.</p><p>Not sure? Book a pre-purchase inspection with a pro on Boomyard. They will join your play-test or check it over video.</p>',
		),
		'used-piano-buying' => array(
			'by-journal-piano.jpg',
			'Buying a used piano: what a tuner checks before you pay for movers',
			'<p>A free piano is rarely free once you add moving and repairs. Before you book movers, here is what a piano technician looks at.</p><h2>The pinblock</h2><p>If the tuning pins are loose, the piano will not hold a tune. A technician feels the torque on several pins.</p><h2>Soundboard and bridges</h2><p>Small cracks in the soundboard are common. Cracked bridges, or a soundboard that has lost its crown, are expensive.</p><h2>Action and hammers</h2><p>Deep grooves in the hammers, sticking keys and uneven touch can all be fixed, but they add up.</p><h2>Pitch</h2><p>A piano left untuned for years may need a pitch raise before a normal tuning. Budget for it.</p><p>On Boomyard, you can book a used piano inspection with a local tuner and send them to the seller before you commit.</p>',
		),
		'guitar-setup-cost' => array(
			'by-journal-workshop.jpg',
			'What a guitar setup costs, and when a used guitar needs one',
			'<p>Almost every used guitar benefits from a setup. It is the cheapest way to make an instrument play better.</p><h2>What a setup includes</h2><p>A luthier adjusts neck relief, string height and intonation, checks the nut, cleans the fretboard and polishes the frets. Expect around $90 to $130 for a full setup.</p><h2>When you need more</h2><p>If strings buzz even with a good setup, the frets may need levelling, which costs more. Ask a pro to check before you buy so you can factor it into your offer.</p><h2>Rent first, then decide</h2><p>Many sellers on Boomyard offer rent-to-try. Play the guitar for a few days, and if you buy it, the rent comes off the price.</p>',
		),
	);
	$n = 0;
	foreach ( $posts as $slug => $p ) {
		++$n;
		if ( get_page_by_path( $slug, OBJECT, 'post' ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $p[1],
				'post_content' => $p[2],
				'post_excerpt' => wp_trim_words( wp_strip_all_tags( $p[2] ), 26, '…' ),
				'post_date'    => gmdate( 'Y-m-d H:i:s', time() - $n * 6 * DAY_IN_SECONDS ),
			)
		);
		$img = boomyard_demo_attachment( $p[0], $p[1], $id );
		if ( $img ) {
			set_post_thumbnail( $id, $img );
		}
	}
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello ) {
		wp_delete_post( $hello->ID, true );
	}
	$sample = get_page_by_path( 'sample-page' );
	if ( $sample ) {
		wp_delete_post( $sample->ID, true );
	}
}

/**
 * Menus.
 *
 * @param array $page_ids Pages.
 * @param array $fam_ids  Families.
 */
function boomyard_demo_menus( $page_ids, $fam_ids ) {
	$locations = (array) get_theme_mod( 'nav_menu_locations', array() );
	$make      = static function ( $name ) {
		$menu = wp_get_nav_menu_object( $name );
		if ( $menu ) {
			return array( $menu->term_id, false );
		}
		return array( wp_create_nav_menu( $name ), true );
	};
	$page      = static function ( $menu, $id, $title = '' ) {
		wp_update_nav_menu_item( $menu, 0, array( 'menu-item-object-id' => $id, 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish', 'menu-item-title' => $title ) );
	};
	$custom    = static function ( $menu, $url, $title, $parent = 0 ) {
		return wp_update_nav_menu_item( $menu, 0, array( 'menu-item-url' => $url, 'menu-item-title' => $title, 'menu-item-status' => 'publish', 'menu-item-type' => 'custom', 'menu-item-parent-id' => $parent ) );
	};
	$term      = static function ( $menu, $id, $parent = 0 ) {
		return wp_update_nav_menu_item( $menu, 0, array( 'menu-item-object-id' => $id, 'menu-item-object' => 'by_category', 'menu-item-type' => 'taxonomy', 'menu-item-status' => 'publish', 'menu-item-parent-id' => $parent ) );
	};

	list( $primary, $new ) = $make( 'Boomyard primary' );
	if ( $new ) {
		$top = $custom( $primary, get_post_type_archive_link( 'by_listing' ), __( 'Instruments', 'boomyard-core' ) );
		foreach ( array( 'guitars', 'keys-synths', 'drums-percussion', 'brass', 'woodwinds', 'orchestral-strings', 'amps-effects', 'dj-studio' ) as $slug ) {
			if ( ! empty( $fam_ids[ $slug ] ) ) {
				$term( $primary, $fam_ids[ $slug ], $top );
			}
		}
		$custom( $primary, get_post_type_archive_link( 'by_service' ), __( 'Find a pro', 'boomyard-core' ) );
		$page( $primary, $page_ids['booking'], __( 'Try before you buy', 'boomyard-core' ) );
		$page( $primary, $page_ids['pricing'], __( 'Price guide', 'boomyard-core' ) );
		$page( $primary, $page_ids['how'], __( 'How it works', 'boomyard-core' ) );
	}
	list( $buy, $new ) = $make( 'Boomyard footer: buy' );
	if ( $new ) {
		$custom( $buy, get_post_type_archive_link( 'by_listing' ), __( 'All instruments', 'boomyard-core' ) );
		$page( $buy, $page_ids['booking'], __( 'Play-tests and rent-to-try', 'boomyard-core' ) );
		$page( $buy, $page_ids['compare'], __( 'Compare instruments', 'boomyard-core' ) );
		$page( $buy, $page_ids['pricing'], __( 'Used instrument price guide', 'boomyard-core' ) );
		$custom( $buy, get_post_type_archive_link( 'by_service' ), __( 'Pro inspections and setups', 'boomyard-core' ) );
	}
	list( $sell, $new ) = $make( 'Boomyard footer: sell' );
	if ( $new ) {
		$page( $sell, $page_ids['sell'], __( 'Sell an instrument', 'boomyard-core' ) );
		$custom( $sell, boomyard_page_url( 'account', array( 'mode' => 'join', 'as' => 'pro' ) ), __( 'Offer pro services', 'boomyard-core' ) );
		$page( $sell, $page_ids['pricing'], __( 'Seller fees', 'boomyard-core' ) );
		$page( $sell, $page_ids['dashboard'], __( 'Your dashboard', 'boomyard-core' ) );
	}
	list( $help, $new ) = $make( 'Boomyard footer: help' );
	if ( $new ) {
		$page( $help, $page_ids['how'], __( 'How Boomyard works', 'boomyard-core' ) );
		$page( $help, $page_ids['safety'], __( 'Trust and safety', 'boomyard-core' ) );
		$page( $help, $page_ids['reviews'], __( 'Reviews', 'boomyard-core' ) );
		$page( $help, $page_ids['journal'], __( 'Journal', 'boomyard-core' ) );
	}
	$locations['primary']     = $primary;
	$locations['footer_buy']  = $buy;
	$locations['footer_sell'] = $sell;
	$locations['footer_help'] = $help;
	set_theme_mod( 'nav_menu_locations', $locations );
}
