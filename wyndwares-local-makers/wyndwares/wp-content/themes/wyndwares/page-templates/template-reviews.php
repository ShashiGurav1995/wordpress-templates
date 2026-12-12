<?php
/**
 * Template Name: Reviews
 *
 * @package Wyndwares
 */

get_header();

$wynd_core = wyndwares_core();
// phpcs:disable WordPress.Security.NonceVerification
$wynd_craft = isset( $_GET['craft'] ) ? sanitize_title( wp_unslash( $_GET['craft'] ) ) : '';
$wynd_min   = isset( $_GET['stars'] ) ? min( 5, max( 0, absint( $_GET['stars'] ) ) ) : 0;
$wynd_pg    = isset( $_GET['pg'] ) ? max( 1, absint( $_GET['pg'] ) ) : 1;
// phpcs:enable
$wynd_per = 12;

while ( have_posts() ) :
	the_post();
	$wynd_base = get_permalink();
	?>
	<header class="page-head">
		<div class="wrap">
			<?php wyndwares_breadcrumbs(); ?>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<div class="page-head__lead"><p><?php echo esc_html( get_the_excerpt() ); ?></p></div>
			<?php endif; ?>
		</div>
	</header>

	<div class="wrap">
		<?php if ( ! $wynd_core ) : ?>
			<?php wyndwares_needs_core(); ?>
		<?php else : ?>
			<?php
			$wynd_t    = wynd_review_totals();
			$wynd_list = wynd_get_reviews(
				array(
					'limit'  => $wynd_per + 1,
					'offset' => ( $wynd_pg - 1 ) * $wynd_per,
					'min'    => $wynd_min,
					'craft'  => $wynd_craft,
				)
			);
			$wynd_more = count( $wynd_list ) > $wynd_per;
			$wynd_list = array_slice( $wynd_list, 0, $wynd_per );
			$wynd_link = static function ( $args ) use ( $wynd_base, $wynd_craft, $wynd_min ) {
				$a = array_filter(
					array_merge(
						array(
							'craft' => $wynd_craft,
							'stars' => $wynd_min,
						),
						$args
					)
				);
				return add_query_arg( $a, $wynd_base );
			};
			?>
			<div class="rv">
				<aside class="rv__summary">
					<p class="rv__avg"><?php echo esc_html( number_format_i18n( $wynd_t['avg'], 1 ) ); ?></p>
					<?php echo wynd_stars( $wynd_t['avg'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<p class="muted"><?php /* translators: %s: count */ echo esc_html( sprintf( _n( 'From %s verified review', 'From %s verified reviews', $wynd_t['count'], 'wyndwares' ), number_format_i18n( $wynd_t['count'] ) ) ); ?></p>
					<ul class="bars" role="list">
						<?php
						for ( $wynd_s = 5; $wynd_s >= 1; $wynd_s-- ) :
							$wynd_n   = (int) $wynd_t['dist'][ $wynd_s ];
							$wynd_pct = $wynd_t['count'] ? round( $wynd_n / $wynd_t['count'] * 100 ) : 0;
							?>
							<li>
								<a href="<?php echo esc_url( $wynd_link( array( 'stars' => $wynd_s, 'pg' => 0 ) ) ); ?>">
									<span class="bars__label"><?php /* translators: %d: stars */ echo esc_html( sprintf( _n( '%d star', '%d stars', $wynd_s, 'wyndwares' ), $wynd_s ) ); ?></span>
									<span class="bars__track"><span style="width:<?php echo (int) $wynd_pct; ?>%"></span></span>
									<span class="bars__n"><?php echo (int) $wynd_n; ?></span>
								</a>
							</li>
						<?php endfor; ?>
					</ul>
					<p class="rv__note"><?php esc_html_e( 'Only buyers with a completed order or attended workshop can leave a review. Makers can reply, but can’t edit or remove reviews.', 'wyndwares' ); ?></p>
				</aside>

				<div class="rv__main">
					<nav class="pills" aria-label="<?php esc_attr_e( 'Filter reviews', 'wyndwares' ); ?>">
						<a class="pill<?php echo ! $wynd_craft ? ' is-current' : ''; ?>" href="<?php echo esc_url( $wynd_link( array( 'craft' => '', 'pg' => 0 ) ) ); ?>"><?php esc_html_e( 'All crafts', 'wyndwares' ); ?></a>
						<?php
						foreach ( get_terms( array( 'taxonomy' => 'wynd_craft', 'hide_empty' => false ) ) as $wynd_term ) :
							if ( ! $wynd_term instanceof WP_Term ) {
								continue;
							}
							?>
							<a class="pill<?php echo $wynd_craft === $wynd_term->slug ? ' is-current' : ''; ?>" href="<?php echo esc_url( $wynd_link( array( 'craft' => $wynd_term->slug, 'pg' => 0 ) ) ); ?>"><?php echo esc_html( $wynd_term->name ); ?></a>
						<?php endforeach; ?>
						<?php if ( $wynd_min ) : ?>
							<a class="chip" href="<?php echo esc_url( $wynd_link( array( 'stars' => 0, 'pg' => 0 ) ) ); ?>"><?php /* translators: %d: stars */ echo esc_html( sprintf( __( '%d★ and up', 'wyndwares' ), $wynd_min ) ); ?><?php echo wyndwares_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
						<?php endif; ?>
					</nav>

					<?php if ( $wynd_list ) : ?>
						<div class="rv__list">
							<?php
							foreach ( $wynd_list as $wynd_c ) {
								echo wynd_review_html( $wynd_c, true ); // phpcs:ignore WordPress.Security.EscapeOutput
							}
							?>
						</div>
						<?php if ( $wynd_pg > 1 || $wynd_more ) : ?>
							<nav class="pager" aria-label="<?php esc_attr_e( 'More reviews', 'wyndwares' ); ?>">
								<?php if ( $wynd_pg > 1 ) : ?><a class="btn btn--ghost btn--small" href="<?php echo esc_url( $wynd_link( array( 'pg' => $wynd_pg - 1 > 1 ? $wynd_pg - 1 : 0 ) ) ); ?>" rel="prev"><?php esc_html_e( 'Newer reviews', 'wyndwares' ); ?></a><?php endif; ?>
								<?php if ( $wynd_more ) : ?><a class="btn btn--ghost btn--small" href="<?php echo esc_url( $wynd_link( array( 'pg' => $wynd_pg + 1 ) ) ); ?>" rel="next"><?php esc_html_e( 'Older reviews', 'wyndwares' ); ?></a><?php endif; ?>
							</nav>
						<?php endif; ?>
					<?php else : ?>
						<div class="empty"><h2><?php esc_html_e( 'No reviews match', 'wyndwares' ); ?></h2><p><?php esc_html_e( 'Try another craft or a lower star rating.', 'wyndwares' ); ?></p></div>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( get_the_content() ) : ?>
			<div class="prose section section--flush"><?php the_content(); ?></div>
		<?php endif; ?>
	</div>
	<?php
endwhile;

get_footer();
