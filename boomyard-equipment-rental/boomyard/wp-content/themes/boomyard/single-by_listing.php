<?php
/**
 * Equipment gallery, hire options, owner details and related machines.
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
	$gallery  = boomyard_gallery_ids( $id );
	$specs    = boomyard_parse_specs( $l['specs'] );
	$fams     = get_the_terms( $id, 'by_category' );
	$brands   = get_the_terms( $id, 'by_make' );
	$saved    = $uid && in_array( $id, boomyard_saved_ids(), true );
	$rates = boomyard_rates( $l );
	$rates += array(
		'delivery'       => $l['delivery_fee'],
		'fulfil'         => $l['fulfil'],
		'operator_day'   => $l['operator_day'],
		'deposit'        => $l['deposit'],
		'min_days'       => $l['min_days'],
		'max_days'       => (int) boomyard_setting( 'max_days' ),
		'protection_pct' => (float) boomyard_setting( 'protection_pct' ),
	);
	$tomorrow = current_datetime()->modify( '+1 day' )->format( 'Y-m-d' );
	$actions = array( 'rental' => $l['instant'] ? __( 'Book now', 'boomyard' ) : __( 'Request rental', 'boomyard' ) );
	if ( $l['quotes'] ) {
		$actions['quote'] = __( 'Request a long-term quote', 'boomyard' );
	}
	if ( $l['viewing'] ) {
		$actions['viewing'] = __( 'Yard inspection', 'boomyard' );
	}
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

			<aside class="by-dealbox" aria-label="<?php esc_attr_e( 'Rent this machine', 'boomyard' ); ?>">
				<h1 class="by-dealbox__title"><?php the_title(); ?></h1>
				<p class="by-dealbox__sub"><?php echo esc_html( $l['city'] ); ?> · <?php echo esc_html( boomyard_condition_label( $l['condition'] ) ); ?></p>
				<p class="by-bigprice"><?php echo esc_html( boomyard_money( $rates['day'] ) ); ?> / day</p>
				<p><?php echo esc_html( boomyard_money( $rates['week'] ) ); ?> / week · <?php echo esc_html( boomyard_money( $rates['month'] ) ); ?> / 28 days</p>
				<?php if ( $is_mine ) : ?>
					<a class="by-btn" href="<?php echo esc_url( boomyard_page_url( 'sell', array( 'listing' => $id ) ) ); ?>">Edit equipment</a>
				<?php elseif ( $l['paused'] ) : ?>
					<p>Bookings are paused for this machine.</p>
				<?php else : ?>
					<?php foreach ( $actions as $kind => $label ) : ?>
						<details class="by-booking" name="booking" <?php echo 'rental' === $kind ? 'open' : ''; ?>>
							<summary><?php echo esc_html( $label ); ?></summary>
							<form class="by-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
								data-by-<?php echo esc_attr( $kind ); ?>
								<?php if ( 'viewing' === $kind ) : ?>
									data-taken="<?php echo esc_attr( wp_json_encode( boomyard_taken_slots( $id ) ) ); ?>"
								<?php else : ?>
									data-rates="<?php echo esc_attr( wp_json_encode( $rates ) ); ?>"
									data-booked="<?php echo esc_attr( wp_json_encode( boomyard_booked_ranges( $id ) ) ); ?>"
								<?php endif; ?>>
								<input type="hidden" name="action" value="boomyard_deal">
								<input type="hidden" name="kind" value="<?php echo esc_attr( $kind ); ?>">
								<input type="hidden" name="item" value="<?php echo esc_attr( $id ); ?>">
								<input type="hidden" name="by_nonce" value="<?php echo esc_attr( wp_create_nonce( 'boomyard_deal' ) ); ?>">
								<?php if ( 'viewing' === $kind ) : ?>
									<label class="by-field">Inspection date<input type="date" name="date" min="<?php echo esc_attr( $tomorrow ); ?>" max="<?php echo esc_attr( current_datetime()->modify( '+45 days' )->format( 'Y-m-d' ) ); ?>" required></label>
									<fieldset><legend>Yard time</legend>
										<?php foreach ( boomyard_slots() as $time => $caption ) : ?>
											<label class="by-check"><input type="radio" name="slot" value="<?php echo esc_attr( $time ); ?>" required> <?php echo esc_html( $caption ); ?></label>
										<?php endforeach; ?>
									</fieldset>
								<?php else : ?>
									<label class="by-field">First day<input type="date" name="start" min="<?php echo esc_attr( $tomorrow ); ?>" max="<?php echo esc_attr( current_datetime()->modify( '+180 days' )->format( 'Y-m-d' ) ); ?>" required></label>
									<?php if ( 'quote' === $kind ) : ?>
										<label class="by-field">Weeks<input type="number" name="weeks" min="4" max="52" value="4" required></label>
										<label class="by-field">Proposed equipment price<input type="number" name="amount" min="0.01" step="0.01" required></label>
									<?php else : ?>
										<label class="by-field">Last day<input type="date" name="end" min="<?php echo esc_attr( $tomorrow ); ?>" required></label>
									<?php endif; ?>
									<?php if ( 'delivery' !== $l['fulfil'] ) : ?>
										<label class="by-check"><input type="radio" name="fulfil" value="pickup" checked> Yard pickup</label>
									<?php endif; ?>
									<?php if ( 'pickup' !== $l['fulfil'] ) : ?>
										<label class="by-check"><input type="radio" name="fulfil" value="delivery" <?php checked( 'delivery', $l['fulfil'] ); ?>> Site delivery · <?php echo esc_html( boomyard_money( $l['delivery_fee'] ) ); ?></label>
										<label class="by-field">Delivery town or postcode<input name="site" maxlength="120"></label>
									<?php endif; ?>
									<?php if ( $l['operator'] ) : ?>
										<label class="by-check"><input type="checkbox" name="operator" value="1"> Operator · <?php echo esc_html( boomyard_money( $l['operator_day'] ) ); ?> per day</label>
									<?php endif; ?>
									<label class="by-check"><input type="radio" name="protection" value="standard" checked> Damage protection (<?php echo esc_html( $rates['protection_pct'] ); ?>%)</label>
									<label class="by-check"><input type="radio" name="protection" value="own"> I have my own insurance</label>
									<p role="alert" data-by-rental-msg hidden></p>
									<dl class="by-estimate" aria-live="polite">
										<?php foreach ( array( 'days' => 'Duration', 'list' => 'Listed rate', 'rate' => 'Equipment', 'operator' => 'Operator', 'delivery' => 'Delivery', 'protection' => 'Protection', 'deposit' => 'Refundable deposit', 'total' => 'Total' ) as $key => $caption ) :
											if ( 'list' === $key && 'quote' !== $kind ) {
												continue;
											}
											?>
											<div data-by-q-row><dt><?php echo esc_html( $caption ); ?></dt><dd data-by-q="<?php echo esc_attr( $key ); ?>"></dd></div>
										<?php endforeach; ?>
									</dl>
								<?php endif; ?>
								<label class="by-field">Note for the yard<input name="note" maxlength="1000"></label>
								<button class="by-btn by-btn--primary by-btn--wide" type="submit"><?php echo esc_html( $uid ? $label : __( 'Sign in to continue', 'boomyard' ) ); ?></button>
							</form>
						</details>
					<?php endforeach; ?>
				<?php endif; ?>
				<div class="by-dealbox__tools">
					<?php if ( ! $l['paused'] ) : ?>
						<button type="button" class="by-btn by-btn--ghost by-btn--small" data-by-save="<?php echo esc_attr( $id ); ?>" aria-pressed="<?php echo $saved ? 'true' : 'false'; ?>"><?php echo boomyard_icon( 'heart', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span data-by-save-label><?php echo $saved ? esc_html__( 'Saved', 'boomyard' ) : esc_html__( 'Save', 'boomyard' ); ?></span></button>
						<label class="by-btn by-btn--ghost by-btn--small by-compare-toggle"><input type="checkbox" data-by-compare="<?php echo esc_attr( $id ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>"> <?php esc_html_e( 'Compare', 'boomyard' ); ?></label>
					<?php endif; ?>
					<span class="by-muted by-dealbox__views"><?php /* translators: %s: views */ echo esc_html( sprintf( _n( '%s view', '%s views', (int) $l['views'], 'boomyard' ), number_format_i18n( (int) $l['views'] ) ) ); ?></span>
				</div>
			</aside>
		</div>

		<div class="by-item__body">
			<div class="by-item__main">
				<section class="by-item__section" aria-labelledby="by-about-h">
					<h2 id="by-about-h"><?php esc_html_e( 'From the owner', 'boomyard' ); ?></h2>
					<div class="by-prose"><?php the_content(); ?></div>
				</section>

				<?php if ( $specs || $l['year'] || $brands ) : ?>
					<section class="by-item__section" aria-labelledby="by-specs-h">
						<h2 id="by-specs-h"><?php esc_html_e( 'Specs', 'boomyard' ); ?></h2>
						<dl class="by-specs">
							<?php if ( $brands && ! is_wp_error( $brands ) ) : ?><div><dt><?php esc_html_e( 'Maker', 'boomyard' ); ?></dt><dd><?php echo esc_html( $brands[0]->name ); ?></dd></div><?php endif; ?>
							<?php if ( $l['model'] ) : ?><div><dt><?php esc_html_e( 'Model', 'boomyard' ); ?></dt><dd><?php echo esc_html( $l['model'] ); ?></dd></div><?php endif; ?>
							<?php if ( $l['year'] ) : ?><div><dt><?php esc_html_e( 'Year', 'boomyard' ); ?></dt><dd><?php echo esc_html( $l['year'] ); ?></dd></div><?php endif; ?>
							<div><dt>Meter hours</dt><dd><?php echo esc_html( number_format_i18n( $l['hours'] ) ); ?></dd></div>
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
						<p><?php esc_html_e( 'The owner lists no known issues or repairs.', 'boomyard' ); ?></p>
					<?php endif; ?>
					<p class="by-help"><?php esc_html_e( 'Owners must list every issue they know about. If you find one that was not described, report a problem before you confirm the delivery.', 'boomyard' ); ?></p>
				</section>

			</div>
			<div class="by-item__side">
				<?php get_template_part( 'template-parts/member-card', null, array( 'user' => $seller, 'label' => __( 'Owner', 'boomyard' ) ) ); ?>
				<?php if ( ! $is_mine && ! $l['paused'] ) : ?>
					<div class="by-askbox">
						<h2><?php /* translators: %s: seller */ echo esc_html( sprintf( __( 'Ask %s a question', 'boomyard' ), strtok( boomyard_member_name( $seller ), ' ' ) ) ); ?></h2>
						<?php boomyard_message_form( $seller, $id, __( 'Which attachments are included?', 'boomyard' ), true ); ?>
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
				'meta_query'   => array( array( 'key' => '_by_paused', 'compare' => 'NOT EXISTS' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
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
							'meta_query'   => array( array( 'key' => '_by_paused', 'compare' => 'NOT EXISTS' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
						)
					)
				)
			);
		}
		if ( $similar ) :
			?>
			<section class="by-section by-similar" aria-labelledby="by-similar-h">
				<?php boomyard_section_head( __( 'Similar equipment', 'boomyard' ), '', get_term_link( $fams[0] ), sprintf( /* translators: %s: family */ __( 'All %s', 'boomyard' ), strtolower( $fams[0]->name ) ), 'by-similar-h' ); ?>
				<div class="by-grid by-grid--cards by-grid--four">
					<?php foreach ( $similar as $sid ) { get_template_part( 'template-parts/listing-card', null, array( 'id' => $sid ) ); } ?>
				</div>
			</section>
		<?php endif; ?>
	</div>
	<?php
endwhile;

get_footer();
