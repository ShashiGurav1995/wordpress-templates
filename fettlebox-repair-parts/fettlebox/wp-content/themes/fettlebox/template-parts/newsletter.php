<?php
/**
 * Newsletter band.
 *
 * @package Fettlebox
 */

if ( ! defined( 'ABSPATH' ) || ! fettlebox_has_core() ) {
	return;
}
?>
<section class="section section--blue" id="newsletter">
	<div class="wrap newsletter-band">
		<div>
			<h2><?php esc_html_e( 'One repair tip a month', 'fettlebox' ); ?></h2>
			<p class="muted mb-0"><?php esc_html_e( 'Seasonal maintenance reminders and the fixes our technicians see most. No sales blasts.', 'fettlebox' ); ?></p>
		</div>
		<?php fettlebox_newsletter_form( isset( $args['source'] ) ? $args['source'] : 'band' ); ?>
	</div>
</section>
