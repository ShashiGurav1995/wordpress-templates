<?php
/**
 * Admin product management: list columns, need/feature filters and a dashboard overview.
 *
 * @package HemkindCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add an "Adaptive" column to the Products list.
 *
 * @param array $columns Columns.
 * @return array
 */
function hemkind_core_product_columns( $columns ) {
	$new = array();
	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'price' === $key ) {
			$new['hk_adaptive'] = __( 'Adaptive', 'hemkind-core' );
		}
	}
	if ( ! isset( $new['hk_adaptive'] ) ) {
		$new['hk_adaptive'] = __( 'Adaptive', 'hemkind-core' );
	}
	return $new;
}
add_filter( 'manage_edit-product_columns', 'hemkind_core_product_columns', 20 );

/**
 * Render the column.
 *
 * @param string $column  Column.
 * @param int    $post_id Post ID.
 */
function hemkind_core_product_column_content( $column, $post_id ) {
	if ( 'hk_adaptive' !== $column ) {
		return;
	}
	$d     = hemkind_core_get_details( $post_id );
	$parts = array();
	if ( $d['ease'] ) {
		/* translators: %d: score */
		$parts[] = sprintf( __( 'Ease %d/5', 'hemkind-core' ), $d['ease'] );
	}
	if ( $d['seated'] ) {
		$parts[] = __( 'Seated', 'hemkind-core' );
	}
	if ( $d['one_hand'] ) {
		$parts[] = __( 'One-hand', 'hemkind-core' );
	}
	if ( $d['badge'] ) {
		$parts[] = '“' . $d['badge'] . '”';
	}
	echo $parts ? esc_html( implode( ' · ', $parts ) ) : '<span aria-hidden="true">—</span>';
}
add_action( 'manage_product_posts_custom_column', 'hemkind_core_product_column_content', 10, 2 );

/**
 * Need / feature dropdown filters above the Products list.
 *
 * @param string $post_type Post type.
 */
function hemkind_core_product_filters( $post_type ) {
	if ( 'product' !== $post_type ) {
		return;
	}
	foreach ( array( 'hk_need' => __( 'All needs', 'hemkind-core' ), 'hk_feature' => __( 'All adaptive features', 'hemkind-core' ) ) as $tax => $all ) {
		// phpcs:ignore WordPress.Security.NonceVerification
		$current = isset( $_GET[ $tax ] ) ? sanitize_title( wp_unslash( $_GET[ $tax ] ) ) : '';
		wp_dropdown_categories(
			array(
				'taxonomy'        => $tax,
				'name'            => $tax,
				'value_field'     => 'slug',
				'selected'        => $current,
				'show_option_all' => $all,
				'hide_empty'      => false,
				'hierarchical'    => true,
				'show_count'      => true,
			)
		);
	}
}
add_action( 'restrict_manage_posts', 'hemkind_core_product_filters' );

/**
 * Dashboard widget: upcoming fit calls, reviews waiting for moderation, products missing adaptive data.
 */
function hemkind_core_dashboard_widget() {
	wp_add_dashboard_widget( 'hemkind_overview', __( 'Hemkind store overview', 'hemkind-core' ), 'hemkind_core_dashboard_widget_render' );
}
add_action( 'wp_dashboard_setup', 'hemkind_core_dashboard_widget' );

/**
 * Render dashboard widget.
 */
function hemkind_core_dashboard_widget_render() {
	$requested = new WP_Query(
		array(
			'post_type'      => 'hk_booking',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'meta_key'       => '_hk_status', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => 'requested', // phpcs:ignore WordPress.DB.SlowDBQuery
			'fields'         => 'ids',
		)
	);
	$pending_reviews = get_comments(
		array(
			'post_type' => 'product',
			'status'    => 'hold',
			'count'     => true,
		)
	);
	$untagged = new WP_Query(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'taxonomy' => 'hk_need',
					'operator' => 'NOT EXISTS',
				),
			),
		)
	);
	$rows = array(
		array( $requested->found_posts, __( 'fit consultations waiting for confirmation', 'hemkind-core' ), admin_url( 'edit.php?post_type=hk_booking' ) ),
		array( (int) $pending_reviews, __( 'product reviews awaiting moderation', 'hemkind-core' ), admin_url( 'edit.php?post_type=product&page=product-reviews&comment_status=moderated' ) ),
		array( $untagged->found_posts, __( 'published products without a “Shop by need” tag', 'hemkind-core' ), admin_url( 'edit.php?post_type=product' ) ),
	);
	echo '<ul>';
	foreach ( $rows as $row ) {
		printf( '<li><a href="%s"><strong>%s</strong> %s</a></li>', esc_url( $row[2] ), esc_html( number_format_i18n( $row[0] ) ), esc_html( $row[1] ) );
	}
	echo '</ul>';
	/**
	 * Extra rows for the Hemkind overview widget.
	 */
	do_action( 'hemkind_core_dashboard_widget_after' );
	echo '<p><a class="button" href="' . esc_url( admin_url( 'post-new.php?post_type=product' ) ) . '">' . esc_html__( 'Add product', 'hemkind-core' ) . '</a> <a class="button" href="' . esc_url( admin_url( 'tools.php?page=hemkind-setup' ) ) . '">' . esc_html__( 'Hemkind setup', 'hemkind-core' ) . '</a></p>';
}
