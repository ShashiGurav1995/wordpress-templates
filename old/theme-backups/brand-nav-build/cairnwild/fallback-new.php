function cairnwild_category_menu_fallback() {
	$ico = function ( $key ) {
		return function_exists( 'cairnwild_nav_icon' ) ? '<span class="nav-ico" aria-hidden="true">' . cairnwild_nav_icon( $key ) . '</span>' : '';
	};
	echo '<ul class="menu">';
	printf( '<li class="is-highlight"><a href="%s">%s<span class="nav-label">%s</span></a></li>', esc_url( add_query_arg( 'availability', 'on-sale', cairnwild_shop_url() ) ), $ico( 'deals' ), esc_html__( 'Deals', 'cairnwild' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	$current = is_tax( 'product_cat' ) ? get_queried_object_id() : 0;
	$used    = false;
	if ( taxonomy_exists( 'product_cat' ) ) {
		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'parent'     => 0,
				'hide_empty' => true,
				'number'     => 8,
				'exclude'    => array( absint( get_option( 'default_product_cat' ) ) ),
			)
		);
		if ( ! is_wp_error( $terms ) && $terms ) {
			$used = true;
			foreach ( $terms as $term ) {
				printf( '<li class="%s"><a href="%s">%s<span class="nav-label">%s</span></a></li>', $current === $term->term_id ? 'is-current' : '', esc_url( get_term_link( $term ) ), $ico( $term->slug ), esc_html( $term->name ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
		}
	}
	if ( ! $used ) {
		foreach ( array_slice( cairnwild_categories(), 0, 7, true ) as $slug => $cat ) {
			printf( '<li><a href="%s">%s<span class="nav-label">%s</span></a></li>', esc_url( cairnwild_cat_link( $slug, $cat[0] ) ), $ico( $slug ), esc_html( $cat[0] ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}
	printf( '<li class="is-service"><a href="%s">%s<span class="nav-label">%s</span></a></li>', esc_url( cairnwild_page_link( 'rentals' ) ), $ico( 'rentals' ), esc_html__( 'Rentals & Clinics', 'cairnwild' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	printf( '<li class="is-service"><a href="%s">%s<span class="nav-label">%s</span></a></li>', esc_url( cairnwild_page_link( 'compare' ) ), $ico( 'compare' ), esc_html__( 'Compare Gear', 'cairnwild' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	echo '</ul>';
}
