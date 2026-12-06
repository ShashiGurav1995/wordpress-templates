<?php
/**
 * Built-in SEO: meta descriptions, canonical URLs, Open Graph, JSON-LD and
 * breadcrumbs. Switches itself off when a dedicated SEO plugin is active.
 *
 * @package Fettlebox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is a dedicated SEO plugin handling this?
 *
 * @return bool
 */
function fettlebox_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' );
}

/**
 * Are we on a filtered, sorted, searched or model-filtered listing?
 *
 * @return bool
 */
function fettlebox_is_filtered_view() {
	// phpcs:disable WordPress.Security.NonceVerification
	foreach ( array_keys( $_GET ) as $k ) {
		if ( 0 === strpos( (string) $k, 'f_' ) || in_array( $k, array( 'fb_model', 'orderby', 'min_price', 'max_price', 'stars', 'fixed', 'rpage', 'ids', 'group' ), true ) ) {
			return true;
		}
	}
	// phpcs:enable
	return false;
}

/**
 * Meta description for the current view.
 *
 * @return string
 */
function fettlebox_meta_description() {
	$desc = '';
	if ( function_exists( 'fettlebox_core_model_page_context' ) && ( $ctx = fettlebox_core_model_page_context() ) ) { // phpcs:ignore Generic.CodeAnalysis.AssignmentInCondition
		/* translators: 1: title, 2: model */
		$desc = sprintf( __( '%1$s: every replacement part confirmed to fit model %2$s, with install guides, fit guarantee and free repair help.', 'fettlebox' ), $ctx['title'], $ctx['display'] );
	} elseif ( is_front_page() ) {
		$desc = fettlebox_opt( 'home_meta' );
	} elseif ( function_exists( 'is_product' ) && is_product() ) {
		$product = wc_get_product( get_queried_object_id() );
		if ( $product ) {
			$desc = $product->get_short_description() ? $product->get_short_description() : $product->get_description();
			$oem  = get_post_meta( $product->get_id(), '_fb_oem_part', true );
			if ( $oem ) {
				/* translators: %s: part number */
				$desc = sprintf( __( 'Part %s.', 'fettlebox' ), $oem ) . ' ' . $desc;
			}
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$desc = term_description();
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$desc = __( 'Shop DIY appliance repair parts by model number, appliance, brand, part type or symptom. Fit guarantee and free repair help.', 'fettlebox' );
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		$desc = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 30, '' );
	} elseif ( is_home() ) {
		$desc = __( 'Step-by-step repair guides for washers, dryers, dishwashers, fridges, ovens and vacuums.', 'fettlebox' );
	}
	$desc = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $desc ) ) );
	if ( strlen( $desc ) > 160 ) {
		$desc = rtrim( mb_substr( $desc, 0, 157 ), " ,.;:" ) . '…';
	}
	return $desc;
}

/**
 * Canonical URL for the current view.
 *
 * @return string
 */
function fettlebox_canonical() {
	if ( function_exists( 'fettlebox_core_model_page_context' ) && ( $ctx = fettlebox_core_model_page_context() ) ) { // phpcs:ignore Generic.CodeAnalysis.AssignmentInCondition
		return $ctx['url'];
	}
	if ( is_singular() ) {
		return wp_get_canonical_url();
	}
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( function_exists( 'is_shop' ) && is_shop() ) {
		$url = wc_get_page_permalink( 'shop' );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$url = get_term_link( get_queried_object() );
	} elseif ( is_home() ) {
		$url = get_permalink( (int) get_option( 'page_for_posts' ) );
	} else {
		return '';
	}
	if ( is_wp_error( $url ) || ! $url ) {
		return '';
	}
	$paged = (int) get_query_var( 'paged' );
	return $paged > 1 ? get_pagenum_link( $paged, false ) : $url;
}

/**
 * Robots.
 *
 * @param array $robots Directives.
 * @return array
 */
function fettlebox_robots( $robots ) {
	if ( fettlebox_seo_plugin_active() ) {
		return $robots;
	}
	if ( is_search() || fettlebox_is_filtered_view() || is_page_template( 'page-templates/template-track-order.php' ) || ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'fettlebox_robots' );

/**
 * Meta description, canonical and Open Graph.
 */
function fettlebox_head_meta() {
	if ( fettlebox_seo_plugin_active() ) {
		return;
	}
	$desc  = fettlebox_meta_description();
	$canon = fettlebox_canonical();
	$title = wp_get_document_title();
	$image = '';
	if ( is_singular() && has_post_thumbnail() ) {
		$image = get_the_post_thumbnail_url( null, 'large' );
	} elseif ( has_site_icon() ) {
		$image = get_site_icon_url( 512 );
	}
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	if ( $canon && ! is_singular() && ! fettlebox_is_filtered_view() && ! is_search() ) {
		echo '<link rel="canonical" href="' . esc_url( $canon ) . '">' . "\n";
	}
	$type = ( function_exists( 'is_product' ) && is_product() ) ? 'product' : ( is_singular( 'post' ) ? 'article' : 'website' );
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $type ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( $desc ) {
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	if ( $canon ) {
		echo '<meta property="og:url" content="' . esc_url( $canon ) . '">' . "\n";
	}
	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
	}
	echo '<meta name="twitter:card" content="' . ( $image ? 'summary_large_image' : 'summary' ) . '">' . "\n";
}
add_action( 'wp_head', 'fettlebox_head_meta', 3 );

/**
 * Print a JSON-LD block.
 *
 * @param array $data Schema.
 */
function fettlebox_print_schema( $data ) {
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}

/**
 * Site-wide schema: OnlineStore + WebSite with a SearchAction (home only), and
 * a CollectionPage for /parts-for/{model}/ pages.
 */
function fettlebox_site_schema() {
	if ( fettlebox_seo_plugin_active() ) {
		return;
	}
	if ( is_front_page() ) {
		$store = array(
			'@context' => 'https://schema.org',
			'@type'    => 'OnlineStore',
			'@id'      => home_url( '/#store' ),
			'name'     => get_bloginfo( 'name' ),
			'url'      => home_url( '/' ),
			'description' => fettlebox_opt( 'home_meta' ),
		);
		if ( has_site_icon() ) {
			$store['logo'] = get_site_icon_url( 512 );
		}
		$email = fettlebox_opt( 'email' );
		$phone = fettlebox_opt( 'phone' );
		if ( $email || $phone ) {
			$store['contactPoint'] = array_filter(
				array(
					'@type'       => 'ContactPoint',
					'contactType' => 'customer support',
					'email'       => $email,
					'telephone'   => $phone,
				)
			);
		}
		$same = array_values( array_filter( array( fettlebox_opt( 'instagram' ), fettlebox_opt( 'youtube' ), fettlebox_opt( 'facebook' ) ) ) );
		if ( $same ) {
			$store['sameAs'] = $same;
		}
		fettlebox_print_schema( $store );
		fettlebox_print_schema(
			array(
				'@context'        => 'https://schema.org',
				'@type'           => 'WebSite',
				'name'            => get_bloginfo( 'name' ),
				'url'             => home_url( '/' ),
				'potentialAction' => array(
					'@type'       => 'SearchAction',
					'target'      => array(
						'@type'       => 'EntryPoint',
						'urlTemplate' => add_query_arg( array( 'post_type' => 'product' ), home_url( '/' ) ) . '&s={search_term_string}',
					),
					'query-input' => 'required name=search_term_string',
				),
			)
		);
	}

	if ( function_exists( 'fettlebox_core_model_page_context' ) ) {
		$ctx = fettlebox_core_model_page_context();
		if ( $ctx && $ctx['known'] ) {
			global $wp_query;
			$items = array();
			foreach ( $wp_query->posts as $i => $p ) {
				$items[] = array(
					'@type'    => 'ListItem',
					'position' => $i + 1,
					'url'      => get_permalink( $p ),
					'name'     => get_the_title( $p ),
				);
			}
			fettlebox_print_schema(
				array(
					'@context'   => 'https://schema.org',
					'@type'      => 'CollectionPage',
					'name'       => $ctx['title'],
					'url'        => $ctx['url'],
					'mainEntity' => array(
						'@type'           => 'ItemList',
						'numberOfItems'   => count( $items ),
						'itemListElement' => $items,
					),
				)
			);
			fettlebox_print_schema(
				fettlebox_breadcrumb_schema(
					array(
						array( __( 'Home', 'fettlebox' ), home_url( '/' ) ),
						array( __( 'Model lookup', 'fettlebox' ), fettlebox_page_url( 'lookup' ) ),
						array( $ctx['display'], $ctx['url'] ),
					)
				)
			);
		}
	}
}
add_action( 'wp_head', 'fettlebox_site_schema', 20 );

/**
 * FAQPage schema from [question, answer] pairs.
 *
 * @param array $faqs Pairs.
 */
function fettlebox_faq_schema( $faqs ) {
	if ( fettlebox_seo_plugin_active() || ! $faqs ) {
		return;
	}
	$entities = array();
	foreach ( $faqs as $f ) {
		$entities[] = array(
			'@type'          => 'Question',
			'name'           => wp_strip_all_tags( $f[0] ),
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => wp_strip_all_tags( $f[1] ),
			),
		);
	}
	fettlebox_print_schema(
		array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => $entities,
		)
	);
}

/**
 * BreadcrumbList schema.
 *
 * @param array $crumbs [label, url] pairs.
 * @return array
 */
function fettlebox_breadcrumb_schema( $crumbs ) {
	$items = array();
	foreach ( array_values( $crumbs ) as $i => $c ) {
		$items[] = array_filter(
			array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => wp_strip_all_tags( $c[0] ),
				'item'     => $c[1] ? $c[1] : null,
			)
		);
	}
	return array(
		'@context'        => 'https://schema.org',
		'@type'           => 'BreadcrumbList',
		'itemListElement' => $items,
	);
}

/**
 * Breadcrumbs for pages and posts (WooCommerce pages use WooCommerce's own,
 * which already output BreadcrumbList data).
 *
 * @param array $extra Extra [label, url] crumbs appended at the end.
 */
function fettlebox_breadcrumbs( $extra = array() ) {
	$crumbs = array( array( __( 'Home', 'fettlebox' ), home_url( '/' ) ) );
	if ( is_singular( 'post' ) ) {
		$blog = (int) get_option( 'page_for_posts' );
		if ( $blog ) {
			$crumbs[] = array( get_the_title( $blog ), get_permalink( $blog ) );
		}
		$crumbs[] = array( get_the_title(), '' );
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $a ) {
			$crumbs[] = array( get_the_title( $a ), get_permalink( $a ) );
		}
		$crumbs[] = array( get_the_title(), '' );
	} elseif ( is_home() ) {
		$crumbs[] = array( get_the_title( (int) get_option( 'page_for_posts' ) ), '' );
	} elseif ( is_archive() ) {
		$crumbs[] = array( wp_strip_all_tags( get_the_archive_title() ), '' );
	}
	foreach ( $extra as $e ) {
		$crumbs[] = $e;
	}
	echo '<nav class="crumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'fettlebox' ) . '"><ol>';
	$last = count( $crumbs ) - 1;
	foreach ( $crumbs as $i => $c ) {
		if ( $c[1] && $i !== $last ) {
			echo '<li><a href="' . esc_url( $c[1] ) . '">' . esc_html( $c[0] ) . '</a></li>';
		} else {
			echo '<li aria-current="page">' . esc_html( $c[0] ) . '</li>';
		}
	}
	echo '</ol></nav>';
	if ( ! fettlebox_seo_plugin_active() && ! is_front_page() ) {
		$schema_crumbs = array();
		foreach ( $crumbs as $i => $c ) {
			$schema_crumbs[] = array( $c[0], $c[1] ? $c[1] : ( $i === $last ? fettlebox_canonical() : '' ) );
		}
		fettlebox_print_schema( fettlebox_breadcrumb_schema( $schema_crumbs ) );
	}
}
