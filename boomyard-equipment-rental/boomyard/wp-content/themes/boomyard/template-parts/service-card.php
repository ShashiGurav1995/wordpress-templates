<?php
/**
 * Pro service card.
 *
 * @package Boomyard
 */

$id = isset( $args['id'] ) ? (int) $args['id'] : get_the_ID();
if ( ! $id || ! boomyard_core_active() ) {
	return;
}
$pro   = (int) get_post_field( 'post_author', $id );
$s     = boomyard_service( $id );
$from  = boomyard_service_from( $id );
$where = array();
if ( $s['onsite'] ) {
	$where[] = __( 'Comes to you', 'boomyard' );
}
if ( $s['dropoff'] ) {
	$where[] = __( 'Workshop drop-off', 'boomyard' );
}
if ( $s['remote'] ) {
	$where[] = __( 'Video call', 'boomyard' );
}
$skills = get_the_terms( $id, 'by_skill' );
?>
<article class="by-card by-card--service">
	<div class="by-card__media">
		<a href="<?php echo esc_url( get_permalink( $id ) ); ?>" tabindex="-1" aria-hidden="true">
			<?php echo has_post_thumbnail( $id ) ? get_the_post_thumbnail( $id, 'by-card', array( 'alt' => '', 'loading' => 'lazy' ) ) : '<span class="by-card__noimg">' . boomyard_mark( 56 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</a>
		<?php if ( $from ) : ?>
			<?php echo boomyard_price_sticker( $from, __( 'from', 'boomyard' ), 'from' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php endif; ?>
	</div>
	<div class="by-card__body">
		<?php if ( $skills && ! is_wp_error( $skills ) ) : ?>
			<p class="by-card__kicker"><?php echo esc_html( $skills[0]->name ); ?></p>
		<?php endif; ?>
		<h3 class="by-card__title"><a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html( get_the_title( $id ) ); ?></a></h3>
		<p class="by-card__where"><?php echo boomyard_icon( 'pin', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $s['area'] ? $s['area'] : get_user_meta( $pro, '_by_city', true ) ); ?></p>
		<?php if ( $where ) : ?>
			<ul class="by-card__try">
				<?php foreach ( $where as $w ) : ?><li><?php echo esc_html( $w ); ?></li><?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<div class="by-card__foot"><?php boomyard_seller_line( $pro ); ?></div>
	</div>
</article>
