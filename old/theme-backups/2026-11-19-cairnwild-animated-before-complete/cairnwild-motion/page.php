<?php
/**
 * Pages (including WooCommerce cart, checkout and account pages).
 *
 * @package Cairnwild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

$cw_is_flow = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() );
$cw_is_wc   = $cw_is_flow || ( function_exists( 'is_account_page' ) && is_account_page() );

while ( have_posts() ) :
	the_post();
	?>
	<?php if ( ! $cw_is_flow ) : ?>
		<header class="page-hero">
			<div class="wrap">
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</header>
	<?php endif; ?>

	<div class="wrap page-body" <?php echo $cw_is_flow ? 'style="padding-top:36px"' : ''; ?>>
		<?php
		if ( $cw_is_flow && function_exists( 'cairnwild_checkout_steps' ) ) {
			cairnwild_checkout_steps();
		}
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( $cw_is_wc ? 'entry-content entry-content--wide' : 'entry-content' ); ?>>
			<?php
			if ( has_post_thumbnail() && ! $cw_is_wc ) {
				the_post_thumbnail( 'large' );
			}
			the_content();
			wp_link_pages();
			?>
		</article>
		<?php
		if ( ! $cw_is_wc && ( comments_open() || get_comments_number() ) ) {
			comments_template();
		}
		?>
	</div>
	<?php
endwhile;

get_footer();
