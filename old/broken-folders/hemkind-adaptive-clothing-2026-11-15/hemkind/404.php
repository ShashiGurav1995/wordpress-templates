<?php
/**
 * 404 template.
 *
 * @package Hemkind
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="section">
	<div class="wrap not-found">
		<div class="not-found-art" aria-hidden="true"><?php echo hemkind_illustration( 'bag', 1 ); // phpcs:ignore ?></div>
		<div>
			<span class="eyebrow"><?php esc_html_e( 'Error 404', 'hemkind' ); ?></span>
			<h1 class="section-title"><?php esc_html_e( 'This page has slipped off the hanger.', 'hemkind' ); ?></h1>
			<p><?php esc_html_e( 'The link may be old or mistyped. These might help:', 'hemkind' ); ?></p>
			<p class="hero-actions">
				<a class="button button--dark" href="<?php echo esc_url( hemkind_shop_url() ); ?>"><?php esc_html_e( 'Go to the shop', 'hemkind' ); ?></a>
				<a class="button" href="<?php echo esc_url( hemkind_url( 'track' ) ); ?>"><?php esc_html_e( 'Track an order', 'hemkind' ); ?></a>
			</p>
		</div>
	</div>
</section>
<?php
get_footer();
