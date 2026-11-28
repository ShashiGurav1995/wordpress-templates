<?php
/**
 * Template Name: Kit reviews hub
 *
 * SEO angle: reviews ("best hobby kits for adults reviews").
 *
 * @package Benchwren
 */

get_header();
?>
<div class="container page-wrap page-wrap--wide">
	<?php benchwren_breadcrumbs(); ?>
	<header class="landing-hero landing-hero--simple">
		<div>
			<p class="eyebrow"><?php esc_html_e( 'Verified builder reviews', 'benchwren' ); ?></p>
			<h1><?php the_title(); ?></h1>
			<p class="lede"><?php esc_html_e( 'Honest reviews from people who finished (or got stuck on) our kits. Every rating is published, good and bad, and we reply to the tricky ones.', 'benchwren' ); ?></p>
		</div>
	</header>

	<?php benchwren_render_feature( 'benchwren_reviews', 'per_page="12"' ); ?>

	<?php
	while ( have_posts() ) :
		the_post();
		if ( get_the_content() ) {
			echo '<div class="entry-content">';
			the_content();
			echo '</div>';
		}
	endwhile;
	?>
</div>
<?php
get_footer();
