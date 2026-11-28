<?php
/**
 * Catalogue filtering: age range, safety standards, free-from claims, in-stock.
 * Price (min_price / max_price) and rating (rating_filter) use WooCommerce's native query params.
 *
 * @package LullhavenCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * WooCommerce reads an empty "max_price=" as 0, which would hide every product.
 * Drop empty price/rating params before any query runs.
 */
add_action(
	'parse_request',
	function () {
		foreach ( array( 'min_price', 'max_price', 'rating_filter' ) as $param ) {
			if ( isset( $_GET[ $param ] ) && '' === trim( (string) wp_unslash( $_GET[ $param ] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended,WordPress.Security.ValidatedSanitizedInput
				unset( $_GET[ $param ], $_REQUEST[ $param ] );
			}
		}
	},
	1
);

/**
 * Read a list-type GET parameter as sanitized slugs.
 *
 * @param string $param Param name.
 * @return string[]
 */
function lhc_get_filter_values( $param ) {
	if ( empty( $_GET[ $param ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return array();
	}
	$raw = wp_unslash( $_GET[ $param ] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	if ( ! is_array( $raw ) ) {
		$raw = explode( ',', (string) $raw );
	}
	return array_values( array_filter( array_map( 'sanitize_title', $raw ) ) );
}

/**
 * Apply filters to the main product query.
 *
 * @param WP_Query $q Query.
 */
function lhc_apply_product_filters( $q ) {
	$tax_query = (array) $q->get( 'tax_query' );

	foreach ( lhc_taxonomy_definitions() as $taxonomy => $def ) {
		$values = lhc_get_filter_values( $def['param'] );
		if ( ! $values ) {
			continue;
		}
		if ( 'AND' === $def['logic'] ) {
			foreach ( $values as $slug ) {
				$tax_query[] = array(
					'taxonomy' => $taxonomy,
					'field'    => 'slug',
					'terms'    => array( $slug ),
				);
			}
		} else {
			$tax_query[] = array(
				'taxonomy' => $taxonomy,
				'field'    => 'slug',
				'terms'    => $values,
				'operator' => 'IN',
			);
		}
	}

	if ( ! empty( $_GET['f_cat'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$tax_query[] = array(
			'taxonomy' => 'product_cat',
			'field'    => 'slug',
			'terms'    => lhc_get_filter_values( 'f_cat' ),
		);
	}

	$q->set( 'tax_query', $tax_query );

	if ( ! empty( $_GET['f_instock'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$meta_query   = (array) $q->get( 'meta_query' );
		$meta_query[] = array(
			'key'     => '_stock_status',
			'value'   => 'instock',
			'compare' => '=',
		);
		$q->set( 'meta_query', $meta_query );
	}
}
add_action( 'woocommerce_product_query', 'lhc_apply_product_filters' );

/**
 * Number of active filters.
 *
 * @return int
 */
function lhc_active_filter_count() {
	$count = 0;
	foreach ( lhc_taxonomy_definitions() as $def ) {
		$count += count( lhc_get_filter_values( $def['param'] ) );
	}
	$count += count( lhc_get_filter_values( 'f_cat' ) );
	foreach ( array( 'min_price', 'max_price', 'rating_filter', 'f_instock' ) as $p ) {
		if ( ! empty( $_GET[ $p ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$count++;
		}
	}
	return $count;
}

/**
 * Base URL for the current catalogue view (without filter params).
 *
 * @return string
 */
function lhc_filter_base_url() {
	if ( is_product_taxonomy() ) {
		$link = get_term_link( get_queried_object() );
		if ( ! is_wp_error( $link ) ) {
			return $link;
		}
	}
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
}

/**
 * Render the filter panel (used by the theme's shop sidebar / mobile drawer).
 */
function lhc_render_filters() {
	if ( ! lhc_wc_active() ) {
		return;
	}
	$queried  = get_queried_object();
	$on_term  = ( $queried instanceof WP_Term ) ? $queried : null;
	$action   = lhc_filter_base_url();
	$defs     = lhc_taxonomy_definitions();
	$min      = isset( $_GET['min_price'] ) ? absint( $_GET['min_price'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$max      = isset( $_GET['max_price'] ) ? absint( $_GET['max_price'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$rating   = isset( $_GET['rating_filter'] ) ? sanitize_text_field( wp_unslash( $_GET['rating_filter'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$search   = get_search_query();
	$orderby  = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$sel_cats = lhc_get_filter_values( 'f_cat' );
	$active   = lhc_active_filter_count();
	?>
	<form class="lh-filters" method="get" action="<?php echo esc_url( $action ); ?>" role="search" aria-label="<?php esc_attr_e( 'Filter products', 'lullhaven-core' ); ?>">
		<div class="lh-filters__head">
			<h2 class="lh-filters__title"><?php esc_html_e( 'Filter', 'lullhaven-core' ); ?><?php echo $active ? ' <span class="lh-filters__count">' . esc_html( $active ) . '</span>' : ''; ?></h2>
			<?php if ( $active || $search ) : ?>
				<a class="lh-filters__clear" href="<?php echo esc_url( $action ); ?>"><?php esc_html_e( 'Clear all', 'lullhaven-core' ); ?></a>
			<?php endif; ?>
		</div>

		<?php if ( $search ) : ?>
			<input type="hidden" name="s" value="<?php echo esc_attr( $search ); ?>">
			<input type="hidden" name="post_type" value="product">
		<?php endif; ?>
		<?php if ( $orderby ) : ?>
			<input type="hidden" name="orderby" value="<?php echo esc_attr( $orderby ); ?>">
		<?php endif; ?>

		<?php
		// Category filter (hidden on category archives).
		if ( ! ( $on_term && 'product_cat' === $on_term->taxonomy ) ) :
			$cats = get_terms(
				array(
					'taxonomy'   => 'product_cat',
					'hide_empty' => true,
					'parent'     => 0,
					'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
				)
			);
			if ( $cats && ! is_wp_error( $cats ) ) :
				?>
				<fieldset class="lh-filter-group">
					<legend><?php esc_html_e( 'Category', 'lullhaven-core' ); ?></legend>
					<?php foreach ( $cats as $cat ) : ?>
						<label class="lh-check">
							<input type="checkbox" name="f_cat[]" value="<?php echo esc_attr( $cat->slug ); ?>" <?php checked( in_array( $cat->slug, $sel_cats, true ) ); ?>>
							<span><?php echo esc_html( $cat->name ); ?></span><small><?php echo esc_html( $cat->count ); ?></small>
						</label>
					<?php endforeach; ?>
				</fieldset>
				<?php
			endif;
		endif;

		$group_labels = array(
			'lh_age'      => __( 'Age', 'lullhaven-core' ),
			'lh_standard' => __( 'Certified to', 'lullhaven-core' ),
			'lh_free'     => __( 'Made without', 'lullhaven-core' ),
		);
		foreach ( $defs as $taxonomy => $def ) :
			if ( $on_term && $on_term->taxonomy === $taxonomy ) {
				continue;
			}
			$terms = get_terms(
				array(
					'taxonomy'   => $taxonomy,
					'hide_empty' => true,
				)
			);
			if ( ! $terms || is_wp_error( $terms ) ) {
				continue;
			}
			if ( 'lh_age' === $taxonomy ) {
				$terms = lhc_sort_age_terms( $terms );
			}
			$selected = lhc_get_filter_values( $def['param'] );
			?>
			<fieldset class="lh-filter-group">
				<legend><?php echo esc_html( $group_labels[ $taxonomy ] ); ?>
					<?php if ( 'AND' === $def['logic'] ) : ?>
						<span class="lh-filter-hint"><?php esc_html_e( 'matches all', 'lullhaven-core' ); ?></span>
					<?php endif; ?>
				</legend>
				<?php foreach ( $terms as $term ) : ?>
					<label class="lh-check">
						<input type="checkbox" name="<?php echo esc_attr( $def['param'] ); ?>[]" value="<?php echo esc_attr( $term->slug ); ?>" <?php checked( in_array( $term->slug, $selected, true ) ); ?>>
						<span><?php echo esc_html( $term->name ); ?></span><small><?php echo esc_html( $term->count ); ?></small>
					</label>
				<?php endforeach; ?>
			</fieldset>
		<?php endforeach; ?>

		<fieldset class="lh-filter-group">
			<legend><?php esc_html_e( 'Price', 'lullhaven-core' ); ?></legend>
			<div class="lh-price-range">
				<label><span class="screen-reader-text"><?php esc_html_e( 'Minimum price', 'lullhaven-core' ); ?></span>
					<input type="number" inputmode="numeric" min="0" step="1" name="min_price" value="<?php echo esc_attr( $min ); ?>" placeholder="<?php echo esc_attr( get_woocommerce_currency_symbol() . ' ' . __( 'min', 'lullhaven-core' ) ); ?>">
				</label>
				<span aria-hidden="true">–</span>
				<label><span class="screen-reader-text"><?php esc_html_e( 'Maximum price', 'lullhaven-core' ); ?></span>
					<input type="number" inputmode="numeric" min="0" step="1" name="max_price" value="<?php echo esc_attr( $max ); ?>" placeholder="<?php echo esc_attr( get_woocommerce_currency_symbol() . ' ' . __( 'max', 'lullhaven-core' ) ); ?>">
				</label>
			</div>
		</fieldset>

		<fieldset class="lh-filter-group">
			<legend><?php esc_html_e( 'Parent rating', 'lullhaven-core' ); ?></legend>
			<label class="lh-check lh-check--radio"><input type="radio" name="rating_filter" value="" <?php checked( '', $rating ); ?>><span><?php esc_html_e( 'Any rating', 'lullhaven-core' ); ?></span></label>
			<label class="lh-check lh-check--radio"><input type="radio" name="rating_filter" value="4,5" <?php checked( '4,5', $rating ); ?>><span><?php echo lhc_stars( 4 ); // phpcs:ignore ?> <?php esc_html_e( '& up', 'lullhaven-core' ); ?></span></label>
			<label class="lh-check lh-check--radio"><input type="radio" name="rating_filter" value="5" <?php checked( '5', $rating ); ?>><span><?php echo lhc_stars( 5 ); // phpcs:ignore ?> <?php esc_html_e( 'only', 'lullhaven-core' ); ?></span></label>
		</fieldset>

		<fieldset class="lh-filter-group">
			<legend class="screen-reader-text"><?php esc_html_e( 'Availability', 'lullhaven-core' ); ?></legend>
			<label class="lh-check lh-check--switch">
				<input type="checkbox" name="f_instock" value="1" <?php checked( ! empty( $_GET['f_instock'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>>
				<span><?php esc_html_e( 'In stock only', 'lullhaven-core' ); ?></span>
			</label>
		</fieldset>

		<div class="lh-filters__actions">
			<button type="submit" class="button lh-btn lh-btn--primary"><?php esc_html_e( 'Show results', 'lullhaven-core' ); ?></button>
		</div>
	</form>
	<?php
}

/**
 * Active filter chips with one-click removal, shown above the product grid.
 */
function lhc_render_active_filters() {
	if ( ! lhc_active_filter_count() ) {
		return;
	}
	$chips  = array();
	$taxmap = array( 'f_cat' => 'product_cat' );
	foreach ( lhc_taxonomy_definitions() as $taxonomy => $def ) {
		$taxmap[ $def['param'] ] = $taxonomy;
	}
	foreach ( $taxmap as $param => $taxonomy ) {
		$values = lhc_get_filter_values( $param );
		foreach ( $values as $slug ) {
			$term      = get_term_by( 'slug', $slug, $taxonomy );
			$remaining = array_values( array_diff( $values, array( $slug ) ) );
			$url       = remove_query_arg( array( $param, 'paged' ) );
			if ( $remaining ) {
				$url = add_query_arg( $param, $remaining, $url );
			}
			$chips[] = array( $term ? $term->name : $slug, $url );
		}
	}
	if ( ! empty( $_GET['min_price'] ) || ! empty( $_GET['max_price'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$chips[] = array( __( 'Price range', 'lullhaven-core' ), remove_query_arg( array( 'min_price', 'max_price', 'paged' ) ) );
	}
	if ( ! empty( $_GET['rating_filter'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$chips[] = array( __( 'Top rated', 'lullhaven-core' ), remove_query_arg( array( 'rating_filter', 'paged' ) ) );
	}
	if ( ! empty( $_GET['f_instock'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$chips[] = array( __( 'In stock', 'lullhaven-core' ), remove_query_arg( array( 'f_instock', 'paged' ) ) );
	}
	echo '<ul class="lh-active-filters" aria-label="' . esc_attr__( 'Active filters', 'lullhaven-core' ) . '">';
	foreach ( $chips as $chip ) {
		/* translators: %s: filter name */
		echo '<li><a href="' . esc_url( $chip[1] ) . '" aria-label="' . esc_attr( sprintf( __( 'Remove filter: %s', 'lullhaven-core' ), $chip[0] ) ) . '">' . esc_html( $chip[0] ) . lhc_icon( 'x' ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</ul>';
}
add_action( 'woocommerce_before_shop_loop', 'lhc_render_active_filters', 15 );
