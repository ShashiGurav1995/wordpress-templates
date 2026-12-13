<?php
/**
 * Not found.
 *
 * @package Spotwren
 */

get_header();
?>
<section class="not-found wrap">
	<h1 data-reveal>4<span style="color:var(--blue)">P</span>4</h1>
	<p class="lede" style="margin-inline:auto"><?php esc_html_e( 'This spot is empty. The page may have moved, or the listing was taken down.', 'spotwren' ); ?></p>
	<p><a class="btn btn--primary" href="<?php echo esc_url( function_exists( 'spw_page_url' ) ? get_post_type_archive_link( 'spw_space' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Find parking', 'spotwren' ); ?></a></p>
</section>
<?php
get_footer();
