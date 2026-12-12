<?php
/**
 * Front-end listing form for equipment owners: create, edit, pause, resume, delete.
 *
 * @package BoomyardCore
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
function boomyard_can_edit_listing( $id ) {
	$id = absint( $id );
	if ( ! $id || 'by_listing' !== get_post_type( $id ) ) {
		return false;
	}
	return (int) get_post_field( 'post_author', $id ) === get_current_user_id() || current_user_can( 'edit_others_posts' );
}

/**
 * [boomyard_sell] — the listing form. ?listing=ID edits an existing listing.
 *
 * @return string
 */
function boomyard_sell_shortcode() {
	ob_start();
	boomyard_print_notices();
	if ( ! is_user_logged_in() ) {
		echo '<div class="by-panel by-empty"><h2>' . esc_html__( 'Sign in to list your equipment', 'boomyard-core' ) . '</h2><p>' . esc_html__( 'Listing is free. You pay a commission only when a machine goes out on hire.', 'boomyard-core' ) . '</p><p><a class="by-btn by-btn--primary" href="' . esc_url( boomyard_page_url( 'account', array( 'mode' => 'join', 'as' => 'seller', 'redirect_to' => get_permalink() ) ) ) . '">' . esc_html__( 'Join as an owner', 'boomyard-core' ) . '</a> <a class="by-btn" href="' . esc_url( boomyard_page_url( 'account', array( 'redirect_to' => get_permalink() ) ) ) . '">' . esc_html__( 'Sign in', 'boomyard-core' ) . '</a></p></div>';
		return ob_get_clean();
	}
	if ( ! boomyard_user_can( 'sell' ) ) {
		echo '<div class="by-panel by-empty"><h2>' . esc_html__( 'Turn on hiring out for your account', 'boomyard-core' ) . '</h2><p>' . esc_html__( 'Your account is set up for renting. Turn on hiring out to list machines from your yard. It is free, and you keep your booking history.', 'boomyard-core' ) . '</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="boomyard_upgrade"><input type="hidden" name="by_to" value="seller">';
		wp_nonce_field( 'boomyard_upgrade', 'by_nonce' );
		echo '<button class="by-btn by-btn--primary" type="submit">' . esc_html__( 'Start hiring out', 'boomyard-core' ) . '</button></form></div>';
		return ob_get_clean();
	}

	$id = isset( $_GET['listing'] ) ? absint( $_GET['listing'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	if ( $id && ! boomyard_can_edit_listing( $id ) ) {
		echo '<div class="by-notice by-notice--error">' . esc_html__( 'You can only edit your own listings.', 'boomyard-core' ) . '</div>';
		return ob_get_clean();
	}
	$l       = $id ? boomyard_listing( $id ) : boomyard_listing( 0 );
	$post    = $id ? get_post( $id ) : null;
	$fam     = $id ? wp_get_post_terms( $id, 'by_category', array( 'fields' => 'ids' ) ) : array();
	$maker   = $id ? wp_get_post_terms( $id, 'by_make', array( 'fields' => 'names' ) ) : array();
	$photos  = $id ? boomyard_gallery_ids( $id ) : array();
	$city    = $l['city'] ? $l['city'] : get_user_meta( get_current_user_id(), '_by_city', true );
	$cur     = boomyard_setting( 'currency' );
	$fam_sel = $fam ? (int) $fam[0] : 0;

	if ( $id && 'by_rejected' === $post->post_status && $l['reject'] ) {
		echo '<div class="by-notice by-notice--error"><strong>' . esc_html__( 'A moderator asked for changes:', 'boomyard-core' ) . '</strong> ' . esc_html( $l['reject'] ) . '</div>';
	}
	?>
	<form class="by-form by-sell" method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-by-sell>
		<input type="hidden" name="action" value="boomyard_save_listing">
		<input type="hidden" name="listing_id" value="<?php echo esc_attr( $id ); ?>">
		<?php wp_nonce_field( 'boomyard_save_listing', 'by_nonce' ); ?>

		<section class="by-sell__step" aria-labelledby="by-s1">
			<h2 id="by-s1"><?php esc_html_e( 'What machine are you listing?', 'boomyard-core' ); ?></h2>
			<p class="by-field"><label for="by-title"><?php esc_html_e( 'Title', 'boomyard-core' ); ?></label>
				<input id="by-title" name="by_title" type="text" required maxlength="90" value="<?php echo esc_attr( $post ? $post->post_title : '' ); ?>" placeholder="<?php esc_attr_e( 'For example: 2019 1.8 t mini excavator, zero tail swing, 3 buckets', 'boomyard-core' ); ?>">
				<span class="by-help"><?php esc_html_e( 'Year, size class, type and attachments included. Contractors search for these words.', 'boomyard-core' ); ?></span></p>
			<div class="by-grid-3">
				<p class="by-field"><label for="by-family"><?php esc_html_e( 'Equipment category', 'boomyard-core' ); ?></label>
					<?php
					wp_dropdown_categories(
						array(
							'taxonomy'         => 'by_category',
							'name'             => 'by_category',
							'id'               => 'by-family',
							'hide_empty'       => false,
							'hierarchical'     => true,
							'selected'         => $fam_sel,
							'show_option_none' => __( 'Choose a category', 'boomyard-core' ),
							'option_none_value'=> '',
							'required'         => true,
						)
					);
					?>
				</p>
				<p class="by-field"><label for="by-maker"><?php esc_html_e( 'Make', 'boomyard-core' ); ?></label>
					<input id="by-maker" name="by_maker" type="text" maxlength="40" value="<?php echo esc_attr( $maker ? $maker[0] : '' ); ?>" list="by-makers">
					<datalist id="by-makers"><?php foreach ( get_terms( array( 'taxonomy' => 'by_make', 'hide_empty' => false, 'number' => 200 ) ) as $t ) { echo '<option value="' . esc_attr( $t->name ) . '">'; } ?></datalist></p>
				<p class="by-field"><label for="by-model"><?php esc_html_e( 'Model', 'boomyard-core' ); ?></label>
					<input id="by-model" name="by_model" type="text" maxlength="60" value="<?php echo esc_attr( $l['model'] ); ?>"></p>
			</div>
			<div class="by-grid-3">
				<p class="by-field"><label for="by-year"><?php esc_html_e( 'Year', 'boomyard-core' ); ?></label>
					<input id="by-year" name="by_year" type="text" inputmode="numeric" maxlength="4" value="<?php echo esc_attr( $l['year'] ); ?>" placeholder="2019"></p>
				<p class="by-field"><label for="by-hours"><?php esc_html_e( 'Hour meter', 'boomyard-core' ); ?></label>
					<input id="by-hours" name="by_hours" type="number" min="0" step="1" value="<?php echo esc_attr( $l['hours'] ? $l['hours'] : '' ); ?>" placeholder="2400"></p>
				<p class="by-field"><label for="by-serviced"><?php esc_html_e( 'Last serviced', 'boomyard-core' ); ?></label>
					<input id="by-serviced" name="by_serviced" type="month" value="<?php echo esc_attr( $l['serviced'] ); ?>"></p>
			</div>
		</section>

		<section class="by-sell__step" aria-labelledby="by-s2">
			<h2 id="by-s2"><?php esc_html_e( 'Condition', 'boomyard-core' ); ?></h2>
			<fieldset class="by-condition-pick">
				<legend class="screen-reader-text"><?php esc_html_e( 'Condition', 'boomyard-core' ); ?></legend>
				<?php foreach ( boomyard_conditions() as $key => $c ) : ?>
					<label class="by-condition-pick__opt">
						<input type="radio" name="by_condition" value="<?php echo esc_attr( $key ); ?>" <?php checked( $l['condition'], $key ); ?> required>
						<span class="by-tag by-tag--<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $c['label'] ); ?></span>
						<span class="by-condition-pick__desc"><?php echo esc_html( $c['desc'] ); ?></span>
					</label>
				<?php endforeach; ?>
			</fieldset>
			<p class="by-field"><label for="by-flaws"><?php esc_html_e( 'Known wear and quirks', 'boomyard-core' ); ?></label>
				<textarea id="by-flaws" name="by_flaws" rows="3" maxlength="1200" placeholder="<?php esc_attr_e( 'Worn bucket teeth, a scuffed cab, a slow track motor, anything the renter should know. Honest listings avoid damage disputes.', 'boomyard-core' ); ?>"><?php echo esc_textarea( $l['flaws'] ); ?></textarea></p>
		</section>

		<section class="by-sell__step" aria-labelledby="by-s3">
			<h2 id="by-s3"><?php esc_html_e( 'Photos', 'boomyard-core' ); ?></h2>
			<?php if ( $photos ) : ?>
				<ul class="by-photo-grid">
					<?php foreach ( $photos as $i => $pid ) : ?>
						<li>
							<?php echo wp_get_attachment_image( $pid, 'thumbnail' ); ?>
							<label><input type="radio" name="by_cover" value="<?php echo esc_attr( $pid ); ?>" <?php checked( 0, $i ); ?>> <?php esc_html_e( 'Cover', 'boomyard-core' ); ?></label>
							<label><input type="checkbox" name="by_remove[]" value="<?php echo esc_attr( $pid ); ?>"> <?php esc_html_e( 'Remove', 'boomyard-core' ); ?></label>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<p class="by-field by-drop">
				<label for="by-photos"><?php esc_html_e( 'Add photos', 'boomyard-core' ); ?></label>
				<input id="by-photos" name="by_photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple data-max="<?php echo esc_attr( (int) boomyard_setting( 'max_photos' ) - count( $photos ) ); ?>">
				<span class="by-help">
				<?php
				/* translators: %d: max photos */
				printf( esc_html__( 'Up to %d photos, 8 MB each. Show all four sides, the cab, tracks or tyres, attachments, the hour meter and any damage, in daylight.', 'boomyard-core' ), (int) boomyard_setting( 'max_photos' ) );
				?>
				</span>
			</p>
			<div class="by-photo-preview" data-by-preview></div>
		</section>

		<section class="by-sell__step" aria-labelledby="by-s4">
			<h2 id="by-s4"><?php esc_html_e( 'Describe it', 'boomyard-core' ); ?></h2>
			<p class="by-field"><label for="by-desc"><?php esc_html_e( 'Description', 'boomyard-core' ); ?></label>
				<textarea id="by-desc" name="by_desc" rows="7" required maxlength="5000"><?php echo esc_textarea( $post ? wp_strip_all_tags( $post->post_content ) : '' ); ?></textarea>
				<span class="by-help"><?php esc_html_e( 'What it is good for, what comes with it (buckets, forks, trailer), fuel policy and yard opening hours.', 'boomyard-core' ); ?></span></p>
			<p class="by-field"><label for="by-specs"><?php esc_html_e( 'Specs, one per line', 'boomyard-core' ); ?></label>
				<textarea id="by-specs" name="by_specs" rows="5" maxlength="2000" placeholder="<?php esc_attr_e( "Operating weight: 1,850 kg\nDig depth: 2.4 m\nWidth: 990 mm\nFuel: Diesel, return full", 'boomyard-core' ); ?>"><?php echo esc_textarea( $l['specs'] ); ?></textarea></p>
		</section>

		<section class="by-sell__step" aria-labelledby="by-s5">
			<h2 id="by-s5"><?php esc_html_e( 'Rates', 'boomyard-core' ); ?></h2>
			<p class="by-help"><?php esc_html_e( 'Renters always pay the cheapest mix of your day, week and month rates for their dates. Leave the week or month empty to use 5 days a week and 3.5 weeks a month.', 'boomyard-core' ); ?></p>
			<div class="by-grid-3">
				<p class="by-field"><label for="by-price"><?php esc_html_e( 'Day rate', 'boomyard-core' ); ?></label>
					<span class="by-input-money"><span><?php echo esc_html( $cur ); ?></span><input id="by-price" name="by_price" type="number" min="1" step="1" required value="<?php echo esc_attr( $l['price'] ? (int) $l['price'] : '' ); ?>" data-by-fee-input></span></p>
				<p class="by-field"><label for="by-week"><?php esc_html_e( 'Week rate (optional)', 'boomyard-core' ); ?></label>
					<span class="by-input-money"><span><?php echo esc_html( $cur ); ?></span><input id="by-week" name="by_week_rate" type="number" min="0" step="1" value="<?php echo esc_attr( $l['week_rate'] ? (int) $l['week_rate'] : '' ); ?>"></span></p>
				<p class="by-field"><label for="by-month"><?php esc_html_e( '4-week rate (optional)', 'boomyard-core' ); ?></label>
					<span class="by-input-money"><span><?php echo esc_html( $cur ); ?></span><input id="by-month" name="by_month_rate" type="number" min="0" step="1" value="<?php echo esc_attr( $l['month_rate'] ? (int) $l['month_rate'] : '' ); ?>"></span></p>
			</div>
			<div class="by-grid-3">
				<p class="by-field"><label for="by-deposit"><?php esc_html_e( 'Refundable deposit', 'boomyard-core' ); ?></label>
					<span class="by-input-money"><span><?php echo esc_html( $cur ); ?></span><input id="by-deposit" name="by_deposit" type="number" min="0" step="1" value="<?php echo esc_attr( $l['deposit'] ? (int) $l['deposit'] : '' ); ?>"></span></p>
				<p class="by-field"><label for="by-min-days"><?php esc_html_e( 'Minimum hire (days)', 'boomyard-core' ); ?></label>
					<input id="by-min-days" name="by_min_days" type="number" min="1" max="28" step="1" value="<?php echo esc_attr( $l['min_days'] ); ?>"></p>
				<div class="by-fee-preview" data-by-fee-out aria-live="polite"></div>
			</div>
		</section>

		<section class="by-sell__step" aria-labelledby="by-s6">
			<h2 id="by-s6"><?php esc_html_e( 'Delivery and yard', 'boomyard-core' ); ?></h2>
			<div class="by-grid-3">
				<p class="by-field"><label for="by-fulfil"><?php esc_html_e( 'Handover', 'boomyard-core' ); ?></label>
					<select id="by-fulfil" name="by_fulfil"><?php foreach ( boomyard_fulfilment_options() as $k => $v ) { printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $k ), selected( $l['fulfil'], $k, false ), esc_html( $v ) ); } ?></select></p>
				<p class="by-field"><label for="by-delivery"><?php esc_html_e( 'Delivery and collection fee', 'boomyard-core' ); ?></label>
					<span class="by-input-money"><span><?php echo esc_html( $cur ); ?></span><input id="by-delivery" name="by_delivery_fee" type="number" min="0" step="1" value="<?php echo esc_attr( (int) $l['delivery_fee'] ); ?>"></span>
					<span class="by-help"><?php esc_html_e( 'One price for drop-off and pickup. Enter 0 for free delivery.', 'boomyard-core' ); ?></span></p>
				<p class="by-field"><label for="by-radius"><?php esc_html_e( 'Delivery radius (miles)', 'boomyard-core' ); ?></label>
					<input id="by-radius" name="by_radius" type="number" min="0" max="300" step="5" value="<?php echo esc_attr( $l['radius'] ? $l['radius'] : '' ); ?>" placeholder="30"></p>
			</div>
			<div class="by-grid-3">
				<p class="by-field"><label for="by-city"><?php esc_html_e( 'Yard town or city', 'boomyard-core' ); ?></label>
					<input id="by-city" name="by_city" type="text" maxlength="60" required value="<?php echo esc_attr( $city ); ?>"></p>
				<p class="by-field"><label for="by-region"><?php esc_html_e( 'Region', 'boomyard-core' ); ?></label>
					<input id="by-region" name="by_region" type="text" maxlength="60" value="<?php echo esc_attr( $l['region'] ); ?>"></p>
			</div>
		</section>

		<section class="by-sell__step" aria-labelledby="by-s7">
			<h2 id="by-s7"><?php esc_html_e( 'Booking options', 'boomyard-core' ); ?></h2>
			<p class="by-field by-field--check"><label><input type="checkbox" name="by_instant" value="1" <?php checked( $l['instant'], 1 ); ?>> <?php esc_html_e( 'Instant book: confirm free dates straight away, without waiting for me', 'boomyard-core' ); ?></label></p>
			<p class="by-field by-field--check"><label><input type="checkbox" name="by_quotes" value="1" <?php checked( $l['quotes'], 1 ); ?>> <?php esc_html_e( 'Take long-term quotes (4 weeks and up) that I can accept or counter', 'boomyard-core' ); ?></label></p>
			<p class="by-field by-field--check"><label><input type="checkbox" name="by_viewing" value="1" <?php checked( $l['viewing'], 1 ); ?>> <?php esc_html_e( 'Offer free yard inspections before hire', 'boomyard-core' ); ?></label></p>
			<p class="by-field by-field--check"><label><input type="checkbox" name="by_operator" value="1" <?php checked( $l['operator'], 1 ); ?> data-by-toggle="by-op-fields"> <?php esc_html_e( 'I can supply a ticketed operator with the machine', 'boomyard-core' ); ?></label></p>
			<div class="by-grid-3" id="by-op-fields">
				<p class="by-field"><label for="by-op-day"><?php esc_html_e( 'Operator per day', 'boomyard-core' ); ?></label>
					<span class="by-input-money"><span><?php echo esc_html( $cur ); ?></span><input id="by-op-day" name="by_operator_day" type="number" min="0" step="1" value="<?php echo esc_attr( $l['operator_day'] ? (int) $l['operator_day'] : '' ); ?>"></span></p>
			</div>
		</section>

		<div class="by-sell__submit">
			<?php if ( boomyard_setting( 'moderate_listings' ) && ! current_user_can( 'by_moderate' ) ) : ?>
				<p class="by-help"><?php esc_html_e( 'A moderator checks new listings before they go live, usually within a day. We will email you when it is live.', 'boomyard-core' ); ?></p>
			<?php endif; ?>
			<button class="by-btn by-btn--primary" type="submit" name="by_submit" value="publish"><?php echo $id ? esc_html__( 'Save listing', 'boomyard-core' ) : esc_html__( 'Submit listing', 'boomyard-core' ); ?></button>
			<button class="by-btn" type="submit" name="by_submit" value="draft"><?php esc_html_e( 'Save as draft', 'boomyard-core' ); ?></button>
		</div>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'boomyard_sell', 'boomyard_sell_shortcode' );

/**
 * Save a listing from the front-end form.
 */
function boomyard_handle_save_listing() {
	if ( ! isset( $_POST['by_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['by_nonce'] ) ), 'boomyard_save_listing' ) ) {
		boomyard_notice( __( 'The form expired. Your changes were not saved; please try again.', 'boomyard-core' ), 'error' );
		boomyard_back();
	}
	if ( ! boomyard_user_can( 'sell' ) ) {
		boomyard_notice( __( 'Turn on hiring out for your account first.', 'boomyard-core' ), 'error' );
		boomyard_back();
	}
	$id = isset( $_POST['listing_id'] ) ? absint( $_POST['listing_id'] ) : 0;
	if ( $id && ! boomyard_can_edit_listing( $id ) ) {
		boomyard_notice( __( 'You can only edit your own listings.', 'boomyard-core' ), 'error' );
		boomyard_back();
	}
	if ( ! $id && ! boomyard_rate_ok( 'new_listing', 20, DAY_IN_SECONDS ) ) {
		boomyard_notice( __( 'You have reached today’s limit for new listings. Try again tomorrow.', 'boomyard-core' ), 'error' );
		boomyard_back();
	}

	$title  = isset( $_POST['by_title'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['by_title'] ) ), 0, 90 ) : '';
	$desc   = isset( $_POST['by_desc'] ) ? sanitize_textarea_field( wp_unslash( $_POST['by_desc'] ) ) : '';
	$price  = isset( $_POST['by_price'] ) ? (float) $_POST['by_price'] : 0;
	$family = isset( $_POST['by_category'] ) ? absint( $_POST['by_category'] ) : 0;
	$cond   = isset( $_POST['by_condition'] ) ? sanitize_key( $_POST['by_condition'] ) : '';
	$draft  = isset( $_POST['by_submit'] ) && 'draft' === $_POST['by_submit'];

	$errors = array();
	if ( '' === $title ) {
		$errors[] = __( 'Add a title.', 'boomyard-core' );
	}
	if ( ! $draft ) {
		if ( strlen( $desc ) < 40 ) {
			$errors[] = __( 'Write a description of at least a few sentences.', 'boomyard-core' );
		}
		if ( $price < 1 ) {
			$errors[] = __( 'Set a day rate.', 'boomyard-core' );
		}
		if ( ! $family || ! term_exists( $family, 'by_category' ) ) {
			$errors[] = __( 'Choose an equipment category.', 'boomyard-core' );
		}
		if ( ! isset( boomyard_conditions()[ $cond ] ) ) {
			$errors[] = __( 'Choose a condition.', 'boomyard-core' );
		}
	}
	if ( $errors ) {
		boomyard_notice( implode( ' ', $errors ), 'error' );
		boomyard_back();
	}

	$old_hash = $id ? get_post_meta( $id, '_by_hash', true ) : '';
	$status   = 'draft';
	if ( ! $draft ) {
		$status = ( boomyard_setting( 'moderate_listings' ) && ! current_user_can( 'by_moderate' ) ) ? 'pending' : 'publish';
	}
	$was_live = $id && 'publish' === get_post_status( $id );

	$data = array(
		'post_type'    => 'by_listing',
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
		boomyard_notice( $result->get_error_message(), 'error' );
		boomyard_back();
	}
	$id = (int) $result;

	$text = array( 'model', 'year', 'city', 'region', 'serviced' );
	foreach ( $text as $k ) {
		update_post_meta( $id, '_by_' . $k, isset( $_POST[ 'by_' . $k ] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST[ 'by_' . $k ] ) ), 0, 60 ) : '' );
	}
	update_post_meta( $id, '_by_flaws', isset( $_POST['by_flaws'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['by_flaws'] ) ), 0, 1200 ) : '' );
	update_post_meta( $id, '_by_specs', isset( $_POST['by_specs'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['by_specs'] ) ), 0, 2000 ) : '' );
	update_post_meta( $id, '_by_condition', isset( boomyard_conditions()[ $cond ] ) ? $cond : 'good' );
	foreach ( array( 'price', 'week_rate', 'month_rate', 'delivery_fee', 'operator_day', 'deposit' ) as $k ) {
		update_post_meta( $id, '_by_' . $k, isset( $_POST[ 'by_' . $k ] ) ? max( 0, round( (float) $_POST[ 'by_' . $k ], 2 ) ) : 0 );
	}
	update_post_meta( $id, '_by_hours', isset( $_POST['by_hours'] ) ? absint( $_POST['by_hours'] ) : 0 );
	update_post_meta( $id, '_by_radius', isset( $_POST['by_radius'] ) ? min( 300, absint( $_POST['by_radius'] ) ) : 0 );
	update_post_meta( $id, '_by_min_days', isset( $_POST['by_min_days'] ) ? max( 1, min( 28, absint( $_POST['by_min_days'] ) ) ) : 1 );
	foreach ( array( 'instant', 'quotes', 'viewing', 'operator' ) as $k ) {
		update_post_meta( $id, '_by_' . $k, empty( $_POST[ 'by_' . $k ] ) ? 0 : 1 );
	}
	$fulfil = isset( $_POST['by_fulfil'] ) ? sanitize_key( $_POST['by_fulfil'] ) : 'both';
	update_post_meta( $id, '_by_fulfil', isset( boomyard_fulfilment_options()[ $fulfil ] ) ? $fulfil : 'both' );
	if ( $family ) {
		wp_set_object_terms( $id, array( $family ), 'by_category' );
	}
	$maker = isset( $_POST['by_maker'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['by_maker'] ) ), 0, 40 ) : '';
	wp_set_object_terms( $id, $maker ? array( $maker ) : array(), 'by_make' );
	update_post_meta( $id, '_by_maker', $maker );

	// Photos: removals, new uploads, cover.
	$gallery = boomyard_gallery_ids( $id );
	$remove  = isset( $_POST['by_remove'] ) ? array_map( 'absint', (array) $_POST['by_remove'] ) : array();
	foreach ( $remove as $pid ) {
		if ( in_array( $pid, $gallery, true ) && (int) get_post_field( 'post_author', $pid ) === (int) get_post_field( 'post_author', $id ) ) {
			wp_delete_attachment( $pid, true );
		}
	}
	$gallery = array_values( array_diff( $gallery, $remove ) );
	if ( ! empty( $_FILES['by_photos']['name'][0] ) ) {
		$room = max( 0, (int) boomyard_setting( 'max_photos' ) - count( $gallery ) );
		$n    = count( (array) $_FILES['by_photos']['name'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		for ( $i = 0; $i < $n && $room > 0; $i++ ) {
			if ( empty( $_FILES['by_photos']['name'][ $i ] ) ) {
				continue;
			}
			$pid = boomyard_handle_image_upload( 'by_photos', $id, $i );
			if ( is_wp_error( $pid ) ) {
				boomyard_notice( $pid->get_error_message(), 'error' );
				continue;
			}
			$gallery[] = $pid;
			--$room;
		}
	}
	$cover = isset( $_POST['by_cover'] ) ? absint( $_POST['by_cover'] ) : 0;
	if ( ! $cover || ! in_array( $cover, $gallery, true ) ) {
		$cover = $gallery ? $gallery[0] : 0;
	}
	if ( $cover ) {
		set_post_thumbnail( $id, $cover );
	} else {
		delete_post_thumbnail( $id );
	}
	update_post_meta( $id, '_by_gallery', implode( ',', array_diff( $gallery, array( $cover ) ) ) );

	if ( ! $draft && ! $gallery ) {
		$status = 'draft';
		boomyard_notice( __( 'Add at least one photo to submit the listing. We saved it as a draft.', 'boomyard-core' ), 'error' );
	}

	// Content changes on a live listing go back to moderation; rate or delivery changes do not.
	$hash = md5( $title . '|' . $desc . '|' . implode( ',', $gallery ) . '|' . get_post_meta( $id, '_by_flaws', true ) );
	update_post_meta( $id, '_by_hash', $hash );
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
		delete_post_meta( $id, '_by_reject' );
		foreach ( boomyard_moderator_emails() as $email ) {
			boomyard_mail(
				$email,
				/* translators: %s: listing title */
				sprintf( __( 'Listing to review: %s', 'boomyard-core' ), $title ),
				__( 'A listing is waiting for review', 'boomyard-core' ),
				/* translators: 1: member, 2: title */
				array( sprintf( __( '%1$s submitted "%2$s".', 'boomyard-core' ), boomyard_member_name( get_current_user_id() ), $title ) ),
				array( __( 'Open moderation', 'boomyard-core' ), admin_url( 'admin.php?page=boomyard' ) )
			);
		}
		boomyard_notice( __( 'Listing submitted. A moderator will check it, usually within a day, and we will email you when it is live.', 'boomyard-core' ) );
	} elseif ( 'publish' === $status ) {
		boomyard_notice( __( 'Listing saved. It is live.', 'boomyard-core' ) );
	} elseif ( ! $draft ) {
		// Notice already set.
		$status = 'draft';
	} else {
		boomyard_notice( __( 'Draft saved. Only you can see it.', 'boomyard-core' ) );
	}
	wp_safe_redirect( boomyard_dashboard_url( 'listings' ) );
	exit;
}
add_action( 'admin_post_boomyard_save_listing', 'boomyard_handle_save_listing' );

/**
 * Pause, resume or delete from the dashboard.
 */
function boomyard_handle_listing_action() {
	$id = isset( $_POST['listing_id'] ) ? absint( $_POST['listing_id'] ) : 0;
	if ( ! isset( $_POST['by_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['by_nonce'] ) ), 'boomyard_listing_action_' . $id ) || ! boomyard_can_edit_listing( $id ) ) {
		boomyard_notice( __( 'That action is not allowed.', 'boomyard-core' ), 'error' );
		boomyard_back();
	}
	$do = isset( $_POST['by_do'] ) ? sanitize_key( $_POST['by_do'] ) : '';
	switch ( $do ) {
		case 'pause':
			update_post_meta( $id, '_by_paused', 1 );
			boomyard_notice( __( 'Paused. The listing stays visible but cannot be booked; existing bookings are not affected.', 'boomyard-core' ) );
			break;
		case 'resume':
			delete_post_meta( $id, '_by_paused' );
			boomyard_notice( __( 'Taking bookings again.', 'boomyard-core' ) );
			break;
		case 'delete':
			wp_trash_post( $id );
			boomyard_notice( __( 'Listing deleted.', 'boomyard-core' ) );
			break;
	}
	boomyard_back( boomyard_dashboard_url( 'listings' ) );
}
add_action( 'admin_post_boomyard_listing_action', 'boomyard_handle_listing_action' );
