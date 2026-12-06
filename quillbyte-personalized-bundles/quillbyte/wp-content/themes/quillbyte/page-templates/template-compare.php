<?php
/**
 * Template Name: Compare bundles
 *
 * SEO angle: comparison ("star map vs soundwave print", "best personalised gift for a new baby").
 *
 * @package Quillbyte
 */

get_header();
?>
<div class="container page-wrap page-wrap--wide">
	<?php quillbyte_breadcrumbs(); ?>
	<header class="landing-hero landing-hero--simple">
		<div>
			<h1><?php the_title(); ?></h1>
			<p class="lede"><?php esc_html_e( 'See price, what they hold, what they play, proofs, making time and rating in one table. Tick "Compare" on any bundle in the shop to build your own table of up to four.', 'quillbyte' ); ?></p>
		</div>
	</header>

	<?php quillbyte_render_feature( 'quillbyte_compare', 'limit="4" tabs="1"' ); ?>
	<?php quillbyte_page_content(); ?>

	<section class="guide-grid" aria-labelledby="guide-title">
		<h2 id="guide-title"><?php esc_html_e( 'How to choose', 'quillbyte' ); ?></h2>
		<div class="guide-card">
			<?php quillbyte_the_icon( 'calendar' ); ?>
			<h3><?php esc_html_e( 'Start from the date', 'quillbyte' ); ?></h3>
			<p><?php esc_html_e( 'Days away? Pick a digital-only gift and schedule it for the morning. Two weeks or more leaves time for a proof and a handmade keepsake.', 'quillbyte' ); ?></p>
		</div>
		<div class="guide-card">
			<?php quillbyte_the_icon( 'wave' ); ?>
			<h3><?php esc_html_e( 'Voice or picture?', 'quillbyte' ); ?></h3>
			<p><?php esc_html_e( 'Soundwave prints and talking books keep a voice. Star maps and photo books keep a place and a moment. Both play on any phone.', 'quillbyte' ); ?></p>
		</div>
		<div class="guide-card">
			<?php quillbyte_the_icon( 'box' ); ?>
			<h3><?php esc_html_e( 'Keepsake or heirloom', 'quillbyte' ); ?></h3>
			<p><?php esc_html_e( 'Keepsake bundles are made to be displayed. Heirloom bundles use solid wood, brass and cloth binding, and arrive in a box built to be kept.', 'quillbyte' ); ?></p>
		</div>
	</section>
</div>
<?php
get_footer();
