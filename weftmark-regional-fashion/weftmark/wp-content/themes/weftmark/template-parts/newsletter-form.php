<?php
/**
 * Newsletter sign-up (posts to Weftmark Core's admin-post handler).
 *
 * @package Weftmark
 *
 * @var array $args source => string
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$weftmark_source = isset( $args['source'] ) ? $args['source'] : 'footer';
$weftmark_state  = isset( $_GET['newsletter'] ) ? sanitize_key( wp_unslash( $_GET['newsletter'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$weftmark_msgs   = array(
	'thanks'  => array( 'ok', __( 'Thank you — the next Loom Letter is on its way to your inbox.', 'weftmark' ) ),
	'invalid' => array( 'error', __( 'That email address doesn’t look right. Please try again.', 'weftmark' ) ),
	'expired' => array( 'error', __( 'Your session expired. Please submit the form again.', 'weftmark' ) ),
);
$weftmark_regions = taxonomy_exists( 'wm_region' ) ? get_terms(
	array(
		'taxonomy'   => 'wm_region',
		'hide_empty' => false,
	)
) : array();
?>
<form class="wm-newsletter" id="wm-newsletter" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
	<input type="hidden" name="action" value="weftmark_newsletter">
	<input type="hidden" name="wm_source" value="<?php echo esc_attr( $weftmark_source ); ?>">
	<?php wp_nonce_field( 'weftmark_newsletter', 'weftmark_nl_nonce' ); ?>
	<?php if ( isset( $weftmark_msgs[ $weftmark_state ] ) ) : ?>
		<p class="wm-notice wm-notice--<?php echo esc_attr( $weftmark_msgs[ $weftmark_state ][0] ); ?>" role="status"><?php echo esc_html( $weftmark_msgs[ $weftmark_state ][1] ); ?></p>
	<?php endif; ?>
	<div class="wm-newsletter__row">
		<label class="screen-reader-text" for="wm-nl-email-<?php echo esc_attr( $weftmark_source ); ?>"><?php esc_html_e( 'Email address', 'weftmark' ); ?></label>
		<input type="email" id="wm-nl-email-<?php echo esc_attr( $weftmark_source ); ?>" name="wm_email" required autocomplete="email" placeholder="<?php esc_attr_e( 'you@example.com', 'weftmark' ); ?>">
		<?php if ( $weftmark_regions && ! is_wp_error( $weftmark_regions ) ) : ?>
			<label class="screen-reader-text" for="wm-nl-interest-<?php echo esc_attr( $weftmark_source ); ?>"><?php esc_html_e( 'Favourite region', 'weftmark' ); ?></label>
			<select id="wm-nl-interest-<?php echo esc_attr( $weftmark_source ); ?>" name="wm_interest">
				<option value=""><?php esc_html_e( 'Any region', 'weftmark' ); ?></option>
				<?php foreach ( $weftmark_regions as $weftmark_region ) : ?>
					<option value="<?php echo esc_attr( $weftmark_region->slug ); ?>"><?php echo esc_html( $weftmark_region->name ); ?></option>
				<?php endforeach; ?>
			</select>
		<?php endif; ?>
		<button type="submit" class="wm-btn"><?php esc_html_e( 'Subscribe', 'weftmark' ); ?></button>
	</div>
	<div class="wm-hp" aria-hidden="true"><label><?php esc_html_e( 'Company', 'weftmark' ); ?> <input type="text" name="wm_company" tabindex="-1" autocomplete="off"></label></div>
	<p class="wm-small"><?php esc_html_e( 'One letter a month: new drops from the looms, maker stories and care tips. Unsubscribe any time.', 'weftmark' ); ?></p>
</form>
