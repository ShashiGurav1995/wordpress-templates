<?php
/**
 * Page.
 *
 * @package Papertuck
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'parts/page-head' );
	$papertuck_app = has_block( 'cpk/account' ) || has_block( 'cpk/workspace' ) || has_shortcode( get_the_content(), 'cpk_account' ) || has_shortcode( get_the_content(), 'cpk_workspace' );
	?>
	<div class="wrap page-body<?php echo $papertuck_app ? ' page-body--wide' : ''; ?>">
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="page-photo"><?php the_post_thumbnail( 'large' ); ?></figure>
		<?php endif; ?>
		<div class="prose"><?php the_content(); ?></div>
	</div>
	<?php
endwhile;
get_footer();
