<?php
/**
 * Not found.
 *
 * @package Vialane
 */

get_header();
get_template_part(
	'parts/page-head',
	null,
	array(
		'title' => __( 'This page is not here', 'vialane' ),
		'intro' => __( 'The address may have changed. Search, or start again from the home page.', 'vialane' ),
	)
);
?>
<div class="wrap page-body"><?php get_search_form(); ?><p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the home page', 'vialane' ); ?></a></p></div>
<?php
get_footer();
