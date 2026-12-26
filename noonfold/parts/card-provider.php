<?php
/**
 * Provider card: initials on a folded sheet.
 *
 * @package Noonfold
 */

$noonfold_words = preg_split( '/\s+/', preg_replace( '/^Dr\s+/', '', get_the_title() ) );
$noonfold_open  = cpk_next_open( get_the_ID() );
?>
<article class="person">
	<div class="person__face" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'thumbnail', array( 'alt' => '' ) ); ?>
		<?php else : ?>
			<span><?php echo esc_html( mb_substr( $noonfold_words[0], 0, 1 ) . mb_substr( end( $noonfold_words ), 0, 1 ) ); ?></span>
		<?php endif; ?>
	</div>
	<div>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="person__role"><?php echo esc_html( cpk_terms( get_the_ID(), 'cpk_specialty' ) . ', ' . cpk_terms( get_the_ID(), 'cpk_area' ) ); ?></p>
		<p><?php echo esc_html( get_the_excerpt() ); ?></p>
		<p class="person__open"><?php echo $noonfold_open ? esc_html( sprintf( /* translators: %s: time */ __( 'Next open: %s', 'noonfold' ), cpk_when( $noonfold_open ) ) ) : esc_html__( 'Fully booked for two weeks', 'noonfold' ); ?></p>
		<?php cpk_sample_tag( get_the_ID() ); ?>
	</div>
</article>
