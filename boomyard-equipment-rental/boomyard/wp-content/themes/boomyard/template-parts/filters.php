<?php
/**
 * Listing filters (sidebar on desktop, drawer on mobile).
 *
 * @package Boomyard
 */

if ( ! boomyard_core_active() ) {
	return;
}
$action  = is_tax() ? get_term_link( get_queried_object() ) : get_post_type_archive_link( 'by_listing' );
$on_fam  = is_tax( 'by_category' ) ? get_queried_object() : null;
$conds   = array_filter( (array) boomyard_filter( 'condition' ) );
$parent  = $on_fam ? $on_fam->term_id : 0;
$fams    = get_terms( array( 'taxonomy' => 'by_category', 'parent' => $parent, 'hide_empty' => true ) );
$brands  = is_tax( 'by_make' ) ? array() : get_terms( array( 'taxonomy' => 'by_make', 'hide_empty' => true ) );
$checked = static function ( $key ) {
	return boomyard_filter( $key ) ? ' checked' : '';
};
?>
<form class="by-filters" id="by-filters" method="get" action="<?php echo esc_url( $action ); ?>" aria-label="<?php esc_attr_e( 'Filter machines', 'boomyard' ); ?>">
	<div class="by-filters__head">
		<h2><?php esc_html_e( 'Filter', 'boomyard' ); ?></h2>
		<button type="button" class="by-filters__close" data-by-filters-close><?php echo boomyard_icon( 'close', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="screen-reader-text"><?php esc_html_e( 'Close filters', 'boomyard' ); ?></span></button>
	</div>

	<p class="by-field">
		<label for="by-f-s"><?php esc_html_e( 'Keywords', 'boomyard' ); ?></label>
		<input id="by-f-s" type="search" name="s" value="<?php echo esc_attr( boomyard_filter( 's' ) ); ?>" placeholder="<?php esc_attr_e( 'Model, year, colour', 'boomyard' ); ?>">
	</p>

	<?php if ( $fams && ! is_wp_error( $fams ) ) : ?>
		<p class="by-field">
			<label for="by-f-family"><?php echo $on_fam ? esc_html__( 'Type', 'boomyard' ) : esc_html__( 'Equipment type', 'boomyard' ); ?></label>
			<select id="by-f-family" name="family">
				<option value=""><?php echo $on_fam ? esc_html( sprintf( /* translators: %s: family */ __( 'All %s', 'boomyard' ), strtolower( $on_fam->name ) ) ) : esc_html__( 'All families', 'boomyard' ); ?></option>
				<?php foreach ( $fams as $t ) : ?>
					<option value="<?php echo esc_attr( $t->slug ); ?>" <?php selected( boomyard_filter( 'family' ), $t->slug ); ?>><?php echo esc_html( $t->name ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
	<?php endif; ?>

	<?php if ( $brands && ! is_wp_error( $brands ) ) : ?>
		<p class="by-field">
			<label for="by-f-brand"><?php esc_html_e( 'Maker', 'boomyard' ); ?></label>
			<select id="by-f-brand" name="brand">
				<option value=""><?php esc_html_e( 'Any maker', 'boomyard' ); ?></option>
				<?php foreach ( $brands as $t ) : ?>
					<option value="<?php echo esc_attr( $t->slug ); ?>" <?php selected( boomyard_filter( 'brand' ), $t->slug ); ?>><?php echo esc_html( $t->name ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
	<?php endif; ?>

	<fieldset class="by-filters__group">
		<legend><?php esc_html_e( 'Condition', 'boomyard' ); ?></legend>
		<?php foreach ( boomyard_conditions() as $key => $c ) : ?>
			<label class="by-check by-check--grade">
				<input type="checkbox" name="condition[]" value="<?php echo esc_attr( $key ); ?>" <?php checked( in_array( $key, $conds, true ) ); ?>>
				<span><?php echo esc_html( $c['label'] ); ?></span>
				<span class="by-grade" aria-hidden="true"><?php for ( $i = boomyard_grade_max(); $i >= 1; $i-- ) { echo '<i class="' . ( $i <= $c['grade'] ? 'on' : '' ) . '"></i>'; } ?></span>
			</label>
		<?php endforeach; ?>
	</fieldset>

	<fieldset class="by-filters__group">
		<legend><?php esc_html_e( 'Day rate', 'boomyard' ); ?></legend>
		<div class="by-filters__range">
			<label><span class="screen-reader-text"><?php esc_html_e( 'Minimum price', 'boomyard' ); ?></span><span class="by-input-money"><span><?php echo esc_html( boomyard_setting( 'currency' ) ); ?></span><input type="number" name="min" min="0" step="10" inputmode="numeric" placeholder="<?php esc_attr_e( 'Min', 'boomyard' ); ?>" value="<?php echo esc_attr( boomyard_filter( 'min' ) ); ?>"></span></label>
			<span aria-hidden="true">to</span>
			<label><span class="screen-reader-text"><?php esc_html_e( 'Maximum price', 'boomyard' ); ?></span><span class="by-input-money"><span><?php echo esc_html( boomyard_setting( 'currency' ) ); ?></span><input type="number" name="max" min="0" step="10" inputmode="numeric" placeholder="<?php esc_attr_e( 'Max', 'boomyard' ); ?>" value="<?php echo esc_attr( boomyard_filter( 'max' ) ); ?>"></span></label>
		</div>
	</fieldset>

	<fieldset class="by-filters__group">
		<legend><?php esc_html_e( 'Rental options', 'boomyard' ); ?></legend>
		<label class="by-check"><input type="checkbox" name="viewing" value="1"<?php echo esc_attr( $checked( 'viewing' ) ); ?>> <span><?php esc_html_e( 'Yard inspection', 'boomyard' ); ?></span></label>
		<label class="by-check"><input type="checkbox" name="instant" value="1"<?php echo esc_attr( $checked( 'instant' ) ); ?>> <span><?php esc_html_e( 'Instant booking', 'boomyard' ); ?></span></label>
		<label class="by-check"><input type="checkbox" name="quotes" value="1"<?php echo esc_attr( $checked( 'quotes' ) ); ?>> <span><?php esc_html_e( 'Long-term quotes', 'boomyard' ); ?></span></label>
	</fieldset>

	<fieldset class="by-filters__group">
		<legend><?php esc_html_e( 'Delivery and owner', 'boomyard' ); ?></legend>
		<label class="by-check"><input type="checkbox" name="delivery" value="1"<?php echo esc_attr( $checked( 'delivery' ) ); ?>> <span><?php esc_html_e( 'Delivery available', 'boomyard' ); ?></span></label>
		<label class="by-check"><input type="checkbox" name="pickup" value="1"<?php echo esc_attr( $checked( 'pickup' ) ); ?>> <span><?php esc_html_e( 'Yard pickup', 'boomyard' ); ?></span></label>
		<label class="by-check"><input type="checkbox" name="verified" value="1"<?php echo esc_attr( $checked( 'verified' ) ); ?>> <span><?php esc_html_e( 'ID-verified owners only', 'boomyard' ); ?></span></label>
		<p class="by-field">
			<label for="by-f-city"><?php esc_html_e( 'Town or city', 'boomyard' ); ?></label>
			<input id="by-f-city" type="text" name="city" value="<?php echo esc_attr( boomyard_filter( 'city' ) ); ?>" placeholder="<?php esc_attr_e( 'e.g. Austin', 'boomyard' ); ?>">
		</p>
	</fieldset>

	<?php if ( boomyard_filter( 'sort' ) ) : ?>
		<input type="hidden" name="sort" value="<?php echo esc_attr( boomyard_filter( 'sort' ) ); ?>">
	<?php endif; ?>
	<div class="by-filters__submit">
		<button type="submit" class="by-btn by-btn--primary by-btn--wide"><?php esc_html_e( 'Show machines', 'boomyard' ); ?></button>
		<?php if ( boomyard_active_filters() ) : ?>
			<a class="by-filters__reset" href="<?php echo esc_url( $action ); ?>"><?php esc_html_e( 'Clear all', 'boomyard' ); ?></a>
		<?php endif; ?>
	</div>
</form>
