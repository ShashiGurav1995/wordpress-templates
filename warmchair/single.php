<?php
get_header();
?>
<main id="main" class="lce-page page-body">
	<?php while ( have_posts() ) : the_post(); ?>
		<article <?php post_class( 'post-body' ); ?>><h1><?php the_title(); ?></h1><p class="lce-muted"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p><?php the_post_thumbnail( 'large' ); ?><div class="entry lce-prose"><?php the_content(); wp_link_pages(); ?></div><?php the_tags( '<p>', ', ', '</p>' ); ?></article>
		<?php the_post_navigation(); if ( comments_open() || get_comments_number() ) { comments_template(); } ?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
