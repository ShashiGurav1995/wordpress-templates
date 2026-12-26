<?php
defined( 'ABSPATH' ) || exit;
$u = wp_unique_id( 'fdj' );
?>
<form class="fd-form fd-panel" data-fd="join" novalidate>
	<p class="fd-field"><label for="<?php echo esc_attr( $u ); ?>n"><?php esc_html_e( 'Name on the listing', 'frontdesk-care' ); ?></label><input id="<?php echo esc_attr( $u ); ?>n" name="name" required autocomplete="organization"></p>
	<p class="fd-field"><label for="<?php echo esc_attr( $u ); ?>e"><?php esc_html_e( 'Email', 'frontdesk-care' ); ?></label><input id="<?php echo esc_attr( $u ); ?>e" type="email" name="email" required autocomplete="email"></p>
	<p class="fd-field"><label for="<?php echo esc_attr( $u ); ?>q"><?php esc_html_e( 'Qualifications', 'frontdesk-care' ); ?></label><input id="<?php echo esc_attr( $u ); ?>q" name="credential"></p>
	<p class="fd-field"><label for="<?php echo esc_attr( $u ); ?>r"><?php esc_html_e( 'Registration or certificate number', 'frontdesk-care' ); ?></label><input id="<?php echo esc_attr( $u ); ?>r" name="reg"></p>
	<p class="fd-field"><label for="<?php echo esc_attr( $u ); ?>c"><?php echo esc_html( ucfirst( fdc_profile( 'city' )['one'] ) ); ?></label><select id="<?php echo esc_attr( $u ); ?>c" name="city"><?php echo fdc_options( 'fdc_city', '', __( 'Choose', 'frontdesk-care' ) ); // phpcs:ignore ?></select></p>
	<p class="fd-field fd-field--wide"><label for="<?php echo esc_attr( $u ); ?>a"><?php esc_html_e( 'What should people know about you?', 'frontdesk-care' ); ?></label><textarea id="<?php echo esc_attr( $u ); ?>a" name="about" rows="4"></textarea></p>
	<p class="fd-trap" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></p>
	<p class="fd-error" role="alert" hidden></p>
	<button class="fd-btn"><?php esc_html_e( 'Send for checking', 'frontdesk-care' ); ?></button>
	<p class="fd-note"><?php esc_html_e( 'A person checks every listing before it goes live.', 'frontdesk-care' ); ?></p>
</form>
