<?php
/**
 * Listing card: photo with a condition hang tag and a price sticker.
 *
 * @package Resonest
 */

$id = isset( $args['id'] ) ? (int) $args['id'] : get_the_ID();
if ( ! $id || ! resonest_core_active() ) {
	return;
}
$l        = resonest_listing( $id );
$seller   = (int) get_post_field( 'post_author', $id );
$reserved = ! $l['sold'] && get_post_meta( $id, '_rn_reserved', true );
$saved    = is_user_logged_in() && in_array( $id, array_map( 'intval', resonest_saved_ids() ), true );
$title    = get_the_title( $id );
$heading  = $args['heading'] ?? 'h3';
$sold_at  = (float) get_post_meta( $id, '_rn_sold_price', true );
?>
<article class="rn-card<?php echo $l['sold'] ? ' is-sold' : ''; ?><?php echo $reserved ? ' is-reserved' : ''; ?>">
	<div class="rn-card__media">
		<a href="<?php echo esc_url( get_permalink( $id ) ); ?>" tabindex="-1" aria-hidden="true">
			<?php
			if ( has_post_thumbnail( $id ) ) {
				echo get_the_post_thumbnail( $id, 'rn-card', array( 'alt' => '', 'loading' => 'lazy', 'sizes' => '(max-width: 600px) 100vw, 320px' ) );
			} else {
				echo '<span class="rn-card__noimg">' . resonest_mark( 56 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			?>
		</a>
		<?php echo resonest_condition_tag( $l['condition'], true ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php
		if ( $l['sold'] ) {
			echo resonest_price_sticker( $sold_at ? $sold_at : $l['price'], __( 'sold', 'resonest' ), 'sold' ); // phpcs:ignore WordPress.Security.EscapeOutput
		} elseif ( $reserved ) {
			echo resonest_price_sticker( $l['price'], __( 'reserved', 'resonest' ), 'reserved' ); // phpcs:ignore WordPress.Security.EscapeOutput
		} else {
			$note = $l['orig_price'] > $l['price'] ? sprintf( /* translators: %s: new price */ __( 'new %s', 'resonest' ), resonest_money( $l['orig_price'] ) ) : '';
			echo resonest_price_sticker( $l['price'], $note ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		?>
		<?php if ( ! $l['sold'] ) : ?>
			<button type="button" class="rn-save" data-rn-save="<?php echo esc_attr( $id ); ?>" aria-pressed="<?php echo $saved ? 'true' : 'false'; ?>">
				<?php echo resonest_icon( 'heart', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="screen-reader-text"><?php /* translators: %s: title */ echo esc_html( sprintf( __( 'Save %s', 'resonest' ), $title ) ); ?></span>
			</button>
		<?php endif; ?>
	</div>
	<div class="rn-card__body">
		<<?php echo esc_html( $heading ); ?> class="rn-card__title"><a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html( $title ); ?></a></<?php echo esc_html( $heading ); ?>>
		<p class="rn-card__where"><?php echo resonest_icon( 'pin', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $l['city'] ? $l['city'] : __( 'Ships only', 'resonest' ) ); ?><?php if ( 'pickup' !== $l['fulfil'] ) : ?><span class="rn-card__ship"><?php echo $l['ship_cost'] > 0 ? esc_html( sprintf( /* translators: %s: shipping */ __( '+%s shipping', 'resonest' ), resonest_money( $l['ship_cost'] ) ) ) : esc_html__( 'Free shipping', 'resonest' ); ?></span><?php endif; ?></p>
		<?php if ( ! $l['sold'] && ( $l['playtest'] || $l['rental'] || $l['inspected'] ) ) : ?>
			<ul class="rn-card__try">
				<?php if ( $l['playtest'] ) : ?><li><?php esc_html_e( 'Play-test', 'resonest' ); ?></li><?php endif; ?>
				<?php if ( $l['rental'] && $l['rent_day'] > 0 ) : ?><li><?php /* translators: %s: daily rate */ echo esc_html( sprintf( __( 'Rent %s/day', 'resonest' ), resonest_money( $l['rent_day'] ) ) ); ?></li><?php endif; ?>
				<?php if ( $l['inspected'] ) : ?><li><?php esc_html_e( 'Pro checked', 'resonest' ); ?></li><?php endif; ?>
			</ul>
		<?php endif; ?>
		<div class="rn-card__foot">
			<?php resonest_seller_line( $seller ); ?>
			<?php if ( ! $l['sold'] ) : ?>
				<label class="rn-card__compare"><input type="checkbox" data-rn-compare="<?php echo esc_attr( $id ); ?>" data-title="<?php echo esc_attr( $title ); ?>"> <?php esc_html_e( 'Compare', 'resonest' ); ?></label>
			<?php endif; ?>
		</div>
	</div>
</article>
