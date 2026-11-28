<?php
/**
 * Template Name: Compare refills
 *
 * SEO angle: comparison ("best refillable cleaning products compared").
 *
 * @package Brimloop
 */

get_header();
?>
<div class="container page-wrap page-wrap--wide">
	<?php brimloop_breadcrumbs(); ?>
	<header class="landing-hero landing-hero--simple">
		<div>
			<p class="eyebrow"><?php esc_html_e( 'Side by side', 'brimloop' ); ?></p>
			<h1><?php the_title(); ?></h1>
			<p class="lede"><?php esc_html_e( 'Compare price, scent, format, refills per pack and plastic saved. Tick “Compare” on any product card to build your own table of up to four products.', 'brimloop' ); ?></p>
		</div>
	</header>

	<?php brimloop_render_feature( 'brimloop_compare', 'limit="4" tabs="1"' ); ?>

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
		<h2 id="guide-title"><?php esc_html_e( 'How to choose', 'brimloop' ); ?></h2>
		<div class="guide-card"><?php brimloop_the_icon( 'drop' ); ?><h3><?php esc_html_e( 'Pick your refill style', 'brimloop' ); ?></h3><p><?php esc_html_e( 'Tablets use the least packaging, pouches are quickest and concentrates go furthest on floors and laundry.', 'brimloop' ); ?></p></div>
		<div class="guide-card"><?php brimloop_the_icon( 'refresh' ); ?><h3><?php esc_html_e( 'Work out cost per bottle', 'brimloop' ); ?></h3><p><?php esc_html_e( 'Divide the price by refills per pack. Bigger packs and Refill Club bring the cost per bottle right down.', 'brimloop' ); ?></p></div>
		<div class="guide-card"><?php brimloop_the_icon( 'nose' ); ?><h3><?php esc_html_e( 'Choose a scent you love', 'brimloop' ); ?></h3><p><?php esc_html_e( 'You will smell it every day. Sensitive nose or little ones at home? Fragrance-free cleans just as well.', 'brimloop' ); ?></p></div>
	</section>
</div>
<?php
get_footer();
