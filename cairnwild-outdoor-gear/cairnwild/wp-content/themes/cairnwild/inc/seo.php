<?php
/**
 * Lightweight SEO layer. Steps aside automatically when a dedicated SEO plugin is active.
 *
 * WooCommerce already outputs Product + BreadcrumbList structured data; Cairnwild Core
 * enriches Product data with gear specs. This file adds meta descriptions, Open Graph,
 * Organization / WebSite (SearchAction) and FAQ schema.
 *
 * @package Cairnwild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is a dedicated SEO plugin handling meta tags?
 *
 * @return bool
 */
function cairnwild_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || class_exists( 'The_SEO_Framework\Load' );
}

/**
 * Title separator.
 *
 * @return string
 */
function cairnwild_title_separator() {
	return '|';
}
add_filter( 'document_title_separator', 'cairnwild_title_separator' );

/**
 * Category archive titles get a keyword-led format: "Backpacking Tents & Shelter | Cairnwild".
 *
 * @param array $parts Title parts.
 * @return array
 */
function cairnwild_title_parts( $parts ) {
	if ( function_exists( 'is_product_category' ) && is_product_category() ) {
		/* translators: %s: category name */
		$parts['title'] = sprintf( __( 'Shop %s – Trail-Tested Outdoor Gear', 'cairnwild' ), single_term_title( '', false ) );
	}
	return $parts;
}
add_filter( 'document_title_parts', 'cairnwild_title_parts' );

/**
 * Build a meta description for the current view.
 *
 * @return string
 */
function cairnwild_meta_description() {
	$desc = '';
	if ( is_front_page() ) {
		$desc = cairnwild_opt( 'meta_desc' );
	} elseif ( function_exists( 'is_product' ) && is_product() ) {
		$product = wc_get_product( get_queried_object_id() );
		if ( $product ) {
			$desc = $product->get_short_description() ? $product->get_short_description() : $product->get_description();
		}
	} elseif ( function_exists( 'is_product_category' ) && ( is_product_category() || is_product_tag() ) ) {
		$term = get_queried_object();
		$desc = term_description( $term );
		if ( ! $desc ) {
			/* translators: %s: category name */
			$desc = sprintf( __( 'Shop trail-tested %s at Cairnwild Outfitters. Compare specs, read real reviews, rent before you buy and get free shipping over $75.', 'cairnwild' ), strtolower( $term->name ) );
		}
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$desc = __( 'Browse the full Cairnwild range of outdoor adventure gear: tents, backpacks, sleep systems, camp kitchens, lighting, climbing and paddle kit. Filter by price, rating and availability.', 'cairnwild' );
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		$desc = has_excerpt( $post ) ? get_the_excerpt( $post ) : $post->post_content;
	} elseif ( is_home() ) {
		$desc = __( 'Field notes from the Cairnwild guides: gear guides, trip reports, kit lists and how-tos for hikers and campers.', 'cairnwild' );
	}
	$desc = wp_strip_all_tags( strip_shortcodes( (string) $desc ), true );
	return wp_trim_words( $desc, 30, '…' );
}

/**
 * Meta + Open Graph.
 */
function cairnwild_head_meta() {
	if ( cairnwild_has_seo_plugin() || is_404() || is_search() ) {
		return;
	}
	$desc  = cairnwild_meta_description();
	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink() : home_url( add_query_arg( array(), $GLOBALS['wp']->request ) );
	$image = '';
	if ( is_singular() && has_post_thumbnail() ) {
		$image = get_the_post_thumbnail_url( null, 'large' );
	} elseif ( function_exists( 'is_product_category' ) && is_product_category() ) {
		$image = cairnwild_term_image( get_queried_object(), 1200 );
	} else {
		$image = cairnwild_img( cairnwild_photo( 'hero' ), 1200, 630 );
	}
	$type = ( function_exists( 'is_product' ) && is_product() ) ? 'product' : ( is_singular( 'post' ) ? 'article' : 'website' );

	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $type ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( $desc ) {
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action( 'wp_head', 'cairnwild_head_meta', 4 );

/**
 * Organization + WebSite (with product SearchAction) on the homepage.
 */
function cairnwild_site_schema() {
	if ( ! is_front_page() || cairnwild_has_seo_plugin() ) {
		return;
	}
	$search_target = add_query_arg(
		array(
			's'         => '{search_term_string}',
			'post_type' => 'product',
		),
		home_url( '/' )
	);
	$data = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'        => 'OnlineStore',
				'@id'          => home_url( '/#organization' ),
				'name'         => get_bloginfo( 'name' ),
				'url'          => home_url( '/' ),
				'logo'         => get_template_directory_uri() . '/assets/img/logo.svg',
				'description'  => cairnwild_opt( 'meta_desc' ),
				'email'        => cairnwild_opt( 'support_email' ),
				'telephone'    => cairnwild_opt( 'support_phone' ),
				'slogan'       => __( 'Gear that earns its place in your pack.', 'cairnwild' ),
				'knowsAbout'   => array( 'Backpacking tents', 'Hiking backpacks', 'Sleeping bags', 'Camp stoves', 'Outdoor gear rental' ),
			),
			array(
				'@type'           => 'WebSite',
				'@id'             => home_url( '/#website' ),
				'url'             => home_url( '/' ),
				'name'            => get_bloginfo( 'name' ),
				'publisher'       => array( '@id' => home_url( '/#organization' ) ),
				'potentialAction' => array(
					'@type'       => 'SearchAction',
					'target'      => array(
						'@type'       => 'EntryPoint',
						'urlTemplate' => str_replace( '%7Bsearch_term_string%7D', '{search_term_string}', $search_target ),
					),
					'query-input' => 'required name=search_term_string',
				),
			),
		),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . '</script>' . "\n";
}
add_action( 'wp_head', 'cairnwild_site_schema', 20 );

/**
 * Homepage FAQ content (rendered visibly and as FAQPage schema).
 *
 * @return array question => answer
 */
function cairnwild_faqs() {
	return apply_filters(
		'cairnwild_faqs',
		array(
			__( 'How do you choose which gear to sell?', 'cairnwild' )                => __( 'Every product spends at least 30 trail nights with our guides before it is listed. If it fails, leaks, or is not worth its weight, it does not make the shelf, which is why our catalogue is deliberately small.', 'cairnwild' ),
			__( 'What tent size do I need for backpacking?', 'cairnwild' )           => __( 'Most solo hikers choose a 1P or roomy 2P tent; couples usually prefer a 2P under 1.5 kg or a 3P for extra space. Use our side-by-side comparison to weigh floor area against trail weight and packed size.', 'cairnwild' ),
			__( 'Can I rent gear before I buy it?', 'cairnwild' )                     => __( 'Yes. Rent tents, packs or a complete overnight kit by the day. If you buy the same item within 30 days, we credit your rental fee against the purchase.', 'cairnwild' ),
			__( 'What is your return policy?', 'cairnwild' )                          => __( 'You get 60 days to try your gear, even outdoors. If it does not work for you, send it back for a refund or exchange. Damaged gear can go through our repair program instead.', 'cairnwild' ),
			__( 'How fast is shipping and how do I track my order?', 'cairnwild' )    => __( 'Orders placed before 2 pm ship the same business day. Shipping is free over $75. Track any order with your order number and email on our Track Order page or in your account.', 'cairnwild' ),
		)
	);
}

/**
 * FAQPage schema on the homepage.
 */
function cairnwild_faq_schema() {
	if ( ! is_front_page() ) {
		return;
	}
	$items = array();
	foreach ( cairnwild_faqs() as $q => $a ) {
		$items[] = array(
			'@type'          => 'Question',
			'name'           => $q,
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $a,
			),
		);
	}
	$data = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => $items,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . '</script>' . "\n";
}
add_action( 'wp_head', 'cairnwild_faq_schema', 21 );

/**
 * Don't index filtered/sorted shop permutations (thin duplicate content).
 *
 * @param array $robots Robots directives.
 * @return array
 */
function cairnwild_robots( $robots ) {
	$filters = array( 'min_price', 'max_price', 'rating_filter', 'availability', 'orderby' );
	foreach ( $filters as $f ) {
		if ( isset( $_GET[ $f ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$robots['noindex'] = true;
			$robots['follow']  = true;
			break;
		}
	}
	return $robots;
}
add_filter( 'wp_robots', 'cairnwild_robots' );
