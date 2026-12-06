<?php
/**
 * Template Name: Reviews hub
 *
 * @package Fettlebox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

while ( have_posts() ) :
	the_post();
	?>
	<header class="page-head page-head--grid">
		<div class="wrap">
			<?php fettlebox_breadcrumbs(); ?>
			<h1><?php the_title(); ?></h1>
			<p class="lede"><?php echo esc_html( has_excerpt() ? get_the_excerpt() : __( 'From people who fitted the part, including whether it fixed the problem.', 'fettlebox' ) ); ?></p>
		</div>
	</header>
	<div class="wrap" style="padding-bottom:72px">
		<?php if ( get_the_content() ) : ?>
			<div class="entry-content" style="margin-bottom:28px"><?php the_content(); ?></div>
		<?php endif; ?>
		<?php echo shortcode_exists( 'fettlebox_reviews' ) ? do_shortcode( '[fettlebox_reviews]' ) : ''; ?>
	</div>
	<?php
endwhile;
get_footer();
