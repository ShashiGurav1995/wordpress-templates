<?php
/**
 * Lightweight SEO: meta descriptions, Open Graph, structured data.
 * Steps aside automatically when a dedicated SEO plugin is active.
 *
 * @package Plumbline
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is a dedicated SEO plugin handling meta?
 *
 * @return bool
 */
function plumbline_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || class_exists( 'The_SEO_Framework\Load' );
}

/**
 * Template key for the current page if it uses a Plumbline page template.
 *
 * @return string
 */
function plumbline_current_template_key() {
	if ( ! is_page() ) {
		return '';
	}
	$template = get_page_template_slug();
	if ( $template && preg_match( '#template-([a-z-]+)\.php$#', $template, $m ) ) {
		return $m[1];
	}
	return '';
}

/**
 * SEO title suffixes for key landing pages.
 *
 * @param array $parts Title parts.
 * @return array
 */
function plumbline_document_title_parts( $parts ) {
	if ( plumbline_seo_plugin_active() ) {
		return $parts;
	}
	if ( is_front_page() ) {
		$parts['tagline'] = __( 'Home Office Ergonomics Shop', 'plumbline' );
	}
	if ( function_exists( 'is_product_category' ) && is_product_category() ) {
		/* translators: %s: category */
		$parts['title'] = sprintf( __( '%s for Your Home Office — Compare & Shop', 'plumbline' ), single_term_title( '', false ) );
	}
	if ( is_tax( 'body_focus' ) ) {
		/* translators: %s: body area */
		$parts['title'] = sprintf( __( 'Ergonomic Products for %s Comfort', 'plumbline' ), single_term_title( '', false ) );
	}
	return $parts;
}
add_filter( 'document_title_parts', 'plumbline_document_title_parts' );

/**
 * Build the meta description for the current request.
 *
 * @return string
 */
function plumbline_meta_description() {
	$desc = '';
	$tpl  = plumbline_current_template_key();
	$tpl_defaults = array(
		'booking'     => __( 'Book a free 20-minute video ergonomic fit session. Our setup team checks your desk, chair and screen heights and recommends only what you need.', 'plumbline' ),
		'pricing'     => __( 'Transparent pricing for ergonomic home office kits, standing desks and chairs — plus free fit sessions, free returns and what every order includes.', 'plumbline' ),
		'reviews'     => __( 'Read verified customer reviews of Plumbline ergonomic chairs, standing desks, monitor arms and keyboards — filter by rating and product.', 'plumbline' ),
		'compare'     => __( 'Compare ergonomic chairs, standing desks and monitor arms side by side: height ranges, weight capacity, adjustments, warranty and price.', 'plumbline' ),
		'track-order' => __( 'Track your Plumbline order status with your order number and email address.', 'plumbline' ),
	);

	if ( is_front_page() ) {
		$desc = plumbline_opt( 'seo_home_description' );
	} elseif ( $tpl && isset( $tpl_defaults[ $tpl ] ) && ! has_excerpt() ) {
		$desc = $tpl_defaults[ $tpl ];
	} elseif ( function_exists( 'is_product' ) && is_product() ) {
		$product = wc_get_product( get_queried_object_id() );
		if ( $product ) {
			$desc = $product->get_short_description() ? $product->get_short_description() : $product->get_description();
		}
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$term = get_queried_object();
		$desc = term_description();
		if ( ! $desc && $term ) {
			/* translators: %s: term name */
			$desc = sprintf( __( 'Shop %s for a healthier home office. Compare specs and fit ranges, read verified reviews, and get free shipping on orders over the threshold.', 'plumbline' ), $term->name );
		}
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$desc = __( 'Shop a focused range of ergonomic chairs, standing desks, monitor arms, keyboards and accessories. Filter by body focus, price and rating.', 'plumbline' );
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		$desc = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( strip_shortcodes( $post->post_content ), 30, '…' );
	} elseif ( is_home() ) {
		$desc = __( 'Practical guides to setting up an ergonomic home office: desk heights, monitor position, chair fit and healthy work habits.', 'plumbline' );
	}

	$desc = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $desc ) ) );
	if ( function_exists( 'mb_strlen' ) && mb_strlen( $desc ) > 158 ) {
		$desc = rtrim( mb_substr( $desc, 0, 155 ) ) . '…';
	}
	return $desc;
}

/**
 * Output description + Open Graph + Twitter tags.
 */
function plumbline_meta_tags() {
	if ( plumbline_seo_plugin_active() || is_404() ) {
		return;
	}
	$desc  = plumbline_meta_description();
	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink() : ( is_front_page() ? home_url( '/' ) : '' );
	if ( ! $url && ( is_tax() || is_category() || is_tag() ) ) {
		$link = get_term_link( get_queried_object() );
		$url  = is_wp_error( $link ) ? '' : $link;
	}
	if ( ! $url && function_exists( 'is_shop' ) && is_shop() ) {
		$url = plumbline_shop_url();
	}

	$image = '';
	if ( is_singular() && has_post_thumbnail() ) {
		$image = get_the_post_thumbnail_url( null, 'large' );
	} elseif ( has_site_icon() ) {
		$image = get_site_icon_url( 512 );
	}

	$type = 'website';
	if ( function_exists( 'is_product' ) && is_product() ) {
		$type = 'product';
	} elseif ( is_singular( 'post' ) ) {
		$type = 'article';
	}

	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	// phpcs:ignore WordPress.Security.NonceVerification
	$filtered = ! is_singular() && array_intersect( array_keys( $_GET ), array( 'focus', 'min_price', 'max_price', 'rating_filter', 'in_stock', 'orderby', 'product_cat' ) );
	if ( $filtered || is_search() || ( function_exists( 'is_checkout' ) && ( is_checkout() || is_cart() || is_account_page() ) ) || plumbline_current_template_key() === 'track-order' ) {
		echo '<meta name="robots" content="noindex, follow">' . "\n";
	}
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $type ) . '">' . "\n";
	if ( $url ) {
		echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	}
	if ( $desc ) {
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
	}
	echo '<meta name="twitter:card" content="' . ( $image ? 'summary_large_image' : 'summary' ) . '">' . "\n";

	// Canonical for archives (WordPress core handles singular).
	if ( ! is_singular() && $url && ! is_paged() && empty( $_GET ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'plumbline_meta_tags', 3 );

/**
 * JSON-LD helper.
 *
 * @param array $data Schema.
 */
function plumbline_print_schema( $data ) {
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}

/**
 * Structured data: Organization/OnlineStore, WebSite search, FAQPage, Service, Breadcrumbs.
 * Product, Offer, AggregateRating and product breadcrumbs are already emitted by WooCommerce.
 */
function plumbline_schema() {
	if ( plumbline_seo_plugin_active() ) {
		return;
	}
	$home = home_url( '/' );

	if ( is_front_page() ) {
		$logo = has_custom_logo() ? wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' ) : PLUMBLINE_URI . '/assets/img/logo.svg';
		plumbline_print_schema(
			array(
				'@context' => 'https://schema.org',
				'@graph'   => array(
					array(
						'@type'        => 'OnlineStore',
						'@id'          => $home . '#organization',
						'name'         => get_bloginfo( 'name' ),
						'url'          => $home,
						'logo'         => $logo,
						'description'  => plumbline_opt( 'seo_home_description' ),
						'email'        => plumbline_opt( 'support_email' ),
						'telephone'    => plumbline_opt( 'support_phone' ),
						'contactPoint' => array(
							'@type'       => 'ContactPoint',
							'contactType' => 'customer service',
							'email'       => plumbline_opt( 'support_email' ),
							'telephone'   => plumbline_opt( 'support_phone' ),
						),
					),
					array(
						'@type'           => 'WebSite',
						'@id'             => $home . '#website',
						'url'             => $home,
						'name'            => get_bloginfo( 'name' ),
						'publisher'       => array( '@id' => $home . '#organization' ),
						'potentialAction' => array(
							'@type'       => 'SearchAction',
							'target'      => array(
								'@type'       => 'EntryPoint',
								'urlTemplate' => add_query_arg( 'post_type', 'product', $home ) . '&s={search_term_string}',
							),
							'query-input' => 'required name=search_term_string',
						),
					),
				),
			)
		);
		plumbline_faq_schema( 'home' );
	}

	$tpl = plumbline_current_template_key();
	if ( 'pricing' === $tpl ) {
		plumbline_faq_schema( 'pricing' );
	}
	if ( 'booking' === $tpl ) {
		plumbline_print_schema(
			array(
				'@context'    => 'https://schema.org',
				'@type'       => 'Service',
				'name'        => __( 'Ergonomic home office fit session', 'plumbline' ),
				'serviceType' => __( 'Ergonomic workstation assessment', 'plumbline' ),
				'provider'    => array(
					'@type' => 'Organization',
					'name'  => get_bloginfo( 'name' ),
					'url'   => $home,
				),
				'areaServed'  => __( 'Online', 'plumbline' ),
				'url'         => get_permalink(),
				'offers'      => array(
					array(
						'@type'         => 'Offer',
						'name'          => __( '20-minute video fit session', 'plumbline' ),
						'price'         => '0',
						'priceCurrency' => function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : 'USD',
					),
					array(
						'@type'         => 'Offer',
						'name'          => __( '45-minute in-depth setup review', 'plumbline' ),
						'price'         => (string) plumbline_opt( 'consult_price' ),
						'priceCurrency' => function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : 'USD',
					),
				),
			)
		);
	}

	// Breadcrumbs for regular pages and posts (Woo handles shop pages).
	if ( ( is_page() && ! is_front_page() && ! ( function_exists( 'is_woocommerce' ) && ( is_cart() || is_checkout() || is_account_page() ) ) ) || is_singular( 'post' ) ) {
		$items   = array();
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => 1,
			'name'     => __( 'Home', 'plumbline' ),
			'item'     => $home,
		);
		$pos = 2;
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor ) {
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $pos++,
				'name'     => get_the_title( $ancestor ),
				'item'     => get_permalink( $ancestor ),
			);
		}
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => $pos,
			'name'     => get_the_title(),
			'item'     => get_permalink(),
		);
		plumbline_print_schema(
			array(
				'@context'        => 'https://schema.org',
				'@type'           => 'BreadcrumbList',
				'itemListElement' => $items,
			)
		);
	}
}
add_action( 'wp_head', 'plumbline_schema', 20 );

/**
 * FAQPage schema matching visible FAQ content.
 *
 * @param string $set Set key.
 */
function plumbline_faq_schema( $set ) {
	$entities = array();
	foreach ( plumbline_faqs( $set ) as $q => $a ) {
		$entities[] = array(
			'@type'          => 'Question',
			'name'           => $q,
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $a,
			),
		);
	}
	if ( $entities ) {
		plumbline_print_schema(
			array(
				'@context'   => 'https://schema.org',
				'@type'      => 'FAQPage',
				'mainEntity' => $entities,
			)
		);
	}
}
