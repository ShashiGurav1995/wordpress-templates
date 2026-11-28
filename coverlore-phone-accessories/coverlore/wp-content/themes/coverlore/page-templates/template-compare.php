<?php
/**
 * Template Name: Compare cases
 *
 * SEO angle: comparison ("best phone cases compared", "slim vs rugged phone case").
 *
 * @package Coverlore
 */

get_header();
?>
<div class="container page-wrap page-wrap--wide">
	<?php coverlore_breadcrumbs(); ?>
	<header class="landing-hero landing-hero--simple">
		<div>
			<p class="eyebrow"><?php esc_html_e( 'Side by side', 'coverlore' ); ?></p>
			<h1><?php the_title(); ?></h1>
			<p class="lede"><?php esc_html_e( 'Compare price, fit, style, drop protection and recycled content. Tick “Compare” on any product card to build your own table of up to four products.', 'coverlore' ); ?></p>
		</div>
	</header>

	<?php coverlore_render_feature( 'coverlore_compare', 'limit="4" tabs="1"' ); ?>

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
		<h2 id="guide-title"><?php esc_html_e( 'How to choose', 'coverlore' ); ?></h2>
		<div class="guide-card"><?php coverlore_the_icon( 'phone' ); ?><h3><?php esc_html_e( 'Match how you carry it', 'coverlore' ); ?></h3><p><?php esc_html_e( 'Pockets and small bags suit slim cases. Busy hands, bikes and building sites need a rugged case drop-tested to 16 ft or more.', 'coverlore' ); ?></p></div>
		<div class="guide-card"><?php coverlore_the_icon( 'magnet' ); ?><h3><?php esc_html_e( 'Check for a magnet ring', 'coverlore' ); ?></h3><p><?php esc_html_e( 'If you use MagSafe or Qi2 chargers, wallets or grips, choose a case with a built-in magnet ring so they snap on firmly.', 'coverlore' ); ?></p></div>
		<div class="guide-card"><?php coverlore_the_icon( 'pen' ); ?><h3><?php esc_html_e( 'Decide if you want it personal', 'coverlore' ); ?></h3><p><?php esc_html_e( 'Initials and names print on most everyday and clear cases. For a photo or a full design, book a free Case Studio session.', 'coverlore' ); ?></p></div>
	</section>
</div>
<?php
get_footer();
