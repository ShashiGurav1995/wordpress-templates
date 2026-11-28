<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); ?>
<article <?php post_class( 'single-post' ); ?>>
	<header class="single-hero"><div class="wrap single-hero__inner">
		<span class="eyebrow"><?php echo esc_html( get_the_category() ? get_the_category()[0]->name : __( 'Journal', 'luma-lore' ) ); ?> · <?php echo esc_html( get_the_date() ); ?></span>
		<h1><?php the_title(); ?></h1>
		<?php if ( has_excerpt() ) : ?><p class="single-hero__lede"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
	</div></header>
	<?php if ( has_post_thumbnail() ) : ?><div class="wrap single-photo"><?php the_post_thumbnail( 'large' ); ?></div><?php endif; ?>
	<div class="wrap entry-content single-content"><?php the_content(); ?></div>
	<footer class="wrap single-footer">
		<a class="text-link" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/' ) ); ?>">&larr; <?php esc_html_e( 'Back to the journal', 'luma-lore' ); ?></a>
		<?php $next = get_previous_post(); if ( $next ) : ?><a class="text-link" href="<?php echo esc_url( get_permalink( $next ) ); ?>"><?php echo esc_html( get_the_title( $next ) ); ?> &rarr;</a><?php endif; ?>
	</footer>
</article>
<section class="section section--soft"><div class="wrap single-cta"><div><span class="eyebrow"><?php esc_html_e( 'Feeling inspired?', 'luma-lore' ); ?></span><h2 class="section-title"><?php esc_html_e( 'Make it theirs.', 'luma-lore' ); ?></h2></div><div class="hero-actions"><a class="button button--dark" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Shop keepsakes →', 'luma-lore' ); ?></a><a class="button button--line" href="<?php echo esc_url( home_url( '/gift-concierge/' ) ); ?>"><?php esc_html_e( 'Get gift help', 'luma-lore' ); ?></a></div></div></section>
<?php endwhile; ?>
<?php get_footer(); ?>
