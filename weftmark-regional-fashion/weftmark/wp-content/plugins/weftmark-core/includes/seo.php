<?php
/**
 * Lightweight SEO: meta descriptions, Open Graph/Twitter tags, ClothingStore/WebSite/SearchAction
 * schema, CollectionPage schema on region and craft archives, and noindex on filtered catalogue
 * permutations. Steps aside automatically when Yoast, Rank Math, AIOSEO, SEOPress or The SEO
 * Framework is active. (WooCommerce already outputs Product and BreadcrumbList data.)
 *
 * @package WeftmarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is a dedicated SEO plugin active?
 *
 * @return bool
 */
function weftmark_core_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' );
}

/**
 * Best description for the current view.
 *
 * @return string
 */
function weftmark_core_meta_description() {
	$desc = '';
	if ( is_front_page() ) {
		$desc = get_bloginfo( 'description' );
		if ( ! $desc ) {
			$desc = __( 'Curated regional fashion from India’s craft clusters: Ajrakh from Kutch, ikat from Pochampally, Chanderi, chikankari and more. Named makers, transparent prices, free Home Try-On.', 'weftmark-core' );
		}
	} elseif ( function_exists( 'is_product' ) && is_product() ) {
		$product = wc_get_product( get_queried_object_id() );
		if ( $product ) {
			$desc   = $product->get_short_description() ? $product->get_short_description() : $product->get_description();
			$region = weftmark_core_term_list( $product->get_id(), 'wm_region' );
			$craft  = $product->get_meta( '_wm_craftnote' );
			$lead   = trim( $craft . ( $region ? ' · ' . $region : '' ), ' ·' );
			if ( $lead && false === stripos( $desc, $lead ) ) {
				$desc = $lead . ' — ' . $desc;
			}
		}
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		$desc = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( strip_shortcodes( $post->post_content ), 30, '' );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$desc = term_description();
		if ( ! $desc && is_tax( 'wm_region' ) ) {
			/* translators: %s: region */
			$desc = sprintf( __( 'Shop handmade clothing from %s, made by named artisans and curated by Weftmark.', 'weftmark-core' ), single_term_title( '', false ) );
		}
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$desc = __( 'Shop curated regional fashion: handloom sarees, block-printed kurtas, ikat dresses, chikankari shirts, Kullu shawls and Kolhapuri sandals. Filter by region, craft, colour, size and price.', 'weftmark-core' );
	}
	$desc = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $desc ) ) );
	if ( function_exists( 'mb_substr' ) && mb_strlen( $desc ) > 160 ) {
		$desc = rtrim( mb_substr( $desc, 0, 157 ) ) . '…';
	}
	return $desc;
}

/**
 * Output meta, OG and schema.
 */
function weftmark_core_head_meta() {
	if ( weftmark_core_has_seo_plugin() || is_admin() ) {
		return;
	}
	$desc  = weftmark_core_meta_description();
	$title = wp_get_document_title();
	if ( is_singular() ) {
		$url = get_permalink();
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$url = get_term_link( get_queried_object() );
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$url = wc_get_page_permalink( 'shop' );
	} else {
		$url = home_url( '/' );
	}
	$url   = is_wp_error( $url ) ? home_url( '/' ) : $url;
	$image = '';
	if ( is_singular() && has_post_thumbnail() ) {
		$image = get_the_post_thumbnail_url( null, 'large' );
	} elseif ( has_site_icon() ) {
		$image = get_site_icon_url( 512 );
	}
	$type = ( function_exists( 'is_product' ) && is_product() ) ? 'product' : ( is_singular( 'post' ) ? 'article' : 'website' );

	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $type ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:locale" content="' . esc_attr( str_replace( '-', '_', get_bloginfo( 'language' ) ) ) . '">' . "\n";
	if ( $desc ) {
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
	}
	echo '<meta name="twitter:card" content="' . ( $image ? 'summary_large_image' : 'summary' ) . '">' . "\n";

	$schema = null;
	if ( is_front_page() ) {
		$rating = function_exists( 'weftmark_core_store_rating' ) ? weftmark_core_store_rating() : array( 'count' => 0 );
		$store  = array(
			'@type'       => 'ClothingStore',
			'@id'         => home_url( '/#store' ),
			'name'        => get_bloginfo( 'name' ),
			'url'         => home_url( '/' ),
			'description' => $desc,
			'logo'        => has_site_icon() ? get_site_icon_url( 512 ) : get_template_directory_uri() . '/assets/img/logo-mark.svg',
			'priceRange'  => '₹₹',
		);
		$city = get_option( 'woocommerce_store_city' );
		if ( $city ) {
			$store['address'] = array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => get_option( 'woocommerce_store_address' ),
				'addressLocality' => $city,
				'postalCode'      => get_option( 'woocommerce_store_postcode' ),
				'addressCountry'  => substr( (string) get_option( 'woocommerce_default_country' ), 0, 2 ),
			);
		}
		if ( ! empty( $rating['count'] ) ) {
			$store['aggregateRating'] = array(
				'@type'       => 'AggregateRating',
				'ratingValue' => $rating['avg'],
				'reviewCount' => $rating['count'],
				'bestRating'  => 5,
			);
		}
		$schema = array(
			'@context' => 'https://schema.org',
			'@graph'   => array(
				$store,
				array(
					'@type'           => 'WebSite',
					'@id'             => home_url( '/#website' ),
					'url'             => home_url( '/' ),
					'name'            => get_bloginfo( 'name' ),
					'publisher'       => array( '@id' => home_url( '/#store' ) ),
					'potentialAction' => array(
						'@type'       => 'SearchAction',
						'target'      => home_url( '/?s={search_term_string}&post_type=product' ),
						'query-input' => 'required name=search_term_string',
					),
				),
			),
		);
	} elseif ( is_tax( array( 'wm_region', 'wm_craft', 'wm_maker' ) ) ) {
		$term   = get_queried_object();
		$schema = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'CollectionPage',
			'name'        => $term->name,
			'url'         => $url,
			'description' => $desc,
			'isPartOf'    => array( '@id' => home_url( '/#website' ) ),
			'about'       => array(
				'@type' => is_tax( 'wm_region' ) ? 'Place' : ( is_tax( 'wm_maker' ) ? 'Organization' : 'Thing' ),
				'name'  => $term->name,
			),
		);
	}
	if ( $schema ) {
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	}
}
add_action( 'wp_head', 'weftmark_core_head_meta', 3 );

/**
 * Don't index filtered/sorted catalogue permutations or shopper comparisons (thin duplicates).
 *
 * @param array $robots Robots directives.
 * @return array
 */
function weftmark_core_robots( $robots ) {
	$params = array( 'wm_region', 'wm_craft', 'wm_palette', 'wm_maker', 'min_price', 'max_price', 'rating_filter', 'instock', 'tryon', 'filter_size', 'filter_shoe-size', 'orderby', 'compare', 'rcat', 'rregion', 'rmin', 'rpage', 'booking' );
	foreach ( $params as $param ) {
		if ( isset( $_GET[ $param ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$robots['noindex'] = true;
			$robots['follow']  = true;
			break;
		}
	}
	return $robots;
}
add_filter( 'wp_robots', 'weftmark_core_robots' );
