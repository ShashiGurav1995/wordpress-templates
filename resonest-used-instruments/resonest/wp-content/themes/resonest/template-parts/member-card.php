<?php
/**
 * Member summary card (seller or pro), used on listing and service pages.
 *
 * @package Resonest
 */

$uid = isset( $args['user'] ) ? (int) $args['user'] : 0;
if ( ! $uid || ! resonest_core_active() ) {
	return;
}
$r       = resonest_rating( $uid );
$tagline = get_user_meta( $uid, '_rn_tagline', true );
$city    = get_user_meta( $uid, '_rn_city', true );
$sales   = (int) get_user_meta( $uid, '_rn_sales', true );
$u       = get_userdata( $uid );
?>
<section class="rn-member" aria-label="<?php echo esc_attr( resonest_member_kind( $uid ) ); ?>">
	<div class="rn-member__head">
		<?php echo get_avatar( $uid, 64, '', '', array( 'class' => 'rn-avatar' ) ); ?>
		<div>
			<p class="rn-member__kind"><?php echo esc_html( $args['label'] ?? resonest_member_kind( $uid ) ); ?></p>
			<h2 class="rn-member__name"><a href="<?php echo esc_url( resonest_member_url( $uid ) ); ?>"><?php echo esc_html( resonest_member_name( $uid ) ); ?></a></h2>
			<?php if ( $r['count'] ) : ?>
				<p class="rn-member__rating"><?php echo resonest_stars( $r['avg'], $r['count'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<?php else : ?>
				<p class="rn-member__rating rn-muted"><?php esc_html_e( 'No reviews yet', 'resonest' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<?php if ( $tagline ) : ?>
		<p class="rn-member__tagline"><?php echo esc_html( $tagline ); ?></p>
	<?php endif; ?>
	<?php echo resonest_badges_html( $uid, true ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	<dl class="rn-member__facts">
		<?php if ( $city ) : ?><div><dt><?php esc_html_e( 'Based in', 'resonest' ); ?></dt><dd><?php echo esc_html( $city ); ?></dd></div><?php endif; ?>
		<div><dt><?php esc_html_e( 'Replies', 'resonest' ); ?></dt><dd><?php echo esc_html( resonest_reply_time( $uid ) ); ?></dd></div>
		<?php if ( $sales ) : ?><div><dt><?php esc_html_e( 'Deals done', 'resonest' ); ?></dt><dd><?php echo esc_html( number_format_i18n( $sales ) ); ?></dd></div><?php endif; ?>
		<?php if ( $u ) : ?><div><dt><?php esc_html_e( 'Member since', 'resonest' ); ?></dt><dd><?php echo esc_html( date_i18n( 'F Y', strtotime( $u->user_registered ) ) ); ?></dd></div><?php endif; ?>
	</dl>
</section>
