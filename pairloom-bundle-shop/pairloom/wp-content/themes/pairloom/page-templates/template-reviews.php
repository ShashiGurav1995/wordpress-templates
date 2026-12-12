<?php
/**
 * Template Name: Reviews
 *
 * @package Pairloom
 */

get_header();
$pl_rating = pairloom_rating_summary();
$pl_after  = '';
if ( $pl_rating['count'] ) {
	$pl_after = '<div class="pl-score">'
		. '<span class="pl-score__big">' . esc_html( number_format_i18n( $pl_rating['average'], 1 ) ) . '</span>'
		. '<span class="pl-score__meta">' . pairloom_stars( $pl_rating['average'] )
		/* translators: %s: count */
		. '<span>' . esc_html( sprintf( _n( 'from %s verified review', 'from %s verified reviews', $pl_rating['count'], 'pairloom' ), number_format_i18n( $pl_rating['count'] ) ) ) . '</span></span>'
		. '</div>';
}
?>
<main id="main" class="pl-main">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part(
			'template-parts/page-head',
			null,
			array(
				'eyebrow' => __( 'Reviews', 'pairloom' ),
				'after'   => $pl_after,
			)
		);
		?>
		<div class="pl-wrap pl-section--tight">
			<div class="pl-content pl-content--wide entry-content"><?php the_content(); ?></div>
		</div>
	<?php endwhile; ?>
</main>
<?php
get_footer();
