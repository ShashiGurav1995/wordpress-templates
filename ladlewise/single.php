<?php
/**
 * Article.
 *
 * @package Ladlewise
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	?>
<main id="main" class="cbt-page cbt-narrow">
	<article <?php post_class(); ?>>
		<header class="cbt-page-head"><h1><?php the_title(); ?></h1><p class="crb-small"><?php echo esc_html( get_the_date() ); ?>, <?php the_author(); ?></p></header>
		<?php the_post_thumbnail( 'large' ); ?>
		<div class="cbt-prose"><?php the_content(); ?></div>
		<?php wp_link_pages(); ?>
	</article>
	<?php
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}
	?>
</main>
	<?php
endwhile;
get_footer();
