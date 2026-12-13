<?php
/**
 * Email notifications for booking notes and messages.
 *
 * @package SpotwrenMarket
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'spotwren_message_added',
	/**
	 * Email the recipient. Booking notes always send; chat messages send at most
	 * once every 10 minutes per conversation so a back-and-forth doesn't flood the inbox.
	 */
	function ( $id, $space_id, $driver_id, $recipient, $sender, $body, $kind ) {
		$to = get_userdata( (int) $recipient );
		if ( ! $to || ! $to->user_email || get_user_meta( $to->ID, 'spw_demo', true ) || ! apply_filters( 'spotwren_send_email', true, $to, $kind ) ) {
			return;
		}
		$key = 'spw_mail_' . md5( spw_thread_key( $space_id, $driver_id ) . '|' . $to->ID );
		if ( 'text' === $kind ) {
			if ( get_transient( $key ) ) {
				return;
			}
			set_transient( $key, 1, 10 * MINUTE_IN_SECONDS );
		}
		$from  = get_userdata( (int) $sender );
		$space = get_the_title( $space_id );
		$site  = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
		$link  = spw_page_url( 'account', array( 'tab' => 'messages', 'thread' => spw_thread_key( $space_id, $driver_id ) ) );
		if ( 'system' === $kind ) {
			/* translators: 1: site name, 2: space title */
			$subject = sprintf( __( '[%1$s] Booking update: %2$s', 'spotwren' ), $site, $space );
			$intro   = $body;
		} else {
			/* translators: 1: site name, 2: sender name */
			$subject = sprintf( __( '[%1$s] New message from %2$s', 'spotwren' ), $site, $from ? $from->display_name : __( 'a member', 'spotwren' ) );
			/* translators: 1: sender, 2: space title */
			$intro = sprintf( __( '%1$s wrote about "%2$s":', 'spotwren' ), $from ? $from->display_name : __( 'A member', 'spotwren' ), $space ) . "\n\n" . wp_trim_words( $body, 60, '…' );
		}
		$text = $intro . "\n\n" . __( 'Reply or manage the booking here:', 'spotwren' ) . "\n" . $link . "\n\n" . __( 'Keep messages and payment arrangements on Parkluma. Never send card details by message.', 'spotwren' );
		wp_mail( $to->user_email, $subject, $text );
	},
	10,
	7
);
