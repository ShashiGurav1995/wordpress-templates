<?php
/**
 * Directory: cpk_resource.
 *
 * @package Papertuck
 */

get_header();
get_template_part(
	'parts/page-head',
	null,
	array(
		'title' => is_tax() ? single_term_title( '', false ) : post_type_archive_title( '', false ),
		'intro' => cpk_profile( 'intro.resource' ),
	)
);
?>
<div class="wrap page-body page-body--wide">
	<?php cpk_filters( 'cpk_resource' ); ?>
	<?php get_template_part( 'parts/archive', 'resource' ); ?>
	<?php if ( have_posts() ) : ?>
		<div class="cards cards--resource">
			<?php
			while ( have_posts() ) {
				the_post();
				get_template_part( 'parts/card', 'resource' );
			}
			?>
		</div>
		<?php papertuck_paging(); ?>
	<?php else : ?>
		<p class="cpk-empty"><?php esc_html_e( 'Nothing matches these filters. Remove one and try again.', 'papertuck' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
