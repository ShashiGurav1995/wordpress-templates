<?php
/**
 * Listings archive, also used for craft and neighbourhood pages.
 *
 * @package Wyndwares
 */

get_header();

$wynd_core  = wyndwares_core();
$wynd_city  = $wynd_core ? wynd_city() : '';
$wynd_term  = is_tax( array( 'wynd_craft', 'wynd_area' ) ) ? get_queried_object() : null;
$wynd_total = (int) $GLOBALS['wp_query']->found_posts;

if ( $wynd_term && 'wynd_craft' === $wynd_term->taxonomy ) {
	/* translators: 1: craft, 2: city */
	$wynd_title = sprintf( __( 'Handmade %1$s in %2$s', 'wyndwares' ), wyndwares_lc( $wynd_term->name ), $wynd_city );
} elseif ( $wynd_term ) {
	/* translators: %s: area */
	$wynd_title = sprintf( __( 'Made in %s', 'wyndwares' ), $wynd_term->name );
} else {
	/* translators: %s: city */
	$wynd_title = sprintf( __( 'Handmade in %s', 'wyndwares' ), $wynd_city );
}
$wynd_intro = $wynd_term ? term_description( $wynd_term ) : '<p>' . esc_html__( 'Things for sale, pieces made to order, and workshops you can book, all from makers who live nearby.', 'wyndwares' ) . '</p>';
?>

<header class="page-head page-head--browse">
	<div class="wrap">
		<?php wyndwares_breadcrumbs(); ?>
		<div class="page-head__row">
			<div>
				<?php if ( $wynd_term && 'wynd_area' === $wynd_term->taxonomy ) : ?>
					<?php echo wyndwares_plate( $wynd_term->name, '', 'plate--big' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php endif; ?>
				<h1><?php echo esc_html( $wynd_title ); ?></h1>
				<div class="page-head__lead"><?php echo wp_kses_post( $wynd_intro ); ?></div>
			</div>
		</div>
		<?php if ( $wynd_term && 'wynd_area' === $wynd_term->taxonomy ) : ?>
			<?php echo wyndwares_area_plates( $wynd_term->slug ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php endif; ?>
	</div>
</header>

<div class="wrap browse">
	<?php wyndwares_filter_rail( 'listings' ); ?>

	<section class="browse__results" aria-labelledby="results-title">
		<div class="toolbar">
			<h2 class="toolbar__count" id="results-title" aria-live="polite">
				<?php /* translators: %s: count */ echo esc_html( sprintf( _n( '%s result', '%s results', $wynd_total, 'wyndwares' ), number_format_i18n( $wynd_total ) ) ); ?>
			</h2>
			<button class="btn btn--ghost btn--small toolbar__filters" type="button" data-rail-open aria-controls="filters"><?php echo wyndwares_icon( 'filter' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Filters', 'wyndwares' ); ?></button>
			<?php wyndwares_sort_form(); ?>
		</div>
		<?php wyndwares_active_chips(); ?>

		<?php if ( have_posts() && $wynd_core ) : ?>
			<div class="wynd-grid wynd-grid--browse">
				<?php
				while ( have_posts() ) {
					the_post();
					echo wynd_listing_card( get_the_ID() ); // phpcs:ignore WordPress.Security.EscapeOutput
				}
				?>
			</div>
			<?php wyndwares_pagination(); ?>
		<?php elseif ( ! $wynd_core ) : ?>
			<?php wyndwares_needs_core(); ?>
		<?php else : ?>
			<div class="empty">
				<h3><?php esc_html_e( 'Nothing matches those filters yet', 'wyndwares' ); ?></h3>
				<p><?php esc_html_e( 'Try a wider price range or another neighbourhood. Makers can often make something to order, so it’s worth asking one.', 'wyndwares' ); ?></p>
				<p><a class="btn btn--ghost" href="<?php echo esc_url( wyndwares_archive_base() ); ?>"><?php esc_html_e( 'Clear filters', 'wyndwares' ); ?></a> <a class="link-more" href="<?php echo esc_url( get_post_type_archive_link( 'wynd_maker' ) ); ?>"><?php esc_html_e( 'Browse makers', 'wyndwares' ); ?></a></p>
			</div>
		<?php endif; ?>

		<?php
		// Related links for crawl paths and buyers who want to wander.
		if ( $wynd_core && $wynd_term && 'wynd_craft' === $wynd_term->taxonomy ) :
			$wynd_sessions = wynd_upcoming_sessions( 3, $wynd_term->slug );
			if ( $wynd_sessions && ! wynd_has_filters() ) :
				?>
				<section class="related">
					<h2><?php /* translators: %s: craft */ echo esc_html( sprintf( __( '%s workshops coming up', 'wyndwares' ), $wynd_term->name ) ); ?></h2>
					<?php echo do_shortcode( '[wynd_workshops limit="3" craft="' . esc_attr( $wynd_term->slug ) . '"]' ); ?>
				</section>
			<?php endif; ?>
			<?php
			$wynd_makers = do_shortcode( '[wynd_makers limit="3" craft="' . esc_attr( $wynd_term->slug ) . '"]' );
			if ( $wynd_makers && ! wynd_has_filters() ) :
				?>
				<section class="related">
					<h2><?php /* translators: %s: craft */ echo esc_html( sprintf( __( 'Makers working in %s', 'wyndwares' ), wyndwares_lc( $wynd_term->name ) ) ); ?></h2>
					<?php echo $wynd_makers; // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</section>
			<?php endif; ?>
		<?php elseif ( $wynd_core && $wynd_term && 'wynd_area' === $wynd_term->taxonomy && ! wynd_has_filters() ) : ?>
			<?php $wynd_makers = do_shortcode( '[wynd_makers limit="6" area="' . esc_attr( $wynd_term->slug ) . '"]' ); ?>
			<?php if ( $wynd_makers ) : ?>
				<section class="related">
					<h2><?php /* translators: %s: area */ echo esc_html( sprintf( __( 'Makers based in %s', 'wyndwares' ), $wynd_term->name ) ); ?></h2>
					<?php echo $wynd_makers; // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</section>
			<?php endif; ?>
		<?php endif; ?>
	</section>
</div>

<?php
get_footer();
