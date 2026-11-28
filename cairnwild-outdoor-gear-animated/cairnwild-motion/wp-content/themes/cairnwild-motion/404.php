<?php
/**
 * 404.
 *
 * @package Cairnwild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<section class="hero" style="padding:90px 0">
	<div class="wrap" style="max-width:720px;text-align:center">
		<span class="eyebrow"><?php esc_html_e( 'Error 404', 'cairnwild' ); ?></span>
		<h1><?php esc_html_e( 'Looks like the trail ends here.', 'cairnwild' ); ?></h1>
		<p class="lede" style="margin:0 auto 28px"><?php esc_html_e( 'The page moved or never existed. Search for the gear you were after, or follow a cairn back home.', 'cairnwild' ); ?></p>
		<div style="display:flex;justify-content:center;margin-bottom:24px"><?php cairnwild_search_form( '404' ); ?></div>
		<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the trailhead', 'cairnwild' ); ?></a>
	</div>
</section>
<?php
get_footer();
