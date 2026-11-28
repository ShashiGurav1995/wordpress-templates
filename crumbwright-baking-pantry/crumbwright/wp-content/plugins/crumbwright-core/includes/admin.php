<?php
/**
 * Admin: Tools → Crumbwright Setup (demo store, newsletter export) and the "Bake pulse" dashboard widget.
 *
 * @package CrumbwrightCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Tools page.
 */
function crumbwright_core_admin_menu() {
	add_management_page( __( 'Crumbwright Setup', 'crumbwright-core' ), __( 'Crumbwright Setup', 'crumbwright-core' ), 'manage_options', 'crumbwright-setup', 'crumbwright_core_setup_page' );
}
add_action( 'admin_menu', 'crumbwright_core_admin_menu' );

/**
 * Tools page markup.
 */
function crumbwright_core_setup_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$done = isset( $_GET['cw_demo'] ) ? sanitize_key( wp_unslash( $_GET['cw_demo'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$subs  = crumbwright_core_count_subscribers();
	$log   = get_option( 'crumbwright_demo_log', array() );
	$setup = get_option( 'crumbwright_store_setup_log', array() );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Crumbwright Setup', 'crumbwright-core' ); ?></h1>
		<?php if ( 'done' === $done ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Demo store created. Visit your site to see it — then set up payments, shipping and tax under WooCommerce → Settings.', 'crumbwright-core' ); ?></p></div>
		<?php elseif ( 'store' === $done ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Store setup finished: payments, shipping rules, legal and contact pages, menus and checkout are ready.', 'crumbwright-core' ); ?></p></div>
		<?php elseif ( 'nowc' === $done ) : ?>
			<div class="notice notice-error"><p><?php esc_html_e( 'Please activate WooCommerce first.', 'crumbwright-core' ); ?></p></div>
		<?php endif; ?>

		<div class="card" style="max-width:760px">
			<h2><?php esc_html_e( '1. Create the demo store', 'crumbwright-core' ); ?></h2>
			<p><?php esc_html_e( 'One click creates 9 departments, dietary labels and bake types, 30 specialty ingredients with baker details, Pantry Box plan products, sample reviews, the Booking / Pricing / Reviews / Compare / Track order / Shipping pages, 3 journal posts, menus, a static front page and branded email colours.', 'crumbwright-core' ); ?></p>
			<p><?php esc_html_e( 'Safe to run more than once: existing items (matched by SKU, slug or title) are left alone.', 'crumbwright-core' ); ?></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'crumbwright_demo', 'crumbwright_demo_nonce' ); ?>
				<input type="hidden" name="action" value="crumbwright_demo">
				<?php submit_button( __( 'Create demo store', 'crumbwright-core' ), 'primary', 'submit', false ); ?>
			</form>
			<?php if ( $log ) : ?>
				<p class="description">
					<?php
					/* translators: 1: date, 2: summary */
					echo esc_html( sprintf( __( 'Last run %1$s — %2$s', 'crumbwright-core' ), $log['date'], $log['summary'] ) );
					?>
				</p>
			<?php endif; ?>
		</div>

		<div class="card" style="max-width:760px">
			<h2><?php esc_html_e( '2. Newsletter sign-ups', 'crumbwright-core' ); ?></h2>
			<?php /* translators: %d: number of subscribers */ ?>
			<p><?php echo esc_html( sprintf( _n( '%d subscriber so far.', '%d subscribers so far.', $subs, 'crumbwright-core' ), $subs ) ); ?> <a href="<?php echo esc_url( admin_url( 'admin.php?page=crumbwright-subscribers' ) ); ?>"><?php esc_html_e( 'Manage subscribers', 'crumbwright-core' ); ?></a></p>
			<?php if ( $subs ) : ?>
				<p><a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=crumbwright_export_subscribers' ), 'crumbwright_export' ) ); ?>"><?php esc_html_e( 'Download CSV', 'crumbwright-core' ); ?></a></p>
			<?php endif; ?>
		</div>

		<div class="card" style="max-width:760px">
			<h2><?php esc_html_e( '3. Finish store setup', 'crumbwright-core' ); ?></h2>
			<p><?php esc_html_e( 'Turns on Cash on delivery and Bank transfer, makes free shipping win over the flat rate once it qualifies, switches Cart and Checkout to the classic templates the theme styles, publishes the Privacy, Returns, Terms and Contact pages, adds them to the Help menu, sets the store address and removes the WordPress sample content.', 'crumbwright-core' ); ?></p>
			<p><?php esc_html_e( 'Safe to run more than once; pages you have edited are left alone.', 'crumbwright-core' ); ?></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'crumbwright_store_setup', 'crumbwright_store_nonce' ); ?>
				<input type="hidden" name="action" value="crumbwright_store_setup">
				<?php submit_button( __( 'Finish store setup', 'crumbwright-core' ), 'secondary', 'submit', false ); ?>
			</form>
			<?php if ( $setup ) : ?>
				<p class="description"><?php echo esc_html( sprintf( /* translators: %s: date */ __( 'Last run %s', 'crumbwright-core' ), $setup['date'] ) ); ?></p>
			<?php endif; ?>
		</div>

		<div class="card" style="max-width:760px">
			<h2><?php esc_html_e( '4. Finish your launch checklist', 'crumbwright-core' ); ?></h2>
			<ol>
				<li><?php esc_html_e( 'WooCommerce → Settings → Payments: connect WooPayments, Stripe or PayPal for card payments (step 3 only enables offline methods), and add your real bank details to Direct bank transfer.', 'crumbwright-core' ); ?></li>
				<li><?php esc_html_e( 'WooCommerce → Settings → Shipping: flat rate, free shipping over your threshold, and local pickup.', 'crumbwright-core' ); ?></li>
				<li><?php esc_html_e( 'WooCommerce → Settings → Tax.', 'crumbwright-core' ); ?></li>
				<li><?php esc_html_e( 'Appearance → Customize → Crumbwright storefront: announcement bar, hero copy, free-shipping threshold.', 'crumbwright-core' ); ?></li>
				<li><?php esc_html_e( 'Replace sample copy, stats and producer stories with your own; add product photos (they replace the illustrations automatically).', 'crumbwright-core' ); ?></li>
			</ol>
		</div>
	</div>
	<?php
}

/**
 * Run the demo importer.
 */
function crumbwright_core_handle_demo() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'crumbwright-core' ) );
	}
	check_admin_referer( 'crumbwright_demo', 'crumbwright_demo_nonce' );
	if ( ! class_exists( 'WooCommerce' ) ) {
		wp_safe_redirect( admin_url( 'tools.php?page=crumbwright-setup&cw_demo=nowc' ) );
		exit;
	}
	crumbwright_core_run_demo();
	wp_safe_redirect( admin_url( 'tools.php?page=crumbwright-setup&cw_demo=done' ) );
	exit;
}
add_action( 'admin_post_crumbwright_demo', 'crumbwright_core_handle_demo' );

/**
 * Run the store setup (payments, legal pages, contact page, checkout).
 */
function crumbwright_core_handle_store_setup() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'crumbwright-core' ) );
	}
	check_admin_referer( 'crumbwright_store_setup', 'crumbwright_store_nonce' );
	if ( ! class_exists( 'WooCommerce' ) ) {
		wp_safe_redirect( admin_url( 'tools.php?page=crumbwright-setup&cw_demo=nowc' ) );
		exit;
	}
	crumbwright_core_setup_store();
	wp_safe_redirect( admin_url( 'tools.php?page=crumbwright-setup&cw_demo=store' ) );
	exit;
}
add_action( 'admin_post_crumbwright_store_setup', 'crumbwright_core_handle_store_setup' );

/**
 * CSV export of subscribers.
 */
function crumbwright_core_export_subscribers() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'crumbwright-core' ) );
	}
	check_admin_referer( 'crumbwright_export' );
	global $wpdb;
	$table = crumbwright_core_table( 'subscribers' );
	$subs  = $wpdb->get_results( "SELECT email, interest, source, status, created_at AS date FROM {$table} ORDER BY id ASC", ARRAY_A ); // phpcs:ignore WordPress.DB
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=crumbwright-subscribers-' . gmdate( 'Y-m-d' ) . '.csv' );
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
add_action( 'admin_post_crumbwright_export_subscribers', 'crumbwright_core_export_subscribers' );

/**
 * Dashboard widget.
 */
function crumbwright_core_dashboard_widget() {
	if ( current_user_can( 'edit_shop_orders' ) || current_user_can( 'manage_woocommerce' ) ) {
		wp_add_dashboard_widget( 'crumbwright_pulse', __( 'Bake pulse', 'crumbwright-core' ), 'crumbwright_core_dashboard_widget_html' );
	}
}
add_action( 'wp_dashboard_setup', 'crumbwright_core_dashboard_widget' );

/**
 * Widget markup.
 */
function crumbwright_core_dashboard_widget_html() {
	if ( ! function_exists( 'wc_get_orders' ) ) {
		echo '<p>' . esc_html__( 'Activate WooCommerce to see store stats.', 'crumbwright-core' ) . '</p>';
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
	$heat_orders = 0;
	foreach ( array_slice( $to_pack, 0, 100 ) as $oid ) {
		$order = wc_get_order( $oid );
		foreach ( $order ? $order->get_items() : array() as $item ) {
			$product = $item->get_product();
			$parent  = ( $product && $product->get_parent_id() ) ? wc_get_product( $product->get_parent_id() ) : $product;
			if ( $parent && 'yes' === $parent->get_meta( '_cw_heat' ) ) {
				$heat_orders++;
				break;
			}
		}
	}
	$bookings = get_posts(
		array(
			'post_type'      => 'cw_booking',
			'posts_per_page' => 5,
			'meta_key'       => '_cw_date', // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'        => 'meta_value',
			'order'          => 'ASC',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'     => '_cw_date',
					'value'   => wp_date( 'Y-m-d' ),
					'compare' => '>=',
				),
				array(
					'key'     => '_cw_status',
					'value'   => array( 'pending', 'confirmed' ),
					'compare' => 'IN',
				),
			),
		)
	);
	$low = wc_get_products(
		array(
			'limit'        => 5,
			'stock_status' => array( 'instock', 'outofstock' ),
			'manage_stock' => true,
			'orderby'      => 'meta_value_num',
			'meta_key'     => '_stock', // phpcs:ignore WordPress.DB.SlowDBQuery
			'order'        => 'ASC',
		)
	);
	$legacy     = 'shop_order' === crumbwright_core_order_screen();
	$orders_url = $legacy ? admin_url( 'edit.php?post_type=shop_order' ) : admin_url( 'admin.php?page=wc-orders' );
	$status_key = $legacy ? 'post_status' : 'status';
	echo '<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-bottom:12px">';
	$tiles = array(
		array( count( $to_pack ), __( 'to weigh & pack', 'crumbwright-core' ), add_query_arg( $status_key, 'wc-processing', $orders_url ) ),
		array( $heat_orders, __( 'need cold packs', 'crumbwright-core' ), add_query_arg( $status_key, 'wc-processing', $orders_url ) ),
		array( count( $transit ), __( 'in transit', 'crumbwright-core' ), add_query_arg( $status_key, 'wc-shipped', $orders_url ) ),
	);
	foreach ( $tiles as $t ) {
		echo '<a href="' . esc_url( $t[2] ) . '" style="background:#fbf1df;border-radius:8px;padding:10px;text-decoration:none;color:#3b241a"><strong style="font-size:22px;display:block">' . esc_html( $t[0] ) . '</strong>' . esc_html( $t[1] ) . '</a>';
	}
	echo '</div>';

	$new_msgs = crumbwright_core_count_messages( 'new' );
	echo '<p><a href="' . esc_url( admin_url( 'admin.php?page=crumbwright-messages&status=new' ) ) . '">' . esc_html( sprintf( /* translators: %d: count */ _n( '%d new contact message', '%d new contact messages', $new_msgs, 'crumbwright-core' ), $new_msgs ) ) . '</a> · <a href="' . esc_url( admin_url( 'admin.php?page=crumbwright-subscribers' ) ) . '">' . esc_html( sprintf( /* translators: %d: count */ _n( '%d newsletter subscriber', '%d newsletter subscribers', crumbwright_core_count_subscribers(), 'crumbwright-core' ), crumbwright_core_count_subscribers() ) ) . '</a></p>';

	echo '<h3>' . esc_html__( 'Upcoming bookings', 'crumbwright-core' ) . '</h3>';
	if ( $bookings ) {
		echo '<ul>';
		foreach ( $bookings as $b ) {
			echo '<li><a href="' . esc_url( get_edit_post_link( $b->ID ) ) . '">' . esc_html( get_the_title( $b ) ) . '</a> — ' . esc_html( get_post_meta( $b->ID, '_cw_status', true ) ) . '</li>';
		}
		echo '</ul>';
	} else {
		echo '<p>' . esc_html__( 'No upcoming bookings.', 'crumbwright-core' ) . '</p>';
	}

	echo '<h3>' . esc_html__( 'Lowest stock', 'crumbwright-core' ) . '</h3>';
	if ( $low ) {
		echo '<ul>';
		foreach ( $low as $p ) {
			echo '<li><a href="' . esc_url( get_edit_post_link( $p->get_id() ) ) . '">' . esc_html( $p->get_name() ) . '</a> — ' . esc_html( (string) (int) $p->get_stock_quantity() ) . '</li>';
		}
		echo '</ul>';
	} else {
		echo '<p>' . esc_html__( 'No stock-managed products yet.', 'crumbwright-core' ) . '</p>';
	}
}
