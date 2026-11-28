<?php get_header(); ?>
<section class="woo-page"><div class="wrap">
  <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <article <?php post_class(); ?>><h1 class="section-title"><?php the_title(); ?></h1><div class="entry-content"><?php the_content(); ?></div></article>
  <?php endwhile; else : ?><h1 class="section-title">Nothing here yet.</h1><?php endif; ?>
</div></section>
<?php get_footer(); ?>
