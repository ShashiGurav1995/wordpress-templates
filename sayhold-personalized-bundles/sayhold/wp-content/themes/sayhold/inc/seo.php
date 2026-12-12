<?php
/**
 * SEO: titles, meta descriptions, canonical, Open Graph, JSON-LD and robots rules.
 * Steps aside when an SEO plugin is active.
 *
 * @package Sayhold
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether a dedicated SEO plugin handles this.
 *
 * @return bool
 */
function sayhold_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || class_exists( 'The_SEO_Framework\Load' );
}

/**
 * Key of the Sayhold page being viewed, if any.
 *
 * @return string
 */
function sayhold_current_page_key() {
	if ( ! is_page() ) {
		return '';
	}
	$pages = (array) get_option( 'sayhold_pages', array() );
	$key   = array_search( get_queried_object_id(), array_map( 'intval', $pages ), true );
	return false === $key ? '' : (string) $key;
}

/**
 * Whether any catalogue filter or sort is applied.
 *
 * @return bool
 */
function sayhold_is_filtered() {
	foreach ( array( 'f_cat', 'f_occasion', 'f_format', 'f_fast', 'min_price', 'max_price', 'rating_filter', 'orderby' ) as $k ) {
		if ( isset( $_GET[ $k ] ) && '' !== $_GET[ $k ] ) { // phpcs:ignore WordPress.Security.NonceVerification
			return true;
		}
	}
	return false;
}

/**
 * Meta description for the current view.
 *
 * @return string
 */
function sayhold_meta_description() {
	$d = '';
	if ( is_front_page() ) {
		$d = __( 'Personalised gifts with a video message, voice note or playlist inside. Engraved walnut, ceramics and linen albums made by small US studios, with a tap tag that plays your message. Free proof, hosted for life.', 'sayhold' );
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$d = get_post_meta( wc_get_page_id( 'shop' ), '_sh_meta_desc', true );
	} elseif ( is_singular( 'product' ) ) {
		$p = wc_get_product( get_queried_object_id() );
		if ( $p ) {
			$d = $p->get_short_description();
		}
	} elseif ( is_singular() ) {
		$d = get_post_meta( get_queried_object_id(), '_sh_meta_desc', true );
		if ( ! $d ) {
			$post = get_post( get_queried_object_id() );
			$d    = $post->post_excerpt ? $post->post_excerpt : $post->post_content;
		}
	} elseif ( is_home() ) {
		$blog = (int) get_option( 'page_for_posts' );
		$d    = $blog ? get_post_meta( $blog, '_sh_meta_desc', true ) : '';
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$t = get_queried_object();
		$d = $t ? $t->description : '';
	}
	$d = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( strip_shortcodes( (string) $d ) ) ) );
	if ( strlen( $d ) > 160 ) {
		$d = rtrim( mb_substr( $d, 0, 157 ), " ,.;:" ) . '…';
	}
	return $d;
}

/**
 * Canonical URL for non-singular views (WordPress prints singular ones).
 *
 * @return string
 */
function sayhold_canonical() {
	if ( is_singular() ) {
		return wp_get_canonical_url();
	}
	$paged = max( 1, (int) get_query_var( 'paged' ) );
	$url   = '';
	if ( is_front_page() ) {
		$url = home_url( '/' );
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$url = wc_get_page_permalink( 'shop' );
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$url = get_term_link( get_queried_object() );
	} elseif ( is_home() ) {
		$blog = (int) get_option( 'page_for_posts' );
		$url  = $blog ? get_permalink( $blog ) : home_url( '/' );
	}
	if ( ! $url || is_wp_error( $url ) ) {
		return '';
	}
	return $paged > 1 ? trailingslashit( $url ) . 'page/' . $paged . '/' : $url;
}

if ( ! sayhold_seo_plugin_active() ) {

	/**
	 * Use the term's SEO title on occasion, format and category pages.
	 */
	add_filter(
		'document_title_parts',
		function ( $parts ) {
			if ( ( is_tax() || is_category() ) && function_exists( 'sayhold_term_title' ) ) {
				$t = get_queried_object();
				if ( $t instanceof WP_Term ) {
					$parts['title'] = sayhold_term_title( $t );
				}
			} elseif ( is_front_page() ) {
				$parts['title']   = get_bloginfo( 'name' );
				$parts['tagline'] = __( 'Personalised gifts with a video message inside', 'sayhold' );
			} elseif ( function_exists( 'is_shop' ) && is_shop() && ! is_search() ) {
				$parts['title'] = __( 'Personalised gifts with a message inside', 'sayhold' );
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
	 * Keep private, thin and duplicate views out of the index.
	 */
	add_filter(
		'wp_robots',
		function ( $robots ) {
			$noindex = is_search() || is_404() || is_attachment();
			if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
				$noindex = true;
			}
			if ( in_array( sayhold_current_page_key(), array( 'order-status', 'proof' ), true ) ) {
				$noindex = true;
			}
			if ( ( function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() ) ) && sayhold_is_filtered() ) {
				$noindex = true;
			}
			if ( $noindex ) {
				$robots['noindex'] = true;
				$robots['follow']  = true;
				unset( $robots['max-image-preview'] );
			} else {
				$robots['max-image-preview'] = 'large';
			}
			return $robots;
		}
	);

	add_action(
		'wp_head',
		function () {
			if ( get_query_var( 'sh_say_code' ) ) {
				return; // Say pages are private and noindex.
			}
			$desc  = sayhold_meta_description();
			$canon = sayhold_canonical();
			if ( $desc ) {
				echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
			}
			if ( $canon && ! is_singular() ) {
				echo '<link rel="canonical" href="' . esc_url( $canon ) . '">' . "\n";
			}

			// Open Graph and Twitter.
			$title = wp_get_document_title();
			$image = get_template_directory_uri() . '/assets/img/og.jpg';
			$type  = 'website';
			if ( is_singular() && has_post_thumbnail( get_queried_object_id() ) ) {
				$image = get_the_post_thumbnail_url( get_queried_object_id(), 'large' );
			} elseif ( ( is_tax() || is_category() ) && function_exists( 'sayhold_term_image_id' ) ) {
				$img = sayhold_term_image_id( get_queried_object() );
				if ( $img ) {
					$image = wp_get_attachment_image_url( $img, 'large' );
				}
			}
			if ( is_singular( 'post' ) ) {
				$type = 'article';
			} elseif ( is_singular( 'product' ) ) {
				$type = 'product';
			}
			$og = array(
				'og:site_name'   => get_bloginfo( 'name' ),
				'og:type'        => $type,
				'og:title'       => $title,
				'og:description' => $desc,
				'og:url'         => $canon ? $canon : home_url( add_query_arg( array() ) ),
				'og:image'       => $image,
				'og:locale'      => str_replace( '-', '_', get_bloginfo( 'language' ) ),
			);
			if ( is_singular( 'product' ) ) {
				$p = wc_get_product( get_queried_object_id() );
				if ( $p ) {
					$og['product:price:amount']   = wc_format_decimal( $p->get_price(), 2 );
					$og['product:price:currency'] = get_woocommerce_currency();
				}
			}
			foreach ( $og as $k => $v ) {
				if ( '' !== (string) $v ) {
					echo '<meta property="' . esc_attr( $k ) . '" content="' . esc_attr( $v ) . '">' . "\n";
				}
			}
			echo '<meta name="twitter:card" content="summary_large_image">' . "\n";

			// Structured data.
			foreach ( sayhold_schema() as $graph ) {
				echo '<script type="application/ld+json">' . wp_json_encode( $graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
			}
		},
		3
	);
}

/**
 * JSON-LD for the current view.
 *
 * @return array[]
 */
function sayhold_schema() {
	$out  = array();
	$home = home_url( '/' );
	$org  = array(
		'@type' => 'Organization',
		'@id'   => $home . '#org',
		'name'  => get_bloginfo( 'name' ),
		'url'   => $home,
		'logo'  => get_template_directory_uri() . '/assets/img/logo-email.png',
		'email' => sayhold_mod( 'contact_email' ),
		'address' => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => get_option( 'woocommerce_store_address', '' ),
			'addressLocality' => get_option( 'woocommerce_store_city', '' ),
			'postalCode'      => get_option( 'woocommerce_store_postcode', '' ),
			'addressCountry'  => 'US',
		),
	);
	$same = array_filter( array( sayhold_mod( 'instagram' ), sayhold_mod( 'pinterest' ) ) );
	if ( $same ) {
		$org['sameAs'] = array_values( $same );
	}

	if ( is_front_page() ) {
		$site = array(
			'@type'     => 'WebSite',
			'@id'       => $home . '#site',
			'url'       => $home,
			'name'      => get_bloginfo( 'name' ),
			'publisher' => array( '@id' => $home . '#org' ),
		);
		if ( class_exists( 'WooCommerce' ) ) {
			$site['potentialAction'] = array(
				'@type'       => 'SearchAction',
				'target'      => add_query_arg( array( 's' => '{search_term_string}', 'post_type' => 'product' ), $home ),
				'query-input' => 'required name=search_term_string',
			);
		}
		$out[] = array(
			'@context' => 'https://schema.org',
			'@graph'   => array( $org, $site ),
		);
	} else {
		$items = array();
		foreach ( sayhold_breadcrumb_trail() as $i => $c ) {
			$row = array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => wp_strip_all_tags( $c[0] ),
			);
			if ( $c[1] && ! is_wp_error( $c[1] ) ) {
				$row['item'] = $c[1];
			}
			$items[] = $row;
		}
		if ( count( $items ) > 1 ) {
			$out[] = array(
				'@context'        => 'https://schema.org',
				'@type'           => 'BreadcrumbList',
				'itemListElement' => $items,
			);
		}
	}

	$key = sayhold_current_page_key();
	if ( 'pricing' === $key ) {
		$faq = array();
		foreach ( sayhold_pricing_faq() as $q ) {
			$faq[] = array(
				'@type'          => 'Question',
				'name'           => $q[0],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $q[1],
				),
			);
		}
		$out[] = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => $faq,
		);
	}
	if ( 'booking' === $key && function_exists( 'sayhold_session_types' ) ) {
		$offers = array();
		foreach ( sayhold_session_types() as $t ) {
			$offers[] = array(
				'@type'         => 'Offer',
				'name'          => $t[0],
				'price'         => wc_format_decimal( $t[2], 2 ),
				'priceCurrency' => function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : 'USD',
			);
		}
		$out[] = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => __( 'Gift message recording session', 'sayhold' ),
			'serviceType' => __( 'Video and voice message recording for personalised gifts', 'sayhold' ),
			'provider'    => $org,
			'areaServed'  => 'US',
			'offers'      => $offers,
		);
	}
	if ( function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() ) && ! sayhold_is_filtered() ) {
		global $wp_query;
		$list = array();
		$i    = 0;
		foreach ( (array) $wp_query->posts as $p ) {
			$list[] = array(
				'@type'    => 'ListItem',
				'position' => ++$i,
				'url'      => get_permalink( $p ),
				'name'     => get_the_title( $p ),
			);
		}
		if ( $list ) {
			$out[] = array(
				'@context'        => 'https://schema.org',
				'@type'           => 'ItemList',
				'itemListElement' => $list,
			);
		}
	}
	return $out;
}
