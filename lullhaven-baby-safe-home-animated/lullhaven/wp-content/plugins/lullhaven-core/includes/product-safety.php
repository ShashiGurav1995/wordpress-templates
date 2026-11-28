<?php
/**
 * Safety passport: per-product safety data in the WooCommerce product editor,
 * shown on product cards, the product page and in a dedicated product tab.
 *
 * @package LullhavenCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Meta fields managed in the Safety passport tab.
 *
 * @return array key => [label, type, description]
 */
function lhc_safety_fields() {
	return array(
		'_lh_highlight'  => array( __( 'Card badge', 'lullhaven-core' ), 'text', __( 'Short badge on product cards, e.g. "Parent favourite". Leave blank to show the first safety standard.', 'lullhaven-core' ) ),
		'_lh_materials'  => array( __( 'Materials', 'lullhaven-core' ), 'text', __( 'e.g. 100% GOTS organic cotton, water-based dyes.', 'lullhaven-core' ) ),
		'_lh_tested_by'  => array( __( 'Tested by', 'lullhaven-core' ), 'text', __( 'Lab or program and year, e.g. "CPSC-accepted third-party lab, 2026".', 'lullhaven-core' ) ),
		'_lh_report_url' => array( __( 'Test report URL', 'lullhaven-core' ), 'url', __( 'Link to a PDF certificate or test summary (optional).', 'lullhaven-core' ) ),
		'_lh_care'       => array( __( 'Care & safe-use notes', 'lullhaven-core' ), 'textarea', __( 'Shown on the product page and in order emails. One tip per line.', 'lullhaven-core' ) ),
		'_lh_specs'      => array( __( 'Comparison specs', 'lullhaven-core' ), 'textarea', __( 'One per line as "Label: value" (e.g. "Weight: 1.2 kg"). Used in compare tables.', 'lullhaven-core' ) ),
	);
}

/* --------------------------------------------------------------------------
 * Admin: product data tab
 * ------------------------------------------------------------------------ */

add_filter(
	'woocommerce_product_data_tabs',
	function ( $tabs ) {
		$tabs['lh_safety'] = array(
			'label'    => __( 'Safety passport', 'lullhaven-core' ),
			'target'   => 'lh_safety_panel',
			'class'    => array(),
			'priority' => 65,
		);
		return $tabs;
	}
);

add_action(
	'woocommerce_product_data_panels',
	function () {
		global $post;
		echo '<div id="lh_safety_panel" class="panel woocommerce_options_panel hidden">';
		echo '<div class="options_group"><p class="form-field"><strong>' . esc_html__( 'Safety passport', 'lullhaven-core' ) . '</strong><br>' . esc_html__( 'Assign Age ranges, Safety standards and Free-from claims in the boxes on the right. Only list certifications you can document.', 'lullhaven-core' ) . '</p>';
		foreach ( lhc_safety_fields() as $key => $field ) {
			$args = array(
				'id'          => $key,
				'label'       => $field[0],
				'description' => $field[2],
				'desc_tip'    => true,
				'value'       => get_post_meta( $post->ID, $key, true ),
			);
			if ( 'textarea' === $field[1] ) {
				$args['rows']  = 4;
				$args['style'] = 'height:7em';
				woocommerce_wp_textarea_input( $args );
			} else {
				$args['type'] = 'url' === $field[1] ? 'url' : 'text';
				woocommerce_wp_text_input( $args );
			}
		}
		echo '</div></div>';
	}
);

add_action(
	'woocommerce_admin_process_product_object',
	function ( $product ) {
		// Nonce is verified by WooCommerce before this action fires.
		foreach ( lhc_safety_fields() as $key => $field ) {
			if ( ! isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
				continue;
			}
			$raw = wp_unslash( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			switch ( $field[1] ) {
				case 'url':
					$value = esc_url_raw( $raw );
					break;
				case 'textarea':
					$value = sanitize_textarea_field( $raw );
					break;
				default:
					$value = sanitize_text_field( $raw );
			}
			$product->update_meta_data( $key, $value );
		}
	}
);

/* --------------------------------------------------------------------------
 * Data access
 * ------------------------------------------------------------------------ */

/**
 * Collect safety data for a product.
 *
 * @param int $product_id Product ID.
 * @return array
 */
function lhc_get_safety( $product_id ) {
	$get_terms = function ( $taxonomy ) use ( $product_id ) {
		$terms = get_the_terms( $product_id, $taxonomy );
		return ( $terms && ! is_wp_error( $terms ) ) ? $terms : array();
	};

	$specs = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) get_post_meta( $product_id, '_lh_specs', true ) ) as $line ) {
		if ( false === strpos( $line, ':' ) ) {
			continue;
		}
		list( $label, $value ) = array_map( 'trim', explode( ':', $line, 2 ) );
		if ( '' !== $label ) {
			$specs[ $label ] = $value;
		}
	}

	$care = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) get_post_meta( $product_id, '_lh_care', true ) ) ) );

	return array(
		'ages'       => lhc_sort_age_terms( $get_terms( 'lh_age' ) ),
		'standards'  => $get_terms( 'lh_standard' ),
		'free'       => $get_terms( 'lh_free' ),
		'highlight'  => (string) get_post_meta( $product_id, '_lh_highlight', true ),
		'materials'  => (string) get_post_meta( $product_id, '_lh_materials', true ),
		'tested_by'  => (string) get_post_meta( $product_id, '_lh_tested_by', true ),
		'report_url' => (string) get_post_meta( $product_id, '_lh_report_url', true ),
		'care'       => $care,
		'specs'      => $specs,
	);
}

/**
 * Age-range metadata for the default terms: slug => [start month, end month|null].
 *
 * @return array
 */
function lhc_age_bounds() {
	return array(
		'newborn'      => array( 0, 3 ),
		'3-6-months'   => array( 3, 6 ),
		'6-12-months'  => array( 6, 12 ),
		'12-24-months' => array( 12, 24 ),
		'2-years-plus' => array( 24, null ),
	);
}

/**
 * Sort age terms youngest first.
 *
 * @param WP_Term[] $terms Terms.
 * @return WP_Term[]
 */
function lhc_sort_age_terms( $terms ) {
	$order = array_keys( lhc_age_bounds() );
	usort(
		$terms,
		function ( $a, $b ) use ( $order ) {
			$ia = array_search( $a->slug, $order, true );
			$ib = array_search( $b->slug, $order, true );
			$ia = false === $ia ? 99 : $ia;
			$ib = false === $ib ? 99 : $ib;
			return $ia - $ib;
		}
	);
	return $terms;
}

/**
 * Human label for a product's age span, e.g. "Ages 0–24 mo" or "Ages 6 mo+".
 *
 * @param WP_Term[] $ages Sorted age terms.
 * @return string
 */
function lhc_age_label( $ages ) {
	if ( empty( $ages ) ) {
		return '';
	}
	$bounds = lhc_age_bounds();
	$first  = reset( $ages );
	$last   = end( $ages );
	if ( isset( $bounds[ $first->slug ], $bounds[ $last->slug ] ) ) {
		$start = $bounds[ $first->slug ][0];
		$end   = $bounds[ $last->slug ][1];
		if ( null === $end && 0 === $start ) {
			return __( 'All ages', 'lullhaven-core' );
		}
		if ( null === $end ) {
			/* translators: %s: start age in months */
			return sprintf( __( 'Ages %s mo+', 'lullhaven-core' ), number_format_i18n( $start ) );
		}
		/* translators: 1: start month, 2: end month */
		return sprintf( __( 'Ages %1$s–%2$s mo', 'lullhaven-core' ), number_format_i18n( $start ), number_format_i18n( $end ) );
	}
	return implode( ', ', wp_list_pluck( $ages, 'name' ) );
}

/**
 * Comma list of term links.
 *
 * @param WP_Term[] $terms Terms.
 * @return string
 */
function lhc_term_links( $terms ) {
	$links = array();
	foreach ( $terms as $term ) {
		$url     = get_term_link( $term );
		$links[] = is_wp_error( $url ) ? esc_html( $term->name ) : '<a href="' . esc_url( $url ) . '">' . esc_html( $term->name ) . '</a>';
	}
	return implode( ', ', $links );
}

/* --------------------------------------------------------------------------
 * Front end: product cards
 * ------------------------------------------------------------------------ */

/**
 * Badge on product card image.
 */
function lhc_loop_badge() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$safety = lhc_get_safety( $product->get_id() );
	$label  = $safety['highlight'];
	if ( '' === $label && $safety['standards'] ) {
		$label = $safety['standards'][0]->name;
	}
	if ( '' !== $label ) {
		echo '<span class="lh-badge lh-badge--safety">' . lhc_icon( 'shield' ) . esc_html( $label ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
add_action( 'woocommerce_before_shop_loop_item_title', 'lhc_loop_badge', 12 );

/**
 * Age + free-from meta line under the product title on cards.
 */
function lhc_loop_meta() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$safety = lhc_get_safety( $product->get_id() );
	$bits   = array();
	if ( $safety['ages'] ) {
		$bits[] = lhc_age_label( $safety['ages'] );
	}
	if ( $safety['free'] ) {
		/* translators: %d: number of substances */
		$bits[] = sprintf( _n( 'Free from %d concern', 'Free from %d concerns', count( $safety['free'] ), 'lullhaven-core' ), count( $safety['free'] ) );
	}
	if ( $bits ) {
		echo '<p class="lh-card-meta">' . esc_html( implode( ' · ', $bits ) ) . '</p>';
	}
}
add_action( 'woocommerce_after_shop_loop_item_title', 'lhc_loop_meta', 3 );

/* --------------------------------------------------------------------------
 * Front end: single product
 * ------------------------------------------------------------------------ */

/**
 * Compact safety passport in the product summary.
 */
function lhc_single_passport() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$s = lhc_get_safety( $product->get_id() );
	if ( ! $s['standards'] && ! $s['free'] && ! $s['ages'] && '' === $s['materials'] ) {
		return;
	}
	?>
	<div class="lh-passport" aria-labelledby="lh-passport-title">
		<p class="lh-passport__title" id="lh-passport-title"><?php echo lhc_icon( 'shield' ); // phpcs:ignore ?><?php esc_html_e( 'Safety passport', 'lullhaven-core' ); ?></p>
		<?php if ( $s['standards'] ) : ?>
			<ul class="lh-chips">
				<?php foreach ( $s['standards'] as $term ) : ?>
					<li><a class="lh-chip" href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo lhc_icon( 'check' ); // phpcs:ignore ?><?php echo esc_html( $term->name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<dl class="lh-passport__facts">
			<?php if ( $s['free'] ) : ?>
				<div><dt><?php esc_html_e( 'Made without', 'lullhaven-core' ); ?></dt><dd><?php echo esc_html( implode( ', ', wp_list_pluck( $s['free'], 'name' ) ) ); ?></dd></div>
			<?php endif; ?>
			<?php if ( $s['ages'] ) : ?>
				<div><dt><?php esc_html_e( 'Suitable for', 'lullhaven-core' ); ?></dt><dd><?php echo esc_html( lhc_age_label( $s['ages'] ) ); ?></dd></div>
			<?php endif; ?>
			<?php if ( $s['materials'] ) : ?>
				<div><dt><?php esc_html_e( 'Materials', 'lullhaven-core' ); ?></dt><dd><?php echo esc_html( $s['materials'] ); ?></dd></div>
			<?php endif; ?>
		</dl>
		<a class="lh-passport__more" href="#tab-title-lh_safety"><?php esc_html_e( 'Full safety & care details', 'lullhaven-core' ); ?></a>
	</div>
	<?php
}
add_action( 'woocommerce_single_product_summary', 'lhc_single_passport', 25 );

/**
 * "Safety & materials" product tab.
 */
add_filter(
	'woocommerce_product_tabs',
	function ( $tabs ) {
		$tabs['lh_safety'] = array(
			'title'    => __( 'Safety & materials', 'lullhaven-core' ),
			'priority' => 15,
			'callback' => 'lhc_safety_tab',
		);
		return $tabs;
	}
);

/**
 * Render the safety tab.
 */
function lhc_safety_tab() {
	global $product;
	$s    = lhc_get_safety( $product->get_id() );
	$rows = array(
		__( 'Materials', 'lullhaven-core' )        => esc_html( $s['materials'] ),
		__( 'Safety standards', 'lullhaven-core' ) => lhc_term_links( $s['standards'] ),
		__( 'Made without', 'lullhaven-core' )     => lhc_term_links( $s['free'] ),
		__( 'Age range', 'lullhaven-core' )        => lhc_term_links( $s['ages'] ),
		__( 'Tested by', 'lullhaven-core' )        => esc_html( $s['tested_by'] ),
	);
	foreach ( $s['specs'] as $label => $value ) {
		$rows[ $label ] = esc_html( $value );
	}
	if ( $s['report_url'] ) {
		$rows[ __( 'Test report', 'lullhaven-core' ) ] = '<a href="' . esc_url( $s['report_url'] ) . '" target="_blank" rel="noopener">' . esc_html__( 'View certificate / report', 'lullhaven-core' ) . '</a>';
	}
	echo '<h2>' . esc_html__( 'Safety & materials', 'lullhaven-core' ) . '</h2>';
	echo '<table class="woocommerce-product-attributes shop_attributes lh-safety-table"><tbody>';
	foreach ( $rows as $label => $value ) {
		if ( '' === $value ) {
			continue;
		}
		echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>' . wp_kses_post( $value ) . '</td></tr>';
	}
	echo '</tbody></table>';

	if ( $s['care'] ) {
		echo '<h3>' . esc_html__( 'Care & safe-use tips', 'lullhaven-core' ) . '</h3><ul class="lh-care-list">';
		foreach ( $s['care'] as $tip ) {
			echo '<li>' . esc_html( $tip ) . '</li>';
		}
		echo '</ul>';
	}
	echo '<p class="lh-disclaimer">' . esc_html__( 'Always follow the manufacturer’s instructions and age guidance. Supervise children during use.', 'lullhaven-core' ) . '</p>';
}

/* --------------------------------------------------------------------------
 * Admin: product list column
 * ------------------------------------------------------------------------ */

add_filter(
	'manage_edit-product_columns',
	function ( $columns ) {
		$new = array();
		foreach ( $columns as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'price' === $key ) {
				$new['lh_passport'] = __( 'Passport', 'lullhaven-core' );
			}
		}
		if ( ! isset( $new['lh_passport'] ) ) {
			$new['lh_passport'] = __( 'Passport', 'lullhaven-core' );
		}
		return $new;
	},
	20
);

add_action(
	'manage_product_posts_custom_column',
	function ( $column, $post_id ) {
		if ( 'lh_passport' !== $column ) {
			return;
		}
		$s     = lhc_get_safety( $post_id );
		$score = (int) ( '' !== $s['materials'] ) + (int) ! empty( $s['standards'] ) + (int) ! empty( $s['ages'] ) + (int) ( '' !== $s['tested_by'] );
		if ( 4 === $score ) {
			echo '<span style="color:#24564f;font-weight:600">&#10003; ' . esc_html__( 'Complete', 'lullhaven-core' ) . '</span>';
		} else {
			/* translators: %d: completed fields of 4 */
			echo '<span style="color:#b4542f">' . esc_html( sprintf( __( '%d/4 filled', 'lullhaven-core' ), $score ) ) . '</span>';
		}
	},
	10,
	2
);
