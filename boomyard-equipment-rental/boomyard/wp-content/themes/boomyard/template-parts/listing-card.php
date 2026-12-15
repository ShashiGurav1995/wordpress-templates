<?php
/**
 * Listing card: photo with a condition hang tag and a price sticker.
 *
 * @package Boomyard
 */

$id = isset( $args['id'] ) ? (int) $args['id'] : get_the_ID();
if ( ! $id || ! boomyard_core_active() ) {
	return;
}
$l        = boomyard_listing( $id );
$seller   = (int) get_post_field( 'post_author', $id );

$saved    = is_user_logged_in() && in_array( $id, array_map( 'intval', boomyard_saved_ids() ), true );
$title    = get_the_title( $id );
$heading  = $args['heading'] ?? 'h3';

?>
<article class="by-card">
	<div class="by-card__media">
		<a href="<?php echo esc_url( get_permalink( $id ) ); ?>" tabindex="-1" aria-hidden="true">
			<?php
			if ( has_post_thumbnail( $id ) ) {
				echo get_the_post_thumbnail( $id, 'by-card', array( 'alt' => '', 'loading' => 'lazy', 'sizes' => '(max-width: 600px) 100vw, 320px' ) );
			} else {
				echo '<span class="by-card__noimg">' . boomyard_mark( 56 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			?>
		</a>
		<?php echo boomyard_condition_tag( $l['condition'], true ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php echo boomyard_price_sticker( $l['price'], __( 'per day', 'boomyard' ) ); ?>
		<?php if ( ! $l['paused'] ) : ?>
			<button type="button" class="by-save" data-by-save="<?php echo esc_attr( $id ); ?>" aria-pressed="<?php echo $saved ? 'true' : 'false'; ?>">
				<?php echo boomyard_icon( 'heart', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="screen-reader-text"><?php /* translators: %s: title */ echo esc_html( sprintf( __( 'Save %s', 'boomyard' ), $title ) ); ?></span>
			</button>
		<?php endif; ?>
	</div>
	<div class="by-card__body">
		<<?php echo esc_html( $heading ); ?> class="by-card__title"><a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html( $title ); ?></a></<?php echo esc_html( $heading ); ?>>
		<p class="by-card__where"><?php echo boomyard_icon( 'pin', 14 ); ?><?php echo esc_html( $l['city'] ); ?></p>
		<ul class="by-card__try">
			<?php if ( $l['instant'] ) : ?><li>Instant booking</li><?php endif; ?>
			<?php if ( $l['operator'] ) : ?><li>Operator available</li><?php endif; ?>
			<?php if ( $l['viewing'] ) : ?><li>Yard visit</li><?php endif; ?>
		</ul>
		<div class="by-card__foot">
			<?php boomyard_seller_line( $seller ); ?>
			<?php if ( ! $l['paused'] ) : ?>
				<label class="by-card__compare"><input type="checkbox" data-by-compare="<?php echo esc_attr( $id ); ?>" data-title="<?php echo esc_attr( $title ); ?>"> <?php esc_html_e( 'Compare', 'boomyard' ); ?></label>
			<?php endif; ?>
		</div>
	</div>
</article>
