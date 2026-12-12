<?php
/**
 * Single instrument: gallery, deal box (buy, offer, play-test, rent), details, seller and pro checks.
 *
 * @package Boomyard
 */

get_header();

if ( ! boomyard_core_active() ) {
	get_template_part( 'index' );
	return;
}

while ( have_posts() ) :
	the_post();
	$id       = get_the_ID();
	$l        = boomyard_listing( $id );
	$seller   = (int) get_the_author_meta( 'ID' );
	$uid      = get_current_user_id();
	$is_mine  = $uid && $uid === $seller;
	$reserved = ! $l['sold'] && get_post_meta( $id, '_by_reserved', true );
	$open     = ! $l['sold'] && ! $is_mine && 'publish' === get_post_status();
	$gallery  = boomyard_gallery_ids( $id );
	$specs    = boomyard_parse_specs( $l['specs'] );
	$conds    = boomyard_conditions();
	$cond     = $conds[ $l['condition'] ] ?? null;
	$tomorrow = wp_date( 'Y-m-d', time() + DAY_IN_SECONDS );
	$cur      = boomyard_setting( 'currency' );
	$fams     = get_the_terms( $id, 'by_category' );
	$brands   = get_the_terms( $id, 'by_make' );
	$saved    = $uid && in_array( $id, boomyard_saved_ids(), true );
	$sold_at  = (float) get_post_meta( $id, '_by_sold_price', true );

	$tabs = array();
	if ( $open && ! $reserved ) {
		$tabs['buy'] = __( 'Buy', 'boomyard' );
		if ( $l['offers'] ) {
			$tabs['offer'] = __( 'Make an offer', 'boomyard' );
		}
	}
	if ( $open && $l['playtest'] ) {
		$tabs['playtest'] = __( 'Play-test', 'boomyard' );
	}
	if ( $open && $l['rental'] && $l['rent_day'] > 0 ) {
		$tabs['rental'] = __( 'Rent-to-try', 'boomyard' );
	}
	$first = key( $tabs );

	$deal_hidden = static function ( $kind ) use ( $id ) {
		echo '<input type="hidden" name="action" value="boomyard_deal"><input type="hidden" name="kind" value="' . esc_attr( $kind ) . '"><input type="hidden" name="item" value="' . esc_attr( $id ) . '">';
		wp_nonce_field( 'boomyard_deal', 'by_nonce' );
	};
	$fulfil_choice = static function ( $kind ) use ( $l ) {
		if ( 'both' !== $l['fulfil'] ) {
			echo '<p class="by-help">' . ( 'ship' === $l['fulfil'] ? esc_html( $l['ship_cost'] > 0 ? sprintf( /* translators: %s: cost */ __( 'Shipped for %s, insured.', 'boomyard' ), boomyard_money( $l['ship_cost'] ) ) : __( 'Free insured shipping.', 'boomyard' ) ) : esc_html( sprintf( /* translators: %s: city */ __( 'Local pickup in %s only.', 'boomyard' ), $l['city'] ) ) ) . '</p>';
			return;
		}
		?>
		<fieldset class="by-segment">
			<legend class="screen-reader-text"><?php esc_html_e( 'Delivery', 'boomyard' ); ?></legend>
			<label><input type="radio" name="fulfil" value="ship" checked> <span><?php echo esc_html( $l['ship_cost'] > 0 ? sprintf( /* translators: %s: cost */ __( 'Ship it (+%s)', 'boomyard' ), boomyard_money( $l['ship_cost'] ) ) : __( 'Ship it (free)', 'boomyard' ) ); ?></span></label>
			<label><input type="radio" name="fulfil" value="pickup"> <span><?php /* translators: %s: city */ echo esc_html( sprintf( __( 'Pick up in %s', 'boomyard' ), strtok( $l['city'], ',' ) ) ); ?></span></label>
		</fieldset>
		<?php
	};
	?>
	<div class="by-wrap by-item">
		<?php boomyard_breadcrumbs(); ?>

		<div class="by-item__top">
			<div class="by-gallery" data-by-gallery>
				<div class="by-gallery__main">
					<?php
					if ( $gallery ) {
						echo wp_get_attachment_image( $gallery[0], 'by-large', false, array( 'data-by-gallery-main' => '', 'sizes' => '(max-width: 900px) 100vw, 720px', 'alt' => get_the_title() ) );
					} else {
						echo '<span class="by-card__noimg">' . boomyard_mark( 96 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
					}
					?>
					<?php echo boomyard_condition_tag( $l['condition'], true ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>
				<?php if ( count( $gallery ) > 1 ) : ?>
					<ul class="by-gallery__thumbs">
						<?php foreach ( $gallery as $i => $att ) : ?>
							<li><button type="button" data-by-gallery-src="<?php echo esc_url( wp_get_attachment_image_url( $att, 'by-large' ) ); ?>" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>"><?php echo wp_get_attachment_image( $att, 'thumbnail', false, array( 'alt' => '' ) ); ?><span class="screen-reader-text"><?php /* translators: %d: photo number */ echo esc_html( sprintf( __( 'Show photo %d', 'boomyard' ), $i + 1 ) ); ?></span></button></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<aside class="by-dealbox" aria-label="<?php esc_attr_e( 'Buy or try this instrument', 'boomyard' ); ?>">
				<h1 class="by-dealbox__title"><?php the_title(); ?></h1>
				<p class="by-dealbox__sub">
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

				<div class="by-dealbox__price">
					<?php if ( $l['sold'] ) : ?>
						<p class="by-bigprice by-bigprice--sold"><span class="by-bigprice__label"><?php esc_html_e( 'Sold for', 'boomyard' ); ?></span> <?php echo esc_html( boomyard_money( $sold_at ? $sold_at : $l['price'] ) ); ?></p>
					<?php else : ?>
						<p class="by-bigprice"><?php echo esc_html( boomyard_money( $l['price'] ) ); ?></p>
						<?php if ( $l['orig_price'] > $l['price'] ) : ?>
							<p class="by-dealbox__new"><?php /* translators: 1: new price, 2: saving */ echo esc_html( sprintf( __( '%1$s new. You save %2$s.', 'boomyard' ), boomyard_money( $l['orig_price'] ), boomyard_money( $l['orig_price'] - $l['price'] ) ) ); ?></p>
						<?php endif; ?>
					<?php endif; ?>
				</div>

				<?php if ( $cond ) : ?>
					<div class="by-dealbox__cond">
						<?php echo boomyard_condition_tag( $l['condition'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<p><?php echo esc_html( $cond['desc'] ); ?></p>
					</div>
				<?php endif; ?>

				<?php if ( $l['sold'] ) : ?>
					<div class="by-notice by-notice--info"><?php esc_html_e( 'This instrument has found its next home. Its sold price stays here as a guide.', 'boomyard' ); ?> <a href="<?php echo esc_url( $fams && ! is_wp_error( $fams ) ? get_term_link( $fams[0] ) : get_post_type_archive_link( 'by_listing' ) ); ?>"><?php esc_html_e( 'See similar instruments for sale', 'boomyard' ); ?></a></div>
				<?php elseif ( $is_mine ) : ?>
					<div class="by-notice by-notice--info"><?php esc_html_e( 'This is your listing.', 'boomyard' ); ?> <a href="<?php echo esc_url( boomyard_page_url( 'sell', array( 'listing' => $id ) ) ); ?>"><?php esc_html_e( 'Edit it', 'boomyard' ); ?></a> <?php esc_html_e( 'or', 'boomyard' ); ?> <a href="<?php echo esc_url( boomyard_dashboard_url( 'listings' ) ); ?>"><?php esc_html_e( 'manage your listings', 'boomyard' ); ?></a>.</div>
				<?php elseif ( 'publish' !== get_post_status() ) : ?>
					<div class="by-notice by-notice--info"><?php esc_html_e( 'This listing is waiting for a moderator and is not public yet.', 'boomyard' ); ?></div>
				<?php elseif ( $reserved ) : ?>
					<div class="by-notice by-notice--info"><?php esc_html_e( 'Reserved for another buyer while they pay. Save it and we will show it again if the sale falls through.', 'boomyard' ); ?></div>
				<?php endif; ?>

				<?php if ( $tabs ) : ?>
					<div class="by-dealtabs" data-by-tabs>
						<div class="by-dealtabs__list" role="tablist" aria-label="<?php esc_attr_e( 'Ways to get this instrument', 'boomyard' ); ?>">
							<?php foreach ( $tabs as $k => $label ) : ?>
								<button type="button" role="tab" id="by-dt-<?php echo esc_attr( $k ); ?>" aria-controls="by-dp-<?php echo esc_attr( $k ); ?>" aria-selected="<?php echo $k === $first ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?></button>
							<?php endforeach; ?>
						</div>

						<?php if ( isset( $tabs['buy'] ) ) : ?>
							<form id="by-dp-buy" role="tabpanel" aria-labelledby="by-dt-buy" class="by-form by-dealtabs__panel" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" <?php echo 'buy' === $first ? '' : 'hidden'; ?>>
								<?php $deal_hidden( 'buy' ); ?>
								<?php $fulfil_choice( 'buy' ); ?>
								<p class="by-field"><label for="by-buy-note"><?php esc_html_e( 'Message to the seller (optional)', 'boomyard' ); ?></label><textarea id="by-buy-note" name="note" rows="2" maxlength="1000"></textarea></p>
								<button type="submit" class="by-btn by-btn--primary by-btn--wide"><?php /* translators: %s: price */ echo esc_html( sprintf( __( 'Request to buy for %s', 'boomyard' ), boomyard_money( $l['price'] ) ) ); ?></button>
								<p class="by-help"><?php esc_html_e( 'The seller confirms it is still available, then you pay through Boomyard. Your money is held until you confirm it arrived as described.', 'boomyard' ); ?></p>
							</form>
						<?php endif; ?>

						<?php if ( isset( $tabs['offer'] ) ) : ?>
							<form id="by-dp-offer" role="tabpanel" aria-labelledby="by-dt-offer" class="by-form by-dealtabs__panel" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-by-offer data-price="<?php echo esc_attr( $l['price'] ); ?>" <?php echo 'offer' === $first ? '' : 'hidden'; ?>>
								<?php $deal_hidden( 'offer' ); ?>
								<p class="by-field"><label for="by-offer-amount"><?php esc_html_e( 'Your offer', 'boomyard' ); ?></label>
									<span class="by-input-money"><span><?php echo esc_html( $cur ); ?></span><input id="by-offer-amount" type="number" name="amount" min="<?php echo esc_attr( max( 1, (int) $l['min_offer'] ) ); ?>" max="<?php echo esc_attr( (int) $l['price'] - 1 ); ?>" step="1" required></span>
									<span class="by-help" data-by-offer-out data-below="<?php esc_attr_e( 'below the asking price', 'boomyard' ); ?>" aria-live="polite"></span></p>
								<?php $fulfil_choice( 'offer' ); ?>
								<p class="by-field"><label for="by-offer-note"><?php esc_html_e( 'Message (optional)', 'boomyard' ); ?></label><textarea id="by-offer-note" name="note" rows="2" maxlength="1000"></textarea></p>
								<button type="submit" class="by-btn by-btn--primary by-btn--wide"><?php esc_html_e( 'Send offer', 'boomyard' ); ?></button>
								<p class="by-help"><?php esc_html_e( 'The seller can accept, decline or counter. Offers expire after three days.', 'boomyard' ); ?></p>
							</form>
						<?php endif; ?>

						<?php if ( isset( $tabs['playtest'] ) ) : ?>
							<form id="by-dp-playtest" role="tabpanel" aria-labelledby="by-dt-playtest" class="by-form by-dealtabs__panel" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-by-playtest data-taken="<?php echo esc_attr( wp_json_encode( boomyard_taken_slots( $id ) ) ); ?>" <?php echo 'playtest' === $first ? '' : 'hidden'; ?>>
								<?php $deal_hidden( 'playtest' ); ?>
								<p class="by-help"><?php /* translators: %s: city */ echo esc_html( sprintf( __( 'Free. Meet the seller in %s, play it for half an hour, and decide afterwards.', 'boomyard' ), $l['city'] ) ); ?></p>
								<p class="by-field"><label for="by-pt-date"><?php esc_html_e( 'Day', 'boomyard' ); ?></label><input id="by-pt-date" type="date" name="date" min="<?php echo esc_attr( $tomorrow ); ?>" max="<?php echo esc_attr( wp_date( 'Y-m-d', time() + 45 * DAY_IN_SECONDS ) ); ?>" value="<?php echo esc_attr( $tomorrow ); ?>" required></p>
								<fieldset class="by-slots">
									<legend><?php esc_html_e( 'Time', 'boomyard' ); ?></legend>
									<?php foreach ( boomyard_slots() as $k => $label ) : ?>
										<label><input type="radio" name="slot" value="<?php echo esc_attr( $k ); ?>" required> <span><?php echo esc_html( $label ); ?></span></label>
									<?php endforeach; ?>
								</fieldset>
								<p class="by-field"><label for="by-pt-note"><?php esc_html_e( 'Anything the seller should set up?', 'boomyard' ); ?></label><textarea id="by-pt-note" name="note" rows="2" maxlength="1000" placeholder="<?php esc_attr_e( 'e.g. I will bring my own amp', 'boomyard' ); ?>"></textarea></p>
								<button type="submit" class="by-btn by-btn--primary by-btn--wide"><?php esc_html_e( 'Request play-test', 'boomyard' ); ?></button>
							</form>
						<?php endif; ?>

						<?php if ( isset( $tabs['rental'] ) ) : ?>
							<form id="by-dp-rental" role="tabpanel" aria-labelledby="by-dt-rental" class="by-form by-dealtabs__panel" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-by-rental data-rate="<?php echo esc_attr( $l['rent_day'] ); ?>" data-deposit="<?php echo esc_attr( $l['deposit'] ); ?>" data-booked="<?php echo esc_attr( wp_json_encode( boomyard_booked_ranges( $id ) ) ); ?>" <?php echo 'rental' === $first ? '' : 'hidden'; ?>>
								<?php $deal_hidden( 'rental' ); ?>
								<p class="by-help"><?php /* translators: 1: rate, 2: deposit */ echo esc_html( sprintf( __( '%1$s a day for up to 14 days, plus a %2$s refundable deposit. Pickup only.', 'boomyard' ), boomyard_money( $l['rent_day'] ), boomyard_money( $l['deposit'] ) ) ); ?></p>
								<div class="by-grid-2">
									<p class="by-field"><label for="by-rent-start"><?php esc_html_e( 'From', 'boomyard' ); ?></label><input id="by-rent-start" type="date" name="start" min="<?php echo esc_attr( $tomorrow ); ?>" required></p>
									<p class="by-field"><label for="by-rent-end"><?php esc_html_e( 'Until', 'boomyard' ); ?></label><input id="by-rent-end" type="date" name="end" min="<?php echo esc_attr( $tomorrow ); ?>" required></p>
								</div>
								<p class="by-rentout" data-by-rental-out aria-live="polite" data-clash="<?php esc_attr_e( 'Those days overlap another rental. Choose different days.', 'boomyard' ); ?>" data-long="<?php esc_attr_e( 'Rent-to-try lasts up to 14 days.', 'boomyard' ); ?>" data-deposit-label="<?php esc_attr_e( 'deposit', 'boomyard' ); ?>"></p>
								<p class="by-field"><label for="by-rent-note"><?php esc_html_e( 'Message (optional)', 'boomyard' ); ?></label><textarea id="by-rent-note" name="note" rows="2" maxlength="1000"></textarea></p>
								<button type="submit" class="by-btn by-btn--primary by-btn--wide"><?php esc_html_e( 'Request rental', 'boomyard' ); ?></button>
							</form>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<div class="by-dealbox__tools">
					<?php if ( ! $l['sold'] ) : ?>
						<button type="button" class="by-btn by-btn--ghost by-btn--small" data-by-save="<?php echo esc_attr( $id ); ?>" aria-pressed="<?php echo $saved ? 'true' : 'false'; ?>"><?php echo boomyard_icon( 'heart', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span data-by-save-label><?php echo $saved ? esc_html__( 'Saved', 'boomyard' ) : esc_html__( 'Save', 'boomyard' ); ?></span></button>
						<label class="by-btn by-btn--ghost by-btn--small by-compare-toggle"><input type="checkbox" data-by-compare="<?php echo esc_attr( $id ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>"> <?php esc_html_e( 'Compare', 'boomyard' ); ?></label>
					<?php endif; ?>
					<span class="by-muted by-dealbox__views"><?php /* translators: %s: views */ echo esc_html( sprintf( _n( '%s view', '%s views', (int) $l['views'], 'boomyard' ), number_format_i18n( (int) $l['views'] ) ) ); ?></span>
				</div>

				<ul class="by-assure">
					<li><?php echo boomyard_icon( 'shield', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php /* translators: %d: hours */ echo esc_html( sprintf( __( 'Payment held until you confirm it arrived as described, with %d hours to check it.', 'boomyard' ), (int) boomyard_setting( 'inspection_hours' ) ) ); ?></span></li>
					<?php if ( $l['inspected'] ) : ?>
						<li><?php echo boomyard_icon( 'wrench', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php esc_html_e( 'Checked by a Boomyard pro before listing.', 'boomyard' ); ?></span></li>
					<?php endif; ?>
					<li><?php echo boomyard_icon( 'chat', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php esc_html_e( 'Ask the seller anything below. Contact details stay private until you agree a deal.', 'boomyard' ); ?></span></li>
				</ul>
			</aside>
		</div>

		<div class="by-item__body">
			<div class="by-item__main">
				<section class="by-item__section" aria-labelledby="by-about-h">
					<h2 id="by-about-h"><?php esc_html_e( 'From the seller', 'boomyard' ); ?></h2>
					<div class="by-prose"><?php the_content(); ?></div>
				</section>

				<?php if ( $specs || $l['year'] || $l['maker'] ) : ?>
					<section class="by-item__section" aria-labelledby="by-specs-h">
						<h2 id="by-specs-h"><?php esc_html_e( 'Specs', 'boomyard' ); ?></h2>
						<dl class="by-specs">
							<?php if ( $brands && ! is_wp_error( $brands ) ) : ?><div><dt><?php esc_html_e( 'Maker', 'boomyard' ); ?></dt><dd><?php echo esc_html( $brands[0]->name ); ?></dd></div><?php endif; ?>
							<?php if ( $l['model'] ) : ?><div><dt><?php esc_html_e( 'Model', 'boomyard' ); ?></dt><dd><?php echo esc_html( $l['model'] ); ?></dd></div><?php endif; ?>
							<?php if ( $l['year'] ) : ?><div><dt><?php esc_html_e( 'Year', 'boomyard' ); ?></dt><dd><?php echo esc_html( $l['year'] ); ?></dd></div><?php endif; ?>
							<?php if ( $fams && ! is_wp_error( $fams ) ) : ?><div><dt><?php esc_html_e( 'Type', 'boomyard' ); ?></dt><dd><a href="<?php echo esc_url( get_term_link( $fams[0] ) ); ?>"><?php echo esc_html( $fams[0]->name ); ?></a></dd></div><?php endif; ?>
							<?php foreach ( $specs as $row ) : ?>
								<div><dt><?php echo esc_html( $row[0] ); ?></dt><dd><?php echo esc_html( $row[1] ); ?></dd></div>
							<?php endforeach; ?>
							<div><dt><?php esc_html_e( 'Delivery', 'boomyard' ); ?></dt><dd><?php echo esc_html( boomyard_fulfilment_options()[ $l['fulfil'] ] ?? '' ); ?></dd></div>
						</dl>
					</section>
				<?php endif; ?>

				<section class="by-item__section by-flawbox" aria-labelledby="by-flaws-h">
					<h2 id="by-flaws-h"><?php esc_html_e( 'Known issues and repairs', 'boomyard' ); ?></h2>
					<?php if ( $l['flaws'] ) : ?>
						<div class="by-prose"><?php echo wpautop( esc_html( $l['flaws'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
					<?php else : ?>
						<p><?php esc_html_e( 'The seller lists no known issues or repairs.', 'boomyard' ); ?></p>
					<?php endif; ?>
					<p class="by-help"><?php esc_html_e( 'Sellers must list every issue they know about. If you find one that was not described, report a problem before you confirm the delivery.', 'boomyard' ); ?></p>
				</section>

				<?php
				// Pros who can check this instrument for you.
				$checks = get_posts(
					array(
						'post_type'   => 'by_service',
						'post_status' => 'publish',
						'numberposts' => 2,
						'fields'      => 'ids',
						'tax_query'   => array( array( 'taxonomy' => 'by_skill', 'field' => 'slug', 'terms' => array( 'inspections', 'piano-tuning', 'wind-repair', 'setups-repairs' ) ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
						'meta_query'  => array( array( 'key' => '_by_area', 'value' => strtok( $l['city'], ',' ), 'compare' => 'LIKE' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
					)
				);
				if ( ! $l['sold'] && $checks ) :
					?>
					<section class="by-item__section by-procheck" aria-labelledby="by-procheck-h">
						<h2 id="by-procheck-h"><?php esc_html_e( 'Have a pro check it first', 'boomyard' ); ?></h2>
						<p><?php /* translators: %s: city */ echo esc_html( sprintf( __( 'These pros work near %s and can join your play-test or look it over on video.', 'boomyard' ), $l['city'] ) ); ?></p>
						<ul class="by-procheck__list">
							<?php foreach ( $checks as $sid ) : ?>
								<li>
									<a href="<?php echo esc_url( get_permalink( $sid ) ); ?>"><?php echo esc_html( get_the_title( $sid ) ); ?></a>
									<span><?php echo esc_html( boomyard_member_name( (int) get_post_field( 'post_author', $sid ) ) ); ?>, <?php /* translators: %s: price */ echo esc_html( sprintf( __( 'from %s', 'boomyard' ), boomyard_money( boomyard_service_from( $sid ) ) ) ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endif; ?>
			</div>

			<div class="by-item__side">
				<?php get_template_part( 'template-parts/member-card', null, array( 'user' => $seller, 'label' => __( 'Seller', 'boomyard' ) ) ); ?>
				<?php if ( ! $is_mine && ! $l['sold'] ) : ?>
					<div class="by-askbox">
						<h2><?php /* translators: %s: seller */ echo esc_html( sprintf( __( 'Ask %s a question', 'boomyard' ), strtok( boomyard_member_name( $seller ), ' ' ) ) ); ?></h2>
						<?php boomyard_message_form( $seller, $id, __( 'e.g. Has the neck ever been reset? Can you send a video?', 'boomyard' ), true ); ?>
					</div>
				<?php endif; ?>
				<?php
				$latest = boomyard_get_reviews( array( 'reviewee' => $seller, 'per_page' => 2 ) );
				if ( ! empty( $latest['rows'] ) ) :
					?>
					<div class="by-item__reviews">
						<h2><?php esc_html_e( 'Recent reviews', 'boomyard' ); ?></h2>
						<?php foreach ( $latest['rows'] as $r ) { boomyard_render_review( $r ); } ?>
						<p><a href="<?php echo esc_url( boomyard_member_url( $seller ) . '#reviews' ); ?>"><?php esc_html_e( 'All reviews', 'boomyard' ); ?></a></p>
					</div>
				<?php endif; ?>
				<?php boomyard_report_form( 'listing', $id ); ?>
			</div>
		</div>

		<?php
		$similar = $fams && ! is_wp_error( $fams ) ? get_posts(
			array(
				'post_type'    => 'by_listing',
				'post_status'  => 'publish',
				'numberposts'  => 4,
				'fields'       => 'ids',
				'post__not_in' => array( $id ),
				'tax_query'    => array( array( 'taxonomy' => 'by_category', 'terms' => $fams[0]->term_id ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_query'   => array( array( 'key' => '_by_sold', 'compare' => 'NOT EXISTS' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		) : array();
		if ( count( $similar ) < 4 && $fams && ! is_wp_error( $fams ) && $fams[0]->parent ) {
			$similar = array_unique(
				array_merge(
					$similar,
					get_posts(
						array(
							'post_type'    => 'by_listing',
							'post_status'  => 'publish',
							'numberposts'  => 4 - count( $similar ),
							'fields'       => 'ids',
							'post__not_in' => array_merge( array( $id ), $similar ),
							'tax_query'    => array( array( 'taxonomy' => 'by_category', 'terms' => $fams[0]->parent, 'include_children' => true ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
							'meta_query'   => array( array( 'key' => '_by_sold', 'compare' => 'NOT EXISTS' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
						)
					)
				)
			);
		}
		if ( $similar ) :
			?>
			<section class="by-section by-similar" aria-labelledby="by-similar-h">
				<?php boomyard_section_head( __( 'Similar instruments', 'boomyard' ), '', get_term_link( $fams[0] ), sprintf( /* translators: %s: family */ __( 'All %s', 'boomyard' ), strtolower( $fams[0]->name ) ), 'by-similar-h' ); ?>
				<div class="by-grid by-grid--cards by-grid--four">
					<?php foreach ( $similar as $sid ) { get_template_part( 'template-parts/listing-card', null, array( 'id' => $sid ) ); } ?>
				</div>
			</section>
		<?php endif; ?>
	</div>
	<?php
endwhile;

get_footer();
