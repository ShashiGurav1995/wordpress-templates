<?php
defined( 'ABSPATH' ) || exit;
$f = fdc_filters();
$s = fdc_profile( 'service' );
$c = fdc_profile( 'city' );
$u = wp_unique_id( 'fd' );
?>
<form class="fd-search__form" role="search" action="<?php echo esc_url( get_post_type_archive_link( 'fdc_provider' ) ); ?>">
	<p class="fd-field"><label for="<?php echo esc_attr( $u ); ?>s"><?php echo esc_html( ucfirst( $s['one'] ) ); ?></label>
		<select id="<?php echo esc_attr( $u ); ?>s" name="service"><?php echo fdc_options( 'fdc_service', isset( $f['service'] ) ? $f['service'] : '', sprintf( /* translators: %s: service */ __( 'Any %s', 'frontdesk-care' ), $s['one'] ) ); // phpcs:ignore ?></select></p>
	<p class="fd-field"><label for="<?php echo esc_attr( $u ); ?>c"><?php echo esc_html( ucfirst( $c['one'] ) ); ?></label>
		<select id="<?php echo esc_attr( $u ); ?>c" name="city"><?php echo fdc_options( 'fdc_city', isset( $f['city'] ) ? $f['city'] : '', sprintf( /* translators: %s: city */ __( 'Any %s', 'frontdesk-care' ), $c['one'] ) ); // phpcs:ignore ?></select></p>
	<button class="fd-btn"><?php echo fdc_icon( 'search' ); // phpcs:ignore ?><span><?php echo esc_html( $a['button'] ? $a['button'] : sprintf( /* translators: %s: providers */ __( 'Find %s', 'frontdesk-care' ), fdc_profile( 'provider' )['many'] ) ); ?></span></button>
</form>
