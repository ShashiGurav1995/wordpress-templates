<?php
/**
 * Not found.
 *
 * @package Papertuck
 */

get_header();
get_template_part(
	'parts/page-head',
	null,
	array(
		'title' => __( 'This page is not here', 'papertuck' ),
		'intro' => __( 'The address may have changed. Search, or start again from the home page.', 'papertuck' ),
	)
);
?>
<div class="wrap page-body"><?php get_search_form(); ?><p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the home page', 'papertuck' ); ?></a></p></div>
<?php
get_footer();
