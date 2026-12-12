<?php
/**
 * wp-admin: settings, meta boxes for moderators editing listings / makers,
 * list-table columns, order details.
 *
 * @package WyndwaresCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * Settings.
 * ---------------------------------------------------------------------- */

add_action(
	'admin_menu',
	function () {
		add_submenu_page( 'edit.php?post_type=wynd_listing', __( 'Marketplace settings', 'wyndwares-core' ), __( 'Settings', 'wyndwares-core' ), 'manage_options', 'wynd-settings', 'wynd_settings_page' );
	},
	30
);

add_action(
	'admin_init',
	function () {
		register_setting(
			'wynd_settings',
			'wynd_settings',
			array(
				'type'              => 'array',
				'sanitize_callback' => 'wynd_sanitize_settings',
				'default'           => wynd_default_settings(),
			)
		);
	}
);

/**
 * Sanitize settings.
 *
 * @param array $in Input.
 * @return array
 */
function wynd_sanitize_settings( $in ) {
	$in = (array) $in;
	return array(
		'city'             => sanitize_text_field( isset( $in['city'] ) ? $in['city'] : '' ),
		'radius'           => sanitize_text_field( isset( $in['radius'] ) ? $in['radius'] : '' ),
		'currency'         => mb_substr( sanitize_text_field( isset( $in['currency'] ) ? $in['currency'] : '£' ), 0, 4 ),
		'fee_percent'      => min( 50, max( 0, (float) ( isset( $in['fee_percent'] ) ? $in['fee_percent'] : 0 ) ) ),
		'studio_fee'       => max( 0, (float) ( isset( $in['studio_fee'] ) ? $in['studio_fee'] : 0 ) ),
		'studio_percent'   => min( 50, max( 0, (float) ( isset( $in['studio_percent'] ) ? $in['studio_percent'] : 0 ) ) ),
		'signups_open'     => empty( $in['signups_open'] ) ? 0 : 1,
		'auto_publish'     => empty( $in['auto_publish'] ) ? 0 : 1,
		'hold_reviews'     => empty( $in['hold_reviews'] ) ? 0 : 1,
		'moderation_email' => sanitize_email( isset( $in['moderation_email'] ) ? $in['moderation_email'] : '' ),
	);
}

/**
 * Settings page.
 */
function wynd_settings_page() {
	$s = wp_parse_args( (array) get_option( 'wynd_settings', array() ), wynd_default_settings() );
	$f = static function ( $key, $label, $type = 'text', $help = '' ) use ( $s ) {
		echo '<tr><th scope="row"><label for="ws-' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>';
		if ( 'checkbox' === $type ) {
			echo '<label><input id="ws-' . esc_attr( $key ) . '" type="checkbox" name="wynd_settings[' . esc_attr( $key ) . ']" value="1" ' . checked( ! empty( $s[ $key ] ), true, false ) . '> ' . esc_html( $help ) . '</label>';
		} else {
			echo '<input id="ws-' . esc_attr( $key ) . '" class="regular-text" type="' . esc_attr( $type ) . '" step="any" name="wynd_settings[' . esc_attr( $key ) . ']" value="' . esc_attr( $s[ $key ] ) . '">';
			if ( $help ) {
				echo '<p class="description">' . esc_html( $help ) . '</p>';
			}
		}
		echo '</td></tr>';
	};
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Marketplace settings', 'wyndwares-core' ); ?></h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'wynd_settings' ); ?>
			<h2><?php esc_html_e( 'Place', 'wyndwares-core' ); ?></h2>
			<table class="form-table" role="presentation">
				<?php
				$f( 'city', __( 'Town or city', 'wyndwares-core' ), 'text', __( 'Used in headings, SEO titles and the maker pledge.', 'wyndwares-core' ) );
				$f( 'radius', __( 'Catchment', 'wyndwares-core' ), 'text', __( 'e.g. “within 15 miles”.', 'wyndwares-core' ) );
				$f( 'currency', __( 'Currency symbol', 'wyndwares-core' ) );
				?>
			</table>
			<h2><?php esc_html_e( 'Fees (shown on the pricing page)', 'wyndwares-core' ); ?></h2>
			<table class="form-table" role="presentation">
				<?php
				$f( 'fee_percent', __( 'Starter commission %', 'wyndwares-core' ), 'number', __( 'Charged on completed orders. No listing or monthly fee.', 'wyndwares-core' ) );
				$f( 'studio_fee', __( 'Studio plan monthly fee', 'wyndwares-core' ), 'number' );
				$f( 'studio_percent', __( 'Studio plan commission %', 'wyndwares-core' ), 'number' );
				?>
			</table>
			<h2><?php esc_html_e( 'Moderation', 'wyndwares-core' ); ?></h2>
			<table class="form-table" role="presentation">
				<?php
				$f( 'signups_open', __( 'Sign-ups', 'wyndwares-core' ), 'checkbox', __( 'Allow new buyer and maker accounts', 'wyndwares-core' ) );
				$f( 'auto_publish', __( 'Verified makers', 'wyndwares-core' ), 'checkbox', __( 'Publish listings from verified makers without review', 'wyndwares-core' ) );
				$f( 'hold_reviews', __( 'Reviews', 'wyndwares-core' ), 'checkbox', __( 'Hold every review for approval (reviews with links are always held)', 'wyndwares-core' ) );
				$f( 'moderation_email', __( 'Moderation email', 'wyndwares-core' ), 'email', __( 'Where new makers, listings and reports are sent. Defaults to the site admin email.', 'wyndwares-core' ) );
				?>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/* -------------------------------------------------------------------------
 * Meta boxes.
 * ---------------------------------------------------------------------- */

add_action(
	'add_meta_boxes',
	function () {
		add_meta_box( 'wynd_listing_box', __( 'Listing details', 'wyndwares-core' ), 'wynd_listing_box', 'wynd_listing', 'normal', 'high' );
		add_meta_box( 'wynd_maker_box', __( 'Maker details', 'wyndwares-core' ), 'wynd_maker_box', 'wynd_maker', 'normal', 'high' );
		add_meta_box( 'wynd_order_box', __( 'Order', 'wyndwares-core' ), 'wynd_order_box', 'wynd_order', 'normal', 'high' );
		add_meta_box( 'wynd_report_box', __( 'Report', 'wyndwares-core' ), 'wynd_report_box', 'wynd_report', 'normal', 'high' );
	}
);

/**
 * Listing box.
 *
 * @param WP_Post $post Post.
 */
function wynd_listing_box( $post ) {
	wp_nonce_field( 'wynd_admin_listing', 'wynd_admin_nonce' );
	$d     = wynd_listing_data( $post->ID );
	$makers = get_posts(
		array(
			'post_type'      => 'wynd_maker',
			'post_status'    => array( 'publish', 'pending', 'draft' ),
			'posts_per_page' => -1,
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);
	?>
	<table class="form-table" role="presentation">
		<tr><th><?php esc_html_e( 'Maker', 'wyndwares-core' ); ?></th><td><select name="wynd[maker]"><option value="0">—</option><?php foreach ( $makers as $m ) : ?><option value="<?php echo esc_attr( $m->ID ); ?>" <?php selected( $d['maker'], $m->ID ); ?>><?php echo esc_html( $m->post_title ); ?></option><?php endforeach; ?></select> <span class="description"><?php esc_html_e( 'The listing author is set to the maker’s account on save.', 'wyndwares-core' ); ?></span></td></tr>
		<tr><th><?php esc_html_e( 'Type', 'wyndwares-core' ); ?></th><td><select name="wynd[kind]"><?php foreach ( wynd_kinds() as $k => $l ) : ?><option value="<?php echo esc_attr( $k ); ?>" <?php selected( $d['kind'], $k ); ?>><?php echo esc_html( $l ); ?></option><?php endforeach; ?></select></td></tr>
		<tr><th><?php esc_html_e( 'Price', 'wyndwares-core' ); ?></th><td><input type="number" step="0.01" min="0" name="wynd[price]" value="<?php echo esc_attr( $d['price'] ); ?>"> <label><input type="checkbox" name="wynd[price_from]" value="1" <?php checked( $d['price_from'] ); ?>> <?php esc_html_e( '“From” price', 'wyndwares-core' ); ?></label></td></tr>
		<tr><th><?php esc_html_e( 'Stock', 'wyndwares-core' ); ?></th><td><input type="number" min="0" name="wynd[stock]" value="<?php echo esc_attr( null === $d['stock'] ? '' : $d['stock'] ); ?>"> <span class="description"><?php esc_html_e( 'Empty = made to demand', 'wyndwares-core' ); ?></span></td></tr>
		<tr><th><?php esc_html_e( 'Lead time (days)', 'wyndwares-core' ); ?></th><td><input type="number" min="0" name="wynd[lead_days]" value="<?php echo esc_attr( $d['lead_days'] ); ?>"></td></tr>
		<tr><th><?php esc_html_e( 'Fulfilment', 'wyndwares-core' ); ?></th><td><?php foreach ( wynd_fulfilment_options() as $k => $l ) : ?><label style="margin-right:1em"><input type="checkbox" name="wynd[fulfil][]" value="<?php echo esc_attr( $k ); ?>" <?php checked( in_array( $k, $d['fulfil'], true ) ); ?>> <?php echo esc_html( $l ); ?></label><?php endforeach; ?><br><?php esc_html_e( 'Delivery fee', 'wyndwares-core' ); ?> <input type="number" step="0.01" min="0" name="wynd[delivery_fee]" value="<?php echo esc_attr( $d['delivery_fee'] ); ?>" style="width:6em"> <?php esc_html_e( 'Postage', 'wyndwares-core' ); ?> <input type="number" step="0.01" min="0" name="wynd[post_fee]" value="<?php echo esc_attr( $d['post_fee'] ); ?>" style="width:6em"></td></tr>
		<tr><th><?php esc_html_e( 'Materials', 'wyndwares-core' ); ?></th><td><input class="regular-text" name="wynd[materials]" value="<?php echo esc_attr( $d['materials'] ); ?>"></td></tr>
		<tr><th><?php esc_html_e( 'Size', 'wyndwares-core' ); ?></th><td><input class="regular-text" name="wynd[dimensions]" value="<?php echo esc_attr( $d['dimensions'] ); ?>"></td></tr>
		<tr><th><?php esc_html_e( 'Care / what to bring', 'wyndwares-core' ); ?></th><td><textarea class="large-text" rows="2" name="wynd[care]"><?php echo esc_textarea( $d['care'] ); ?></textarea></td></tr>
		<tr><th><?php esc_html_e( 'Workshop', 'wyndwares-core' ); ?></th><td><?php esc_html_e( 'Minutes', 'wyndwares-core' ); ?> <input type="number" min="0" name="wynd[duration]" value="<?php echo esc_attr( $d['duration'] ); ?>" style="width:6em"> <?php esc_html_e( 'Venue', 'wyndwares-core' ); ?> <input class="regular-text" name="wynd[venue]" value="<?php echo esc_attr( $d['venue'] ); ?>"><br><textarea class="large-text code" rows="4" name="wynd[sessions]" placeholder="YYYY-MM-DD HH:MM | seats"><?php echo esc_textarea( wynd_sessions_text( $post->ID ) ); ?></textarea></td></tr>
		<tr><th><?php esc_html_e( 'Gallery IDs', 'wyndwares-core' ); ?></th><td><input class="regular-text" name="wynd[gallery]" value="<?php echo esc_attr( implode( ',', $d['gallery'] ) ); ?>"> <span class="description"><?php esc_html_e( 'Attachment IDs, comma separated (the featured image is the cover).', 'wyndwares-core' ); ?></span></td></tr>
		<tr><th><?php esc_html_e( 'Featured', 'wyndwares-core' ); ?></th><td><label><input type="checkbox" name="wynd[featured]" value="1" <?php checked( (bool) get_post_meta( $post->ID, '_wynd_featured', true ) ); ?>> <?php esc_html_e( 'Show on the home page', 'wyndwares-core' ); ?></label></td></tr>
	</table>
	<?php
}

add_action(
	'save_post_wynd_listing',
	function ( $post_id ) {
		if ( ! isset( $_POST['wynd_admin_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['wynd_admin_nonce'] ), 'wynd_admin_listing' ) || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_autosave( $post_id ) ) {
			return;
		}
		$w      = isset( $_POST['wynd'] ) ? wp_unslash( (array) $_POST['wynd'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$kind   = isset( $w['kind'] ) && isset( wynd_kinds()[ $w['kind'] ] ) ? $w['kind'] : 'product';
		$maker  = absint( isset( $w['maker'] ) ? $w['maker'] : 0 );
		$fulfil = isset( $w['fulfil'] ) ? array_values( array_intersect( array_keys( wynd_fulfilment_options() ), (array) $w['fulfil'] ) ) : array();
		$meta   = array(
			'_wynd_maker'        => $maker,
			'_wynd_kind'         => $kind,
			'_wynd_price'        => round( max( 0, (float) ( isset( $w['price'] ) ? $w['price'] : 0 ) ), 2 ),
			'_wynd_price_from'   => empty( $w['price_from'] ) ? 0 : 1,
			'_wynd_stock'        => isset( $w['stock'] ) && '' !== $w['stock'] ? max( 0, (int) $w['stock'] ) : '',
			'_wynd_lead_days'    => absint( isset( $w['lead_days'] ) ? $w['lead_days'] : 0 ),
			'_wynd_fulfil'       => $fulfil,
			'_wynd_delivery_fee' => round( max( 0, (float) ( isset( $w['delivery_fee'] ) ? $w['delivery_fee'] : 0 ) ), 2 ),
			'_wynd_post_fee'     => round( max( 0, (float) ( isset( $w['post_fee'] ) ? $w['post_fee'] : 0 ) ), 2 ),
			'_wynd_materials'    => sanitize_text_field( isset( $w['materials'] ) ? $w['materials'] : '' ),
			'_wynd_dimensions'   => sanitize_text_field( isset( $w['dimensions'] ) ? $w['dimensions'] : '' ),
			'_wynd_care'         => sanitize_textarea_field( isset( $w['care'] ) ? $w['care'] : '' ),
			'_wynd_duration'     => absint( isset( $w['duration'] ) ? $w['duration'] : 0 ),
			'_wynd_venue'        => sanitize_text_field( isset( $w['venue'] ) ? $w['venue'] : '' ),
			'_wynd_sessions'     => wynd_parse_sessions( isset( $w['sessions'] ) ? sanitize_textarea_field( $w['sessions'] ) : '' ),
			'_wynd_gallery'      => array_values( array_filter( array_map( 'absint', explode( ',', isset( $w['gallery'] ) ? $w['gallery'] : '' ) ) ) ),
			'_wynd_featured'     => empty( $w['featured'] ) ? 0 : 1,
		);
		foreach ( $meta as $k => $v ) {
			update_post_meta( $post_id, $k, $v );
		}
		// Author follows the maker so the maker sees it in their dashboard.
		$owner = $maker ? (int) get_post_field( 'post_author', $maker ) : 0;
		if ( $owner && (int) get_post_field( 'post_author', $post_id ) !== $owner ) {
			remove_all_actions( 'save_post_wynd_listing' );
			wp_update_post(
				array(
					'ID'          => $post_id,
					'post_author' => $owner,
				)
			);
		}
		wynd_sync_listing_meta( $post_id );
	},
	10
);

/**
 * Maker box.
 *
 * @param WP_Post $post Post.
 */
function wynd_maker_box( $post ) {
	wp_nonce_field( 'wynd_admin_maker', 'wynd_admin_nonce' );
	$m = static function ( $k ) use ( $post ) {
		return (string) get_post_meta( $post->ID, $k, true );
	};
	$u = get_userdata( $post->post_author );
	?>
	<p><strong><?php esc_html_e( 'Account:', 'wyndwares-core' ); ?></strong> <?php echo $u ? esc_html( $u->display_name . ' <' . $u->user_email . '>' ) : '—'; ?></p>
	<table class="form-table" role="presentation">
		<tr><th><?php esc_html_e( 'Verified maker', 'wyndwares-core' ); ?></th><td><label><input type="checkbox" name="wynd[verified]" value="1" <?php checked( wynd_is_verified( $post->ID ) ); ?>> <?php esc_html_e( 'Checked in person or on video: makes what they sell, local.', 'wyndwares-core' ); ?></label></td></tr>
		<tr><th><?php esc_html_e( 'Plan', 'wyndwares-core' ); ?></th><td><select name="wynd[plan]"><option value="starter" <?php selected( $m( '_wynd_plan' ), 'starter' ); ?>><?php esc_html_e( 'Starter', 'wyndwares-core' ); ?></option><option value="studio" <?php selected( $m( '_wynd_plan' ), 'studio' ); ?>><?php esc_html_e( 'Studio', 'wyndwares-core' ); ?></option></select></td></tr>
		<tr><th><?php esc_html_e( 'Tagline', 'wyndwares-core' ); ?></th><td><input class="large-text" name="wynd[tagline]" value="<?php echo esc_attr( $m( '_wynd_tagline' ) ); ?>"></td></tr>
		<tr><th><?php esc_html_e( 'Making since', 'wyndwares-core' ); ?></th><td><input type="number" name="wynd[since]" value="<?php echo esc_attr( $m( '_wynd_since' ) ); ?>"></td></tr>
		<tr><th><?php esc_html_e( 'Collection details', 'wyndwares-core' ); ?></th><td><textarea class="large-text" rows="2" name="wynd[pickup]"><?php echo esc_textarea( $m( '_wynd_pickup' ) ); ?></textarea></td></tr>
		<tr><th><?php esc_html_e( 'Payment', 'wyndwares-core' ); ?></th><td><textarea class="large-text" rows="2" name="wynd[payment]"><?php echo esc_textarea( $m( '_wynd_payment' ) ); ?></textarea></td></tr>
		<tr><th><?php esc_html_e( 'Policies', 'wyndwares-core' ); ?></th><td><textarea class="large-text" rows="3" name="wynd[policies]"><?php echo esc_textarea( $m( '_wynd_policies' ) ); ?></textarea></td></tr>
		<tr><th><?php esc_html_e( 'Website / Instagram', 'wyndwares-core' ); ?></th><td><input class="regular-text" name="wynd[website]" value="<?php echo esc_attr( $m( '_wynd_website' ) ); ?>"> @<input name="wynd[instagram]" value="<?php echo esc_attr( $m( '_wynd_instagram' ) ); ?>"></td></tr>
		<tr><th><?php esc_html_e( 'Logo attachment ID', 'wyndwares-core' ); ?></th><td><input type="number" name="wynd[avatar]" value="<?php echo esc_attr( $m( '_wynd_avatar' ) ); ?>"></td></tr>
		<?php if ( $m( '_wynd_rejected' ) ) : ?>
			<tr><th><?php esc_html_e( 'Decline / hide reason', 'wyndwares-core' ); ?></th><td><?php echo esc_html( $m( '_wynd_rejected' ) ); ?></td></tr>
		<?php endif; ?>
	</table>
	<?php
}

add_action(
	'save_post_wynd_maker',
	function ( $post_id ) {
		if ( ! isset( $_POST['wynd_admin_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['wynd_admin_nonce'] ), 'wynd_admin_maker' ) || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_autosave( $post_id ) ) {
			return;
		}
		$w = isset( $_POST['wynd'] ) ? wp_unslash( (array) $_POST['wynd'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		foreach ( array( 'tagline', 'website', 'instagram' ) as $k ) {
			update_post_meta( $post_id, '_wynd_' . $k, sanitize_text_field( isset( $w[ $k ] ) ? $w[ $k ] : '' ) );
		}
		foreach ( array( 'pickup', 'payment', 'policies' ) as $k ) {
			update_post_meta( $post_id, '_wynd_' . $k, sanitize_textarea_field( isset( $w[ $k ] ) ? $w[ $k ] : '' ) );
		}
		update_post_meta( $post_id, '_wynd_since', absint( isset( $w['since'] ) ? $w['since'] : 0 ) );
		update_post_meta( $post_id, '_wynd_avatar', absint( isset( $w['avatar'] ) ? $w['avatar'] : 0 ) );
		update_post_meta( $post_id, '_wynd_plan', isset( $w['plan'] ) && 'studio' === $w['plan'] ? 'studio' : 'starter' );
		$was = wynd_is_verified( $post_id );
		$now = ! empty( $w['verified'] );
		if ( $was !== $now ) {
			wynd_set_verified( $post_id, $now );
		}
		$owner = (int) get_post_field( 'post_author', $post_id );
		if ( $owner && ! wynd_maker_id_for_user( $owner ) ) {
			update_user_meta( $owner, '_wynd_maker_id', $post_id );
			$u = get_userdata( $owner );
			if ( $u && ! user_can( $u, 'wynd_sell' ) ) {
				$u->add_role( 'wynd_maker' );
			}
		}
	}
);

/**
 * Order box (read-only summary + moderator cancel).
 *
 * @param WP_Post $post Post.
 */
function wynd_order_box( $post ) {
	$o = wynd_order_data( $post->ID );
	$b = get_userdata( $o['buyer'] );
	?>
	<table class="widefat striped">
		<tr><th><?php esc_html_e( 'Status', 'wyndwares-core' ); ?></th><td><?php echo esc_html( wynd_order_statuses()[ $o['status'] ] ); ?></td></tr>
		<tr><th><?php esc_html_e( 'Listing', 'wyndwares-core' ); ?></th><td><?php echo esc_html( $o['title'] ); ?> (<?php echo esc_html( wynd_kinds()[ $o['kind'] ] ?? $o['kind'] ); ?>)</td></tr>
		<tr><th><?php esc_html_e( 'Maker', 'wyndwares-core' ); ?></th><td><?php echo esc_html( $o['maker'] ? get_the_title( $o['maker'] ) : '—' ); ?></td></tr>
		<tr><th><?php esc_html_e( 'Buyer', 'wyndwares-core' ); ?></th><td><?php echo $b ? esc_html( $b->display_name . ' <' . $b->user_email . '>' ) : '—'; ?></td></tr>
		<tr><th><?php esc_html_e( 'Quantity', 'wyndwares-core' ); ?></th><td><?php echo esc_html( $o['qty'] ); ?><?php echo $o['session'] ? ' · ' . esc_html( wynd_session_label( $o['session'] ) ) : ''; ?><?php echo $o['fulfil'] ? ' · ' . esc_html( wynd_fulfilment_short()[ $o['fulfil'] ] ) : ''; ?></td></tr>
		<tr><th><?php esc_html_e( 'Total', 'wyndwares-core' ); ?></th><td><?php echo esc_html( wynd_money( $o['total'] ) ); ?> <?php echo get_post_meta( $post->ID, '_wynd_commission', true ) ? '· ' . esc_html__( 'fee', 'wyndwares-core' ) . ' ' . esc_html( wynd_money( get_post_meta( $post->ID, '_wynd_commission', true ) ) ) : ''; ?></td></tr>
		<tr><th><?php esc_html_e( 'Note', 'wyndwares-core' ); ?></th><td><?php echo esc_html( $o['note'] ); ?></td></tr>
		<tr><th><?php esc_html_e( 'History', 'wyndwares-core' ); ?></th><td><ol>
			<?php foreach ( $o['history'] as $h ) : ?>
				<li><?php echo esc_html( wp_date( 'j M Y H:i', $h['t'] ) . ' — ' . ( wynd_order_statuses()[ $h['status'] ] ?? $h['status'] ) . ( $h['note'] ? ' — ' . $h['note'] : '' ) ); ?></li>
			<?php endforeach; ?>
		</ol></td></tr>
	</table>
	<?php if ( ! in_array( $o['status'], array( 'completed', 'cancelled', 'declined' ), true ) ) : ?>
		<p><a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=wynd_admin_cancel&order=' . $post->ID ), 'wynd_admin_cancel_' . $post->ID ) ); ?>"><?php esc_html_e( 'Cancel this order (moderator)', 'wyndwares-core' ); ?></a></p>
	<?php endif; ?>
	<?php
}

add_action(
	'admin_post_wynd_admin_cancel',
	function () {
		$id = isset( $_GET['order'] ) ? absint( $_GET['order'] ) : 0;
		check_admin_referer( 'wynd_admin_cancel_' . $id );
		if ( wynd_can_moderate() ) {
			wynd_set_order_status( $id, 'cancelled', get_current_user_id(), __( 'Cancelled by the marketplace team.', 'wyndwares-core' ) );
		}
		wp_safe_redirect( get_edit_post_link( $id, 'url' ) );
		exit;
	}
);

/**
 * Report box.
 *
 * @param WP_Post $post Post.
 */
function wynd_report_box( $post ) {
	echo '<p>' . esc_html( (string) get_post_meta( $post->ID, '_wynd_details', true ) ) . '</p>';
	echo '<p><a href="' . esc_url( wynd_mod_url( 'reports' ) ) . '">' . esc_html__( 'Handle in the moderation queue →', 'wyndwares-core' ) . '</a></p>';
}

/* -------------------------------------------------------------------------
 * List columns.
 * ---------------------------------------------------------------------- */

add_filter(
	'manage_wynd_listing_posts_columns',
	function ( $cols ) {
		$new = array();
		foreach ( $cols as $k => $v ) {
			if ( 'title' === $k ) {
				$new['wynd_thumb'] = '';
			}
			$new[ $k ] = $v;
			if ( 'title' === $k ) {
				$new['wynd_maker'] = __( 'Maker', 'wyndwares-core' );
				$new['wynd_kind']  = __( 'Type', 'wyndwares-core' );
				$new['wynd_price'] = __( 'Price', 'wyndwares-core' );
			}
		}
		unset( $new['author'] );
		return $new;
	}
);
add_action(
	'manage_wynd_listing_posts_custom_column',
	function ( $col, $id ) {
		if ( 'wynd_thumb' === $col ) {
			echo get_the_post_thumbnail( $id, array( 48, 48 ) );
		} elseif ( 'wynd_maker' === $col ) {
			$m = wynd_listing_maker( $id );
			echo $m ? esc_html( get_the_title( $m ) ) . ( wynd_is_verified( $m ) ? ' ✓' : '' ) : '—';
		} elseif ( 'wynd_kind' === $col ) {
			echo esc_html( wynd_kinds()[ wynd_listing_data( $id )['kind'] ] );
		} elseif ( 'wynd_price' === $col ) {
			echo esc_html( wynd_price_label( $id ) );
		}
	},
	10,
	2
);

add_filter(
	'manage_wynd_maker_posts_columns',
	function ( $cols ) {
		$cols['wynd_verified'] = __( 'Verified', 'wyndwares-core' );
		$cols['wynd_rating']   = __( 'Rating', 'wyndwares-core' );
		return $cols;
	}
);
add_action(
	'manage_wynd_maker_posts_custom_column',
	function ( $col, $id ) {
		if ( 'wynd_verified' === $col ) {
			echo wynd_is_verified( $id ) ? '✓' : '—';
		} elseif ( 'wynd_rating' === $col ) {
			$n = (int) get_post_meta( $id, '_wynd_rating_count', true );
			echo $n ? esc_html( number_format_i18n( (float) get_post_meta( $id, '_wynd_rating_avg', true ), 1 ) . ' (' . $n . ')' ) : '—';
		}
	},
	10,
	2
);

add_filter(
	'post_row_actions',
	function ( $actions, $post ) {
		if ( 'wynd_maker' === $post->post_type && wynd_can_moderate() ) {
			$do  = wynd_is_verified( $post->ID ) ? 'unverify' : 'verify';
			$url = wp_nonce_url( admin_url( 'admin-post.php?action=wynd_mod_get&do=' . $do . '&id=' . $post->ID ), 'wynd_mod' );
			$actions[ 'wynd_' . $do ] = '<a href="' . esc_url( $url ) . '">' . ( 'verify' === $do ? esc_html__( 'Verify', 'wyndwares-core' ) : esc_html__( 'Remove verification', 'wyndwares-core' ) ) . '</a>';
		}
		return $actions;
	},
	10,
	2
);

add_action(
	'admin_post_wynd_mod_get',
	function () {
		check_admin_referer( 'wynd_mod' );
		$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
		if ( wynd_can_moderate() && 'wynd_maker' === get_post_type( $id ) ) {
			wynd_set_verified( $id, isset( $_GET['do'] ) && 'verify' === $_GET['do'] );
		}
		wp_safe_redirect( admin_url( 'edit.php?post_type=wynd_maker' ) );
		exit;
	}
);

add_filter(
	'manage_wynd_order_posts_columns',
	function ( $cols ) {
		return array(
			'cb'          => $cols['cb'],
			'title'       => __( 'Order', 'wyndwares-core' ),
			'wynd_status' => __( 'Status', 'wyndwares-core' ),
			'wynd_total'  => __( 'Total', 'wyndwares-core' ),
			'date'        => $cols['date'],
		);
	}
);
add_action(
	'manage_wynd_order_posts_custom_column',
	function ( $col, $id ) {
		$o = wynd_order_data( $id );
		if ( 'wynd_status' === $col ) {
			echo esc_html( wynd_order_statuses()[ $o['status'] ] );
		} elseif ( 'wynd_total' === $col ) {
			echo esc_html( wynd_money( $o['total'] ) );
		}
	},
	10,
	2
);

/**
 * Small admin styles for the queue.
 */
add_action(
	'admin_head',
	function () {
		$screen = get_current_screen();
		if ( ! $screen || false === strpos( (string) $screen->id, 'wynd' ) ) {
			return;
		}
		echo '<style>.wynd-mod__card{background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:14px 18px;margin:0 0 12px;max-width:900px}.wynd-mod__card h3{margin:0 0 6px}.wynd-mod__card h3 small{font-weight:400;color:#646970}.wynd-mod__card blockquote{margin:8px 0;padding-left:12px;border-left:3px solid #e8a33a;color:#3c434a}.wynd-mod__card--media{display:flex;gap:16px}.wynd-mod__card--media img{width:96px;height:96px;object-fit:cover;border-radius:6px}.wynd-mod__actions{display:flex;flex-wrap:wrap;gap:8px;align-items:center}.wynd-mod-form{display:inline-flex;gap:6px}.wynd-mod__nav a{font-weight:600}</style>';
	}
);
