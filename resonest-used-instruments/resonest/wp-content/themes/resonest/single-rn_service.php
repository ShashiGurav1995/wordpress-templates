<?php
/**
 * Single pro service: packages as tabs, booking form, the pro and their reviews.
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
	$s        = resonest_service( $id );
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
	$skills   = get_the_terms( $id, 'rn_skill' );
	$modes    = array_filter(
		array(
			$s['onsite'] ? __( 'Comes to you or meets you at the play-test', 'resonest' ) : '',
			$s['dropoff'] ? __( 'Workshop drop-off', 'resonest' ) : '',
			$s['remote'] ? __( 'Video call', 'resonest' ) : '',
		)
	);
	?>
	<div class="rn-wrap rn-item rn-item--service">
		<?php resonest_breadcrumbs(); ?>

		<div class="rn-item__top">
			<div class="rn-svc-intro">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="rn-gallery__main"><?php the_post_thumbnail( 'rn-large', array( 'alt' => get_the_title(), 'sizes' => '(max-width: 900px) 100vw, 720px' ) ); ?></div>
				<?php endif; ?>
				<?php if ( $skills && ! is_wp_error( $skills ) ) : ?>
					<p class="rn-kicker"><a href="<?php echo esc_url( get_term_link( $skills[0] ) ); ?>"><?php echo esc_html( $skills[0]->name ); ?></a></p>
				<?php endif; ?>
				<h1 class="rn-item__title"><?php the_title(); ?></h1>
				<p class="rn-item__by"><?php resonest_seller_line( $pro ); ?></p>
				<div class="rn-prose"><?php the_content(); ?></div>
				<?php if ( $modes || $s['area'] ) : ?>
					<dl class="rn-specs">
						<?php if ( $s['area'] ) : ?><div><dt><?php esc_html_e( 'Area', 'resonest' ); ?></dt><dd><?php echo esc_html( $s['area'] ); ?></dd></div><?php endif; ?>
						<?php if ( $modes ) : ?><div><dt><?php esc_html_e( 'How it works', 'resonest' ); ?></dt><dd><?php echo esc_html( implode( '; ', $modes ) ); ?></dd></div><?php endif; ?>
						<div><dt><?php esc_html_e( 'Payment', 'resonest' ); ?></dt><dd><?php esc_html_e( 'Held by Resonest until you confirm the work is done', 'resonest' ); ?></dd></div>
					</dl>
				<?php endif; ?>
			</div>

			<aside class="rn-dealbox" aria-label="<?php esc_attr_e( 'Choose a package and book', 'resonest' ); ?>">
				<?php if ( $packs ) : ?>
					<div class="rn-dealtabs rn-packages" data-rn-tabs>
						<div class="rn-dealtabs__list" role="tablist" aria-label="<?php esc_attr_e( 'Packages', 'resonest' ); ?>">
							<?php foreach ( $packs as $tier => $p ) : ?>
								<button type="button" role="tab" id="rn-pt-<?php echo esc_attr( $tier ); ?>" aria-controls="rn-pp-<?php echo esc_attr( $tier ); ?>" aria-selected="<?php echo $tier === $first ? 'true' : 'false'; ?>"><?php echo esc_html( resonest_package_tiers()[ $tier ] ); ?></button>
							<?php endforeach; ?>
						</div>
						<?php foreach ( $packs as $tier => $p ) : ?>
							<form id="rn-pp-<?php echo esc_attr( $tier ); ?>" role="tabpanel" aria-labelledby="rn-pt-<?php echo esc_attr( $tier ); ?>" class="rn-form rn-dealtabs__panel" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" <?php echo $tier === $first ? '' : 'hidden'; ?>>
								<input type="hidden" name="action" value="resonest_deal">
								<input type="hidden" name="kind" value="service">
								<input type="hidden" name="item" value="<?php echo esc_attr( $id ); ?>">
								<input type="hidden" name="package" value="<?php echo esc_attr( $tier ); ?>">
								<?php wp_nonce_field( 'resonest_deal', 'rn_nonce' ); ?>
								<div class="rn-package__head">
									<h2><?php echo esc_html( $p['name'] ); ?></h2>
									<p class="rn-bigprice"><?php echo esc_html( resonest_money( $p['price'] ) ); ?></p>
								</div>
								<?php if ( $p['days'] ) : ?>
									<p class="rn-package__days"><?php echo resonest_icon( 'clock', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php /* translators: %d: days */ echo esc_html( sprintf( _n( 'Ready in %d day', 'Ready in %d days', $p['days'], 'resonest' ), $p['days'] ) ); ?></p>
								<?php endif; ?>
								<?php if ( $p['includes'] ) : ?>
									<ul class="rn-package__list">
										<?php foreach ( array_filter( array_map( 'trim', explode( "\n", $p['includes'] ) ) ) as $line ) : ?>
											<li><?php echo resonest_icon( 'check', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $line ); ?></span></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
								<?php if ( ! $is_mine ) : ?>
									<p class="rn-field"><label for="rn-sd-<?php echo esc_attr( $tier ); ?>"><?php esc_html_e( 'Preferred day', 'resonest' ); ?></label><input id="rn-sd-<?php echo esc_attr( $tier ); ?>" type="date" name="date" min="<?php echo esc_attr( $tomorrow ); ?>" value="<?php echo esc_attr( $tomorrow ); ?>" required></p>
									<p class="rn-field"><label for="rn-sn-<?php echo esc_attr( $tier ); ?>"><?php esc_html_e( 'What is the instrument, and what do you need?', 'resonest' ); ?></label><textarea id="rn-sn-<?php echo esc_attr( $tier ); ?>" name="note" rows="3" maxlength="1000" required></textarea></p>
									<button type="submit" class="rn-btn rn-btn--primary rn-btn--wide"><?php /* translators: %s: price */ echo esc_html( sprintf( __( 'Request booking for %s', 'resonest' ), resonest_money( $p['price'] ) ) ); ?></button>
								<?php endif; ?>
							</form>
						<?php endforeach; ?>
					</div>
					<?php if ( $is_mine ) : ?>
						<p class="rn-notice rn-notice--info"><?php esc_html_e( 'This is your service.', 'resonest' ); ?> <a href="<?php echo esc_url( resonest_dashboard_url( 'services', array( 'edit' => $id ) ) ); ?>"><?php esc_html_e( 'Edit it', 'resonest' ); ?></a></p>
					<?php else : ?>
						<p class="rn-help"><?php esc_html_e( 'The pro confirms the day, then you pay through Resonest. The payment is released when you confirm the work is done.', 'resonest' ); ?></p>
					<?php endif; ?>
				<?php endif; ?>
			</aside>
		</div>

		<div class="rn-item__body">
			<div class="rn-item__main">
				<?php
				$rev = resonest_get_reviews( array( 'reviewee' => $pro, 'role' => 'pro', 'per_page' => 6 ) );
				$r   = resonest_rating( $pro );
				?>
				<section class="rn-item__section" id="reviews" aria-labelledby="rn-svc-rev-h">
					<h2 id="rn-svc-rev-h"><?php esc_html_e( 'Reviews', 'resonest' ); ?></h2>
					<?php if ( $r['count'] ) : ?>
						<p class="rn-big-rating"><strong><?php echo esc_html( number_format_i18n( $r['avg'], 1 ) ); ?></strong> <?php echo resonest_stars( $r['avg'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <span class="rn-muted"><?php /* translators: %d: reviews */ echo esc_html( sprintf( _n( '%d review', '%d reviews', $r['count'], 'resonest' ), $r['count'] ) ); ?></span></p>
					<?php endif; ?>
					<?php if ( $rev['rows'] ) : ?>
						<?php foreach ( $rev['rows'] as $row ) { resonest_render_review( $row ); } ?>
					<?php else : ?>
						<p class="rn-empty-line"><?php esc_html_e( 'No reviews for this pro yet. Every review on Resonest comes from a completed booking.', 'resonest' ); ?></p>
					<?php endif; ?>
				</section>
			</div>
			<div class="rn-item__side">
				<?php get_template_part( 'template-parts/member-card', null, array( 'user' => $pro, 'label' => __( 'Your pro', 'resonest' ) ) ); ?>
				<?php if ( ! $is_mine ) : ?>
					<div class="rn-askbox">
						<h2><?php /* translators: %s: pro */ echo esc_html( sprintf( __( 'Ask %s before booking', 'resonest' ), strtok( resonest_member_name( $pro ), ' ' ) ) ); ?></h2>
						<?php resonest_message_form( $pro, $id, __( 'Describe the instrument and what it needs', 'resonest' ), true ); ?>
					</div>
				<?php endif; ?>
				<?php resonest_report_form( 'service', $id ); ?>
			</div>
		</div>

		<?php
		$more = get_posts(
			array(
				'post_type'    => 'rn_service',
				'post_status'  => 'publish',
				'numberposts'  => 3,
				'fields'       => 'ids',
				'post__not_in' => array( $id ),
				'tax_query'    => $skills && ! is_wp_error( $skills ) ? array( array( 'taxonomy' => 'rn_skill', 'terms' => wp_list_pluck( $skills, 'term_id' ), 'operator' => 'NOT IN' ) ) : array(), // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		if ( $more ) :
			?>
			<section class="rn-section" aria-labelledby="rn-more-pros-h">
				<?php resonest_section_head( __( 'Other pros on Resonest', 'resonest' ), '', get_post_type_archive_link( 'rn_service' ), __( 'All pros', 'resonest' ), 'rn-more-pros-h' ); ?>
				<div class="rn-grid rn-grid--cards rn-grid--three">
					<?php foreach ( $more as $sid ) { get_template_part( 'template-parts/service-card', null, array( 'id' => $sid ) ); } ?>
				</div>
			</section>
		<?php endif; ?>
	</div>
	<?php
endwhile;

get_footer();
