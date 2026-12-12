<?php
/**
 * Single pro service: packages as tabs, booking form, the pro and their reviews.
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
	$s        = boomyard_service( $id );
	$pro      = (int) get_the_author_meta( 'ID' );
	$uid      = get_current_user_id();
	$is_mine  = $uid && $uid === $pro;
	$tomorrow = wp_date( 'Y-m-d', time() + DAY_IN_SECONDS );
	$packs    = array_filter(
		$s['packages'],
		static function ( $p ) {
			return $p['price'] > 0;
		}
	);
	$first    = key( $packs );
	$skills   = get_the_terms( $id, 'by_skill' );
	$modes    = array_filter(
		array(
			$s['onsite'] ? __( 'Comes to you or meets you at the play-test', 'boomyard' ) : '',
			$s['dropoff'] ? __( 'Workshop drop-off', 'boomyard' ) : '',
			$s['remote'] ? __( 'Video call', 'boomyard' ) : '',
		)
	);
	?>
	<div class="by-wrap by-item by-item--service">
		<?php boomyard_breadcrumbs(); ?>

		<div class="by-item__top">
			<div class="by-svc-intro">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="by-gallery__main"><?php the_post_thumbnail( 'by-large', array( 'alt' => get_the_title(), 'sizes' => '(max-width: 900px) 100vw, 720px' ) ); ?></div>
				<?php endif; ?>
				<?php if ( $skills && ! is_wp_error( $skills ) ) : ?>
					<p class="by-kicker"><a href="<?php echo esc_url( get_term_link( $skills[0] ) ); ?>"><?php echo esc_html( $skills[0]->name ); ?></a></p>
				<?php endif; ?>
				<h1 class="by-item__title"><?php the_title(); ?></h1>
				<p class="by-item__by"><?php boomyard_seller_line( $pro ); ?></p>
				<div class="by-prose"><?php the_content(); ?></div>
				<?php if ( $modes || $s['area'] ) : ?>
					<dl class="by-specs">
						<?php if ( $s['area'] ) : ?><div><dt><?php esc_html_e( 'Area', 'boomyard' ); ?></dt><dd><?php echo esc_html( $s['area'] ); ?></dd></div><?php endif; ?>
						<?php if ( $modes ) : ?><div><dt><?php esc_html_e( 'How it works', 'boomyard' ); ?></dt><dd><?php echo esc_html( implode( '; ', $modes ) ); ?></dd></div><?php endif; ?>
						<div><dt><?php esc_html_e( 'Payment', 'boomyard' ); ?></dt><dd><?php esc_html_e( 'Held by Boomyard until you confirm the work is done', 'boomyard' ); ?></dd></div>
					</dl>
				<?php endif; ?>
			</div>

			<aside class="by-dealbox" aria-label="<?php esc_attr_e( 'Choose a package and book', 'boomyard' ); ?>">
				<?php if ( $packs ) : ?>
					<div class="by-dealtabs by-packages" data-by-tabs>
						<div class="by-dealtabs__list" role="tablist" aria-label="<?php esc_attr_e( 'Packages', 'boomyard' ); ?>">
							<?php foreach ( $packs as $tier => $p ) : ?>
								<button type="button" role="tab" id="by-pt-<?php echo esc_attr( $tier ); ?>" aria-controls="by-pp-<?php echo esc_attr( $tier ); ?>" aria-selected="<?php echo $tier === $first ? 'true' : 'false'; ?>"><?php echo esc_html( boomyard_package_tiers()[ $tier ] ); ?></button>
							<?php endforeach; ?>
						</div>
						<?php foreach ( $packs as $tier => $p ) : ?>
							<form id="by-pp-<?php echo esc_attr( $tier ); ?>" role="tabpanel" aria-labelledby="by-pt-<?php echo esc_attr( $tier ); ?>" class="by-form by-dealtabs__panel" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" <?php echo $tier === $first ? '' : 'hidden'; ?>>
								<input type="hidden" name="action" value="boomyard_deal">
								<input type="hidden" name="kind" value="service">
								<input type="hidden" name="item" value="<?php echo esc_attr( $id ); ?>">
								<input type="hidden" name="package" value="<?php echo esc_attr( $tier ); ?>">
								<?php wp_nonce_field( 'boomyard_deal', 'by_nonce' ); ?>
								<div class="by-package__head">
									<h2><?php echo esc_html( $p['name'] ); ?></h2>
									<p class="by-bigprice"><?php echo esc_html( boomyard_money( $p['price'] ) ); ?></p>
								</div>
								<?php if ( $p['days'] ) : ?>
									<p class="by-package__days"><?php echo boomyard_icon( 'clock', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php /* translators: %d: days */ echo esc_html( sprintf( _n( 'Ready in %d day', 'Ready in %d days', $p['days'], 'boomyard' ), $p['days'] ) ); ?></p>
								<?php endif; ?>
								<?php if ( $p['includes'] ) : ?>
									<ul class="by-package__list">
										<?php foreach ( array_filter( array_map( 'trim', explode( "\n", $p['includes'] ) ) ) as $line ) : ?>
											<li><?php echo boomyard_icon( 'check', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $line ); ?></span></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
								<?php if ( ! $is_mine ) : ?>
									<p class="by-field"><label for="by-sd-<?php echo esc_attr( $tier ); ?>"><?php esc_html_e( 'Preferred day', 'boomyard' ); ?></label><input id="by-sd-<?php echo esc_attr( $tier ); ?>" type="date" name="date" min="<?php echo esc_attr( $tomorrow ); ?>" value="<?php echo esc_attr( $tomorrow ); ?>" required></p>
									<p class="by-field"><label for="by-sn-<?php echo esc_attr( $tier ); ?>"><?php esc_html_e( 'What is the instrument, and what do you need?', 'boomyard' ); ?></label><textarea id="by-sn-<?php echo esc_attr( $tier ); ?>" name="note" rows="3" maxlength="1000" required></textarea></p>
									<button type="submit" class="by-btn by-btn--primary by-btn--wide"><?php /* translators: %s: price */ echo esc_html( sprintf( __( 'Request booking for %s', 'boomyard' ), boomyard_money( $p['price'] ) ) ); ?></button>
								<?php endif; ?>
							</form>
						<?php endforeach; ?>
					</div>
					<?php if ( $is_mine ) : ?>
						<p class="by-notice by-notice--info"><?php esc_html_e( 'This is your service.', 'boomyard' ); ?> <a href="<?php echo esc_url( boomyard_dashboard_url( 'services', array( 'edit' => $id ) ) ); ?>"><?php esc_html_e( 'Edit it', 'boomyard' ); ?></a></p>
					<?php else : ?>
						<p class="by-help"><?php esc_html_e( 'The pro confirms the day, then you pay through Boomyard. The payment is released when you confirm the work is done.', 'boomyard' ); ?></p>
					<?php endif; ?>
				<?php endif; ?>
			</aside>
		</div>

		<div class="by-item__body">
			<div class="by-item__main">
				<?php
				$rev = boomyard_get_reviews( array( 'reviewee' => $pro, 'role' => 'pro', 'per_page' => 6 ) );
				$r   = boomyard_rating( $pro );
				?>
				<section class="by-item__section" id="reviews" aria-labelledby="by-svc-rev-h">
					<h2 id="by-svc-rev-h"><?php esc_html_e( 'Reviews', 'boomyard' ); ?></h2>
					<?php if ( $r['count'] ) : ?>
						<p class="by-big-rating"><strong><?php echo esc_html( number_format_i18n( $r['avg'], 1 ) ); ?></strong> <?php echo boomyard_stars( $r['avg'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <span class="by-muted"><?php /* translators: %d: reviews */ echo esc_html( sprintf( _n( '%d review', '%d reviews', $r['count'], 'boomyard' ), $r['count'] ) ); ?></span></p>
					<?php endif; ?>
					<?php if ( $rev['rows'] ) : ?>
						<?php foreach ( $rev['rows'] as $row ) { boomyard_render_review( $row ); } ?>
					<?php else : ?>
						<p class="by-empty-line"><?php esc_html_e( 'No reviews for this pro yet. Every review on Boomyard comes from a completed booking.', 'boomyard' ); ?></p>
					<?php endif; ?>
				</section>
			</div>
			<div class="by-item__side">
				<?php get_template_part( 'template-parts/member-card', null, array( 'user' => $pro, 'label' => __( 'Your pro', 'boomyard' ) ) ); ?>
				<?php if ( ! $is_mine ) : ?>
					<div class="by-askbox">
						<h2><?php /* translators: %s: pro */ echo esc_html( sprintf( __( 'Ask %s before booking', 'boomyard' ), strtok( boomyard_member_name( $pro ), ' ' ) ) ); ?></h2>
						<?php boomyard_message_form( $pro, $id, __( 'Describe the instrument and what it needs', 'boomyard' ), true ); ?>
					</div>
				<?php endif; ?>
				<?php boomyard_report_form( 'service', $id ); ?>
			</div>
		</div>

		<?php
		$more = get_posts(
			array(
				'post_type'    => 'by_service',
				'post_status'  => 'publish',
				'numberposts'  => 3,
				'fields'       => 'ids',
				'post__not_in' => array( $id ),
				'tax_query'    => $skills && ! is_wp_error( $skills ) ? array( array( 'taxonomy' => 'by_skill', 'terms' => wp_list_pluck( $skills, 'term_id' ), 'operator' => 'NOT IN' ) ) : array(), // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		if ( $more ) :
			?>
			<section class="by-section" aria-labelledby="by-more-pros-h">
				<?php boomyard_section_head( __( 'Other pros on Boomyard', 'boomyard' ), '', get_post_type_archive_link( 'by_service' ), __( 'All pros', 'boomyard' ), 'by-more-pros-h' ); ?>
				<div class="by-grid by-grid--cards by-grid--three">
					<?php foreach ( $more as $sid ) { get_template_part( 'template-parts/service-card', null, array( 'id' => $sid ) ); } ?>
				</div>
			</section>
		<?php endif; ?>
	</div>
	<?php
endwhile;

get_footer();
