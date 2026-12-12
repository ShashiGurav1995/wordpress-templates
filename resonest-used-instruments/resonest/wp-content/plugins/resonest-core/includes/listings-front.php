<?php
/**
 * Front-end listing form for sellers: create, edit, mark sold, relist, delete.
 *
 * @package ResonestCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Can the current user edit this listing?
 *
 * @param int $id Listing ID.
 * @return bool
 */
function resonest_can_edit_listing( $id ) {
	$id = absint( $id );
	if ( ! $id || 'rn_listing' !== get_post_type( $id ) ) {
		return false;
	}
	return (int) get_post_field( 'post_author', $id ) === get_current_user_id() || current_user_can( 'edit_others_posts' );
}

/**
 * [resonest_sell] — the listing form. ?listing=ID edits an existing listing.
 *
 * @return string
 */
function resonest_sell_shortcode() {
	ob_start();
	resonest_print_notices();
	if ( ! is_user_logged_in() ) {
		echo '<div class="rn-panel rn-empty"><h2>' . esc_html__( 'Sign in to sell an instrument', 'resonest-core' ) . '</h2><p>' . esc_html__( 'Listing is free. You pay a fee only when something sells.', 'resonest-core' ) . '</p><p><a class="rn-btn rn-btn--primary" href="' . esc_url( resonest_page_url( 'account', array( 'mode' => 'join', 'as' => 'seller', 'redirect_to' => get_permalink() ) ) ) . '">' . esc_html__( 'Join to sell', 'resonest-core' ) . '</a> <a class="rn-btn" href="' . esc_url( resonest_page_url( 'account', array( 'redirect_to' => get_permalink() ) ) ) . '">' . esc_html__( 'Sign in', 'resonest-core' ) . '</a></p></div>';
		return ob_get_clean();
	}
	if ( ! resonest_user_can( 'sell' ) ) {
		echo '<div class="rn-panel rn-empty"><h2>' . esc_html__( 'Turn on selling for your account', 'resonest-core' ) . '</h2><p>' . esc_html__( 'Your account is set up for buying. Turn on selling to list instruments. It is free, and you keep your purchase history.', 'resonest-core' ) . '</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="resonest_upgrade"><input type="hidden" name="rn_to" value="seller">';
		wp_nonce_field( 'resonest_upgrade', 'rn_nonce' );
		echo '<button class="rn-btn rn-btn--primary" type="submit">' . esc_html__( 'Start selling', 'resonest-core' ) . '</button></form></div>';
		return ob_get_clean();
	}

	$id = isset( $_GET['listing'] ) ? absint( $_GET['listing'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	if ( $id && ! resonest_can_edit_listing( $id ) ) {
		echo '<div class="rn-notice rn-notice--error">' . esc_html__( 'You can only edit your own listings.', 'resonest-core' ) . '</div>';
		return ob_get_clean();
	}
	$l       = $id ? resonest_listing( $id ) : resonest_listing( 0 );
	$post    = $id ? get_post( $id ) : null;
	$fam     = $id ? wp_get_post_terms( $id, 'rn_family', array( 'fields' => 'ids' ) ) : array();
	$maker   = $id ? wp_get_post_terms( $id, 'rn_brand', array( 'fields' => 'names' ) ) : array();
	$photos  = $id ? resonest_gallery_ids( $id ) : array();
	$city    = $l['city'] ? $l['city'] : get_user_meta( get_current_user_id(), '_rn_city', true );
	$cur     = resonest_setting( 'currency' );
	$fam_sel = $fam ? (int) $fam[0] : 0;

	if ( $id && 'rn_rejected' === $post->post_status && $l['reject'] ) {
		echo '<div class="rn-notice rn-notice--error"><strong>' . esc_html__( 'A moderator asked for changes:', 'resonest-core' ) . '</strong> ' . esc_html( $l['reject'] ) . '</div>';
	}
	?>
	<form class="rn-form rn-sell" method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-rn-sell>
		<input type="hidden" name="action" value="resonest_save_listing">
		<input type="hidden" name="listing_id" value="<?php echo esc_attr( $id ); ?>">
		<?php wp_nonce_field( 'resonest_save_listing', 'rn_nonce' ); ?>

		<section class="rn-sell__step" aria-labelledby="rn-s1">
			<h2 id="rn-s1"><?php esc_html_e( 'What are you selling?', 'resonest-core' ); ?></h2>
			<p class="rn-field"><label for="rn-title"><?php esc_html_e( 'Title', 'resonest-core' ); ?></label>
				<input id="rn-title" name="rn_title" type="text" required maxlength="90" value="<?php echo esc_attr( $post ? $post->post_title : '' ); ?>" placeholder="<?php esc_attr_e( 'For example: 2014 offset electric, sunburst, with hard case', 'resonest-core' ); ?>">
				<span class="rn-help"><?php esc_html_e( 'Year, type, colour and anything included. Buyers search for these words.', 'resonest-core' ); ?></span></p>
			<div class="rn-grid-3">
				<p class="rn-field"><label for="rn-family"><?php esc_html_e( 'Instrument family', 'resonest-core' ); ?></label>
					<?php
					wp_dropdown_categories(
						array(
							'taxonomy'         => 'rn_family',
							'name'             => 'rn_family',
							'id'               => 'rn-family',
							'hide_empty'       => false,
							'hierarchical'     => true,
							'selected'         => $fam_sel,
							'show_option_none' => __( 'Choose a family', 'resonest-core' ),
							'option_none_value'=> '',
							'required'         => true,
						)
					);
					?>
				</p>
				<p class="rn-field"><label for="rn-maker"><?php esc_html_e( 'Maker', 'resonest-core' ); ?></label>
					<input id="rn-maker" name="rn_maker" type="text" maxlength="40" value="<?php echo esc_attr( $maker ? $maker[0] : '' ); ?>" list="rn-makers">
					<datalist id="rn-makers"><?php foreach ( get_terms( array( 'taxonomy' => 'rn_brand', 'hide_empty' => false, 'number' => 200 ) ) as $t ) { echo '<option value="' . esc_attr( $t->name ) . '">'; } ?></datalist></p>
				<p class="rn-field"><label for="rn-model"><?php esc_html_e( 'Model', 'resonest-core' ); ?></label>
					<input id="rn-model" name="rn_model" type="text" maxlength="60" value="<?php echo esc_attr( $l['model'] ); ?>"></p>
			</div>
			<div class="rn-grid-3">
				<p class="rn-field"><label for="rn-year"><?php esc_html_e( 'Year made', 'resonest-core' ); ?></label>
					<input id="rn-year" name="rn_year" type="text" inputmode="numeric" maxlength="12" value="<?php echo esc_attr( $l['year'] ); ?>" placeholder="<?php esc_attr_e( '1998, or 1970s', 'resonest-core' ); ?>"></p>
			</div>
		</section>

		<section class="rn-sell__step" aria-labelledby="rn-s2">
			<h2 id="rn-s2"><?php esc_html_e( 'Condition', 'resonest-core' ); ?></h2>
			<fieldset class="rn-condition-pick">
				<legend class="screen-reader-text"><?php esc_html_e( 'Condition', 'resonest-core' ); ?></legend>
				<?php foreach ( resonest_conditions() as $key => $c ) : ?>
					<label class="rn-condition-pick__opt">
						<input type="radio" name="rn_condition" value="<?php echo esc_attr( $key ); ?>" <?php checked( $l['condition'], $key ); ?> required>
						<span class="rn-tag rn-tag--<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $c['label'] ); ?></span>
						<span class="rn-condition-pick__desc"><?php echo esc_html( $c['desc'] ); ?></span>
					</label>
				<?php endforeach; ?>
			</fieldset>
			<p class="rn-field"><label for="rn-flaws"><?php esc_html_e( 'Known issues and repairs', 'resonest-core' ); ?></label>
				<textarea id="rn-flaws" name="rn_flaws" rows="3" maxlength="1200" placeholder="<?php esc_attr_e( 'Dings, cracks, replaced parts, refrets, anything that does not work. Honest listings sell faster and avoid returns.', 'resonest-core' ); ?>"><?php echo esc_textarea( $l['flaws'] ); ?></textarea></p>
		</section>

		<section class="rn-sell__step" aria-labelledby="rn-s3">
			<h2 id="rn-s3"><?php esc_html_e( 'Photos', 'resonest-core' ); ?></h2>
			<?php if ( $photos ) : ?>
				<ul class="rn-photo-grid">
					<?php foreach ( $photos as $i => $pid ) : ?>
						<li>
							<?php echo wp_get_attachment_image( $pid, 'thumbnail' ); ?>
							<label><input type="radio" name="rn_cover" value="<?php echo esc_attr( $pid ); ?>" <?php checked( 0, $i ); ?>> <?php esc_html_e( 'Cover', 'resonest-core' ); ?></label>
							<label><input type="checkbox" name="rn_remove[]" value="<?php echo esc_attr( $pid ); ?>"> <?php esc_html_e( 'Remove', 'resonest-core' ); ?></label>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<p class="rn-field rn-drop">
				<label for="rn-photos"><?php esc_html_e( 'Add photos', 'resonest-core' ); ?></label>
				<input id="rn-photos" name="rn_photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple data-max="<?php echo esc_attr( (int) resonest_setting( 'max_photos' ) - count( $photos ) ); ?>">
				<span class="rn-help">
				<?php
				/* translators: %d: max photos */
				printf( esc_html__( 'Up to %d photos, 8 MB each. Show the front, back, headstock or bell, serial number and any damage, in daylight.', 'resonest-core' ), (int) resonest_setting( 'max_photos' ) );
				?>
				</span>
			</p>
			<div class="rn-photo-preview" data-rn-preview></div>
		</section>

		<section class="rn-sell__step" aria-labelledby="rn-s4">
			<h2 id="rn-s4"><?php esc_html_e( 'Describe it', 'resonest-core' ); ?></h2>
			<p class="rn-field"><label for="rn-desc"><?php esc_html_e( 'Description', 'resonest-core' ); ?></label>
				<textarea id="rn-desc" name="rn_desc" rows="7" required maxlength="5000"><?php echo esc_textarea( $post ? wp_strip_all_tags( $post->post_content ) : '' ); ?></textarea>
				<span class="rn-help"><?php esc_html_e( 'How it plays, why you are selling, and what comes with it.', 'resonest-core' ); ?></span></p>
			<p class="rn-field"><label for="rn-specs"><?php esc_html_e( 'Specs, one per line', 'resonest-core' ); ?></label>
				<textarea id="rn-specs" name="rn_specs" rows="5" maxlength="2000" placeholder="<?php esc_attr_e( "Body: Alder\nNeck: Maple, C shape\nWeight: 3.6 kg\nCase: Hard case included", 'resonest-core' ); ?>"><?php echo esc_textarea( $l['specs'] ); ?></textarea></p>
		</section>

		<section class="rn-sell__step" aria-labelledby="rn-s5">
			<h2 id="rn-s5"><?php esc_html_e( 'Price and how buyers can get it', 'resonest-core' ); ?></h2>
			<div class="rn-grid-3">
				<p class="rn-field"><label for="rn-price"><?php esc_html_e( 'Price', 'resonest-core' ); ?></label>
					<span class="rn-input-money"><span><?php echo esc_html( $cur ); ?></span><input id="rn-price" name="rn_price" type="number" min="1" step="1" required value="<?php echo esc_attr( $l['price'] ? (int) $l['price'] : '' ); ?>" data-rn-fee-input></span></p>
				<p class="rn-field"><label for="rn-orig"><?php esc_html_e( 'Price new (optional)', 'resonest-core' ); ?></label>
					<span class="rn-input-money"><span><?php echo esc_html( $cur ); ?></span><input id="rn-orig" name="rn_orig_price" type="number" min="0" step="1" value="<?php echo esc_attr( $l['orig_price'] ? (int) $l['orig_price'] : '' ); ?>"></span></p>
				<div class="rn-fee-preview" data-rn-fee-out aria-live="polite"></div>
			</div>
			<p class="rn-field rn-field--check"><label><input type="checkbox" name="rn_offers" value="1" <?php checked( $l['offers'], 1 ); ?> data-rn-toggle="rn-offer-min"> <?php esc_html_e( 'Accept offers', 'resonest-core' ); ?></label></p>
			<p class="rn-field" id="rn-offer-min"><label for="rn-min-offer"><?php esc_html_e( 'Decline offers below (optional)', 'resonest-core' ); ?></label>
				<span class="rn-input-money"><span><?php echo esc_html( $cur ); ?></span><input id="rn-min-offer" name="rn_min_offer" type="number" min="0" step="1" value="<?php echo esc_attr( $l['min_offer'] ? (int) $l['min_offer'] : '' ); ?>"></span></p>
			<div class="rn-grid-3">
				<p class="rn-field"><label for="rn-fulfil"><?php esc_html_e( 'Delivery', 'resonest-core' ); ?></label>
					<select id="rn-fulfil" name="rn_fulfil"><?php foreach ( resonest_fulfilment_options() as $k => $v ) { printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $k ), selected( $l['fulfil'], $k, false ), esc_html( $v ) ); } ?></select></p>
				<p class="rn-field"><label for="rn-ship"><?php esc_html_e( 'Shipping cost', 'resonest-core' ); ?></label>
					<span class="rn-input-money"><span><?php echo esc_html( $cur ); ?></span><input id="rn-ship" name="rn_ship_cost" type="number" min="0" step="1" value="<?php echo esc_attr( (int) $l['ship_cost'] ); ?>"></span>
					<span class="rn-help"><?php esc_html_e( 'Enter 0 for free shipping.', 'resonest-core' ); ?></span></p>
				<p class="rn-field"><label for="rn-city"><?php esc_html_e( 'Town or city', 'resonest-core' ); ?></label>
					<input id="rn-city" name="rn_city" type="text" maxlength="60" required value="<?php echo esc_attr( $city ); ?>"></p>
			</div>
		</section>

		<section class="rn-sell__step" aria-labelledby="rn-s6">
			<h2 id="rn-s6"><?php esc_html_e( 'Let buyers try it first', 'resonest-core' ); ?></h2>
			<p class="rn-help"><?php esc_html_e( 'Instruments that can be tried sell faster. You approve every request.', 'resonest-core' ); ?></p>
			<p class="rn-field rn-field--check"><label><input type="checkbox" name="rn_playtest" value="1" <?php checked( $l['playtest'], 1 ); ?>> <?php esc_html_e( 'Offer free play-tests at a time you agree', 'resonest-core' ); ?></label></p>
			<p class="rn-field rn-field--check"><label><input type="checkbox" name="rn_rental" value="1" <?php checked( $l['rental'], 1 ); ?> data-rn-toggle="rn-rent-fields"> <?php esc_html_e( 'Offer rent-to-try (buyers rent it for a few days, and the rent comes off the price if they buy)', 'resonest-core' ); ?></label></p>
			<div class="rn-grid-3" id="rn-rent-fields">
				<p class="rn-field"><label for="rn-rent"><?php esc_html_e( 'Rent per day', 'resonest-core' ); ?></label>
					<span class="rn-input-money"><span><?php echo esc_html( $cur ); ?></span><input id="rn-rent" name="rn_rent_day" type="number" min="0" step="1" value="<?php echo esc_attr( $l['rent_day'] ? (int) $l['rent_day'] : '' ); ?>"></span></p>
				<p class="rn-field"><label for="rn-deposit"><?php esc_html_e( 'Refundable deposit', 'resonest-core' ); ?></label>
					<span class="rn-input-money"><span><?php echo esc_html( $cur ); ?></span><input id="rn-deposit" name="rn_deposit" type="number" min="0" step="1" value="<?php echo esc_attr( $l['deposit'] ? (int) $l['deposit'] : '' ); ?>"></span></p>
			</div>
		</section>

		<div class="rn-sell__submit">
			<?php if ( resonest_setting( 'moderate_listings' ) && ! current_user_can( 'rn_moderate' ) ) : ?>
				<p class="rn-help"><?php esc_html_e( 'A moderator checks new listings before they go live, usually within a day. We will email you when it is live.', 'resonest-core' ); ?></p>
			<?php endif; ?>
			<button class="rn-btn rn-btn--primary" type="submit" name="rn_submit" value="publish"><?php echo $id ? esc_html__( 'Save listing', 'resonest-core' ) : esc_html__( 'Submit listing', 'resonest-core' ); ?></button>
			<button class="rn-btn" type="submit" name="rn_submit" value="draft"><?php esc_html_e( 'Save as draft', 'resonest-core' ); ?></button>
		</div>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'resonest_sell', 'resonest_sell_shortcode' );

/**
 * Save a listing from the front-end form.
 */
function resonest_handle_save_listing() {
	if ( ! isset( $_POST['rn_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rn_nonce'] ) ), 'resonest_save_listing' ) ) {
		resonest_notice( __( 'The form expired. Your changes were not saved; please try again.', 'resonest-core' ), 'error' );
		resonest_back();
	}
	if ( ! resonest_user_can( 'sell' ) ) {
		resonest_notice( __( 'Turn on selling for your account first.', 'resonest-core' ), 'error' );
		resonest_back();
	}
	$id = isset( $_POST['listing_id'] ) ? absint( $_POST['listing_id'] ) : 0;
	if ( $id && ! resonest_can_edit_listing( $id ) ) {
		resonest_notice( __( 'You can only edit your own listings.', 'resonest-core' ), 'error' );
		resonest_back();
	}
	if ( ! $id && ! resonest_rate_ok( 'new_listing', 20, DAY_IN_SECONDS ) ) {
		resonest_notice( __( 'You have reached today’s limit for new listings. Try again tomorrow.', 'resonest-core' ), 'error' );
		resonest_back();
	}

	$title  = isset( $_POST['rn_title'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['rn_title'] ) ), 0, 90 ) : '';
	$desc   = isset( $_POST['rn_desc'] ) ? sanitize_textarea_field( wp_unslash( $_POST['rn_desc'] ) ) : '';
	$price  = isset( $_POST['rn_price'] ) ? (float) $_POST['rn_price'] : 0;
	$family = isset( $_POST['rn_family'] ) ? absint( $_POST['rn_family'] ) : 0;
	$cond   = isset( $_POST['rn_condition'] ) ? sanitize_key( $_POST['rn_condition'] ) : '';
	$draft  = isset( $_POST['rn_submit'] ) && 'draft' === $_POST['rn_submit'];

	$errors = array();
	if ( '' === $title ) {
		$errors[] = __( 'Add a title.', 'resonest-core' );
	}
	if ( ! $draft ) {
		if ( strlen( $desc ) < 40 ) {
			$errors[] = __( 'Write a description of at least a few sentences.', 'resonest-core' );
		}
		if ( $price < 1 ) {
			$errors[] = __( 'Set a price.', 'resonest-core' );
		}
		if ( ! $family || ! term_exists( $family, 'rn_family' ) ) {
			$errors[] = __( 'Choose an instrument family.', 'resonest-core' );
		}
		if ( ! isset( resonest_conditions()[ $cond ] ) ) {
			$errors[] = __( 'Choose a condition.', 'resonest-core' );
		}
	}
	if ( $errors ) {
		resonest_notice( implode( ' ', $errors ), 'error' );
		resonest_back();
	}

	$old_hash = $id ? get_post_meta( $id, '_rn_hash', true ) : '';
	$status   = 'draft';
	if ( ! $draft ) {
		$status = ( resonest_setting( 'moderate_listings' ) && ! current_user_can( 'rn_moderate' ) ) ? 'pending' : 'publish';
	}
	$was_live = $id && 'publish' === get_post_status( $id );

	$data = array(
		'post_type'    => 'rn_listing',
		'post_title'   => $title,
		'post_content' => $desc,
		'post_excerpt' => wp_trim_words( $desc, 28, '…' ),
	);
	if ( $id ) {
		$data['ID'] = $id;
	} else {
		$data['post_author'] = get_current_user_id();
		$data['post_status'] = $status;
	}
	$result = $id ? wp_update_post( $data, true ) : wp_insert_post( $data, true );
	if ( is_wp_error( $result ) ) {
		resonest_notice( $result->get_error_message(), 'error' );
		resonest_back();
	}
	$id = (int) $result;

	$text = array( 'model', 'year', 'city' );
	foreach ( $text as $k ) {
		update_post_meta( $id, '_rn_' . $k, isset( $_POST[ 'rn_' . $k ] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST[ 'rn_' . $k ] ) ), 0, 60 ) : '' );
	}
	update_post_meta( $id, '_rn_flaws', isset( $_POST['rn_flaws'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['rn_flaws'] ) ), 0, 1200 ) : '' );
	update_post_meta( $id, '_rn_specs', isset( $_POST['rn_specs'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['rn_specs'] ) ), 0, 2000 ) : '' );
	update_post_meta( $id, '_rn_condition', isset( resonest_conditions()[ $cond ] ) ? $cond : 'good' );
	foreach ( array( 'price', 'orig_price', 'min_offer', 'ship_cost', 'rent_day', 'deposit' ) as $k ) {
		update_post_meta( $id, '_rn_' . $k, isset( $_POST[ 'rn_' . $k ] ) ? max( 0, round( (float) $_POST[ 'rn_' . $k ], 2 ) ) : 0 );
	}
	foreach ( array( 'offers', 'playtest', 'rental' ) as $k ) {
		update_post_meta( $id, '_rn_' . $k, empty( $_POST[ 'rn_' . $k ] ) ? 0 : 1 );
	}
	$fulfil = isset( $_POST['rn_fulfil'] ) ? sanitize_key( $_POST['rn_fulfil'] ) : 'both';
	update_post_meta( $id, '_rn_fulfil', isset( resonest_fulfilment_options()[ $fulfil ] ) ? $fulfil : 'both' );
	if ( $family ) {
		wp_set_object_terms( $id, array( $family ), 'rn_family' );
	}
	$maker = isset( $_POST['rn_maker'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['rn_maker'] ) ), 0, 40 ) : '';
	wp_set_object_terms( $id, $maker ? array( $maker ) : array(), 'rn_brand' );
	update_post_meta( $id, '_rn_maker', $maker );

	// Photos: removals, new uploads, cover.
	$gallery = resonest_gallery_ids( $id );
	$remove  = isset( $_POST['rn_remove'] ) ? array_map( 'absint', (array) $_POST['rn_remove'] ) : array();
	foreach ( $remove as $pid ) {
		if ( in_array( $pid, $gallery, true ) && (int) get_post_field( 'post_author', $pid ) === (int) get_post_field( 'post_author', $id ) ) {
			wp_delete_attachment( $pid, true );
		}
	}
	$gallery = array_values( array_diff( $gallery, $remove ) );
	if ( ! empty( $_FILES['rn_photos']['name'][0] ) ) {
		$room = max( 0, (int) resonest_setting( 'max_photos' ) - count( $gallery ) );
		$n    = count( (array) $_FILES['rn_photos']['name'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		for ( $i = 0; $i < $n && $room > 0; $i++ ) {
			if ( empty( $_FILES['rn_photos']['name'][ $i ] ) ) {
				continue;
			}
			$pid = resonest_handle_image_upload( 'rn_photos', $id, $i );
			if ( is_wp_error( $pid ) ) {
				resonest_notice( $pid->get_error_message(), 'error' );
				continue;
			}
			$gallery[] = $pid;
			--$room;
		}
	}
	$cover = isset( $_POST['rn_cover'] ) ? absint( $_POST['rn_cover'] ) : 0;
	if ( ! $cover || ! in_array( $cover, $gallery, true ) ) {
		$cover = $gallery ? $gallery[0] : 0;
	}
	if ( $cover ) {
		set_post_thumbnail( $id, $cover );
	} else {
		delete_post_thumbnail( $id );
	}
	update_post_meta( $id, '_rn_gallery', implode( ',', array_diff( $gallery, array( $cover ) ) ) );

	if ( ! $draft && ! $gallery ) {
		$status = 'draft';
		resonest_notice( __( 'Add at least one photo to submit the listing. We saved it as a draft.', 'resonest-core' ), 'error' );
	}

	// Content changes on a live listing go back to moderation; price or delivery changes do not.
	$hash = md5( $title . '|' . $desc . '|' . implode( ',', $gallery ) . '|' . get_post_meta( $id, '_rn_flaws', true ) );
	update_post_meta( $id, '_rn_hash', $hash );
	if ( $was_live && 'pending' === $status && $old_hash === $hash ) {
		$status = 'publish';
	}
	wp_update_post(
		array(
			'ID'          => $id,
			'post_status' => $status,
		)
	);

	if ( 'pending' === $status ) {
		delete_post_meta( $id, '_rn_reject' );
		foreach ( resonest_moderator_emails() as $email ) {
			resonest_mail(
				$email,
				/* translators: %s: listing title */
				sprintf( __( 'Listing to review: %s', 'resonest-core' ), $title ),
				__( 'A listing is waiting for review', 'resonest-core' ),
				/* translators: 1: member, 2: title */
				array( sprintf( __( '%1$s submitted "%2$s".', 'resonest-core' ), resonest_member_name( get_current_user_id() ), $title ) ),
				array( __( 'Open moderation', 'resonest-core' ), admin_url( 'admin.php?page=resonest' ) )
			);
		}
		resonest_notice( __( 'Listing submitted. A moderator will check it, usually within a day, and we will email you when it is live.', 'resonest-core' ) );
	} elseif ( 'publish' === $status ) {
		resonest_notice( __( 'Listing saved. It is live.', 'resonest-core' ) );
	} elseif ( ! $draft ) {
		// Notice already set.
		$status = 'draft';
	} else {
		resonest_notice( __( 'Draft saved. Only you can see it.', 'resonest-core' ) );
	}
	wp_safe_redirect( resonest_dashboard_url( 'listings' ) );
	exit;
}
add_action( 'admin_post_resonest_save_listing', 'resonest_handle_save_listing' );

/**
 * Mark sold, relist, pause or delete from the dashboard.
 */
function resonest_handle_listing_action() {
	$id = isset( $_POST['listing_id'] ) ? absint( $_POST['listing_id'] ) : 0;
	if ( ! isset( $_POST['rn_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rn_nonce'] ) ), 'resonest_listing_action_' . $id ) || ! resonest_can_edit_listing( $id ) ) {
		resonest_notice( __( 'That action is not allowed.', 'resonest-core' ), 'error' );
		resonest_back();
	}
	$do = isset( $_POST['rn_do'] ) ? sanitize_key( $_POST['rn_do'] ) : '';
	switch ( $do ) {
		case 'sold':
			update_post_meta( $id, '_rn_sold', 1 );
			update_post_meta( $id, '_rn_sold_price', (float) get_post_meta( $id, '_rn_price', true ) );
			update_post_meta( $id, '_rn_sold_at', current_time( 'mysql', true ) );
			resonest_notice( __( 'Marked as sold. It stays visible as sold so it can count in the price guide.', 'resonest-core' ) );
			break;
		case 'relist':
			delete_post_meta( $id, '_rn_sold' );
			resonest_notice( __( 'Listed for sale again.', 'resonest-core' ) );
			break;
		case 'pause':
			wp_update_post(
				array(
					'ID'          => $id,
					'post_status' => 'draft',
				)
			);
			resonest_notice( __( 'Listing paused. Only you can see it.', 'resonest-core' ) );
			break;
		case 'delete':
			wp_trash_post( $id );
			resonest_notice( __( 'Listing deleted.', 'resonest-core' ) );
			break;
	}
	resonest_back( resonest_dashboard_url( 'listings' ) );
}
add_action( 'admin_post_resonest_listing_action', 'resonest_handle_listing_action' );
