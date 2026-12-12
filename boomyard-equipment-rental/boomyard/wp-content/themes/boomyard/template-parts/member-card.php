<?php
/**
 * Member summary card (seller or pro), used on listing and service pages.
 *
 * @package Boomyard
 */

$uid = isset( $args['user'] ) ? (int) $args['user'] : 0;
if ( ! $uid || ! boomyard_core_active() ) {
	return;
}
$r       = boomyard_rating( $uid );
$tagline = get_user_meta( $uid, '_by_tagline', true );
$city    = get_user_meta( $uid, '_by_city', true );
$sales   = (int) get_user_meta( $uid, '_by_sales', true );
$u       = get_userdata( $uid );
?>
<section class="by-member" aria-label="<?php echo esc_attr( boomyard_member_kind( $uid ) ); ?>">
	<div class="by-member__head">
		<?php echo get_avatar( $uid, 64, '', '', array( 'class' => 'by-avatar' ) ); ?>
		<div>
			<p class="by-member__kind"><?php echo esc_html( $args['label'] ?? boomyard_member_kind( $uid ) ); ?></p>
			<h2 class="by-member__name"><a href="<?php echo esc_url( boomyard_member_url( $uid ) ); ?>"><?php echo esc_html( boomyard_member_name( $uid ) ); ?></a></h2>
			<?php if ( $r['count'] ) : ?>
				<p class="by-member__rating"><?php echo boomyard_stars( $r['avg'], $r['count'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<?php else : ?>
				<p class="by-member__rating by-muted"><?php esc_html_e( 'No reviews yet', 'boomyard' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<?php if ( $tagline ) : ?>
		<p class="by-member__tagline"><?php echo esc_html( $tagline ); ?></p>
	<?php endif; ?>
	<?php echo boomyard_badges_html( $uid, true ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	<dl class="by-member__facts">
		<?php if ( $city ) : ?><div><dt><?php esc_html_e( 'Based in', 'boomyard' ); ?></dt><dd><?php echo esc_html( $city ); ?></dd></div><?php endif; ?>
		<div><dt><?php esc_html_e( 'Replies', 'boomyard' ); ?></dt><dd><?php echo esc_html( boomyard_reply_time( $uid ) ); ?></dd></div>
		<?php if ( $sales ) : ?><div><dt><?php esc_html_e( 'Deals done', 'boomyard' ); ?></dt><dd><?php echo esc_html( number_format_i18n( $sales ) ); ?></dd></div><?php endif; ?>
		<?php if ( $u ) : ?><div><dt><?php esc_html_e( 'Member since', 'boomyard' ); ?></dt><dd><?php echo esc_html( date_i18n( 'F Y', strtotime( $u->user_registered ) ) ); ?></dd></div><?php endif; ?>
	</dl>
</section>
