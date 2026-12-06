<?php
/**
 * Admin: Tools → Weftmark Setup (demo store, store setup, newsletter export) and the "Studio pulse" dashboard widget.
 *
 * @package WeftmarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Tools page.
 */
function weftmark_core_admin_menu() {
	add_management_page( __( 'Weftmark Setup', 'weftmark-core' ), __( 'Weftmark Setup', 'weftmark-core' ), 'manage_options', 'weftmark-setup', 'weftmark_core_setup_page' );
}
add_action( 'admin_menu', 'weftmark_core_admin_menu' );

/**
 * Tools page markup.
 */
function weftmark_core_setup_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$done  = isset( $_GET['wm_demo'] ) ? sanitize_key( wp_unslash( $_GET['wm_demo'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$subs  = weftmark_core_count_subscribers();
	$log   = get_option( 'weftmark_demo_log', array() );
	$setup = get_option( 'weftmark_store_setup_log', array() );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Weftmark Setup', 'weftmark-core' ); ?></h1>
		<?php if ( 'done' === $done ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Demo store created. Visit your site to see it — then run step 2 to switch on payments, shipping and the legal pages.', 'weftmark-core' ); ?></p></div>
		<?php elseif ( 'store' === $done ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Store setup finished: rupee pricing, India shipping zone, payments, legal and contact pages, menus and classic checkout are ready.', 'weftmark-core' ); ?></p></div>
		<?php elseif ( 'nowc' === $done ) : ?>
			<div class="notice notice-error"><p><?php esc_html_e( 'Please activate WooCommerce first.', 'weftmark-core' ); ?></p></div>
		<?php endif; ?>

		<div class="card" style="max-width:760px">
			<h2><?php esc_html_e( '1. Create the demo store', 'weftmark-core' ); ?></h2>
			<p><?php esc_html_e( 'One click creates 8 garment categories, 10 regions, 9 crafts, 8 colours, 12 maker collectives, 32 handmade pieces (sized pieces as real variations with per-size stock), Circle membership products, fit-aware sample reviews, the Booking / Pricing / Reviews / Compare / Track order / Shipping / Makers / Size guide pages, 3 journal posts, menus, a static front page and branded email colours. Prices are set in Indian rupees.', 'weftmark-core' ); ?></p>
			<p><?php esc_html_e( 'Safe to run more than once: existing items (matched by SKU, slug or title) are left alone.', 'weftmark-core' ); ?></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'weftmark_demo', 'weftmark_demo_nonce' ); ?>
				<input type="hidden" name="action" value="weftmark_demo">
				<?php submit_button( __( 'Create demo store', 'weftmark-core' ), 'primary', 'submit', false ); ?>
			</form>
			<?php if ( $log ) : ?>
				<p class="description">
					<?php
					/* translators: 1: date, 2: summary */
					echo esc_html( sprintf( __( 'Last run %1$s — %2$s', 'weftmark-core' ), $log['date'], $log['summary'] ) );
					?>
				</p>
			<?php endif; ?>
		</div>

		<div class="card" style="max-width:760px">
			<h2><?php esc_html_e( '2. Finish store setup', 'weftmark-core' ); ?></h2>
			<p><?php esc_html_e( 'Sets rupee pricing, creates an India shipping zone (₹99 flat, free over the Customizer threshold, studio pickup), turns on Cash/UPI on delivery and Bank transfer, switches Cart and Checkout to the classic templates the theme styles, publishes the Privacy, Exchanges & Returns, Terms and Contact pages, adds them to the Help menu, sets the studio address and removes the WordPress sample content.', 'weftmark-core' ); ?></p>
			<p><?php esc_html_e( 'Safe to run more than once; pages you have edited are left alone and an existing India shipping zone is kept.', 'weftmark-core' ); ?></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'weftmark_store_setup', 'weftmark_store_nonce' ); ?>
				<input type="hidden" name="action" value="weftmark_store_setup">
				<?php submit_button( __( 'Finish store setup', 'weftmark-core' ), 'secondary', 'submit', false ); ?>
			</form>
			<?php if ( $setup ) : ?>
				<p class="description"><?php echo esc_html( sprintf( /* translators: %s: date */ __( 'Last run %s', 'weftmark-core' ), $setup['date'] ) ); ?></p>
			<?php endif; ?>
		</div>

		<div class="card" style="max-width:760px">
			<h2><?php esc_html_e( '3. Newsletter sign-ups', 'weftmark-core' ); ?></h2>
			<?php /* translators: %d: number of subscribers */ ?>
			<p><?php echo esc_html( sprintf( _n( '%d subscriber so far.', '%d subscribers so far.', $subs, 'weftmark-core' ), $subs ) ); ?> <a href="<?php echo esc_url( admin_url( 'admin.php?page=weftmark-subscribers' ) ); ?>"><?php esc_html_e( 'Manage subscribers', 'weftmark-core' ); ?></a></p>
			<?php if ( $subs ) : ?>
				<p><a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=weftmark_export_subscribers' ), 'weftmark_export' ) ); ?>"><?php esc_html_e( 'Download CSV', 'weftmark-core' ); ?></a></p>
			<?php endif; ?>
		</div>

		<div class="card" style="max-width:760px">
			<h2><?php esc_html_e( '4. Your launch checklist', 'weftmark-core' ); ?></h2>
			<ol>
				<li><?php esc_html_e( 'WooCommerce → Settings → Payments: connect Razorpay, PayU, Stripe or PayPal for cards and UPI (step 2 only enables offline methods), and add your real bank details to Bank transfer.', 'weftmark-core' ); ?></li>
				<li><?php esc_html_e( 'WooCommerce → Settings → Tax: switch on GST and add your rates if you are registered.', 'weftmark-core' ); ?></li>
				<li><?php esc_html_e( 'Appearance → Customize → Weftmark storefront: announcement bar, hero copy, free-shipping threshold.', 'weftmark-core' ); ?></li>
				<li><?php esc_html_e( 'Products → each piece → Region & craft: check the maker’s share, hand-work days and fit notes; add photos (they replace the illustrations automatically).', 'weftmark-core' ); ?></li>
				<li><?php esc_html_e( 'Replace sample makers, reviews, stats and studio address with your own before launch.', 'weftmark-core' ); ?></li>
			</ol>
		</div>
	</div>
	<?php
}

/**
 * Run the demo importer.
 */
function weftmark_core_handle_demo() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'weftmark-core' ) );
	}
	check_admin_referer( 'weftmark_demo', 'weftmark_demo_nonce' );
	if ( ! class_exists( 'WooCommerce' ) ) {
		wp_safe_redirect( admin_url( 'tools.php?page=weftmark-setup&wm_demo=nowc' ) );
		exit;
	}
	weftmark_core_run_demo();
	wp_safe_redirect( admin_url( 'tools.php?page=weftmark-setup&wm_demo=done' ) );
	exit;
}
add_action( 'admin_post_weftmark_demo', 'weftmark_core_handle_demo' );

/**
 * Run the store setup.
 */
function weftmark_core_handle_store_setup() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'weftmark-core' ) );
	}
	check_admin_referer( 'weftmark_store_setup', 'weftmark_store_nonce' );
	if ( ! class_exists( 'WooCommerce' ) ) {
		wp_safe_redirect( admin_url( 'tools.php?page=weftmark-setup&wm_demo=nowc' ) );
		exit;
	}
	weftmark_core_setup_store();
	wp_safe_redirect( admin_url( 'tools.php?page=weftmark-setup&wm_demo=store' ) );
	exit;
}
add_action( 'admin_post_weftmark_store_setup', 'weftmark_core_handle_store_setup' );

/**
 * CSV export of subscribers.
 */
function weftmark_core_export_subscribers() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'weftmark-core' ) );
	}
	check_admin_referer( 'weftmark_export' );
	global $wpdb;
	$table = weftmark_core_table( 'subscribers' );
	$subs  = $wpdb->get_results( "SELECT email, interest, source, status, created_at AS date FROM {$table} ORDER BY id ASC", ARRAY_A ); // phpcs:ignore WordPress.DB
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=weftmark-subscribers-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' );
	fputcsv( $out, array( 'email', 'interest', 'source', 'status', 'date' ) );
	foreach ( (array) $subs as $row ) {
		// Neutralise spreadsheet formulas.
		$row = array_map(
			static function ( $v ) {
				$v = (string) $v;
				return preg_match( '/^[=+\-@]/', $v ) ? "'" . $v : $v;
			},
			array( $row['email'], $row['interest'], $row['source'], $row['status'], $row['date'] )
		);
		fputcsv( $out, $row );
	}
	fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	exit;
}
add_action( 'admin_post_weftmark_export_subscribers', 'weftmark_core_export_subscribers' );

/**
 * Dashboard widget.
 */
function weftmark_core_dashboard_widget() {
	if ( current_user_can( 'edit_shop_orders' ) || current_user_can( 'manage_woocommerce' ) ) {
		wp_add_dashboard_widget( 'weftmark_pulse', __( 'Studio pulse', 'weftmark-core' ), 'weftmark_core_dashboard_widget_html' );
	}
}
add_action( 'wp_dashboard_setup', 'weftmark_core_dashboard_widget' );

/**
 * Widget markup: orders to pack, tailoring jobs, gift wraps, in transit, Try-On boxes, upcoming bookings, low stock.
 */
function weftmark_core_dashboard_widget_html() {
	if ( ! function_exists( 'wc_get_orders' ) ) {
		echo '<p>' . esc_html__( 'Activate WooCommerce to see store stats.', 'weftmark-core' ) . '</p>';
		return;
	}
	$to_pack = wc_get_orders(
		array(
			'status' => array( 'processing' ),
			'limit'  => -1,
			'return' => 'ids',
		)
	);
	$transit = wc_get_orders(
		array(
			'status' => array( 'shipped' ),
			'limit'  => -1,
			'return' => 'ids',
		)
	);
	$tailor_jobs = 0;
	$gift_orders = 0;
	foreach ( array_slice( $to_pack, 0, 100 ) as $oid ) {
		$order = wc_get_order( $oid );
		if ( ! $order ) {
			continue;
		}
		foreach ( $order->get_items() as $item ) {
			if ( $item->get_meta( __( 'Tailoring', 'weftmark-core' ) ) ) {
				$tailor_jobs += (int) $item->get_quantity();
			}
		}
		$gift_orders += 'yes' === $order->get_meta( '_wm_giftwrap' ) ? 1 : 0;
	}
	$upcoming = array(
		array(
			'key'     => '_wm_date',
			'value'   => wp_date( 'Y-m-d' ),
			'compare' => '>=',
		),
		array(
			'key'     => '_wm_status',
			'value'   => array( 'pending', 'confirmed' ),
			'compare' => 'IN',
		),
	);
	$tryons   = get_posts(
		array(
			'post_type'      => 'wm_booking',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => array_merge( // phpcs:ignore WordPress.DB.SlowDBQuery
				$upcoming,
				array(
					array(
						'key'   => '_wm_service',
						'value' => 'home-tryon',
					),
				)
			),
		)
	);
	$bookings = get_posts(
		array(
			'post_type'      => 'wm_booking',
			'posts_per_page' => 5,
			'meta_key'       => '_wm_date', // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'        => 'meta_value',
			'order'          => 'ASC',
			'meta_query'     => $upcoming, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	$low      = wc_get_products(
		array(
			'limit'        => 6,
			'type'         => array( 'simple', 'variation' ),
			'manage_stock' => true,
			'orderby'      => 'meta_value_num',
			'meta_key'     => '_stock', // phpcs:ignore WordPress.DB.SlowDBQuery
			'order'        => 'ASC',
		)
	);
	$legacy     = 'shop_order' === weftmark_core_order_screen();
	$orders_url = $legacy ? admin_url( 'edit.php?post_type=shop_order' ) : admin_url( 'admin.php?page=wc-orders' );
	$status_key = $legacy ? 'post_status' : 'status';
	echo '<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-bottom:12px">';
	$tiles = array(
		array( count( $to_pack ), __( 'orders to check & pack', 'weftmark-core' ), add_query_arg( $status_key, 'wc-processing', $orders_url ) ),
		array( $tailor_jobs, __( 'hems to tailor', 'weftmark-core' ), add_query_arg( $status_key, 'wc-processing', $orders_url ) ),
		array( $gift_orders, __( 'gift wraps', 'weftmark-core' ), add_query_arg( $status_key, 'wc-processing', $orders_url ) ),
		array( count( $transit ), __( 'in transit', 'weftmark-core' ), add_query_arg( $status_key, 'wc-shipped', $orders_url ) ),
		array( count( $tryons ), __( 'Try-On boxes to send', 'weftmark-core' ), admin_url( 'edit.php?post_type=wm_booking' ) ),
		array( weftmark_core_count_messages( 'new' ), __( 'new messages', 'weftmark-core' ), admin_url( 'admin.php?page=weftmark-messages&status=new' ) ),
	);
	foreach ( $tiles as $t ) {
		echo '<a href="' . esc_url( $t[2] ) . '" style="background:#f3ecdf;border-radius:8px;padding:10px;text-decoration:none;color:#1f2333"><strong style="font-size:22px;display:block;color:#26305a">' . esc_html( $t[0] ) . '</strong>' . esc_html( $t[1] ) . '</a>';
	}
	echo '</div>';

	echo '<h3>' . esc_html__( 'Upcoming bookings & Try-Ons', 'weftmark-core' ) . '</h3>';
	if ( $bookings ) {
		echo '<ul>';
		foreach ( $bookings as $b ) {
			echo '<li><a href="' . esc_url( get_edit_post_link( $b->ID ) ) . '">' . esc_html( get_the_title( $b ) ) . '</a> — ' . esc_html( get_post_meta( $b->ID, '_wm_status', true ) ) . '</li>';
		}
		echo '</ul>';
	} else {
		echo '<p>' . esc_html__( 'No upcoming bookings.', 'weftmark-core' ) . '</p>';
	}

	echo '<h3>' . esc_html__( 'Lowest stock (by size)', 'weftmark-core' ) . '</h3>';
	if ( $low ) {
		echo '<ul>';
		foreach ( $low as $p ) {
			$edit = $p->get_parent_id() ? $p->get_parent_id() : $p->get_id();
			echo '<li><a href="' . esc_url( get_edit_post_link( $edit ) ) . '">' . esc_html( wp_strip_all_tags( $p->get_formatted_name() ) ) . '</a> — ' . esc_html( (string) (int) $p->get_stock_quantity() ) . '</li>';
		}
		echo '</ul>';
	} else {
		echo '<p>' . esc_html__( 'No stock-managed products yet.', 'weftmark-core' ) . '</p>';
	}
}
