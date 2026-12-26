<?php
/**
 * Next possible donation date.
 *
 * @package Nearvein
 */

?>
<form class="datecheck" data-date data-m="<?php echo absint( nearvein_t( 'gap_m' ) ); ?>" data-f="<?php echo absint( nearvein_t( 'gap_f' ) ); ?>">
	<div class="cpk-field"><label for="last"><?php esc_html_e( 'Last donation', 'nearvein' ); ?></label><input type="date" id="last" max="<?php echo esc_attr( current_time( 'Y-m-d' ) ); ?>"></div>
	<fieldset><legend><?php esc_html_e( 'Donor', 'nearvein' ); ?></legend>
		<label class="cpk-choice"><input type="radio" name="sex" value="f" checked><span><?php esc_html_e( 'Woman', 'nearvein' ); ?></span></label>
		<label class="cpk-choice"><input type="radio" name="sex" value="m"><span><?php esc_html_e( 'Man', 'nearvein' ); ?></span></label>
	</fieldset>
	<div class="datecheck__out" aria-live="polite">
		<span class="tube tube--big"><i style="--f:0"></i></span>
		<p data-out data-wait="<?php esc_attr_e( 'You can give again from %1$s, in %2$d days.', 'nearvein' ); ?>" data-ready="<?php esc_attr_e( 'Enough time has passed since %1$s. Book a slot when you feel well.', 'nearvein' ); ?>"><?php esc_html_e( 'Pick a date to see the day you can give again.', 'nearvein' ); ?></p>
	</div>
</form>
