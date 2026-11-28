<?php
/**
 * Newsletter band.
 *
 * @package Coverlore
 */

?>
<section class="newsletter" aria-labelledby="newsletter-title">
	<div class="container newsletter__grid">
		<div>
			<p class="eyebrow"><?php esc_html_e( 'A very good inbox', 'coverlore' ); ?></p>
			<h2 id="newsletter-title"><?php esc_html_e( 'New drops, first.', 'coverlore' ); ?></h2>
			<p><?php esc_html_e( 'Fresh prints, helpful phone things and 10% off your first order, sent at a sensible pace. Unsubscribe any time.', 'coverlore' ); ?></p>
		</div>
		<div><?php coverlore_newsletter_form( 'band' ); ?></div>
	</div>
</section>
