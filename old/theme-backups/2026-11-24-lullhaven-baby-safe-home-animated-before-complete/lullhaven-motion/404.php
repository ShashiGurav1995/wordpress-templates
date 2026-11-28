<?php
/**
 * 404.
 *
 * @package Lullhaven
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="lh-container lh-404">
	<?php echo lullhaven_mark( 88 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<h1><?php esc_html_e( 'This page is having a nap.', 'lullhaven-motion' ); ?></h1>
	<p><?php esc_html_e( 'We couldn’t find what you were looking for. Try a search, or start with one of our favourites.', 'lullhaven-motion' ); ?></p>
	<?php get_search_form(); ?>
	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
		<p><a class="button lh-btn lh-btn--primary" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Browse the shop', 'lullhaven-motion' ); ?></a></p>
	<?php endif; ?>
</div>
<?php
get_footer();
