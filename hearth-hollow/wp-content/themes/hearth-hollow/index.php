<?php
/**
 * Journal (posts page), archives and the fallback for everything else.
 */
get_header();
if ( is_home() && get_option( 'page_for_posts' ) ) {
	$heading = get_the_title( get_option( 'page_for_posts' ) );
	$intro   = __( 'Brewing notes, sourcing trips and small rituals from the roastery.', 'hearth-hollow' );
} elseif ( is_archive() ) {
	$heading = wp_strip_all_tags( get_the_archive_title() );
	$intro   = wp_strip_all_tags( get_the_archive_description() );
} else {
	$heading = __( 'Journal', 'hearth-hollow' );
	$intro   = '';
}
?>
<section class="page-hero"><div class="wrap"><span class="eyebrow"><?php esc_html_e( 'From the roastery', 'hearth-hollow' ); ?></span><h1><?php echo esc_html( $heading ); ?></h1><?php if ( $intro ) : ?><p><?php echo esc_html( $intro ); ?></p><?php endif; ?></div></section>
<section class="section"><div class="wrap">
	<?php if ( have_posts() ) : ?>
		<div class="post-grid">
			<?php $i = 0; while ( have_posts() ) : the_post(); hearth_hollow_post_card( $i++ ); endwhile; ?>
		</div>
		<?php hearth_hollow_pagination(); ?>
	<?php else : ?>
		<p class="hh-empty"><?php esc_html_e( 'No stories here yet — check back soon.', 'hearth-hollow' ); ?></p>
	<?php endif; ?>
</div></section>
<?php get_footer(); ?>
