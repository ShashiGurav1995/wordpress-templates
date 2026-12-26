<?php
/**
 * Blood centre card.
 *
 * @package Nearvein
 */

$nearvein_id   = get_the_ID();
$nearvein_open = cpk_next_open( $nearvein_id );
$nearvein_need = array_filter( array_map( 'trim', explode( ',', cpk_meta( $nearvein_id, 'needs' ) ) ) );
?>
<article class="centre">
	<a class="centre__pic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'nearvein-card', array( 'alt' => '' ) ); ?></a>
	<div class="centre__in">
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="centre__where"><?php echo esc_html( cpk_terms( $nearvein_id, 'cpk_area' ) . ', ' . strtolower( cpk_terms( $nearvein_id, 'cpk_specialty' ) ) ); ?></p>
		<p><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php if ( $nearvein_need ) : ?>
			<p class="centre__need"><?php esc_html_e( 'Needs', 'nearvein' ); ?> <?php foreach ( $nearvein_need as $nearvein_g ) : ?><b class="grp"><?php echo esc_html( str_replace( '-', '−', $nearvein_g ) ); ?></b> <?php endforeach; ?></p>
		<?php endif; ?>
		<p class="centre__open"><?php echo $nearvein_open ? esc_html( sprintf( /* translators: %s: time */ __( 'Next slot %s', 'nearvein' ), cpk_when( $nearvein_open ) ) ) : esc_html__( 'No open slots for two weeks', 'nearvein' ); ?></p>
		<?php cpk_sample_tag( $nearvein_id ); ?>
	</div>
</article>
