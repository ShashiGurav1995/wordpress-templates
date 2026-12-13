<?php
/**
 * Front-end listing submission for hosts.
 *
 * @package SpotwrenMarket
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the current user may edit a space.
 *
 * @param int $id Space ID.
 * @return bool
 */
function spw_can_edit_space( $id ) {
	$post = get_post( $id );
	return $post && 'spw_space' === $post->post_type && ( (int) $post->post_author === get_current_user_id() || current_user_can( 'edit_others_posts' ) );
}

/**
 * Render the add/edit space form.
 *
 * @param int $id Space ID, 0 for new.
 * @return string
 */
function spw_space_form( $id = 0 ) {
	if ( $id && ! spw_can_edit_space( $id ) ) {
		return '<p>' . esc_html__( 'You cannot edit that space.', 'spotwren' ) . '</p>';
	}
	$m     = function ( $key, $default = '' ) use ( $id ) {
		$v = $id ? get_post_meta( $id, $key, true ) : '';
		return '' === $v || null === $v ? $default : $v;
	};
	$area  = $id ? spw_space_area( $id ) : null;
	$type  = $id ? spw_space_type( $id ) : null;
	$feats = $id ? wp_get_post_terms( $id, 'spw_feature', array( 'fields' => 'slugs' ) ) : array();
	$note  = $id ? (string) get_post_meta( $id, '_spw_mod_note', true ) : '';
	$pct   = (float) spw_setting( 'host_fee_pct' );
	ob_start();
	?>
	<form class="spw-space-form" method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-earnings="<?php echo esc_attr( $pct ); ?>">
		<input type="hidden" name="action" value="spw_save_space">
		<input type="hidden" name="space_id" value="<?php echo (int) $id; ?>">
		<?php wp_nonce_field( 'spw_save_space' ); ?>
		<?php if ( $note ) : ?>
			<div class="spw-notice spw-notice--error"><strong><?php esc_html_e( 'Moderator note:', 'spotwren' ); ?></strong> <?php echo esc_html( $note ); ?></div>
		<?php endif; ?>

		<section class="spw-form-step">
			<h3><span class="spw-step-n">1</span> <?php esc_html_e( 'The space', 'spotwren' ); ?></h3>
			<p class="spw-field"><label for="spw-title"><?php esc_html_e( 'Listing title', 'spotwren' ); ?></label><input id="spw-title" name="title" required maxlength="80" value="<?php echo esc_attr( $id ? get_the_title( $id ) : '' ); ?>" placeholder="<?php esc_attr_e( 'e.g. Heated garage stall two blocks from Wrigley', 'spotwren' ); ?>"></p>
			<div class="spw-grid-2">
				<p class="spw-field"><label for="spw-type"><?php esc_html_e( 'Type', 'spotwren' ); ?></label>
					<select id="spw-type" name="type" required>
						<?php foreach ( spw_types() as $slug => $label ) : ?>
							<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $type ? $type->slug : '', $slug ); ?>><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
				<p class="spw-field"><label for="spw-vehicle"><?php esc_html_e( 'Largest vehicle', 'spotwren' ); ?></label>
					<select id="spw-vehicle" name="vehicle">
						<?php foreach ( spw_vehicle_sizes() as $slug => $label ) : ?>
							<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $m( '_spw_vehicle', 'standard' ), $slug ); ?>><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
			</div>
			<p class="spw-field"><label for="spw-desc"><?php esc_html_e( 'Description', 'spotwren' ); ?></label><textarea id="spw-desc" name="description" rows="5" required maxlength="2000" placeholder="<?php esc_attr_e( 'Surface, clearance, how to find the bay, what is nearby.', 'spotwren' ); ?>"><?php echo esc_textarea( $id ? get_post_field( 'post_content', $id ) : '' ); ?></textarea></p>
			<fieldset class="spw-field"><legend><?php esc_html_e( 'Features', 'spotwren' ); ?></legend>
				<div class="spw-chips">
					<?php foreach ( spw_features() as $slug => $label ) : ?>
						<label class="spw-chip"><input type="checkbox" name="features[]" value="<?php echo esc_attr( $slug ); ?>" <?php checked( in_array( $slug, $feats, true ) ); ?>><span><?php echo esc_html( $label ); ?></span></label>
					<?php endforeach; ?>
				</div>
			</fieldset>
		</section>

		<section class="spw-form-step">
			<h3><span class="spw-step-n">2</span> <?php esc_html_e( 'Location and access', 'spotwren' ); ?></h3>
			<div class="spw-grid-2">
				<p class="spw-field"><label for="spw-area"><?php esc_html_e( 'Neighborhood', 'spotwren' ); ?></label>
					<select id="spw-area" name="area" required>
						<?php foreach ( spw_areas() as $slug => $a ) : ?>
							<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $area ? $area->slug : '', $slug ); ?>><?php echo esc_html( $a['name'] ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
				<p class="spw-field"><label for="spw-cross"><?php esc_html_e( 'Public location', 'spotwren' ); ?></label><input id="spw-cross" name="cross" maxlength="80" required value="<?php echo esc_attr( $m( '_spw_cross' ) ); ?>" placeholder="<?php esc_attr_e( 'Cross streets, e.g. Addison & Sheffield', 'spotwren' ); ?>"></p>
			</div>
			<p class="spw-field"><label for="spw-address"><?php esc_html_e( 'Exact address', 'spotwren' ); ?> <span class="spw-opt"><?php esc_html_e( 'shared only with confirmed drivers', 'spotwren' ); ?></span></label><input id="spw-address" name="address" maxlength="140" required value="<?php echo esc_attr( $m( '_spw_address' ) ); ?>"></p>
			<p class="spw-field"><label for="spw-instr"><?php esc_html_e( 'Access instructions', 'spotwren' ); ?> <span class="spw-opt"><?php esc_html_e( 'shared only with confirmed drivers', 'spotwren' ); ?></span></label><textarea id="spw-instr" name="instructions" rows="3" maxlength="1000" placeholder="<?php esc_attr_e( 'Gate code timing, which bay, where the key box is.', 'spotwren' ); ?>"><?php echo esc_textarea( $m( '_spw_instructions' ) ); ?></textarea></p>
			<div class="spw-grid-3">
				<p class="spw-field"><label for="spw-cap"><?php esc_html_e( 'Bays available', 'spotwren' ); ?></label><input id="spw-cap" type="number" name="capacity" min="1" max="50" value="<?php echo esc_attr( $m( '_spw_capacity', 1 ) ); ?>"></p>
				<p class="spw-field"><label for="spw-access"><?php esc_html_e( 'Access hours', 'spotwren' ); ?></label><input id="spw-access" name="access" maxlength="40" value="<?php echo esc_attr( $m( '_spw_access', '24/7' ) ); ?>"></p>
				<p class="spw-field"><label for="spw-cancel"><?php esc_html_e( 'Cancellation', 'spotwren' ); ?></label>
					<select id="spw-cancel" name="cancel">
						<?php foreach ( spw_policies() as $slug => $p ) : ?>
							<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $m( '_spw_cancel', 'flexible' ), $slug ); ?>><?php echo esc_html( $p['label'] ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
			</div>
		</section>

		<section class="spw-form-step">
			<h3><span class="spw-step-n">3</span> <?php esc_html_e( 'Prices', 'spotwren' ); ?></h3>
			<p class="spw-muted"><?php esc_html_e( 'Offer at least one. Leave a rate empty to switch that booking type off.', 'spotwren' ); ?></p>
			<div class="spw-grid-3">
				<?php foreach ( spw_modes() as $mode => $md ) : ?>
					<p class="spw-field spw-money"><label for="spw-<?php echo esc_attr( $mode ); ?>"><?php echo esc_html( $md['label'] ); ?></label><span class="spw-money__in"><span><?php echo esc_html( spw_setting( 'currency' ) ); ?></span><input id="spw-<?php echo esc_attr( $mode ); ?>" type="number" step="0.5" min="0" max="5000" name="<?php echo esc_attr( $mode ); ?>" value="<?php echo esc_attr( $m( $md['meta'] ) ); ?>" data-rate="<?php echo esc_attr( $mode ); ?>"></span><small class="spw-keep" data-keep="<?php echo esc_attr( $mode ); ?>"></small></p>
				<?php endforeach; ?>
			</div>
			<label class="spw-switch"><input type="checkbox" name="instant" value="1" <?php checked( (bool) $m( '_spw_instant', '1' ) ); ?>><span class="spw-switch__ui" aria-hidden="true"></span><span><strong><?php esc_html_e( 'Instant book', 'spotwren' ); ?></strong> <?php esc_html_e( 'Drivers are confirmed straight away when a bay is free. Switch off to approve each request.', 'spotwren' ); ?></span></label>
		</section>

		<section class="spw-form-step">
			<h3><span class="spw-step-n">4</span> <?php esc_html_e( 'Photos', 'spotwren' ); ?></h3>
			<?php
			$gallery = $id ? spw_gallery( $id ) : array();
			if ( $gallery ) :
				?>
				<div class="spw-thumbs">
					<?php foreach ( $gallery as $att ) : ?>
						<label class="spw-thumb"><?php echo wp_get_attachment_image( $att, 'thumbnail' ); ?><span><input type="checkbox" name="remove_photos[]" value="<?php echo (int) $att; ?>"> <?php esc_html_e( 'Remove', 'spotwren' ); ?></span></label>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<p class="spw-field spw-drop"><label for="spw-photos"><?php esc_html_e( 'Add photos of the bay, entrance and street (JPG, PNG or WebP, up to 6, 8 MB each)', 'spotwren' ); ?></label><input id="spw-photos" type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple <?php echo $gallery ? '' : 'required'; ?>></p>
			<p class="spw-muted"><?php esc_html_e( 'Do not show license plates, faces or house numbers.', 'spotwren' ); ?></p>
		</section>

		<div class="spw-form-actions">
			<button class="btn btn--primary" type="submit"><?php echo $id ? esc_html__( 'Save and send for review', 'spotwren' ) : esc_html__( 'Submit for review', 'spotwren' ); ?></button>
			<span class="spw-muted"><?php esc_html_e( 'A moderator checks every new listing and edit before it appears in search.', 'spotwren' ); ?></span>
		</div>
	</form>
	<?php
	return ob_get_clean();
}

/**
 * Save a space from the front-end form.
 */
add_action(
	'admin_post_spw_save_space',
	function () {
		check_admin_referer( 'spw_save_space' );
		$back = spw_page_url( 'account', array( 'tab' => 'spaces' ) );
		if ( ! spw_is_host() ) {
			spw_redirect( $back, 'denied', 'error' );
		}
		$id = isset( $_POST['space_id'] ) ? absint( $_POST['space_id'] ) : 0;
		if ( $id && ! spw_can_edit_space( $id ) ) {
			spw_redirect( $back, 'denied', 'error' );
		}
		$title = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
		$desc  = isset( $_POST['description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['description'] ) ) : '';
		$area  = isset( $_POST['area'] ) ? sanitize_key( wp_unslash( $_POST['area'] ) ) : '';
		$type  = isset( $_POST['type'] ) ? sanitize_key( wp_unslash( $_POST['type'] ) ) : '';
		$rates = array();
		foreach ( array_keys( spw_modes() ) as $mode ) {
			$rates[ $mode ] = isset( $_POST[ $mode ] ) ? max( 0, min( 5000, round( (float) $_POST[ $mode ], 2 ) ) ) : 0;
		}
		if ( '' === $title || '' === $desc || ! isset( spw_areas()[ $area ] ) || ! isset( spw_types()[ $type ] ) || ! array_filter( $rates ) ) {
			spw_redirect( $id ? spw_page_url( 'account', array( 'tab' => 'space', 'id' => $id ) ) : spw_page_url( 'account', array( 'tab' => 'space' ) ), 'invalid', 'error' );
		}
		$postarr = array(
			'post_type'    => 'spw_space',
			'post_title'   => $title,
			'post_content' => $desc,
			'post_excerpt' => wp_trim_words( $desc, 28, '…' ),
			'post_status'  => current_user_can( 'publish_posts' ) && $id && 'publish' === get_post_status( $id ) ? 'publish' : 'pending',
		);
		if ( $id ) {
			$postarr['ID'] = $id;
			$id            = wp_update_post( $postarr, true );
		} else {
			$postarr['post_author'] = get_current_user_id();
			$id                     = wp_insert_post( $postarr, true );
		}
		if ( is_wp_error( $id ) ) {
			spw_redirect( $back, 'invalid', 'error' );
		}
		foreach ( spw_modes() as $mode => $md ) {
			update_post_meta( $id, $md['meta'], $rates[ $mode ] );
		}
		$vehicle = isset( $_POST['vehicle'] ) ? sanitize_key( wp_unslash( $_POST['vehicle'] ) ) : 'standard';
		$cancel  = isset( $_POST['cancel'] ) ? sanitize_key( wp_unslash( $_POST['cancel'] ) ) : 'flexible';
		update_post_meta( $id, '_spw_vehicle', isset( spw_vehicle_sizes()[ $vehicle ] ) ? $vehicle : 'standard' );
		update_post_meta( $id, '_spw_cancel', isset( spw_policies()[ $cancel ] ) ? $cancel : 'flexible' );
		update_post_meta( $id, '_spw_capacity', isset( $_POST['capacity'] ) ? max( 1, min( 50, absint( $_POST['capacity'] ) ) ) : 1 );
		update_post_meta( $id, '_spw_access', isset( $_POST['access'] ) ? sanitize_text_field( wp_unslash( $_POST['access'] ) ) : '' );
		update_post_meta( $id, '_spw_cross', isset( $_POST['cross'] ) ? sanitize_text_field( wp_unslash( $_POST['cross'] ) ) : '' );
		update_post_meta( $id, '_spw_address', isset( $_POST['address'] ) ? sanitize_text_field( wp_unslash( $_POST['address'] ) ) : '' );
		update_post_meta( $id, '_spw_instructions', isset( $_POST['instructions'] ) ? sanitize_textarea_field( wp_unslash( $_POST['instructions'] ) ) : '' );
		update_post_meta( $id, '_spw_instant', empty( $_POST['instant'] ) ? 0 : 1 );
		delete_post_meta( $id, '_spw_mod_note' );
		if ( ! get_post_meta( $id, '_spw_lat', true ) || get_post_meta( $id, '_spw_area_seed', true ) !== $area ) {
			$a = spw_areas()[ $area ];
			update_post_meta( $id, '_spw_lat', round( $a['lat'] + wp_rand( -40, 40 ) / 10000, 5 ) );
			update_post_meta( $id, '_spw_lng', round( $a['lng'] + wp_rand( -40, 40 ) / 10000, 5 ) );
			update_post_meta( $id, '_spw_area_seed', $area );
		}
		wp_set_object_terms( $id, $area, 'spw_area' );
		wp_set_object_terms( $id, $type, 'spw_type' );
		$feats = isset( $_POST['features'] ) ? array_values( array_intersect( array_map( 'sanitize_key', (array) wp_unslash( $_POST['features'] ) ), array_keys( spw_features() ) ) ) : array();
		wp_set_object_terms( $id, $feats, 'spw_feature' );

		$gallery = spw_gallery( $id );
		$remove  = isset( $_POST['remove_photos'] ) ? array_map( 'absint', (array) $_POST['remove_photos'] ) : array();
		$gallery = array_values( array_diff( $gallery, $remove ) );
		if ( ! empty( $_FILES['photos']['name'] ) && is_array( $_FILES['photos']['name'] ) ) {
			$files = $_FILES['photos']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			$count = min( count( $files['name'] ), max( 0, 6 - count( $gallery ) ) );
			for ( $i = 0; $i < $count; $i++ ) {
				$_FILES['spw_one'] = array(
					'name'     => $files['name'][ $i ],
					'type'     => $files['type'][ $i ],
					'tmp_name' => $files['tmp_name'][ $i ],
					'error'    => $files['error'][ $i ],
					'size'     => $files['size'][ $i ],
				);
				$att = spw_handle_image_upload( 'spw_one', $id );
				if ( $att ) {
					$gallery[] = $att;
				}
			}
		}
		if ( $gallery ) {
			set_post_thumbnail( $id, $gallery[0] );
		} else {
			delete_post_thumbnail( $id );
		}
		update_post_meta( $id, '_spw_gallery', array_slice( $gallery, 1 ) );
		spw_redirect( $back, 'space_saved' );
	}
);

/**
 * Pause or resume a listing.
 */
add_action(
	'admin_post_spw_toggle_space',
	function () {
		$id = isset( $_POST['space_id'] ) ? absint( $_POST['space_id'] ) : 0;
		check_admin_referer( 'spw_toggle_space_' . $id );
		$back = spw_page_url( 'account', array( 'tab' => 'spaces' ) );
		if ( ! spw_can_edit_space( $id ) ) {
			spw_redirect( $back, 'denied', 'error' );
		}
		if ( 'draft' === get_post_status( $id ) ) {
			wp_update_post( array( 'ID' => $id, 'post_status' => 'pending' ) );
			spw_redirect( $back, 'space_live' );
		}
		wp_update_post( array( 'ID' => $id, 'post_status' => 'draft' ) );
		spw_redirect( $back, 'space_pause' );
	}
);
