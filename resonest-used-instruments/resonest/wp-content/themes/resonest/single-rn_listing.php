<?php
/**
 * Single instrument: gallery, deal box (buy, offer, play-test, rent), details, seller and pro checks.
 *
 * @package Resonest
 */

get_header();

if ( ! resonest_core_active() ) {
	get_template_part( 'index' );
	return;
}

while ( have_posts() ) :
	the_post();
	$id       = get_the_ID();
	$l        = resonest_listing( $id );
	$seller   = (int) get_the_author_meta( 'ID' );
	$uid      = get_current_user_id();
	$is_mine  = $uid && $uid === $seller;
	$reserved = ! $l['sold'] && get_post_meta( $id, '_rn_reserved', true );
	$open     = ! $l['sold'] && ! $is_mine && 'publish' === get_post_status();
	$gallery  = resonest_gallery_ids( $id );
	$specs    = resonest_parse_specs( $l['specs'] );
	$conds    = resonest_conditions();
	$cond     = $conds[ $l['condition'] ] ?? null;
	$tomorrow = wp_date( 'Y-m-d', time() + DAY_IN_SECONDS );
	$cur      = resonest_setting( 'currency' );
	$fams     = get_the_terms( $id, 'rn_family' );
	$brands   = get_the_terms( $id, 'rn_brand' );
	$saved    = $uid && in_array( $id, resonest_saved_ids(), true );
	$sold_at  = (float) get_post_meta( $id, '_rn_sold_price', true );

	$tabs = array();
	if ( $open && ! $reserved ) {
		$tabs['buy'] = __( 'Buy', 'resonest' );
		if ( $l['offers'] ) {
			$tabs['offer'] = __( 'Make an offer', 'resonest' );
		}
	}
	if ( $open && $l['playtest'] ) {
		$tabs['playtest'] = __( 'Play-test', 'resonest' );
	}
	if ( $open && $l['rental'] && $l['rent_day'] > 0 ) {
		$tabs['rental'] = __( 'Rent-to-try', 'resonest' );
	}
	$first = key( $tabs );

	$deal_hidden = static function ( $kind ) use ( $id ) {
		echo '<input type="hidden" name="action" value="resonest_deal"><input type="hidden" name="kind" value="' . esc_attr( $kind ) . '"><input type="hidden" name="item" value="' . esc_attr( $id ) . '">';
		wp_nonce_field( 'resonest_deal', 'rn_nonce' );
	};
	$fulfil_choice = static function ( $kind ) use ( $l ) {
		if ( 'both' !== $l['fulfil'] ) {
			echo '<p class="rn-help">' . ( 'ship' === $l['fulfil'] ? esc_html( $l['ship_cost'] > 0 ? sprintf( /* translators: %s: cost */ __( 'Shipped for %s, insured.', 'resonest' ), resonest_money( $l['ship_cost'] ) ) : __( 'Free insured shipping.', 'resonest' ) ) : esc_html( sprintf( /* translators: %s: city */ __( 'Local pickup in %s only.', 'resonest' ), $l['city'] ) ) ) . '</p>';
			return;
		}
		?>
		<fieldset class="rn-segment">
			<legend class="screen-reader-text"><?php esc_html_e( 'Delivery', 'resonest' ); ?></legend>
			<label><input type="radio" name="fulfil" value="ship" checked> <span><?php echo esc_html( $l['ship_cost'] > 0 ? sprintf( /* translators: %s: cost */ __( 'Ship it (+%s)', 'resonest' ), resonest_money( $l['ship_cost'] ) ) : __( 'Ship it (free)', 'resonest' ) ); ?></span></label>
			<label><input type="radio" name="fulfil" value="pickup"> <span><?php /* translators: %s: city */ echo esc_html( sprintf( __( 'Pick up in %s', 'resonest' ), strtok( $l['city'], ',' ) ) ); ?></span></label>
		</fieldset>
		<?php
	};
	?>
	<div class="rn-wrap rn-item">
		<?php resonest_breadcrumbs(); ?>

		<div class="rn-item__top">
			<div class="rn-gallery" data-rn-gallery>
				<div class="rn-gallery__main">
					<?php
					if ( $gallery ) {
						echo wp_get_attachment_image( $gallery[0], 'rn-large', false, array( 'data-rn-gallery-main' => '', 'sizes' => '(max-width: 900px) 100vw, 720px', 'alt' => get_the_title() ) );
					} else {
						echo '<span class="rn-card__noimg">' . resonest_mark( 96 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
					}
					?>
					<?php echo resonest_condition_tag( $l['condition'], true ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>
				<?php if ( count( $gallery ) > 1 ) : ?>
					<ul class="rn-gallery__thumbs">
						<?php foreach ( $gallery as $i => $att ) : ?>
							<li><button type="button" data-rn-gallery-src="<?php echo esc_url( wp_get_attachment_image_url( $att, 'rn-large' ) ); ?>" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>"><?php echo wp_get_attachment_image( $att, 'thumbnail', false, array( 'alt' => '' ) ); ?><span class="screen-reader-text"><?php /* translators: %d: photo number */ echo esc_html( sprintf( __( 'Show photo %d', 'resonest' ), $i + 1 ) ); ?></span></button></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<aside class="rn-dealbox" aria-label="<?php esc_attr_e( 'Buy or try this instrument', 'resonest' ); ?>">
				<h1 class="rn-dealbox__title"><?php the_title(); ?></h1>
				<p class="rn-dealbox__sub">
					<?php
					$bits = array_filter(
						array(
							$brands && ! is_wp_error( $brands ) ? '<a href="' . esc_url( get_term_link( $brands[0] ) ) . '">' . esc_html( $brands[0]->name ) . '</a>' : '',
							$l['model'] ? esc_html( $l['model'] ) : '',
							$l['year'] ? esc_html( $l['year'] ) : '',
						)
					);
					echo implode( ', ', $bits ); // phpcs:ignore WordPress.Security.EscapeOutput
					?>
				</p>

				<div class="rn-dealbox__price">
					<?php if ( $l['sold'] ) : ?>
						<p class="rn-bigprice rn-bigprice--sold"><span class="rn-bigprice__label"><?php esc_html_e( 'Sold for', 'resonest' ); ?></span> <?php echo esc_html( resonest_money( $sold_at ? $sold_at : $l['price'] ) ); ?></p>
					<?php else : ?>
						<p class="rn-bigprice"><?php echo esc_html( resonest_money( $l['price'] ) ); ?></p>
						<?php if ( $l['orig_price'] > $l['price'] ) : ?>
							<p class="rn-dealbox__new"><?php /* translators: 1: new price, 2: saving */ echo esc_html( sprintf( __( '%1$s new. You save %2$s.', 'resonest' ), resonest_money( $l['orig_price'] ), resonest_money( $l['orig_price'] - $l['price'] ) ) ); ?></p>
						<?php endif; ?>
					<?php endif; ?>
				</div>

				<?php if ( $cond ) : ?>
					<div class="rn-dealbox__cond">
						<?php echo resonest_condition_tag( $l['condition'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<p><?php echo esc_html( $cond['desc'] ); ?></p>
					</div>
				<?php endif; ?>

				<?php if ( $l['sold'] ) : ?>
					<div class="rn-notice rn-notice--info"><?php esc_html_e( 'This instrument has found its next home. Its sold price stays here as a guide.', 'resonest' ); ?> <a href="<?php echo esc_url( $fams && ! is_wp_error( $fams ) ? get_term_link( $fams[0] ) : get_post_type_archive_link( 'rn_listing' ) ); ?>"><?php esc_html_e( 'See similar instruments for sale', 'resonest' ); ?></a></div>
				<?php elseif ( $is_mine ) : ?>
					<div class="rn-notice rn-notice--info"><?php esc_html_e( 'This is your listing.', 'resonest' ); ?> <a href="<?php echo esc_url( resonest_page_url( 'sell', array( 'listing' => $id ) ) ); ?>"><?php esc_html_e( 'Edit it', 'resonest' ); ?></a> <?php esc_html_e( 'or', 'resonest' ); ?> <a href="<?php echo esc_url( resonest_dashboard_url( 'listings' ) ); ?>"><?php esc_html_e( 'manage your listings', 'resonest' ); ?></a>.</div>
				<?php elseif ( 'publish' !== get_post_status() ) : ?>
					<div class="rn-notice rn-notice--info"><?php esc_html_e( 'This listing is waiting for a moderator and is not public yet.', 'resonest' ); ?></div>
				<?php elseif ( $reserved ) : ?>
					<div class="rn-notice rn-notice--info"><?php esc_html_e( 'Reserved for another buyer while they pay. Save it and we will show it again if the sale falls through.', 'resonest' ); ?></div>
				<?php endif; ?>

				<?php if ( $tabs ) : ?>
					<div class="rn-dealtabs" data-rn-tabs>
						<div class="rn-dealtabs__list" role="tablist" aria-label="<?php esc_attr_e( 'Ways to get this instrument', 'resonest' ); ?>">
							<?php foreach ( $tabs as $k => $label ) : ?>
								<button type="button" role="tab" id="rn-dt-<?php echo esc_attr( $k ); ?>" aria-controls="rn-dp-<?php echo esc_attr( $k ); ?>" aria-selected="<?php echo $k === $first ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?></button>
							<?php endforeach; ?>
						</div>

						<?php if ( isset( $tabs['buy'] ) ) : ?>
							<form id="rn-dp-buy" role="tabpanel" aria-labelledby="rn-dt-buy" class="rn-form rn-dealtabs__panel" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" <?php echo 'buy' === $first ? '' : 'hidden'; ?>>
								<?php $deal_hidden( 'buy' ); ?>
								<?php $fulfil_choice( 'buy' ); ?>
								<p class="rn-field"><label for="rn-buy-note"><?php esc_html_e( 'Message to the seller (optional)', 'resonest' ); ?></label><textarea id="rn-buy-note" name="note" rows="2" maxlength="1000"></textarea></p>
								<button type="submit" class="rn-btn rn-btn--primary rn-btn--wide"><?php /* translators: %s: price */ echo esc_html( sprintf( __( 'Request to buy for %s', 'resonest' ), resonest_money( $l['price'] ) ) ); ?></button>
								<p class="rn-help"><?php esc_html_e( 'The seller confirms it is still available, then you pay through Resonest. Your money is held until you confirm it arrived as described.', 'resonest' ); ?></p>
							</form>
						<?php endif; ?>

						<?php if ( isset( $tabs['offer'] ) ) : ?>
							<form id="rn-dp-offer" role="tabpanel" aria-labelledby="rn-dt-offer" class="rn-form rn-dealtabs__panel" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-rn-offer data-price="<?php echo esc_attr( $l['price'] ); ?>" <?php echo 'offer' === $first ? '' : 'hidden'; ?>>
								<?php $deal_hidden( 'offer' ); ?>
								<p class="rn-field"><label for="rn-offer-amount"><?php esc_html_e( 'Your offer', 'resonest' ); ?></label>
									<span class="rn-input-money"><span><?php echo esc_html( $cur ); ?></span><input id="rn-offer-amount" type="number" name="amount" min="<?php echo esc_attr( max( 1, (int) $l['min_offer'] ) ); ?>" max="<?php echo esc_attr( (int) $l['price'] - 1 ); ?>" step="1" required></span>
									<span class="rn-help" data-rn-offer-out data-below="<?php esc_attr_e( 'below the asking price', 'resonest' ); ?>" aria-live="polite"></span></p>
								<?php $fulfil_choice( 'offer' ); ?>
								<p class="rn-field"><label for="rn-offer-note"><?php esc_html_e( 'Message (optional)', 'resonest' ); ?></label><textarea id="rn-offer-note" name="note" rows="2" maxlength="1000"></textarea></p>
								<button type="submit" class="rn-btn rn-btn--primary rn-btn--wide"><?php esc_html_e( 'Send offer', 'resonest' ); ?></button>
								<p class="rn-help"><?php esc_html_e( 'The seller can accept, decline or counter. Offers expire after three days.', 'resonest' ); ?></p>
							</form>
						<?php endif; ?>

						<?php if ( isset( $tabs['playtest'] ) ) : ?>
							<form id="rn-dp-playtest" role="tabpanel" aria-labelledby="rn-dt-playtest" class="rn-form rn-dealtabs__panel" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-rn-playtest data-taken="<?php echo esc_attr( wp_json_encode( resonest_taken_slots( $id ) ) ); ?>" <?php echo 'playtest' === $first ? '' : 'hidden'; ?>>
								<?php $deal_hidden( 'playtest' ); ?>
								<p class="rn-help"><?php /* translators: %s: city */ echo esc_html( sprintf( __( 'Free. Meet the seller in %s, play it for half an hour, and decide afterwards.', 'resonest' ), $l['city'] ) ); ?></p>
								<p class="rn-field"><label for="rn-pt-date"><?php esc_html_e( 'Day', 'resonest' ); ?></label><input id="rn-pt-date" type="date" name="date" min="<?php echo esc_attr( $tomorrow ); ?>" max="<?php echo esc_attr( wp_date( 'Y-m-d', time() + 45 * DAY_IN_SECONDS ) ); ?>" value="<?php echo esc_attr( $tomorrow ); ?>" required></p>
								<fieldset class="rn-slots">
									<legend><?php esc_html_e( 'Time', 'resonest' ); ?></legend>
									<?php foreach ( resonest_slots() as $k => $label ) : ?>
										<label><input type="radio" name="slot" value="<?php echo esc_attr( $k ); ?>" required> <span><?php echo esc_html( $label ); ?></span></label>
									<?php endforeach; ?>
								</fieldset>
								<p class="rn-field"><label for="rn-pt-note"><?php esc_html_e( 'Anything the seller should set up?', 'resonest' ); ?></label><textarea id="rn-pt-note" name="note" rows="2" maxlength="1000" placeholder="<?php esc_attr_e( 'e.g. I will bring my own amp', 'resonest' ); ?>"></textarea></p>
								<button type="submit" class="rn-btn rn-btn--primary rn-btn--wide"><?php esc_html_e( 'Request play-test', 'resonest' ); ?></button>
							</form>
						<?php endif; ?>

						<?php if ( isset( $tabs['rental'] ) ) : ?>
							<form id="rn-dp-rental" role="tabpanel" aria-labelledby="rn-dt-rental" class="rn-form rn-dealtabs__panel" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-rn-rental data-rate="<?php echo esc_attr( $l['rent_day'] ); ?>" data-deposit="<?php echo esc_attr( $l['deposit'] ); ?>" data-booked="<?php echo esc_attr( wp_json_encode( resonest_booked_ranges( $id ) ) ); ?>" <?php echo 'rental' === $first ? '' : 'hidden'; ?>>
								<?php $deal_hidden( 'rental' ); ?>
								<p class="rn-help"><?php /* translators: 1: rate, 2: deposit */ echo esc_html( sprintf( __( '%1$s a day for up to 14 days, plus a %2$s refundable deposit. Pickup only.', 'resonest' ), resonest_money( $l['rent_day'] ), resonest_money( $l['deposit'] ) ) ); ?></p>
								<div class="rn-grid-2">
									<p class="rn-field"><label for="rn-rent-start"><?php esc_html_e( 'From', 'resonest' ); ?></label><input id="rn-rent-start" type="date" name="start" min="<?php echo esc_attr( $tomorrow ); ?>" required></p>
									<p class="rn-field"><label for="rn-rent-end"><?php esc_html_e( 'Until', 'resonest' ); ?></label><input id="rn-rent-end" type="date" name="end" min="<?php echo esc_attr( $tomorrow ); ?>" required></p>
								</div>
								<p class="rn-rentout" data-rn-rental-out aria-live="polite" data-clash="<?php esc_attr_e( 'Those days overlap another rental. Choose different days.', 'resonest' ); ?>" data-long="<?php esc_attr_e( 'Rent-to-try lasts up to 14 days.', 'resonest' ); ?>" data-deposit-label="<?php esc_attr_e( 'deposit', 'resonest' ); ?>"></p>
								<p class="rn-field"><label for="rn-rent-note"><?php esc_html_e( 'Message (optional)', 'resonest' ); ?></label><textarea id="rn-rent-note" name="note" rows="2" maxlength="1000"></textarea></p>
								<button type="submit" class="rn-btn rn-btn--primary rn-btn--wide"><?php esc_html_e( 'Request rental', 'resonest' ); ?></button>
							</form>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<div class="rn-dealbox__tools">
					<?php if ( ! $l['sold'] ) : ?>
						<button type="button" class="rn-btn rn-btn--ghost rn-btn--small" data-rn-save="<?php echo esc_attr( $id ); ?>" aria-pressed="<?php echo $saved ? 'true' : 'false'; ?>"><?php echo resonest_icon( 'heart', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span data-rn-save-label><?php echo $saved ? esc_html__( 'Saved', 'resonest' ) : esc_html__( 'Save', 'resonest' ); ?></span></button>
						<label class="rn-btn rn-btn--ghost rn-btn--small rn-compare-toggle"><input type="checkbox" data-rn-compare="<?php echo esc_attr( $id ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>"> <?php esc_html_e( 'Compare', 'resonest' ); ?></label>
					<?php endif; ?>
					<span class="rn-muted rn-dealbox__views"><?php /* translators: %s: views */ echo esc_html( sprintf( _n( '%s view', '%s views', (int) $l['views'], 'resonest' ), number_format_i18n( (int) $l['views'] ) ) ); ?></span>
				</div>

				<ul class="rn-assure">
					<li><?php echo resonest_icon( 'shield', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php /* translators: %d: hours */ echo esc_html( sprintf( __( 'Payment held until you confirm it arrived as described, with %d hours to check it.', 'resonest' ), (int) resonest_setting( 'inspection_hours' ) ) ); ?></span></li>
					<?php if ( $l['inspected'] ) : ?>
						<li><?php echo resonest_icon( 'wrench', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php esc_html_e( 'Checked by a Resonest pro before listing.', 'resonest' ); ?></span></li>
					<?php endif; ?>
					<li><?php echo resonest_icon( 'chat', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php esc_html_e( 'Ask the seller anything below. Contact details stay private until you agree a deal.', 'resonest' ); ?></span></li>
				</ul>
			</aside>
		</div>

		<div class="rn-item__body">
			<div class="rn-item__main">
				<section class="rn-item__section" aria-labelledby="rn-about-h">
					<h2 id="rn-about-h"><?php esc_html_e( 'From the seller', 'resonest' ); ?></h2>
					<div class="rn-prose"><?php the_content(); ?></div>
				</section>

				<?php if ( $specs || $l['year'] || $l['maker'] ) : ?>
					<section class="rn-item__section" aria-labelledby="rn-specs-h">
						<h2 id="rn-specs-h"><?php esc_html_e( 'Specs', 'resonest' ); ?></h2>
						<dl class="rn-specs">
							<?php if ( $brands && ! is_wp_error( $brands ) ) : ?><div><dt><?php esc_html_e( 'Maker', 'resonest' ); ?></dt><dd><?php echo esc_html( $brands[0]->name ); ?></dd></div><?php endif; ?>
							<?php if ( $l['model'] ) : ?><div><dt><?php esc_html_e( 'Model', 'resonest' ); ?></dt><dd><?php echo esc_html( $l['model'] ); ?></dd></div><?php endif; ?>
							<?php if ( $l['year'] ) : ?><div><dt><?php esc_html_e( 'Year', 'resonest' ); ?></dt><dd><?php echo esc_html( $l['year'] ); ?></dd></div><?php endif; ?>
							<?php if ( $fams && ! is_wp_error( $fams ) ) : ?><div><dt><?php esc_html_e( 'Type', 'resonest' ); ?></dt><dd><a href="<?php echo esc_url( get_term_link( $fams[0] ) ); ?>"><?php echo esc_html( $fams[0]->name ); ?></a></dd></div><?php endif; ?>
							<?php foreach ( $specs as $row ) : ?>
								<div><dt><?php echo esc_html( $row[0] ); ?></dt><dd><?php echo esc_html( $row[1] ); ?></dd></div>
							<?php endforeach; ?>
							<div><dt><?php esc_html_e( 'Delivery', 'resonest' ); ?></dt><dd><?php echo esc_html( resonest_fulfilment_options()[ $l['fulfil'] ] ?? '' ); ?></dd></div>
						</dl>
					</section>
				<?php endif; ?>

				<section class="rn-item__section rn-flawbox" aria-labelledby="rn-flaws-h">
					<h2 id="rn-flaws-h"><?php esc_html_e( 'Known issues and repairs', 'resonest' ); ?></h2>
					<?php if ( $l['flaws'] ) : ?>
						<div class="rn-prose"><?php echo wpautop( esc_html( $l['flaws'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
					<?php else : ?>
						<p><?php esc_html_e( 'The seller lists no known issues or repairs.', 'resonest' ); ?></p>
					<?php endif; ?>
					<p class="rn-help"><?php esc_html_e( 'Sellers must list every issue they know about. If you find one that was not described, report a problem before you confirm the delivery.', 'resonest' ); ?></p>
				</section>

				<?php
				// Pros who can check this instrument for you.
				$checks = get_posts(
					array(
						'post_type'   => 'rn_service',
						'post_status' => 'publish',
						'numberposts' => 2,
						'fields'      => 'ids',
						'tax_query'   => array( array( 'taxonomy' => 'rn_skill', 'field' => 'slug', 'terms' => array( 'inspections', 'piano-tuning', 'wind-repair', 'setups-repairs' ) ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
						'meta_query'  => array( array( 'key' => '_rn_area', 'value' => strtok( $l['city'], ',' ), 'compare' => 'LIKE' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
					)
				);
				if ( ! $l['sold'] && $checks ) :
					?>
					<section class="rn-item__section rn-procheck" aria-labelledby="rn-procheck-h">
						<h2 id="rn-procheck-h"><?php esc_html_e( 'Have a pro check it first', 'resonest' ); ?></h2>
						<p><?php /* translators: %s: city */ echo esc_html( sprintf( __( 'These pros work near %s and can join your play-test or look it over on video.', 'resonest' ), $l['city'] ) ); ?></p>
						<ul class="rn-procheck__list">
							<?php foreach ( $checks as $sid ) : ?>
								<li>
									<a href="<?php echo esc_url( get_permalink( $sid ) ); ?>"><?php echo esc_html( get_the_title( $sid ) ); ?></a>
									<span><?php echo esc_html( resonest_member_name( (int) get_post_field( 'post_author', $sid ) ) ); ?>, <?php /* translators: %s: price */ echo esc_html( sprintf( __( 'from %s', 'resonest' ), resonest_money( resonest_service_from( $sid ) ) ) ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endif; ?>
			</div>

			<div class="rn-item__side">
				<?php get_template_part( 'template-parts/member-card', null, array( 'user' => $seller, 'label' => __( 'Seller', 'resonest' ) ) ); ?>
				<?php if ( ! $is_mine && ! $l['sold'] ) : ?>
					<div class="rn-askbox">
						<h2><?php /* translators: %s: seller */ echo esc_html( sprintf( __( 'Ask %s a question', 'resonest' ), strtok( resonest_member_name( $seller ), ' ' ) ) ); ?></h2>
						<?php resonest_message_form( $seller, $id, __( 'e.g. Has the neck ever been reset? Can you send a video?', 'resonest' ), true ); ?>
					</div>
				<?php endif; ?>
				<?php
				$latest = resonest_get_reviews( array( 'reviewee' => $seller, 'per_page' => 2 ) );
				if ( ! empty( $latest['rows'] ) ) :
					?>
					<div class="rn-item__reviews">
						<h2><?php esc_html_e( 'Recent reviews', 'resonest' ); ?></h2>
						<?php foreach ( $latest['rows'] as $r ) { resonest_render_review( $r ); } ?>
						<p><a href="<?php echo esc_url( resonest_member_url( $seller ) . '#reviews' ); ?>"><?php esc_html_e( 'All reviews', 'resonest' ); ?></a></p>
					</div>
				<?php endif; ?>
				<?php resonest_report_form( 'listing', $id ); ?>
			</div>
		</div>

		<?php
		$similar = $fams && ! is_wp_error( $fams ) ? get_posts(
			array(
				'post_type'    => 'rn_listing',
				'post_status'  => 'publish',
				'numberposts'  => 4,
				'fields'       => 'ids',
				'post__not_in' => array( $id ),
				'tax_query'    => array( array( 'taxonomy' => 'rn_family', 'terms' => $fams[0]->term_id ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_query'   => array( array( 'key' => '_rn_sold', 'compare' => 'NOT EXISTS' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		) : array();
		if ( count( $similar ) < 4 && $fams && ! is_wp_error( $fams ) && $fams[0]->parent ) {
			$similar = array_unique(
				array_merge(
					$similar,
					get_posts(
						array(
							'post_type'    => 'rn_listing',
							'post_status'  => 'publish',
							'numberposts'  => 4 - count( $similar ),
							'fields'       => 'ids',
							'post__not_in' => array_merge( array( $id ), $similar ),
							'tax_query'    => array( array( 'taxonomy' => 'rn_family', 'terms' => $fams[0]->parent, 'include_children' => true ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
							'meta_query'   => array( array( 'key' => '_rn_sold', 'compare' => 'NOT EXISTS' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
						)
					)
				)
			);
		}
		if ( $similar ) :
			?>
			<section class="rn-section rn-similar" aria-labelledby="rn-similar-h">
				<?php resonest_section_head( __( 'Similar instruments', 'resonest' ), '', get_term_link( $fams[0] ), sprintf( /* translators: %s: family */ __( 'All %s', 'resonest' ), strtolower( $fams[0]->name ) ), 'rn-similar-h' ); ?>
				<div class="rn-grid rn-grid--cards rn-grid--four">
					<?php foreach ( $similar as $sid ) { get_template_part( 'template-parts/listing-card', null, array( 'id' => $sid ) ); } ?>
				</div>
			</section>
		<?php endif; ?>
	</div>
	<?php
endwhile;

get_footer();
