<?php
get_header();
?>
<main id="main" class="lce-page page-body">
	<?php while ( have_posts() ) : the_post(); ?>
		<h1><?php the_title(); ?></h1>
		<div class="entry"><?php the_content(); wp_link_pages(); ?></div>
		<?php if ( comments_open() || get_comments_number() ) { comments_template(); } ?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
