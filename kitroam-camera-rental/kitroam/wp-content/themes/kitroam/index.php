<?php get_header(); ?>
<div class="wrap body">
    <?php if(!have_posts()):?>
        <h1>Page not found</h1><a class="btn black" href="<?=esc_url(kr_url('explore'))?>">Browse gear</a>
    <?php else: while(have_posts()):the_post(); ?>
        <h1><?php the_title();?></h1><?php the_content();?>
    <?php endwhile; endif; ?>
</div>
<?php get_footer(); ?>
