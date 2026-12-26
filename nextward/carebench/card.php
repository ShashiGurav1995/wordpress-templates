<?php
/**
 * Clinician card: photo, then a ticket stub with the next free time. Variable: $listing_id.
 *
 * @package Nextward
 */

defined( 'ABSPATH' ) || exit;
$cbt_next  = crb_next_label( $listing_id );
$cbt_rate  = crb_rating( $listing_id );
$cbt_place = get_the_terms( $listing_id, 'crb_place' );
?>
<article class="nw-card"><a href="<?php echo esc_url( get_permalink( $listing_id ) ); ?>">
	<span class="nw-card-pic"><?php echo crb_cover( $listing_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
	<span class="nw-card-in">
		<strong class="crb-card-title"><?php echo esc_html( get_the_title( $listing_id ) ); ?></strong>
		<span><?php echo esc_html( crb_meta( $listing_id, 'headline' ) ); ?><?php echo $cbt_place && ! is_wp_error( $cbt_place ) ? ', ' . esc_html( $cbt_place[0]->name ) : ''; ?></span>
		<?php echo crb_verified_html( $listing_id ) . ( $cbt_rate['count'] ? crb_stars( $cbt_rate['average'], $cbt_rate['count'] ) : '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	</span>
	<span class="nw-stub"><span><?php echo esc_html( $cbt_next ? __( 'Next free', 'nextward' ) : __( 'Nothing free', 'nextward' ) ); ?></span><b><?php echo esc_html( $cbt_next ); ?></b><em><?php echo crb_price_html( $listing_id ) . crb_sample_tag( $listing_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?></em></span>
</a></article>
