<?php
/**
 * Newsletter band.
 *
 * @package Benchwren
 */

?>
<section class="newsletter" aria-labelledby="newsletter-title">
	<div class="container newsletter__grid">
		<div>
			<p class="eyebrow"><?php esc_html_e( 'The Bench Letter', 'benchwren' ); ?></p>
			<h2 id="newsletter-title"><?php esc_html_e( 'Get our free first-build guide', 'benchwren' ); ?></h2>
			<p><?php esc_html_e( 'Twelve pages on tools, glue, lighting and patience, plus new kit drops and build-along dates. Unsubscribe any time.', 'benchwren' ); ?></p>
		</div>
		<div><?php benchwren_newsletter_form( 'band' ); ?></div>
	</div>
</section>
