<?php
/**
 * Template Name: Compare kits
 *
 * SEO angle: comparison ("wooden mechanical model kit comparison").
 *
 * @package Benchwren
 */

get_header();
?>
<div class="container page-wrap page-wrap--wide">
	<?php benchwren_breadcrumbs(); ?>
	<header class="landing-hero landing-hero--simple">
		<div>
			<p class="eyebrow"><?php esc_html_e( 'Side by side', 'benchwren' ); ?></p>
			<h1><?php the_title(); ?></h1>
			<p class="lede"><?php esc_html_e( 'Compare price, skill level, build time, piece count and finished size. Tick “Compare” on any kit card to build your own table of up to four kits.', 'benchwren' ); ?></p>
		</div>
	</header>

	<?php benchwren_render_feature( 'benchwren_compare', 'limit="4" tabs="1"' ); ?>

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

	<section class="guide-grid" aria-labelledby="guide-title">
		<h2 id="guide-title"><?php esc_html_e( 'How to choose', 'benchwren' ); ?></h2>
		<div class="guide-card"><?php benchwren_the_icon( 'level' ); ?><h3><?php esc_html_e( 'Pick the skill level first', 'benchwren' ); ?></h3><p><?php esc_html_e( 'A finished First build beats an abandoned Master bench kit. Step up on your next one.', 'benchwren' ); ?></p></div>
		<div class="guide-card"><?php benchwren_the_icon( 'clock' ); ?><h3><?php esc_html_e( 'Be honest about time', 'benchwren' ); ?></h3><p><?php esc_html_e( 'Our build times are for a first-timer working carefully. Plan two or three sittings for anything over 8 hours.', 'benchwren' ); ?></p></div>
		<div class="guide-card"><?php benchwren_the_icon( 'wrench' ); ?><h3><?php esc_html_e( 'Check the tool list', 'benchwren' ); ?></h3><p><?php esc_html_e( 'Most kits include everything. Where they do not, the product page lists what to add.', 'benchwren' ); ?></p></div>
	</section>
</div>
<?php
get_footer();
