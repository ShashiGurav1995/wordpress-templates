<?php
/**
 * Lightweight SEO for launch: meta descriptions, Open Graph/Twitter tags,
 * Organization + WebSite (sitelinks search) schema and keyword-shaped titles
 * for safety landing pages. Steps aside automatically when a dedicated SEO plugin is active.
 *
 * WooCommerce already outputs Product, Offer, AggregateRating, Review and BreadcrumbList schema.
 *
 * @package LullhavenCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is a dedicated SEO plugin handling meta tags?
 *
 * @return bool
 */
function lhc_seo_plugin_active() {
	$active = defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || class_exists( 'The_SEO_Framework\Load' );
	return (bool) apply_filters( 'lhc_seo_plugin_active', $active );
}

/**
 * Titles for taxonomy landing pages.
 */
add_filter(
	'document_title_parts',
	function ( $parts ) {
		if ( ! is_tax() ) { // Product categories are taxonomies too, so is_tax() covers them.
			return $parts;
		}
		$term = get_queried_object();
		if ( ! $term instanceof WP_Term ) {
			return $parts;
		}
		switch ( $term->taxonomy ) {
			case 'lh_standard':
				/* translators: %s: safety standard */
				$parts['title'] = sprintf( __( '%s Certified Baby Products', 'lullhaven-core' ), $term->name );
				break;
			case 'lh_free':
				/* translators: %s: substance */
				$parts['title'] = sprintf( __( 'Baby Products Made Without %s', 'lullhaven-core' ), $term->name );
				break;
			case 'lh_age':
				/* translators: %s: age range */
				$parts['title'] = sprintf( __( 'Baby-Safe Products for %s', 'lullhaven-core' ), $term->name );
				break;
			case 'product_cat':
				/* translators: %s: category */
				$parts['title'] = sprintf( __( 'Non-Toxic %s for Babies', 'lullhaven-core' ), $term->name );
				break;
		}
		return apply_filters( 'lhc_landing_title_parts', $parts, $term );
	}
);

/**
 * Best description for the current view.
 *
 * @return string
 */
function lhc_current_description() {
	$desc = '';
	if ( is_front_page() ) {
		$desc = (string) apply_filters( 'lhc_home_description', get_theme_mod( 'lh_seo_home_description', '' ) );
		if ( '' === $desc ) {
			$desc = get_bloginfo( 'description' );
		}
	} elseif ( function_exists( 'is_product' ) && is_product() ) {
		$product = wc_get_product( get_queried_object_id() );
		if ( $product ) {
			$desc = $product->get_short_description() ? $product->get_short_description() : $product->get_description();
		}
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$desc = get_post_field( 'post_excerpt', wc_get_page_id( 'shop' ) );
		if ( '' === $desc ) {
			$desc = __( 'Shop baby-safe home essentials — nursery, feeding, bath, play and babyproofing — each checked against recognised safety standards.', 'lullhaven-core' );
		}
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		$desc = has_excerpt( $post ) ? $post->post_excerpt : $post->post_content;
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$desc = term_description();
	}
	$desc = wp_strip_all_tags( strip_shortcodes( (string) $desc ) );
	$desc = trim( preg_replace( '/\s+/', ' ', $desc ) );
	return wp_html_excerpt( $desc, 158, '…' );
}

/**
 * Best share image for the current view.
 *
 * @return string
 */
function lhc_current_image() {
	$image = '';
	if ( is_singular() && has_post_thumbnail() ) {
		$image = get_the_post_thumbnail_url( get_queried_object_id(), 'large' );
	} elseif ( is_tax( 'product_cat' ) ) {
		$thumb = get_term_meta( get_queried_object_id(), 'thumbnail_id', true );
		if ( $thumb ) {
			$image = wp_get_attachment_image_url( $thumb, 'large' );
		}
	}
	return (string) apply_filters( 'lhc_default_share_image', $image );
}

add_action(
	'wp_head',
	function () {
		if ( lhc_seo_plugin_active() || is_404() ) {
			return;
		}
		$desc  = lhc_current_description();
		$title = wp_get_document_title();
		$path  = isset( $GLOBALS['wp']->request ) ? (string) $GLOBALS['wp']->request : '';
		$url   = is_singular() ? get_permalink() : home_url( '' !== $path ? user_trailingslashit( '/' . $path ) : '/' );
		$image = lhc_current_image();
		$type  = ( function_exists( 'is_product' ) && is_product() ) ? 'product' : ( is_singular( 'post' ) ? 'article' : 'website' );

		echo "\n<!-- Lullhaven SEO -->\n";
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
		if ( $image ) {
			echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
		}
		echo '<meta name="twitter:card" content="' . ( $image ? 'summary_large_image' : 'summary' ) . '">' . "\n";

		if ( 'product' === $type ) {
			$product = wc_get_product( get_queried_object_id() );
			if ( $product && '' !== $product->get_price() ) {
				echo '<meta property="product:price:amount" content="' . esc_attr( wc_format_decimal( $product->get_price(), wc_get_price_decimals() ) ) . '">' . "\n";
				echo '<meta property="product:price:currency" content="' . esc_attr( get_woocommerce_currency() ) . '">' . "\n";
				echo '<meta property="product:availability" content="' . esc_attr( $product->is_in_stock() ? 'in stock' : 'out of stock' ) . '">' . "\n";
			}
		}

		if ( is_front_page() && apply_filters( 'lhc_output_schema', true ) ) {
			$logo_id = get_theme_mod( 'custom_logo' );
			$logo    = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : apply_filters( 'lhc_schema_logo', '' );
			$graph   = array(
				array_filter(
					array(
						'@type'        => 'Organization',
						'@id'          => home_url( '/#organization' ),
						'name'         => get_bloginfo( 'name' ),
						'url'          => home_url( '/' ),
						'logo'         => $logo,
						'description'  => $desc,
						'contactPoint' => array(
							'@type'       => 'ContactPoint',
							'contactType' => 'customer support',
							'email'       => get_theme_mod( 'lh_support_email', get_option( 'admin_email' ) ),
						),
					)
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
							'urlTemplate' => home_url( '/?s={search_term_string}&post_type=product' ),
						),
						'query-input' => 'required name=search_term_string',
					),
				),
			);
			echo '<script type="application/ld+json">' . wp_json_encode(
				array(
					'@context' => 'https://schema.org',
					'@graph'   => $graph,
				),
				JSON_UNESCAPED_SLASHES
			) . '</script>' . "\n";
		}
		echo "<!-- /Lullhaven SEO -->\n";
	},
	3
);

/**
 * Keep filtered/sorted catalogue variations out of the index (canonical stays on the clean URL).
 */
add_filter(
	'wp_robots',
	function ( $robots ) {
		$params = array( 'f_age', 'f_std', 'f_free', 'f_cat', 'f_instock', 'min_price', 'max_price', 'rating_filter', 'orderby' );
		foreach ( $params as $p ) {
			if ( isset( $_GET[ $p ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$robots['noindex'] = true;
				$robots['follow']  = true;
				break;
			}
		}
		return $robots;
	}
);
