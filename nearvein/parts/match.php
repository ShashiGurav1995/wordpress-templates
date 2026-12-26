<?php
/**
 * Group finder: tubes from a donor group to the bags it can fill.
 *
 * @package Nearvein
 */

$nearvein_groups = array( 'O-', 'O+', 'A-', 'A+', 'B-', 'B+', 'AB-', 'AB+' );
?>
<div class="match" data-match>
	<div class="match__mode" role="group" aria-label="<?php esc_attr_e( 'Direction', 'nearvein' ); ?>">
		<button type="button" data-mode="give" aria-pressed="true"><?php esc_html_e( 'I want to give', 'nearvein' ); ?></button>
		<button type="button" data-mode="get" aria-pressed="false"><?php esc_html_e( 'Someone needs blood', 'nearvein' ); ?></button>
	</div>
	<div class="match__pick" role="group" aria-label="<?php esc_attr_e( 'Blood group', 'nearvein' ); ?>">
		<?php foreach ( $nearvein_groups as $nearvein_g ) : ?>
			<button type="button" data-g="<?php echo esc_attr( $nearvein_g ); ?>" aria-pressed="<?php echo 'O+' === $nearvein_g ? 'true' : 'false'; ?>"><?php echo esc_html( str_replace( '-', '−', $nearvein_g ) ); ?></button>
		<?php endforeach; ?>
	</div>
	<svg class="match__tubes" viewBox="0 0 800 150" preserveAspectRatio="none" aria-hidden="true"><?php foreach ( $nearvein_groups as $nearvein_i => $nearvein_g ) : ?><path class="wall" data-i="<?php echo (int) $nearvein_i; ?>"/><path class="flow" data-i="<?php echo (int) $nearvein_i; ?>"/><?php endforeach; ?></svg>
	<div class="match__bags" aria-hidden="true">
		<?php foreach ( $nearvein_groups as $nearvein_g ) : ?>
			<div class="bag" data-g="<?php echo esc_attr( $nearvein_g ); ?>"><svg viewBox="0 0 80 104"><defs><clipPath id="bag-<?php echo esc_attr( sanitize_title( str_replace( array( '+', '-' ), array( 'p', 'n' ), $nearvein_g ) ) ); ?>"><path d="M12 8h56a8 8 0 0 1 8 8v58c0 14-12 22-24 22H28C16 96 4 88 4 74V16a8 8 0 0 1 8-8z"/></clipPath></defs><path class="bag__skin" d="M12 8h56a8 8 0 0 1 8 8v58c0 14-12 22-24 22H28C16 96 4 88 4 74V16a8 8 0 0 1 8-8z"/><g clip-path="url(#bag-<?php echo esc_attr( sanitize_title( str_replace( array( '+', '-' ), array( 'p', 'n' ), $nearvein_g ) ) ); ?>)"><path class="bag__fill" d="M-90 22q22-9 45 0t45 0 45 0 45 0 45 0 45 0V110H-90z"/></g></svg><span><?php echo esc_html( str_replace( '-', '−', $nearvein_g ) ); ?></span></div>
		<?php endforeach; ?>
	</div>
	<p class="match__say" aria-live="polite" data-give="<?php esc_attr_e( '%1$s red cells can go to %2$s.', 'nearvein' ); ?>" data-get="<?php esc_attr_e( 'Someone with %1$s can receive red cells from %2$s.', 'nearvein' ); ?>" data-all="<?php esc_attr_e( 'every group', 'nearvein' ); ?>"></p>
</div>
