<?php
/**
 * Not found.
 *
 * @package Noonfold
 */

get_header();
get_template_part(
	'parts/page-head',
	null,
	array(
		'title' => __( 'This page is not here', 'noonfold' ),
		'intro' => __( 'The address may have changed. Search, or start again from the home page.', 'noonfold' ),
	)
);
?>
<div class="wrap page-body"><?php get_search_form(); ?><p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the home page', 'noonfold' ); ?></a></p></div>
<?php
get_footer();
