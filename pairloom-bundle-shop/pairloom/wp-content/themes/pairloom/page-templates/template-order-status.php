<?php
/**
 * Template Name: Order status
 *
 * @package Pairloom
 */

get_header();
?>
<main id="main" class="pl-main">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/page-head', null, array( 'eyebrow' => __( 'Order status', 'pairloom' ) ) );
		?>
		<section class="pl-section pl-section--tight">
			<div class="pl-wrap pl-statuslayout">
				<div class="pl-statuslayout__main">
					<div class="pl-content entry-content"><?php the_content(); ?></div>
				</div>
				<aside class="pl-statuslayout__aside">
					<h2 class="pl-h3"><?php esc_html_e( 'What each step means', 'pairloom' ); ?></h2>
					<ol class="pl-steps-mini">
						<li><strong><?php esc_html_e( 'Order placed', 'pairloom' ); ?></strong> <?php esc_html_e( 'Payment received. A designer picks it up within one business day.', 'pairloom' ); ?></li>
						<li><strong><?php esc_html_e( 'Proof sent', 'pairloom' ); ?></strong> <?php esc_html_e( 'Your proof is ready. Approve it here or ask for changes.', 'pairloom' ); ?></li>
						<li><strong><?php esc_html_e( 'In the studio', 'pairloom' ); ?></strong> <?php esc_html_e( 'Being printed, bound or engraved, then packed.', 'pairloom' ); ?></li>
						<li><strong><?php esc_html_e( 'Shipped', 'pairloom' ); ?></strong> <?php esc_html_e( 'On its way with tracking. The digital half goes out on its own schedule.', 'pairloom' ); ?></li>
					</ol>
					<p class="pl-small"><?php esc_html_e( 'Need a hand?', 'pairloom' ); ?> <a href="mailto:<?php echo esc_attr( pairloom_mod( 'email' ) ); ?>"><?php echo esc_html( pairloom_mod( 'email' ) ); ?></a></p>
				</aside>
			</div>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
