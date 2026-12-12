<?php
/**
 * wp-admin: listing and service fields, deal screen with support actions, list columns and settings.
 *
 * @package BoomyardCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Boomyard admin menu.
 */
add_action(
	'admin_menu',
	function () {
		$pending = (int) wp_count_posts( 'by_listing' )->pending + (int) wp_count_posts( 'by_service' )->pending + boomyard_open_reports();
		$bubble  = $pending ? ' <span class="awaiting-mod"><span class="pending-count">' . (int) $pending . '</span></span>' : '';
		add_menu_page( __( 'Boomyard moderation', 'boomyard-core' ), __( 'Boomyard', 'boomyard-core' ) . $bubble, 'by_moderate', 'boomyard', 'boomyard_moderation_page', 'dashicons-shield', 3 );
		add_submenu_page( 'boomyard', __( 'Moderation', 'boomyard-core' ), __( 'Moderation', 'boomyard-core' ), 'by_moderate', 'boomyard', 'boomyard_moderation_page' );
		add_submenu_page( 'boomyard', __( 'Marketplace settings', 'boomyard-core' ), __( 'Settings', 'boomyard-core' ), 'manage_options', 'boomyard-settings', 'boomyard_settings_page' );
	}
);

/**
 * Meta boxes.
 */
add_action(
	'add_meta_boxes',
	function () {
		add_meta_box( 'by_listing_box', __( 'Listing details', 'boomyard-core' ), 'boomyard_listing_metabox', 'by_listing', 'normal', 'high' );
		add_meta_box( 'by_service_box', __( 'Packages and service area', 'boomyard-core' ), 'boomyard_service_metabox', 'by_service', 'normal', 'high' );
		add_meta_box( 'by_deal_box', __( 'Booking', 'boomyard-core' ), 'boomyard_deal_metabox', 'by_deal', 'normal', 'high' );
	}
);

/**
 * Listing fields in wp-admin.
 *
 * @param WP_Post $post Post.
 */
function boomyard_listing_metabox( $post ) {
	$l = boomyard_listing( $post->ID );
	wp_nonce_field( 'by_admin_listing', 'by_admin_nonce' );
	$num = array(
		'price'        => __( 'Day rate', 'boomyard-core' ),
		'week_rate'    => __( 'Week rate', 'boomyard-core' ),
		'month_rate'   => __( '4-week rate', 'boomyard-core' ),
		'delivery_fee' => __( 'Delivery fee', 'boomyard-core' ),
		'operator_day' => __( 'Operator per day', 'boomyard-core' ),
		'deposit'      => __( 'Deposit', 'boomyard-core' ),
		'hours'        => __( 'Hour meter', 'boomyard-core' ),
		'radius'       => __( 'Delivery radius (miles)', 'boomyard-core' ),
		'min_days'     => __( 'Minimum hire (days)', 'boomyard-core' ),
	);
	echo '<table class="form-table"><tbody>';
	echo '<tr><th>' . esc_html__( 'Condition', 'boomyard-core' ) . '</th><td><select name="by[condition]">';
	foreach ( boomyard_conditions() as $k => $c ) {
		printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $k ), selected( $l['condition'], $k, false ), esc_html( $c['label'] ) );
	}
	echo '</select></td></tr>';
	foreach ( $num as $k => $label ) {
		printf( '<tr><th><label for="by-%1$s">%2$s</label></th><td><input id="by-%1$s" type="number" step="0.01" min="0" name="by[%1$s]" value="%3$s" class="small-text"></td></tr>', esc_attr( $k ), esc_html( $label ), esc_attr( $l[ $k ] ) );
	}
	foreach ( array( 'model' => __( 'Model', 'boomyard-core' ), 'year' => __( 'Year', 'boomyard-core' ), 'serviced' => __( 'Last serviced (YYYY-MM)', 'boomyard-core' ), 'city' => __( 'Yard town or city', 'boomyard-core' ), 'region' => __( 'Region', 'boomyard-core' ) ) as $k => $label ) {
		printf( '<tr><th><label for="by-%1$s">%2$s</label></th><td><input id="by-%1$s" type="text" name="by[%1$s]" value="%3$s" class="regular-text"></td></tr>', esc_attr( $k ), esc_html( $label ), esc_attr( $l[ $k ] ) );
	}
	echo '<tr><th>' . esc_html__( 'Handover', 'boomyard-core' ) . '</th><td><select name="by[fulfil]">';
	foreach ( boomyard_fulfilment_options() as $k => $v ) {
		printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $k ), selected( $l['fulfil'], $k, false ), esc_html( $v ) );
	}
	echo '</select></td></tr><tr><th>' . esc_html__( 'Options', 'boomyard-core' ) . '</th><td>';
	foreach ( array( 'instant' => __( 'Instant book', 'boomyard-core' ), 'quotes' => __( 'Long-term quotes', 'boomyard-core' ), 'viewing' => __( 'Yard inspections', 'boomyard-core' ), 'operator' => __( 'Operator available', 'boomyard-core' ), 'paused' => __( 'Paused', 'boomyard-core' ), 'inspected' => __( 'Pre-hire inspection passed', 'boomyard-core' ) ) as $k => $label ) {
		printf( '<label style="margin-right:14px"><input type="checkbox" name="by[%1$s]" value="1" %2$s> %3$s</label>', esc_attr( $k ), checked( (int) $l[ $k ], 1, false ), esc_html( $label ) );
	}
	echo '</td></tr>';
	printf( '<tr><th><label for="by-specs">%1$s</label></th><td><textarea id="by-specs" name="by[specs]" rows="5" class="large-text">%2$s</textarea></td></tr>', esc_html__( 'Specs (Key: value per line)', 'boomyard-core' ), esc_textarea( $l['specs'] ) );
	printf( '<tr><th><label for="by-flaws">%1$s</label></th><td><textarea id="by-flaws" name="by[flaws]" rows="3" class="large-text">%2$s</textarea></td></tr>', esc_html__( 'Known wear', 'boomyard-core' ), esc_textarea( $l['flaws'] ) );
	printf( '<tr><th><label for="by-gallery">%1$s</label></th><td><input id="by-gallery" type="text" name="by[gallery]" value="%2$s" class="regular-text"><p class="description">%3$s</p></td></tr>', esc_html__( 'Gallery image IDs', 'boomyard-core' ), esc_attr( $l['gallery'] ), esc_html__( 'Comma-separated attachment IDs, shown after the featured image.', 'boomyard-core' ) );
	echo '</tbody></table>';
}

/**
 * Save listing fields.
 */
add_action(
	'save_post_by_listing',
	function ( $post_id ) {
		if ( ! isset( $_POST['by_admin_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['by_admin_nonce'] ) ), 'by_admin_listing' ) || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_autosave( $post_id ) ) {
			return;
		}
		$in = isset( $_POST['by'] ) ? (array) wp_unslash( $_POST['by'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		foreach ( array( 'price', 'week_rate', 'month_rate', 'delivery_fee', 'operator_day', 'deposit' ) as $k ) {
			update_post_meta( $post_id, '_by_' . $k, max( 0, (float) ( $in[ $k ] ?? 0 ) ) );
		}
		foreach ( array( 'hours', 'radius' ) as $k ) {
			update_post_meta( $post_id, '_by_' . $k, absint( $in[ $k ] ?? 0 ) );
		}
		update_post_meta( $post_id, '_by_min_days', max( 1, absint( $in['min_days'] ?? 1 ) ) );
		foreach ( array( 'model', 'year', 'serviced', 'city', 'region', 'gallery' ) as $k ) {
			update_post_meta( $post_id, '_by_' . $k, sanitize_text_field( $in[ $k ] ?? '' ) );
		}
		foreach ( array( 'specs', 'flaws' ) as $k ) {
			update_post_meta( $post_id, '_by_' . $k, sanitize_textarea_field( $in[ $k ] ?? '' ) );
		}
		foreach ( array( 'instant', 'quotes', 'viewing', 'operator', 'paused', 'inspected' ) as $k ) {
			update_post_meta( $post_id, '_by_' . $k, empty( $in[ $k ] ) ? 0 : 1 );
		}
		$c = sanitize_key( $in['condition'] ?? '' );
		if ( isset( boomyard_conditions()[ $c ] ) ) {
			update_post_meta( $post_id, '_by_condition', $c );
		}
		$f = sanitize_key( $in['fulfil'] ?? '' );
		if ( isset( boomyard_fulfilment_options()[ $f ] ) ) {
			update_post_meta( $post_id, '_by_fulfil', $f );
		}
	},
	5
);

/**
 * Service packages in wp-admin.
 *
 * @param WP_Post $post Post.
 */
function boomyard_service_metabox( $post ) {
	$s = boomyard_service( $post->ID );
	wp_nonce_field( 'by_admin_service', 'by_admin_nonce' );
	printf( '<p><label>%1$s <input type="text" name="by_area" value="%2$s" class="regular-text"></label></p>', esc_html__( 'Where they work', 'boomyard-core' ), esc_attr( $s['area'] ) );
	echo '<table class="widefat"><thead><tr><th></th><th>' . esc_html__( 'Name', 'boomyard-core' ) . '</th><th>' . esc_html__( 'Price', 'boomyard-core' ) . '</th><th>' . esc_html__( 'Days', 'boomyard-core' ) . '</th><th>' . esc_html__( 'Includes (one per line)', 'boomyard-core' ) . '</th></tr></thead><tbody>';
	foreach ( $s['packages'] as $tier => $p ) {
		printf(
			'<tr><th>%1$s</th><td><input type="text" name="by_pkg[%2$s][name]" value="%3$s"></td><td><input type="number" step="1" min="0" name="by_pkg[%2$s][price]" value="%4$s" class="small-text"></td><td><input type="number" min="0" name="by_pkg[%2$s][days]" value="%5$s" class="small-text"></td><td><textarea name="by_pkg[%2$s][includes]" rows="3" class="large-text">%6$s</textarea></td></tr>',
			esc_html( boomyard_package_tiers()[ $tier ] ),
			esc_attr( $tier ),
			esc_attr( $p['name'] ),
			esc_attr( $p['price'] ),
			esc_attr( $p['days'] ),
			esc_textarea( $p['includes'] )
		);
	}
	echo '</tbody></table>';
}

add_action(
	'save_post_by_service',
	function ( $post_id ) {
		if ( ! isset( $_POST['by_admin_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['by_admin_nonce'] ) ), 'by_admin_service' ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$raw  = isset( $_POST['by_pkg'] ) ? (array) wp_unslash( $_POST['by_pkg'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$pkgs = array();
		foreach ( boomyard_package_tiers() as $tier => $label ) {
			$p             = (array) ( $raw[ $tier ] ?? array() );
			$pkgs[ $tier ] = array(
				'name'     => sanitize_text_field( $p['name'] ?? $label ),
				'price'    => max( 0, (float) ( $p['price'] ?? 0 ) ),
				'days'     => absint( $p['days'] ?? 0 ),
				'includes' => sanitize_textarea_field( $p['includes'] ?? '' ),
			);
		}
		update_post_meta( $post_id, '_by_packages', $pkgs );
		$prices = array_filter( wp_list_pluck( $pkgs, 'price' ) );
		update_post_meta( $post_id, '_by_from', $prices ? min( $prices ) : 0 );
		update_post_meta( $post_id, '_by_area', isset( $_POST['by_area'] ) ? sanitize_text_field( wp_unslash( $_POST['by_area'] ) ) : '' );
	}
);

/**
 * Booking screen: facts, history and support actions.
 *
 * @param WP_Post $post Booking.
 */
function boomyard_deal_metabox( $post ) {
	$d = boomyard_deal( $post->ID );
	echo '<table class="widefat striped"><tbody>';
	$rows = array(
		__( 'Kind', 'boomyard-core' )   => boomyard_deal_kinds()[ $d['kind'] ] ?? $d['kind'],
		__( 'Status', 'boomyard-core' ) => boomyard_deal_status_label( $d['status'], $d['kind'] ),
		__( 'Item', 'boomyard-core' )   => get_the_title( $d['item'] ),
		__( 'Renter', 'boomyard-core' ) => boomyard_member_name( $d['buyer'] ),
		__( 'Owner or pro', 'boomyard-core' ) => boomyard_member_name( $d['seller'] ),
		__( 'Amount', 'boomyard-core' ) => boomyard_money( $d['amount'], true ),
		__( 'Total paid by renter', 'boomyard-core' ) => boomyard_money( $d['total'], true ),
		__( 'Boomyard fee', 'boomyard-core' ) => boomyard_money( $d['fee'], true ),
	);
	foreach ( $rows as $k => $v ) {
		printf( '<tr><th style="width:200px">%1$s</th><td>%2$s</td></tr>', esc_html( $k ), esc_html( $v ) );
	}
	echo '</tbody></table><h4>' . esc_html__( 'History', 'boomyard-core' ) . '</h4><ol>';
	foreach ( $d['log'] as $e ) {
		printf( '<li><strong>%1$s</strong> — %2$s %3$s %4$s</li>', esc_html( boomyard_deal_status_label( $e['s'], $d['kind'] ) ), esc_html( $e['t'] ), $e['a'] ? esc_html( boomyard_member_name( $e['a'] ) ) : esc_html__( 'System', 'boomyard-core' ), $e['n'] ? '<br>' . esc_html( $e['n'] ) : '' );
	}
	echo '</ol>';
	$support = array(
		'paid'      => __( 'Mark payment received', 'boomyard-core' ),
		'completed' => __( 'Release payment (complete)', 'boomyard-core' ),
		'cancelled' => __( 'Refund renter (cancel)', 'boomyard-core' ),
	);
	echo '<h4>' . esc_html__( 'Support actions', 'boomyard-core' ) . '</h4><p class="description">' . esc_html__( 'Use these to resolve problems. Both members are emailed.', 'boomyard-core' ) . '</p>';
	foreach ( $support as $status => $label ) {
		printf(
			'<a class="button" href="%1$s" onclick="return confirm(\'%3$s\')">%2$s</a> ',
			esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=boomyard_admin_deal&deal=' . $post->ID . '&to=' . $status ), 'by_admin_deal_' . $post->ID ) ),
			esc_html( $label ),
			esc_js( __( 'Are you sure?', 'boomyard-core' ) )
		);
	}
}

add_action(
	'admin_post_boomyard_admin_deal',
	function () {
		$id = isset( $_GET['deal'] ) ? absint( $_GET['deal'] ) : 0;
		$to = isset( $_GET['to'] ) ? sanitize_key( $_GET['to'] ) : '';
		check_admin_referer( 'by_admin_deal_' . $id );
		if ( ! current_user_can( 'by_moderate' ) || ! in_array( $to, array( 'paid', 'completed', 'cancelled' ), true ) ) {
			wp_die( esc_html__( 'Not allowed.', 'boomyard-core' ) );
		}
		boomyard_deal_set_status( $id, $to, 0, __( 'Changed by Boomyard support', 'boomyard-core' ) );
		wp_safe_redirect( admin_url( 'post.php?post=' . $id . '&action=edit' ) );
		exit;
	}
);

/**
 * Listing columns.
 */
add_filter(
	'manage_by_listing_posts_columns',
	function ( $cols ) {
		$new = array();
		foreach ( $cols as $k => $v ) {
			$new[ $k ] = $v;
			if ( 'title' === $k ) {
				$new['by_price']  = __( 'Price', 'boomyard-core' );
				$new['by_cond']   = __( 'Condition', 'boomyard-core' );
				$new['by_seller'] = __( 'Owner', 'boomyard-core' );
			}
		}
		unset( $new['author'] );
		return $new;
	}
);
add_action(
	'manage_by_listing_posts_custom_column',
	function ( $col, $id ) {
		$l = boomyard_listing( $id );
		if ( 'by_price' === $col ) {
			echo esc_html( boomyard_money( $l['price'] ) . ' / ' . __( 'day', 'boomyard-core' ) ) . ( $l['paused'] ? ' <strong>' . esc_html__( 'Paused', 'boomyard-core' ) . '</strong>' : '' );
		} elseif ( 'by_cond' === $col ) {
			echo esc_html( boomyard_condition_label( $l['condition'] ) );
		} elseif ( 'by_seller' === $col ) {
			$a = (int) get_post_field( 'post_author', $id );
			echo '<a href="' . esc_url( boomyard_member_url( $a ) ) . '">' . esc_html( boomyard_member_name( $a ) ) . '</a>';
		}
	},
	10,
	2
);

/**
 * Booking columns.
 */
add_filter(
	'manage_by_deal_posts_columns',
	function () {
		return array(
			'cb'        => '<input type="checkbox">',
			'title'     => __( 'Booking', 'boomyard-core' ),
			'by_status' => __( 'Status', 'boomyard-core' ),
			'by_total'  => __( 'Total', 'boomyard-core' ),
			'by_people' => __( 'Renter and owner', 'boomyard-core' ),
			'date'      => __( 'Date', 'boomyard-core' ),
		);
	}
);
add_action(
	'manage_by_deal_posts_custom_column',
	function ( $col, $id ) {
		$d = boomyard_deal( $id );
		if ( 'by_status' === $col ) {
			echo esc_html( boomyard_deal_status_label( $d['status'], $d['kind'] ) );
		} elseif ( 'by_total' === $col ) {
			echo esc_html( boomyard_money( $d['total'] ) );
		} elseif ( 'by_people' === $col ) {
			echo esc_html( boomyard_member_name( $d['buyer'] ) . ' → ' . boomyard_member_name( $d['seller'] ) );
		}
	},
	10,
	2
);

/**
 * Settings page.
 */
function boomyard_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( isset( $_POST['by_settings_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['by_settings_nonce'] ) ), 'by_settings' ) ) {
		$in  = isset( $_POST['by'] ) ? (array) wp_unslash( $_POST['by'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$out = array(
			'currency'          => mb_substr( sanitize_text_field( $in['currency'] ?? '$' ), 0, 4 ),
			'currency_code'     => strtoupper( mb_substr( sanitize_text_field( $in['currency_code'] ?? 'USD' ), 0, 3 ) ),
			'fee_pct'           => min( 50, max( 0, (float) ( $in['fee_pct'] ?? 12 ) ) ),
			'fee_min'           => max( 0, (float) ( $in['fee_min'] ?? 5 ) ),
			'pro_fee_pct'       => min( 50, max( 0, (float) ( $in['pro_fee_pct'] ?? 10 ) ) ),
			'protection_pct'    => min( 40, max( 0, (float) ( $in['protection_pct'] ?? 12 ) ) ),
			'return_hours'      => min( 336, max( 6, absint( $in['return_hours'] ?? 24 ) ) ),
			'request_hours'     => min( 336, max( 6, absint( $in['request_hours'] ?? 24 ) ) ),
			'max_days'          => min( 365, max( 7, absint( $in['max_days'] ?? 90 ) ) ),
			'moderate_listings' => empty( $in['moderate_listings'] ) ? 0 : 1,
			'moderate_reviews'  => empty( $in['moderate_reviews'] ) ? 0 : 1,
			'max_photos'        => min( 20, max( 1, absint( $in['max_photos'] ?? 10 ) ) ),
			'payment_note'      => sanitize_textarea_field( $in['payment_note'] ?? '' ),
			'support_email'     => sanitize_email( $in['support_email'] ?? '' ),
		);
		update_option( 'boomyard_settings', $out );
		update_option( 'boomyard_test_payments', empty( $_POST['by_test_payments'] ) ? 0 : 1 );
		delete_transient( 'by_rate_guide' );
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Settings saved.', 'boomyard-core' ) . '</p></div>';
	}
	$s = wp_parse_args( (array) get_option( 'boomyard_settings', array() ), boomyard_default_settings() );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Marketplace settings', 'boomyard-core' ); ?></h1>
		<form method="post">
			<?php wp_nonce_field( 'by_settings', 'by_settings_nonce' ); ?>
			<table class="form-table"><tbody>
				<tr><th><?php esc_html_e( 'Currency symbol and code', 'boomyard-core' ); ?></th><td><input name="by[currency]" value="<?php echo esc_attr( $s['currency'] ); ?>" class="small-text"> <input name="by[currency_code]" value="<?php echo esc_attr( $s['currency_code'] ); ?>" class="small-text"></td></tr>
				<tr><th><?php esc_html_e( 'Owner commission', 'boomyard-core' ); ?></th><td><input type="number" step="0.1" name="by[fee_pct]" value="<?php echo esc_attr( $s['fee_pct'] ); ?>" class="small-text"> % · <?php esc_html_e( 'minimum', 'boomyard-core' ); ?> <input type="number" step="0.01" name="by[fee_min]" value="<?php echo esc_attr( $s['fee_min'] ); ?>" class="small-text"></td></tr>
				<tr><th><?php esc_html_e( 'Operator and service commission', 'boomyard-core' ); ?></th><td><input type="number" step="0.1" name="by[pro_fee_pct]" value="<?php echo esc_attr( $s['pro_fee_pct'] ); ?>" class="small-text"> %</td></tr>
				<tr><th><?php esc_html_e( 'Damage protection', 'boomyard-core' ); ?></th><td><input type="number" step="0.1" name="by[protection_pct]" value="<?php echo esc_attr( $s['protection_pct'] ); ?>" class="small-text"> % <?php esc_html_e( 'of the machine hire, unless the renter uses their own insurance', 'boomyard-core' ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Longest booking (days)', 'boomyard-core' ); ?></th><td><input type="number" name="by[max_days]" value="<?php echo esc_attr( $s['max_days'] ); ?>" class="small-text"></td></tr>
				<tr><th><?php esc_html_e( 'Return window (hours)', 'boomyard-core' ); ?></th><td><input type="number" name="by[return_hours]" value="<?php echo esc_attr( $s['return_hours'] ); ?>" class="small-text"><p class="description"><?php esc_html_e( 'How long owners have after the last hire day to report damage before the deposit is released.', 'boomyard-core' ); ?></p></td></tr>
				<tr><th><?php esc_html_e( 'Requests expire after (hours)', 'boomyard-core' ); ?></th><td><input type="number" name="by[request_hours]" value="<?php echo esc_attr( $s['request_hours'] ); ?>" class="small-text"></td></tr>
				<tr><th><?php esc_html_e( 'Moderation', 'boomyard-core' ); ?></th><td>
					<label><input type="checkbox" name="by[moderate_listings]" value="1" <?php checked( $s['moderate_listings'], 1 ); ?>> <?php esc_html_e( 'Review new listings and services before they go live', 'boomyard-core' ); ?></label><br>
					<label><input type="checkbox" name="by[moderate_reviews]" value="1" <?php checked( $s['moderate_reviews'], 1 ); ?>> <?php esc_html_e( 'Review new reviews before they show', 'boomyard-core' ); ?></label></td></tr>
				<tr><th><?php esc_html_e( 'Photos per listing', 'boomyard-core' ); ?></th><td><input type="number" name="by[max_photos]" value="<?php echo esc_attr( $s['max_photos'] ); ?>" class="small-text"></td></tr>
				<tr><th><?php esc_html_e( 'Payments', 'boomyard-core' ); ?></th><td>
					<label><input type="checkbox" name="by_test_payments" value="1" <?php checked( (int) get_option( 'boomyard_test_payments', 1 ), 1 ); ?>> <?php esc_html_e( 'Test mode: the Pay button marks bookings as paid without charging anyone', 'boomyard-core' ); ?></label>
					<p class="description"><?php esc_html_e( 'Turn this off before launch and connect a payment provider with the boomyard_payment_url filter (see the README). With test mode off and no provider, renters see the payment note below and support marks bookings as paid.', 'boomyard-core' ); ?></p>
					<textarea name="by[payment_note]" rows="3" class="large-text"><?php echo esc_textarea( $s['payment_note'] ); ?></textarea></td></tr>
				<tr><th><?php esc_html_e( 'Support email', 'boomyard-core' ); ?></th><td><input type="email" name="by[support_email]" value="<?php echo esc_attr( $s['support_email'] ); ?>" class="regular-text"></td></tr>
			</tbody></table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
