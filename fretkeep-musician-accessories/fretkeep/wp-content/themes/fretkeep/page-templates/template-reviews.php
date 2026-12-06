<?php
/**
 * Template Name: Reviews hub
 *
 * SEO angle: reviews ("guitar string reviews", "guitar accessories reviews").
 *
 * @package Fretkeep
 */

get_header();
?>
<div class="container page-wrap page-wrap--wide">
	<?php fretkeep_breadcrumbs(); ?>
	<header class="landing-hero landing-hero--simple">
		<div>
			<p class="eyebrow"><?php esc_html_e( 'Verified customer reviews', 'fretkeep' ); ?></p>
			<h1><?php the_title(); ?></h1>
			<p class="lede"><?php esc_html_e( 'Honest reviews from people who play the gear. Every rating is published, good and bad, and we reply to the ones where we can do better.', 'fretkeep' ); ?></p>
		</div>
	</header>

	<?php fretkeep_render_feature( 'fretkeep_reviews', 'per_page="12"' ); ?>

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
