<?php
/**
 * Lightweight SEO: meta descriptions, Open Graph/Twitter tags, Store/WebSite/SearchAction schema,
 * and noindex on filtered catalogue permutations. Steps aside automatically when Yoast, Rank Math,
 * AIOSEO, SEOPress or The SEO Framework is active. (WooCommerce already outputs Product and BreadcrumbList data.)
 *
 * @package CrumbwrightCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is a dedicated SEO plugin active?
 *
 * @return bool
 */
function crumbwright_core_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' );
}

/**
 * Best description for the current view.
 *
 * @return string
 */
function crumbwright_core_meta_description() {
	$desc = '';
	if ( is_front_page() ) {
		$desc = get_bloginfo( 'description' );
		if ( ! $desc ) {
			$desc = __( 'Specialty baking ingredients in home-baker sizes: heritage flours, couverture chocolate, Madagascar vanilla, pastry essentials. Price per 100 g on every product, baking classes and free chef advice.', 'crumbwright-core' );
		}
	} elseif ( function_exists( 'is_product' ) && is_product() ) {
		$product = wc_get_product( get_queried_object_id() );
		if ( $product ) {
			$desc = $product->get_short_description() ? $product->get_short_description() : $product->get_description();
			$spec = $product->get_meta( '_cw_keyspec' );
			if ( $spec && false === stripos( $desc, $spec ) ) {
				$desc = $spec . ' · ' . $desc;
			}
		}
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		$desc = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( strip_shortcodes( $post->post_content ), 30, '' );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$desc = term_description();
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$desc = __( 'Shop specialty baking ingredients: stone-milled and heritage flours, couverture chocolate, real vanilla, nut pastes and pastry essentials. Filter by dietary need and what you’re baking.', 'crumbwright-core' );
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
function crumbwright_core_head_meta() {
	if ( crumbwright_core_has_seo_plugin() || is_admin() ) {
		return;
	}
	$desc  = crumbwright_core_meta_description();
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
	if ( $desc ) {
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
	}
	echo '<meta name="twitter:card" content="' . ( $image ? 'summary_large_image' : 'summary' ) . '">' . "\n";

	if ( is_front_page() ) {
		$rating = function_exists( 'crumbwright_core_store_rating' ) ? crumbwright_core_store_rating() : array( 'count' => 0 );
		$store  = array(
			'@type'       => 'Store',
			'@id'         => home_url( '/#store' ),
			'name'        => get_bloginfo( 'name' ),
			'url'         => home_url( '/' ),
			'description' => $desc,
			'logo'        => has_site_icon() ? get_site_icon_url( 512 ) : get_template_directory_uri() . '/assets/img/logo-mark.svg',
		);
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
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	}
}
add_action( 'wp_head', 'crumbwright_core_head_meta', 3 );

/**
 * Don't index filtered/sorted catalogue permutations or shopper comparisons (thin duplicates).
 *
 * @param array $robots Robots directives.
 * @return array
 */
function crumbwright_core_robots( $robots ) {
	$params = array( 'cw_diet', 'cw_bake', 'min_price', 'max_price', 'rating_filter', 'instock', 'heatsafe', 'orderby', 'compare', 'rcat', 'rmin', 'rpage', 'booking' );
	foreach ( $params as $param ) {
		if ( isset( $_GET[ $param ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$robots['noindex'] = true;
			$robots['follow']  = true;
			break;
		}
	}
	return $robots;
}
add_filter( 'wp_robots', 'crumbwright_core_robots' );
