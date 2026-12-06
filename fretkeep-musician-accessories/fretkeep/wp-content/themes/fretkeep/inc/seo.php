<?php
/**
 * Lightweight SEO: meta descriptions, Open Graph, JSON-LD, breadcrumbs, noindex for filters.
 * Switches itself off when a dedicated SEO plugin is active.
 *
 * @package Fretkeep
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is a dedicated SEO plugin active?
 *
 * @return bool
 */
function fretkeep_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' );
}

/**
 * Per-template meta descriptions for the SEO landing pages.
 *
 * @return array template => description
 */
function fretkeep_template_descriptions() {
	return array(
		'page-templates/template-booking.php'     => __( 'Book a guitar setup, a restring while you wait or a free 15-minute video gear consult at the Fretkeep Setup Bench. Electric, acoustic, bass and ukulele.', 'fretkeep' ),
		'page-templates/template-pricing.php'     => __( 'Guitar setup and restring prices, string set prices by gauge, and how the Restring Club saves 10% on every reorder with no automatic charges.', 'fretkeep' ),
		'page-templates/template-reviews.php'     => __( 'Real reviews of guitar strings, picks, capos, straps and tuners from players. Filter by star rating and see how each one sounds, feels and lasts.', 'fretkeep' ),
		'page-templates/template-compare.php'     => __( 'Compare guitar strings, picks, capos and cables side by side: price, Restring Club price, gauges, materials, maker and rating.', 'fretkeep' ),
		'page-templates/template-track-order.php' => __( 'Track your Fretkeep order with your order number and email address.', 'fretkeep' ),
	);
}

/**
 * Work out the meta description for the current view.
 *
 * @return string
 */
function fretkeep_meta_description() {
	$desc = '';
	if ( is_front_page() ) {
		$desc = fretkeep_opt( 'home_meta' );
	} elseif ( is_singular() ) {
		$post     = get_queried_object();
		$template = get_page_template_slug( $post );
		$map      = fretkeep_template_descriptions();
		if ( $template && isset( $map[ $template ] ) && ! has_excerpt( $post ) ) {
			$desc = $map[ $template ];
		} elseif ( has_excerpt( $post ) ) {
			$desc = get_the_excerpt( $post );
		} else {
			$desc = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$desc = term_description();
		if ( ! $desc ) {
			/* translators: %s: term name */
			$desc = sprintf( __( 'Shop %s at Fretkeep: musician accessories for guitar, bass and ukulele, with 60-day returns even on opened string sets.', 'fretkeep' ), single_term_title( '', false ) );
		}
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$desc = __( 'Shop guitar, bass and ukulele accessories: strings by gauge, picks, capos, straps, tuners, cables, pedal power and setup tools. Filter by instrument, type and price.', 'fretkeep' );
	}
	$desc = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $desc ) ) );
	return wp_html_excerpt( $desc, 158, '…' );
}

/**
 * Should the current URL be noindexed (filtered / sorted / searched / utility)?
 *
 * @return bool
 */
function fretkeep_should_noindex() {
	if ( is_search() || is_404() ) {
		return true;
	}
	foreach ( array( 'instrument', 'kind', 'price', 'maker', 'club', 'custom', 'min_price', 'max_price', 'rating_filter', 'in_stock', 'orderby', 'ids', 'stars', 'group', 'service', 'choice' ) as $param ) {
		if ( isset( $_GET[ $param ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return true;
		}
	}
	if ( is_page() && 'page-templates/template-track-order.php' === get_page_template_slug() ) {
		return true;
	}
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
		return true;
	}
	return false;
}

/**
 * Robots directives.
 *
 * @param array $robots Robots.
 * @return array
 */
function fretkeep_robots( $robots ) {
	if ( ! fretkeep_seo_plugin_active() && fretkeep_should_noindex() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'fretkeep_robots' );

/**
 * Output meta description, Open Graph and Twitter tags.
 */
function fretkeep_head_meta() {
	if ( fretkeep_seo_plugin_active() ) {
		return;
	}
	$desc  = fretkeep_meta_description();
	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink() : fretkeep_current_url();
	$image = '';
	if ( is_singular() && has_post_thumbnail() ) {
		$image = get_the_post_thumbnail_url( null, 'large' );
	} elseif ( is_tax( 'product_cat' ) && get_term_meta( get_queried_object_id(), 'thumbnail_id', true ) ) {
		$image = wp_get_attachment_image_url( (int) get_term_meta( get_queried_object_id(), 'thumbnail_id', true ), 'large' );
	} else {
		// Branded social card (1200×630) for the home page, shop and other pages without a photo.
		$image = FRETKEEP_URI . '/assets/img/og.jpg';
	}
	$type = is_singular( 'product' ) ? 'product' : ( is_singular( 'post' ) ? 'article' : 'website' );

	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	if ( is_singular() || is_front_page() ) {
		echo '<link rel="canonical" href="' . esc_url( is_front_page() ? home_url( '/' ) : $url ) . '">' . "\n";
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
}
add_action( 'wp_head', 'fretkeep_head_meta', 3 );

/**
 * Remove core canonical on singular views (we print our own) when no SEO plugin.
 */
function fretkeep_remove_core_canonical() {
	if ( ! fretkeep_seo_plugin_active() ) {
		remove_action( 'wp_head', 'rel_canonical' );
	}
}
add_action( 'wp', 'fretkeep_remove_core_canonical' );

/**
 * Print a JSON-LD block.
 *
 * @param array $data Schema data.
 */
function fretkeep_print_schema( $data ) {
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}

/**
 * Site-wide schema: OnlineStore + WebSite with SearchAction.
 */
function fretkeep_site_schema() {
	if ( fretkeep_seo_plugin_active() || ! is_front_page() ) {
		return;
	}
	$same_as = array_values( array_filter( array( fretkeep_opt( 'instagram' ), fretkeep_opt( 'youtube' ), fretkeep_opt( 'tiktok' ) ) ) );
	$store   = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'OnlineStore',
		'name'        => get_bloginfo( 'name' ),
		'url'         => home_url( '/' ),
		'description' => fretkeep_opt( 'home_meta' ),
		'email'       => fretkeep_opt( 'contact_email' ),
		'telephone'   => fretkeep_opt( 'contact_phone' ),
	);
	if ( has_site_icon() ) {
		$store['logo'] = get_site_icon_url( 512 );
	}
	if ( $same_as ) {
		$store['sameAs'] = $same_as;
	}
	fretkeep_print_schema( $store );
	fretkeep_print_schema(
		array(
			'@context'        => 'https://schema.org',
			'@type'           => 'WebSite',
			'name'            => get_bloginfo( 'name' ),
			'url'             => home_url( '/' ),
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => array(
					'@type'       => 'EntryPoint',
					'urlTemplate' => home_url( '/?s={search_term_string}&post_type=product' ),
				),
				'query-input' => 'required name=search_term_string',
			),
		)
	);
}
add_action( 'wp_head', 'fretkeep_site_schema', 20 );

/**
 * FAQ schema helper.
 *
 * @param array $faqs List of [question, answer].
 */
function fretkeep_faq_schema( $faqs ) {
	if ( fretkeep_seo_plugin_active() || empty( $faqs ) ) {
		return;
	}
	$items = array();
	foreach ( $faqs as $faq ) {
		$items[] = array(
			'@type'          => 'Question',
			'name'           => wp_strip_all_tags( $faq[0] ),
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => wp_strip_all_tags( $faq[1] ),
			),
		);
	}
	fretkeep_print_schema(
		array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => $items,
		)
	);
}

/**
 * Breadcrumbs for non-WooCommerce views (with BreadcrumbList schema).
 */
function fretkeep_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}
	$crumbs = array( array( __( 'Home', 'fretkeep' ), home_url( '/' ) ) );
	if ( is_singular( 'post' ) ) {
		$blog = get_option( 'page_for_posts' );
		$crumbs[] = array( $blog ? get_the_title( $blog ) : __( 'Journal', 'fretkeep' ), $blog ? get_permalink( $blog ) : home_url( '/' ) );
		$crumbs[] = array( get_the_title(), '' );
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor ) {
			$crumbs[] = array( get_the_title( $ancestor ), get_permalink( $ancestor ) );
		}
		$crumbs[] = array( get_the_title(), '' );
	} elseif ( is_archive() ) {
		$crumbs[] = array( wp_strip_all_tags( get_the_archive_title() ), '' );
	} elseif ( is_search() ) {
		$crumbs[] = array( __( 'Search', 'fretkeep' ), '' );
	} elseif ( is_home() ) {
		$crumbs[] = array( __( 'Journal', 'fretkeep' ), '' );
	}

	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'fretkeep' ) . '"><ol>';
	$schema = array();
	foreach ( $crumbs as $i => $crumb ) {
		if ( $crumb[1] ) {
			echo '<li><a href="' . esc_url( $crumb[1] ) . '">' . esc_html( $crumb[0] ) . '</a></li>';
		} else {
			echo '<li aria-current="page">' . esc_html( $crumb[0] ) . '</li>';
		}
		$schema[] = array_filter(
			array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => $crumb[0],
				'item'     => $crumb[1] ? $crumb[1] : null,
			)
		);
	}
	echo '</ol></nav>';
	if ( ! fretkeep_seo_plugin_active() ) {
		fretkeep_print_schema(
			array(
				'@context'        => 'https://schema.org',
				'@type'           => 'BreadcrumbList',
				'itemListElement' => $schema,
			)
		);
	}
}
