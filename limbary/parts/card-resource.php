<?php
/**
 * Exercise card with its moving figure.
 *
 * @package Limbary
 */

$limbary_id   = get_the_ID();
$limbary_band = cpk_meta( $limbary_id, 'band', 'No band' );
?>
<article class="ex" data-topic="<?php echo esc_attr( sanitize_title( cpk_terms( $limbary_id, 'cpk_topic', true ) ) ); ?>">
	<div class="ex__fig band-<?php echo esc_attr( strtolower( strtok( $limbary_band, ' ' ) ) ); ?>">
		<?php has_post_thumbnail() ? the_post_thumbnail( 'limbary-card' ) : limbary_figure( cpk_meta( $limbary_id, 'motion', 'mini-squat' ), $limbary_band, '', get_the_title() ); ?>
	</div>
	<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
	<p class="ex__meta"><?php echo esc_html( limbary_dose( $limbary_id ) . '. ' . cpk_meta( $limbary_id, 'position' ) ); ?><?php echo 'No band' !== $limbary_band ? '<span class="chip band-' . esc_attr( strtolower( $limbary_band ) ) . '">' . /* translators: %s: colour */ esc_html( sprintf( __( '%s band', 'limbary' ), $limbary_band ) ) . '</span>' : ''; ?></p>
	<button type="button" class="add" data-add="<?php echo (int) $limbary_id; ?>" aria-pressed="false"><span class="add__off"><?php esc_html_e( 'Add to plan', 'limbary' ); ?></span><span class="add__on"><?php esc_html_e( 'In your plan', 'limbary' ); ?></span></button>
</article>
