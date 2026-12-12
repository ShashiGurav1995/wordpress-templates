<?php
/**
 * Pro services: setups, repairs, inspections, tuning and lessons, each with three packages.
 *
 * @package ResonestCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Package tier keys and default names.
 *
 * @return array
 */
function resonest_package_tiers() {
	return array(
		'basic'    => __( 'Basic', 'resonest-core' ),
		'standard' => __( 'Standard', 'resonest-core' ),
		'premium'  => __( 'Premium', 'resonest-core' ),
	);
}

/**
 * Service data with defaults.
 *
 * @param int $id Service ID.
 * @return array
 */
function resonest_service( $id ) {
	$pk = (array) get_post_meta( $id, '_rn_packages', true );
	$packages = array();
	foreach ( resonest_package_tiers() as $tier => $label ) {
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
		'area'     => (string) get_post_meta( $id, '_rn_area', true ),
		'remote'   => (int) get_post_meta( $id, '_rn_remote', true ),
		'onsite'   => (int) get_post_meta( $id, '_rn_onsite', true ),
		'dropoff'  => (int) get_post_meta( $id, '_rn_dropoff', true ),
	);
}

/**
 * Lowest package price.
 *
 * @param int $id Service ID.
 * @return float
 */
function resonest_service_from( $id ) {
	$prices = array();
	foreach ( resonest_service( $id )['packages'] as $p ) {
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
function resonest_service_form( $id = 0 ) {
	$post = $id ? get_post( $id ) : null;
	$s    = $id ? resonest_service( $id ) : resonest_service( 0 );
	$sk   = $id ? wp_get_post_terms( $id, 'rn_skill', array( 'fields' => 'ids' ) ) : array();
	$cur  = resonest_setting( 'currency' );
	?>
	<form class="rn-form rn-sell" method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="resonest_save_service">
		<input type="hidden" name="service_id" value="<?php echo esc_attr( $id ); ?>">
		<?php wp_nonce_field( 'resonest_save_service', 'rn_nonce' ); ?>
		<section class="rn-sell__step">
			<h2><?php esc_html_e( 'Your service', 'resonest-core' ); ?></h2>
			<p class="rn-field"><label for="rn-stitle"><?php esc_html_e( 'Title', 'resonest-core' ); ?></label>
				<input id="rn-stitle" name="rn_title" type="text" required maxlength="80" value="<?php echo esc_attr( $post ? $post->post_title : '' ); ?>" placeholder="<?php esc_attr_e( 'For example: Full guitar setup with fret polish', 'resonest-core' ); ?>"></p>
			<div class="rn-grid-2">
				<p class="rn-field"><label for="rn-skill"><?php esc_html_e( 'Service type', 'resonest-core' ); ?></label>
					<?php
					wp_dropdown_categories(
						array(
							'taxonomy'          => 'rn_skill',
							'name'              => 'rn_skill',
							'id'                => 'rn-skill',
							'hide_empty'        => false,
							'selected'          => $sk ? (int) $sk[0] : 0,
							'show_option_none'  => __( 'Choose a type', 'resonest-core' ),
							'option_none_value' => '',
							'required'          => true,
						)
					);
					?>
				</p>
				<p class="rn-field"><label for="rn-area"><?php esc_html_e( 'Where you work', 'resonest-core' ); ?></label>
					<input id="rn-area" name="rn_area" type="text" maxlength="80" value="<?php echo esc_attr( $s['area'] ); ?>" placeholder="<?php esc_attr_e( 'Town, or the area you travel to', 'resonest-core' ); ?>"></p>
			</div>
			<p class="rn-field rn-field--check">
				<label><input type="checkbox" name="rn_dropoff" value="1" <?php checked( $s['dropoff'], 1 ); ?>> <?php esc_html_e( 'Customers drop off at my workshop', 'resonest-core' ); ?></label>
				<label><input type="checkbox" name="rn_onsite" value="1" <?php checked( $s['onsite'], 1 ); ?>> <?php esc_html_e( 'I visit customers', 'resonest-core' ); ?></label>
				<label><input type="checkbox" name="rn_remote" value="1" <?php checked( $s['remote'], 1 ); ?>> <?php esc_html_e( 'I work over video', 'resonest-core' ); ?></label>
			</p>
			<p class="rn-field"><label for="rn-sdesc"><?php esc_html_e( 'Description', 'resonest-core' ); ?></label>
				<textarea id="rn-sdesc" name="rn_desc" rows="6" required maxlength="4000"><?php echo esc_textarea( $post ? wp_strip_all_tags( $post->post_content ) : '' ); ?></textarea>
				<span class="rn-help"><?php esc_html_e( 'What you do, your experience, and what customers need to bring or send.', 'resonest-core' ); ?></span></p>
			<p class="rn-field"><label for="rn-sphoto"><?php esc_html_e( 'Cover photo', 'resonest-core' ); ?></label>
				<?php if ( $id && has_post_thumbnail( $id ) ) { echo get_the_post_thumbnail( $id, 'thumbnail' ); } ?>
				<input id="rn-sphoto" name="rn_photo" type="file" accept="image/jpeg,image/png,image/webp"></p>
		</section>
		<section class="rn-sell__step">
			<h2><?php esc_html_e( 'Packages', 'resonest-core' ); ?></h2>
			<p class="rn-help"><?php esc_html_e( 'Offer up to three levels. Leave a price empty to hide that package.', 'resonest-core' ); ?></p>
			<div class="rn-packages-edit">
				<?php foreach ( $s['packages'] as $tier => $p ) : ?>
					<fieldset class="rn-panel">
						<legend><?php echo esc_html( resonest_package_tiers()[ $tier ] ); ?></legend>
						<p class="rn-field"><label><?php esc_html_e( 'Package name', 'resonest-core' ); ?><input name="rn_pkg[<?php echo esc_attr( $tier ); ?>][name]" type="text" maxlength="40" value="<?php echo esc_attr( $p['name'] ); ?>"></label></p>
						<div class="rn-grid-2">
							<p class="rn-field"><label><?php esc_html_e( 'Price', 'resonest-core' ); ?><span class="rn-input-money"><span><?php echo esc_html( $cur ); ?></span><input name="rn_pkg[<?php echo esc_attr( $tier ); ?>][price]" type="number" min="0" step="1" value="<?php echo esc_attr( $p['price'] ? (int) $p['price'] : '' ); ?>"></span></label></p>
							<p class="rn-field"><label><?php esc_html_e( 'Turnaround in days', 'resonest-core' ); ?><input name="rn_pkg[<?php echo esc_attr( $tier ); ?>][days]" type="number" min="0" max="60" value="<?php echo esc_attr( $p['days'] ); ?>"></label></p>
						</div>
						<p class="rn-field"><label><?php esc_html_e( 'What is included, one per line', 'resonest-core' ); ?><textarea name="rn_pkg[<?php echo esc_attr( $tier ); ?>][includes]" rows="4" maxlength="600"><?php echo esc_textarea( $p['includes'] ); ?></textarea></label></p>
					</fieldset>
				<?php endforeach; ?>
			</div>
		</section>
		<div class="rn-sell__submit">
			<button class="rn-btn rn-btn--primary" type="submit"><?php echo $id ? esc_html__( 'Save service', 'resonest-core' ) : esc_html__( 'Submit service', 'resonest-core' ); ?></button>
		</div>
	</form>
	<?php
}

/**
 * Save a service.
 */
function resonest_handle_save_service() {
	if ( ! isset( $_POST['rn_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rn_nonce'] ) ), 'resonest_save_service' ) || ! resonest_user_can( 'provide' ) ) {
		resonest_notice( __( 'Only pro accounts can list services.', 'resonest-core' ), 'error' );
		resonest_back();
	}
	$id = isset( $_POST['service_id'] ) ? absint( $_POST['service_id'] ) : 0;
	if ( $id && ( 'rn_service' !== get_post_type( $id ) || ( (int) get_post_field( 'post_author', $id ) !== get_current_user_id() && ! current_user_can( 'edit_others_posts' ) ) ) ) {
		resonest_notice( __( 'You can only edit your own services.', 'resonest-core' ), 'error' );
		resonest_back();
	}
	$title = isset( $_POST['rn_title'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['rn_title'] ) ), 0, 80 ) : '';
	$desc  = isset( $_POST['rn_desc'] ) ? sanitize_textarea_field( wp_unslash( $_POST['rn_desc'] ) ) : '';
	$skill = isset( $_POST['rn_skill'] ) ? absint( $_POST['rn_skill'] ) : 0;
	$pkgs  = array();
	$raw   = isset( $_POST['rn_pkg'] ) ? (array) wp_unslash( $_POST['rn_pkg'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	foreach ( resonest_package_tiers() as $tier => $label ) {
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
		resonest_notice( __( 'Add a title, a service type, a description of a few sentences and at least one priced package.', 'resonest-core' ), 'error' );
		resonest_back();
	}
	$status = ( resonest_setting( 'moderate_listings' ) && ! current_user_can( 'rn_moderate' ) ) ? 'pending' : 'publish';
	if ( $id && 'publish' === get_post_status( $id ) && get_post_field( 'post_title', $id ) === $title ) {
		$status = 'publish';
	}
	$data = array(
		'post_type'    => 'rn_service',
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
		resonest_notice( $id->get_error_message(), 'error' );
		resonest_back();
	}
	update_post_meta( $id, '_rn_packages', $pkgs );
	update_post_meta( $id, '_rn_area', isset( $_POST['rn_area'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['rn_area'] ) ), 0, 80 ) : '' );
	foreach ( array( 'remote', 'onsite', 'dropoff' ) as $k ) {
		update_post_meta( $id, '_rn_' . $k, empty( $_POST[ 'rn_' . $k ] ) ? 0 : 1 );
	}
	update_post_meta( $id, '_rn_from', min( $priced ) );
	wp_set_object_terms( $id, array( $skill ), 'rn_skill' );
	if ( ! empty( $_FILES['rn_photo']['name'] ) ) {
		$pid = resonest_handle_image_upload( 'rn_photo', $id );
		if ( is_wp_error( $pid ) ) {
			resonest_notice( $pid->get_error_message(), 'error' );
		} else {
			set_post_thumbnail( $id, $pid );
		}
	}
	resonest_notice( 'pending' === $status ? __( 'Service submitted. A moderator will check it, usually within a day.', 'resonest-core' ) : __( 'Service saved. It is live.', 'resonest-core' ) );
	wp_safe_redirect( resonest_dashboard_url( 'services' ) );
	exit;
}
add_action( 'admin_post_resonest_save_service', 'resonest_handle_save_service' );
