<?php
/**
 * Retreat card: a wide view with the facts underneath. Variable: $listing_id.
 *
 * @package Farstill
 */

defined( 'ABSPATH' ) || exit;
$cbt_next  = crb_next_label( $listing_id );
$cbt_rate  = crb_rating( $listing_id );
$cbt_place = get_the_terms( $listing_id, 'crb_place' );
?>
<article class="fs-card"><a href="<?php echo esc_url( get_permalink( $listing_id ) ); ?>">
	<span class="fs-view"><?php echo crb_cover( $listing_id, 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
	<span class="fs-card-top"><strong class="crb-card-title"><?php echo esc_html( get_the_title( $listing_id ) ); ?></strong><em><?php echo crb_price_html( $listing_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?></em></span>
	<span><?php echo esc_html( crb_meta( $listing_id, 'headline' ) ); ?></span>
	<span class="fs-card-facts"><?php echo cbt_signal_html( $listing_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo $cbt_place && ! is_wp_error( $cbt_place ) ? esc_html( $cbt_place[0]->name ) : ''; ?></span>
	<?php /* translators: %s: date. */ ?>
	<span><?php echo esc_html( $cbt_next ? sprintf( __( 'Next: %s', 'farstill' ), $cbt_next ) : __( 'No dates yet', 'farstill' ) ); ?></span><?php echo ( $cbt_rate['count'] ? crb_stars( $cbt_rate['average'], $cbt_rate['count'] ) : '' ) . crb_sample_tag( $listing_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
</a></article>
