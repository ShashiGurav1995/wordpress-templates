<?php
/**
 * Lists of articles, search results and anything without its own template.
 *
 * @package Papertuck
 */

get_header();
$papertuck_title = is_search() ? sprintf( /* translators: %s: search words */ __( 'Results for “%s”', 'papertuck' ), get_search_query() ) : ( is_home() ? get_the_title( (int) get_option( 'page_for_posts' ) ) : wp_strip_all_tags( get_the_archive_title() ) );
get_template_part(
	'parts/page-head',
	null,
	array(
		'title' => $papertuck_title ? $papertuck_title : __( 'Articles', 'papertuck' ),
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
		<?php papertuck_paging(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found. Try other words.', 'papertuck' ); ?></p>
		<?php get_search_form(); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
