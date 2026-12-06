<?php
/**
 * Default page.
 *
 * @package Fettlebox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

$fb_is_wc = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );

while ( have_posts() ) :
	the_post();
	?>
	<header class="page-head<?php echo $fb_is_wc ? '' : ' page-head--grid'; ?>">
		<div class="wrap">
			<?php fettlebox_breadcrumbs(); ?>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() && ! $fb_is_wc ) : ?>
				<p class="lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</div>
	</header>
	<div class="wrap<?php echo $fb_is_wc ? ' woo-page' : ' wrap--narrow'; ?>" style="padding-bottom:72px">
		<div class="entry-content">
			<?php
			the_content();
			wp_link_pages();
			?>
		</div>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</div>
	<?php
endwhile;

get_footer();
