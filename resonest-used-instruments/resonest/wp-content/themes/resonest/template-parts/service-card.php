<?php
/**
 * Pro service card.
 *
 * @package Resonest
 */

$id = isset( $args['id'] ) ? (int) $args['id'] : get_the_ID();
if ( ! $id || ! resonest_core_active() ) {
	return;
}
$pro   = (int) get_post_field( 'post_author', $id );
$s     = resonest_service( $id );
$from  = resonest_service_from( $id );
$where = array();
if ( $s['onsite'] ) {
	$where[] = __( 'Comes to you', 'resonest' );
}
if ( $s['dropoff'] ) {
	$where[] = __( 'Workshop drop-off', 'resonest' );
}
if ( $s['remote'] ) {
	$where[] = __( 'Video call', 'resonest' );
}
$skills = get_the_terms( $id, 'rn_skill' );
?>
<article class="rn-card rn-card--service">
	<div class="rn-card__media">
		<a href="<?php echo esc_url( get_permalink( $id ) ); ?>" tabindex="-1" aria-hidden="true">
			<?php echo has_post_thumbnail( $id ) ? get_the_post_thumbnail( $id, 'rn-card', array( 'alt' => '', 'loading' => 'lazy' ) ) : '<span class="rn-card__noimg">' . resonest_mark( 56 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</a>
		<?php if ( $from ) : ?>
			<?php echo resonest_price_sticker( $from, __( 'from', 'resonest' ), 'from' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php endif; ?>
	</div>
	<div class="rn-card__body">
		<?php if ( $skills && ! is_wp_error( $skills ) ) : ?>
			<p class="rn-card__kicker"><?php echo esc_html( $skills[0]->name ); ?></p>
		<?php endif; ?>
		<h3 class="rn-card__title"><a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html( get_the_title( $id ) ); ?></a></h3>
		<p class="rn-card__where"><?php echo resonest_icon( 'pin', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $s['area'] ? $s['area'] : get_user_meta( $pro, '_rn_city', true ) ); ?></p>
		<?php if ( $where ) : ?>
			<ul class="rn-card__try">
				<?php foreach ( $where as $w ) : ?><li><?php echo esc_html( $w ); ?></li><?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<div class="rn-card__foot"><?php resonest_seller_line( $pro ); ?></div>
	</div>
</article>
