<?php defined( 'ABSPATH' ) || exit; ?>
<div data-fd="manage">
	<form class="fd-panel fd-form fd-manage__find" data-find>
		<h2><?php esc_html_e( 'Open your booking', 'frontdesk-care' ); ?></h2>
		<p class="fd-field fd-field--wide"><label for="fd-link"><?php esc_html_e( 'Paste the private link from your email', 'frontdesk-care' ); ?></label><input id="fd-link" name="link" autocomplete="off"></p>
		<p class="fd-error" role="alert" hidden></p>
		<button class="fd-btn"><?php esc_html_e( 'Open booking', 'frontdesk-care' ); ?></button>
	</form>
	<div data-out aria-live="polite"></div>
	<noscript><p><?php esc_html_e( 'This page needs JavaScript to open your booking privately.', 'frontdesk-care' ); ?></p></noscript>
</div>
