<?php
/**
 * Maker shop profile.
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
	$wynd_id     = get_the_ID();
	$wynd_area   = wynd_post_area( $wynd_id );
	$wynd_crafts = get_the_terms( $wynd_id, 'wynd_craft' );
	$wynd_m      = static function ( $k ) use ( $wynd_id ) {
		return (string) get_post_meta( $wynd_id, $k, true );
	};
	$wynd_count  = (int) get_post_meta( $wynd_id, '_wynd_rating_count', true );
	$wynd_author = (int) get_post_field( 'post_author', $wynd_id );
	$wynd_items  = wynd_listing_query(
		array(
			'posts_per_page' => 24,
			'author'         => $wynd_author,
			'fields'         => 'ids',
		)
	);
	$wynd_classes = array();
	foreach ( wynd_upcoming_sessions( 50 ) as $wynd_s ) {
		if ( (int) get_post_field( 'post_author', $wynd_s['listing'] ) === $wynd_author ) {
			$wynd_classes[] = $wynd_s;
		}
	}
	?>
	<article class="shop">
		<div class="shop__cover">
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'wyndwares-wide', array( 'alt' => '', 'fetchpriority' => 'high' ) );
			}
			?>
		</div>
		<div class="wrap">
			<header class="shop__head">
				<?php echo wynd_maker_avatar( $wynd_id, 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<div class="shop__id">
					<?php wyndwares_breadcrumbs(); ?>
					<h1><?php the_title(); ?></h1>
					<?php if ( $wynd_m( '_wynd_tagline' ) ) : ?>
						<p class="shop__tagline"><?php echo esc_html( $wynd_m( '_wynd_tagline' ) ); ?></p>
					<?php endif; ?>
					<p class="shop__facts">
						<?php if ( wynd_is_verified( $wynd_id ) ) : ?>
							<span class="wynd-tag wynd-tag--ok"><?php esc_html_e( 'Verified workshop', 'wyndwares' ); ?></span>
						<?php endif; ?>
						<?php if ( $wynd_area ) : ?>
							<?php echo wyndwares_plate( $wynd_area->name, get_term_link( $wynd_area ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<?php endif; ?>
						<?php if ( $wynd_crafts && ! is_wp_error( $wynd_crafts ) ) : ?>
							<?php foreach ( $wynd_crafts as $wynd_t ) : ?>
								<a href="<?php echo esc_url( get_term_link( $wynd_t ) ); ?>"><?php echo esc_html( $wynd_t->name ); ?></a>
							<?php endforeach; ?>
						<?php endif; ?>
						<?php if ( $wynd_m( '_wynd_since' ) ) : ?>
							<span><?php /* translators: %s: year */ echo esc_html( sprintf( __( 'Making since %s', 'wyndwares' ), $wynd_m( '_wynd_since' ) ) ); ?></span>
						<?php endif; ?>
						<?php if ( $wynd_count ) : ?>
							<a href="#reviews"><?php echo wynd_stars( (float) $wynd_m( '_wynd_rating_avg' ), $wynd_count ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
						<?php endif; ?>
					</p>
				</div>
				<div class="shop__actions">
					<?php echo wynd_save_button( $wynd_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php echo wynd_ask_form( 0, $wynd_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>
			</header>

			<nav class="shop__tabs" aria-label="<?php esc_attr_e( 'On this page', 'wyndwares' ); ?>">
				<a href="#shop-items"><?php esc_html_e( 'Shop', 'wyndwares' ); ?> <span><?php echo (int) $wynd_items->found_posts; ?></span></a>
				<?php if ( $wynd_classes ) : ?><a href="#shop-classes"><?php esc_html_e( 'Workshops', 'wyndwares' ); ?></a><?php endif; ?>
				<a href="#shop-about"><?php esc_html_e( 'About', 'wyndwares' ); ?></a>
				<a href="#reviews"><?php esc_html_e( 'Reviews', 'wyndwares' ); ?> <span><?php echo (int) $wynd_count; ?></span></a>
			</nav>

			<section id="shop-items" class="shop__section" aria-labelledby="items-title">
				<h2 id="items-title"><?php esc_html_e( 'In the shop', 'wyndwares' ); ?></h2>
				<?php if ( $wynd_items->posts ) : ?>
					<div class="wynd-grid">
						<?php
						foreach ( $wynd_items->posts as $wynd_l ) {
							echo wynd_listing_card( $wynd_l ); // phpcs:ignore WordPress.Security.EscapeOutput
						}
						?>
					</div>
				<?php else : ?>
					<p class="muted"><?php esc_html_e( 'Nothing listed right now. Send a message to ask about commissions.', 'wyndwares' ); ?></p>
				<?php endif; ?>
			</section>

			<?php if ( $wynd_classes ) : ?>
				<section id="shop-classes" class="shop__section" aria-labelledby="classes-title">
					<h2 id="classes-title"><?php esc_html_e( 'Workshop dates', 'wyndwares' ); ?></h2>
					<ul class="dates__list" role="list">
						<?php foreach ( array_slice( $wynd_classes, 0, 8 ) as $wynd_s ) : ?>
							<li class="<?php echo $wynd_s['left'] < 1 ? 'is-full' : ''; ?>">
								<time datetime="<?php echo esc_attr( wp_date( 'c', $wynd_s['ts'] ) ); ?>"><?php echo esc_html( wynd_session_label( $wynd_s['start'] ) ); ?></time>
								<a href="<?php echo esc_url( get_permalink( $wynd_s['listing'] ) . '#request' ); ?>"><?php echo esc_html( get_the_title( $wynd_s['listing'] ) ); ?></a>
								<span><?php echo $wynd_s['left'] < 1 ? esc_html__( 'Full', 'wyndwares' ) : esc_html( sprintf( /* translators: %d: seats */ _n( '%d seat left', '%d seats left', $wynd_s['left'], 'wyndwares' ), $wynd_s['left'] ) ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endif; ?>

			<div id="shop-about" class="shop__about">
				<section class="prose" aria-labelledby="about-title">
					<h2 id="about-title"><?php esc_html_e( 'About the maker', 'wyndwares' ); ?></h2>
					<?php the_content(); ?>
				</section>
				<aside class="shop__policies">
					<?php
					$wynd_boxes = array(
						'_wynd_pickup'   => __( 'Collection', 'wyndwares' ),
						'_wynd_payment'  => __( 'Payment', 'wyndwares' ),
						'_wynd_policies' => __( 'Shop policies', 'wyndwares' ),
					);
					foreach ( $wynd_boxes as $wynd_k => $wynd_label ) :
						if ( ! $wynd_m( $wynd_k ) ) {
							continue;
						}
						?>
						<div class="aside-note">
							<h3><?php echo esc_html( $wynd_label ); ?></h3>
							<?php echo wp_kses_post( wpautop( esc_html( $wynd_m( $wynd_k ) ) ) ); ?>
						</div>
					<?php endforeach; ?>
					<?php if ( $wynd_m( '_wynd_website' ) || $wynd_m( '_wynd_instagram' ) ) : ?>
						<p class="shop__links">
							<?php if ( $wynd_m( '_wynd_website' ) ) : ?>
								<a href="<?php echo esc_url( $wynd_m( '_wynd_website' ) ); ?>" rel="nofollow noopener" target="_blank"><?php esc_html_e( 'Website', 'wyndwares' ); ?></a>
							<?php endif; ?>
							<?php if ( $wynd_m( '_wynd_instagram' ) ) : ?>
								<a href="<?php echo esc_url( 'https://www.instagram.com/' . $wynd_m( '_wynd_instagram' ) . '/' ); ?>" rel="nofollow noopener" target="_blank">@<?php echo esc_html( $wynd_m( '_wynd_instagram' ) ); ?></a>
							<?php endif; ?>
						</p>
					<?php endif; ?>
				</aside>
			</div>

			<section class="reviews shop__section" id="reviews" aria-labelledby="reviews-title">
				<h2 id="reviews-title"><?php esc_html_e( 'Reviews', 'wyndwares' ); ?></h2>
				<?php
				$wynd_reviews = wynd_get_reviews(
					array(
						'maker' => $wynd_id,
						'limit' => 12,
					)
				);
				if ( $wynd_reviews ) {
					echo '<div class="review-row review-row--wrap">';
					foreach ( $wynd_reviews as $wynd_c ) {
						echo wynd_review_html( $wynd_c, true ); // phpcs:ignore WordPress.Security.EscapeOutput
					}
					echo '</div>';
				} else {
					echo '<p class="muted">' . esc_html__( 'No reviews yet. Reviews come from completed orders and bookings.', 'wyndwares' ) . '</p>';
				}
				?>
			</section>

			<div class="listing__report"><?php echo wynd_report_form( $wynd_id, 'maker' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		</div>
	</article>
	<?php
endwhile;

get_footer();
