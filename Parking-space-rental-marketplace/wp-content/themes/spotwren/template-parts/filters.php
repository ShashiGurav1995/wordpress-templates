<?php
/**
 * Search and filter bar for the parking archive.
 *
 * @package Spotwren
 */

$f      = spotwren_filters();
$action = is_tax() ? get_term_link( get_queried_object() ) : get_post_type_archive_link( 'spw_space' );
$more   = $f['feat'] || $f['instant'] || $f['rating'] || $f['vehicle'] || $f['max'];
?>
<form class="filters <?php echo $more ? 'is-more' : ''; ?>" method="get" action="<?php echo esc_url( $action ); ?>" role="search" data-filters>
	<div class="f f--q"><label for="f-q"><?php esc_html_e( 'Search', 'spotwren' ); ?></label><input id="f-q" name="q" value="<?php echo esc_attr( $f['q'] ); ?>" placeholder="<?php esc_attr_e( 'Street, landmark or keyword', 'spotwren' ); ?>"></div>
	<?php if ( ! is_tax( 'spw_area' ) ) : ?>
		<div class="f"><label for="f-area"><?php esc_html_e( 'Neighborhood', 'spotwren' ); ?></label>
			<select id="f-area" name="area"><option value=""><?php esc_html_e( 'All', 'spotwren' ); ?></option>
				<?php foreach ( spw_areas() as $slug => $a ) : ?><option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $f['area'], $slug ); ?>><?php echo esc_html( $a['name'] ); ?></option><?php endforeach; ?>
			</select></div>
	<?php endif; ?>
	<?php if ( ! is_tax( 'spw_type' ) ) : ?>
		<div class="f"><label for="f-type"><?php esc_html_e( 'Type', 'spotwren' ); ?></label>
			<select id="f-type" name="type"><option value=""><?php esc_html_e( 'Any type', 'spotwren' ); ?></option>
				<?php foreach ( spw_types() as $slug => $l ) : ?><option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $f['type'], $slug ); ?>><?php echo esc_html( $l ); ?></option><?php endforeach; ?>
			</select></div>
	<?php endif; ?>
	<div class="f"><label for="f-date"><?php esc_html_e( 'Free on', 'spotwren' ); ?></label><input id="f-date" type="date" name="date" max="<?php echo esc_attr( current_datetime()->modify( '+' . (int) spw_setting( 'book_ahead' ) . ' days' )->format( 'Y-m-d' ) ); ?>" min="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>" value="<?php echo esc_attr( $f['date'] ); ?>"></div>
	<div class="f f--seg"><span><?php esc_html_e( 'Book by', 'spotwren' ); ?></span>
		<div class="seg">
			<label><input type="radio" name="mode" value="" <?php checked( '', $f['mode'] ); ?>><span><?php esc_html_e( 'Any', 'spotwren' ); ?></span></label>
			<?php foreach ( spw_modes() as $k => $m ) : ?><label><input type="radio" name="mode" value="<?php echo esc_attr( $k ); ?>" <?php checked( $k, $f['mode'] ); ?>><span><?php echo esc_html( $m['label'] ); ?></span></label><?php endforeach; ?>
		</div>
	</div>
	<button type="button" class="btn btn--ghost btn--sm" data-more aria-expanded="<?php echo $more ? 'true' : 'false'; ?>"><?php echo spotwren_icon( 'filter' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'More', 'spotwren' ); ?></button>
	<button type="submit" class="btn btn--primary btn--sm"><?php esc_html_e( 'Update', 'spotwren' ); ?></button>
	<div class="more-filters">
		<div class="f" style="max-width:180px"><label for="f-max"><?php esc_html_e( 'Max price', 'spotwren' ); ?></label><input id="f-max" type="number" name="max" min="0" step="1" value="<?php echo $f['max'] ? esc_attr( $f['max'] ) : ''; ?>" placeholder="<?php esc_attr_e( 'per unit', 'spotwren' ); ?>"></div>
		<div class="f" style="max-width:220px"><label for="f-veh"><?php esc_html_e( 'Fits my vehicle', 'spotwren' ); ?></label>
			<select id="f-veh" name="vehicle"><option value=""><?php esc_html_e( 'Any', 'spotwren' ); ?></option><?php foreach ( spw_vehicle_sizes() as $k => $l ) : ?><option value="<?php echo esc_attr( $k ); ?>" <?php selected( $f['vehicle'], $k ); ?>><?php echo esc_html( $l ); ?></option><?php endforeach; ?></select></div>
		<div class="f" style="max-width:160px"><label for="f-rating"><?php esc_html_e( 'Rating', 'spotwren' ); ?></label>
			<select id="f-rating" name="rating"><option value=""><?php esc_html_e( 'Any', 'spotwren' ); ?></option><option value="4" <?php selected( 4.0, $f['rating'] ); ?>>4.0+</option><option value="4.5" <?php selected( 4.5, $f['rating'] ); ?>>4.5+</option><option value="4.8" <?php selected( 4.8, $f['rating'] ); ?>>4.8+</option></select></div>
		<div class="f" style="flex:3">
			<span><?php esc_html_e( 'Features', 'spotwren' ); ?></span>
			<div class="spw-chips">
				<label class="check-pill"><input type="checkbox" name="instant" value="1" <?php checked( $f['instant'] ); ?>> <?php esc_html_e( 'Instant book', 'spotwren' ); ?></label>
				<?php foreach ( spw_features() as $k => $l ) : ?><label class="check-pill"><input type="checkbox" name="feat[]" value="<?php echo esc_attr( $k ); ?>" <?php checked( in_array( $k, $f['feat'], true ) ); ?>> <?php echo esc_html( $l ); ?></label><?php endforeach; ?>
			</div>
		</div>
	</div>
	<input type="hidden" name="sort" value="<?php echo esc_attr( $f['sort'] ); ?>">
</form>
