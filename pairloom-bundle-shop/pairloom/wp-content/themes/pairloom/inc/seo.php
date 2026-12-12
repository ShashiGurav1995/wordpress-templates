<?php
/**
 * SEO basics: titles, meta descriptions, Open Graph / Twitter cards, robots for utility pages,
 * and JSON-LD (Organization, WebSite search, Article, BreadcrumbList for pages, FAQPage).
 * WooCommerce adds Product and breadcrumb data for shop pages itself.
 * Everything here switches off when Yoast SEO, Rank Math, SEOPress or AIOSEO is active.
 *
 * @package Pairloom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is a dedicated SEO plugin active?
 *
 * @return bool
 */
function pairloom_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

/**
 * Titles.
 */
add_filter(
	'document_title_parts',
	function ( $parts ) {
		if ( pairloom_seo_plugin_active() ) {
			return $parts;
		}
		$site = get_bloginfo( 'name' );
		if ( is_front_page() ) {
			$parts = array(
				'title' => $site,
				'site'  => __( 'Personalised digital-physical gift bundles', 'pairloom' ),
			);
		} elseif ( function_exists( 'is_shop' ) && is_shop() && ! is_search() ) {
			$parts['title'] = __( 'Shop personalised digital-physical gift bundles', 'pairloom' );
		} elseif ( is_tax( 'pl_occasion' ) ) {
			/* translators: %s: occasion */
			$parts['title'] = sprintf( __( 'Personalised %s gifts with a digital half', 'pairloom' ), single_term_title( '', false ) );
		} elseif ( is_tax( 'pl_recipient' ) ) {
			/* translators: %s: recipient group */
			$parts['title'] = sprintf( __( 'Personalised gifts for %s', 'pairloom' ), strtolower( single_term_title( '', false ) ) );
		} elseif ( is_tax( 'pl_format' ) ) {
			/* translators: %s: format */
			$parts['title'] = sprintf( __( 'Personalised gifts with a %s digital half', 'pairloom' ), strtolower( single_term_title( '', false ) ) );
		} elseif ( is_tax( 'product_cat' ) ) {
			/* translators: %s: category */
			$parts['title'] = sprintf( __( 'Personalised %s: digital-physical bundles', 'pairloom' ), strtolower( single_term_title( '', false ) ) );
		}
		return $parts;
	}
);

add_filter(
	'document_title_separator',
	function () {
		return '·';
	}
);

/**
 * Meta description for the current view.
 *
 * @return string
 */
function pairloom_meta_description() {
	$desc = '';
	if ( is_front_page() ) {
		$front = get_option( 'page_on_front' );
		$desc  = $front ? get_post_field( 'post_excerpt', $front ) : '';
		if ( ! $desc ) {
			$desc = wp_strip_all_tags( pairloom_mod( 'hero_text' ) );
		}
	} elseif ( function_exists( 'is_product' ) && is_product() ) {
		$product = wc_get_product( get_queried_object_id() );
		$desc    = $product ? $product->get_short_description() : '';
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		$desc = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 30, '…' );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$desc = term_description();
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$desc = pairloom_mod( 'shop_intro' );
	} elseif ( is_home() ) {
		$page = get_option( 'page_for_posts' );
		$desc = $page ? get_post_field( 'post_excerpt', $page ) : get_bloginfo( 'description' );
	}
	$desc = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $desc ) ) );
	if ( mb_strlen( $desc ) > 160 ) {
		$desc = rtrim( mb_substr( $desc, 0, 157 ), " ,.;:" ) . '…';
	}
	return $desc ? $desc : get_bloginfo( 'description' );
}

/**
 * Social image for the current view.
 *
 * @return string
 */
function pairloom_social_image() {
	if ( is_singular() && has_post_thumbnail() ) {
		$img = wp_get_attachment_image_url( get_post_thumbnail_id(), 'large' );
		if ( $img ) {
			return $img;
		}
	}
	if ( is_tax() || is_category() ) {
		$thumb = get_term_meta( get_queried_object_id(), 'thumbnail_id', true );
		if ( $thumb ) {
			$img = wp_get_attachment_image_url( $thumb, 'large' );
			if ( $img ) {
				return $img;
			}
		}
	}
	return pairloom_img( 'og.jpg' );
}

/**
 * Meta tags.
 */
add_action(
	'wp_head',
	function () {
		if ( pairloom_seo_plugin_active() ) {
			return;
		}
		$desc  = pairloom_meta_description();
		$title = wp_get_document_title();
		$url   = is_singular() ? get_permalink() : ( is_tax() || is_category() ? get_term_link( get_queried_object() ) : home_url( add_query_arg( array(), $GLOBALS['wp']->request ? '/' . $GLOBALS['wp']->request . '/' : '/' ) ) );
		if ( is_wp_error( $url ) ) {
			$url = home_url( '/' );
		}
		$type = 'website';
		if ( function_exists( 'is_product' ) && is_product() ) {
			$type = 'product';
		} elseif ( is_singular( 'post' ) ) {
			$type = 'article';
		}
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
		echo '<meta property="og:type" content="' . esc_attr( $type ) . '">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
		echo '<meta property="og:image" content="' . esc_url( pairloom_social_image() ) . '">' . "\n";
		echo '<meta property="og:locale" content="' . esc_attr( str_replace( '-', '_', get_bloginfo( 'language' ) ) ) . '">' . "\n";
		if ( 'product' === $type ) {
			$product = wc_get_product( get_queried_object_id() );
			if ( $product ) {
				echo '<meta property="product:price:amount" content="' . esc_attr( wc_format_decimal( $product->get_price(), wc_get_price_decimals() ) ) . '">' . "\n";
				echo '<meta property="product:price:currency" content="' . esc_attr( get_woocommerce_currency() ) . '">' . "\n";
				echo '<meta property="product:availability" content="' . esc_attr( $product->is_in_stock() ? 'in stock' : 'out of stock' ) . '">' . "\n";
			}
		}
		if ( 'article' === $type ) {
			echo '<meta property="article:published_time" content="' . esc_attr( get_the_date( 'c' ) ) . '">' . "\n";
		}
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
		echo '<meta name="twitter:description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta name="twitter:image" content="' . esc_url( pairloom_social_image() ) . '">' . "\n";

		// Canonical for archives (WordPress already prints it for single views).
		if ( ( is_tax() || is_category() || is_home() || ( function_exists( 'is_shop' ) && is_shop() ) ) && ! is_search() ) {
			$paged = max( 1, (int) get_query_var( 'paged' ) );
			$base  = is_home() ? get_permalink( get_option( 'page_for_posts' ) ) : ( function_exists( 'is_shop' ) && is_shop() ? wc_get_page_permalink( 'shop' ) : get_term_link( get_queried_object() ) );
			if ( $base && ! is_wp_error( $base ) ) {
				echo '<link rel="canonical" href="' . esc_url( $paged > 1 ? trailingslashit( $base ) . 'page/' . $paged . '/' : $base ) . '">' . "\n";
			}
		}
	},
	3
);

/**
 * Robots: keep utility pages out of search.
 */
add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( pairloom_seo_plugin_active() ) {
			return $robots;
		}
		$noindex = is_search() || is_404();
		if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
			$noindex = true;
		}
		if ( function_exists( 'pairloom_page_url' ) && is_page() ) {
			$status = (int) get_option( 'pairloom_page_order_status' );
			if ( $status && is_page( $status ) ) {
				$noindex = true;
			}
		}
		if ( $noindex ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		return $robots;
	}
);

/**
 * Print a JSON-LD block.
 *
 * @param array $data Data.
 */
function pairloom_jsonld( $data ) {
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}

add_action(
	'wp_head',
	function () {
		if ( pairloom_seo_plugin_active() ) {
			return;
		}
		$org = array(
			'@type' => 'Organization',
			'@id'   => home_url( '/#organization' ),
			'name'  => get_bloginfo( 'name' ),
			'url'   => home_url( '/' ),
			'logo'  => pairloom_img( 'logo-email.png' ),
		);
		$same = array_values( array_filter( array( pairloom_mod( 'instagram' ), pairloom_mod( 'pinterest' ), pairloom_mod( 'tiktok' ) ) ) );
		if ( $same ) {
			$org['sameAs'] = $same;
		}
		if ( pairloom_mod( 'email' ) ) {
			$org['contactPoint'] = array(
				'@type'       => 'ContactPoint',
				'contactType' => 'customer service',
				'email'       => pairloom_mod( 'email' ),
			);
		}
		if ( is_front_page() ) {
			pairloom_jsonld(
				array(
					'@context' => 'https://schema.org',
					'@graph'   => array(
						$org,
						array(
							'@type'           => 'WebSite',
							'@id'             => home_url( '/#website' ),
							'url'             => home_url( '/' ),
							'name'            => get_bloginfo( 'name' ),
							'description'     => get_bloginfo( 'description' ),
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
					),
				)
			);
		} elseif ( is_singular( 'post' ) ) {
			pairloom_jsonld(
				array(
					'@context'      => 'https://schema.org',
					'@type'         => 'Article',
					'headline'      => get_the_title(),
					'datePublished' => get_the_date( 'c' ),
					'dateModified'  => get_the_modified_date( 'c' ),
					'image'         => pairloom_social_image(),
					'author'        => array(
						'@type' => 'Organization',
						'name'  => get_bloginfo( 'name' ),
					),
					'publisher'     => $org,
					'mainEntityOfPage' => get_permalink(),
				)
			);
		}
		if ( is_page() && ! is_front_page() && ! ( function_exists( 'is_woocommerce' ) && ( is_cart() || is_checkout() || is_account_page() ) ) ) {
			pairloom_jsonld(
				array(
					'@context'        => 'https://schema.org',
					'@type'           => 'BreadcrumbList',
					'itemListElement' => array(
						array(
							'@type'    => 'ListItem',
							'position' => 1,
							'name'     => __( 'Home', 'pairloom' ),
							'item'     => home_url( '/' ),
						),
						array(
							'@type'    => 'ListItem',
							'position' => 2,
							'name'     => wp_strip_all_tags( get_the_title() ),
							'item'     => get_permalink(),
						),
					),
				)
			);
		}
	},
	4
);

/**
 * FAQPage for FAQs printed on the page (collected while rendering, output in the footer).
 */
add_action(
	'wp_footer',
	function () {
		if ( pairloom_seo_plugin_active() || empty( $GLOBALS['pairloom_faq_seen'] ) ) {
			return;
		}
		$seen  = array();
		$items = array();
		foreach ( $GLOBALS['pairloom_faq_seen'] as $faq ) {
			if ( isset( $seen[ $faq[0] ] ) ) {
				continue;
			}
			$seen[ $faq[0] ] = true;
			$items[]         = array(
				'@type'          => 'Question',
				'name'           => $faq[0],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $faq[1],
				),
			);
		}
		pairloom_jsonld(
			array(
				'@context'   => 'https://schema.org',
				'@type'      => 'FAQPage',
				'mainEntity' => $items,
			)
		);
	},
	20
);
