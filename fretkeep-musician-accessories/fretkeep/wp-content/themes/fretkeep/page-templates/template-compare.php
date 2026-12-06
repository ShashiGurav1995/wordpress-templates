<?php
/**
 * Template Name: Compare gear
 *
 * SEO angle: comparison ("best guitar strings compared", "coated vs uncoated strings").
 *
 * @package Fretkeep
 */

get_header();
?>
<div class="container page-wrap page-wrap--wide">
	<?php fretkeep_breadcrumbs(); ?>
	<header class="landing-hero landing-hero--simple">
		<div>
			<p class="eyebrow"><?php esc_html_e( 'Side by side', 'fretkeep' ); ?></p>
			<h1><?php the_title(); ?></h1>
			<p class="lede"><?php esc_html_e( 'Compare price, rating, the instruments each product fits and the options it comes in. Tick “Compare” on any product card to build your own table of up to four products.', 'fretkeep' ); ?></p>
		</div>
	</header>

	<?php fretkeep_render_feature( 'fretkeep_compare', 'limit="4" tabs="1"' ); ?>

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
		<h2 id="guide-title"><?php esc_html_e( 'How to choose', 'fretkeep' ); ?></h2>
		<div class="guide-card"><?php fretkeep_the_icon( 'strings' ); ?><h3><?php esc_html_e( 'Start with the gauge you have', 'fretkeep' ); ?></h3><p><?php esc_html_e( 'Your guitar was set up for the strings on it now. Change one step at a time: lighter for easier bends, heavier for a fuller sound and steadier tuning.', 'fretkeep' ); ?></p></div>
		<div class="guide-card"><?php fretkeep_the_icon( 'clock' ); ?><h3><?php esc_html_e( 'Coated or uncoated', 'fretkeep' ); ?></h3><p><?php esc_html_e( 'Coated strings cost more but last about three times longer, which suits players who sweat or play every day. Uncoated sets sound a little brighter for the first few weeks.', 'fretkeep' ); ?></p></div>
		<div class="guide-card"><?php fretkeep_the_icon( 'hand' ); ?><h3><?php esc_html_e( 'Handmade or everyday', 'fretkeep' ); ?></h3><p><?php esc_html_e( 'Handmade picks, slides and straps feel and sound different from piece to piece. Everyday gear is identical every time, which matters if you lose picks mid-set.', 'fretkeep' ); ?></p></div>
	</section>
</div>
<?php
get_footer();
