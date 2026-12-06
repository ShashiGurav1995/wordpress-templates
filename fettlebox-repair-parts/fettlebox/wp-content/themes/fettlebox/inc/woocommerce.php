<?php
/**
 * WooCommerce integration: layout, catalogue filters, part cards, fit checker,
 * product tabs, cart and checkout touches.
 *
 * @package Fettlebox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * Layout.
 * ---------------------------------------------------------------------- */

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );

add_action(
	'woocommerce_before_main_content',
	function () {
		if ( is_product() ) {
			echo '<div class="wrap single-product-wrap">';
			woocommerce_breadcrumb();
		}
	},
	10
);
add_action(
	'woocommerce_after_main_content',
	function () {
		if ( is_product() ) {
			echo '</div>';
		}
	},
	10
);

/**
 * Breadcrumb markup.
 *
 * @return array
 */
function fettlebox_wc_breadcrumb_defaults() {
	return array(
		'delimiter'   => '<span aria-hidden="true" style="margin:0 8px;color:var(--line-2)">/</span>',
		'wrap_before' => '<nav class="woocommerce-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'fettlebox' ) . '">',
		'wrap_after'  => '</nav>',
		'before'      => '',
		'after'       => '',
		'home'        => _x( 'Home', 'breadcrumb', 'fettlebox' ),
	);
}
add_filter( 'woocommerce_breadcrumb_defaults', 'fettlebox_wc_breadcrumb_defaults' );

add_filter(
	'loop_shop_per_page',
	function () {
		return 12;
	}
);
add_filter(
	'loop_shop_columns',
	function () {
		return 3;
	}
);
add_filter(
	'woocommerce_output_related_products_args',
	function ( $args ) {
		$args['posts_per_page'] = 4;
		$args['columns']        = 4;
		return $args;
	}
);
add_filter(
	'woocommerce_upsell_display_args',
	function ( $args ) {
		$args['columns'] = 4;
		return $args;
	}
);

/**
 * Cart count in the header refreshes after AJAX add-to-cart.
 *
 * @param array $fragments Fragments.
 * @return array
 */
function fettlebox_cart_fragment( $fragments ) {
	$n = fettlebox_cart_count();
	$fragments['.head-cart .cart-count'] = '<span class="cart-count" data-count="' . esc_attr( $n ) . '">' . esc_html( $n ) . '<span class="screen-reader-text"> ' . esc_html__( 'items in cart', 'fettlebox' ) . '</span></span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'fettlebox_cart_fragment' );

/* -------------------------------------------------------------------------
 * "My model": remember the model a visitor searches for, and forget it.
 * ---------------------------------------------------------------------- */

/**
 * Set / clear the fb_model cookie that Fettlebox Core reads.
 */
function fettlebox_model_cookie() {
	// phpcs:disable WordPress.Security.NonceVerification
	$path = COOKIEPATH ? COOKIEPATH : '/';
	if ( isset( $_GET['fb_clear_model'] ) ) {
		setcookie( 'fb_model', '', time() - HOUR_IN_SECONDS, $path, COOKIE_DOMAIN, is_ssl(), false );
		unset( $_COOKIE['fb_model'] );
		wp_safe_redirect( remove_query_arg( array( 'fb_clear_model', 'fb_model' ) ) );
		exit;
	}
	if ( ! empty( $_GET['fb_model'] ) && function_exists( 'fettlebox_core_current_model' ) ) {
		$model = fettlebox_core_current_model();
		if ( '' !== $model && ( ! isset( $_COOKIE['fb_model'] ) || $_COOKIE['fb_model'] !== $model ) ) {
			setcookie( 'fb_model', $model, time() + 180 * DAY_IN_SECONDS, $path, COOKIE_DOMAIN, is_ssl(), false );
			$_COOKIE['fb_model'] = $model;
		}
	}
	// phpcs:enable
}
add_action( 'template_redirect', 'fettlebox_model_cookie', 2 );

/**
 * When a model search on the shop matches a known model exactly, go straight to
 * its indexable /parts-for/{model}/ page.
 */
function fettlebox_model_search_redirect() {
	// phpcs:disable WordPress.Security.NonceVerification
	if ( empty( $_GET['fb_model'] ) || ! function_exists( 'fettlebox_core_model_registry' ) || ! is_shop() ) {
		return;
	}
	$extra = array_diff( array_keys( $_GET ), array( 'fb_model', 'post_type' ) );
	// phpcs:enable
	if ( $extra ) {
		return;
	}
	$n = fettlebox_core_normalize( fettlebox_core_current_model() );
	if ( isset( fettlebox_core_model_registry()[ $n ] ) ) {
		wp_safe_redirect( fettlebox_core_model_url( $n ) );
		exit;
	}
}
add_action( 'template_redirect', 'fettlebox_model_search_redirect', 20 );

/**
 * Fit status of a product for the visitor's model.
 *
 * @param int    $product_id Product.
 * @param string $model      Model (defaults to the saved one).
 * @return string yes|universal|no|unknown
 */
function fettlebox_fit_status( $product_id, $model = null ) {
	if ( ! function_exists( 'fettlebox_core_product_fits' ) ) {
		return 'unknown';
	}
	$model = null === $model ? fettlebox_my_model() : $model;
	return fettlebox_core_product_fits( $product_id, $model );
}

/**
 * Small fit badge for cards.
 *
 * @param int $product_id Product.
 * @return string
 */
function fettlebox_fit_badge( $product_id ) {
	$model = fettlebox_my_model();
	if ( '' === $model || 'tool' === get_post_meta( $product_id, '_fb_kind', true ) ) {
		return '';
	}
	$s = fettlebox_fit_status( $product_id, $model );
	if ( 'yes' === $s ) {
		/* translators: %s: model */
		return '<span class="fit-badge fit-badge--yes">' . fettlebox_icon( 'check' ) . esc_html( sprintf( __( 'Fits %s', 'fettlebox' ), strtoupper( $model ) ) ) . '</span>';
	}
	if ( 'universal' === $s ) {
		return '<span class="fit-badge fit-badge--universal">' . fettlebox_icon( 'check' ) . esc_html__( 'Universal fit', 'fettlebox' ) . '</span>';
	}
	if ( 'no' === $s ) {
		/* translators: %s: model */
		return '<span class="fit-badge fit-badge--no">' . fettlebox_icon( 'alert' ) . esc_html( sprintf( __( 'Not listed for %s', 'fettlebox' ), strtoupper( $model ) ) ) . '</span>';
	}
	return '';
}

/* -------------------------------------------------------------------------
 * Catalogue filters.
 * ---------------------------------------------------------------------- */

/**
 * Taxonomy filters: GET key => taxonomy.
 *
 * @return array<string,string>
 */
function fettlebox_tax_filters() {
	return array(
		'f_brand'   => 'fb_brand',
		'f_type'    => 'fb_part_type',
		'f_symptom' => 'fb_symptom',
	);
}

/**
 * Meta filters: GET key => [meta key, options].
 *
 * @return array
 */
function fettlebox_meta_filters() {
	$out = array();
	if ( function_exists( 'fettlebox_core_difficulties' ) ) {
		$out['f_diff'] = array( '_fb_difficulty', fettlebox_core_difficulties(), __( 'Repair difficulty', 'fettlebox' ) );
		$kinds         = fettlebox_core_part_kinds();
		$out['f_kind'] = array( '_fb_kind', $kinds, __( 'Part kind', 'fettlebox' ) );
	}
	return $out;
}

/**
 * Price buckets for the price filter.
 *
 * @return array<int,array{0:int,1:int,2:string}>
 */
function fettlebox_price_buckets() {
	return array(
		array( 0, 15, __( 'Under 15', 'fettlebox' ) ),
		array( 15, 30, __( '15 to 30', 'fettlebox' ) ),
		array( 30, 60, __( '30 to 60', 'fettlebox' ) ),
		array( 60, 100000, __( 'Over 60', 'fettlebox' ) ),
	);
}

/**
 * Selected values of a multi-select filter.
 *
 * @param string $key GET key.
 * @return string[]
 */
function fettlebox_filter_values( $key ) {
	// phpcs:ignore WordPress.Security.NonceVerification
	if ( empty( $_GET[ $key ] ) ) {
		return array();
	}
	$raw = wp_unslash( $_GET[ $key ] ); // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$raw = is_array( $raw ) ? $raw : explode( ',', (string) $raw );
	return array_values( array_filter( array_map( 'sanitize_title', $raw ) ) );
}

/**
 * Apply filters to the catalogue query.
 *
 * @param WP_Query $q Query.
 */
function fettlebox_product_query( $q ) {
	$tax = (array) $q->get( 'tax_query' );
	foreach ( fettlebox_tax_filters() as $key => $taxonomy ) {
		$vals = fettlebox_filter_values( $key );
		if ( $vals && taxonomy_exists( $taxonomy ) ) {
			$tax[] = array(
				'taxonomy' => $taxonomy,
				'field'    => 'slug',
				'terms'    => $vals,
			);
		}
	}
	$q->set( 'tax_query', $tax );

	$meta = (array) $q->get( 'meta_query' );
	foreach ( fettlebox_meta_filters() as $key => $f ) {
		$vals = array_intersect( fettlebox_filter_values( $key ), array_map( 'strval', array_keys( $f[1] ) ) );
		if ( $vals ) {
			$meta[] = array(
				'key'     => $f[0],
				'value'   => array_values( $vals ),
				'compare' => 'IN',
			);
		}
	}
	// phpcs:ignore WordPress.Security.NonceVerification
	if ( ! empty( $_GET['f_stock'] ) ) {
		$meta[] = array(
			'key'   => '_stock_status',
			'value' => 'instock',
		);
	}
	$q->set( 'meta_query', $meta );
}
add_action( 'woocommerce_product_query', 'fettlebox_product_query' );

/**
 * "Quickest fix first" sorting.
 *
 * @param array $options Options.
 * @return array
 */
function fettlebox_catalog_orderby( $options ) {
	$new = array();
	foreach ( $options as $k => $v ) {
		$new[ $k ] = $v;
		if ( 'popularity' === $k ) {
			$new['easiest'] = __( 'Sort by quickest fix', 'fettlebox' );
		}
	}
	if ( ! isset( $new['easiest'] ) ) {
		$new['easiest'] = __( 'Sort by quickest fix', 'fettlebox' );
	}
	return $new;
}
add_filter( 'woocommerce_catalog_orderby', 'fettlebox_catalog_orderby' );
add_filter( 'woocommerce_default_catalog_orderby_options', 'fettlebox_catalog_orderby' );

add_filter(
	'woocommerce_get_catalog_ordering_args',
	function ( $args, $orderby ) {
		if ( 'easiest' === $orderby ) {
			$args['orderby']  = array(
				'meta_value_num' => 'ASC',
				'title'          => 'ASC',
			);
			$args['order']    = 'ASC';
			$args['meta_key'] = '_fb_minutes'; // phpcs:ignore WordPress.DB.SlowDBQuery
		}
		return $args;
	},
	10,
	2
);

/**
 * Active filters as removable chips.
 *
 * @return array<int,array{label:string,url:string}>
 */
function fettlebox_active_filters() {
	$out  = array();
	$base = remove_query_arg( 'paged' );
	foreach ( fettlebox_tax_filters() as $key => $taxonomy ) {
		$vals = fettlebox_filter_values( $key );
		foreach ( $vals as $slug ) {
			$t = get_term_by( 'slug', $slug, $taxonomy );
			if ( $t ) {
				$rest  = array_values( array_diff( $vals, array( $slug ) ) );
				$out[] = array(
					'label' => $t->name,
					'url'   => $rest ? add_query_arg( $key, $rest, remove_query_arg( $key, $base ) ) : remove_query_arg( $key, $base ),
				);
			}
		}
	}
	foreach ( fettlebox_meta_filters() as $key => $f ) {
		$vals = fettlebox_filter_values( $key );
		foreach ( $vals as $v ) {
			if ( isset( $f[1][ $v ] ) ) {
				$rest  = array_values( array_diff( $vals, array( $v ) ) );
				$out[] = array(
					'label' => $f[1][ $v ],
					'url'   => $rest ? add_query_arg( $key, $rest, remove_query_arg( $key, $base ) ) : remove_query_arg( $key, $base ),
				);
			}
		}
	}
	// phpcs:disable WordPress.Security.NonceVerification
	if ( ! empty( $_GET['f_stock'] ) ) {
		$out[] = array(
			'label' => __( 'In stock', 'fettlebox' ),
			'url'   => remove_query_arg( 'f_stock', $base ),
		);
	}
	if ( isset( $_GET['min_price'] ) || isset( $_GET['max_price'] ) ) {
		$min = isset( $_GET['min_price'] ) ? (float) $_GET['min_price'] : 0;
		$max = isset( $_GET['max_price'] ) ? (float) $_GET['max_price'] : 0;
		$out[] = array(
			'label' => $max && $max < 100000 ? wp_strip_all_tags( wc_price( $min ) . ' – ' . wc_price( $max ) ) : wp_strip_all_tags( sprintf( /* translators: %s: price */ __( 'Over %s', 'fettlebox' ), wc_price( $min ) ) ),
			'url'   => remove_query_arg( array( 'min_price', 'max_price' ), $base ),
		);
	}
	// phpcs:enable
	return $out;
}

/**
 * Filter sidebar.
 */
function fettlebox_filters() {
	$current = get_queried_object();
	$action  = ( is_product_taxonomy() && $current instanceof WP_Term ) ? get_term_link( $current ) : fettlebox_shop_url();
	// phpcs:disable WordPress.Security.NonceVerification
	?>
	<form class="filters" method="get" action="<?php echo esc_url( $action ); ?>" data-filters>
		<div class="filters__head">
			<h2><?php esc_html_e( 'Filter parts', 'fettlebox' ); ?></h2>
			<button type="button" class="head-tool filters-close" data-filters-close><?php fettlebox_the_icon( 'close' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Close filters', 'fettlebox' ); ?></span></button>
		</div>
		<?php foreach ( array( 'fb_model', 'orderby', 's', 'post_type' ) as $keep ) : ?>
			<?php if ( ! empty( $_GET[ $keep ] ) && is_string( $_GET[ $keep ] ) ) : ?>
				<input type="hidden" name="<?php echo esc_attr( $keep ); ?>" value="<?php echo esc_attr( sanitize_text_field( wp_unslash( $_GET[ $keep ] ) ) ); ?>">
			<?php endif; ?>
		<?php endforeach; ?>

		<?php $apps = fettlebox_appliances(); ?>
		<?php if ( $apps ) : ?>
			<section class="filter-group">
				<h3 class="filter-title"><?php esc_html_e( 'Appliance', 'fettlebox' ); ?></h3>
				<ul class="filter-list">
					<?php foreach ( $apps as $t ) : ?>
						<li><a href="<?php echo esc_url( get_term_link( $t ) ); ?>" class="<?php echo ( $current instanceof WP_Term && $current->term_id === $t->term_id ) ? 'is-current' : ''; ?>"><?php fettlebox_the_icon( fettlebox_appliance_icon( $t ) ); ?><?php echo esc_html( $t->name ); ?><span class="count"><?php echo esc_html( $t->count ); ?></span></a></li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>

		<?php
		$titles = array(
			'f_symptom' => __( 'Symptom', 'fettlebox' ),
			'f_type'    => __( 'Part type', 'fettlebox' ),
			'f_brand'   => __( 'Fits brand', 'fettlebox' ),
		);
		foreach ( $titles as $key => $title ) :
			$taxonomy = fettlebox_tax_filters()[ $key ];
			if ( $current instanceof WP_Term && $current->taxonomy === $taxonomy ) {
				continue;
			}
			$terms = taxonomy_exists( $taxonomy ) ? get_terms(
				array(
					'taxonomy'   => $taxonomy,
					'hide_empty' => true,
				)
			) : array();
			if ( ! $terms || is_wp_error( $terms ) ) {
				continue;
			}
			$sel = fettlebox_filter_values( $key );
			?>
			<section class="filter-group">
				<h3 class="filter-title"><?php echo esc_html( $title ); ?></h3>
				<ul class="filter-list">
					<?php foreach ( $terms as $t ) : ?>
						<li><label><input type="checkbox" name="<?php echo esc_attr( $key ); ?>[]" value="<?php echo esc_attr( $t->slug ); ?>" <?php checked( in_array( $t->slug, $sel, true ) ); ?>> <?php echo esc_html( $t->name ); ?><span class="count"><?php echo esc_html( $t->count ); ?></span></label></li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endforeach; ?>

		<?php foreach ( fettlebox_meta_filters() as $key => $f ) : $sel = fettlebox_filter_values( $key ); ?>
			<section class="filter-group">
				<h3 class="filter-title"><?php echo esc_html( $f[2] ); ?></h3>
				<ul class="filter-list">
					<?php foreach ( $f[1] as $val => $label ) : ?>
						<li><label><input type="checkbox" name="<?php echo esc_attr( $key ); ?>[]" value="<?php echo esc_attr( $val ); ?>" <?php checked( in_array( (string) $val, $sel, true ) ); ?>> <?php echo esc_html( $label ); ?></label></li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endforeach; ?>

		<section class="filter-group">
			<h3 class="filter-title"><?php esc_html_e( 'Price', 'fettlebox' ); ?></h3>
			<ul class="filter-list">
				<?php
				$cur_min = isset( $_GET['min_price'] ) ? (int) $_GET['min_price'] : -1;
				foreach ( fettlebox_price_buckets() as $b ) :
					$url = add_query_arg(
						array(
							'min_price' => $b[0],
							'max_price' => $b[1],
						),
						remove_query_arg( 'paged' )
					);
					?>
					<li><a href="<?php echo esc_url( $url ); ?>" class="<?php echo $cur_min === $b[0] ? 'is-current' : ''; ?>"><?php echo esc_html( get_woocommerce_currency_symbol() . $b[2] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</section>

		<section class="filter-group">
			<ul class="filter-list">
				<li><label><input type="checkbox" name="f_stock" value="1" <?php checked( ! empty( $_GET['f_stock'] ) ); ?>> <?php esc_html_e( 'In stock, ships today', 'fettlebox' ); ?></label></li>
			</ul>
		</section>

		<?php if ( is_active_sidebar( 'shop-filters' ) ) : ?>
			<?php dynamic_sidebar( 'shop-filters' ); ?>
		<?php endif; ?>

		<button type="submit" class="btn btn--block"><?php esc_html_e( 'Show parts', 'fettlebox' ); ?></button>
	</form>
	<?php
	// phpcs:enable
}

/* -------------------------------------------------------------------------
 * Images: blueprint drawing when a part has no photo.
 * ---------------------------------------------------------------------- */

/**
 * Card / loop image fallback.
 *
 * @param string     $image   HTML.
 * @param WC_Product $product Product.
 * @return string
 */
function fettlebox_product_image_fallback( $image, $product ) {
	if ( $product && ! $product->get_image_id() && ! ( $product->get_parent_id() && get_post_thumbnail_id( $product->get_parent_id() ) ) ) {
		return fettlebox_part_art( fettlebox_product_art_key( $product->get_id() ), (string) get_post_meta( $product->get_id(), '_fb_oem_part', true ) );
	}
	return $image;
}
add_filter( 'woocommerce_product_get_image', 'fettlebox_product_image_fallback', 10, 2 );

/**
 * Single-product placeholder becomes the drawing.
 *
 * @param string $html         HTML.
 * @param int    $thumbnail_id Attachment.
 * @return string
 */
function fettlebox_single_image_fallback( $html, $thumbnail_id ) {
	global $product;
	if ( ! $thumbnail_id && $product instanceof WC_Product ) {
		return '<div class="woocommerce-product-gallery__image--placeholder fb-gallery-fallback">' . fettlebox_part_art( fettlebox_product_art_key( $product->get_id() ), (string) get_post_meta( $product->get_id(), '_fb_oem_part', true ) ) . '</div>';
	}
	return $html;
}
add_filter( 'woocommerce_single_product_image_thumbnail_html', 'fettlebox_single_image_fallback', 10, 2 );

/* -------------------------------------------------------------------------
 * Single product.
 * ---------------------------------------------------------------------- */

remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50 );

/**
 * Brand, appliance and part kind above the title.
 */
function fettlebox_single_eyebrow() {
	global $product;
	if ( ! fettlebox_has_core() ) {
		return;
	}
	$s      = fettlebox_core_specs( $product->get_id() );
	$brands = get_the_terms( $product->get_id(), 'fb_brand' );
	$cats   = get_the_terms( $product->get_id(), 'product_cat' );
	echo '<p class="product-eyebrow">';
	if ( $s['kind_label'] ) {
		echo '<span class="kind-pill' . ( 'oem' === $s['kind'] ? ' kind-pill--oem' : '' ) . '">' . esc_html( $s['kind_label'] ) . '</span>';
	}
	if ( $brands && ! is_wp_error( $brands ) ) {
		/* translators: %s: brand */
		echo '<a href="' . esc_url( get_term_link( $brands[0] ) ) . '">' . esc_html( sprintf( __( 'Fits %s', 'fettlebox' ), $brands[0]->name ) ) . '</a>';
	}
	if ( $cats && ! is_wp_error( $cats ) ) {
		echo '<a href="' . esc_url( get_term_link( $cats[0] ) ) . '">' . esc_html( $cats[0]->name ) . '</a>';
	}
	echo '</p>';
}
add_action( 'woocommerce_single_product_summary', 'fettlebox_single_eyebrow', 4 );

/**
 * Part numbers under the title.
 */
function fettlebox_single_numbers() {
	global $product;
	if ( ! fettlebox_has_core() ) {
		return;
	}
	$s = fettlebox_core_specs( $product->get_id() );
	echo '<ul class="part-numbers">';
	if ( $s['oem'] ) {
		echo '<li>' . esc_html__( 'Part', 'fettlebox' ) . ' <code>' . esc_html( $s['oem'] ) . '</code></li>';
	}
	if ( $product->get_sku() ) {
		echo '<li>' . esc_html__( 'SKU', 'fettlebox' ) . ' <code>' . esc_html( $product->get_sku() ) . '</code></li>';
	}
	if ( $s['replaces'] ) {
		echo '<li>' . esc_html__( 'Replaces', 'fettlebox' ) . ' <code>' . esc_html( implode( ', ', $s['replaces'] ) ) . '</code></li>';
	}
	echo '</ul>';
}
add_action( 'woocommerce_single_product_summary', 'fettlebox_single_numbers', 6 );

/**
 * Fit checker: works with and without JavaScript.
 */
function fettlebox_single_fitcheck() {
	global $product;
	if ( ! fettlebox_has_core() || 'tool' === get_post_meta( $product->get_id(), '_fb_kind', true ) ) {
		return;
	}
	$model  = fettlebox_my_model();
	$status = '' !== $model ? fettlebox_fit_status( $product->get_id(), $model ) : '';
	$msgs   = array(
		/* translators: %s: model */
		'yes'       => __( 'Yes, this part fits %s.', 'fettlebox' ),
		/* translators: %s: model */
		'universal' => __( 'Universal part: it fits %s and most similar models.', 'fettlebox' ),
		/* translators: %s: model */
		'no'        => __( '%s is not on this part\'s fit list.', 'fettlebox' ),
	);
	$icons  = array(
		'yes'       => 'check',
		'universal' => 'check',
		'no'        => 'alert',
	);
	?>
	<div class="fitcheck">
		<form class="plate" method="get" action="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>" data-fit="<?php echo esc_attr( $product->get_id() ); ?>" data-model-ac>
			<div class="plate__head">
				<p class="plate__title"><?php esc_html_e( 'Will it fit?', 'fettlebox' ); ?></p>
				<?php
				$n = count( fettlebox_core_specs( $product->get_id() )['models'] );
				/* translators: %d: number of models */
				$spec = 'yes' === get_post_meta( $product->get_id(), '_fb_universal', true ) ? __( 'Universal', 'fettlebox' ) : sprintf( _n( '%d model listed', '%d models listed', $n, 'fettlebox' ), $n );
				?>
				<span class="plate__spec"><?php echo esc_html( $spec ); ?></span>
			</div>
			<label for="fit-model"><?php esc_html_e( 'Your model number', 'fettlebox' ); ?></label>
			<div class="plate__field">
				<input id="fit-model" type="text" name="fb_model" maxlength="40" autocomplete="off" spellcheck="false" aria-autocomplete="list" aria-controls="fit-ac" placeholder="<?php esc_attr_e( 'e.g. AWT-5200', 'fettlebox' ); ?>" value="<?php echo esc_attr( $model ); ?>" required>
				<button type="submit" class="btn"><?php esc_html_e( 'Check fit', 'fettlebox' ); ?></button>
				<ul class="ac-list" id="fit-ac" role="listbox" hidden></ul>
			</div>
			<div class="fitcheck__result<?php echo $status && isset( $msgs[ $status ] ) ? ' is-shown is-' . esc_attr( $status ) : ''; ?>" role="status" aria-live="polite" data-fit-result>
				<?php if ( $status && isset( $msgs[ $status ] ) ) : ?>
					<?php fettlebox_the_icon( $icons[ $status ] ); ?>
					<p><?php echo esc_html( sprintf( $msgs[ $status ], strtoupper( $model ) ) ); ?>
						<?php if ( 'no' === $status ) : ?>
							<small>
								<a href="<?php echo esc_url( function_exists( 'fettlebox_core_model_url' ) && isset( fettlebox_core_model_registry()[ fettlebox_core_normalize( $model ) ] ) ? fettlebox_core_model_url( $model ) : add_query_arg( 'fb_model', $model, fettlebox_shop_url() ) ); ?>"><?php esc_html_e( 'See the parts that fit it', 'fettlebox' ); ?></a>
								<?php if ( fettlebox_page_url( 'booking' ) ) : ?>
									· <a href="<?php echo esc_url( fettlebox_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'or book a free fit check', 'fettlebox' ); ?></a>
								<?php endif; ?>
							</small>
						<?php endif; ?>
					</p>
				<?php endif; ?>
			</div>
		</form>
	</div>
	<?php
}
add_action( 'woocommerce_single_product_summary', 'fettlebox_single_fitcheck', 22 );

/**
 * Difficulty, fix time, warranty and fixed-it rate.
 */
function fettlebox_single_stats() {
	global $product;
	if ( ! fettlebox_has_core() ) {
		return;
	}
	$s     = fettlebox_core_specs( $product->get_id() );
	$fixed = function_exists( 'fettlebox_core_fixed_rate' ) ? fettlebox_core_fixed_rate( $product->get_id() ) : null;
	$items = array();
	if ( $s['difficulty'] ) {
		$items[] = array( __( 'Difficulty', 'fettlebox' ), fettlebox_difficulty( $s['difficulty'], $s['difficulty_lbl'] ) );
	}
	if ( $s['minutes'] ) {
		$items[] = array( __( 'Fix time', 'fettlebox' ), esc_html( fettlebox_minutes( $s['minutes'] ) ) );
	}
	if ( $s['warranty'] ) {
		/* translators: %d: months */
		$items[] = array( __( 'Warranty', 'fettlebox' ), esc_html( sprintf( _n( '%d month', '%d months', $s['warranty'], 'fettlebox' ), $s['warranty'] ) ) );
	}
	if ( $fixed ) {
		/* translators: 1: percent, 2: answers */
		$items[] = array( __( 'Fixed it', 'fettlebox' ), '<span title="' . esc_attr( sprintf( __( '%1$d of %2$d reviewers', 'fettlebox' ), $fixed['yes'], $fixed['total'] ) ) . '">' . esc_html( $fixed['pct'] . '%' ) . '</span>' );
	} elseif ( $s['replace_months'] ) {
		/* translators: %d: months */
		$items[] = array( __( 'Replace every', 'fettlebox' ), esc_html( sprintf( _n( '%d month', '%d months', $s['replace_months'], 'fettlebox' ), $s['replace_months'] ) ) );
	}
	if ( ! $items ) {
		return;
	}
	echo '<ul class="part-stats">';
	foreach ( $items as $i ) {
		echo '<li><span>' . esc_html( $i[0] ) . '</span><strong>' . $i[1] . '</strong></li>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
	}
	echo '</ul>';
}
add_action( 'woocommerce_single_product_summary', 'fettlebox_single_stats', 24 );

/**
 * Repair help and promises under the add-to-cart button.
 */
function fettlebox_single_promises() {
	if ( fettlebox_page_url( 'booking' ) ) {
		echo '<div class="help-inline">' . fettlebox_icon( 'video' ) . '<div><strong>' . esc_html__( 'Not sure it is the right part?', 'fettlebox' ) . '</strong>' . esc_html__( 'A technician checks it with you on a free 15-minute video call.', 'fettlebox' ) . '</div><a href="' . esc_url( add_query_arg( 'type', 'fit-check', fettlebox_page_url( 'booking' ) ) ) . '">' . esc_html__( 'Book a call', 'fettlebox' ) . '</a></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	$guarantee = fettlebox_page_url( 'guarantee' );
	?>
	<ul class="promises">
		<?php /* translators: %s: cut-off time */ ?>
		<li><?php fettlebox_the_icon( 'truck' ); ?><div><strong><?php echo esc_html( sprintf( __( 'Order by %s, ships today', 'fettlebox' ), fettlebox_opt( 'cutoff' ) ) ); ?></strong><?php /* translators: %s: amount */ ?><?php echo esc_html( sprintf( __( 'Free standard shipping over %s.', 'fettlebox' ), wp_strip_all_tags( wc_price( fettlebox_opt( 'free_ship' ), array( 'decimals' => 0 ) ) ) ) ); ?></div></li>
		<li><?php fettlebox_the_icon( 'shield' ); ?><div><strong><?php esc_html_e( 'Fit guarantee', 'fettlebox' ); ?></strong><?php esc_html_e( 'Matched to your model and it does not fit? We pay the return.', 'fettlebox' ); ?> <?php if ( $guarantee ) : ?><a href="<?php echo esc_url( $guarantee ); ?>"><?php esc_html_e( 'Details', 'fettlebox' ); ?></a><?php endif; ?></div></li>
		<li><?php fettlebox_the_icon( 'return' ); ?><div><strong><?php esc_html_e( '365-day returns', 'fettlebox' ); ?></strong><?php esc_html_e( 'Unused parts in the original packaging.', 'fettlebox' ); ?></div></li>
	</ul>
	<?php
}
add_action( 'woocommerce_single_product_summary', 'fettlebox_single_promises', 35 );

/**
 * Product tabs: install guide and fit list.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function fettlebox_product_tabs( $tabs ) {
	global $product;
	if ( ! fettlebox_has_core() || ! $product ) {
		return $tabs;
	}
	$s = fettlebox_core_specs( $product->get_id() );
	if ( $s['steps'] ) {
		$tabs['fettlebox_guide'] = array(
			'title'    => __( 'Install guide', 'fettlebox' ),
			'priority' => 12,
			'callback' => 'fettlebox_tab_guide',
		);
	}
	if ( $s['models'] || $s['universal'] ) {
		$tabs['fettlebox_fits'] = array(
			/* translators: %d: number of models */
			'title'    => $s['universal'] ? __( 'Fits', 'fettlebox' ) : sprintf( __( 'Fits %d models', 'fettlebox' ), count( $s['models'] ) ),
			'priority' => 14,
			'callback' => 'fettlebox_tab_fits',
		);
	}
	unset( $tabs['additional_information'] );
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'fettlebox_product_tabs', 20 );

/**
 * Install guide tab.
 */
function fettlebox_tab_guide() {
	global $product;
	$s = fettlebox_core_specs( $product->get_id() );
	?>
	<h2><?php esc_html_e( 'How to fit it', 'fettlebox' ); ?></h2>
	<div class="guide">
		<div>
			<?php if ( $s['safety'] ) : ?>
				<p class="guide__safety"><?php fettlebox_the_icon( 'alert' ); ?><span><?php echo esc_html( $s['safety'] ); ?></span></p>
			<?php endif; ?>
			<ol class="guide__steps">
				<?php foreach ( $s['steps'] as $step ) : ?>
					<li><span><?php echo esc_html( $step ); ?></span></li>
				<?php endforeach; ?>
			</ol>
		</div>
		<div class="guide__side">
			<?php if ( $s['video'] ) : ?>
				<?php $embed = wp_oembed_get( $s['video'] ); ?>
				<?php if ( $embed ) : ?>
					<div class="guide__video"><?php echo $embed; // phpcs:ignore WordPress.Security.EscapeOutput -- oEmbed HTML. ?></div>
				<?php else : ?>
					<p><a class="btn btn--ghost" href="<?php echo esc_url( $s['video'] ); ?>" target="_blank" rel="noopener"><?php fettlebox_the_icon( 'youtube' ); ?><?php esc_html_e( 'Watch the repair video', 'fettlebox' ); ?></a></p>
				<?php endif; ?>
			<?php endif; ?>
			<?php if ( $s['tools'] ) : ?>
				<h3><?php esc_html_e( 'Tools you need', 'fettlebox' ); ?></h3>
				<ul class="guide__tools">
					<?php foreach ( $s['tools'] as $tool ) : ?>
						<li><?php fettlebox_the_icon( 'wrench' ); ?><?php echo esc_html( $tool ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<ul class="part-stats" style="grid-template-columns:1fr 1fr">
				<?php if ( $s['difficulty'] ) : ?>
					<li><span><?php esc_html_e( 'Difficulty', 'fettlebox' ); ?></span><strong><?php echo fettlebox_difficulty( $s['difficulty'], $s['difficulty_lbl'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></strong></li>
				<?php endif; ?>
				<?php if ( $s['minutes'] ) : ?>
					<li><span><?php esc_html_e( 'Fix time', 'fettlebox' ); ?></span><strong><?php echo esc_html( fettlebox_minutes( $s['minutes'] ) ); ?></strong></li>
				<?php endif; ?>
			</ul>
			<?php if ( fettlebox_page_url( 'booking' ) ) : ?>
				<p><a href="<?php echo esc_url( add_query_arg( 'type', 'guided', fettlebox_page_url( 'booking' ) ) ); ?>"><?php esc_html_e( 'Rather have a technician talk you through it?', 'fettlebox' ); ?></a></p>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

/**
 * Fits tab.
 */
function fettlebox_tab_fits() {
	global $product;
	$s    = fettlebox_core_specs( $product->get_id() );
	$mine = fettlebox_core_normalize( fettlebox_my_model() );
	$reg  = fettlebox_core_model_registry();
	?>
	<h2><?php esc_html_e( 'Confirmed to fit these models', 'fettlebox' ); ?></h2>
	<?php if ( $s['universal'] ) : ?>
		<p><?php esc_html_e( 'This is a universal part: it fits most models of this appliance type. Check the dimensions in the description, or book a free fit check if you are unsure.', 'fettlebox' ); ?></p>
	<?php endif; ?>
	<?php if ( $s['models'] ) : ?>
		<ul class="models-list">
			<?php
			foreach ( $s['models'] as $m ) :
				$n     = fettlebox_core_normalize( $m );
				$class = $n === $mine ? 'is-mine' : '';
				?>
				<li>
					<?php if ( isset( $reg[ $n ] ) ) : ?>
						<a class="<?php echo esc_attr( $class ); ?>" href="<?php echo esc_url( fettlebox_core_model_url( $m ) ); ?>"><?php echo esc_html( strtoupper( $m ) ); ?></a>
					<?php else : ?>
						<span class="<?php echo esc_attr( $class ); ?>"><?php echo esc_html( strtoupper( $m ) ); ?></span>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<p class="muted"><?php esc_html_e( 'Model not listed? It may still fit. Send us the rating-label photo on a free fit-check call before you order.', 'fettlebox' ); ?></p>
	<?php endif; ?>
	<?php
}

/**
 * Sticky add-to-cart bar on phones.
 */
function fettlebox_sticky_atc() {
	if ( ! is_product() ) {
		return;
	}
	$product = wc_get_product( get_queried_object_id() );
	if ( ! $product || ! $product->is_purchasable() || ! $product->is_in_stock() || ! $product->is_type( 'simple' ) ) {
		return;
	}
	?>
	<div class="sticky-atc" data-sticky-atc>
		<div>
			<div class="sticky-atc__name"><?php echo esc_html( $product->get_name() ); ?></div>
			<div class="sticky-atc__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
		</div>
		<a class="btn btn--primary add_to_cart_button ajax_add_to_cart" href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" data-product_id="<?php echo esc_attr( $product->get_id() ); ?>" data-quantity="1" rel="nofollow"><?php esc_html_e( 'Add to cart', 'fettlebox' ); ?></a>
	</div>
	<?php
}
add_action( 'wp_footer', 'fettlebox_sticky_atc', 5 );

/* -------------------------------------------------------------------------
 * Cart & checkout.
 * ---------------------------------------------------------------------- */

/**
 * Free-shipping progress bar markup.
 *
 * @return string
 */
function fettlebox_free_ship_bar_html() {
	if ( ! WC()->cart ) {
		return '';
	}
	$target = (float) fettlebox_opt( 'free_ship' );
	if ( $target <= 0 ) {
		return '';
	}
	$total = (float) WC()->cart->get_displayed_subtotal();
	$pct   = min( 100, round( 100 * $total / $target ) );
	$done  = $total >= $target;
	/* translators: %s: amount still needed */
	$msg = $done ? __( 'Your order ships free.', 'fettlebox' ) : sprintf( __( 'Add %s more for free shipping.', 'fettlebox' ), wp_strip_all_tags( wc_price( $target - $total ) ) );
	return '<div class="freeship' . ( $done ? ' is-done' : '' ) . '"><p>' . esc_html( $msg ) . '</p><div class="freeship__bar" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="' . esc_attr( $pct ) . '" aria-label="' . esc_attr__( 'Progress to free shipping', 'fettlebox' ) . '"><span style="width:' . esc_attr( $pct ) . '%"></span></div></div>';
}

add_action(
	'woocommerce_before_cart_table',
	function () {
		echo fettlebox_free_ship_bar_html(); // phpcs:ignore WordPress.Security.EscapeOutput
	}
);
add_action(
	'woocommerce_before_checkout_form',
	function () {
		echo fettlebox_free_ship_bar_html(); // phpcs:ignore WordPress.Security.EscapeOutput
	},
	5
);

/**
 * Same bar above the Cart and Checkout blocks.
 *
 * @param string $content Block HTML.
 * @return string
 */
function fettlebox_free_ship_bar_block( $content ) {
	if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return $content;
	}
	return fettlebox_free_ship_bar_html() . $content;
}
add_filter( 'render_block_woocommerce/cart', 'fettlebox_free_ship_bar_block' );
add_filter( 'render_block_woocommerce/checkout', 'fettlebox_free_ship_bar_block' );

add_action(
	'woocommerce_review_order_before_payment',
	function () {
		echo '<p class="secure-note">' . fettlebox_icon( 'shield' ) . esc_html__( 'Payments are encrypted. We double-check every part against your model before it ships.', 'fettlebox' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
);

add_action(
	'woocommerce_cart_is_empty',
	function () {
		echo '<div class="cart-empty-extras"><h2>' . esc_html__( 'Find the part you need', 'fettlebox' ) . '</h2>';
		get_template_part( 'template-parts/model-finder', null, array( 'id' => 'emptycart' ) );
		echo '</div>';
	},
	20
);

/**
 * Next steps after ordering: install guides and help.
 *
 * @param int $order_id Order.
 */
function fettlebox_thankyou_next( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order || ! fettlebox_has_core() ) {
		return;
	}
	$guides = array();
	foreach ( $order->get_items() as $item ) {
		$pid = $item->get_product_id();
		if ( get_post_meta( $pid, '_fb_steps', true ) ) {
			$guides[ $pid ] = $item->get_name();
		}
	}
	?>
	<section class="thankyou-next">
		<h2><?php esc_html_e( 'While your part is on its way', 'fettlebox' ); ?></h2>
		<ul>
			<?php foreach ( $guides as $pid => $name ) : ?>
				<?php /* translators: %s: product */ ?>
				<li><a href="<?php echo esc_url( get_permalink( $pid ) . '#tab-fettlebox_guide' ); ?>"><?php echo esc_html( sprintf( __( 'Read the install guide for %s', 'fettlebox' ), $name ) ); ?></a></li>
			<?php endforeach; ?>
			<li><?php esc_html_e( 'Check you have the tools listed in the guide.', 'fettlebox' ); ?></li>
			<?php if ( fettlebox_page_url( 'booking' ) ) : ?>
				<li><a href="<?php echo esc_url( add_query_arg( 'type', 'guided', fettlebox_page_url( 'booking' ) ) ); ?>"><?php esc_html_e( 'Book a guided repair call for the day it arrives', 'fettlebox' ); ?></a></li>
			<?php endif; ?>
			<?php if ( fettlebox_page_url( 'track' ) ) : ?>
				<li><a href="<?php echo esc_url( fettlebox_page_url( 'track' ) ); ?>"><?php esc_html_e( 'Track your order', 'fettlebox' ); ?></a></li>
			<?php endif; ?>
		</ul>
	</section>
	<?php
}
add_action( 'woocommerce_thankyou', 'fettlebox_thankyou_next', 5 );
