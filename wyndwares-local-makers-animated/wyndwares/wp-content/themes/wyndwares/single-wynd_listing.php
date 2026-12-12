<?php
/**
 * Single listing: product, made-to-order piece or workshop.
 *
 * @package Wyndwares
 */

get_header();

if ( ! wyndwares_core() ) {
	echo '<div class="wrap section">';
	wyndwares_needs_core();
	echo '</div>';
	get_footer();
	return;
}

while ( have_posts() ) :
	the_post();
	$wynd_id    = get_the_ID();
	$wynd_d     = wynd_listing_data( $wynd_id );
	$wynd_maker = $wynd_d['maker'];
	$wynd_area  = wynd_post_area( $wynd_id );
	$wynd_craft = wynd_post_craft( $wynd_id );
	$wynd_imgs  = array_values( array_unique( array_filter( array_merge( array( (int) get_post_thumbnail_id( $wynd_id ) ), $wynd_d['gallery'] ) ) ) );
	$wynd_kind  = $wynd_d['kind'];
	?>
	<article class="listing">
		<div class="wrap">
			<?php wyndwares_breadcrumbs(); ?>

			<header class="listing__head">
				<p class="listing__kind kind kind--<?php echo esc_attr( $wynd_kind ); ?>"><?php echo esc_html( wynd_kinds()[ $wynd_kind ] ); ?></p>
				<h1 class="listing__title"><?php the_title(); ?></h1>
				<div class="listing__meta">
					<?php if ( $wynd_d['reviews'] ) : ?>
						<a href="#reviews"><?php echo wynd_stars( $wynd_d['rating'], $wynd_d['reviews'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
					<?php endif; ?>
					<?php if ( $wynd_maker ) : ?>
						<a class="listing__maker" href="<?php echo esc_url( get_permalink( $wynd_maker ) ); ?>"><?php echo wynd_maker_avatar( $wynd_maker ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( get_the_title( $wynd_maker ) ); ?></span></a>
						<?php if ( wynd_is_verified( $wynd_maker ) ) : ?>
							<span class="wynd-tag wynd-tag--ok"><?php esc_html_e( 'Verified maker', 'wyndwares' ); ?></span>
						<?php endif; ?>
					<?php endif; ?>
					<?php if ( $wynd_area ) : ?>
						<?php echo wyndwares_plate( $wynd_area->name, get_term_link( $wynd_area ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php endif; ?>
					<span class="listing__tools">
						<?php echo wynd_save_button( $wynd_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<button type="button" class="btn btn--ghost btn--small" data-compare-toggle="<?php echo esc_attr( $wynd_id ); ?>" data-compare-title="<?php echo esc_attr( get_the_title() ); ?>" aria-pressed="false"><?php echo wyndwares_icon( 'compare' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php esc_html_e( 'Compare', 'wyndwares' ); ?></span></button>
					</span>
				</div>
			</header>

			<?php if ( $wynd_imgs ) : ?>
				<div class="lgallery lgallery--<?php echo (int) min( 5, count( $wynd_imgs ) ); ?>" data-gallery>
					<figure class="lgallery__main">
						<?php echo wp_get_attachment_image( $wynd_imgs[0], 'large', false, array( 'data-gallery-main' => '1', 'fetchpriority' => 'high', 'alt' => get_the_title() ) ); ?>
					</figure>
					<?php if ( count( $wynd_imgs ) > 1 ) : ?>
						<ul class="lgallery__thumbs" role="list">
							<?php foreach ( array_slice( $wynd_imgs, 0, 5 ) as $wynd_n => $wynd_img ) : ?>
								<li>
									<button type="button" class="lgallery__thumb<?php echo 0 === $wynd_n ? ' is-current' : ''; ?>" data-full="<?php echo esc_url( wp_get_attachment_image_url( $wynd_img, 'large' ) ); ?>" data-srcset="<?php echo esc_attr( (string) wp_get_attachment_image_srcset( $wynd_img, 'large' ) ); ?>" aria-label="<?php /* translators: %d: photo number */ echo esc_attr( sprintf( __( 'Show photo %d', 'wyndwares' ), $wynd_n + 1 ) ); ?>">
										<?php echo wp_get_attachment_image( $wynd_img, 'thumbnail', false, array( 'alt' => '' ) ); ?>
									</button>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="listing__body">
				<div class="listing__main">
					<section class="prose listing__desc">
						<?php the_content(); ?>
					</section>

					<section class="facts" aria-labelledby="facts-title">
						<h2 id="facts-title"><?php echo 'workshop' === $wynd_kind ? esc_html__( 'About the class', 'wyndwares' ) : esc_html__( 'Details', 'wyndwares' ); ?></h2>
						<dl class="facts__list">
							<?php if ( $wynd_craft ) : ?>
								<div><dt><?php esc_html_e( 'Craft', 'wyndwares' ); ?></dt><dd><a href="<?php echo esc_url( get_term_link( $wynd_craft ) ); ?>"><?php echo esc_html( $wynd_craft->name ); ?></a></dd></div>
							<?php endif; ?>
							<?php if ( $wynd_d['materials'] ) : ?>
								<div><dt><?php esc_html_e( 'Materials', 'wyndwares' ); ?></dt><dd><?php echo esc_html( $wynd_d['materials'] ); ?></dd></div>
							<?php endif; ?>
							<?php if ( $wynd_d['dimensions'] ) : ?>
								<div><dt><?php esc_html_e( 'Size', 'wyndwares' ); ?></dt><dd><?php echo esc_html( $wynd_d['dimensions'] ); ?></dd></div>
							<?php endif; ?>
							<?php if ( $wynd_d['duration'] ) : ?>
								<div><dt><?php esc_html_e( 'Length', 'wyndwares' ); ?></dt><dd><?php echo esc_html( wynd_duration_label( $wynd_d['duration'] ) ); ?></dd></div>
							<?php endif; ?>
							<?php if ( $wynd_d['venue'] ) : ?>
								<div><dt><?php esc_html_e( 'Where', 'wyndwares' ); ?></dt><dd><?php echo esc_html( $wynd_d['venue'] ); ?></dd></div>
							<?php endif; ?>
							<?php if ( 'custom' === $wynd_kind && $wynd_d['lead_days'] ) : ?>
								<div><dt><?php esc_html_e( 'Made in about', 'wyndwares' ); ?></dt><dd><?php /* translators: %d: days */ echo esc_html( sprintf( _n( '%d day', '%d days', $wynd_d['lead_days'], 'wyndwares' ), $wynd_d['lead_days'] ) ); ?></dd></div>
							<?php endif; ?>
							<?php if ( 'product' === $wynd_kind && null !== $wynd_d['stock'] ) : ?>
								<div><dt><?php esc_html_e( 'Available', 'wyndwares' ); ?></dt><dd><?php echo $wynd_d['stock'] > 0 ? esc_html( sprintf( /* translators: %d: stock */ _n( '%d in stock', '%d in stock', $wynd_d['stock'], 'wyndwares' ), $wynd_d['stock'] ) ) : esc_html__( 'Sold out — ask about the next batch', 'wyndwares' ); ?></dd></div>
							<?php endif; ?>
							<?php if ( $wynd_d['fulfil'] ) : ?>
								<div><dt><?php esc_html_e( 'How you get it', 'wyndwares' ); ?></dt><dd><?php echo esc_html( implode( ', ', array_intersect_key( wynd_fulfilment_options(), array_flip( $wynd_d['fulfil'] ) ) ) ); ?></dd></div>
							<?php endif; ?>
							<?php if ( $wynd_d['care'] ) : ?>
								<div><dt><?php esc_html_e( 'Care', 'wyndwares' ); ?></dt><dd><?php echo esc_html( $wynd_d['care'] ); ?></dd></div>
							<?php endif; ?>
						</dl>
					</section>

					<?php if ( 'workshop' === $wynd_kind && count( $wynd_d['sessions'] ) > 1 ) : ?>
						<section class="dates" aria-labelledby="dates-title">
							<h2 id="dates-title"><?php esc_html_e( 'Upcoming dates', 'wyndwares' ); ?></h2>
							<ul class="dates__list" role="list">
								<?php foreach ( $wynd_d['sessions'] as $wynd_s ) : ?>
									<li class="<?php echo $wynd_s['left'] < 1 ? 'is-full' : ''; ?>">
										<time datetime="<?php echo esc_attr( wp_date( 'c', $wynd_s['ts'] ) ); ?>"><?php echo esc_html( wynd_session_label( $wynd_s['start'] ) ); ?></time>
										<span><?php echo $wynd_s['left'] < 1 ? esc_html__( 'Full', 'wyndwares' ) : esc_html( sprintf( /* translators: 1: left, 2: seats */ __( '%1$d of %2$d seats left', 'wyndwares' ), $wynd_s['left'], $wynd_s['seats'] ) ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</section>
					<?php endif; ?>

					<?php if ( $wynd_maker ) : ?>
						<section class="maker-box" aria-labelledby="maker-title">
							<?php echo wynd_maker_avatar( $wynd_maker, 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<div>
								<h2 id="maker-title"><?php /* translators: %s: shop */ echo esc_html( sprintf( __( 'Made by %s', 'wyndwares' ), get_the_title( $wynd_maker ) ) ); ?></h2>
								<p><?php echo esc_html( (string) get_post_meta( $wynd_maker, '_wynd_tagline', true ) ); ?></p>
								<p class="maker-box__facts">
									<?php if ( get_post_meta( $wynd_maker, '_wynd_since', true ) ) : ?>
										<span><?php /* translators: %s: year */ echo esc_html( sprintf( __( 'Making since %s', 'wyndwares' ), get_post_meta( $wynd_maker, '_wynd_since', true ) ) ); ?></span>
									<?php endif; ?>
									<?php if ( (int) get_post_meta( $wynd_maker, '_wynd_rating_count', true ) ) : ?>
										<span><?php echo wynd_stars( (float) get_post_meta( $wynd_maker, '_wynd_rating_avg', true ), (int) get_post_meta( $wynd_maker, '_wynd_rating_count', true ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
									<?php endif; ?>
								</p>
								<a class="link-more" href="<?php echo esc_url( get_permalink( $wynd_maker ) ); ?>"><?php esc_html_e( 'Visit the shop', 'wyndwares' ); ?></a>
							</div>
						</section>
					<?php endif; ?>

					<section class="reviews" id="reviews" aria-labelledby="reviews-title">
						<h2 id="reviews-title">
							<?php esc_html_e( 'Reviews', 'wyndwares' ); ?>
							<?php if ( $wynd_d['reviews'] ) : ?>
								<span class="reviews__sum"><?php echo wynd_stars( $wynd_d['rating'], $wynd_d['reviews'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<?php endif; ?>
						</h2>
						<?php
						$wynd_reviews = wynd_get_reviews(
							array(
								'listing' => $wynd_id,
								'limit'   => 20,
							)
						);
						if ( $wynd_reviews ) {
							foreach ( $wynd_reviews as $wynd_c ) {
								echo wynd_review_html( $wynd_c ); // phpcs:ignore WordPress.Security.EscapeOutput
							}
						} else {
							echo '<p class="muted">' . esc_html__( 'No reviews yet. Reviews appear here once someone has completed an order or attended a session.', 'wyndwares' ) . '</p>';
						}
						?>
					</section>

					<div class="listing__report"><?php echo wynd_report_form( $wynd_id, 'listing' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
				</div>

				<aside class="listing__aside" aria-label="<?php esc_attr_e( 'Request or book', 'wyndwares' ); ?>">
					<div class="book-card">
						<?php echo wynd_request_form( $wynd_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<?php if ( $wynd_maker ) : ?>
							<?php echo wynd_ask_form( $wynd_id, $wynd_maker ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<?php endif; ?>
					</div>
					<?php if ( $wynd_maker && get_post_meta( $wynd_maker, '_wynd_payment', true ) ) : ?>
						<div class="aside-note">
							<h2><?php esc_html_e( 'Paying this maker', 'wyndwares' ); ?></h2>
							<p><?php echo esc_html( (string) get_post_meta( $wynd_maker, '_wynd_payment', true ) ); ?></p>
						</div>
					<?php endif; ?>
				</aside>
			</div>
		</div>
	</article>

	<?php
	$wynd_author = (int) get_post_field( 'post_author', $wynd_id );
	$wynd_more   = wynd_listing_query(
		array(
			'posts_per_page' => 4,
			'author'         => $wynd_author,
			'post__not_in'   => array( $wynd_id ),
			'fields'         => 'ids',
		)
	);
	if ( $wynd_more->posts && $wynd_maker ) :
		?>
		<section class="section section--line">
			<div class="wrap">
				<header class="section__head">
					<h2><?php /* translators: %s: shop */ echo esc_html( sprintf( __( 'More from %s', 'wyndwares' ), get_the_title( $wynd_maker ) ) ); ?></h2>
					<a class="link-more" href="<?php echo esc_url( get_permalink( $wynd_maker ) ); ?>"><?php esc_html_e( 'See the whole shop', 'wyndwares' ); ?></a>
				</header>
				<div class="wynd-grid">
					<?php
					foreach ( $wynd_more->posts as $wynd_m ) {
						echo wynd_listing_card( $wynd_m ); // phpcs:ignore WordPress.Security.EscapeOutput
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
	if ( $wynd_craft ) :
		$wynd_similar = wynd_listing_query(
			array(
				'posts_per_page' => 4,
				'author__not_in' => array( $wynd_author ),
				'fields'         => 'ids',
				'orderby'        => 'rand',
			),
			array( 'craft' => $wynd_craft->slug )
		);
		if ( $wynd_similar->posts ) :
			?>
			<section class="section">
				<div class="wrap">
					<header class="section__head">
						<h2><?php /* translators: %s: craft */ echo esc_html( sprintf( __( 'More %s from other makers', 'wyndwares' ), wyndwares_lc( $wynd_craft->name ) ) ); ?></h2>
						<a class="link-more" href="<?php echo esc_url( get_term_link( $wynd_craft ) ); ?>"><?php esc_html_e( 'Browse the craft', 'wyndwares' ); ?></a>
					</header>
					<div class="wynd-grid">
						<?php
						foreach ( $wynd_similar->posts as $wynd_m ) {
							echo wynd_listing_card( $wynd_m ); // phpcs:ignore WordPress.Security.EscapeOutput
						}
						?>
					</div>
				</div>
			</section>
			<?php
		endif;
	endif;
endwhile;

get_footer();
