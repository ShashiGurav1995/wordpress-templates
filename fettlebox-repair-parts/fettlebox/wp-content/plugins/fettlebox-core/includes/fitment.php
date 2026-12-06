<?php
/**
 * Model-number fitment: fit checks, "fits my model" catalogue filter,
 * part/model number search, indexable /parts-for/{model}/ pages and their sitemap.
 *
 * @package FettleboxCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Does a product fit a model?
 *
 * @param int    $product_id Product ID.
 * @param string $model      Model as typed.
 * @return string 'yes' | 'universal' | 'no' | 'unknown' (no model given).
 */
function fettlebox_core_product_fits( $product_id, $model ) {
	$n = fettlebox_core_normalize( $model );
	if ( '' === $n ) {
		return 'unknown';
	}
	$index = (string) get_post_meta( $product_id, '_fb_fit_index', true );
	if ( '' !== $index && false !== strpos( $index, '|' . $n . '|' ) ) {
		return 'yes';
	}
	// A shorter typed model (e.g. "AWT5200" for listed "AWT5200B") counts as a fit only when unambiguous.
	if ( '' !== $index && strlen( $n ) >= 5 && 1 === substr_count( $index, '|' . $n ) ) {
		return 'yes';
	}
	if ( 'yes' === get_post_meta( $product_id, '_fb_universal', true ) ) {
		return 'universal';
	}
	return 'no';
}

/**
 * Every model number listed on any product, with context.
 *
 * @return array<string,array{display:string,count:int,brand:string,appliance:string}>
 */
function fettlebox_core_model_registry() {
	$cached = get_transient( 'fettlebox_core_model_registry' );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	$ids = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'     => '_fb_fit_index',
					'value'   => '',
					'compare' => '!=',
				),
			),
		)
	);
	$reg = array();
	foreach ( $ids as $id ) {
		$brands = wp_get_post_terms( $id, 'fb_brand', array( 'fields' => 'names' ) );
		$cats   = wp_get_post_terms( $id, 'product_cat', array( 'fields' => 'names' ) );
		foreach ( fettlebox_core_split_list( get_post_meta( $id, '_fb_models', true ) ) as $m ) {
			$n = fettlebox_core_normalize( $m );
			if ( '' === $n ) {
				continue;
			}
			if ( ! isset( $reg[ $n ] ) ) {
				$reg[ $n ] = array(
					'display'   => strtoupper( $m ),
					'count'     => 0,
					'brand'     => ( ! is_wp_error( $brands ) && $brands ) ? $brands[0] : '',
					'appliance' => ( ! is_wp_error( $cats ) && $cats ) ? $cats[0] : '',
				);
			}
			++$reg[ $n ]['count'];
		}
	}
	ksort( $reg );
	set_transient( 'fettlebox_core_model_registry', $reg, 12 * HOUR_IN_SECONDS );
	return $reg;
}

/**
 * URL of the indexable model page.
 *
 * @param string $model Model.
 * @return string
 */
function fettlebox_core_model_url( $model ) {
	$n = strtolower( fettlebox_core_normalize( $model ) );
	if ( '' === $n ) {
		return '';
	}
	if ( get_option( 'permalink_structure' ) ) {
		return home_url( user_trailingslashit( 'parts-for/' . $n ) );
	}
	return add_query_arg( 'fb_model_page', $n, home_url( '/' ) );
}

/**
 * Meta query clause that limits products to a model (plus universal parts).
 *
 * @param string $model Model.
 * @return array
 */
function fettlebox_core_model_meta_query( $model ) {
	return array(
		'relation' => 'OR',
		array(
			'key'     => '_fb_fit_index',
			'value'   => '|' . fettlebox_core_normalize( $model ),
			'compare' => 'LIKE',
		),
		array(
			'key'   => '_fb_universal',
			'value' => 'yes',
		),
	);
}

/**
 * Catalogue filter: ?fb_model=AWT-5200 on the shop and product archives.
 *
 * @param WP_Query $q Query.
 */
function fettlebox_core_model_product_query( $q ) {
	// phpcs:ignore WordPress.Security.NonceVerification
	if ( empty( $_GET['fb_model'] ) ) {
		return;
	}
	$model = fettlebox_core_current_model();
	if ( '' === fettlebox_core_normalize( $model ) ) {
		return;
	}
	$mq   = (array) $q->get( 'meta_query' );
	$mq[] = fettlebox_core_model_meta_query( $model );
	$q->set( 'meta_query', $mq );
}
add_action( 'woocommerce_product_query', 'fettlebox_core_model_product_query' );

/**
 * Let product search match model numbers, OEM numbers and superseded numbers,
 * however they are typed ("awt 5200", "WP-8544771").
 *
 * @param string   $search Search SQL.
 * @param WP_Query $q      Query.
 * @return string
 */
function fettlebox_core_search_numbers( $search, $q ) {
	global $wpdb;
	if ( '' === $search || ! $q->is_search() ) {
		return $search;
	}
	$pt = $q->get( 'post_type' );
	$is_product = ( 'product' === $pt ) || ( is_array( $pt ) && in_array( 'product', $pt, true ) );
	if ( ! $is_product ) {
		return $search;
	}
	$n = fettlebox_core_normalize( $q->get( 's' ) );
	if ( strlen( $n ) < 3 ) {
		return $search;
	}
	$like = '%' . $wpdb->esc_like( $n ) . '%';
	$sub  = $wpdb->prepare(
		"{$wpdb->posts}.ID IN ( SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key IN ( '_fb_fit_index', '_fb_part_index' ) AND meta_value LIKE %s )",
		$like
	);
	return fettlebox_core_widen_search( $search, $sub );
}

/**
 * Wrap the first parenthesised group of a core search clause as "( $sub OR group )".
 *
 * Core builds " AND (( title LIKE … )) AND ( post_password = '' )"; only the first
 * group is the text match, so the password clause keeps applying to everything.
 * The walk skips quoted strings so brackets typed in the search box are safe.
 *
 * @param string $search Search SQL.
 * @param string $sub    Extra condition.
 * @return string
 */
function fettlebox_core_widen_search( $search, $sub ) {
	$start = strpos( $search, '(' );
	if ( false === $start ) {
		return $search;
	}
	$len   = strlen( $search );
	$depth = 0;
	$inq   = false;
	$end   = false;
	for ( $i = $start; $i < $len; $i++ ) {
		$c = $search[ $i ];
		if ( $inq ) {
			if ( '\\' === $c ) {
				++$i;
			} elseif ( "'" === $c ) {
				$inq = false;
			}
			continue;
		}
		if ( "'" === $c ) {
			$inq = true;
		} elseif ( '(' === $c ) {
			++$depth;
		} elseif ( ')' === $c ) {
			--$depth;
			if ( 0 === $depth ) {
				$end = $i;
				break;
			}
		}
	}
	if ( false === $end ) {
		return $search;
	}
	$inner = substr( $search, $start + 1, $end - $start - 1 );
	return substr( $search, 0, $start ) . '( (' . $sub . ') OR (' . $inner . ') )' . substr( $search, $end + 1 );
}
add_filter( 'posts_search', 'fettlebox_core_search_numbers', 20, 2 );

/**
 * WooCommerce's dropdown "All brands" option posts "0"; ignore it.
 *
 * @param WP_Query $q Query.
 */
function fettlebox_core_admin_zero_terms( $q ) {
	if ( is_admin() && $q->is_main_query() ) {
		foreach ( array( 'fb_brand', 'fb_part_type' ) as $tax ) {
			if ( '0' === (string) $q->get( $tax ) ) {
				$q->set( $tax, '' );
			}
		}
	}
}
add_action( 'parse_query', 'fettlebox_core_admin_zero_terms' );

/* -------------------------------------------------------------------------
 * AJAX: fit check and model autocomplete.
 * ---------------------------------------------------------------------- */

/**
 * Fit check for one product.
 */
function fettlebox_core_ajax_fit() {
	check_ajax_referer( 'fettlebox_fit', 'nonce' );
	$product_id = isset( $_REQUEST['product_id'] ) ? absint( $_REQUEST['product_id'] ) : 0;
	$model      = isset( $_REQUEST['model'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['model'] ) ) : '';
	if ( ! $product_id || 'product' !== get_post_type( $product_id ) ) {
		wp_send_json_error( array( 'message' => __( 'Unknown part.', 'fettlebox-core' ) ) );
	}
	$model  = substr( $model, 0, 40 );
	$status = fettlebox_core_product_fits( $product_id, $model );
	$msgs   = array(
		/* translators: %s: model */
		'yes'       => __( 'Yes, this part fits %s.', 'fettlebox-core' ),
		/* translators: %s: model */
		'universal' => __( 'Universal part: it fits %s and most similar models.', 'fettlebox-core' ),
		/* translators: %s: model */
		'no'        => __( '%s is not on this part\'s fit list.', 'fettlebox-core' ),
		'unknown'   => __( 'Type the model number from your appliance\'s rating label.', 'fettlebox-core' ),
	);
	$reg  = fettlebox_core_model_registry();
	$n    = fettlebox_core_normalize( $model );
	$data = array(
		'status'  => $status,
		'model'   => strtoupper( $model ),
		'message' => sprintf( $msgs[ $status ], strtoupper( $model ) ),
		'url'     => ( 'no' === $status && isset( $reg[ $n ] ) ) ? fettlebox_core_model_url( $model ) : '',
	);
	wp_send_json_success( $data );
}
add_action( 'wp_ajax_fettlebox_fit', 'fettlebox_core_ajax_fit' );
add_action( 'wp_ajax_nopriv_fettlebox_fit', 'fettlebox_core_ajax_fit' );

/**
 * Model autocomplete.
 */
function fettlebox_core_ajax_models() {
	check_ajax_referer( 'fettlebox_fit', 'nonce' );
	$q = isset( $_REQUEST['q'] ) ? fettlebox_core_normalize( sanitize_text_field( wp_unslash( $_REQUEST['q'] ) ) ) : '';
	if ( strlen( $q ) < 2 ) {
		wp_send_json_success( array() );
	}
	$out = array();
	foreach ( fettlebox_core_model_registry() as $n => $m ) {
		if ( 0 === strpos( $n, $q ) || ( strlen( $q ) >= 3 && false !== strpos( $n, $q ) ) ) {
			$out[] = array(
				'model'     => $m['display'],
				'label'     => trim( $m['brand'] . ' ' . $m['display'] . ' · ' . $m['appliance'], ' ·' ),
				'count'     => $m['count'],
				'url'       => fettlebox_core_model_url( $m['display'] ),
			);
			if ( count( $out ) >= 8 ) {
				break;
			}
		}
	}
	wp_send_json_success( $out );
}
add_action( 'wp_ajax_fettlebox_models', 'fettlebox_core_ajax_models' );
add_action( 'wp_ajax_nopriv_fettlebox_models', 'fettlebox_core_ajax_models' );

/* -------------------------------------------------------------------------
 * /parts-for/{model}/ landing pages.
 * ---------------------------------------------------------------------- */

/**
 * Rewrite rule and query var.
 */
function fettlebox_core_model_rewrite() {
	add_rewrite_rule( '^parts-for/([^/]+)/?$', 'index.php?fb_model_page=$matches[1]', 'top' );
}
add_action( 'init', 'fettlebox_core_model_rewrite' );

add_filter(
	'query_vars',
	function ( $vars ) {
		$vars[] = 'fb_model_page';
		return $vars;
	}
);

/**
 * Turn the main query on a model page into "products that fit this model".
 *
 * @param WP_Query $q Query.
 */
function fettlebox_core_model_page_query( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}
	$model = (string) $q->get( 'fb_model_page' );
	if ( '' === $model ) {
		return;
	}
	$q->set( 'post_type', 'product' );
	$q->set( 'post_status', 'publish' );
	$q->set( 'posts_per_page', 48 );
	$q->set( 'orderby', 'menu_order title' );
	$q->set( 'order', 'ASC' );
	$q->set( 'meta_query', array( fettlebox_core_model_meta_query( $model ) ) );
	$q->set(
		'tax_query',
		array(
			array(
				'taxonomy' => 'product_visibility',
				'field'    => 'name',
				'terms'    => array( 'exclude-from-catalog' ),
				'operator' => 'NOT IN',
			),
		)
	);
	$q->is_home     = false;
	$q->is_archive  = true;
	$q->is_singular = false;
}
add_action( 'pre_get_posts', 'fettlebox_core_model_page_query', 5 );

/**
 * Context for the current model page.
 *
 * @return array|null
 */
function fettlebox_core_model_page_context() {
	$raw = (string) get_query_var( 'fb_model_page' );
	if ( '' === $raw ) {
		return null;
	}
	$n   = fettlebox_core_normalize( rawurldecode( $raw ) );
	$reg = fettlebox_core_model_registry();
	$ctx = isset( $reg[ $n ] ) ? $reg[ $n ] : array(
		'display'   => $n,
		'count'     => 0,
		'brand'     => '',
		'appliance' => '',
	);
	$ctx['key']   = $n;
	$ctx['known'] = isset( $reg[ $n ] );
	$ctx['url']   = fettlebox_core_model_url( $n );
	/* translators: 1: brand, 2: model, 3: appliance type */
	$ctx['title'] = trim( sprintf( __( '%1$s %2$s %3$s parts', 'fettlebox-core' ), $ctx['brand'], $ctx['display'], strtolower( $ctx['appliance'] ) ) );
	$ctx['title'] = preg_replace( '/\s+/', ' ', $ctx['title'] );
	return $ctx;
}

/**
 * 404 for unknown models (keeps thin pages out of the index) and template routing.
 */
function fettlebox_core_model_template_redirect() {
	$ctx = fettlebox_core_model_page_context();
	if ( ! $ctx ) {
		return;
	}
	if ( ! $ctx['known'] ) {
		status_header( 404 );
		nocache_headers();
	} else {
		status_header( 200 );
	}
	// Canonicalise odd spellings (/parts-for/AWT-5200/ → /parts-for/awt5200/).
	$raw = (string) get_query_var( 'fb_model_page' );
	if ( $ctx['known'] && get_option( 'permalink_structure' ) && strtolower( $ctx['key'] ) !== $raw ) {
		wp_safe_redirect( $ctx['url'], 301 );
		exit;
	}
}
add_action( 'template_redirect', 'fettlebox_core_model_template_redirect', 1 );

add_filter(
	'template_include',
	function ( $template ) {
		if ( ! get_query_var( 'fb_model_page' ) ) {
			return $template;
		}
		$theme = locate_template( array( 'fettlebox-model.php' ) );
		return $theme ? $theme : FETTLEBOX_CORE_DIR . 'templates/model-parts.php';
	},
	99
);

add_filter(
	'document_title_parts',
	function ( $parts ) {
		$ctx = fettlebox_core_model_page_context();
		if ( $ctx ) {
			/* translators: %s: page title like "Arcwell AWT5200 washer parts" */
			$parts['title'] = $ctx['known'] ? sprintf( __( '%s – fit-checked replacement parts', 'fettlebox-core' ), $ctx['title'] ) : __( 'Model not found', 'fettlebox-core' );
		}
		return $parts;
	}
);

add_filter(
	'wp_robots',
	function ( $robots ) {
		$ctx = fettlebox_core_model_page_context();
		if ( $ctx && ! $ctx['known'] ) {
			$robots['noindex'] = true;
		}
		return $robots;
	}
);

/**
 * Add model pages to the core XML sitemap (wp-sitemap.xml).
 */
add_action(
	'init',
	function () {
		if ( ! function_exists( 'wp_register_sitemap_provider' ) || ! class_exists( 'WP_Sitemaps_Provider' ) ) {
			return;
		}
		if ( ! class_exists( 'Fettlebox_Core_Model_Sitemap' ) ) {
			/**
			 * Sitemap provider listing every /parts-for/{model}/ page.
			 */
			class Fettlebox_Core_Model_Sitemap extends WP_Sitemaps_Provider { // phpcs:ignore Generic.Files.OneObjectStructurePerFile
				/** Constructor. */
				public function __construct() {
					$this->name        = 'fbmodels';
					$this->object_type = 'fbmodels';
				}

				/**
				 * URLs for a page of the sitemap.
				 *
				 * @param int    $page_num Page.
				 * @param string $subtype  Unused.
				 * @return array
				 */
				public function get_url_list( $page_num, $subtype = '' ) {
					$models = array_keys( fettlebox_core_model_registry() );
					$chunk  = array_slice( $models, ( max( 1, (int) $page_num ) - 1 ) * 2000, 2000 );
					return array_map(
						function ( $n ) {
							return array( 'loc' => fettlebox_core_model_url( $n ) );
						},
						$chunk
					);
				}

				/**
				 * Number of sitemap pages.
				 *
				 * @param string $subtype Unused.
				 * @return int
				 */
				public function get_max_num_pages( $subtype = '' ) {
					return (int) ceil( count( fettlebox_core_model_registry() ) / 2000 );
				}
			}
		}
		wp_register_sitemap_provider( 'fbmodels', new Fettlebox_Core_Model_Sitemap() );
	},
	20
);

/**
 * [fettlebox_model_finder] – model-number search box for any page or theme.
 *
 * @param array $atts Attributes: placeholder.
 * @return string
 */
function fettlebox_core_model_finder_shortcode( $atts ) {
	$atts   = shortcode_atts( array( 'placeholder' => __( 'e.g. AWT-5200', 'fettlebox-core' ) ), $atts, 'fettlebox_model_finder' );
	$action = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
	ob_start();
	?>
	<form class="fbc-finder" role="search" method="get" action="<?php echo esc_url( $action ); ?>">
		<label for="fbc-finder-model"><?php esc_html_e( 'Your model number', 'fettlebox-core' ); ?></label>
		<input id="fbc-finder-model" type="text" name="fb_model" autocomplete="off" required placeholder="<?php echo esc_attr( $atts['placeholder'] ); ?>" value="<?php echo esc_attr( fettlebox_core_current_model() ); ?>">
		<button type="submit"><?php esc_html_e( 'Find my parts', 'fettlebox-core' ); ?></button>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'fettlebox_model_finder', 'fettlebox_core_model_finder_shortcode' );
