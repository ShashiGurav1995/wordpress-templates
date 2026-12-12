<?php
/**
 * wp-admin: listing and service fields, deal screen with support actions, list columns and settings.
 *
 * @package ResonestCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resonest admin menu.
 */
add_action(
	'admin_menu',
	function () {
		$pending = (int) wp_count_posts( 'rn_listing' )->pending + (int) wp_count_posts( 'rn_service' )->pending + resonest_open_reports();
		$bubble  = $pending ? ' <span class="awaiting-mod"><span class="pending-count">' . (int) $pending . '</span></span>' : '';
		add_menu_page( __( 'Resonest moderation', 'resonest-core' ), __( 'Resonest', 'resonest-core' ) . $bubble, 'rn_moderate', 'resonest', 'resonest_moderation_page', 'dashicons-shield', 3 );
		add_submenu_page( 'resonest', __( 'Moderation', 'resonest-core' ), __( 'Moderation', 'resonest-core' ), 'rn_moderate', 'resonest', 'resonest_moderation_page' );
		add_submenu_page( 'resonest', __( 'Marketplace settings', 'resonest-core' ), __( 'Settings', 'resonest-core' ), 'manage_options', 'resonest-settings', 'resonest_settings_page' );
	}
);

/**
 * Meta boxes.
 */
add_action(
	'add_meta_boxes',
	function () {
		add_meta_box( 'rn_listing_box', __( 'Listing details', 'resonest-core' ), 'resonest_listing_metabox', 'rn_listing', 'normal', 'high' );
		add_meta_box( 'rn_service_box', __( 'Packages and service area', 'resonest-core' ), 'resonest_service_metabox', 'rn_service', 'normal', 'high' );
		add_meta_box( 'rn_deal_box', __( 'Deal', 'resonest-core' ), 'resonest_deal_metabox', 'rn_deal', 'normal', 'high' );
	}
);

/**
 * Listing fields in wp-admin.
 *
 * @param WP_Post $post Post.
 */
function resonest_listing_metabox( $post ) {
	$l = resonest_listing( $post->ID );
	wp_nonce_field( 'rn_admin_listing', 'rn_admin_nonce' );
	$num = array(
		'price'      => __( 'Price', 'resonest-core' ),
		'orig_price' => __( 'Price new', 'resonest-core' ),
		'min_offer'  => __( 'Lowest offer', 'resonest-core' ),
		'ship_cost'  => __( 'Shipping cost', 'resonest-core' ),
		'rent_day'   => __( 'Rent per day', 'resonest-core' ),
		'deposit'    => __( 'Deposit', 'resonest-core' ),
	);
	echo '<table class="form-table"><tbody>';
	echo '<tr><th>' . esc_html__( 'Condition', 'resonest-core' ) . '</th><td><select name="rn[condition]">';
	foreach ( resonest_conditions() as $k => $c ) {
		printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $k ), selected( $l['condition'], $k, false ), esc_html( $c['label'] ) );
	}
	echo '</select></td></tr>';
	foreach ( $num as $k => $label ) {
		printf( '<tr><th><label for="rn-%1$s">%2$s</label></th><td><input id="rn-%1$s" type="number" step="0.01" min="0" name="rn[%1$s]" value="%3$s" class="small-text"></td></tr>', esc_attr( $k ), esc_html( $label ), esc_attr( $l[ $k ] ) );
	}
	foreach ( array( 'model' => __( 'Model', 'resonest-core' ), 'year' => __( 'Year', 'resonest-core' ), 'city' => __( 'Town or city', 'resonest-core' ) ) as $k => $label ) {
		printf( '<tr><th><label for="rn-%1$s">%2$s</label></th><td><input id="rn-%1$s" type="text" name="rn[%1$s]" value="%3$s" class="regular-text"></td></tr>', esc_attr( $k ), esc_html( $label ), esc_attr( $l[ $k ] ) );
	}
	echo '<tr><th>' . esc_html__( 'Delivery', 'resonest-core' ) . '</th><td><select name="rn[fulfil]">';
	foreach ( resonest_fulfilment_options() as $k => $v ) {
		printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $k ), selected( $l['fulfil'], $k, false ), esc_html( $v ) );
	}
	echo '</select></td></tr><tr><th>' . esc_html__( 'Options', 'resonest-core' ) . '</th><td>';
	foreach ( array( 'offers' => __( 'Accepts offers', 'resonest-core' ), 'playtest' => __( 'Play-tests', 'resonest-core' ), 'rental' => __( 'Rent-to-try', 'resonest-core' ), 'sold' => __( 'Sold', 'resonest-core' ), 'inspected' => __( 'Checked by a Resonest pro', 'resonest-core' ) ) as $k => $label ) {
		printf( '<label style="margin-right:14px"><input type="checkbox" name="rn[%1$s]" value="1" %2$s> %3$s</label>', esc_attr( $k ), checked( (int) $l[ $k ], 1, false ), esc_html( $label ) );
	}
	echo '</td></tr>';
	printf( '<tr><th><label for="rn-specs">%1$s</label></th><td><textarea id="rn-specs" name="rn[specs]" rows="5" class="large-text">%2$s</textarea></td></tr>', esc_html__( 'Specs (Key: value per line)', 'resonest-core' ), esc_textarea( $l['specs'] ) );
	printf( '<tr><th><label for="rn-flaws">%1$s</label></th><td><textarea id="rn-flaws" name="rn[flaws]" rows="3" class="large-text">%2$s</textarea></td></tr>', esc_html__( 'Known issues', 'resonest-core' ), esc_textarea( $l['flaws'] ) );
	printf( '<tr><th><label for="rn-gallery">%1$s</label></th><td><input id="rn-gallery" type="text" name="rn[gallery]" value="%2$s" class="regular-text"><p class="description">%3$s</p></td></tr>', esc_html__( 'Gallery image IDs', 'resonest-core' ), esc_attr( $l['gallery'] ), esc_html__( 'Comma-separated attachment IDs, shown after the featured image.', 'resonest-core' ) );
	echo '</tbody></table>';
}

/**
 * Save listing fields.
 */
add_action(
	'save_post_rn_listing',
	function ( $post_id ) {
		if ( ! isset( $_POST['rn_admin_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rn_admin_nonce'] ) ), 'rn_admin_listing' ) || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_autosave( $post_id ) ) {
			return;
		}
		$in = isset( $_POST['rn'] ) ? (array) wp_unslash( $_POST['rn'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		foreach ( array( 'price', 'orig_price', 'min_offer', 'ship_cost', 'rent_day', 'deposit' ) as $k ) {
			update_post_meta( $post_id, '_rn_' . $k, max( 0, (float) ( $in[ $k ] ?? 0 ) ) );
		}
		foreach ( array( 'model', 'year', 'city', 'gallery' ) as $k ) {
			update_post_meta( $post_id, '_rn_' . $k, sanitize_text_field( $in[ $k ] ?? '' ) );
		}
		foreach ( array( 'specs', 'flaws' ) as $k ) {
			update_post_meta( $post_id, '_rn_' . $k, sanitize_textarea_field( $in[ $k ] ?? '' ) );
		}
		foreach ( array( 'offers', 'playtest', 'rental', 'inspected' ) as $k ) {
			update_post_meta( $post_id, '_rn_' . $k, empty( $in[ $k ] ) ? 0 : 1 );
		}
		if ( empty( $in['sold'] ) ) {
			delete_post_meta( $post_id, '_rn_sold' );
		} else {
			update_post_meta( $post_id, '_rn_sold', 1 );
		}
		$c = sanitize_key( $in['condition'] ?? '' );
		if ( isset( resonest_conditions()[ $c ] ) ) {
			update_post_meta( $post_id, '_rn_condition', $c );
		}
		$f = sanitize_key( $in['fulfil'] ?? '' );
		if ( isset( resonest_fulfilment_options()[ $f ] ) ) {
			update_post_meta( $post_id, '_rn_fulfil', $f );
		}
	},
	5
);

/**
 * Service packages in wp-admin.
 *
 * @param WP_Post $post Post.
 */
function resonest_service_metabox( $post ) {
	$s = resonest_service( $post->ID );
	wp_nonce_field( 'rn_admin_service', 'rn_admin_nonce' );
	printf( '<p><label>%1$s <input type="text" name="rn_area" value="%2$s" class="regular-text"></label></p>', esc_html__( 'Where they work', 'resonest-core' ), esc_attr( $s['area'] ) );
	echo '<table class="widefat"><thead><tr><th></th><th>' . esc_html__( 'Name', 'resonest-core' ) . '</th><th>' . esc_html__( 'Price', 'resonest-core' ) . '</th><th>' . esc_html__( 'Days', 'resonest-core' ) . '</th><th>' . esc_html__( 'Includes (one per line)', 'resonest-core' ) . '</th></tr></thead><tbody>';
	foreach ( $s['packages'] as $tier => $p ) {
		printf(
			'<tr><th>%1$s</th><td><input type="text" name="rn_pkg[%2$s][name]" value="%3$s"></td><td><input type="number" step="1" min="0" name="rn_pkg[%2$s][price]" value="%4$s" class="small-text"></td><td><input type="number" min="0" name="rn_pkg[%2$s][days]" value="%5$s" class="small-text"></td><td><textarea name="rn_pkg[%2$s][includes]" rows="3" class="large-text">%6$s</textarea></td></tr>',
			esc_html( resonest_package_tiers()[ $tier ] ),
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
	'save_post_rn_service',
	function ( $post_id ) {
		if ( ! isset( $_POST['rn_admin_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rn_admin_nonce'] ) ), 'rn_admin_service' ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$raw  = isset( $_POST['rn_pkg'] ) ? (array) wp_unslash( $_POST['rn_pkg'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$pkgs = array();
		foreach ( resonest_package_tiers() as $tier => $label ) {
			$p             = (array) ( $raw[ $tier ] ?? array() );
			$pkgs[ $tier ] = array(
				'name'     => sanitize_text_field( $p['name'] ?? $label ),
				'price'    => max( 0, (float) ( $p['price'] ?? 0 ) ),
				'days'     => absint( $p['days'] ?? 0 ),
				'includes' => sanitize_textarea_field( $p['includes'] ?? '' ),
			);
		}
		update_post_meta( $post_id, '_rn_packages', $pkgs );
		$prices = array_filter( wp_list_pluck( $pkgs, 'price' ) );
		update_post_meta( $post_id, '_rn_from', $prices ? min( $prices ) : 0 );
		update_post_meta( $post_id, '_rn_area', isset( $_POST['rn_area'] ) ? sanitize_text_field( wp_unslash( $_POST['rn_area'] ) ) : '' );
	}
);

/**
 * Deal screen: facts, history and support actions.
 *
 * @param WP_Post $post Deal.
 */
function resonest_deal_metabox( $post ) {
	$d = resonest_deal( $post->ID );
	echo '<table class="widefat striped"><tbody>';
	$rows = array(
		__( 'Kind', 'resonest-core' )   => resonest_deal_kinds()[ $d['kind'] ] ?? $d['kind'],
		__( 'Status', 'resonest-core' ) => resonest_deal_status_label( $d['status'], $d['kind'] ),
		__( 'Item', 'resonest-core' )   => get_the_title( $d['item'] ),
		__( 'Buyer', 'resonest-core' )  => resonest_member_name( $d['buyer'] ),
		__( 'Seller or pro', 'resonest-core' ) => resonest_member_name( $d['seller'] ),
		__( 'Amount', 'resonest-core' ) => resonest_money( $d['amount'], true ),
		__( 'Total paid by buyer', 'resonest-core' ) => resonest_money( $d['total'], true ),
		__( 'Resonest fee', 'resonest-core' ) => resonest_money( $d['fee'], true ),
	);
	foreach ( $rows as $k => $v ) {
		printf( '<tr><th style="width:200px">%1$s</th><td>%2$s</td></tr>', esc_html( $k ), esc_html( $v ) );
	}
	echo '</tbody></table><h4>' . esc_html__( 'History', 'resonest-core' ) . '</h4><ol>';
	foreach ( $d['log'] as $e ) {
		printf( '<li><strong>%1$s</strong> — %2$s %3$s %4$s</li>', esc_html( resonest_deal_status_label( $e['s'], $d['kind'] ) ), esc_html( $e['t'] ), $e['a'] ? esc_html( resonest_member_name( $e['a'] ) ) : esc_html__( 'System', 'resonest-core' ), $e['n'] ? '<br>' . esc_html( $e['n'] ) : '' );
	}
	echo '</ol>';
	$support = array(
		'paid'      => __( 'Mark payment received', 'resonest-core' ),
		'completed' => __( 'Release payment (complete)', 'resonest-core' ),
		'cancelled' => __( 'Refund buyer (cancel)', 'resonest-core' ),
	);
	echo '<h4>' . esc_html__( 'Support actions', 'resonest-core' ) . '</h4><p class="description">' . esc_html__( 'Use these to resolve problems. Both members are emailed.', 'resonest-core' ) . '</p>';
	foreach ( $support as $status => $label ) {
		printf(
			'<a class="button" href="%1$s" onclick="return confirm(\'%3$s\')">%2$s</a> ',
			esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=resonest_admin_deal&deal=' . $post->ID . '&to=' . $status ), 'rn_admin_deal_' . $post->ID ) ),
			esc_html( $label ),
			esc_js( __( 'Are you sure?', 'resonest-core' ) )
		);
	}
}

add_action(
	'admin_post_resonest_admin_deal',
	function () {
		$id = isset( $_GET['deal'] ) ? absint( $_GET['deal'] ) : 0;
		$to = isset( $_GET['to'] ) ? sanitize_key( $_GET['to'] ) : '';
		check_admin_referer( 'rn_admin_deal_' . $id );
		if ( ! current_user_can( 'rn_moderate' ) || ! in_array( $to, array( 'paid', 'completed', 'cancelled' ), true ) ) {
			wp_die( esc_html__( 'Not allowed.', 'resonest-core' ) );
		}
		resonest_deal_set_status( $id, $to, 0, __( 'Changed by Resonest support', 'resonest-core' ) );
		wp_safe_redirect( admin_url( 'post.php?post=' . $id . '&action=edit' ) );
		exit;
	}
);

/**
 * Listing columns.
 */
add_filter(
	'manage_rn_listing_posts_columns',
	function ( $cols ) {
		$new = array();
		foreach ( $cols as $k => $v ) {
			$new[ $k ] = $v;
			if ( 'title' === $k ) {
				$new['rn_price']  = __( 'Price', 'resonest-core' );
				$new['rn_cond']   = __( 'Condition', 'resonest-core' );
				$new['rn_seller'] = __( 'Seller', 'resonest-core' );
			}
		}
		unset( $new['author'] );
		return $new;
	}
);
add_action(
	'manage_rn_listing_posts_custom_column',
	function ( $col, $id ) {
		$l = resonest_listing( $id );
		if ( 'rn_price' === $col ) {
			echo esc_html( resonest_money( $l['price'] ) ) . ( $l['sold'] ? ' <strong>' . esc_html__( 'Sold', 'resonest-core' ) . '</strong>' : '' );
		} elseif ( 'rn_cond' === $col ) {
			echo esc_html( resonest_condition_label( $l['condition'] ) );
		} elseif ( 'rn_seller' === $col ) {
			$a = (int) get_post_field( 'post_author', $id );
			echo '<a href="' . esc_url( resonest_member_url( $a ) ) . '">' . esc_html( resonest_member_name( $a ) ) . '</a>';
		}
	},
	10,
	2
);

/**
 * Deal columns.
 */
add_filter(
	'manage_rn_deal_posts_columns',
	function () {
		return array(
			'cb'        => '<input type="checkbox">',
			'title'     => __( 'Deal', 'resonest-core' ),
			'rn_status' => __( 'Status', 'resonest-core' ),
			'rn_total'  => __( 'Total', 'resonest-core' ),
			'rn_people' => __( 'Buyer and seller', 'resonest-core' ),
			'date'      => __( 'Date', 'resonest-core' ),
		);
	}
);
add_action(
	'manage_rn_deal_posts_custom_column',
	function ( $col, $id ) {
		$d = resonest_deal( $id );
		if ( 'rn_status' === $col ) {
			echo esc_html( resonest_deal_status_label( $d['status'], $d['kind'] ) );
		} elseif ( 'rn_total' === $col ) {
			echo esc_html( resonest_money( $d['total'] ) );
		} elseif ( 'rn_people' === $col ) {
			echo esc_html( resonest_member_name( $d['buyer'] ) . ' → ' . resonest_member_name( $d['seller'] ) );
		}
	},
	10,
	2
);

/**
 * Settings page.
 */
function resonest_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( isset( $_POST['rn_settings_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rn_settings_nonce'] ) ), 'rn_settings' ) ) {
		$in  = isset( $_POST['rn'] ) ? (array) wp_unslash( $_POST['rn'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$out = array(
			'currency'          => mb_substr( sanitize_text_field( $in['currency'] ?? '$' ), 0, 4 ),
			'currency_code'     => strtoupper( mb_substr( sanitize_text_field( $in['currency_code'] ?? 'USD' ), 0, 3 ) ),
			'fee_pct'           => min( 50, max( 0, (float) ( $in['fee_pct'] ?? 6 ) ) ),
			'fee_min'           => max( 0, (float) ( $in['fee_min'] ?? 1 ) ),
			'pro_fee_pct'       => min( 50, max( 0, (float) ( $in['pro_fee_pct'] ?? 10 ) ) ),
			'inspection_hours'  => min( 336, max( 12, absint( $in['inspection_hours'] ?? 48 ) ) ),
			'request_hours'     => min( 336, max( 12, absint( $in['request_hours'] ?? 72 ) ) ),
			'moderate_listings' => empty( $in['moderate_listings'] ) ? 0 : 1,
			'moderate_reviews'  => empty( $in['moderate_reviews'] ) ? 0 : 1,
			'max_photos'        => min( 20, max( 1, absint( $in['max_photos'] ?? 8 ) ) ),
			'payment_note'      => sanitize_textarea_field( $in['payment_note'] ?? '' ),
			'support_email'     => sanitize_email( $in['support_email'] ?? '' ),
		);
		update_option( 'resonest_settings', $out );
		update_option( 'resonest_test_payments', empty( $_POST['rn_test_payments'] ) ? 0 : 1 );
		delete_transient( 'rn_price_guide' );
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Settings saved.', 'resonest-core' ) . '</p></div>';
	}
	$s = wp_parse_args( (array) get_option( 'resonest_settings', array() ), resonest_default_settings() );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Marketplace settings', 'resonest-core' ); ?></h1>
		<form method="post">
			<?php wp_nonce_field( 'rn_settings', 'rn_settings_nonce' ); ?>
			<table class="form-table"><tbody>
				<tr><th><?php esc_html_e( 'Currency symbol and code', 'resonest-core' ); ?></th><td><input name="rn[currency]" value="<?php echo esc_attr( $s['currency'] ); ?>" class="small-text"> <input name="rn[currency_code]" value="<?php echo esc_attr( $s['currency_code'] ); ?>" class="small-text"></td></tr>
				<tr><th><?php esc_html_e( 'Seller fee', 'resonest-core' ); ?></th><td><input type="number" step="0.1" name="rn[fee_pct]" value="<?php echo esc_attr( $s['fee_pct'] ); ?>" class="small-text"> % · <?php esc_html_e( 'minimum', 'resonest-core' ); ?> <input type="number" step="0.01" name="rn[fee_min]" value="<?php echo esc_attr( $s['fee_min'] ); ?>" class="small-text"></td></tr>
				<tr><th><?php esc_html_e( 'Pro service fee', 'resonest-core' ); ?></th><td><input type="number" step="0.1" name="rn[pro_fee_pct]" value="<?php echo esc_attr( $s['pro_fee_pct'] ); ?>" class="small-text"> %</td></tr>
				<tr><th><?php esc_html_e( 'Inspection window (hours)', 'resonest-core' ); ?></th><td><input type="number" name="rn[inspection_hours]" value="<?php echo esc_attr( $s['inspection_hours'] ); ?>" class="small-text"><p class="description"><?php esc_html_e( 'How long buyers have after delivery to confirm or report a problem.', 'resonest-core' ); ?></p></td></tr>
				<tr><th><?php esc_html_e( 'Requests expire after (hours)', 'resonest-core' ); ?></th><td><input type="number" name="rn[request_hours]" value="<?php echo esc_attr( $s['request_hours'] ); ?>" class="small-text"></td></tr>
				<tr><th><?php esc_html_e( 'Moderation', 'resonest-core' ); ?></th><td>
					<label><input type="checkbox" name="rn[moderate_listings]" value="1" <?php checked( $s['moderate_listings'], 1 ); ?>> <?php esc_html_e( 'Review new listings and services before they go live', 'resonest-core' ); ?></label><br>
					<label><input type="checkbox" name="rn[moderate_reviews]" value="1" <?php checked( $s['moderate_reviews'], 1 ); ?>> <?php esc_html_e( 'Review new reviews before they show', 'resonest-core' ); ?></label></td></tr>
				<tr><th><?php esc_html_e( 'Photos per listing', 'resonest-core' ); ?></th><td><input type="number" name="rn[max_photos]" value="<?php echo esc_attr( $s['max_photos'] ); ?>" class="small-text"></td></tr>
				<tr><th><?php esc_html_e( 'Payments', 'resonest-core' ); ?></th><td>
					<label><input type="checkbox" name="rn_test_payments" value="1" <?php checked( (int) get_option( 'resonest_test_payments', 1 ), 1 ); ?>> <?php esc_html_e( 'Test mode: the Pay button marks deals as paid without charging anyone', 'resonest-core' ); ?></label>
					<p class="description"><?php esc_html_e( 'Turn this off before launch and connect a payment provider with the resonest_payment_url filter (see the README). With test mode off and no provider, buyers see the payment note below and support marks deals as paid.', 'resonest-core' ); ?></p>
					<textarea name="rn[payment_note]" rows="3" class="large-text"><?php echo esc_textarea( $s['payment_note'] ); ?></textarea></td></tr>
				<tr><th><?php esc_html_e( 'Support email', 'resonest-core' ); ?></th><td><input type="email" name="rn[support_email]" value="<?php echo esc_attr( $s['support_email'] ); ?>" class="regular-text"></td></tr>
			</tbody></table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
