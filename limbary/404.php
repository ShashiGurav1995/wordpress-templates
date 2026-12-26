<?php
/**
 * Not found.
 *
 * @package Limbary
 */

get_header();
get_template_part(
	'parts/page-head',
	null,
	array(
		'title' => __( 'This page is not here', 'limbary' ),
		'intro' => __( 'The address may have changed. Search, or start again from the home page.', 'limbary' ),
	)
);
?>
<div class="wrap page-body"><?php get_search_form(); ?><p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the home page', 'limbary' ); ?></a></p></div>
<?php
get_footer();
