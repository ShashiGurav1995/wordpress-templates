<?php
/**
 * Template Name: Order status
 *
 * @package Sayhold
 */

get_header();
?>
<main id="main" class="sh-main">
	<?php
	while ( have_posts() ) :
		the_post();
		sayhold_page_head( get_the_title(), sayhold_page_lede() );
		?>
		<div class="sh-wrap sh-wrap--mid sh-section--tight">
			<?php echo do_shortcode( '[sayhold_order_status]' ); ?>
			<div class="sh-statushelp">
				<div><?php sayhold_the_icon( 'eye', 22 ); ?><h2 class="sh-h3"><?php esc_html_e( 'Proof sent', 'sayhold' ); ?></h2><p><?php esc_html_e( 'Check the engraving and approve it, or ask for changes. We only start making once you approve.', 'sayhold' ); ?></p></div>
				<div><?php sayhold_the_icon( 'pen', 22 ); ?><h2 class="sh-h3"><?php esc_html_e( 'In the workshop', 'sayhold' ); ?></h2><p><?php esc_html_e( 'The studio is making your piece. You can still add or change the recording on its Say page.', 'sayhold' ); ?></p></div>
				<div><?php sayhold_the_icon( 'truck', 22 ); ?><h2 class="sh-h3"><?php esc_html_e( 'Shipped', 'sayhold' ); ?></h2><p><?php esc_html_e( 'Tracking appears here and in your email. Questions? Reply to any order email.', 'sayhold' ); ?></p></div>
			</div>
		</div>
	<?php endwhile; ?>
</main>
<?php
get_footer();
