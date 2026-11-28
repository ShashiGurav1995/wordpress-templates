<?php
/**
 * Lightweight SEO: meta descriptions, Open Graph, JSON-LD, breadcrumbs, noindex for filters.
 * Switches itself off when a dedicated SEO plugin is active.
 *
 * @package Benchwren
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is a dedicated SEO plugin active?
 *
 * @return bool
 */
function benchwren_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' );
}

/**
 * Per-template meta descriptions for the SEO landing pages.
 *
 * @return array template => description
 */
function benchwren_template_descriptions() {
	return array(
		'page-templates/template-booking.php'     => __( 'Book a live build-along session for your hobby kit: free online group builds with every kit, in-studio bench nights and private group workshops.', 'benchwren' ),
		'page-templates/template-pricing.php'     => __( 'Hobby kit prices explained: starter, signature and heirloom kits, the Bench Club monthly kit membership, build-along sessions and what every kit includes.', 'benchwren' ),
		'page-templates/template-reviews.php'     => __( 'Real reviews of Benchwren hobby kits from verified builders. Filter by star rating and see how each wood model, ship model and stitch kit holds up.', 'benchwren' ),
		'page-templates/template-compare.php'     => __( 'Compare hobby kits side by side: price, skill level, build time, piece count, finished size and rating for wood models, ship kits and more.', 'benchwren' ),
		'page-templates/template-track-order.php' => __( 'Track your Benchwren order with your order number and email address.', 'benchwren' ),
	);
}

/**
 * Work out the meta description for the current view.
 *
 * @return string
 */
function benchwren_meta_description() {
	$desc = '';
	if ( is_front_page() ) {
		$desc = benchwren_opt( 'home_meta' );
	} elseif ( is_singular() ) {
		$post     = get_queried_object();
		$template = get_page_template_slug( $post );
		$map      = benchwren_template_descriptions();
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
			$desc = sprintf( __( 'Shop %s hobby kits at Benchwren: numbered parts, free build-along sessions and a lifetime missing-parts promise.', 'benchwren' ), single_term_title( '', false ) );
		}
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$desc = __( 'Shop premium hobby kits for adults: mechanical wood models, ship models, miniature painting, embroidery, leathercraft, terrariums and watercolour. Filter by skill level, build time and price.', 'benchwren' );
	}
	$desc = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $desc ) ) );
	return wp_html_excerpt( $desc, 158, '…' );
}

/**
 * Should the current URL be noindexed (filtered / sorted / searched / utility)?
 *
 * @return bool
 */
function benchwren_should_noindex() {
	if ( is_search() || is_404() ) {
		return true;
	}
	foreach ( array( 'skill', 'build', 'price', 'interest', 'min_price', 'max_price', 'rating_filter', 'in_stock', 'orderby', 'ids', 'stars' ) as $param ) {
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
function benchwren_robots( $robots ) {
	if ( ! benchwren_seo_plugin_active() && benchwren_should_noindex() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'benchwren_robots' );

/**
 * Output meta description, Open Graph and Twitter tags.
 */
function benchwren_head_meta() {
	if ( benchwren_seo_plugin_active() ) {
		return;
	}
	$desc  = benchwren_meta_description();
	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink() : benchwren_current_url();
	$image = '';
	if ( is_singular() && has_post_thumbnail() ) {
		$image = get_the_post_thumbnail_url( null, 'large' );
	} elseif ( has_site_icon() ) {
		$image = get_site_icon_url( 512 );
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
add_action( 'wp_head', 'benchwren_head_meta', 3 );

/**
 * Remove core canonical on singular views (we print our own) when no SEO plugin.
 */
function benchwren_remove_core_canonical() {
	if ( ! benchwren_seo_plugin_active() ) {
		remove_action( 'wp_head', 'rel_canonical' );
	}
}
add_action( 'wp', 'benchwren_remove_core_canonical' );

/**
 * Print a JSON-LD block.
 *
 * @param array $data Schema data.
 */
function benchwren_print_schema( $data ) {
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}

/**
 * Site-wide schema: OnlineStore + WebSite with SearchAction.
 */
function benchwren_site_schema() {
	if ( benchwren_seo_plugin_active() || ! is_front_page() ) {
		return;
	}
	$same_as = array_values( array_filter( array( benchwren_opt( 'instagram' ), benchwren_opt( 'youtube' ), benchwren_opt( 'pinterest' ) ) ) );
	$store   = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'OnlineStore',
		'name'        => get_bloginfo( 'name' ),
		'url'         => home_url( '/' ),
		'description' => benchwren_opt( 'home_meta' ),
		'email'       => benchwren_opt( 'contact_email' ),
		'telephone'   => benchwren_opt( 'contact_phone' ),
	);
	if ( has_site_icon() ) {
		$store['logo'] = get_site_icon_url( 512 );
	}
	if ( $same_as ) {
		$store['sameAs'] = $same_as;
	}
	benchwren_print_schema( $store );
	benchwren_print_schema(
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
add_action( 'wp_head', 'benchwren_site_schema', 20 );

/**
 * FAQ schema helper.
 *
 * @param array $faqs List of [question, answer].
 */
function benchwren_faq_schema( $faqs ) {
	if ( benchwren_seo_plugin_active() || empty( $faqs ) ) {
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
	benchwren_print_schema(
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
function benchwren_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}
	$crumbs = array( array( __( 'Home', 'benchwren' ), home_url( '/' ) ) );
	if ( is_singular( 'post' ) ) {
		$blog = get_option( 'page_for_posts' );
		$crumbs[] = array( $blog ? get_the_title( $blog ) : __( 'Build notes', 'benchwren' ), $blog ? get_permalink( $blog ) : home_url( '/' ) );
		$crumbs[] = array( get_the_title(), '' );
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor ) {
			$crumbs[] = array( get_the_title( $ancestor ), get_permalink( $ancestor ) );
		}
		$crumbs[] = array( get_the_title(), '' );
	} elseif ( is_archive() ) {
		$crumbs[] = array( wp_strip_all_tags( get_the_archive_title() ), '' );
	} elseif ( is_search() ) {
		$crumbs[] = array( __( 'Search', 'benchwren' ), '' );
	} elseif ( is_home() ) {
		$crumbs[] = array( __( 'Build notes', 'benchwren' ), '' );
	}

	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'benchwren' ) . '"><ol>';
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
	if ( ! benchwren_seo_plugin_active() ) {
		benchwren_print_schema(
			array(
				'@context'        => 'https://schema.org',
				'@type'           => 'BreadcrumbList',
				'itemListElement' => $schema,
			)
		);
	}
}
