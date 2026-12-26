<?php
/**
 * Not found.
 *
 * @package Nearvein
 */

get_header();
get_template_part(
	'parts/page-head',
	null,
	array(
		'title' => __( 'This page is not here', 'nearvein' ),
		'intro' => __( 'The address may have changed. Search, or start again from the home page.', 'nearvein' ),
	)
);
?>
<div class="wrap page-body"><?php get_search_form(); ?><p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the home page', 'nearvein' ); ?></a></p></div>
<?php
get_footer();
