<?php
/**
 * Lists of articles, search results and anything without its own template.
 *
 * @package Vialane
 */

get_header();
$vialane_title = is_search() ? sprintf( /* translators: %s: search words */ __( 'Results for “%s”', 'vialane' ), get_search_query() ) : ( is_home() ? get_the_title( (int) get_option( 'page_for_posts' ) ) : wp_strip_all_tags( get_the_archive_title() ) );
get_template_part(
	'parts/page-head',
	null,
	array(
		'title' => $vialane_title ? $vialane_title : __( 'Articles', 'vialane' ),
		'intro' => '',
	)
);
?>
<div class="wrap page-body page-body--wide">
	<?php if ( have_posts() ) : ?>
		<div class="posts">
			<?php
			while ( have_posts() ) {
				the_post();
				get_template_part( 'parts/card', 'post' );
			}
			?>
		</div>
		<?php vialane_paging(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found. Try other words.', 'vialane' ); ?></p>
		<?php get_search_form(); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
