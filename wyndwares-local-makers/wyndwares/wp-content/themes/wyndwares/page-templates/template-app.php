<?php
/**
 * Template Name: Marketplace app (dashboard, sign-in, join)
 *
 * A quiet, full-width shell for account screens rendered by shortcodes.
 *
 * @package Wyndwares
 */

get_header();

while ( have_posts() ) :
	the_post();
	$wynd_is_dash = has_shortcode( get_post_field( 'post_content' ), 'wynd_dashboard' );
	?>
	<div class="app <?php echo $wynd_is_dash ? 'app--dash' : 'app--auth'; ?>">
		<div class="wrap<?php echo $wynd_is_dash ? '' : ' wrap--auth'; ?>">
			<?php if ( ! $wynd_is_dash ) : ?>
				<header class="app__head">
					<h1><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</header>
			<?php else : ?>
				<h1 class="screen-reader-text"><?php the_title(); ?></h1>
			<?php endif; ?>
			<?php the_content(); ?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
