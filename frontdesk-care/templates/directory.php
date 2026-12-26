<?php
defined( 'ABSPATH' ) || exit;
$f = $a['filters'] ? fdc_filters() : array();
foreach ( array( 'service' => 'fdc_service', 'city' => 'fdc_city' ) as $k => $tax ) {
	if ( $a[ $k ] ) {
		$f[ $k ] = $a[ $k ];
	}
	if ( is_tax( $tax ) ) {
		$f[ $k ] = get_queried_object()->slug;
	}
}
$q    = new WP_Query( fdc_directory_args( $f, (int) $a['limit'] ) );
$many = fdc_profile( 'provider' )['many'];
$one  = fdc_profile( 'provider' )['one'];
$base = is_tax() ? get_term_link( get_queried_object() ) : get_post_type_archive_link( 'fdc_provider' );
?>
<div data-fd="directory">
<?php if ( $a['filters'] ) : ?>
	<form class="fd-filters" action="<?php echo esc_url( $base ); ?>" aria-label="<?php esc_attr_e( 'Filters', 'frontdesk-care' ); ?>">
		<?php if ( ! is_tax( 'fdc_service' ) ) : ?><p class="fd-field"><label for="fd-f-s"><?php echo esc_html( ucfirst( fdc_profile( 'service' )['one'] ) ); ?></label><select id="fd-f-s" name="service"><?php echo fdc_options( 'fdc_service', isset( $f['service'] ) ? $f['service'] : '', __( 'All', 'frontdesk-care' ) ); // phpcs:ignore ?></select></p><?php endif; ?>
		<?php if ( ! is_tax( 'fdc_city' ) ) : ?><p class="fd-field"><label for="fd-f-c"><?php echo esc_html( ucfirst( fdc_profile( 'city' )['one'] ) ); ?></label><select id="fd-f-c" name="city"><?php echo fdc_options( 'fdc_city', isset( $f['city'] ) ? $f['city'] : '', __( 'All', 'frontdesk-care' ) ); // phpcs:ignore ?></select></p><?php endif; ?>
		<p class="fd-field"><label for="fd-f-m"><?php esc_html_e( 'How', 'frontdesk-care' ); ?></label><select id="fd-f-m" name="mode"><option value=""><?php esc_html_e( 'Any way', 'frontdesk-care' ); ?></option><?php foreach ( fdc_profile( 'modes' ) as $k => $l ) : ?><option value="<?php echo esc_attr( $k ); ?>" <?php selected( isset( $f['mode'] ) ? $f['mode'] : '', $k ); ?>><?php echo esc_html( $l ); ?></option><?php endforeach; ?></select></p>
		<p class="fd-field"><label for="fd-f-o"><?php esc_html_e( 'Sort by', 'frontdesk-care' ); ?></label><select id="fd-f-o" name="sort"><option value=""><?php esc_html_e( 'Our order', 'frontdesk-care' ); ?></option><option value="rating" <?php selected( isset( $f['sort'] ) ? $f['sort'] : '', 'rating' ); ?>><?php esc_html_e( 'Highest rated', 'frontdesk-care' ); ?></option><option value="price" <?php selected( isset( $f['sort'] ) ? $f['sort'] : '', 'price' ); ?>><?php esc_html_e( 'Lowest price', 'frontdesk-care' ); ?></option></select></p>
		<button class="fd-btn fd-btn--quiet"><?php esc_html_e( 'Show results', 'frontdesk-care' ); ?></button>
	</form>
	<p class="fd-count" role="status"><?php echo esc_html( sprintf( '%s %s', number_format_i18n( $q->found_posts ), 1 === (int) $q->found_posts ? $one : $many ) ); ?></p>
<?php endif; ?>
	<div class="fd-list">
		<?php
		foreach ( $q->posts as $p ) {
			echo fdc_template( 'card', array( 'id' => $p->ID, 'level' => $a['filters'] ? 2 : 3 ) ); // phpcs:ignore
		}
		?>
	</div>
	<?php if ( ! $q->posts ) : ?>
		<?php if ( ! wp_count_posts( 'fdc_provider' )->publish ) : ?>
			<div class="fd-empty"><p><?php echo esc_html( sprintf( /* translators: %s: providers */ __( 'No %s are listed yet. Check back soon.', 'frontdesk-care' ), $many ) ); ?></p></div>
		<?php else : ?>
			<div class="fd-empty"><p><?php echo esc_html( sprintf( /* translators: %s: providers */ __( 'No %s match all of those filters. Remove one, or look in another city.', 'frontdesk-care' ), $many ) ); ?></p><a class="fd-btn" href="<?php echo esc_url( get_post_type_archive_link( 'fdc_provider' ) ); ?>"><?php esc_html_e( 'Clear filters', 'frontdesk-care' ); ?></a></div>
		<?php endif; ?>
	<?php endif; ?>
	<?php if ( $a['filters'] && $q->max_num_pages > 1 ) : ?>
		<nav class="fd-pages" aria-label="<?php esc_attr_e( 'Results pages', 'frontdesk-care' ); ?>"><?php
		for ( $i = 1; $i <= $q->max_num_pages; $i++ ) {
			$cur = max( 1, isset( $f['pg'] ) ? (int) $f['pg'] : 1 ) === $i;
			echo '<a href="' . esc_url( add_query_arg( array_filter( array( 'pg' => $i ) + array_diff_key( $f, array( 'pg' => 1 ) ) ), $base ) ) . '"' . ( $cur ? ' aria-current="page"' : '' ) . '>' . (int) $i . '</a>';
		}
		?></nav>
	<?php endif; ?>
	<div class="fd-tray" data-fd-tray data-url="<?php echo esc_url( fdc_page( 'compare' ) ); ?>" hidden><p></p><a class="fd-btn" href="<?php echo esc_url( fdc_page( 'compare' ) ); ?>"><?php esc_html_e( 'Compare side by side', 'frontdesk-care' ); ?></a><button type="button" class="fd-link"><?php esc_html_e( 'Clear', 'frontdesk-care' ); ?></button></div>
</div>
