<?php
/**
 * Admin: Lullhaven menu, store snapshot dashboard widget and product list filters.
 *
 * @package LullhavenCore
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_menu',
	function () {
		add_menu_page(
			__( 'Lullhaven', 'lullhaven-core' ),
			__( 'Lullhaven', 'lullhaven-core' ),
			'manage_options',
			'lullhaven',
			'lhc_render_setup_page',
			'dashicons-heart',
			56
		);
		add_submenu_page( 'lullhaven', __( 'Store setup', 'lullhaven-core' ), __( 'Store setup', 'lullhaven-core' ), 'manage_options', 'lullhaven', 'lhc_render_setup_page' );
	},
	9
);

/**
 * Store snapshot widget.
 */
add_action(
	'wp_dashboard_setup',
	function () {
		if ( ! lhc_wc_active() || ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		wp_add_dashboard_widget( 'lhc_snapshot', __( 'Lullhaven — today’s to-do', 'lullhaven-core' ), 'lhc_dashboard_widget' );
	}
);

/**
 * Render snapshot widget.
 */
function lhc_dashboard_widget() {
	$count = function ( $status ) {
		return count(
			wc_get_orders(
				array(
					'status' => $status,
					'limit'  => 100,
					'return' => 'ids',
				)
			)
		);
	};
	$low_stock = wc_get_products(
		array(
			'limit'        => 5,
			'stock_status' => array( 'instock', 'onbackorder' ),
			'manage_stock' => true,
			'orderby'      => 'meta_value_num',
			'meta_key'     => '_stock', // phpcs:ignore WordPress.DB.SlowDBQuery
			'order'        => 'ASC',
		)
	);
	$threshold = (int) get_option( 'woocommerce_notify_low_stock_amount', 2 );
	$consults  = get_posts(
		array(
			'post_type'      => 'lh_consult',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_key'       => '_lh_status', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => 'new', // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	$hpos       = class_exists( '\Automattic\WooCommerce\Utilities\OrderUtil' ) && \Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled();
	$orders_url = $hpos ? admin_url( 'admin.php?page=wc-orders' ) : admin_url( 'edit.php?post_type=shop_order' );
	$status_arg = $hpos ? 'status' : 'post_status';
	$tiles      = array(
		array( $count( 'processing' ), __( 'Orders to pack', 'lullhaven-core' ), add_query_arg( $status_arg, 'wc-processing', $orders_url ) ),
		array( $count( 'shipped' ), __( 'In transit', 'lullhaven-core' ), add_query_arg( $status_arg, 'wc-shipped', $orders_url ) ),
		array( count( $consults ), __( 'New consult requests', 'lullhaven-core' ), admin_url( 'edit.php?post_type=lh_consult' ) ),
	);
	echo '<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-bottom:12px">';
	foreach ( $tiles as $tile ) {
		echo '<a href="' . esc_url( $tile[2] ) . '" style="display:block;padding:10px;border:1px solid #e7e0d4;border-radius:8px;text-decoration:none;background:#fbf7f0"><strong style="display:block;font-size:22px;color:#24564f">' . esc_html( $tile[0] ) . '</strong><span style="color:#1d2f2e">' . esc_html( $tile[1] ) . '</span></a>';
	}
	echo '</div>';

	$low = array_filter(
		$low_stock,
		function ( $p ) use ( $threshold ) {
			return null !== $p->get_stock_quantity() && $p->get_stock_quantity() <= max( $threshold, 5 );
		}
	);
	echo '<h3 style="margin:12px 0 6px">' . esc_html__( 'Running low', 'lullhaven-core' ) . '</h3>';
	if ( $low ) {
		echo '<ul style="margin:0">';
		foreach ( $low as $p ) {
			/* translators: %d: stock quantity */
			echo '<li><a href="' . esc_url( get_edit_post_link( $p->get_id() ) ) . '">' . esc_html( $p->get_name() ) . '</a> — ' . esc_html( sprintf( __( '%d left', 'lullhaven-core' ), $p->get_stock_quantity() ) ) . '</li>';
		}
		echo '</ul>';
	} else {
		echo '<p>' . esc_html__( 'Stock looks healthy.', 'lullhaven-core' ) . '</p>';
	}
}

/**
 * Filter product list by safety standard and passport completeness.
 */
add_action(
	'restrict_manage_posts',
	function ( $post_type ) {
		if ( 'product' !== $post_type ) {
			return;
		}
		$selected = isset( $_GET['lh_standard'] ) ? sanitize_title( wp_unslash( $_GET['lh_standard'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		wp_dropdown_categories(
			array(
				'taxonomy'        => 'lh_standard',
				'name'            => 'lh_standard',
				'value_field'     => 'slug',
				'selected'        => $selected,
				'show_option_all' => __( 'All safety standards', 'lullhaven-core' ),
				'hide_empty'      => false,
				'hide_if_empty'   => true,
			)
		);
	}
);
