<?php
/**
 * Template Name: Book a session
 *
 * @package Sayhold
 */

get_header();
?>
<main id="main" class="sh-main">
	<?php
	while ( have_posts() ) :
		the_post();
		sayhold_page_head( get_the_title(), sayhold_page_lede(), __( 'Recording sessions', 'sayhold' ) );
		?>
		<div class="sh-wrap sh-section--tight sh-booklayout">
			<div class="sh-booklayout__main">
				<?php echo do_shortcode( '[sayhold_booking]' ); ?>
			</div>
			<aside class="sh-booklayout__aside">
				<div class="sh-panel">
					<h2 class="sh-h3"><?php esc_html_e( 'What happens on the call', 'sayhold' ); ?></h2>
					<ul class="sh-ticks">
						<li><?php sayhold_the_icon( 'check', 16 ); ?><?php esc_html_e( 'We talk through who it is for and what you want them to hear.', 'sayhold' ); ?></li>
						<li><?php sayhold_the_icon( 'check', 16 ); ?><?php esc_html_e( 'We record a couple of takes with you, on video or audio.', 'sayhold' ); ?></li>
						<li><?php sayhold_the_icon( 'check', 16 ); ?><?php esc_html_e( 'We tidy the best one and put it on your Say page within two working days.', 'sayhold' ); ?></li>
					</ul>
				</div>
				<div class="sh-panel sh-panel--bone">
					<h2 class="sh-h3"><?php esc_html_e( 'Good to know', 'sayhold' ); ?></h2>
					<p><?php esc_html_e( 'Sessions run on a video call link we email you. You can book before or after ordering; add your order number if you have one.', 'sayhold' ); ?></p>
					<p><?php esc_html_e( 'Need to move it? Use the cancel link in your confirmation and book a new time.', 'sayhold' ); ?></p>
				</div>
			</aside>
		</div>
	<?php endwhile; ?>
</main>
<?php
get_footer();
