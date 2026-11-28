<?php
/**
 * Lightweight SEO: meta description, Open Graph, structured data and crawl hygiene.
 * Meta/OG output steps aside automatically when a dedicated SEO plugin is active.
 *
 * @package Hemkind
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether a dedicated SEO plugin is handling meta tags.
 *
 * @return bool
 */
function hemkind_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' );
}

/**
 * Best meta description for the current view.
 *
 * @return string
 */
function hemkind_meta_description() {
	$desc = '';
	if ( is_front_page() ) {
		$desc = hemkind_option( 'hemkind_meta_desc' );
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$desc = __( 'Shop adaptive clothing and accessories by need, closure type and category: magnetic shirts, seated-cut trousers, open-back dresses, easy shoes and dressing aids.', 'hemkind' );
	} elseif ( is_singular( 'product' ) && function_exists( 'wc_get_product' ) ) {
		$product = wc_get_product( get_queried_object_id() );
		$desc    = $product ? ( $product->get_short_description() ? $product->get_short_description() : $product->get_description() ) : '';
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		$desc = has_excerpt( $post ) ? get_the_excerpt( $post ) : $post->post_content;
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$desc = term_description();
	}
	$desc = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( strip_shortcodes( (string) $desc ) ) ) );
	return wp_html_excerpt( $desc, 158, '…' );
}

/**
 * Output meta description and social tags.
 */
function hemkind_meta_tags() {
	if ( hemkind_seo_plugin_active() || is_404() ) {
		return;
	}
	$desc  = hemkind_meta_description();
	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink() : ( is_front_page() ? home_url( '/' ) : '' );
	$image = '';
	if ( is_singular() && has_post_thumbnail() ) {
		$image = get_the_post_thumbnail_url( null, 'large' );
	} elseif ( has_custom_logo() ) {
		$image = wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' );
	}

	if ( $desc ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:type" content="%s">' . "\n", is_singular( 'product' ) ? 'product' : ( is_singular( 'post' ) ? 'article' : 'website' ) );
	if ( $desc ) {
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	if ( $url ) {
		printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
	}
	if ( $image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
	}
	printf( '<meta name="twitter:card" content="%s">' . "\n", $image ? 'summary_large_image' : 'summary' );
}
add_action( 'wp_head', 'hemkind_meta_tags', 3 );

/**
 * Keep thin, filtered listing URLs out of the index while still letting crawlers follow links.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function hemkind_filtered_robots( $robots ) {
	$filter_keys = array( 'hk_need', 'hk_feature', 'hk_size', 'min_price', 'max_price', 'orderby', 'compare' );
	foreach ( $filter_keys as $key ) {
		if ( isset( $_GET[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$robots['noindex'] = true;
			$robots['follow']  = true;
			break;
		}
	}
	return $robots;
}
add_filter( 'wp_robots', 'hemkind_filtered_robots' );

/**
 * Organization / OnlineStore + WebSite (with product search action) JSON-LD on the home page.
 */
function hemkind_home_schema() {
	if ( ! is_front_page() ) {
		return;
	}
	$logo    = has_custom_logo() ? wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' ) : HEMKIND_URI . '/assets/img/logo.svg';
	$country = function_exists( 'WC' ) && WC()->countries ? WC()->countries->get_base_country() : 'US';
	$store   = array(
		'@type'                 => 'OnlineStore',
		'@id'                   => home_url( '/#store' ),
		'name'                  => get_bloginfo( 'name' ),
		'description'           => hemkind_option( 'hemkind_meta_desc' ),
		'slogan'                => hemkind_option( 'hemkind_hero_title' ),
		'url'                   => home_url( '/' ),
		'logo'                  => $logo,
		'knowsAbout'            => array( 'Adaptive clothing', 'Magnetic closure clothing', 'Wheelchair clothing', 'Sensory-friendly clothing', 'Dressing aids' ),
		'contactPoint'          => array(
			'@type'             => 'ContactPoint',
			'contactType'       => 'customer service',
			'email'             => hemkind_option( 'hemkind_support_email' ),
			'telephone'         => hemkind_option( 'hemkind_support_phone' ),
			'availableLanguage' => get_bloginfo( 'language' ),
		),
		'hasMerchantReturnPolicy' => array(
			'@type'                => 'MerchantReturnPolicy',
			'applicableCountry'    => $country,
			'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
			'merchantReturnDays'   => (int) hemkind_option( 'hemkind_return_days' ),
			'returnMethod'         => 'https://schema.org/ReturnByMail',
			'returnFees'           => 'https://schema.org/FreeReturn',
		),
	);
	$site = array(
		'@type'           => 'WebSite',
		'@id'             => home_url( '/#website' ),
		'url'             => home_url( '/' ),
		'name'            => get_bloginfo( 'name' ),
		'publisher'       => array( '@id' => home_url( '/#store' ) ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => array(
				'@type'       => 'EntryPoint',
				'urlTemplate' => home_url( '/?post_type=product&s={search_term_string}' ),
			),
			'query-input' => 'required name=search_term_string',
		),
	);
	hemkind_print_jsonld( array( '@context' => 'https://schema.org', '@graph' => array( $store, $site ) ) );
}
add_action( 'wp_head', 'hemkind_home_schema', 20 );

/**
 * FAQPage JSON-LD for any FAQs rendered with hemkind_faq().
 */
function hemkind_faq_schema() {
	if ( empty( $GLOBALS['hemkind_faq_items'] ) ) {
		return;
	}
	$entities = array();
	foreach ( $GLOBALS['hemkind_faq_items'] as $item ) {
		$entities[] = array(
			'@type'          => 'Question',
			'name'           => $item[0],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $item[1],
			),
		);
	}
	hemkind_print_jsonld(
		array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => $entities,
		)
	);
}
add_action( 'wp_footer', 'hemkind_faq_schema' );

/**
 * Print a JSON-LD block.
 *
 * @param array $data Data.
 */
function hemkind_print_jsonld( $data ) {
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
}
