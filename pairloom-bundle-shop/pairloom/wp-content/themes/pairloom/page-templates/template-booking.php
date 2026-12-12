<?php
/**
 * Template Name: Booking
 *
 * @package Pairloom
 */

get_header();
?>
<main id="main" class="pl-main">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/page-head', null, array( 'eyebrow' => __( 'Free, with a real designer', 'pairloom' ) ) );
		?>
		<section class="pl-section pl-section--tight">
			<div class="pl-wrap pl-booklayout">
				<div class="pl-booklayout__main">
					<div class="pl-content entry-content"><?php the_content(); ?></div>
				</div>
				<aside class="pl-booklayout__aside">
					<figure class="pl-booklayout__img"><img src="<?php echo esc_url( pairloom_img( 'delight.jpg' ) ); ?>" alt="<?php esc_attr_e( 'A person smiling as they open a gift box', 'pairloom' ); ?>" loading="lazy" width="640" height="480"></figure>
					<h2 class="pl-h3"><?php esc_html_e( 'What we can help with', 'pairloom' ); ?></h2>
					<ul class="pl-ticks">
						<li><?php esc_html_e( 'Choosing the right Pair for the person and the day', 'pairloom' ); ?></li>
						<li><?php esc_html_e( 'Wording a message that sounds like you', 'pairloom' ); ?></li>
						<li><?php esc_html_e( 'Recording or cleaning up a voice note', 'pairloom' ); ?></li>
						<li><?php esc_html_e( 'Planning team and event orders', 'pairloom' ); ?></li>
					</ul>
					<p class="pl-small"><?php pairloom_the_icon( 'calendar', 16 ); ?> <?php esc_html_e( 'Calls run Monday to Saturday, 10:00–17:00 store time. You get a confirmation email with a calendar file.', 'pairloom' ); ?></p>
				</aside>
			</div>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
