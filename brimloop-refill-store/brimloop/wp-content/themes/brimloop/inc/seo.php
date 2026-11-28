<?php
/**
 * Lightweight SEO: meta descriptions, Open Graph, JSON-LD, breadcrumbs, noindex for filters.
 * Switches itself off when a dedicated SEO plugin is active.
 *
 * @package Brimloop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is a dedicated SEO plugin active?
 *
 * @return bool
 */
function brimloop_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' );
}

/**
 * Per-template meta descriptions for the SEO landing pages.
 *
 * @return array template => description
 */
function brimloop_template_descriptions() {
	return array(
		'page-templates/template-booking.php'     => __( 'Book a free low-waste home consultation: a 30-minute video refill-plan call, a make-your-own-cleaners workshop at our refill bar, or a refill setup for your office or co-op.', 'brimloop' ),
		'page-templates/template-pricing.php'     => __( 'Refillable cleaning product prices explained: forever bottles, refill tablets and pouches, starter kits and the Refill Club subscription that saves 15% on every delivery.', 'brimloop' ),
		'page-templates/template-reviews.php'     => __( 'Real reviews of Brimloop eco cleaning products from verified customers. Filter by star rating and see how each surface spray, dish soap and laundry refill really cleans.', 'brimloop' ),
		'page-templates/template-compare.php'     => __( 'Compare refillable cleaning products side by side: price, scent, format, size, refills per pack, plastic saved and rating for kitchen, bathroom and laundry cleaners.', 'brimloop' ),
		'page-templates/template-track-order.php' => __( 'Track your Brimloop order with your order number and email address.', 'brimloop' ),
	);
}

/**
 * Work out the meta description for the current view.
 *
 * @return string
 */
function brimloop_meta_description() {
	$desc = '';
	if ( is_front_page() ) {
		$desc = brimloop_opt( 'home_meta' );
	} elseif ( is_singular() ) {
		$post     = get_queried_object();
		$template = get_page_template_slug( $post );
		$map      = brimloop_template_descriptions();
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
			$desc = sprintf( __( 'Shop %s at Brimloop: plant-powered, refillable cleaning products in forever bottles, with refills that ship plastic-free.', 'brimloop' ), single_term_title( '', false ) );
		}
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$desc = __( 'Shop refillable cleaning products: surface spray, dish soap, bathroom cleaner, laundry liquid, hand soap and refill tablets. Filter by room, scent, format and price.', 'brimloop' );
	}
	$desc = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $desc ) ) );
	return wp_html_excerpt( $desc, 158, '…' );
}

/**
 * Should the current URL be noindexed (filtered / sorted / searched / utility)?
 *
 * @return bool
 */
function brimloop_should_noindex() {
	if ( is_search() || is_404() ) {
		return true;
	}
	foreach ( array( 'scent', 'format', 'price', 'room', 'have', 'refillable', 'min_price', 'max_price', 'rating_filter', 'in_stock', 'orderby', 'ids', 'stars' ) as $param ) {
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
function brimloop_robots( $robots ) {
	if ( ! brimloop_seo_plugin_active() && brimloop_should_noindex() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'brimloop_robots' );

/**
 * Output meta description, Open Graph and Twitter tags.
 */
function brimloop_head_meta() {
	if ( brimloop_seo_plugin_active() ) {
		return;
	}
	$desc  = brimloop_meta_description();
	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink() : brimloop_current_url();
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
add_action( 'wp_head', 'brimloop_head_meta', 3 );

/**
 * Remove core canonical on singular views (we print our own) when no SEO plugin.
 */
function brimloop_remove_core_canonical() {
	if ( ! brimloop_seo_plugin_active() ) {
		remove_action( 'wp_head', 'rel_canonical' );
	}
}
add_action( 'wp', 'brimloop_remove_core_canonical' );

/**
 * Print a JSON-LD block.
 *
 * @param array $data Schema data.
 */
function brimloop_print_schema( $data ) {
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}

/**
 * Site-wide schema: OnlineStore + WebSite with SearchAction.
 */
function brimloop_site_schema() {
	if ( brimloop_seo_plugin_active() || ! is_front_page() ) {
		return;
	}
	$same_as = array_values( array_filter( array( brimloop_opt( 'instagram' ), brimloop_opt( 'youtube' ), brimloop_opt( 'pinterest' ) ) ) );
	$store   = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'OnlineStore',
		'name'        => get_bloginfo( 'name' ),
		'url'         => home_url( '/' ),
		'description' => brimloop_opt( 'home_meta' ),
		'email'       => brimloop_opt( 'contact_email' ),
		'telephone'   => brimloop_opt( 'contact_phone' ),
	);
	if ( has_site_icon() ) {
		$store['logo'] = get_site_icon_url( 512 );
	}
	if ( $same_as ) {
		$store['sameAs'] = $same_as;
	}
	brimloop_print_schema( $store );
	brimloop_print_schema(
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
add_action( 'wp_head', 'brimloop_site_schema', 20 );

/**
 * FAQ schema helper.
 *
 * @param array $faqs List of [question, answer].
 */
function brimloop_faq_schema( $faqs ) {
	if ( brimloop_seo_plugin_active() || empty( $faqs ) ) {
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
	brimloop_print_schema(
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
function brimloop_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}
	$crumbs = array( array( __( 'Home', 'brimloop' ), home_url( '/' ) ) );
	if ( is_singular( 'post' ) ) {
		$blog = get_option( 'page_for_posts' );
		$crumbs[] = array( $blog ? get_the_title( $blog ) : __( 'Journal', 'brimloop' ), $blog ? get_permalink( $blog ) : home_url( '/' ) );
		$crumbs[] = array( get_the_title(), '' );
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor ) {
			$crumbs[] = array( get_the_title( $ancestor ), get_permalink( $ancestor ) );
		}
		$crumbs[] = array( get_the_title(), '' );
	} elseif ( is_archive() ) {
		$crumbs[] = array( wp_strip_all_tags( get_the_archive_title() ), '' );
	} elseif ( is_search() ) {
		$crumbs[] = array( __( 'Search', 'brimloop' ), '' );
	} elseif ( is_home() ) {
		$crumbs[] = array( __( 'Journal', 'brimloop' ), '' );
	}

	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'brimloop' ) . '"><ol>';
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
	if ( ! brimloop_seo_plugin_active() ) {
		brimloop_print_schema(
			array(
				'@context'        => 'https://schema.org',
				'@type'           => 'BreadcrumbList',
				'itemListElement' => $schema,
			)
		);
	}
}
