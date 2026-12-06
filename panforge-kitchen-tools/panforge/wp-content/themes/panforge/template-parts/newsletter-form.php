<?php
/**
 * Newsletter form (handled by Panforge Core via admin-post).
 *
 * @package Panforge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$panforge_compact = ! empty( $args['compact'] );
$panforge_state   = isset( $_GET['newsletter'] ) ? sanitize_key( wp_unslash( $_GET['newsletter'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$panforge_uid     = $panforge_compact ? 'f' : 'm';
$panforge_primary = ! $panforge_compact || ! is_front_page(); // The form that owns #pf-newsletter and shows feedback.
$panforge_msgs    = array(
	'thanks'  => __( 'You’re on the list — watch for your first letter (and a starter recipe).', 'panforge' ),
	'invalid' => __( 'That email doesn’t look quite right. Try again?', 'panforge' ),
	'expired' => __( 'Your session expired — please try again.', 'panforge' ),
);
?>
<form class="pf-newsletter<?php echo $panforge_compact ? ' pf-newsletter--compact' : ''; ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"<?php echo $panforge_primary ? ' id="pf-newsletter"' : ''; ?>>
	<?php if ( $panforge_primary && isset( $panforge_msgs[ $panforge_state ] ) ) : ?>
		<p class="pf-notice<?php echo 'thanks' === $panforge_state ? ' pf-notice--ok' : ' pf-notice--error'; ?>" role="status"><?php echo esc_html( $panforge_msgs[ $panforge_state ] ); ?></p>
	<?php endif; ?>
	<input type="hidden" name="action" value="panforge_newsletter">
	<input type="hidden" name="pf_source" value="<?php echo esc_attr( $panforge_compact ? 'footer' : ( is_front_page() ? 'home' : 'page' ) ); ?>">
	<input type="hidden" name="panforge_nl_nonce" value="<?php echo esc_attr( wp_create_nonce( 'panforge_newsletter' ) ); ?>"><?php // Manual field: two forms on one page must not repeat ids. ?>
	<div class="pf-hp" aria-hidden="true"><label>Company <input type="text" name="pf_company" tabindex="-1" autocomplete="off"></label></div>
	<?php if ( ! $panforge_compact ) : ?>
		<label for="pf-nl-interest-<?php echo esc_attr( $panforge_uid ); ?>" class="screen-reader-text"><?php esc_html_e( 'What do you cook most?', 'panforge' ); ?></label>
		<select id="pf-nl-interest-<?php echo esc_attr( $panforge_uid ); ?>" name="pf_interest">
			<option value=""><?php esc_html_e( 'I mostly cook…', 'panforge' ); ?></option>
			<option value="weeknight"><?php esc_html_e( 'Quick weeknight dinners', 'panforge' ); ?></option>
			<option value="knives"><?php esc_html_e( 'Knife work & prep', 'panforge' ); ?></option>
			<option value="searing"><?php esc_html_e( 'Searing, roasting & braising', 'panforge' ); ?></option>
			<option value="pasta"><?php esc_html_e( 'Pasta, pizza & bread', 'panforge' ); ?></option>
			<option value="coffee"><?php esc_html_e( 'Coffee & tea', 'panforge' ); ?></option>
		</select>
	<?php endif; ?>
	<label for="pf-nl-email-<?php echo esc_attr( $panforge_uid ); ?>" class="screen-reader-text"><?php esc_html_e( 'Email address', 'panforge' ); ?></label>
	<input id="pf-nl-email-<?php echo esc_attr( $panforge_uid ); ?>" type="email" name="pf_email" required autocomplete="email" placeholder="<?php esc_attr_e( 'you@example.com', 'panforge' ); ?>">
	<button type="submit" class="pf-btn<?php echo $panforge_compact ? ' pf-btn--small' : ''; ?>"><?php esc_html_e( 'Subscribe', 'panforge' ); ?></button>
</form>
