<?php
/**
 * Product taxonomies: Occasion (/occasion/wedding/) and Say format (/format/voice-note/).
 * Each term has an optional SEO title and a banner image, editable on the term screen.
 *
 * @package SayholdCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register taxonomies.
 */
function sayhold_register_taxonomies() {
	register_taxonomy(
		'sh_occasion',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => __( 'Occasions', 'sayhold-core' ),
				'singular_name' => __( 'Occasion', 'sayhold-core' ),
				'add_new_item'  => __( 'Add occasion', 'sayhold-core' ),
				'edit_item'     => __( 'Edit occasion', 'sayhold-core' ),
				'search_items'  => __( 'Search occasions', 'sayhold-core' ),
				'menu_name'     => __( 'Occasions', 'sayhold-core' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'occasion',
				'with_front' => false,
			),
		)
	);
	register_taxonomy(
		'sh_format',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => __( 'Say formats', 'sayhold-core' ),
				'singular_name' => __( 'Say format', 'sayhold-core' ),
				'add_new_item'  => __( 'Add Say format', 'sayhold-core' ),
				'edit_item'     => __( 'Edit Say format', 'sayhold-core' ),
				'search_items'  => __( 'Search Say formats', 'sayhold-core' ),
				'menu_name'     => __( 'Say formats', 'sayhold-core' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'format',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'sayhold_register_taxonomies', 5 );

/**
 * Taxonomies that carry SEO title and banner fields.
 *
 * @return string[]
 */
function sayhold_term_meta_taxonomies() {
	return array( 'sh_occasion', 'sh_format', 'product_cat' );
}

foreach ( sayhold_term_meta_taxonomies() as $sayhold_tax ) {
	add_action(
		$sayhold_tax . '_edit_form_fields',
		function ( $term ) {
			$title = get_term_meta( $term->term_id, 'sh_seo_title', true );
			$img   = (int) get_term_meta( $term->term_id, 'sh_banner_id', true );
			wp_nonce_field( 'sayhold_term_meta', 'sayhold_term_nonce' );
			?>
			<tr class="form-field">
				<th scope="row"><label for="sh_seo_title"><?php esc_html_e( 'SEO title', 'sayhold-core' ); ?></label></th>
				<td><input name="sh_seo_title" id="sh_seo_title" type="text" value="<?php echo esc_attr( $title ); ?>">
				<p class="description"><?php esc_html_e( 'Used for the browser title and the large heading on this archive. Leave empty to use the name.', 'sayhold-core' ); ?></p></td>
			</tr>
			<?php if ( 'product_cat' !== $term->taxonomy ) : ?>
			<tr class="form-field">
				<th scope="row"><label for="sh_banner_id"><?php esc_html_e( 'Banner image ID', 'sayhold-core' ); ?></label></th>
				<td><input name="sh_banner_id" id="sh_banner_id" type="number" min="0" value="<?php echo esc_attr( $img ? $img : '' ); ?>">
				<p class="description"><?php esc_html_e( 'Attachment ID from the Media Library, shown on occasion cards and at the top of the archive.', 'sayhold-core' ); ?></p></td>
			</tr>
			<?php endif; ?>
			<?php
		}
	);
	add_action(
		'edited_' . $sayhold_tax,
		function ( $term_id ) {
			if ( ! isset( $_POST['sayhold_term_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sayhold_term_nonce'] ) ), 'sayhold_term_meta' ) ) {
				return;
			}
			if ( ! current_user_can( 'manage_product_terms' ) && ! current_user_can( 'manage_categories' ) ) {
				return;
			}
			if ( isset( $_POST['sh_seo_title'] ) ) {
				update_term_meta( $term_id, 'sh_seo_title', sanitize_text_field( wp_unslash( $_POST['sh_seo_title'] ) ) );
			}
			if ( isset( $_POST['sh_banner_id'] ) ) {
				update_term_meta( $term_id, 'sh_banner_id', absint( $_POST['sh_banner_id'] ) );
			}
		}
	);
}
unset( $sayhold_tax );

/**
 * SEO title for a term, falling back to its name.
 *
 * @param WP_Term $term Term.
 * @return string
 */
function sayhold_term_title( $term ) {
	$t = get_term_meta( $term->term_id, 'sh_seo_title', true );
	return $t ? $t : $term->name;
}

/**
 * Banner image ID for a term.
 *
 * @param WP_Term $term Term.
 * @return int
 */
function sayhold_term_image_id( $term ) {
	if ( 'product_cat' === $term->taxonomy ) {
		return (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
	}
	return (int) get_term_meta( $term->term_id, 'sh_banner_id', true );
}

/**
 * Catalogue filters from the query string. Category, occasion and format accept comma-separated slugs.
 * Price (min_price / max_price) and rating (rating_filter) are handled by WooCommerce itself.
 *
 * @return array
 */
function sayhold_active_filters() {
	$out = array();
	foreach ( array(
		'f_cat'      => 'product_cat',
		'f_occasion' => 'sh_occasion',
		'f_format'   => 'sh_format',
	) as $param => $tax ) {
		if ( empty( $_GET[ $param ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			continue;
		}
		$raw   = wp_unslash( $_GET[ $param ] ); // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput
		$raw   = is_array( $raw ) ? implode( ',', array_map( 'strval', $raw ) ) : (string) $raw;
		$slugs = array_slice( array_unique( array_filter( array_map( 'sanitize_title', explode( ',', sanitize_text_field( $raw ) ) ) ) ), 0, 12 );
		if ( $slugs ) {
			$out[ $tax ] = array_values( $slugs );
		}
	}
	if ( ! empty( $_GET['f_fast'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$out['fast'] = true;
	}
	return $out;
}

/**
 * Apply catalogue filters to the main product query.
 */
add_action(
	'woocommerce_product_query',
	function ( $q ) {
		$filters = sayhold_active_filters();
		if ( ! $filters ) {
			return;
		}
		$tax_query = (array) $q->get( 'tax_query' );
		foreach ( array( 'product_cat', 'sh_occasion', 'sh_format' ) as $tax ) {
			if ( ! empty( $filters[ $tax ] ) ) {
				$tax_query[] = array(
					'taxonomy' => $tax,
					'field'    => 'slug',
					'terms'    => $filters[ $tax ],
					'operator' => 'IN',
				);
			}
		}
		$q->set( 'tax_query', $tax_query );
		if ( ! empty( $filters['fast'] ) ) {
			$meta   = (array) $q->get( 'meta_query' );
			$meta[] = array(
				'key'     => '_sh_lead_days',
				'value'   => 3,
				'type'    => 'NUMERIC',
				'compare' => '<=',
			);
			$q->set( 'meta_query', $meta );
		}
	}
);
