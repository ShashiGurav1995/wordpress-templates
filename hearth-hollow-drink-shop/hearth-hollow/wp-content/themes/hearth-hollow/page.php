<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); ?>
<div class="wrap woo-page<?php echo ( function_exists( 'is_woocommerce' ) && ( is_cart() || is_checkout() || is_account_page() ) ) ? '' : ' content-page'; ?>">
	<article <?php post_class(); ?>>
		<h1><?php the_title(); ?></h1>
		<div class="entry-content"><?php the_content(); ?></div>
	</article>
</div>
<?php endwhile; ?>
<?php get_footer(); ?>
