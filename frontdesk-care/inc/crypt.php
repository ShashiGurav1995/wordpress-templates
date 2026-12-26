<?php
/** Encrypts intake answers and messages before they reach the database. */
defined( 'ABSPATH' ) || exit;

/** Define FDC_KEY in wp-config.php (any long random string) so the key survives a change of WordPress salts. */
function fdc_key() {
	$seed = defined( 'FDC_KEY' ) && FDC_KEY ? FDC_KEY : wp_salt( 'secure_auth' );
	return hash( 'sha256', 'frontdesk-care|' . $seed, true );
}

function fdc_encrypt( $plain ) {
	$nonce = random_bytes( SODIUM_CRYPTO_SECRETBOX_NONCEBYTES );
	return 'v1:' . base64_encode( $nonce . sodium_crypto_secretbox( (string) $plain, $nonce, fdc_key() ) ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions
}

function fdc_decrypt( $stored ) {
	if ( 0 !== strpos( (string) $stored, 'v1:' ) ) {
		return '';
	}
	$raw = base64_decode( substr( $stored, 3 ), true ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions
	if ( false === $raw || strlen( $raw ) <= SODIUM_CRYPTO_SECRETBOX_NONCEBYTES ) {
		return '';
	}
	$plain = sodium_crypto_secretbox_open( substr( $raw, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES ), substr( $raw, 0, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES ), fdc_key() );
	return false === $plain ? __( '[This text can no longer be read because the site key changed.]', 'frontdesk-care' ) : $plain;
}
