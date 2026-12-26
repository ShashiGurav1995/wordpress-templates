<?php
/**
 * Plan counter, moved next to the menu by the stylesheet.
 *
 * @package Limbary
 */

if ( ! limbary_portal() ) {
	return;
}
?>
<a class="plan-tab no-print" href="<?php echo esc_url( limbary_url( 'plan' ) ); ?>" hidden><b data-count>0</b> <?php esc_html_e( 'in my plan', 'limbary' ); ?></a>
