<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$fb_wide = function_exists( 'is_woocommerce' ) && ( is_cart() || is_checkout() || is_account_page() );
?>
<div class="wrap woo">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<h1 class="title"><?php the_title(); ?></h1>
		<div class="entry<?php echo $fb_wide ? ' entry--wide' : ''; ?>"><?php the_content(); ?></div>
	<?php endwhile; ?>
</div>
<?php
get_footer();
