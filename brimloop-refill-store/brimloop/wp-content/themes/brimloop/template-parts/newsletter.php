<?php
/**
 * Newsletter band.
 *
 * @package Brimloop
 */

?>
<section class="newsletter" aria-labelledby="newsletter-title">
	<div class="container newsletter__grid">
		<div>
			<p class="eyebrow"><?php esc_html_e( 'The Refill Note', 'brimloop' ); ?></p>
			<h2 id="newsletter-title"><?php esc_html_e( 'Make room for good.', 'brimloop' ); ?></h2>
			<p><?php esc_html_e( 'Fresh rituals, refill reminders and 15% off your first order, sent gently and never too often. Unsubscribe any time.', 'brimloop' ); ?></p>
		</div>
		<div><?php brimloop_newsletter_form( 'band' ); ?></div>
	</div>
</section>
