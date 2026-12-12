<?php
/**
 * Lightweight SEO: descriptions, canonical, Open Graph, robots and JSON-LD.
 * Switches itself off when Yoast, Rank Math, SEOPress or AIOSEO is active.
 *
 * @package Resonest
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is a dedicated SEO plugin handling meta?
 *
 * @return bool
 */
function resonest_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

/**
 * Meta description for the current view.
 *
 * @return string
 */
function resonest_meta_description() {
	$d = '';
	if ( is_front_page() ) {
		$d = resonest_mod( 'resonest_home_description' );
		$d = $d ? $d : ( __( 'Buy and sell used guitars, keys, drums, brass, strings and studio gear from independent sellers. Play-test before you buy, rent to try, and book pro setups and inspections.', 'resonest' ) );
	} elseif ( is_singular( 'rn_listing' ) && resonest_core_active() ) {
		$id = get_queried_object_id();
		$l  = resonest_listing( $id );
		/* translators: 1: title, 2: condition, 3: price, 4: city */
		$d = sprintf( __( 'Used %1$s in %2$s condition for %3$s from a seller in %4$s.', 'resonest' ), get_the_title( $id ), strtolower( resonest_condition_label( $l['condition'] ) ), resonest_money( $l['price'] ), $l['city'] ? $l['city'] : __( 'the US', 'resonest' ) );
		$extra = array();
		if ( $l['playtest'] ) {
			$extra[] = __( 'play-test available', 'resonest' );
		}
		if ( $l['rental'] ) {
			$extra[] = __( 'rent to try', 'resonest' );
		}
		if ( $l['offers'] ) {
			$extra[] = __( 'offers considered', 'resonest' );
		}
		if ( $extra ) {
			$d .= ' ' . ucfirst( implode( ', ', $extra ) ) . '.';
		}
	} elseif ( is_singular( 'rn_service' ) && resonest_core_active() ) {
		$id = get_queried_object_id();
		/* translators: 1: service, 2: price */
		$d = sprintf( __( '%1$s from %2$s. Book online, pay through Resonest and review the pro afterwards.', 'resonest' ), get_the_title( $id ), resonest_money( resonest_service_from( $id ) ) );
	} elseif ( is_singular() ) {
		$p = get_queried_object();
		$d = has_excerpt( $p ) ? $p->post_excerpt : wp_strip_all_tags( strip_shortcodes( $p->post_content ) );
	} elseif ( is_tax() ) {
		$t = get_queried_object();
		$d = term_description( $t->term_id, $t->taxonomy );
		if ( ! $d ) {
			/* translators: %s: term */
			$d = sprintf( __( 'Used %s for sale from independent sellers, with condition grades, play-tests and buyer protection.', 'resonest' ), $t->name );
		}
	} elseif ( is_post_type_archive( 'rn_listing' ) ) {
		$d = __( 'Browse used musical instruments for sale: filter by family, maker, condition, price and whether you can play-test or rent before you buy.', 'resonest' );
	} elseif ( is_post_type_archive( 'rn_service' ) ) {
		$d = __( 'Book guitar setups, pre-purchase inspections, piano tuning, brass repairs and lessons from reviewed local pros.', 'resonest' );
	} elseif ( is_author() && resonest_core_active() ) {
		$uid = get_queried_object_id();
		$bio = get_user_meta( $uid, 'description', true );
		/* translators: %s: member */
		$d = $bio ? $bio : sprintf( __( 'Instruments, services and reviews from %s on Resonest.', 'resonest' ), resonest_member_name( $uid ) );
	} elseif ( is_home() ) {
		$d = __( 'Buying guides, price notes and care advice for used instruments.', 'resonest' );
	}
	$d = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $d ) ) );
	return mb_strlen( $d ) > 158 ? rtrim( mb_substr( $d, 0, 155 ) ) . '…' : $d;
}

/**
 * Should this view be kept out of search results?
 *
 * @return bool
 */
function resonest_noindex() {
	if ( is_search() || is_404() ) {
		return true;
	}
	if ( is_page() && resonest_core_active() ) {
		$pages = (array) get_option( 'resonest_pages', array() );
		$id    = get_queried_object_id();
		foreach ( array( 'account', 'dashboard', 'sell' ) as $k ) {
			if ( ! empty( $pages[ $k ] ) && (int) $pages[ $k ] === $id ) {
				return true;
			}
		}
	}
	if ( ( is_post_type_archive() || is_tax() ) && function_exists( 'resonest_active_filters' ) ) {
		$on = resonest_active_filters();
		// Allow a single family or maker refinement to be indexed through its term page instead.
		if ( $on || resonest_filter( 'sort' ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Canonical URL.
 *
 * @return string
 */
function resonest_canonical() {
	if ( is_singular() ) {
		return get_permalink( get_queried_object_id() );
	}
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	$paged = max( 1, (int) get_query_var( 'paged' ) );
	$url   = '';
	if ( is_post_type_archive() ) {
		$url = get_post_type_archive_link( get_query_var( 'post_type' ) ? ( is_array( get_query_var( 'post_type' ) ) ? 'rn_listing' : get_query_var( 'post_type' ) ) : 'post' );
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$url = get_term_link( get_queried_object() );
	} elseif ( is_author() ) {
		$url = get_author_posts_url( get_queried_object_id() );
	} elseif ( is_home() ) {
		$url = get_permalink( get_option( 'page_for_posts' ) );
	}
	if ( $url && ! is_wp_error( $url ) && $paged > 1 ) {
		$url = trailingslashit( $url ) . 'page/' . $paged . '/';
	}
	return is_wp_error( $url ) ? '' : (string) $url;
}

/**
 * Social image for the current view.
 *
 * @return string
 */
function resonest_og_image() {
	if ( is_singular() && has_post_thumbnail( get_queried_object_id() ) ) {
		return (string) get_the_post_thumbnail_url( get_queried_object_id(), 'rn-large' );
	}
	return get_template_directory_uri() . '/assets/img/og.jpg';
}

/**
 * Print meta tags.
 */
add_action(
	'wp_head',
	function () {
		if ( resonest_seo_plugin_active() ) {
			return;
		}
		$desc  = resonest_meta_description();
		$canon = resonest_canonical();
		$title = wp_get_document_title();
		if ( $desc ) {
			echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		}
		if ( resonest_noindex() ) {
			echo '<meta name="robots" content="noindex, follow">' . "\n";
		} elseif ( $canon ) {
			echo '<link rel="canonical" href="' . esc_url( $canon ) . '">' . "\n";
		}
		$type = is_singular( 'rn_listing' ) ? 'product' : ( is_singular( 'post' ) ? 'article' : 'website' );
		$tags = array(
			'og:type'        => $type,
			'og:site_name'   => get_bloginfo( 'name' ),
			'og:title'       => $title,
			'og:description' => $desc,
			'og:url'         => $canon ? $canon : home_url( add_query_arg( array() ) ),
			'og:image'       => resonest_og_image(),
			'twitter:card'   => 'summary_large_image',
		);
		if ( is_singular( 'rn_listing' ) && resonest_core_active() ) {
			$l                              = resonest_listing( get_queried_object_id() );
			$tags['product:price:amount']   = number_format( $l['price'], 2, '.', '' );
			$tags['product:price:currency'] = resonest_setting( 'currency_code' );
			$tags['product:condition']      = 'used';
		}
		foreach ( $tags as $k => $v ) {
			if ( '' === (string) $v ) {
				continue;
			}
			printf( '<meta %1$s="%2$s" content="%3$s">' . "\n", 0 === strpos( $k, 'twitter:' ) ? 'name' : 'property', esc_attr( $k ), esc_attr( $v ) );
		}
	},
	1
);

/**
 * Keep WordPress core's own canonical from doubling up on singular views.
 */
add_action(
	'wp',
	function () {
		if ( ! resonest_seo_plugin_active() ) {
			remove_action( 'wp_head', 'rel_canonical' );
		}
	}
);

/**
 * Schema.org Offer for a listing.
 *
 * @param int $id Listing.
 * @return array
 */
function resonest_offer_schema( $id ) {
	$l = resonest_listing( $id );
	return array(
		'@type'         => 'Offer',
		'url'           => get_permalink( $id ),
		'price'         => number_format( $l['price'], 2, '.', '' ),
		'priceCurrency' => resonest_setting( 'currency_code' ),
		'itemCondition' => 'https://schema.org/UsedCondition',
		'availability'  => $l['sold'] ? 'https://schema.org/SoldOut' : ( get_post_meta( $id, '_rn_reserved', true ) ? 'https://schema.org/LimitedAvailability' : 'https://schema.org/InStock' ),
		'seller'        => array(
			'@type' => 'Person',
			'name'  => resonest_member_name( (int) get_post_field( 'post_author', $id ) ),
			'url'   => resonest_member_url( (int) get_post_field( 'post_author', $id ) ),
		),
	);
}

/**
 * Build JSON-LD graph for the current view.
 *
 * @return array
 */
function resonest_schema_graph() {
	$graph = array();
	$home  = home_url( '/' );
	$org   = array(
		'@type' => 'Organization',
		'@id'   => $home . '#org',
		'name'  => get_bloginfo( 'name' ),
		'url'   => $home,
		'logo'  => get_template_directory_uri() . '/assets/img/logo.svg',
	);
	$same = array_filter( array( get_theme_mod( 'resonest_instagram' ), get_theme_mod( 'resonest_youtube' ), get_theme_mod( 'resonest_facebook' ) ) );
	if ( $same ) {
		$org['sameAs'] = array_values( $same );
	}
	$graph[] = $org;

	if ( is_front_page() ) {
		$graph[] = array(
			'@type'           => 'WebSite',
			'@id'             => $home . '#site',
			'url'             => $home,
			'name'            => get_bloginfo( 'name' ),
			'publisher'       => array( '@id' => $home . '#org' ),
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => add_query_arg( 's', '{search_term_string}', get_post_type_archive_link( 'rn_listing' ) ? get_post_type_archive_link( 'rn_listing' ) : $home ),
				'query-input' => 'required name=search_term_string',
			),
		);
	}

	if ( ! resonest_core_active() ) {
		return $graph;
	}

	if ( is_singular( 'rn_listing' ) ) {
		$id      = get_queried_object_id();
		$l       = resonest_listing( $id );
		$seller  = (int) get_post_field( 'post_author', $id );
		$product = array(
			'@type'       => 'Product',
			'name'        => get_the_title( $id ),
			'description' => wp_strip_all_tags( get_post_field( 'post_content', $id ) ),
			'image'       => array_values( array_filter( array_map( static function ( $a ) { return wp_get_attachment_image_url( $a, 'rn-large' ); }, resonest_gallery_ids( $id ) ) ) ),
			'url'         => get_permalink( $id ),
			'offers'      => resonest_offer_schema( $id ),
		);
		$brands = get_the_terms( $id, 'rn_brand' );
		if ( $brands && ! is_wp_error( $brands ) ) {
			$product['brand'] = array( '@type' => 'Brand', 'name' => $brands[0]->name );
		}
		if ( $l['model'] ) {
			$product['model'] = $l['model'];
		}
		$fam = get_the_terms( $id, 'rn_family' );
		if ( $fam && ! is_wp_error( $fam ) ) {
			$product['category'] = $fam[0]->name;
		}
		$graph[] = $product;
	} elseif ( is_singular( 'rn_service' ) ) {
		$id  = get_queried_object_id();
		$s   = resonest_service( $id );
		$pro = (int) get_post_field( 'post_author', $id );
		$r   = resonest_rating( $pro );
		$svc = array(
			'@type'       => 'Service',
			'name'        => get_the_title( $id ),
			'description' => wp_strip_all_tags( get_post_field( 'post_content', $id ) ),
			'url'         => get_permalink( $id ),
			'provider'    => array(
				'@type' => 'Person',
				'name'  => resonest_member_name( $pro ),
				'url'   => resonest_member_url( $pro ),
			),
			'offers'      => array(),
		);
		if ( $s['area'] ) {
			$svc['areaServed'] = $s['area'];
		}
		foreach ( $s['packages'] as $p ) {
			if ( $p['price'] > 0 ) {
				$svc['offers'][] = array(
					'@type'         => 'Offer',
					'name'          => $p['name'],
					'price'         => number_format( $p['price'], 2, '.', '' ),
					'priceCurrency' => resonest_setting( 'currency_code' ),
				);
			}
		}
		if ( $r['count'] ) {
			$svc['aggregateRating'] = array(
				'@type'       => 'AggregateRating',
				'ratingValue' => $r['avg'],
				'reviewCount' => $r['count'],
				'bestRating'  => 5,
			);
		}
		$graph[] = $svc;
	} elseif ( is_post_type_archive( 'rn_listing' ) || is_tax( array( 'rn_family', 'rn_brand' ) ) || is_post_type_archive( 'rn_service' ) || is_tax( 'rn_skill' ) ) {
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
		if ( $items ) {
			$graph[] = array(
				'@type'           => 'ItemList',
				'itemListElement' => $items,
			);
		}
	} elseif ( is_author() ) {
		$uid = get_queried_object_id();
		$graph[] = array(
			'@type' => 'ProfilePage',
			'url'   => get_author_posts_url( $uid ),
			'mainEntity' => array(
				'@type' => 'Person',
				'name'  => resonest_member_name( $uid ),
			),
		);
	} elseif ( is_singular( 'post' ) ) {
		$id      = get_queried_object_id();
		$graph[] = array(
			'@type'         => 'Article',
			'headline'      => get_the_title( $id ),
			'datePublished' => get_the_date( 'c', $id ),
			'dateModified'  => get_the_modified_date( 'c', $id ),
			'image'         => get_the_post_thumbnail_url( $id, 'rn-wide' ),
			'author'        => array( '@type' => 'Person', 'name' => get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $id ) ) ),
			'publisher'     => array( '@id' => $home . '#org' ),
		);
	}

	// Breadcrumbs.
	$crumbs = resonest_breadcrumb_items();
	if ( count( $crumbs ) > 1 ) {
		$list = array();
		foreach ( $crumbs as $i => $c ) {
			$row = array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => $c[0],
			);
			if ( $c[1] ) {
				$row['item'] = $c[1];
			}
			$list[] = $row;
		}
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $list,
		);
	}

	return $graph;
}

/**
 * Print JSON-LD in the footer (so FAQs printed in the page are included).
 */
add_action(
	'wp_footer',
	function () {
		if ( resonest_seo_plugin_active() || is_404() || is_search() ) {
			return;
		}
		$graph = resonest_schema_graph();
		if ( ! empty( $GLOBALS['resonest_faq'] ) ) {
			$graph[] = array(
				'@type'      => 'FAQPage',
				'mainEntity' => array_map(
					static function ( $qa ) {
						return array(
							'@type'          => 'Question',
							'name'           => $qa[0],
							'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $qa[1] ),
						);
					},
					$GLOBALS['resonest_faq']
				),
			);
		}
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	},
	20
);

/**
 * Better document titles for the marketplace views.
 */
add_filter(
	'document_title_parts',
	function ( $parts ) {
		if ( is_post_type_archive( 'rn_listing' ) ) {
			$parts['title'] = __( 'Used musical instruments for sale', 'resonest' );
		} elseif ( is_post_type_archive( 'rn_service' ) ) {
			$parts['title'] = __( 'Instrument setups, repairs, inspections and lessons', 'resonest' );
		} elseif ( is_tax( 'rn_family' ) ) {
			/* translators: %s: family */
			$parts['title'] = sprintf( __( 'Used %s for sale', 'resonest' ), single_term_title( '', false ) );
		} elseif ( is_tax( 'rn_brand' ) ) {
			/* translators: %s: maker */
			$parts['title'] = sprintf( __( 'Used %s instruments', 'resonest' ), single_term_title( '', false ) );
		} elseif ( is_tax( 'rn_skill' ) ) {
			/* translators: %s: skill */
			$parts['title'] = sprintf( __( '%s: book a local pro', 'resonest' ), single_term_title( '', false ) );
		} elseif ( is_singular( 'rn_listing' ) && resonest_core_active() ) {
			$l              = resonest_listing( get_queried_object_id() );
			$parts['title'] = get_the_title( get_queried_object_id() ) . ', ' . resonest_money( $l['price'] );
		} elseif ( is_author() && resonest_core_active() ) {
			/* translators: %s: member */
			$parts['title'] = sprintf( __( '%s on Resonest', 'resonest' ), resonest_member_name( get_queried_object_id() ) );
		}
		return $parts;
	}
);

/**
 * Keep members' dashboards and drafts out of the sitemap, and add nothing private.
 */
add_filter(
	'wp_sitemaps_posts_query_args',
	function ( $args, $post_type ) {
		if ( 'page' === $post_type && function_exists( 'resonest_page_url' ) ) {
			$pages                  = (array) get_option( 'resonest_pages', array() );
			$args['post__not_in']   = array_filter( array( $pages['account'] ?? 0, $pages['dashboard'] ?? 0, $pages['sell'] ?? 0 ) );
		}
		return $args;
	},
	10,
	2
);
add_filter(
	'wp_sitemaps_post_types',
	function ( $types ) {
		unset( $types['rn_deal'] );
		return $types;
	}
);
