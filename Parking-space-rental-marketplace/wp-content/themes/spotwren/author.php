<?php
/**
 * Host profile.
 *
 * @package Spotwren
 */

get_header();
$host   = get_queried_object();
$hid    = (int) $host->ID;
$rating = spw_host_rating( $hid );
$spaces = get_posts( array( 'post_type' => 'spw_space', 'author' => $hid, 'numberposts' => 30, 'fields' => 'ids' ) );
$revs   = spw_reviews( array( 'host_id' => $hid, 'limit' => 12 ) );
$resp   = array( 'hour' => __( 'Replies within an hour', 'spotwren' ), 'few' => __( 'Replies within a few hours', 'spotwren' ), 'day' => __( 'Replies within a day', 'spotwren' ) );
?>
<header class="page-head page-head--dark page-head--lines">
	<div class="wrap">
		<?php spotwren_breadcrumbs(); ?>
		<div class="host-hero" data-reveal>
			<?php echo get_avatar( $hid, 120 ); ?>
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Host', 'spotwren' ); ?></span>
				<h1><?php echo esc_html( $host->display_name ); ?></h1>
				<div class="badges">
					<?php if ( spw_is_verified( $hid ) ) : ?><span class="badge badge--verified" style="background:#fff;color:var(--ink)"><?php echo spotwren_icon( 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Verified by moderators', 'spotwren' ); ?></span><?php endif; ?>
					<?php if ( spw_is_top_host( $hid ) ) : ?><span class="badge badge--top"><?php esc_html_e( 'Top host', 'spotwren' ); ?></span><?php endif; ?>
				</div>
				<p class="hero__trust" style="margin-top:6px">
					<?php if ( $rating['count'] ) : ?><span><?php echo spotwren_icon( 'star' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( number_format_i18n( $rating['avg'], 2 ) . ' · ' . sprintf( /* translators: %d: count */ _n( '%d review', '%d reviews', $rating['count'], 'spotwren' ), $rating['count'] ) ); ?></span><?php endif; ?>
					<span><?php echo spotwren_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php /* translators: %d: count */ printf( esc_html( _n( '%d space', '%d spaces', count( $spaces ), 'spotwren' ) ), count( $spaces ) ); ?></span>
					<span><?php echo spotwren_icon( 'chat' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $resp[ get_user_meta( $hid, 'spw_response', true ) ] ?? $resp['day'] ); ?></span>
					<span><?php echo spotwren_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php /* translators: %s: date */ printf( esc_html__( 'Joined %s', 'spotwren' ), esc_html( wp_date( 'F Y', strtotime( $host->user_registered ) ) ) ); ?></span>
				</p>
			</div>
		</div>
	</div>
</header>
<div class="wrap section--tight">
	<?php if ( $host->description ) : ?><p class="lede" data-reveal><?php echo esc_html( $host->description ); ?></p><?php endif; ?>
	<h2 data-reveal style="margin-top:24px"><?php /* translators: %s: name */ printf( esc_html__( 'Spaces from %s', 'spotwren' ), esc_html( $host->display_name ) ); ?></h2>
	<?php if ( $spaces ) : ?>
		<div class="grid grid--3" data-stagger><?php foreach ( $spaces as $sid ) { spotwren_space_card( $sid ); } ?></div>
	<?php else : ?>
		<p class="muted"><?php esc_html_e( 'No live spaces right now.', 'spotwren' ); ?></p>
	<?php endif; ?>
	<?php if ( $revs ) : ?>
		<h2 style="margin-top:48px" data-reveal><?php esc_html_e( 'What drivers say', 'spotwren' ); ?></h2>
		<div class="grid grid--2">
			<?php
			foreach ( $revs as $r ) {
				echo spw_review_html( $r, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
