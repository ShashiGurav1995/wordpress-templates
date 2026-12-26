<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); ?>
<article <?php post_class( 'single-post' ); ?>>
	<header class="page-hero page-hero--post"><div class="wrap narrow">
		<a class="text-link" href="<?php echo esc_url( hearth_hollow_page_url( 'journal' ) ); ?>">&larr; <?php esc_html_e( 'Journal', 'hearth-hollow' ); ?></a>
		<h1><?php the_title(); ?></h1>
		<p class="post-meta"><?php echo esc_html( get_the_date() ); ?> · <?php echo esc_html( sprintf( __( '%d min read', 'hearth-hollow' ), hearth_hollow_reading_time( get_the_ID() ) ) ); ?></p>
	</div></header>
	<div class="wrap narrow">
		<figure class="post-hero-image"><?php echo hearth_hollow_post_image( get_the_ID(), get_the_ID(), 'full' ); // phpcs:ignore ?></figure>
		<div class="entry-content"><?php the_content(); wp_link_pages(); ?></div>
		<?php if ( has_tag() ) : ?><p class="post-tags"><?php the_tags( '', ' ' ); ?></p><?php endif; ?>
		<aside class="hearth-note post-cta"><strong><?php esc_html_e( 'Taste it yourself', 'hearth-hollow' ); ?></strong><?php esc_html_e( 'Book a free tasting and we will help you pick a coffee or tea to try next.', 'hearth-hollow' ); ?> <a href="<?php echo esc_url( hearth_hollow_page_url( 'tasting-table' ) ); ?>"><?php esc_html_e( 'Book a tasting →', 'hearth-hollow' ); ?></a></aside>
		<nav class="post-nav" aria-label="<?php esc_attr_e( 'More stories', 'hearth-hollow' ); ?>">
			<div><?php previous_post_link( '%link', '<small>' . esc_html__( 'Previous', 'hearth-hollow' ) . '</small>%title' ); ?></div>
			<div><?php next_post_link( '%link', '<small>' . esc_html__( 'Next', 'hearth-hollow' ) . '</small>%title' ); ?></div>
		</nav>
		<?php if ( comments_open() || get_comments_number() ) comments_template(); ?>
	</div>
</article>
<?php endwhile; ?>
<?php get_footer(); ?>
