<?php
/**
 * Newsletter form (handled by Crumbwright Core via admin-post).
 *
 * @package Crumbwright
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$crumbwright_compact = ! empty( $args['compact'] );
$crumbwright_state   = isset( $_GET['newsletter'] ) ? sanitize_key( wp_unslash( $_GET['newsletter'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$crumbwright_uid     = $crumbwright_compact ? 'f' : 'm';
$crumbwright_primary = ! $crumbwright_compact || ! is_front_page(); // The form that owns #cw-newsletter and shows feedback.
$crumbwright_msgs    = array(
	'thanks'  => __( 'You’re on the list — watch for your first letter (and a starter recipe).', 'crumbwright' ),
	'invalid' => __( 'That email doesn’t look quite right. Try again?', 'crumbwright' ),
	'expired' => __( 'Your session expired — please try again.', 'crumbwright' ),
);
?>
<form class="cw-newsletter<?php echo $crumbwright_compact ? ' cw-newsletter--compact' : ''; ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"<?php echo $crumbwright_primary ? ' id="cw-newsletter"' : ''; ?>>
	<?php if ( $crumbwright_primary && isset( $crumbwright_msgs[ $crumbwright_state ] ) ) : ?>
		<p class="cw-notice<?php echo 'thanks' === $crumbwright_state ? ' cw-notice--ok' : ' cw-notice--error'; ?>" role="status"><?php echo esc_html( $crumbwright_msgs[ $crumbwright_state ] ); ?></p>
	<?php endif; ?>
	<input type="hidden" name="action" value="crumbwright_newsletter">
	<input type="hidden" name="cw_source" value="<?php echo esc_attr( $crumbwright_compact ? 'footer' : ( is_front_page() ? 'home' : 'page' ) ); ?>">
	<input type="hidden" name="crumbwright_nl_nonce" value="<?php echo esc_attr( wp_create_nonce( 'crumbwright_newsletter' ) ); ?>"><?php // Manual field: two forms on one page must not repeat ids. ?>
	<div class="cw-hp" aria-hidden="true"><label>Company <input type="text" name="cw_company" tabindex="-1" autocomplete="off"></label></div>
	<?php if ( ! $crumbwright_compact ) : ?>
		<label for="cw-nl-interest-<?php echo esc_attr( $crumbwright_uid ); ?>" class="screen-reader-text"><?php esc_html_e( 'What do you bake most?', 'crumbwright' ); ?></label>
		<select id="cw-nl-interest-<?php echo esc_attr( $crumbwright_uid ); ?>" name="cw_interest">
			<option value=""><?php esc_html_e( 'I mostly bake…', 'crumbwright' ); ?></option>
			<option value="bread"><?php esc_html_e( 'Bread & sourdough', 'crumbwright' ); ?></option>
			<option value="pastry"><?php esc_html_e( 'Pastry & viennoiserie', 'crumbwright' ); ?></option>
			<option value="cakes"><?php esc_html_e( 'Cakes & cookies', 'crumbwright' ); ?></option>
			<option value="chocolate"><?php esc_html_e( 'Chocolate work', 'crumbwright' ); ?></option>
			<option value="gluten-free"><?php esc_html_e( 'Gluten-free baking', 'crumbwright' ); ?></option>
		</select>
	<?php endif; ?>
	<label for="cw-nl-email-<?php echo esc_attr( $crumbwright_uid ); ?>" class="screen-reader-text"><?php esc_html_e( 'Email address', 'crumbwright' ); ?></label>
	<input id="cw-nl-email-<?php echo esc_attr( $crumbwright_uid ); ?>" type="email" name="cw_email" required autocomplete="email" placeholder="<?php esc_attr_e( 'you@example.com', 'crumbwright' ); ?>">
	<button type="submit" class="cw-btn<?php echo $crumbwright_compact ? ' cw-btn--small' : ''; ?>"><?php esc_html_e( 'Subscribe', 'crumbwright' ); ?></button>
</form>
