<?php
/* Journal (posts page): the parent's index.php prints post content without titles or links. */
get_header(); ?>
<section class="section"><div class="wrap"><span class="eyebrow">Notes from the keepsake table</span><h1 class="section-title"><?php echo esc_html( get_the_title( get_option( 'page_for_posts' ) ) ?: __( 'Journal', 'luma-lore-motion' ) ); ?></h1>
<div class="journal-list">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
<article <?php post_class(); ?>><span class="eyebrow"><?php echo esc_html( get_the_date() ); ?></span><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?><a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read the note', 'luma-lore-motion' ); ?> &rarr;</a></article>
<?php endwhile; the_posts_pagination(); else : ?>
<p><?php esc_html_e( 'New notes are on their way.', 'luma-lore-motion' ); ?></p>
<?php endif; ?>
</div></div></section>
<?php get_footer();
