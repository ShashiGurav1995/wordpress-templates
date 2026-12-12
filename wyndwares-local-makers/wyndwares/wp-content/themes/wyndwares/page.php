<?php
/**
 * Default page.
 *
 * @package Wyndwares
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class( 'article' ); ?>>
		<header class="page-head">
			<div class="wrap wrap--text">
				<?php wyndwares_breadcrumbs(); ?>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<div class="page-head__lead"><p><?php echo esc_html( get_the_excerpt() ); ?></p></div>
				<?php endif; ?>
			</div>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="article__img wrap"><?php the_post_thumbnail( 'wyndwares-wide', array( 'fetchpriority' => 'high' ) ); ?></figure>
		<?php endif; ?>
		<div class="prose wrap wrap--text">
			<?php
			the_content();
			wp_link_pages();
			?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
