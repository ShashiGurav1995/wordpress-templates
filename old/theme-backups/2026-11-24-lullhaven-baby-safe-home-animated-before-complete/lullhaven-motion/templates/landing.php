<?php
/**
 * Template Name: Landing (hero + wide content)
 * Template Post Type: page
 *
 * For SEO and conversion pages: comparisons, booking, pricing, reviews, order tracking.
 * The page excerpt becomes the hero subtitle (and meta description).
 *
 * @package Lullhaven
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'lh-landing' ); ?>>
		<header class="lh-landing__hero<?php echo has_post_thumbnail() ? ' has-image' : ''; ?>">
			<div class="lh-container lh-landing__hero-inner">
				<div class="lh-landing__copy">
					<?php lullhaven_breadcrumbs(); ?>
					<h1 class="lh-landing__title"><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p class="lh-landing__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
					<p class="lh-landing__updated">
						<?php
						/* translators: %s: date */
						echo esc_html( sprintf( __( 'Updated %s', 'lullhaven-motion' ), get_the_modified_date() ) );
						?>
					</p>
				</div>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="lh-landing__media"><?php the_post_thumbnail( 'large' ); ?></div>
				<?php endif; ?>
			</div>
		</header>
		<div class="lh-container lh-landing__body entry-content">
			<?php the_content(); ?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
