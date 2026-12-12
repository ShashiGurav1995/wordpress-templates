<?php
/**
 * Branded HTML notification emails.
 *
 * @package WyndwaresCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Send a branded email.
 *
 * @param string|string[] $to        Recipient(s).
 * @param string          $subject   Subject.
 * @param string          $heading   Heading.
 * @param string          $body      Plain text body (paragraphs split on blank lines).
 * @param string          $cta_url   Button URL.
 * @param string          $cta_label Button label.
 * @return bool
 */
function wynd_mail( $to, $subject, $heading, $body, $cta_url = '', $cta_label = '' ) {
	if ( ! $to ) {
		return false;
	}
	$site  = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$paras = '';
	foreach ( preg_split( "/\n\s*\n/", trim( $body ) ) as $p ) {
		$paras .= '<p style="margin:0 0 14px;font-size:15px;line-height:1.55;color:#1B2127">' . nl2br( esc_html( $p ) ) . '</p>';
	}
	$button = '';
	if ( $cta_url && $cta_label ) {
		$button = '<p style="margin:22px 0 6px"><a href="' . esc_url( $cta_url ) . '" style="display:inline-block;background:#1F3A60;color:#fff;text-decoration:none;font-weight:600;padding:12px 22px;border-radius:999px;font-size:15px">' . esc_html( $cta_label ) . '</a></p>';
	}
	$html = '<!doctype html><html><body style="margin:0;background:#F3F5F1;padding:28px 12px;font-family:-apple-system,Segoe UI,Helvetica,Arial,sans-serif">'
		. '<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td align="center">'
		. '<table role="presentation" width="100%" style="max-width:560px;background:#FFFFFF;border:1px solid #D6DDD3;border-radius:14px" cellpadding="0" cellspacing="0">'
		. '<tr><td style="padding:22px 28px;border-bottom:3px dashed #EDB23A"><span style="font-size:20px;font-weight:800;color:#1F3A60;letter-spacing:-.02em">' . esc_html( $site ) . '</span></td></tr>'
		. '<tr><td style="padding:26px 28px 8px"><h1 style="margin:0 0 16px;font-size:22px;line-height:1.25;color:#1B2127">' . esc_html( $heading ) . '</h1>' . $paras . $button . '</td></tr>'
		. '<tr><td style="padding:18px 28px 24px;font-size:12px;color:#5B6570">'
		/* translators: %s: city */
		. esc_html( sprintf( __( 'Handmade by independent makers in and around %s.', 'wyndwares-core' ), wynd_city() ) )
		. '<br><a href="' . esc_url( wynd_dashboard_url( 'account' ) ) . '" style="color:#5B6570">' . esc_html__( 'Your account', 'wyndwares-core' ) . '</a></td></tr>'
		. '</table></td></tr></table></body></html>';

	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	return wp_mail( $to, '[' . $site . '] ' . $subject, $html, $headers );
}

/**
 * Email address of a user.
 *
 * @param int $user_id User ID.
 * @return string
 */
function wynd_user_email( $user_id ) {
	$u = get_userdata( $user_id );
	return $u ? $u->user_email : '';
}

/**
 * Notification preference check (users can mute message emails).
 *
 * @param int    $user_id User ID.
 * @param string $kind    messages|orders.
 * @return bool
 */
function wynd_wants_email( $user_id, $kind ) {
	return '1' !== get_user_meta( $user_id, '_wynd_mute_' . $kind, true );
}
