<?php
/**
 * Branded transactional emails.
 *
 * @package BoomyardCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Send a branded email.
 *
 * @param int|string $to      User ID or email address.
 * @param string     $subject Subject line.
 * @param string     $heading Heading inside the email.
 * @param string[]   $lines   Paragraphs (plain text; escaped here).
 * @param array      $button  Optional array( label, url ).
 * @return bool
 */
function boomyard_mail( $to, $subject, $heading, $lines = array(), $button = array() ) {
	if ( is_numeric( $to ) ) {
		$user = get_userdata( (int) $to );
		if ( ! $user ) {
			return false;
		}
		if ( get_user_meta( $user->ID, '_by_demo', true ) ) {
			return false; // Never email demo accounts.
		}
		$to = $user->user_email;
	}
	if ( ! is_email( $to ) ) {
		return false;
	}
	$site = get_bloginfo( 'name' );
	$body = '';
	foreach ( (array) $lines as $line ) {
		$body .= '<p style="margin:0 0 14px;font-size:16px;line-height:1.55;color:#17191c">' . nl2br( esc_html( $line ) ) . '</p>';
	}
	if ( $button ) {
		$body .= sprintf(
			'<p style="margin:22px 0 6px"><a href="%1$s" style="display:inline-block;background:#ff6a13;color:#17191c;font-weight:700;text-decoration:none;padding:12px 20px;border-radius:4px;border:2px solid #17191c">%2$s</a></p>',
			esc_url( $button[1] ),
			esc_html( $button[0] )
		);
	}
	$html = '<!doctype html><html><body style="margin:0;background:#efeee9;font-family:Arial,Helvetica,sans-serif">'
		. '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#efeee9;padding:28px 12px"><tr><td align="center">'
		. '<table role="presentation" width="560" cellpadding="0" cellspacing="0" style="max-width:560px;width:100%;background:#fafaf6;border-radius:14px;overflow:hidden;border:1px solid #c9cdc8">'
		. '<tr><td style="background:#17191c;padding:18px 26px;color:#ffc414;border-bottom:6px solid #ff6a13;font-weight:800;font-size:20px;letter-spacing:.02em">' . esc_html( $site ) . '</td></tr>'
		. '<tr><td style="padding:28px 26px 18px"><h1 style="margin:0 0 16px;font-size:22px;line-height:1.25;color:#17191c">' . esc_html( $heading ) . '</h1>' . $body . '</td></tr>'
		. '<tr><td style="padding:16px 26px 24px;border-top:1px solid #c9cdc8;font-size:13px;color:#4c5754;line-height:1.5">'
		. esc_html__( 'Keep payments and messages on Boomyard so your hire stays covered by the payment hold and damage protection.', 'boomyard-core' )
		. '<br><a href="' . esc_url( boomyard_dashboard_url( 'settings' ) ) . '" style="color:#c2470a">' . esc_html__( 'Email preferences', 'boomyard-core' ) . '</a></td></tr>'
		. '</table></td></tr></table></body></html>';

	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	return wp_mail( $to, $subject, $html, $headers );
}

/**
 * Emails go to admins for moderation events.
 *
 * @return string[]
 */
function boomyard_moderator_emails() {
	$emails = array( get_option( 'admin_email' ) );
	foreach ( get_users( array( 'role' => 'by_moderator', 'fields' => array( 'user_email' ) ) ) as $u ) {
		$emails[] = $u->user_email;
	}
	return array_unique( array_filter( $emails ) );
}
