<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); $cat = get_the_category(); ?>
<article <?php post_class( 'journal-single' ); ?>>
	<header class="wrap journal-single__head"><a class="text-link" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>">&larr; <?php esc_html_e( 'Journal', 'hearth-hollow' ); ?></a><span class="eyebrow"><?php echo esc_html( ( $cat ? $cat[0]->name . ' · ' : '' ) . get_the_date() ); ?></span><h1><?php the_title(); ?></h1></header>
	<?php if ( has_post_thumbnail() ) : ?><div class="wrap journal-single__image"><?php the_post_thumbnail( 'large' ); ?></div><?php endif; ?>
	<div class="wrap entry-content"><?php the_content(); ?></div>
	<footer class="wrap journal-single__foot"><div class="hearth-note"><strong><?php esc_html_e( 'Want a hand choosing?', 'hearth-hollow' ); ?></strong><?php esc_html_e( 'Book a free fifteen-minute tasting and we will match a coffee or tea to how you brew.', 'hearth-hollow' ); ?> <a href="<?php echo esc_url( home_url( '/tasting-table/' ) ); ?>"><?php esc_html_e( 'Book a tasting →', 'hearth-hollow' ); ?></a></div><?php the_post_navigation( array( 'prev_text' => '&larr; %title', 'next_text' => '%title &rarr;' ) ); ?></footer>
</article>
<?php endwhile; ?>
<?php get_footer(); ?>
