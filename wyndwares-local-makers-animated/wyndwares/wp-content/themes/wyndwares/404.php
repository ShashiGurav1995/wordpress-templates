<?php
/**
 * Not found.
 *
 * @package Wyndwares
 */

get_header();
?>
<section class="wrap section lost">
	<div class="lost__copy">
		<?php echo wyndwares_plate( __( 'Dead end', 'wyndwares' ), '', 'plate--big' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<h1><?php esc_html_e( 'This lane doesn’t go anywhere', 'wyndwares' ); ?></h1>
		<p><?php esc_html_e( 'The page may have moved, or the listing may have sold. Search for it, or head back to the main streets.', 'wyndwares' ); ?></p>
		<?php get_search_form(); ?>
		<p class="lost__links">
			<a class="btn btn--primary" href="<?php echo esc_url( wyndwares_core() ? wynd_browse_url() : home_url( '/' ) ); ?>"><?php esc_html_e( 'Browse everything', 'wyndwares' ); ?></a>
			<a class="link-more" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the home page', 'wyndwares' ); ?></a>
		</p>
	</div>
</section>
<?php
get_footer();
