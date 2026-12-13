<?php
/**
 * Newsletter sign-up form (handled by Seedlark Core).
 *
 * @package Seedlark
 */

$seedlark_state = isset( $_GET['sl_subscribed'] ) ? sanitize_key( wp_unslash( $_GET['sl_subscribed'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
?>
<div>
	<?php if ( 'yes' === $seedlark_state ) : ?>
		<p class="sl-notice" role="status"><?php esc_html_e( 'You’re on the list — your first almanac lands next month.', 'seedlark' ); ?></p>
	<?php elseif ( 'invalid' === $seedlark_state ) : ?>
		<p class="sl-notice sl-notice--error" role="alert"><?php esc_html_e( 'Please enter a valid email address.', 'seedlark' ); ?></p>
	<?php endif; ?>
	<?php if ( function_exists( 'seedlark_core_newsletter_fields' ) ) : ?>
		<form method="post" action="">
			<label class="screen-reader-text" for="sl-news-email"><?php esc_html_e( 'Email address', 'seedlark' ); ?></label>
			<input id="sl-news-email" type="email" name="sl_news_email" required placeholder="<?php esc_attr_e( 'you@example.com', 'seedlark' ); ?>" autocomplete="email">
			<?php seedlark_core_newsletter_fields(); ?>
			<button class="sl-btn" type="submit"><?php esc_html_e( 'Subscribe', 'seedlark' ); ?></button>
		</form>
		<p style="font-size:.8rem;margin-top:8px"><?php esc_html_e( 'No spam. Unsubscribe any time.', 'seedlark' ); ?></p>
	<?php elseif ( current_user_can( 'activate_plugins' ) ) : ?>
		<p><?php esc_html_e( 'Activate the Seedlark Core plugin to enable newsletter sign-ups.', 'seedlark' ); ?></p>
	<?php endif; ?>
</div>
