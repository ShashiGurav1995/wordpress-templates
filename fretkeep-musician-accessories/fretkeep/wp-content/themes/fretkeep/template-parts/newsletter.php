<?php
/**
 * Newsletter band.
 *
 * @package Fretkeep
 */

?>
<section class="newsletter" aria-labelledby="newsletter-title">
	<div class="container newsletter__grid">
		<div>
			<h2 id="newsletter-title"><?php esc_html_e( 'Get the Setlist', 'fretkeep' ); ?></h2>
			<p><?php esc_html_e( 'Setup tips from the bench, new gear from independent makers and 10% off your first order. Twice a month, and you can unsubscribe any time.', 'fretkeep' ); ?></p>
		</div>
		<div><?php fretkeep_newsletter_form( 'band' ); ?></div>
	</div>
</section>
