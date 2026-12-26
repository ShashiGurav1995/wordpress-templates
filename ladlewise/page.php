<?php
/**
 * Page.
 *
 * @package Ladlewise
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$cbt_tool = (bool) preg_match( '/\[crb_/', get_the_content() );
	?>
<main id="main" class="<?php echo $cbt_tool ? 'cbt-page crb-wrap' : 'cbt-page cbt-narrow'; ?>">
	<header class="cbt-page-head">
		<h1><?php the_title(); ?></h1>
		<?php if ( has_excerpt() ) : ?>
			<p class="crb-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>
	</header>
	<div class="<?php echo $cbt_tool ? 'cbt-tool' : 'cbt-prose'; ?>"><?php the_content(); ?></div>
	<?php wp_link_pages(); ?>
</main>
	<?php
endwhile;
get_footer();
