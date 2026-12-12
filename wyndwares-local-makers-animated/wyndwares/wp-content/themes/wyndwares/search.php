<?php
/**
 * Search results: listings, makers and articles, grouped.
 *
 * @package Wyndwares
 */

get_header();

$wynd_groups = array(
	'wynd_listing' => array(),
	'wynd_maker'   => array(),
	'other'        => array(),
);
while ( have_posts() ) {
	the_post();
	$wynd_type = get_post_type();
	$wynd_groups[ isset( $wynd_groups[ $wynd_type ] ) ? $wynd_type : 'other' ][] = get_the_ID();
}
?>
<header class="page-head">
	<div class="wrap">
		<?php wyndwares_breadcrumbs(); ?>
		<h1><?php /* translators: %s: query */ echo esc_html( sprintf( __( 'Results for “%s”', 'wyndwares' ), get_search_query() ) ); ?></h1>
		<?php get_search_form(); ?>
	</div>
</header>

<div class="wrap section section--flush">
	<?php if ( ! have_posts() ) : ?>
		<div class="empty">
			<h2><?php esc_html_e( 'No matches', 'wyndwares' ); ?></h2>
			<p><?php esc_html_e( 'Try a broader word, like “bowl” instead of “salad bowl”, or browse by craft.', 'wyndwares' ); ?></p>
		</div>
	<?php endif; ?>

	<?php if ( $wynd_groups['wynd_listing'] && wyndwares_core() ) : ?>
		<section class="related">
			<h2><?php esc_html_e( 'Listings', 'wyndwares' ); ?></h2>
			<div class="wynd-grid">
				<?php
				foreach ( $wynd_groups['wynd_listing'] as $wynd_id ) {
					echo wynd_listing_card( $wynd_id ); // phpcs:ignore WordPress.Security.EscapeOutput
				}
				?>
			</div>
			<p><a class="link-more" href="<?php echo esc_url( wynd_browse_url( array( 'q' => get_search_query() ) ) ); ?>"><?php esc_html_e( 'Filter these results', 'wyndwares' ); ?></a></p>
		</section>
	<?php endif; ?>

	<?php if ( $wynd_groups['wynd_maker'] && wyndwares_core() ) : ?>
		<section class="related">
			<h2><?php esc_html_e( 'Makers', 'wyndwares' ); ?></h2>
			<div class="wynd-grid wynd-grid--makers">
				<?php
				foreach ( $wynd_groups['wynd_maker'] as $wynd_id ) {
					echo wynd_maker_card( $wynd_id ); // phpcs:ignore WordPress.Security.EscapeOutput
				}
				?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $wynd_groups['other'] ) : ?>
		<section class="related">
			<h2><?php esc_html_e( 'Guides and pages', 'wyndwares' ); ?></h2>
			<div class="post-grid">
				<?php
				foreach ( $wynd_groups['other'] as $wynd_id ) {
					wyndwares_post_card( $wynd_id );
				}
				?>
			</div>
		</section>
	<?php endif; ?>

	<?php wyndwares_pagination(); ?>
</div>
<?php
get_footer();
