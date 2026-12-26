<?php
defined( 'ABSPATH' ) || exit;
if ( ! is_tax( array( 'fdc_service', 'fdc_city' ) ) ) {
	return;
}
$t   = get_queried_object();
$lo  = get_term_meta( $t->term_id, 'fdc_low', true );
$hi  = get_term_meta( $t->term_id, 'fdc_high', true );
$svc = 'fdc_service' === $t->taxonomy;
?>
<div class="fd-term__head">
	<h1><?php echo esc_html( fdc_term_title( $t ) ); ?></h1>
	<?php if ( $t->description ) : ?><p class="fd-term__lead"><?php echo esc_html( $t->description ); ?></p><?php endif; ?>
</div>
<?php if ( $svc && $lo ) : ?>
<dl class="fd-term__facts">
	<div><dt><?php esc_html_e( 'Usual price', 'frontdesk-care' ); ?></dt><dd><?php echo esc_html( fdc_range( $t->term_id ) ); ?></dd></div>
	<?php if ( get_term_meta( $t->term_id, 'fdc_minutes', true ) ) : ?><div><dt><?php esc_html_e( 'Usual length', 'frontdesk-care' ); ?></dt><dd><?php echo esc_html( sprintf( /* translators: %s: minutes */ __( '%s minutes', 'frontdesk-care' ), get_term_meta( $t->term_id, 'fdc_minutes', true ) ) ); ?></dd></div><?php endif; ?>
	<?php if ( get_term_meta( $t->term_id, 'fdc_affects', true ) ) : ?><div class="is-wide"><dt><?php esc_html_e( 'What changes the price', 'frontdesk-care' ); ?></dt><dd><?php echo esc_html( get_term_meta( $t->term_id, 'fdc_affects', true ) ); ?></dd></div><?php endif; ?>
</dl>
<?php endif; ?>
