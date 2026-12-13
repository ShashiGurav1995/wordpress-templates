<?php
/**
 * Single parking space.
 *
 * @package Spotwren
 */

get_header();
the_post();
$id      = get_the_ID();
$d       = spw_space_data( $id );
$rates   = $d['rates'];
$host    = get_userdata( $d['host'] );
$hr      = spw_host_rating( $d['host'] );
$gallery = spw_gallery( $id );
$policy  = spw_policies()[ get_post_meta( $id, '_spw_cancel', true ) ] ?? spw_policies()['flexible'];
$feats   = wp_get_post_terms( $id, 'spw_feature', array( 'fields' => 'slugs' ) );
$reviews = spw_reviews( array( 'space_id' => $id, 'limit' => 30 ) );
$dist    = array( 5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0 );
foreach ( $reviews as $r ) {
	$dist[ (int) $r->rating ]++;
}
$mine    = is_user_logged_in() && get_current_user_id() === $d['host'];
$tz      = wp_timezone();
$now     = new DateTimeImmutable( 'now', $tz );
$slot    = $now->setTime( (int) $now->format( 'H' ), (int) $now->format( 'i' ) >= 30 ? 60 : 30 );
$search  = spotwren_filters();
$first   = isset( $rates[ $search['mode'] ] ) ? $search['mode'] : array_key_first( $rates );
if ( $search['date'] >= $now->format( 'Y-m-d' ) && $search['date'] <= $now->modify( '+' . (int) spw_setting( 'book_ahead' ) . ' days' )->format( 'Y-m-d' ) ) {
	$candidate = DateTimeImmutable::createFromFormat( '!Y-m-d', $search['date'], $tz );
	if ( $candidate && $candidate->format( 'Y-m-d' ) === $search['date'] && $candidate > $now ) {
		$slot = $candidate->setTime( 9, 0 );
	}
}
$resp    = array( 'hour' => __( 'Usually replies within an hour', 'spotwren' ), 'few' => __( 'Usually replies within a few hours', 'spotwren' ), 'day' => __( 'Usually replies within a day', 'spotwren' ) );
$area    = spw_space_area( $id );
?>
<div class="wrap">
	<header class="space-head">
		<?php spotwren_breadcrumbs(); ?>
		<h1 data-reveal><?php the_title(); ?></h1>
		<div class="space-head__meta" data-reveal>
			<?php if ( $d['reviews'] ) : ?><span class="rating"><?php echo spotwren_icon( 'star' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( number_format_i18n( $d['rating'], 2 ) ); ?> <small><a href="#reviews">(<?php /* translators: %d: count */ printf( esc_html( _n( '%d review', '%d reviews', $d['reviews'], 'spotwren' ) ), (int) $d['reviews'] ); ?>)</a></small></span><?php endif; ?>
			<span><?php echo spotwren_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $d['cross'] ); ?>, <?php if ( $area ) : ?><a href="<?php echo esc_url( get_term_link( $area ) ); ?>"><?php echo esc_html( $area->name ); ?></a><?php endif; ?></span>
			<?php if ( $d['instant'] ) : ?><span class="badge badge--instant"><?php echo spotwren_icon( 'bolt' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Instant book', 'spotwren' ); ?></span><?php endif; ?>
			<?php if ( spw_is_top_host( $d['host'] ) ) : ?><span class="badge badge--top"><?php esc_html_e( 'Top host', 'spotwren' ); ?></span><?php endif; ?>
			<div class="space-head__actions">
				<button type="button" class="save" data-save="<?php echo (int) $id; ?>" aria-pressed="false"><?php echo spotwren_icon( 'heart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="spw-save__label"><?php esc_html_e( 'Save', 'spotwren' ); ?></span></button>
				<button type="button" class="cmp-toggle" style="height:40px;border-radius:999px;padding:0 14px" data-compare="<?php echo (int) $id; ?>" aria-pressed="false"><?php esc_html_e( 'Compare', 'spotwren' ); ?></button>
			</div>
		</div>
	</header>

	<div class="gallery <?php echo count( $gallery ) > 2 ? 'gallery--multi' : ''; ?>" data-reveal>
		<?php
		foreach ( array_slice( $gallery, 0, 3 ) as $i => $att ) {
			echo wp_get_attachment_image( $att, 0 === $i ? 'spw-wide' : 'spw-card', false, array( 'loading' => 0 === $i ? 'eager' : 'lazy', 'fetchpriority' => 0 === $i ? 'high' : 'auto', 'data-kenburns' => 0 === $i ? '1' : '' ) );
		}
		if ( $gallery ) {
			echo spotwren_credit( $gallery[0] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		?>
	</div>

	<div class="space-layout">
		<div>
			<section class="block">
				<div class="facts" data-stagger>
					<div class="fact" data-reveal><span><?php esc_html_e( 'Type', 'spotwren' ); ?></span><strong><?php echo esc_html( $d['type'] ); ?></strong></div>
					<div class="fact" data-reveal><span><?php esc_html_e( 'Fits up to', 'spotwren' ); ?></span><strong><?php echo esc_html( $d['vehicle'] ); ?></strong></div>
					<div class="fact" data-reveal><span><?php esc_html_e( 'Bays', 'spotwren' ); ?></span><strong><?php echo (int) $d['capacity']; ?></strong></div>
					<div class="fact" data-reveal><span><?php esc_html_e( 'Access', 'spotwren' ); ?></span><strong><?php echo esc_html( $d['access'] ? $d['access'] : '24/7' ); ?></strong></div>
					<div class="fact" data-reveal><span><?php esc_html_e( 'Cancellation', 'spotwren' ); ?></span><strong><?php echo esc_html( $policy['label'] ); ?></strong></div>
					<div class="fact" data-reveal><span><?php esc_html_e( 'Completed stays', 'spotwren' ); ?></span><strong><?php echo (int) spw_completed_count( $id ); ?></strong></div>
				</div>
			</section>

			<section class="block entry">
				<h2><?php esc_html_e( 'About this space', 'spotwren' ); ?></h2>
				<?php echo wp_kses_post( wpautop( get_the_content() ) ); ?>
			</section>

			<section class="block">
				<h2><?php esc_html_e( 'Features', 'spotwren' ); ?></h2>
				<ul class="amenities">
					<?php foreach ( spw_features() as $k => $l ) : ?>
						<?php $on = in_array( $k, $feats, true ); ?>
						<?php if ( $on || in_array( $k, array( 'covered', 'ev-charger', '24-7', 'gated' ), true ) ) : ?>
							<li class="<?php echo $on ? '' : 'off'; ?>"><?php echo spotwren_icon( $k ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $l ); ?><?php echo $on ? '' : '<span class="screen-reader-text"> ' . esc_html__( '(not available)', 'spotwren' ) . '</span>'; ?></li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
			</section>

			<section class="block">
				<h2><?php esc_html_e( 'Location', 'spotwren' ); ?></h2>
				<p class="muted"><?php /* translators: %s: cross streets */ printf( esc_html__( 'Near %s. The exact address and access instructions are shared when your booking is confirmed.', 'spotwren' ), esc_html( $d['cross'] ) ); ?></p>
				<div style="max-width:360px"><?php spotwren_map( array( $id ), array( 'here' => $id, 'label' => __( 'Approximate location', 'spotwren' ) ) ); ?></div>
			</section>

			<section class="block">
				<h2><?php esc_html_e( 'Your host', 'spotwren' ); ?></h2>
				<div class="host-card" data-reveal>
					<?php echo get_avatar( $d['host'], 72 ); ?>
					<div>
						<h3><a href="<?php echo esc_url( get_author_posts_url( $d['host'] ) ); ?>"><?php echo esc_html( $host ? $host->display_name : '' ); ?></a></h3>
						<div class="badges">
							<?php if ( spw_is_verified( $d['host'] ) ) : ?><span class="badge badge--verified"><?php esc_html_e( 'Verified host', 'spotwren' ); ?></span><?php endif; ?>
							<?php if ( spw_is_top_host( $d['host'] ) ) : ?><span class="badge badge--top"><?php esc_html_e( 'Top host', 'spotwren' ); ?></span><?php endif; ?>
						</div>
						<p style="margin:0" class="muted"><?php echo esc_html( wp_trim_words( $host ? $host->description : '', 30, '…' ) ); ?></p>
					</div>
					<div class="host-card__stats">
						<?php if ( $hr['count'] ) : ?><span><?php echo spotwren_icon( 'star' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( number_format_i18n( $hr['avg'], 2 ) . ' · ' . sprintf( /* translators: %d: count */ _n( '%d review', '%d reviews', $hr['count'], 'spotwren' ), $hr['count'] ) ); ?></span><?php endif; ?>
						<span><?php echo esc_html( $resp[ get_user_meta( $d['host'], 'spw_response', true ) ] ?? $resp['day'] ); ?></span>
						<span><?php /* translators: %s: date */ printf( esc_html__( 'Hosting since %s', 'spotwren' ), esc_html( wp_date( 'F Y', strtotime( $host ? $host->user_registered : 'now' ) ) ) ); ?></span>
					</div>
				</div>
				<?php if ( ! $mine ) : ?>
					<form class="enquire spw-enquire" data-space="<?php echo (int) $id; ?>" data-sent="<?php esc_attr_e( 'Message sent. Open the conversation →', 'spotwren' ); ?>">
						<label for="enq"><strong><?php esc_html_e( 'Ask the host', 'spotwren' ); ?></strong></label>
						<textarea id="enq" name="body" rows="3" maxlength="2000" required placeholder="<?php esc_attr_e( 'e.g. Will a Ford Transit fit under the door? Is the bay free during the Cubs game on Saturday?', 'spotwren' ); ?>"></textarea>
						<div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap"><button class="btn btn--dark btn--sm"><?php echo spotwren_icon( 'chat' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Send message', 'spotwren' ); ?></button><span data-status role="status"></span></div>
					</form>
				<?php endif; ?>
			</section>

			<section class="block" id="reviews">
				<h2><?php esc_html_e( 'Reviews', 'spotwren' ); ?></h2>
				<?php if ( $reviews ) : ?>
					<div class="rating-sum" data-reveal>
						<div><div class="rating-sum__big"><?php echo esc_html( number_format_i18n( $d['rating'], 1 ) ); ?></div><?php echo spw_stars( $d['rating'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><p class="muted"><?php /* translators: %d: count */ printf( esc_html( _n( '%d verified review', '%d verified reviews', count( $reviews ), 'spotwren' ) ), count( $reviews ) ); ?></p></div>
						<div class="bars" data-bars>
							<?php foreach ( $dist as $star => $n ) : ?>
								<div><span><?php echo (int) $star; ?>★</span><i><b style="width:<?php echo esc_attr( round( $n / max( 1, count( $reviews ) ) * 100 ) ); ?>%"></b></i><span><?php echo (int) $n; ?></span></div>
							<?php endforeach; ?>
						</div>
					</div>
					<?php
					foreach ( $reviews as $r ) {
						echo spw_review_html( $r ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				<?php else : ?>
					<p class="muted"><?php esc_html_e( 'No reviews yet. Reviews come only from drivers who completed a booking here.', 'spotwren' ); ?></p>
				<?php endif; ?>
				<p><button type="button" class="spw-link spw-report-btn" data-report="space" data-id="<?php echo (int) $id; ?>"><?php esc_html_e( 'Report this listing', 'spotwren' ); ?></button></p>
			</section>
		</div>

		<aside class="book-wrap" id="book">
			<?php if ( $mine ) : ?>
				<div class="spw-book">
					<h3><?php esc_html_e( 'This is your space', 'spotwren' ); ?></h3>
					<p class="muted"><?php esc_html_e( 'Drivers see the booking panel here. Manage availability, prices and requests from your account.', 'spotwren' ); ?></p>
					<a class="btn btn--primary btn--block" href="<?php echo esc_url( spw_page_url( 'account', array( 'tab' => 'space', 'id' => $id ) ) ); ?>"><?php esc_html_e( 'Edit space', 'spotwren' ); ?></a>
				</div>
			<?php elseif ( $rates ) : ?>
				<form class="spw-book" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
					data-space="<?php echo (int) $id; ?>"
					data-max-hours="<?php echo (int) spw_setting( 'max_hours' ); ?>" data-max-days="<?php echo (int) spw_setting( 'max_days' ); ?>" data-max-months="<?php echo (int) spw_setting( 'max_months' ); ?>"
					data-left-one="<?php esc_attr_e( 'Available for these times', 'spotwren' ); ?>" data-left-many="<?php esc_attr_e( '%d bays free for these times', 'spotwren' ); ?>" data-full="<?php esc_attr_e( 'Fully booked for these times. Try another start.', 'spotwren' ); ?>">
					<input type="hidden" name="action" value="spw_book">
					<input type="hidden" name="space_id" value="<?php echo (int) $id; ?>">
					<?php wp_nonce_field( 'spw_book' ); ?>
					<div data-step="1" class="is-active">
						<div class="spw-book__price"><span class="price"><?php echo esc_html( spw_money( $rates[ $first ] ) ); ?></span><span class="muted">/ <?php echo esc_html( spw_modes()[ $first ]['unit'] ); ?></span></div>
						<div class="modes" role="radiogroup" aria-label="<?php esc_attr_e( 'Booking type', 'spotwren' ); ?>">
							<?php foreach ( spw_modes() as $k => $m ) : ?>
								<?php if ( isset( $rates[ $k ] ) ) : ?>
									<label><input type="radio" name="mode" data-price="<?php echo esc_attr( spw_money( $rates[ $k ] ) ); ?>" data-unit="<?php echo esc_attr( $m['unit'] ); ?>" value="<?php echo esc_attr( $k ); ?>" <?php checked( $k, $first ); ?>><span><?php echo esc_html( $m['label'] ); ?><small><?php echo esc_html( spw_money( $rates[ $k ] ) ); ?></small></span></label>
								<?php endif; ?>
							<?php endforeach; ?>
						</div>
						<div class="row">
							<label class="fld"><span><?php esc_html_e( 'Start date', 'spotwren' ); ?></span><input type="date" name="date" required min="<?php echo esc_attr( $now->format( 'Y-m-d' ) ); ?>" max="<?php echo esc_attr( $now->modify( '+' . (int) spw_setting( 'book_ahead' ) . ' days' )->format( 'Y-m-d' ) ); ?>" value="<?php echo esc_attr( $slot->format( 'Y-m-d' ) ); ?>"></label>
							<label class="fld"><span><?php esc_html_e( 'Length', 'spotwren' ); ?></span><select name="units"></select></label>
						</div>
						<label class="fld" data-time-row><span><?php esc_html_e( 'Arrive at', 'spotwren' ); ?></span>
							<select name="time">
								<?php for ( $m = 0; $m < 1440; $m += 30 ) : ?>
									<?php $t = sprintf( '%02d:%02d', intdiv( $m, 60 ), $m % 60 ); ?>
									<option value="<?php echo esc_attr( $t ); ?>" <?php selected( $slot->format( 'H:i' ), $t ); ?>><?php echo esc_html( wp_date( 'g:i a', strtotime( '2000-01-01 ' . $t . ' UTC' ), new DateTimeZone( 'UTC' ) ) ); ?></option>
								<?php endfor; ?>
							</select>
						</label>
						<p class="muted" style="font-size:.84rem;margin:0 0 6px" data-mode-note="daily" hidden><?php esc_html_e( 'Daily bookings run midnight to midnight.', 'spotwren' ); ?></p>
						<p class="muted" style="font-size:.84rem;margin:0 0 6px" data-mode-note="monthly" hidden><?php esc_html_e( 'Monthly bookings start at midnight on the chosen date.', 'spotwren' ); ?></p>
						<div class="quote-box" aria-live="polite">
							<div><span data-q="line">—</span><span data-q="subtotal">—</span></div>
							<div><span><?php esc_html_e( 'Service fee', 'spotwren' ); ?></span><span data-q="fee">—</span></div>
							<div class="total"><span><?php esc_html_e( 'Total', 'spotwren' ); ?></span><span data-q="total">—</span></div>
						</div>
						<p class="spw-avail" role="status" data-q="avail"></p>
						<span data-q="label" hidden></span>
						<button type="button" class="btn btn--primary btn--block" data-next disabled><?php echo $d['instant'] ? esc_html__( 'Reserve', 'spotwren' ) : esc_html__( 'Request to book', 'spotwren' ); ?></button>
						<p class="spw-book__fine"><?php echo $d['instant'] ? esc_html__( 'Confirmed instantly. You will not be charged yet.', 'spotwren' ) : esc_html__( 'The host has until your start time to accept.', 'spotwren' ); ?> <?php echo esc_html( $policy['text'] ); ?></p>
					</div>
					<div data-step="2">
						<button type="button" class="back-link" data-back>← <?php esc_html_e( 'Change times', 'spotwren' ); ?></button>
						<h3><?php esc_html_e( 'Check out', 'spotwren' ); ?></h3>
						<div class="summary"><strong data-q="summary"></strong><span class="muted"><?php esc_html_e( 'Total', 'spotwren' ); ?> <b data-q="total2"></b></span></div>
						<div class="row">
							<label class="fld"><span><?php esc_html_e( 'Vehicle', 'spotwren' ); ?></span><input name="vehicle" required maxlength="80" placeholder="<?php esc_attr_e( 'Make and model', 'spotwren' ); ?>" autocomplete="off"></label>
							<label class="fld"><span><?php esc_html_e( 'Plate', 'spotwren' ); ?></span><input name="plate" required maxlength="20" placeholder="<?php esc_attr_e( 'e.g. AB 12345', 'spotwren' ); ?>" autocomplete="off" style="text-transform:uppercase"></label>
						</div>
						<label class="fld"><span><?php esc_html_e( 'Note to host', 'spotwren' ); ?> <small>(<?php esc_html_e( 'optional', 'spotwren' ); ?>)</small></span><textarea name="note" rows="2" maxlength="600"></textarea></label>
						<label class="spw-check"><input type="checkbox" name="agree" value="1" required> <span><?php /* translators: %s: link */ printf( esc_html__( 'I will park only in the booked bay and times, and I accept the %s and the cancellation policy.', 'spotwren' ), '<a href="' . esc_url( spw_page_url( 'terms' ) ) . '" target="_blank">' . esc_html__( 'marketplace rules', 'spotwren' ) . '</a>' ); ?></span></label>
						<button type="submit" class="btn btn--primary btn--block"><?php echo $d['instant'] ? esc_html__( 'Confirm booking', 'spotwren' ) : esc_html__( 'Send request', 'spotwren' ); ?></button>
						<p class="spw-book__fine"><?php esc_html_e( 'Payment is arranged as set by the operator. No card is taken on this page.', 'spotwren' ); ?></p>
					</div>
				</form>
			<?php endif; ?>
		</aside>
	</div>
</div>

<?php if ( $rates && ! $mine ) : ?>
	<div class="book-bar" data-book-bar>
		<div><span class="price"><?php echo esc_html( spw_money( $rates[ $first ] ) ); ?></span> <span class="muted">/ <?php echo esc_html( spw_modes()[ $first ]['unit'] ); ?></span></div>
		<a class="btn btn--primary" href="#book"><?php echo $d['instant'] ? esc_html__( 'Reserve', 'spotwren' ) : esc_html__( 'Request', 'spotwren' ); ?></a>
	</div>
<?php endif; ?>

<?php
$similar = $area ? get_posts( array( 'post_type' => 'spw_space', 'numberposts' => 3, 'fields' => 'ids', 'post__not_in' => array( $id ), 'tax_query' => array( array( 'taxonomy' => 'spw_area', 'terms' => $area->term_id ) ) ) ) : array(); // phpcs:ignore WordPress.DB.SlowDBQuery
if ( count( $similar ) < 3 ) {
	$similar = array_merge( $similar, get_posts( array( 'post_type' => 'spw_space', 'numberposts' => 3 - count( $similar ), 'fields' => 'ids', 'post__not_in' => array_merge( array( $id ), $similar ), 'orderby' => 'rand' ) ) );
}
if ( $similar ) :
	?>
	<section class="section">
		<div class="wrap">
			<h2 data-reveal><?php echo $area ? esc_html( sprintf( /* translators: %s: area */ __( 'More parking in %s', 'spotwren' ), $area->name ) ) : esc_html__( 'More spaces', 'spotwren' ); ?></h2>
			<div class="grid grid--3" data-stagger style="margin-top:24px"><?php foreach ( $similar as $sid ) { spotwren_space_card( $sid ); } ?></div>
		</div>
	</section>
<?php endif; ?>
<?php
get_footer();
