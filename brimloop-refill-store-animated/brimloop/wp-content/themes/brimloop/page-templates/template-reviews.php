<?php
/**
 * Template Name: Reviews hub
 *
 * SEO angle: reviews ("eco cleaning products reviews").
 *
 * @package Brimloop
 */

get_header();
?>
<div class="container page-wrap page-wrap--wide">
	<?php brimloop_breadcrumbs(); ?>
	<header class="landing-hero landing-hero--simple">
		<div>
			<p class="eyebrow"><?php esc_html_e( 'Verified customer reviews', 'brimloop' ); ?></p>
			<h1><?php the_title(); ?></h1>
			<p class="lede"><?php esc_html_e( 'Honest reviews from real homes. Every rating is published, good and bad, and we reply to the ones where we can do better.', 'brimloop' ); ?></p>
		</div>
	</header>

	<?php brimloop_render_feature( 'brimloop_reviews', 'per_page="12"' ); ?>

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
