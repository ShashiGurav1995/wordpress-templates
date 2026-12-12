<?php
/**
 * Tools → Wyndwares setup: one-click demo marketplace (safe to re-run) and
 * removal of sample activity / demo accounts before launch.
 *
 * Every maker, buyer, neighbourhood and review in the demo is invented.
 * Photos are from Unsplash (Unsplash License) — see README.
 *
 * @package WyndwaresCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_menu',
	function () {
		add_management_page( __( 'Wyndwares setup', 'wyndwares-core' ), __( 'Wyndwares setup', 'wyndwares-core' ), 'manage_options', 'wynd-setup', 'wynd_setup_page' );
	}
);

/**
 * IDs of sample activity (orders, reviews, threads).
 *
 * @return array{orders:int[],reviews:int[],threads:int[]}
 */
function wynd_sample_ids() {
	$q = static function ( $type ) {
		return get_posts(
			array(
				'post_type'      => $type,
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'meta_key'       => '_wynd_sample', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => 1, // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
	};
	return array(
		'orders'  => $q( 'wynd_order' ),
		'threads' => $q( 'wynd_thread' ),
		'reviews' => array_map(
			'intval',
			get_comments(
				array(
					'meta_key' => '_wynd_sample', // phpcs:ignore WordPress.DB.SlowDBQuery
					'fields'   => 'ids',
					'status'   => 'all',
					'type'     => 'wynd_review',
				)
			)
		),
	);
}

/**
 * Setup page.
 */
function wynd_setup_page() {
	$done    = get_option( 'wynd_setup_done' );
	$samples = wynd_sample_ids();
	$pass    = get_option( 'wynd_demo_password' );
	$msg     = isset( $_GET['wynd_msg'] ) ? sanitize_key( wp_unslash( $_GET['wynd_msg'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Wyndwares setup', 'wyndwares-core' ); ?></h1>
		<?php if ( 'setup' === $msg ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Done! Your demo marketplace is ready.', 'wyndwares-core' ); ?> <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Visit the site →', 'wyndwares-core' ); ?></a></p></div>
		<?php elseif ( 'removed' === $msg ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Sample activity removed.', 'wyndwares-core' ); ?></p></div>
		<?php endif; ?>

		<div class="card" style="max-width:820px">
			<h2><?php esc_html_e( 'Create the demo marketplace', 'wyndwares-core' ); ?></h2>
			<p><?php esc_html_e( 'Creates 7 crafts and 6 neighbourhoods; 7 maker accounts with shop profiles (5 verified); 30 listings — ready-to-buy pieces, made-to-order commissions and bookable workshops with dates; all pages (browse, workshops, sell, pricing, how it works, reviews, compare, rules, dashboard, sign-up, sign-in); a Journal with 3 posts; menus; and permalinks. Items with the same slug are left alone, so it is safe to run again.', 'wyndwares-core' ); ?></p>
			<?php if ( $done ) : ?>
				<p><em><?php /* translators: %s: date */ echo esc_html( sprintf( __( 'Last run: %s', 'wyndwares-core' ), wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $done ) ) ); ?></em></p>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="wynd_setup">
				<?php wp_nonce_field( 'wynd_setup' ); ?>
				<p><label><input type="checkbox" name="with_images" value="1" checked> <?php esc_html_e( 'Import demo photos (~5 MB, bundled with the plugin)', 'wyndwares-core' ); ?></label></p>
				<p><label><input type="checkbox" name="with_samples" value="1" checked> <?php esc_html_e( 'Add sample activity: a demo buyer, orders, a conversation and reviews (for previewing only)', 'wyndwares-core' ); ?></label></p>
				<?php submit_button( __( 'Run setup', 'wyndwares-core' ), 'primary', 'submit', false ); ?>
			</form>
		</div>

		<?php if ( $pass ) : ?>
			<div class="card" style="max-width:820px">
				<h2><?php esc_html_e( 'Demo accounts', 'wyndwares-core' ); ?></h2>
				<p><?php esc_html_e( 'Use these to try the buyer and maker sides. All demo accounts share this password:', 'wyndwares-core' ); ?> <code><?php echo esc_html( $pass ); ?></code></p>
				<ul style="list-style:disc;margin-left:1.5em">
					<li><?php esc_html_e( 'Buyer:', 'wyndwares-core' ); ?> <code>robin</code></li>
					<li><?php esc_html_e( 'Makers:', 'wyndwares-core' ); ?> <code>fernhollow</code>, <code>alderadze</code>, <code>purlpine</code>, <code>lindenwire</code>, <code>wickfield</code>, <code>saddlerow</code>, <code>rushwork</code></li>
				</ul>
				<p><?php esc_html_e( 'Sign in at /sign-in/ (not wp-admin) — buyers and makers work from the front-end dashboard.', 'wyndwares-core' ); ?></p>
			</div>
		<?php endif; ?>

		<div class="card" style="max-width:820px">
			<h2><?php esc_html_e( 'Before launch: remove sample activity', 'wyndwares-core' ); ?></h2>
			<p>
				<?php
				printf(
					/* translators: 1: reviews, 2: orders, 3: conversations */
					esc_html__( 'Live samples: %1$d reviews, %2$d orders, %3$d conversations.', 'wyndwares-core' ),
					count( $samples['reviews'] ),
					count( $samples['orders'] ),
					count( $samples['threads'] )
				);
				?>
				<strong><?php esc_html_e( 'Remove them before launch: invented reviews mislead buyers and break consumer-protection law in many countries.', 'wyndwares-core' ); ?></strong>
			</p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="wynd_remove_samples">
				<?php wp_nonce_field( 'wynd_remove_samples' ); ?>
				<p><label><input type="checkbox" name="with_users" value="1"> <?php esc_html_e( 'Also delete the demo maker and buyer accounts, their listings and shop profiles', 'wyndwares-core' ); ?></label></p>
				<?php submit_button( __( 'Remove sample activity', 'wyndwares-core' ), 'secondary', 'submit', false ); ?>
			</form>
		</div>
	</div>
	<?php
}

add_action(
	'admin_notices',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ( isset( $_GET['page'] ) && 'wynd-setup' === $_GET['page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		$url = admin_url( 'tools.php?page=wynd-setup' );
		if ( ! get_option( 'wynd_setup_done' ) ) {
			echo '<div class="notice notice-info"><p>' . esc_html__( 'Wyndwares is active.', 'wyndwares-core' ) . ' <a href="' . esc_url( $url ) . '">' . esc_html__( 'Create the demo marketplace in one click →', 'wyndwares-core' ) . '</a></p></div>';
		} elseif ( wynd_sample_ids()['reviews'] ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'Sample reviews are still live. Remove them before launch.', 'wyndwares-core' ) . ' <a href="' . esc_url( $url ) . '">' . esc_html__( 'Wyndwares setup', 'wyndwares-core' ) . '</a></p></div>';
		}
	}
);

add_action(
	'admin_post_wynd_setup',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'wynd_setup' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'wyndwares-core' ) );
		}
		wynd_run_setup( ! empty( $_POST['with_images'] ), ! empty( $_POST['with_samples'] ) );
		wp_safe_redirect( admin_url( 'tools.php?page=wynd-setup&wynd_msg=setup' ) );
		exit;
	}
);

add_action(
	'admin_post_wynd_remove_samples',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'wynd_remove_samples' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'wyndwares-core' ) );
		}
		$s       = wynd_sample_ids();
		$touched = array();
		foreach ( $s['reviews'] as $cid ) {
			$c = get_comment( $cid );
			if ( $c ) {
				$touched[ (int) $c->comment_post_ID ] = true;
			}
			wp_delete_comment( $cid, true );
		}
		foreach ( array_merge( $s['orders'], $s['threads'] ) as $pid ) {
			wp_delete_post( $pid, true );
		}
		foreach ( array_keys( $touched ) as $lid ) {
			wynd_recount_ratings( $lid );
		}
		$makers = get_posts(
			array(
				'post_type'      => 'wynd_maker',
				'posts_per_page' => -1,
				'fields'         => 'ids',
			)
		);
		foreach ( $makers as $m ) {
			delete_post_meta( $m, '_wynd_sales' );
		}
		if ( ! empty( $_POST['with_users'] ) ) {
			require_once ABSPATH . 'wp-admin/includes/user.php';
			$users = get_users(
				array(
					'meta_key'   => '_wynd_demo', // phpcs:ignore WordPress.DB.SlowDBQuery
					'meta_value' => 1, // phpcs:ignore WordPress.DB.SlowDBQuery
					'fields'     => 'ids',
				)
			);
			foreach ( $users as $uid ) {
				$owned = get_posts(
					array(
						'post_type'      => array( 'wynd_listing', 'wynd_maker' ),
						'post_status'    => 'any',
						'author'         => $uid,
						'posts_per_page' => -1,
						'fields'         => 'ids',
					)
				);
				foreach ( $owned as $pid ) {
					wp_delete_post( $pid, true );
				}
				wp_delete_user( $uid, get_current_user_id() );
			}
			delete_option( 'wynd_demo_password' );
		}
		wp_safe_redirect( admin_url( 'tools.php?page=wynd-setup&wynd_msg=removed' ) );
		exit;
	}
);

/* -------------------------------------------------------------------------
 * Demo data.
 * ---------------------------------------------------------------------- */

/**
 * Crafts.
 *
 * @return array<string,array{name:string,desc:string,img:string}>
 */
function wynd_demo_crafts() {
	return array(
		'ceramics'     => array(
			'name' => __( 'Ceramics & pottery', 'wyndwares-core' ),
			'desc' => __( 'Wheel-thrown mugs, bowls, vases and tableware from local potters — buy ready-made pieces, commission a dinner set or book a wheel-throwing class.', 'wyndwares-core' ),
			'img'  => 'p-vases',
		),
		'woodwork'     => array(
			'name' => __( 'Woodwork', 'wyndwares-core' ),
			'desc' => __( 'Hand-turned bowls, boards, spoons and small furniture from local woodworkers, made from storm-felled and reclaimed timber.', 'wyndwares-core' ),
			'img'  => 'w-set',
		),
		'textiles'     => array(
			'name' => __( 'Knits & textiles', 'wyndwares-core' ),
			'desc' => __( 'Hand-knitted hats, scarves and blankets, woven throws and stitched textiles by makers in your neighbourhood.', 'wyndwares-core' ),
			'img'  => 't-yarn',
		),
		'jewellery'    => array(
			'name' => __( 'Jewellery', 'wyndwares-core' ),
			'desc' => __( 'Handmade earrings, bracelets, necklaces and rings from independent local jewellers — plus beading and silversmithing workshops.', 'wyndwares-core' ),
			'img'  => 'j-bracelets',
		),
		'candles-soap' => array(
			'name' => __( 'Candles & soap', 'wyndwares-core' ),
			'desc' => __( 'Small-batch soy and beeswax candles and cold-process soaps, poured and cut by hand nearby.', 'wyndwares-core' ),
			'img'  => 'c-group',
		),
		'leather'      => array(
			'name' => __( 'Leather goods', 'wyndwares-core' ),
			'desc' => __( 'Hand-stitched wallets, belts, bags and satchels from local leatherworkers, built to be repaired rather than replaced.', 'wyndwares-core' ),
			'img'  => 'l-wallets',
		),
		'baskets'      => array(
			'name' => __( 'Baskets & weaving', 'wyndwares-core' ),
			'desc' => __( 'Willow, rush and seagrass baskets, trays and storage woven by hand — and weekend basket-making days.', 'wyndwares-core' ),
			'img'  => 'b-baskets',
		),
	);
}

/**
 * Neighbourhoods.
 *
 * @return array<string,array{name:string,desc:string}>
 */
function wynd_demo_areas() {
	return array(
		'mill-lane'     => array(
			'name' => __( 'Mill Lane', 'wyndwares-core' ),
			'desc' => __( 'Garden studios and converted outbuildings along the old mill race.', 'wyndwares-core' ),
		),
		'canal-wharf'   => array(
			'name' => __( 'Canal Wharf', 'wyndwares-core' ),
			'desc' => __( 'Workshops in the brick warehouses by the towpath.', 'wyndwares-core' ),
		),
		'old-quarter'   => array(
			'name' => __( 'Old Quarter', 'wyndwares-core' ),
			'desc' => __( 'The narrow wynds behind the market square.', 'wyndwares-core' ),
		),
		'riverside'     => array(
			'name' => __( 'Riverside', 'wyndwares-core' ),
			'desc' => __( 'Terraces and allotments along the river path.', 'wyndwares-core' ),
		),
		'station-hill'  => array(
			'name' => __( 'Station Hill', 'wyndwares-core' ),
			'desc' => __( 'Shared studios in the old goods yard above the station.', 'wyndwares-core' ),
		),
		'north-commons' => array(
			'name' => __( 'North Commons', 'wyndwares-core' ),
			'desc' => __( 'Workshops on the edge of town, next to the common.', 'wyndwares-core' ),
		),
	);
}

/**
 * Makers.
 *
 * @return array<string,array<string,mixed>>
 */
function wynd_demo_makers() {
	return array(
		'fernhollow' => array(
			'shop'     => 'Fernhollow Clay',
			'person'   => 'Imogen Hale',
			'craft'    => 'ceramics',
			'area'     => 'mill-lane',
			'verified' => 1,
			'since'    => 2014,
			'cover'    => 'p-wheel',
			'tagline'  => __( 'Wheel-thrown stoneware from a garden studio on Mill Lane', 'wyndwares-core' ),
			'bio'      => __( "I throw everything on a kick wheel in the studio at the bottom of our garden and fire twice — once to bisque, once to 1260°C in a gas kiln I share with two other potters.\n\nMy glazes are mixed from raw materials in small batches, so no two firings look quite the same. The speckle in the oatmeal glaze comes from iron in local clay I dig and sieve myself.\n\nI teach small taster classes on Saturday mornings — six people, three wheels each turn, lots of tea.", 'wyndwares-core' ),
			'pickup'   => __( 'Collect from 12 Mill Lane — use the garden gate. Weekdays 4–6pm or Saturday mornings.', 'wyndwares-core' ),
			'payment'  => __( 'Card or cash on collection. For commissions: 30% deposit by bank transfer once we agree the design.', 'wyndwares-core' ),
			'policies' => __( "Seconds are clearly marked. If something arrives broken, send a photo within 48 hours and I'll replace it.\nCommission deposits are non-refundable once clay is thrown.", 'wyndwares-core' ),
		),
		'alderadze'  => array(
			'shop'     => 'Alder & Adze',
			'person'   => 'Tomasz Wren',
			'craft'    => 'woodwork',
			'area'     => 'canal-wharf',
			'verified' => 1,
			'since'    => 2011,
			'cover'    => 'w-bench',
			'tagline'  => __( 'Hand-turned bowls and carved spoons from local storm-felled timber', 'wyndwares-core' ),
			'bio'      => __( "Every bowl starts as a log the tree surgeons would otherwise chip — ash, sycamore, cherry and the occasional walnut from gardens around town.\n\nI rough-turn green wood, let it dry slowly for months, then turn it again to final shape and finish with food-safe oil and beeswax. The bench in the photo is in unit 4 at Canal Wharf; come and say hello on Thursday evenings.", 'wyndwares-core' ),
			'pickup'   => __( 'Unit 4, Canal Wharf. Thursday 5–8pm or by arrangement.', 'wyndwares-core' ),
			'payment'  => __( 'Card on collection or bank transfer.', 'wyndwares-core' ),
			'policies' => __( 'Wood moves — hairline checks can appear in the first year. Bring it back and I will stabilise it free of charge.', 'wyndwares-core' ),
		),
		'purlpine'   => array(
			'shop'     => 'Purl & Pine',
			'person'   => 'Hana Morley',
			'craft'    => 'textiles',
			'area'     => 'riverside',
			'verified' => 1,
			'since'    => 2017,
			'cover'    => 't-knitting',
			'tagline'  => __( 'Slow knits in undyed and plant-dyed wool', 'wyndwares-core' ),
			'bio'      => __( "I knit hats, scarves and blankets by hand from British wool — undyed, or dyed in my kitchen with onion skins, madder and walnut hulls.\n\nThe Tuesday knitting circle started with three neighbours and a teapot; now it fills the community room at the boathouse.", 'wyndwares-core' ),
			'pickup'   => __( 'Collect from Riverside Terrace (address sent on acceptance) or at Tuesday knitting circle.', 'wyndwares-core' ),
			'payment'  => __( 'Cash, card or bank transfer.', 'wyndwares-core' ),
			'policies' => __( 'Hand wash cool and dry flat. Blanket commissions need a 25% deposit.', 'wyndwares-core' ),
		),
		'lindenwire' => array(
			'shop'     => 'Linden Wire',
			'person'   => 'Priya Anand',
			'craft'    => 'jewellery',
			'area'     => 'old-quarter',
			'verified' => 1,
			'since'    => 2016,
			'cover'    => 'j-making',
			'tagline'  => __( 'Beaded, knotted and hammered jewellery from a tiny Old Quarter workshop', 'wyndwares-core' ),
			'bio'      => __( "My bench sits in the window of a two-room workshop off the market square. I work in recycled silver and brass, glass seed beads and waxed cotton cord.\n\nEverything is made in small runs; when a colourway sells out, it's usually gone for good.", 'wyndwares-core' ),
			'pickup'   => __( '3 Tanner’s Wynd, Old Quarter. Wed–Sat 11am–5pm.', 'wyndwares-core' ),
			'payment'  => __( 'Card or cash on collection.', 'wyndwares-core' ),
			'policies' => __( 'Earrings can’t be returned for hygiene reasons unless faulty. Free repairs for a year.', 'wyndwares-core' ),
		),
		'wickfield'  => array(
			'shop'     => 'Wickfield Candle Co.',
			'person'   => 'Sol Baptiste',
			'craft'    => 'candles-soap',
			'area'     => 'station-hill',
			'verified' => 0,
			'since'    => 2021,
			'cover'    => 'c-light',
			'tagline'  => __( 'Small-batch soy candles and cold-process soap', 'wyndwares-core' ),
			'bio'      => __( "I pour soy-wax candles with cotton wicks and phthalate-free fragrance, and cut cold-process soap that cures for six weeks on racks in the old goods yard studio.\n\nRefill your amber jar with us for 20% off.", 'wyndwares-core' ),
			'pickup'   => __( 'Studio 7, Goods Yard, Station Hill. Saturdays 10–2.', 'wyndwares-core' ),
			'payment'  => __( 'Card on collection or bank transfer.', 'wyndwares-core' ),
			'policies' => __( 'Bring empty jars back for a refill discount.', 'wyndwares-core' ),
		),
		'saddlerow'  => array(
			'shop'     => 'Saddle Row Leather',
			'person'   => 'Marcus Bell',
			'craft'    => 'leather',
			'area'     => 'north-commons',
			'verified' => 1,
			'since'    => 2009,
			'cover'    => 'l-tools',
			'tagline'  => __( 'Saddle-stitched leather goods, made to be repaired', 'wyndwares-core' ),
			'bio'      => __( "Vegetable-tanned leather, waxed linen thread and two needles — every seam is saddle-stitched by hand, so if a thread ever breaks the rest holds.\n\nI'll repair anything I've made, for life. Offcuts become earrings and key fobs.", 'wyndwares-core' ),
			'pickup'   => __( 'Workshop at Commons Farm, North Commons. By appointment.', 'wyndwares-core' ),
			'payment'  => __( 'Bank transfer or card on collection. Satchels: 50% deposit.', 'wyndwares-core' ),
			'policies' => __( 'Lifetime repairs on everything I make.', 'wyndwares-core' ),
		),
		'rushwork'   => array(
			'shop'     => 'Rushwork Baskets',
			'person'   => 'Ada Quinlan',
			'craft'    => 'baskets',
			'area'     => 'riverside',
			'verified' => 0,
			'since'    => 2019,
			'cover'    => 'b-baskets',
			'tagline'  => __( 'Willow and seagrass baskets woven by the river', 'wyndwares-core' ),
			'bio'      => __( 'I grow some of my own willow on an allotment by the river and weave baskets, trays and log carriers the traditional way. Weekend basket-making days run in spring and autumn.', 'wyndwares-core' ),
			'pickup'   => __( 'Riverside allotments, plot 14, Saturday mornings.', 'wyndwares-core' ),
			'payment'  => __( 'Cash or bank transfer.', 'wyndwares-core' ),
			'policies' => __( 'Willow is a natural material; colour softens over time.', 'wyndwares-core' ),
		),
	);
}

/**
 * Session lines relative to today.
 *
 * @param array $spec Pairs of [days ahead, "HH:MM", seats].
 * @return array
 */
function wynd_demo_sessions( $spec ) {
	$out = array();
	foreach ( $spec as $s ) {
		$out[] = array(
			'start' => wp_date( 'Y-m-d', strtotime( '+' . (int) $s[0] . ' days' ) ) . ' ' . $s[1],
			'seats' => (int) $s[2],
		);
	}
	return $out;
}

/**
 * Listings: slug => data.
 *
 * @return array<string,array<string,mixed>>
 */
function wynd_demo_listings() {
	$all = array(
		'fernhollow' => array(
			'speckled-stoneware-mug'  => array( 'Speckled stoneware mug, 350 ml', 'product', 28, 6, 'p-mug', __( 'A generous everyday mug thrown on the wheel and dipped in my oatmeal glaze, with iron speckles from local clay coming through in the firing. The handle is pulled, not moulded, so it sits comfortably for big and small hands. Each one varies slightly in height and speckle — that’s the point.', 'wyndwares-core' ), 'Stoneware, food-safe oatmeal glaze', '350 ml · approx. 9.5 cm tall', __( 'Dishwasher and microwave safe.', 'wyndwares-core' ) ),
			'celadon-vessel-trio'     => array( 'Celadon vessel trio', 'product', 64, 2, 'p-mugs', __( 'Three small vessels in a soft celadon glaze with carved and sprigged flower details — a jug, a bud vase and a lidded jar that look lovely together on a windowsill. Glazed inside so they hold water.', 'wyndwares-core' ), 'Stoneware, celadon glaze', '8–14 cm tall', __( 'Hand wash.', 'wyndwares-core' ) ),
			'odd-glaze-nesting-bowls' => array( 'Odd-glaze nesting bowls, set of 10', 'product', 48, 3, 'p-bowls', __( 'Ten small bowls, each one a different glaze from my test kiln: speckled cream, ash green, tenmoku brown, pale blue. Perfect for dips, olives, rings by the sink or a mismatched table setting.', 'wyndwares-core' ), 'Stoneware, assorted glazes', '9–11 cm across', __( 'Dishwasher safe.', 'wyndwares-core' ) ),
			'speckled-bud-vases'      => array( 'Speckled bud vases', 'product', 18, 12, 'p-vases', __( 'Little bud vases in cream, stone and blush — for a single stem from the garden. Sold individually; choose your favourite shape in the note or let me pick.', 'wyndwares-core' ), 'Stoneware', '10–22 cm tall', __( 'Wipe clean.', 'wyndwares-core' ), array( 'from' => 1 ) ),
			'terracotta-mini-vessels' => array( 'Unglazed terracotta mini vessels, set of 6', 'product', 36, 4, 'p-white', __( 'A family of six tiny terracotta vessels, burnished smooth with a pebble and left unglazed. Lovely as dried-flower holders or simply as objects to look at.', 'wyndwares-core' ), 'Red earthenware, burnished', '5–15 cm tall', __( 'Decorative — not watertight.', 'wyndwares-core' ) ),
			'custom-dinnerware-set'   => array( 'Custom dinnerware set', 'custom', 240, null, 'p-plate', __( 'Plates, bowls and mugs thrown to order in your choice of glaze — for four, six or eight. We’ll agree sizes and glaze over a cup of tea (or a call), I’ll send test tiles, then throw and fire your set. Price shown is for a four-person set of dinner plates, side plates and bowls.', 'wyndwares-core' ), 'Stoneware, your choice of glaze', __( 'Made to your sizes', 'wyndwares-core' ), __( 'Dishwasher and microwave safe.', 'wyndwares-core' ), array( 'lead' => 42 ) ),
			'wheel-throwing-taster'   => array( 'Wheel-throwing taster class', 'workshop', 55, null, 'k-potclass', __( 'Two and a half hours on the wheel for complete beginners. You’ll learn to wedge and centre clay, open it up and pull walls, and throw two or three pots of your own. I trim, glaze (your choice of three glazes) and fire your favourite piece — ready to collect three weeks later.', 'wyndwares-core' ), 'Clay, glaze and firing included', '', __( 'Wear clothes you don’t mind getting muddy and keep nails short.', 'wyndwares-core' ), array( 'duration' => 150, 'venue' => 'Fernhollow studio, 12 Mill Lane (garden gate)', 'sessions' => array( array( 5, '10:00', 6 ), array( 12, '14:00', 6 ), array( 19, '10:00', 6 ), array( 26, '10:00', 6 ) ), 'gallery' => array( 'k-vase' ) ) ),
		),
		'alderadze'  => array(
			'turned-ash-serving-bowl' => array( 'Turned ash serving bowl', 'product', 42, 3, 'w-bowl', __( 'A deep serving bowl turned from a storm-felled ash on Elm Road. Green-turned, slow-dried for eight months, then finished with food-safe oil. Big enough for a salad for four.', 'wyndwares-core' ), 'Ash, food-safe oil and beeswax', '24 cm across · 10 cm deep', __( 'Hand wash, dry upright, re-oil when it looks thirsty.', 'wyndwares-core' ) ),
			'olive-heart-dishes'      => array( 'Olive-wood heart dishes', 'product', 18, 15, 'w-heart', __( 'Little heart-shaped dishes carved from olive-wood offcuts, each with its own swirl of grain. For rings, salt, or a small sweet gift.', 'wyndwares-core' ), 'Olive wood', '10–13 cm', __( 'Wipe clean.', 'wyndwares-core' ) ),
			'sycamore-nesting-set'    => array( 'Sycamore nesting bowls & plates', 'product', 120, 1, 'w-set', __( 'A one-off set from a single sycamore: three nesting bowls, two side plates and a large serving platter. The pale wood has warmed to honey with oil.', 'wyndwares-core' ), 'Sycamore', '12–34 cm', __( 'Hand wash, re-oil every few months.', 'wyndwares-core' ) ),
			'commission-a-turned-bowl' => array( 'Commission a turned bowl', 'custom', 60, null, 'w-hold', __( 'Have a bowl turned from a tree that matters to you — a fallen garden tree, a family orchard — or choose from my seasoned stock. Tell me the size and use; I’ll send photos as it takes shape.', 'wyndwares-core' ), 'Your timber or mine', __( 'From 15 cm', 'wyndwares-core' ), '', array( 'lead' => 21 ) ),
			'spoon-carving-evening'   => array( 'Spoon-carving evening', 'workshop', 45, null, 'w-carve', __( 'Carve your own cooking spoon from green wood with an axe, straight knife and hook knife. Three hours, all tools provided, small group, safe-cutting techniques from the first minute. You take your spoon home.', 'wyndwares-core' ), 'Green birch or sycamore, tools provided', '', __( 'Closed-toe shoes please. Ages 14+.', 'wyndwares-core' ), array( 'duration' => 180, 'venue' => 'Unit 4, Canal Wharf', 'sessions' => array( array( 8, '18:30', 8 ), array( 22, '18:30', 8 ) ) ) ),
		),
		'purlpine'   => array(
			'cable-knit-beanie'       => array( 'Cable-knit wool beanie', 'product', 34, 5, 't-beanie', __( 'A warm, slouchy beanie in undyed British wool with a classic cable panel. Knitted by hand, one at a time.', 'wyndwares-core' ), 'British wool, undyed', __( 'One size, stretchy', 'wyndwares-core' ), __( 'Hand wash cool, dry flat.', 'wyndwares-core' ) ),
			'patchwork-lap-blanket'   => array( 'Patchwork lap blanket', 'product', 145, 1, 't-bear', __( 'Forty-two garter-stitch squares in mustard, rose, sky and charcoal, knitted from leftover yarn and joined by hand. Soft, heavy and cheerful — a one-off.', 'wyndwares-core' ), 'Wool and wool-blend', '100 × 120 cm', __( 'Hand wash cool, dry flat.', 'wyndwares-core' ) ),
			'merino-throw-commission' => array( 'Undyed merino throw — made to order', 'custom', 180, null, 't-knits', __( 'A chunky textured throw knitted to your size in undyed merino. Tell me the bed or sofa it’s for and how heavy you like it.', 'wyndwares-core' ), 'Merino wool', __( 'Made to size', 'wyndwares-core' ), __( 'Hand wash cool, dry flat.', 'wyndwares-core' ), array( 'lead' => 35 ) ),
			'rust-rib-scarf'          => array( 'Rust rib-knit scarf', 'product', 58, 3, 't-orange', __( 'A long, squishy rib scarf dyed with madder root in my kitchen. The colour shifts slightly along its length — every batch of dye is its own.', 'wyndwares-core' ), 'British wool, madder-dyed', '180 × 22 cm', __( 'Hand wash cool, dry flat.', 'wyndwares-core' ) ),
			'beginners-knitting-circle' => array( 'Beginners’ knitting circle', 'workshop', 30, null, 't-yarn', __( 'Learn to cast on, knit, purl and cast off in a friendly two-hour session at the boathouse. Needles and yarn included — you’ll leave with a started project and the know-how to finish it.', 'wyndwares-core' ), 'Needles and yarn included', '', __( 'Just bring yourself. Tea and cake provided.', 'wyndwares-core' ), array( 'duration' => 120, 'venue' => 'Community room, Riverside Boathouse', 'sessions' => array( array( 3, '19:00', 10 ), array( 10, '19:00', 10 ), array( 17, '19:00', 10 ) ) ) ),
		),
		'lindenwire' => array(
			'hammered-leaf-earrings'  => array( 'Hammered leaf earrings', 'product', 26, 8, 'j-earrings', __( 'Lightweight leaf drops cut and textured by hand, on recycled sterling silver hooks. Available in blush, silver and gunmetal — say which in your note.', 'wyndwares-core' ), 'Recycled sterling silver hooks', '5 cm drop', __( 'Store dry.', 'wyndwares-core' ) ),
			'macrame-bead-bracelets'  => array( 'Macramé bead bracelets', 'product', 18, 20, 'j-bracelets', __( 'Knotted macramé bracelets in waxed cotton and glass seed beads, in jewel-box colours. Adjustable sliding knot.', 'wyndwares-core' ), 'Waxed cotton, glass beads', __( 'Adjustable', 'wyndwares-core' ), __( 'Water-resistant, but take off for swimming.', 'wyndwares-core' ), array( 'from' => 1 ) ),
			'gemstone-strand-necklaces' => array( 'Gemstone strand necklaces', 'product', 40, 10, 'j-necklaces', __( 'Long single strands of tumbled gemstones and glass — lapis, agate, carnelian and more. Each necklace is strung and knotted between beads so nothing scatters if it breaks.', 'wyndwares-core' ), 'Gemstones, silk thread', '70–80 cm', '', array( 'from' => 1 ) ),
			'bead-loom-bracelet-workshop' => array( 'Bead-loom bracelet workshop', 'workshop', 65, null, 'j-bracelets2', __( 'Set up a bead loom, design a pattern and weave a finished bracelet in an afternoon. Small group of five, all materials included, plus a loom to take home.', 'wyndwares-core' ), 'Loom, beads and findings included', '', __( 'Reading glasses if you use them!', 'wyndwares-core' ), array( 'duration' => 150, 'venue' => 'Linden Wire workshop, 3 Tanner’s Wynd', 'sessions' => array( array( 6, '11:00', 5 ), array( 20, '11:00', 5 ) ) ) ),
		),
		'wickfield'  => array(
			'fig-cedar-amber-candle'  => array( 'Fig & cedar amber-jar candle', 'product', 19, 24, 'c-amber', __( 'Soy wax and a cotton wick in a reusable amber jar, scented with green fig and cedarwood. Around 45 hours of burn time.', 'wyndwares-core' ), 'Soy wax, cotton wick, phthalate-free fragrance', '200 g', __( 'Trim the wick to 5 mm before each burn.', 'wyndwares-core' ) ),
			'copper-lid-candle-set'   => array( 'Copper-lid candle set of four', 'product', 52, 6, 'c-group', __( 'Four candles in our seasonal scents with brushed copper lids — a gift that sorts a whole winter.', 'wyndwares-core' ), 'Soy wax, cotton wicks', '4 × 160 g', __( 'Burn for no more than 4 hours at a time.', 'wyndwares-core' ) ),
			'cold-process-soap-bundle' => array( 'Cold-process soap bundle', 'product', 16, 14, 'c-soap', __( 'Three bars of six-week-cured soap — oat & honey, lavender & clay, and unscented — wrapped in paper and string.', 'wyndwares-core' ), 'Olive, coconut and shea oils', '3 × 100 g', __( 'Keep dry between uses.', 'wyndwares-core' ) ),
			'forest-floor-jar-candle' => array( 'Forest-floor jar candle', 'product', 21, 0, 'c-jar', __( 'Moss, pine needles and a hint of smoke. Our best-seller — new batch curing now; ask to be told when it’s back.', 'wyndwares-core' ), 'Soy wax, cotton wick', '220 g', '' ),
			'candle-pouring-evening'  => array( 'Candle-pouring evening', 'workshop', 40, null, 'c-pillars', __( 'Blend your own scent and pour two candles to take home. Learn about waxes, wicks and safe fragrance loads. Two hours, all materials included.', 'wyndwares-core' ), 'All materials included', '', '', array( 'duration' => 120, 'venue' => 'Studio 7, Goods Yard, Station Hill', 'sessions' => array( array( 9, '18:30', 8 ), array( 23, '18:30', 8 ) ) ) ),
		),
		'saddlerow'  => array(
			'saddle-stitched-card-wallet' => array( 'Saddle-stitched card wallet', 'product', 38, 7, 'l-walletkit', __( 'A slim card wallet with three pockets, cut from vegetable-tanned leather and stitched by hand with waxed linen. It darkens beautifully with use.', 'wyndwares-core' ), 'Vegetable-tanned leather, waxed linen', '10.5 × 8 cm', __( 'Condition once a year with balm.', 'wyndwares-core' ) ),
			'snap-pouch-wallet'       => array( 'Snap pouch wallet', 'product', 32, 10, 'l-wallets', __( 'A soft coin-and-card pouch with a brass snap, in tan, forest, slate or brick. Say your colour in the note.', 'wyndwares-core' ), 'Leather, brass snap', '11 × 8 cm', '' ),
			'waxed-leather-satchel'   => array( 'Waxed leather satchel — made to order', 'custom', 260, null, 'l-satchel', __( 'A classic two-buckle satchel cut to your size and stitched by hand. Choose the leather, lining and strap length; I’ll build it in about four weeks.', 'wyndwares-core' ), 'Waxed leather, brass hardware', __( 'Made to size', 'wyndwares-core' ), __( 'Lifetime repairs.', 'wyndwares-core' ), array( 'lead' => 28 ) ),
			'hand-stitched-belt'      => array( 'Hand-stitched leather belt', 'product', 55, null, 'l-belts', __( 'A sturdy 35 mm belt with a solid brass buckle, cut to your waist size and finished with burnished edges. Tell me your size in the note.', 'wyndwares-core' ), 'Bridle leather, brass', __( 'Cut to size', 'wyndwares-core' ), '', array( 'from' => 1 ) ),
			'tan-leather-tote'        => array( 'Tan leather tote', 'product', 180, 1, 'l-handbag', __( 'A roomy unlined tote in soft tan leather with long shoulder straps. Fits a laptop and a loaf.', 'wyndwares-core' ), 'Leather', '40 × 34 × 12 cm', __( 'Lifetime repairs.', 'wyndwares-core' ) ),
			'leather-teardrop-earrings' => array( 'Leather offcut teardrop earrings', 'product', 22, 6, 'j-leather', __( 'Featherlight teardrop earrings cut from satchel offcuts — nothing goes to waste in the workshop.', 'wyndwares-core' ), 'Leather offcuts, silver-plated hooks', '6 cm drop', '' ),
		),
		'rushwork'   => array(
			'seagrass-belly-basket'   => array( 'Seagrass belly basket', 'product', 36, 4, 'b-flowers', __( 'A rounded basket with rope handles for laundry, picnics or plants.', 'wyndwares-core' ), 'Seagrass', '38 cm across', '' ),
			'wicker-tray-set'         => array( 'Willow tray & basket set', 'product', 44, 3, 'b-wicker', __( 'A set of three trays and baskets in buff and brown willow for keys, bread and post.', 'wyndwares-core' ), 'Willow', '20–40 cm', '' ),
			'palm-nesting-bowls'      => array( 'Palm-leaf nesting bowls', 'product', 24, 6, 'b-gray', __( 'Three nesting bowls coiled and stitched from palm leaf — light enough for fruit, sturdy enough for daily use.', 'wyndwares-core' ), 'Palm leaf', '18–26 cm', '' ),
			'willow-weaving-day'      => array( 'Willow basket weaving day', 'workshop', 85, null, 'b-weaving', __( 'A full day by the river making a round willow shopping basket from scratch: base, stakes, weave and handle. Lunch included.', 'wyndwares-core' ), 'Willow, tools and lunch included', '', __( 'Bring gloves and old clothes.', 'wyndwares-core' ), array( 'duration' => 360, 'venue' => 'Riverside allotments, plot 14', 'sessions' => array( array( 13, '09:30', 6 ), array( 27, '09:30', 6 ) ) ) ),
		),
	);
	return $all;
}

/**
 * Import a bundled demo image once.
 *
 * @param string $key    File key (without .jpg).
 * @param string $title  Alt / title.
 * @param int    $parent Parent post.
 * @return int Attachment ID or 0.
 */
function wynd_demo_image( $key, $title = '', $parent = 0 ) {
	$found = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_wynd_demo_key', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => $key, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	if ( $found ) {
		return (int) $found[0];
	}
	$file = WYND_CORE_DIR . 'assets/demo/' . $key . '.jpg';
	if ( ! file_exists( $file ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$up = wp_upload_bits( 'wyndwares-' . $key . '.jpg', null, file_get_contents( $file ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $up['error'] ) ) {
		return 0;
	}
	$id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/jpeg',
			'post_title'     => $title ? $title : $key,
			'post_status'    => 'inherit',
		),
		$up['file'],
		$parent
	);
	if ( ! $id || is_wp_error( $id ) ) {
		return 0;
	}
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $up['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $title );
	update_post_meta( $id, '_wynd_demo_key', $key );
	return (int) $id;
}

/**
 * Create or find a demo user.
 *
 * @param string $login Login.
 * @param string $name  Display name.
 * @param string $role  Role.
 * @param string $pass  Password.
 * @return int
 */
function wynd_demo_user( $login, $name, $role, $pass ) {
	$u = get_user_by( 'login', $login );
	if ( $u ) {
		return (int) $u->ID;
	}
	$id = wp_insert_user(
		array(
			'user_login'   => $login,
			'user_email'   => $login . '@example.com',
			'user_pass'    => $pass,
			'display_name' => $name,
			'first_name'   => current( explode( ' ', $name ) ),
			'role'         => $role,
		)
	);
	if ( is_wp_error( $id ) ) {
		return 0;
	}
	update_user_meta( $id, '_wynd_demo', 1 );
	return (int) $id;
}

/**
 * Create a page if its slug is free.
 *
 * @param string $slug     Slug.
 * @param string $title    Title.
 * @param string $content  Content.
 * @param string $template Page template.
 * @param int    $image    Featured image.
 * @param string $excerpt  Meta description / excerpt.
 * @return int
 */
function wynd_demo_page( $slug, $title, $content = '', $template = '', $image = 0, $excerpt = '' ) {
	$p = get_page_by_path( $slug );
	if ( $p ) {
		return (int) $p->ID;
	}
	$id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => $slug,
			'post_title'   => $title,
			'post_content' => $content,
			'post_excerpt' => $excerpt,
		)
	);
	if ( $id && ! is_wp_error( $id ) ) {
		if ( $template ) {
			update_post_meta( $id, '_wp_page_template', $template );
		}
		if ( $image ) {
			set_post_thumbnail( $id, $image );
		}
		return (int) $id;
	}
	return 0;
}

/**
 * Insert a sample order directly (no stock changes or emails).
 *
 * @param int    $buyer    Buyer.
 * @param int    $listing  Listing.
 * @param string $status   Status.
 * @param int    $days_ago Age.
 * @param array  $extra    qty, note, session, fulfil.
 * @return int
 */
function wynd_demo_order( $buyer, $listing, $status, $days_ago, $extra = array() ) {
	$d    = wynd_listing_data( $listing );
	$qty  = isset( $extra['qty'] ) ? (int) $extra['qty'] : 1;
	$date = gmdate( 'Y-m-d H:i:s', time() - $days_ago * DAY_IN_SECONDS );
	$id   = wp_insert_post(
		array(
			'post_type'     => 'wynd_order',
			'post_status'   => 'private',
			'post_author'   => $buyer,
			'post_title'    => get_the_title( $listing ),
			'post_date_gmt' => $date,
			'post_date'     => get_date_from_gmt( $date ),
		)
	);
	if ( ! $id || is_wp_error( $id ) ) {
		return 0;
	}
	wp_update_post(
		array(
			'ID'         => $id,
			'post_title' => wynd_order_ref( $id ) . ' · ' . get_the_title( $listing ),
		)
	);
	$fulfil = 'workshop' === $d['kind'] ? '' : ( isset( $extra['fulfil'] ) ? $extra['fulfil'] : 'pickup' );
	$total  = isset( $extra['total'] ) ? (float) $extra['total'] : $d['price'] * $qty;
	$meta   = array(
		'_wynd_listing'       => $listing,
		'_wynd_listing_title' => get_the_title( $listing ),
		'_wynd_kind'          => $d['kind'],
		'_wynd_buyer'         => $buyer,
		'_wynd_maker_user'    => (int) get_post_field( 'post_author', $listing ),
		'_wynd_maker'         => $d['maker'],
		'_wynd_qty'           => $qty,
		'_wynd_unit'          => $d['price'],
		'_wynd_fulfil_fee'    => 0,
		'_wynd_total'         => $total,
		'_wynd_estimate'      => ( 'custom' === $d['kind'] && 'requested' === $status ) ? 1 : 0,
		'_wynd_fulfil'        => $fulfil,
		'_wynd_session'       => isset( $extra['session'] ) ? $extra['session'] : '',
		'_wynd_note'          => isset( $extra['note'] ) ? $extra['note'] : '',
		'_wynd_address'       => '',
		'_wynd_status'        => $status,
		'_wynd_reviewed'      => 0,
		'_wynd_sample'        => 1,
		'_wynd_history'       => array(
			array(
				't'      => time() - $days_ago * DAY_IN_SECONDS,
				'status' => 'requested',
				'by'     => $buyer,
				'note'   => '',
			),
			array(
				't'      => time() - max( 0, $days_ago - 1 ) * DAY_IN_SECONDS,
				'status' => $status,
				'by'     => (int) get_post_field( 'post_author', $listing ),
				'note'   => '',
			),
		),
	);
	if ( 'completed' === $status ) {
		$meta['_wynd_commission'] = round( $total * (float) wynd_opt( 'fee_percent' ) / 100, 2 );
		$meta['_wynd_completed']  = time() - max( 0, $days_ago - 3 ) * DAY_IN_SECONDS;
	}
	foreach ( $meta as $k => $v ) {
		update_post_meta( $id, $k, $v );
	}
	return (int) $id;
}

/**
 * Run the setup.
 *
 * @param bool $with_images  Import photos.
 * @param bool $with_samples Sample activity.
 */
function wynd_run_setup( $with_images = true, $with_samples = true ) {
	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 600 ); // phpcs:ignore Squiz.PHP.DiscouragedFunctions
	}
	add_filter( 'pre_wp_mail', '__return_true', 99 ); // No emails during setup.

	wynd_add_roles();
	wynd_register_content_types();

	$img = static function ( $key, $title = '' ) use ( $with_images ) {
		return $with_images ? wynd_demo_image( $key, $title ) : 0;
	};

	// Settings + site identity.
	if ( ! get_option( 'wynd_settings' ) ) {
		update_option( 'wynd_settings', wynd_default_settings() );
	}
	update_option( 'blogname', 'Wyndwares' );
	/* translators: %s: city */
	update_option( 'blogdescription', sprintf( __( 'Handmade by your neighbours in %s', 'wyndwares-core' ), wynd_city() ) );
	update_option( 'users_can_register', 0 );
	update_option( 'default_role', 'wynd_buyer' );

	// Crafts.
	foreach ( wynd_demo_crafts() as $slug => $c ) {
		$t = term_exists( $slug, 'wynd_craft' );
		if ( ! $t ) {
			$t = wp_insert_term(
				$c['name'],
				'wynd_craft',
				array(
					'slug'        => $slug,
					'description' => $c['desc'],
				)
			);
		}
		if ( ! is_wp_error( $t ) && $with_images ) {
			update_term_meta( (int) $t['term_id'], '_wynd_image', $img( $c['img'], $c['name'] ) );
		}
	}
	// Areas.
	foreach ( wynd_demo_areas() as $slug => $a ) {
		if ( ! term_exists( $slug, 'wynd_area' ) ) {
			wp_insert_term(
				$a['name'],
				'wynd_area',
				array(
					'slug'        => $slug,
					'description' => $a['desc'],
				)
			);
		}
	}

	// Demo password (shared, shown on the setup screen).
	$pass = get_option( 'wynd_demo_password' );
	if ( ! $pass ) {
		$pass = wp_generate_password( 14, false );
		update_option( 'wynd_demo_password', $pass, false );
	}

	// Makers + listings.
	$listing_ids = array();
	$order       = 0;
	foreach ( wynd_demo_makers() as $login => $m ) {
		$uid = wynd_demo_user( $login, $m['person'], 'wynd_maker', $pass );
		if ( ! $uid ) {
			continue;
		}
		$maker = wynd_maker_id_for_user( $uid );
		if ( ! $maker ) {
			$maker = wp_insert_post(
				array(
					'post_type'    => 'wynd_maker',
					'post_status'  => 'publish',
					'post_title'   => $m['shop'],
					'post_name'    => sanitize_title( $m['shop'] ),
					'post_content' => $m['bio'],
					'post_excerpt' => $m['tagline'],
					'post_author'  => $uid,
					'menu_order'   => $order++,
				)
			);
			update_user_meta( $uid, '_wynd_maker_id', $maker );
		}
		wp_set_object_terms( $maker, $m['craft'], 'wynd_craft' );
		wp_set_object_terms( $maker, $m['area'], 'wynd_area' );
		$meta = array(
			'_wynd_tagline'  => $m['tagline'],
			'_wynd_since'    => $m['since'],
			'_wynd_pickup'   => $m['pickup'],
			'_wynd_payment'  => $m['payment'],
			'_wynd_policies' => $m['policies'],
			'_wynd_verified' => $m['verified'],
			'_wynd_plan'     => 'starter',
		);
		foreach ( $meta as $k => $v ) {
			update_post_meta( $maker, $k, $v );
		}
		if ( $with_images && ! has_post_thumbnail( $maker ) ) {
			set_post_thumbnail( $maker, $img( $m['cover'], $m['shop'] ) );
		}

		$i = 0;
		foreach ( wynd_demo_listings()[ $login ] as $slug => $l ) {
			list( $title, $kind, $price, $stock, $image, $desc, $materials, $dims, $care ) = $l;
			$opt = isset( $l[9] ) ? $l[9] : array();
			$ex  = get_page_by_path( $slug, OBJECT, 'wynd_listing' );
			if ( $ex ) {
				$listing_ids[ $slug ] = (int) $ex->ID;
				continue;
			}
			$id = wp_insert_post(
				array(
					'post_type'    => 'wynd_listing',
					'post_status'  => 'publish',
					'post_title'   => $title,
					'post_name'    => $slug,
					'post_content' => $desc,
					'post_excerpt' => wp_trim_words( $desc, 26 ),
					'post_author'  => $uid,
					'menu_order'   => $i++,
					'post_date'    => wp_date( 'Y-m-d H:i:s', time() - wp_rand( 2, 90 ) * DAY_IN_SECONDS ),
				)
			);
			if ( ! $id || is_wp_error( $id ) ) {
				continue;
			}
			$listing_ids[ $slug ] = (int) $id;
			wp_set_object_terms( $id, $m['craft'], 'wynd_craft' );
			wp_set_object_terms( $id, $m['area'], 'wynd_area' );
			$fulfil = 'workshop' === $kind ? array() : ( in_array( $kind, array( 'custom' ), true ) ? array( 'pickup', 'delivery' ) : array( 'pickup', 'delivery', 'post' ) );
			$lm     = array(
				'_wynd_maker'        => $maker,
				'_wynd_kind'         => $kind,
				'_wynd_price'        => $price,
				'_wynd_price_from'   => ( 'custom' === $kind || ! empty( $opt['from'] ) ) ? 1 : 0,
				'_wynd_stock'        => null === $stock ? '' : $stock,
				'_wynd_lead_days'    => isset( $opt['lead'] ) ? $opt['lead'] : 0,
				'_wynd_fulfil'       => $fulfil,
				'_wynd_delivery_fee' => 3,
				'_wynd_post_fee'     => 4.95,
				'_wynd_materials'    => $materials,
				'_wynd_dimensions'   => $dims,
				'_wynd_care'         => $care,
				'_wynd_duration'     => isset( $opt['duration'] ) ? $opt['duration'] : 0,
				'_wynd_venue'        => isset( $opt['venue'] ) ? $opt['venue'] : '',
				'_wynd_sessions'     => isset( $opt['sessions'] ) ? wynd_demo_sessions( $opt['sessions'] ) : array(),
				'_wynd_featured'     => 0 === $i - 1 ? 1 : 0,
				'_wynd_rating_avg'   => 0,
				'_wynd_rating_count' => 0,
			);
			foreach ( $lm as $k => $v ) {
				update_post_meta( $id, $k, $v );
			}
			if ( $with_images ) {
				set_post_thumbnail( $id, $img( $image, $title ) );
				if ( ! empty( $opt['gallery'] ) ) {
					$g = array();
					foreach ( $opt['gallery'] as $gk ) {
						$g[] = $img( $gk, $title );
					}
					update_post_meta( $id, '_wynd_gallery', array_filter( $g ) );
				}
			}
			wynd_sync_listing_meta( $id );
		}
	}

	// Pages.
	$city  = wynd_city();
	$pages = array(
		'home'         => wynd_demo_page( 'home', __( 'Home', 'wyndwares-core' ) ),
		'journal'      => wynd_demo_page( 'journal', __( 'Journal', 'wyndwares-core' ) ),
		'dashboard'    => wynd_demo_page( 'dashboard', __( 'Your dashboard', 'wyndwares-core' ), '[wynd_dashboard]', 'page-templates/template-app.php' ),
		'join'         => wynd_demo_page( 'join', __( 'Join Wyndwares', 'wyndwares-core' ), '[wynd_signup]', 'page-templates/template-app.php', 0, __( 'Create a free account to buy from local makers, book craft workshops or open your own maker shop.', 'wyndwares-core' ) ),
		'sign-in'      => wynd_demo_page( 'sign-in', __( 'Sign in', 'wyndwares-core' ), '[wynd_login]', 'page-templates/template-app.php' ),
		/* translators: %s: city */
		'workshops'    => wynd_demo_page( 'workshops', sprintf( __( 'Craft workshops in %s', 'wyndwares-core' ), $city ), '', 'page-templates/template-workshops.php', 0, sprintf( __( 'Book pottery, woodcarving, knitting, jewellery, candle and basket-weaving classes with local makers in %s. Small groups, all materials included.', 'wyndwares-core' ), $city ) ),
		/* translators: %s: city */
		'sell'         => wynd_demo_page( 'sell', sprintf( __( 'Sell your handmade work in %s', 'wyndwares-core' ), $city ), '', 'page-templates/template-sell.php', $img( 'k-vase', __( 'Potter at the wheel', 'wyndwares-core' ) ), __( 'Open a maker shop on Wyndwares: no listing fees, buyers right on your doorstep, workshop booking built in.', 'wyndwares-core' ) ),
		'pricing'      => wynd_demo_page( 'pricing', __( 'Pricing & fees', 'wyndwares-core' ), '', 'page-templates/template-pricing.php', 0, __( 'Free for buyers. For makers: no listing fees, a small commission only when an order completes, and an optional Studio plan.', 'wyndwares-core' ) ),
		'how-it-works' => wynd_demo_page( 'how-it-works', __( 'How it works', 'wyndwares-core' ), '', 'page-templates/template-how.php', 0, __( 'How buying, booking and selling work on Wyndwares — requests, messaging, collection and reviews.', 'wyndwares-core' ) ),
		/* translators: %s: city */
		'reviews'      => wynd_demo_page( 'reviews', sprintf( __( 'Reviews of local makers in %s', 'wyndwares-core' ), $city ), '', 'page-templates/template-reviews.php', 0, __( 'Verified reviews from neighbours who bought from and booked with local makers.', 'wyndwares-core' ) ),
		'compare'      => wynd_demo_page( 'compare', __( 'Compare: ways to buy handmade locally', 'wyndwares-core' ), '', 'page-templates/template-compare.php', 0, __( 'Local marketplace vs global marketplaces, craft fairs and social media — and a side-by-side tool to compare listings.', 'wyndwares-core' ) ),
		'trust-safety' => wynd_demo_page( 'trust-safety', __( 'Marketplace rules & safety', 'wyndwares-core' ), wynd_demo_rules_content(), '', $img( 'm-forge', __( 'A maker in a workshop', 'wyndwares-core' ) ), __( 'What can be sold, how makers are checked, how listings are moderated and how to report a problem.', 'wyndwares-core' ) ),
		'about'        => wynd_demo_page( 'about', __( 'About Wyndwares', 'wyndwares-core' ), wynd_demo_about_content(), '', $img( 'm-stall', __( 'A market stall', 'wyndwares-core' ) ) ),
		'contact'      => wynd_demo_page( 'contact', __( 'Contact', 'wyndwares-core' ), __( "<!-- wp:paragraph -->\n<p>We’re a small team of makers and neighbours. Email <a href=\"mailto:hello@example.com\">hello@example.com</a> and a real person will reply within a working day.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Questions about an order? Message the maker from your dashboard first — they’re usually quickest to help. To report a listing or a member, use the “Report this” link on the page.</p>\n<!-- /wp:paragraph -->", 'wyndwares-core' ) ),
	);
	update_option( 'wynd_pages', array_filter( $pages ) );
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $pages['home'] );
	update_option( 'page_for_posts', $pages['journal'] );

	// Journal posts.
	$cat = term_exists( 'guides', 'category' );
	if ( ! $cat ) {
		$cat = wp_insert_term( __( 'Guides', 'wyndwares-core' ), 'category', array( 'slug' => 'guides' ) );
	}
	$cat_id = is_wp_error( $cat ) ? 0 : (int) $cat['term_id'];
	foreach ( wynd_demo_posts() as $slug => $p ) {
		if ( get_page_by_path( $slug, OBJECT, 'post' ) ) {
			continue;
		}
		$pid = wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_name'     => $slug,
				'post_title'    => $p['title'],
				'post_excerpt'  => $p['excerpt'],
				'post_content'  => $p['content'],
				'post_category' => $cat_id ? array( $cat_id ) : array(),
				'post_date'     => wp_date( 'Y-m-d H:i:s', time() - $p['days'] * DAY_IN_SECONDS ),
			)
		);
		if ( $pid && $with_images ) {
			set_post_thumbnail( $pid, $img( $p['img'], $p['title'] ) );
		}
	}
	// Tidy WordPress samples.
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello ) {
		wp_trash_post( $hello->ID );
	}
	$sample = get_page_by_path( 'sample-page' );
	if ( $sample ) {
		wp_trash_post( $sample->ID );
	}

	wynd_setup_menus( $pages );

	if ( $with_samples ) {
		wynd_setup_samples( $listing_ids, $pass );
	}

	update_option( 'permalink_structure', '/%postname%/' );
	flush_rewrite_rules();
	update_option( 'wynd_setup_done', time() );
	remove_filter( 'pre_wp_mail', '__return_true', 99 );
}

/**
 * Menus.
 *
 * @param array $pages Page IDs.
 */
function wynd_setup_menus( $pages ) {
	$make = static function ( $name, $location, $items ) {
		$menu = wp_get_nav_menu_object( $name );
		if ( $menu ) {
			$id = $menu->term_id;
		} else {
			$id = wp_create_nav_menu( $name );
			if ( is_wp_error( $id ) ) {
				return;
			}
			foreach ( $items as $it ) {
				wp_update_nav_menu_item( $id, 0, array_merge( array( 'menu-item-status' => 'publish' ), $it ) );
			}
		}
		$loc              = get_theme_mod( 'nav_menu_locations', array() );
		$loc[ $location ] = $id;
		set_theme_mod( 'nav_menu_locations', $loc );
	};
	$page = static function ( $id ) {
		return array(
			'menu-item-object-id' => $id,
			'menu-item-object'    => 'page',
			'menu-item-type'      => 'post_type',
		);
	};
	$link = static function ( $title, $url ) {
		return array(
			'menu-item-title' => $title,
			'menu-item-url'   => $url,
			'menu-item-type'  => 'custom',
		);
	};

	$make(
		'Primary',
		'primary',
		array(
			$link( __( 'Browse', 'wyndwares-core' ), wynd_browse_url() ),
			$page( $pages['workshops'] ),
			$link( __( 'Makers', 'wyndwares-core' ), get_post_type_archive_link( 'wynd_maker' ) ),
			$page( $pages['how-it-works'] ),
			$page( $pages['journal'] ),
		)
	);
	$crafts = array();
	foreach ( get_terms(
		array(
			'taxonomy'   => 'wynd_craft',
			'hide_empty' => false,
		)
	) as $t ) {
		$crafts[] = array(
			'menu-item-object-id' => $t->term_id,
			'menu-item-object'    => 'wynd_craft',
			'menu-item-type'      => 'taxonomy',
		);
	}
	$make( 'Footer: Explore', 'footer-explore', $crafts );
	$make( 'Footer: Makers', 'footer-sell', array( $page( $pages['sell'] ), $page( $pages['pricing'] ), $page( $pages['compare'] ), $page( $pages['dashboard'] ) ) );
	$make( 'Footer: Help', 'footer-help', array( $page( $pages['how-it-works'] ), $page( $pages['reviews'] ), $page( $pages['trust-safety'] ), $page( $pages['about'] ), $page( $pages['contact'] ) ) );
}

/**
 * Sample buyer, orders, conversation and reviews.
 *
 * @param array<string,int> $l    Listing IDs by slug.
 * @param string            $pass Demo password.
 */
function wynd_setup_samples( $l, $pass ) {
	if ( wynd_sample_ids()['orders'] ) {
		return; // Already there.
	}
	$robin   = wynd_demo_user( 'robin', 'Robin Ashworth', 'wynd_buyer', $pass );
	$buyers  = array();
	$names   = array( 'Elena Marsh', 'Sam Okoro', 'Josh Tranter', 'Mira Patel', 'Owen Davies', 'Leah Rowe', 'Femi Adeyemi', 'Kit Lawson' );
	foreach ( $names as $n ) {
		$buyers[] = wynd_demo_user( sanitize_user( strtolower( str_replace( ' ', '.', $n ) ), true ), $n, 'wynd_buyer', $pass );
	}
	$reviews = array(
		array( 'speckled-stoneware-mug', 5, __( 'My new favourite mug — it holds a proper amount of tea and the handle fits perfectly. Collected it from the garden studio and Imogen showed me the kiln.', 'wyndwares-core' ) ),
		array( 'speckled-stoneware-mug', 5, __( 'Bought two as a gift. Beautiful speckles and really well balanced.', 'wyndwares-core' ) ),
		array( 'odd-glaze-nesting-bowls', 4, __( 'Lovely mix of colours. One was slightly smaller than the others but that’s the charm.', 'wyndwares-core' ) ),
		array( 'wheel-throwing-taster', 5, __( 'Total beginner and I threw three pots! Small group, patient teaching, and my bowl came back glazed and gorgeous.', 'wyndwares-core' ) ),
		array( 'wheel-throwing-taster', 5, __( 'Booked for my partner’s birthday and we both loved it. Wear old jeans.', 'wyndwares-core' ) ),
		array( 'turned-ash-serving-bowl', 5, __( 'You can feel the care in it. Tomasz told me exactly which tree it came from.', 'wyndwares-core' ) ),
		array( 'spoon-carving-evening', 5, __( 'Calm, safe, and I now own a spoon I made with an axe. Brilliant evening.', 'wyndwares-core' ) ),
		array( 'olive-heart-dishes', 4, __( 'Sweet little dish, gorgeous grain. Smaller than I imagined but perfect for rings.', 'wyndwares-core' ) ),
		array( 'cable-knit-beanie', 5, __( 'Warm, soft and not itchy at all. Hana even reshaped the brim for me.', 'wyndwares-core' ) ),
		array( 'beginners-knitting-circle', 5, __( 'Friendliest two hours of my week. I finally understand purl stitch.', 'wyndwares-core' ) ),
		array( 'rust-rib-scarf', 5, __( 'The colour is incredible in person — like autumn leaves.', 'wyndwares-core' ) ),
		array( 'hammered-leaf-earrings', 5, __( 'So light I forget I’m wearing them. Collected from the workshop window on my lunch break.', 'wyndwares-core' ) ),
		array( 'bead-loom-bracelet-workshop', 4, __( 'Fiddly but fun, and Priya was very patient. Took home a finished bracelet and the loom.', 'wyndwares-core' ) ),
		array( 'macrame-bead-bracelets', 5, __( 'Bought three for friends. They all asked where they came from.', 'wyndwares-core' ) ),
		array( 'fig-cedar-amber-candle', 4, __( 'Lovely scent throw in a small room. Will refill the jar.', 'wyndwares-core' ) ),
		array( 'cold-process-soap-bundle', 5, __( 'The unscented bar is the only soap my sensitive skin tolerates. Stocking up.', 'wyndwares-core' ) ),
		array( 'saddle-stitched-card-wallet', 5, __( 'Slim, sturdy and the stitching is immaculate. Already looking better with age.', 'wyndwares-core' ) ),
		array( 'hand-stitched-belt', 5, __( 'Cut to my size while I waited. Should last decades.', 'wyndwares-core' ) ),
		array( 'seagrass-belly-basket', 4, __( 'Sturdy and generous — now our laundry basket. A few loose ends trimmed easily.', 'wyndwares-core' ) ),
		array( 'willow-weaving-day', 5, __( 'Hard work but so satisfying to carry home a basket I wove myself. Lunch by the river was a bonus.', 'wyndwares-core' ) ),
	);
	$days = 70;
	foreach ( $reviews as $i => $r ) {
		if ( empty( $l[ $r[0] ] ) ) {
			continue;
		}
		$lid   = $l[ $r[0] ];
		$buyer = $buyers[ $i % count( $buyers ) ];
		$d     = wynd_listing_data( $lid );
		$sess  = 'workshop' === $d['kind'] ? wp_date( 'Y-m-d', strtotime( '-' . ( $days - 2 ) . ' days' ) ) . ' 10:00' : '';
		$oid   = wynd_demo_order( $buyer, $lid, 'completed', $days, array( 'session' => $sess ) );
		$days  = max( 4, $days - 3 );
		$u     = get_userdata( $buyer );
		$cid   = wp_insert_comment(
			array(
				'comment_post_ID'      => $lid,
				'comment_content'      => $r[2],
				'comment_type'         => 'wynd_review',
				'user_id'              => $buyer,
				'comment_author'       => $u ? $u->display_name : 'Neighbour',
				'comment_author_email' => $u ? $u->user_email : '',
				'comment_approved'     => 1,
				'comment_date'         => wp_date( 'Y-m-d H:i:s', time() - ( $days + 1 ) * DAY_IN_SECONDS ),
				'comment_date_gmt'     => gmdate( 'Y-m-d H:i:s', time() - ( $days + 1 ) * DAY_IN_SECONDS ),
			)
		);
		add_comment_meta( $cid, 'rating', $r[1] );
		add_comment_meta( $cid, '_wynd_order', $oid );
		add_comment_meta( $cid, '_wynd_maker', $d['maker'] );
		add_comment_meta( $cid, 'verified', 1 );
		add_comment_meta( $cid, '_wynd_sample', 1 );
		update_post_meta( $oid, '_wynd_reviewed', 1 );
		if ( 0 === $i ) {
			update_comment_meta( $cid, '_wynd_reply', __( 'Thank you Elena — lovely to meet you at the studio!', 'wyndwares-core' ) );
		}
		wynd_recount_ratings( $lid );
		update_post_meta( $d['maker'], '_wynd_sales', (int) get_post_meta( $d['maker'], '_wynd_sales', true ) + 1 );
	}

	// Robin's own activity, to show every order state in the dashboard.
	if ( $robin ) {
		$mug  = isset( $l['speckled-stoneware-mug'] ) ? $l['speckled-stoneware-mug'] : 0;
		$knit = isset( $l['beginners-knitting-circle'] ) ? $l['beginners-knitting-circle'] : 0;
		$sat  = isset( $l['waxed-leather-satchel'] ) ? $l['waxed-leather-satchel'] : 0;
		$cand = isset( $l['copper-lid-candle-set'] ) ? $l['copper-lid-candle-set'] : 0;
		if ( $mug ) {
			wynd_demo_order( $robin, $mug, 'requested', 0, array( 'qty' => 2, 'note' => __( 'Could I collect on Saturday morning?', 'wyndwares-core' ) ) );
		}
		if ( $knit ) {
			$s = wynd_listing_sessions( $knit );
			if ( $s ) {
				wynd_demo_order( $robin, $knit, 'accepted', 1, array( 'session' => $s[0]['start'] ) );
			}
		}
		if ( $sat ) {
			wynd_demo_order( $robin, $sat, 'requested', 2, array( 'note' => __( 'Dark brown, A4 size with a long strap please — it’s for my daughter starting university in September.', 'wyndwares-core' ) ) );
		}
		if ( $cand ) {
			wynd_demo_order( $robin, $cand, 'completed', 12 );
		}
		if ( $mug ) {
			$t = wynd_thread_for( $robin, (int) get_post_field( 'post_author', $mug ), $mug );
			update_post_meta( $t, '_wynd_sample', 1 );
			wynd_add_message( $t, $robin, __( "About “Speckled stoneware mug, 350 ml”:\nHi Imogen! Do the mugs come in a darker glaze too?", 'wyndwares-core' ) );
			wynd_add_message( $t, (int) get_post_field( 'post_author', $mug ), __( 'Hi Robin — I have two in tenmoku brown coming out of the kiln on Friday. Want me to hold one?', 'wyndwares-core' ) );
		}
		update_user_meta( $robin, '_wynd_saved', array_values( array_filter( array( $l['tan-leather-tote'] ?? 0, $l['patchwork-lap-blanket'] ?? 0, $l['willow-weaving-day'] ?? 0 ) ) ) );
	}
}

/**
 * Journal posts.
 *
 * @return array<string,array<string,mixed>>
 */
function wynd_demo_posts() {
	$city = wynd_city();
	return array(
		'how-to-buy-handmade-locally' => array(
			/* translators: %s: city */
			'title'   => sprintf( __( 'How to buy handmade locally in %s (and why it’s worth it)', 'wyndwares-core' ), $city ),
			'excerpt' => __( 'Collection instead of courier boxes, makers you can actually meet, and gifts with a story. A short guide to buying handmade close to home.', 'wyndwares-core' ),
			'img'     => 'm-stall',
			'days'    => 6,
			'content' => __( "<!-- wp:paragraph -->\n<p>Buying handmade locally is a little different from clicking “add to basket”. You’re dealing with one person who made the thing, often in a spare room or a shared studio a few streets away. That’s the best part — and it helps to know how it works.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2>1. Start with what you need, then filter by neighbourhood</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Browse by craft, then narrow by neighbourhood and “collect from the maker”. Collection keeps prices fair (no courier markup) and you get to see the workshop.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2>2. Ask before you buy</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Every listing has an “Ask the maker” button. Makers can often tweak a colour, hold an item until the weekend, or tell you when the next batch is out of the kiln.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2>3. Requests, not instant checkout</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Because everything is made by hand in small numbers, you send a request first. The maker confirms it’s available (or quotes for a commission), then you pay them on collection or as they arrange. Nothing is charged until they say yes.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2>4. Book a workshop</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>The quickest way to understand why handmade costs what it does is to try it. Two hours on a pottery wheel will change how you look at a mug forever.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2>5. Leave a review</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Only buyers with a completed order can review, so every review is real. A few honest sentences help other neighbours find good makers — and help makers keep doing what they do.</p>\n<!-- /wp:paragraph -->", 'wyndwares-core' ),
		),
		'what-counts-as-handmade'     => array(
			'title'   => __( 'What counts as handmade on Wyndwares?', 'wyndwares-core' ),
			'excerpt' => __( 'Our rules on handmade, designed-by-the-maker and resold goods — and how we check every new maker in person.', 'wyndwares-core' ),
			'img'     => 'm-sign',
			'days'    => 18,
			'content' => __( "<!-- wp:paragraph -->\n<p>“Handmade” gets stretched a long way online. Here’s exactly what we mean, and how we keep it that way.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2>Made by the maker</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Everything listed must be made — or substantially finished — by the maker or their small studio team. Using a kiln, a lathe or a sewing machine is fine. Buying finished goods to resell is not.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2>Local, for real</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Makers must be based in or near town. Every new shop is reviewed by a person; verified makers have also shown us their workshop, in person or on a video call.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2>Every listing is checked</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>New listings from unverified makers go to a review queue before they appear. We check photos are of the maker’s own work, descriptions are honest and the item is allowed. Anyone can report a listing; reports go straight to our moderation team.</p>\n<!-- /wp:paragraph -->", 'wyndwares-core' ),
		),
		'your-first-craft-workshop'   => array(
			'title'   => __( 'Your first craft workshop: what to expect', 'wyndwares-core' ),
			'excerpt' => __( 'Group sizes, what to wear, what you take home — a beginner’s guide to booking a pottery, knitting or woodcarving class.', 'wyndwares-core' ),
			'img'     => 'k-artclass',
			'days'    => 31,
			'content' => __( "<!-- wp:paragraph -->\n<p>Never taken a craft class? You’re exactly who they’re for. Here’s what a typical local workshop looks like.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2>Small groups</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Most workshops take between five and ten people, so the maker can help everyone. Seats are limited — the booking page shows how many are left on each date.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2>Everything is included</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Materials, tools and usually tea are in the price. Each listing tells you what to wear or bring — old clothes for pottery, closed shoes for woodwork.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2>You take something home</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>A spoon, a bracelet, two candles — or, for pottery, a fired and glazed piece ready to collect a few weeks later.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2>How booking works</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Pick a date and number of seats and send a booking request. The maker confirms, your seats are held, and you pay as they arrange. Can’t make it? Cancel from your dashboard before the maker marks the session confirmed.</p>\n<!-- /wp:paragraph -->", 'wyndwares-core' ),
		),
	);
}

/**
 * Rules & safety page content.
 *
 * @return string
 */
function wynd_demo_rules_content() {
	return __( "<!-- wp:paragraph {\"className\":\"lead\"} -->\n<p class=\"lead\">Wyndwares is a marketplace for things made by hand by people who live nearby. These rules keep it that way.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2>For makers</h2>\n<!-- /wp:heading -->\n\n<!-- wp:list -->\n<ul><li>Sell only what you make (or co-make in a small studio). No reselling.</li><li>Be local — based in or near town, able to meet buyers for collection.</li><li>Use photos of your own work and describe it honestly, including seconds and flaws.</li><li>Reply to requests within 48 hours and keep arrangements in Wyndwares messages.</li><li>Honour your shop policies on returns, commissions and cancellations.</li></ul>\n<!-- /wp:list -->\n\n<!-- wp:heading -->\n<h2>For buyers</h2>\n<!-- /wp:heading -->\n\n<!-- wp:list -->\n<ul><li>Send requests you intend to keep, and cancel early if plans change.</li><li>Pay the maker as agreed when your order is accepted.</li><li>Review honestly — reviews are tied to completed orders.</li></ul>\n<!-- /wp:list -->\n\n<!-- wp:heading -->\n<h2>Not allowed</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Mass-produced or resold goods; weapons; food and cosmetics without the required local registration; items that copy someone else’s designs or trademarks; anything unsafe or illegal.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2>How we moderate</h2>\n<!-- /wp:heading -->\n\n<!-- wp:list -->\n<ul><li><strong>New makers</strong> are reviewed by a person before their shop goes live.</li><li><strong>Verified makers</strong> have shown us their workshop in person or on video and carry a badge.</li><li><strong>New listings</strong> from unverified makers are checked before they appear.</li><li><strong>Reports</strong> from anyone go to our moderation queue; we can hide listings, reviews or shops while we look into it.</li></ul>\n<!-- /wp:list -->\n\n<!-- wp:heading -->\n<h2>Staying safe</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Keep conversations and arrangements on Wyndwares. Meet for collection at the maker’s studio or a public place. If anything feels wrong, use “Report this” on the page or the conversation.</p>\n<!-- /wp:paragraph -->", 'wyndwares-core' );
}

/**
 * About page content.
 *
 * @return string
 */
function wynd_demo_about_content() {
	return __( "<!-- wp:paragraph {\"className\":\"lead\"} -->\n<p class=\"lead\">A <em>wynd</em> is an old word for a narrow lane between houses. Wyndwares is the marketplace for the things made along them.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>There are potters, woodturners, knitters and jewellers in every town — working in garden sheds, spare rooms and shared studios. Global marketplaces bury them under mass-produced listings and courier fees. Craft fairs happen twice a year.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Wyndwares keeps it close to home: every maker is local and checked by a person, buyers collect from the workshop or get it hand-delivered, and workshops let you learn the craft from the person who sells it.</p>\n<!-- /wp:paragraph -->", 'wyndwares-core' );
}
