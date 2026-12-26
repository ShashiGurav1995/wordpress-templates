<?php
/**
 * Coach card: their food on a round plate. Variable: $listing_id.
 *
 * @package Ladlewise
 */

defined( 'ABSPATH' ) || exit;
$cbt_next  = crb_next_label( $listing_id );
$cbt_rate  = crb_rating( $listing_id );
$cbt_topic = wp_get_object_terms( $listing_id, 'crb_topic', array( 'fields' => 'names' ) );
?>
<article class="lw-card"><a href="<?php echo esc_url( get_permalink( $listing_id ) ); ?>">
	<span class="lw-dish"><?php echo crb_cover( $listing_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
	<span class="lw-card-in">
		<strong class="crb-card-title"><?php echo esc_html( get_the_title( $listing_id ) ); ?></strong>
		<span><?php echo esc_html( crb_meta( $listing_id, 'headline' ) ); ?></span>
		<span class="lw-topics"><?php echo esc_html( is_wp_error( $cbt_topic ) ? '' : implode( ', ', $cbt_topic ) ); ?></span>
		<?php echo crb_verified_html( $listing_id ) . ( $cbt_rate['count'] ? crb_stars( $cbt_rate['average'], $cbt_rate['count'] ) : '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php /* translators: %s: date and time. */ ?>
		<span class="lw-next"><b><?php echo esc_html( $cbt_next ? sprintf( __( 'Free %s', 'ladlewise' ), $cbt_next ) : __( 'No free times right now', 'ladlewise' ) ); ?></b><?php echo crb_sample_tag( $listing_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
	</span>
</a></article>
