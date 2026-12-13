<?php
/**
 * Template Name: Reviews
 *
 * @package Sayhold
 */

get_header();
?>
<main id="main" class="sh-main">
	<?php
	while ( have_posts() ) :
		the_post();
		sayhold_page_head( get_the_title(), sayhold_page_lede(), __( 'From people who gave one', 'sayhold' ) );
		?>
		<div class="sh-wrap sh-section--tight">
			<?php echo do_shortcode( '[sayhold_reviews per_page="12"]' ); ?>
			<p class="sh-hint sh-reviews-note"><?php esc_html_e( 'Reviews are left by customers after delivery. “Verified owner” means the reviewer bought the piece from us. We publish every review, good or bad, unless it breaks our content rules.', 'sayhold' ); ?></p>
		</div>
	<?php endwhile; ?>
</main>
<?php
get_footer();
