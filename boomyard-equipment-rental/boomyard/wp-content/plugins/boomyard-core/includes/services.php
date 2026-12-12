<?php
/**
 * Pro services: setups, repairs, inspections, tuning and lessons, each with three packages.
 *
 * @package BoomyardCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Package tier keys and default names.
 *
 * @return array
 */
function boomyard_package_tiers() {
	return array(
		'basic'    => __( 'Basic', 'boomyard-core' ),
		'standard' => __( 'Standard', 'boomyard-core' ),
		'premium'  => __( 'Premium', 'boomyard-core' ),
	);
}

/**
 * Service data with defaults.
 *
 * @param int $id Service ID.
 * @return array
 */
function boomyard_service( $id ) {
	$pk = (array) get_post_meta( $id, '_by_packages', true );
	$packages = array();
	foreach ( boomyard_package_tiers() as $tier => $label ) {
		$p                 = isset( $pk[ $tier ] ) && is_array( $pk[ $tier ] ) ? $pk[ $tier ] : array();
		$packages[ $tier ] = array(
			'name'     => $p['name'] ?? $label,
			'price'    => (float) ( $p['price'] ?? 0 ),
			'days'     => (int) ( $p['days'] ?? 0 ),
			'includes' => (string) ( $p['includes'] ?? '' ),
		);
	}
	return array(
		'packages' => $packages,
		'area'     => (string) get_post_meta( $id, '_by_area', true ),
		'remote'   => (int) get_post_meta( $id, '_by_remote', true ),
		'onsite'   => (int) get_post_meta( $id, '_by_onsite', true ),
		'dropoff'  => (int) get_post_meta( $id, '_by_dropoff', true ),
	);
}

/**
 * Lowest package price.
 *
 * @param int $id Service ID.
 * @return float
 */
function boomyard_service_from( $id ) {
	$prices = array();
	foreach ( boomyard_service( $id )['packages'] as $p ) {
		if ( $p['price'] > 0 ) {
			$prices[] = $p['price'];
		}
	}
	return $prices ? min( $prices ) : 0;
}

/**
 * Service edit form (used in the dashboard).
 *
 * @param int $id Service ID or 0.
 */
function boomyard_service_form( $id = 0 ) {
	$post = $id ? get_post( $id ) : null;
	$s    = $id ? boomyard_service( $id ) : boomyard_service( 0 );
	$sk   = $id ? wp_get_post_terms( $id, 'by_skill', array( 'fields' => 'ids' ) ) : array();
	$cur  = boomyard_setting( 'currency' );
	?>
	<form class="by-form by-sell" method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="boomyard_save_service">
		<input type="hidden" name="service_id" value="<?php echo esc_attr( $id ); ?>">
		<?php wp_nonce_field( 'boomyard_save_service', 'by_nonce' ); ?>
		<section class="by-sell__step">
			<h2><?php esc_html_e( 'Your service', 'boomyard-core' ); ?></h2>
			<p class="by-field"><label for="by-stitle"><?php esc_html_e( 'Title', 'boomyard-core' ); ?></label>
				<input id="by-stitle" name="by_title" type="text" required maxlength="80" value="<?php echo esc_attr( $post ? $post->post_title : '' ); ?>" placeholder="<?php esc_attr_e( 'For example: Ticketed 360 excavator operator with own transport', 'boomyard-core' ); ?>"></p>
			<div class="by-grid-2">
				<p class="by-field"><label for="by-skill"><?php esc_html_e( 'Service type', 'boomyard-core' ); ?></label>
					<?php
					wp_dropdown_categories(
						array(
							'taxonomy'          => 'by_skill',
							'name'              => 'by_skill',
							'id'                => 'by-skill',
							'hide_empty'        => false,
							'selected'          => $sk ? (int) $sk[0] : 0,
							'show_option_none'  => __( 'Choose a type', 'boomyard-core' ),
							'option_none_value' => '',
							'required'          => true,
						)
					);
					?>
				</p>
				<p class="by-field"><label for="by-area"><?php esc_html_e( 'Where you work', 'boomyard-core' ); ?></label>
					<input id="by-area" name="by_area" type="text" maxlength="80" value="<?php echo esc_attr( $s['area'] ); ?>" placeholder="<?php esc_attr_e( 'Town, or the area you travel to', 'boomyard-core' ); ?>"></p>
			</div>
			<p class="by-field by-field--check">
				<label><input type="checkbox" name="by_dropoff" value="1" <?php checked( $s['dropoff'], 1 ); ?>> <?php esc_html_e( 'Customers come to my yard or depot', 'boomyard-core' ); ?></label>
				<label><input type="checkbox" name="by_onsite" value="1" <?php checked( $s['onsite'], 1 ); ?>> <?php esc_html_e( 'I work on site', 'boomyard-core' ); ?></label>
				<label><input type="checkbox" name="by_remote" value="1" <?php checked( $s['remote'], 1 ); ?>> <?php esc_html_e( 'I also work remotely (plans, surveys, paperwork)', 'boomyard-core' ); ?></label>
			</p>
			<p class="by-field"><label for="by-sdesc"><?php esc_html_e( 'Description', 'boomyard-core' ); ?></label>
				<textarea id="by-sdesc" name="by_desc" rows="6" required maxlength="4000"><?php echo esc_textarea( $post ? wp_strip_all_tags( $post->post_content ) : '' ); ?></textarea>
				<span class="by-help"><?php esc_html_e( 'What you do, your tickets and insurance, the kit you bring, and what the site needs to have ready.', 'boomyard-core' ); ?></span></p>
			<p class="by-field"><label for="by-sphoto"><?php esc_html_e( 'Cover photo', 'boomyard-core' ); ?></label>
				<?php if ( $id && has_post_thumbnail( $id ) ) { echo get_the_post_thumbnail( $id, 'thumbnail' ); } ?>
				<input id="by-sphoto" name="by_photo" type="file" accept="image/jpeg,image/png,image/webp"></p>
		</section>
		<section class="by-sell__step">
			<h2><?php esc_html_e( 'Packages', 'boomyard-core' ); ?></h2>
			<p class="by-help"><?php esc_html_e( 'Offer up to three levels, such as half day, full day and a week. Leave a price empty to hide that package.', 'boomyard-core' ); ?></p>
			<div class="by-packages-edit">
				<?php foreach ( $s['packages'] as $tier => $p ) : ?>
					<fieldset class="by-panel">
						<legend><?php echo esc_html( boomyard_package_tiers()[ $tier ] ); ?></legend>
						<p class="by-field"><label><?php esc_html_e( 'Package name', 'boomyard-core' ); ?><input name="by_pkg[<?php echo esc_attr( $tier ); ?>][name]" type="text" maxlength="40" value="<?php echo esc_attr( $p['name'] ); ?>"></label></p>
						<div class="by-grid-2">
							<p class="by-field"><label><?php esc_html_e( 'Price', 'boomyard-core' ); ?><span class="by-input-money"><span><?php echo esc_html( $cur ); ?></span><input name="by_pkg[<?php echo esc_attr( $tier ); ?>][price]" type="number" min="0" step="1" value="<?php echo esc_attr( $p['price'] ? (int) $p['price'] : '' ); ?>"></span></label></p>
							<p class="by-field"><label><?php esc_html_e( 'Days on site', 'boomyard-core' ); ?><input name="by_pkg[<?php echo esc_attr( $tier ); ?>][days]" type="number" min="0" max="60" value="<?php echo esc_attr( $p['days'] ); ?>"></label></p>
						</div>
						<p class="by-field"><label><?php esc_html_e( 'What is included, one per line', 'boomyard-core' ); ?><textarea name="by_pkg[<?php echo esc_attr( $tier ); ?>][includes]" rows="4" maxlength="600"><?php echo esc_textarea( $p['includes'] ); ?></textarea></label></p>
					</fieldset>
				<?php endforeach; ?>
			</div>
		</section>
		<div class="by-sell__submit">
			<button class="by-btn by-btn--primary" type="submit"><?php echo $id ? esc_html__( 'Save service', 'boomyard-core' ) : esc_html__( 'Submit service', 'boomyard-core' ); ?></button>
		</div>
	</form>
	<?php
}

/**
 * Save a service.
 */
function boomyard_handle_save_service() {
	if ( ! isset( $_POST['by_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['by_nonce'] ) ), 'boomyard_save_service' ) || ! boomyard_user_can( 'provide' ) ) {
		boomyard_notice( __( 'Only operator and service accounts can list services.', 'boomyard-core' ), 'error' );
		boomyard_back();
	}
	$id = isset( $_POST['service_id'] ) ? absint( $_POST['service_id'] ) : 0;
	if ( $id && ( 'by_service' !== get_post_type( $id ) || ( (int) get_post_field( 'post_author', $id ) !== get_current_user_id() && ! current_user_can( 'edit_others_posts' ) ) ) ) {
		boomyard_notice( __( 'You can only edit your own services.', 'boomyard-core' ), 'error' );
		boomyard_back();
	}
	$title = isset( $_POST['by_title'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['by_title'] ) ), 0, 80 ) : '';
	$desc  = isset( $_POST['by_desc'] ) ? sanitize_textarea_field( wp_unslash( $_POST['by_desc'] ) ) : '';
	$skill = isset( $_POST['by_skill'] ) ? absint( $_POST['by_skill'] ) : 0;
	$pkgs  = array();
	$raw   = isset( $_POST['by_pkg'] ) ? (array) wp_unslash( $_POST['by_pkg'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	foreach ( boomyard_package_tiers() as $tier => $label ) {
		$p             = isset( $raw[ $tier ] ) ? (array) $raw[ $tier ] : array();
		$pkgs[ $tier ] = array(
			'name'     => mb_substr( sanitize_text_field( $p['name'] ?? $label ), 0, 40 ),
			'price'    => max( 0, round( (float) ( $p['price'] ?? 0 ), 2 ) ),
			'days'     => min( 60, absint( $p['days'] ?? 0 ) ),
			'includes' => mb_substr( sanitize_textarea_field( $p['includes'] ?? '' ), 0, 600 ),
		);
	}
	$priced = array_filter( wp_list_pluck( $pkgs, 'price' ) );
	if ( '' === $title || strlen( $desc ) < 40 || ! $skill || ! $priced ) {
		boomyard_notice( __( 'Add a title, a service type, a description of a few sentences and at least one priced package.', 'boomyard-core' ), 'error' );
		boomyard_back();
	}
	$status = ( boomyard_setting( 'moderate_listings' ) && ! current_user_can( 'by_moderate' ) ) ? 'pending' : 'publish';
	if ( $id && 'publish' === get_post_status( $id ) && get_post_field( 'post_title', $id ) === $title ) {
		$status = 'publish';
	}
	$data = array(
		'post_type'    => 'by_service',
		'post_title'   => $title,
		'post_content' => $desc,
		'post_excerpt' => wp_trim_words( $desc, 26, '…' ),
		'post_status'  => $status,
	);
	if ( $id ) {
		$data['ID'] = $id;
		$id         = wp_update_post( $data, true );
	} else {
		$data['post_author'] = get_current_user_id();
		$id                  = wp_insert_post( $data, true );
	}
	if ( is_wp_error( $id ) ) {
		boomyard_notice( $id->get_error_message(), 'error' );
		boomyard_back();
	}
	update_post_meta( $id, '_by_packages', $pkgs );
	update_post_meta( $id, '_by_area', isset( $_POST['by_area'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['by_area'] ) ), 0, 80 ) : '' );
	foreach ( array( 'remote', 'onsite', 'dropoff' ) as $k ) {
		update_post_meta( $id, '_by_' . $k, empty( $_POST[ 'by_' . $k ] ) ? 0 : 1 );
	}
	update_post_meta( $id, '_by_from', min( $priced ) );
	wp_set_object_terms( $id, array( $skill ), 'by_skill' );
	if ( ! empty( $_FILES['by_photo']['name'] ) ) {
		$pid = boomyard_handle_image_upload( 'by_photo', $id );
		if ( is_wp_error( $pid ) ) {
			boomyard_notice( $pid->get_error_message(), 'error' );
		} else {
			set_post_thumbnail( $id, $pid );
		}
	}
	boomyard_notice( 'pending' === $status ? __( 'Service submitted. A moderator will check it, usually within a day.', 'boomyard-core' ) : __( 'Service saved. It is live.', 'boomyard-core' ) );
	wp_safe_redirect( boomyard_dashboard_url( 'services' ) );
	exit;
}
add_action( 'admin_post_boomyard_save_service', 'boomyard_handle_save_service' );
