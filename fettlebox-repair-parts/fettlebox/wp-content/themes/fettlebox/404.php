<?php
/**
 * Not found.
 *
 * @package Fettlebox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<div class="wrap wrap--narrow not-found">
	<p class="not-found__code" aria-hidden="true">404</p>
	<h1><?php esc_html_e( 'This page has gone missing', 'fettlebox' ); ?></h1>
	<p class="lede"><?php esc_html_e( 'The link may be old, or the part may have been replaced by a newer number. Look it up by your appliance model instead.', 'fettlebox' ); ?></p>
	<?php get_template_part( 'template-parts/model-finder', null, array( 'id' => 'nf' ) ); ?>
	<p style="margin-top:24px"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the home page', 'fettlebox' ); ?></a></p>
</div>
<?php
get_footer();
