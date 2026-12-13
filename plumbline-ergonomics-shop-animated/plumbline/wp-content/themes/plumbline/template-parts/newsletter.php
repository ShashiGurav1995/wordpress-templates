<?php
/**
 * Newsletter sign-up (stored by Plumbline Core).
 *
 * @package Plumbline
 */

if ( ! plumbline_has_core() ) {
	return;
}
// phpcs:ignore WordPress.Security.NonceVerification
$plumbline_status = isset( $_GET['newsletter'] ) ? sanitize_key( $_GET['newsletter'] ) : '';
?>
<div class="newsletter" id="newsletter">
	<div>
		<span class="eyebrow"><?php esc_html_e( 'The Aligned Letter', 'plumbline' ); ?></span>
		<h2><?php esc_html_e( 'One useful setup tip, twice a month.', 'plumbline' ); ?></h2>
	</div>
	<div>
		<?php if ( 'ok' === $plumbline_status ) : ?>
			<p class="notice-inline"><?php esc_html_e( 'You are on the list. First tip lands soon.', 'plumbline' ); ?></p>
		<?php elseif ( 'invalid' === $plumbline_status ) : ?>
			<p class="notice-inline notice-inline--error"><?php esc_html_e( 'That email address does not look right — try again?', 'plumbline' ); ?></p>
		<?php endif; ?>
		<form class="newsletter-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="plumbline_newsletter">
			<?php wp_nonce_field( 'plumbline_newsletter', 'plumbline_newsletter_nonce' ); ?>
			<label class="screen-reader-text" for="newsletter-email"><?php esc_html_e( 'Email address', 'plumbline' ); ?></label>
			<input type="email" id="newsletter-email" name="email" required placeholder="<?php esc_attr_e( 'you@example.com', 'plumbline' ); ?>" autocomplete="email">
			<input type="text" name="company" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
			<button type="submit" class="button"><?php esc_html_e( 'Subscribe', 'plumbline' ); ?></button>
		</form>
		<p class="form-note"><?php esc_html_e( 'No spam, unsubscribe in one click. We never share your email.', 'plumbline' ); ?></p>
	</div>
</div>
