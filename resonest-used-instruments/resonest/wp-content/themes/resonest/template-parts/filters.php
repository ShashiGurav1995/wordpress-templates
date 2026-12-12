<?php
/**
 * Listing filters (sidebar on desktop, drawer on mobile).
 *
 * @package Resonest
 */

if ( ! resonest_core_active() ) {
	return;
}
$action  = is_tax() ? get_term_link( get_queried_object() ) : get_post_type_archive_link( 'rn_listing' );
$on_fam  = is_tax( 'rn_family' ) ? get_queried_object() : null;
$conds   = array_filter( (array) resonest_filter( 'condition' ) );
$parent  = $on_fam ? $on_fam->term_id : 0;
$fams    = get_terms( array( 'taxonomy' => 'rn_family', 'parent' => $parent, 'hide_empty' => true ) );
$brands  = is_tax( 'rn_brand' ) ? array() : get_terms( array( 'taxonomy' => 'rn_brand', 'hide_empty' => true ) );
$checked = static function ( $key ) {
	return resonest_filter( $key ) ? ' checked' : '';
};
?>
<form class="rn-filters" id="rn-filters" method="get" action="<?php echo esc_url( $action ); ?>" aria-label="<?php esc_attr_e( 'Filter instruments', 'resonest' ); ?>">
	<div class="rn-filters__head">
		<h2><?php esc_html_e( 'Filter', 'resonest' ); ?></h2>
		<button type="button" class="rn-filters__close" data-rn-filters-close><?php echo resonest_icon( 'close', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="screen-reader-text"><?php esc_html_e( 'Close filters', 'resonest' ); ?></span></button>
	</div>

	<p class="rn-field">
		<label for="rn-f-s"><?php esc_html_e( 'Keywords', 'resonest' ); ?></label>
		<input id="rn-f-s" type="search" name="s" value="<?php echo esc_attr( resonest_filter( 's' ) ); ?>" placeholder="<?php esc_attr_e( 'Model, year, colour', 'resonest' ); ?>">
	</p>

	<?php if ( $fams && ! is_wp_error( $fams ) ) : ?>
		<p class="rn-field">
			<label for="rn-f-family"><?php echo $on_fam ? esc_html__( 'Type', 'resonest' ) : esc_html__( 'Instrument family', 'resonest' ); ?></label>
			<select id="rn-f-family" name="family">
				<option value=""><?php echo $on_fam ? esc_html( sprintf( /* translators: %s: family */ __( 'All %s', 'resonest' ), strtolower( $on_fam->name ) ) ) : esc_html__( 'All families', 'resonest' ); ?></option>
				<?php foreach ( $fams as $t ) : ?>
					<option value="<?php echo esc_attr( $t->slug ); ?>" <?php selected( resonest_filter( 'family' ), $t->slug ); ?>><?php echo esc_html( $t->name ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
	<?php endif; ?>

	<?php if ( $brands && ! is_wp_error( $brands ) ) : ?>
		<p class="rn-field">
			<label for="rn-f-brand"><?php esc_html_e( 'Maker', 'resonest' ); ?></label>
			<select id="rn-f-brand" name="brand">
				<option value=""><?php esc_html_e( 'Any maker', 'resonest' ); ?></option>
				<?php foreach ( $brands as $t ) : ?>
					<option value="<?php echo esc_attr( $t->slug ); ?>" <?php selected( resonest_filter( 'brand' ), $t->slug ); ?>><?php echo esc_html( $t->name ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
	<?php endif; ?>

	<fieldset class="rn-filters__group">
		<legend><?php esc_html_e( 'Condition', 'resonest' ); ?></legend>
		<?php foreach ( resonest_conditions() as $key => $c ) : ?>
			<label class="rn-check rn-check--grade">
				<input type="checkbox" name="condition[]" value="<?php echo esc_attr( $key ); ?>" <?php checked( in_array( $key, $conds, true ) ); ?>>
				<span><?php echo esc_html( $c['label'] ); ?></span>
				<span class="rn-grade" aria-hidden="true"><?php for ( $i = 6; $i >= 1; $i-- ) { echo '<i class="' . ( $i <= $c['grade'] ? 'on' : '' ) . '"></i>'; } ?></span>
			</label>
		<?php endforeach; ?>
	</fieldset>

	<fieldset class="rn-filters__group">
		<legend><?php esc_html_e( 'Price', 'resonest' ); ?></legend>
		<div class="rn-filters__range">
			<label><span class="screen-reader-text"><?php esc_html_e( 'Minimum price', 'resonest' ); ?></span><span class="rn-input-money"><span><?php echo esc_html( resonest_setting( 'currency' ) ); ?></span><input type="number" name="min" min="0" step="10" inputmode="numeric" placeholder="<?php esc_attr_e( 'Min', 'resonest' ); ?>" value="<?php echo esc_attr( resonest_filter( 'min' ) ); ?>"></span></label>
			<span aria-hidden="true">to</span>
			<label><span class="screen-reader-text"><?php esc_html_e( 'Maximum price', 'resonest' ); ?></span><span class="rn-input-money"><span><?php echo esc_html( resonest_setting( 'currency' ) ); ?></span><input type="number" name="max" min="0" step="10" inputmode="numeric" placeholder="<?php esc_attr_e( 'Max', 'resonest' ); ?>" value="<?php echo esc_attr( resonest_filter( 'max' ) ); ?>"></span></label>
		</div>
	</fieldset>

	<fieldset class="rn-filters__group">
		<legend><?php esc_html_e( 'Try before you buy', 'resonest' ); ?></legend>
		<label class="rn-check"><input type="checkbox" name="playtest" value="1"<?php echo esc_attr( $checked( 'playtest' ) ); ?>> <span><?php esc_html_e( 'Free play-test', 'resonest' ); ?></span></label>
		<label class="rn-check"><input type="checkbox" name="rental" value="1"<?php echo esc_attr( $checked( 'rental' ) ); ?>> <span><?php esc_html_e( 'Rent-to-try', 'resonest' ); ?></span></label>
		<label class="rn-check"><input type="checkbox" name="offers" value="1"<?php echo esc_attr( $checked( 'offers' ) ); ?>> <span><?php esc_html_e( 'Takes offers', 'resonest' ); ?></span></label>
	</fieldset>

	<fieldset class="rn-filters__group">
		<legend><?php esc_html_e( 'Delivery and seller', 'resonest' ); ?></legend>
		<label class="rn-check"><input type="checkbox" name="ship" value="1"<?php echo esc_attr( $checked( 'ship' ) ); ?>> <span><?php esc_html_e( 'Ships to me', 'resonest' ); ?></span></label>
		<label class="rn-check"><input type="checkbox" name="pickup" value="1"<?php echo esc_attr( $checked( 'pickup' ) ); ?>> <span><?php esc_html_e( 'Local pickup', 'resonest' ); ?></span></label>
		<label class="rn-check"><input type="checkbox" name="verified" value="1"<?php echo esc_attr( $checked( 'verified' ) ); ?>> <span><?php esc_html_e( 'ID-verified sellers only', 'resonest' ); ?></span></label>
		<p class="rn-field">
			<label for="rn-f-city"><?php esc_html_e( 'Town or city', 'resonest' ); ?></label>
			<input id="rn-f-city" type="text" name="city" value="<?php echo esc_attr( resonest_filter( 'city' ) ); ?>" placeholder="<?php esc_attr_e( 'e.g. Austin', 'resonest' ); ?>">
		</p>
		<label class="rn-check"><input type="checkbox" name="sold" value="1"<?php echo esc_attr( $checked( 'sold' ) ); ?>> <span><?php esc_html_e( 'Show sold prices too', 'resonest' ); ?></span></label>
	</fieldset>

	<?php if ( resonest_filter( 'sort' ) ) : ?>
		<input type="hidden" name="sort" value="<?php echo esc_attr( resonest_filter( 'sort' ) ); ?>">
	<?php endif; ?>
	<div class="rn-filters__submit">
		<button type="submit" class="rn-btn rn-btn--primary rn-btn--wide"><?php esc_html_e( 'Show instruments', 'resonest' ); ?></button>
		<?php if ( resonest_active_filters() ) : ?>
			<a class="rn-filters__reset" href="<?php echo esc_url( $action ); ?>"><?php esc_html_e( 'Clear all', 'resonest' ); ?></a>
		<?php endif; ?>
	</div>
</form>
