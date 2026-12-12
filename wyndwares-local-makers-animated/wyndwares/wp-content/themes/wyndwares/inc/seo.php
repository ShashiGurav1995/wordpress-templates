<?php
/**
 * SEO: titles, descriptions, canonical, robots, Open Graph and JSON-LD.
 *
 * Steps aside when a dedicated SEO plugin is active.
 *
 * @package Wyndwares
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is a dedicated SEO plugin handling meta?
 *
 * @return bool
 */
function wyndwares_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || class_exists( 'The_SEO_Framework\Load' );
}

/**
 * City name.
 *
 * @return string
 */
function wyndwares_city() {
	return function_exists( 'wynd_city' ) ? wynd_city() : '';
}

/**
 * ISO currency code from the marketplace currency symbol.
 *
 * @return string
 */
function wyndwares_currency_code() {
	$sym = function_exists( 'wynd_opt' ) ? wynd_opt( 'currency' ) : '£';
	$map = array(
		'£'  => 'GBP',
		'$'  => 'USD',
		'€'  => 'EUR',
		'A$' => 'AUD',
		'C$' => 'CAD',
		'₹'  => 'INR',
	);
	return apply_filters( 'wyndwares_currency_code', isset( $map[ $sym ] ) ? $map[ $sym ] : 'GBP' );
}

/**
 * FAQ content, shared by the page templates and FAQPage schema.
 *
 * @param string $set how|pricing.
 * @return array<int,array{0:string,1:string}>
 */
function wyndwares_faqs( $set ) {
	$fee    = function_exists( 'wynd_opt' ) ? (float) wynd_opt( 'fee_percent' ) : 6;
	$sfee   = function_exists( 'wynd_opt' ) ? (float) wynd_opt( 'studio_fee' ) : 9;
	$spct   = function_exists( 'wynd_opt' ) ? (float) wynd_opt( 'studio_percent' ) : 3;
	$money  = static function ( $n ) {
		return function_exists( 'wynd_money' ) ? wynd_money( $n ) : '£' . number_format_i18n( $n, 2 );
	};
	$break  = $fee > $spct ? $sfee / ( ( $fee - $spct ) / 100 ) : 0;
	$sets   = array(
		'how'     => array(
			array( __( 'Do I pay when I send a request?', 'wyndwares' ), __( 'No. A request just asks the maker to set the item aside or hold your seat. Once they accept, you pay them as their shop explains — usually card or cash on collection, or a bank transfer for commissions.', 'wyndwares' ) ),
			array( __( 'How do I know a maker is genuine?', 'wyndwares' ), __( 'A person reviews every new maker before their shop opens. Makers with the verified badge have also shown us their workshop, in person or on a video call.', 'wyndwares' ) ),
			array( __( 'Can I get something posted instead of collecting it?', 'wyndwares' ), __( 'Many makers offer local hand delivery or post as well as collection. Use the “How you get it” filter when you browse, and the request form shows each option’s fee.', 'wyndwares' ) ),
			array( __( 'What if the maker doesn’t reply?', 'wyndwares' ), __( 'Makers agree to answer within 48 hours. If you hear nothing, cancel the request from your dashboard — nothing has been charged, so there’s nothing to refund.', 'wyndwares' ) ),
			array( __( 'Who can leave a review?', 'wyndwares' ), __( 'Only buyers with a completed order or attended workshop. Each review is tied to that order, so every review on Wyndwares comes from a real purchase.', 'wyndwares' ) ),
			array( __( 'Can I cancel a workshop booking?', 'wyndwares' ), __( 'Yes — cancel from your dashboard while the booking is awaiting the maker or accepted. Each maker’s cancellation policy is on their shop page.', 'wyndwares' ) ),
		),
		'pricing' => array(
			array( __( 'Is Wyndwares free for buyers?', 'wyndwares' ), __( 'Yes. Browsing, messaging, requesting and booking cost nothing. You pay the maker only for what you buy.', 'wyndwares' ) ),
			/* translators: %s: percent */
			array( __( 'When do makers pay a fee?', 'wyndwares' ), sprintf( __( 'Only when an order or booking is marked completed. On the Starter plan that’s %s%% of the order total. There are no listing fees and no monthly fee.', 'wyndwares' ), number_format_i18n( $fee, 1 ) ) ),
			array( __( 'How is the commission collected?', 'wyndwares' ), __( 'Buyers pay makers directly, so we total up completed orders on a monthly statement and send one invoice. You can see every order’s fee in your dashboard as you go.', 'wyndwares' ) ),
			/* translators: 1: monthly fee, 2: percent, 3: break-even sales */
			array( __( 'When is the Studio plan worth it?', 'wyndwares' ), sprintf( __( 'Studio costs %1$s a month and lowers commission to %2$s%%. It pays for itself once you sell more than about %3$s a month.', 'wyndwares' ), $money( $sfee ), number_format_i18n( $spct, 1 ), $money( $break ) ) ),
			array( __( 'Can I switch plans?', 'wyndwares' ), __( 'Yes, at any time. Message us and the change applies from the start of the next month.', 'wyndwares' ) ),
			array( __( 'Do workshops cost extra to list?', 'wyndwares' ), __( 'No. Workshops are listings like any other, and the same commission applies per completed booking.', 'wyndwares' ) ),
		),
	);
	return isset( $sets[ $set ] ) ? $sets[ $set ] : array();
}

/**
 * Title parts for marketplace pages.
 */
add_filter(
	'document_title_parts',
	function ( $parts ) {
		if ( wyndwares_seo_plugin() || ! wyndwares_core() ) {
			return $parts;
		}
		$city = wyndwares_city();
		if ( is_post_type_archive( 'wynd_listing' ) ) {
			/* translators: %s: city */
			$parts['title'] = sprintf( __( 'Handmade gifts, homeware and workshops in %s', 'wyndwares' ), $city );
		} elseif ( is_post_type_archive( 'wynd_maker' ) ) {
			/* translators: %s: city */
			$parts['title'] = sprintf( __( 'Local makers and craftspeople in %s', 'wyndwares' ), $city );
		} elseif ( is_tax( 'wynd_craft' ) ) {
			/* translators: 1: craft, 2: city */
			$parts['title'] = sprintf( __( 'Handmade %1$s in %2$s, from local makers', 'wyndwares' ), wyndwares_lc( single_term_title( '', false ) ), $city );
		} elseif ( is_tax( 'wynd_area' ) ) {
			/* translators: 1: area, 2: city */
			$parts['title'] = sprintf( __( 'Makers and handmade goods in %1$s, %2$s', 'wyndwares' ), single_term_title( '', false ), $city );
		} elseif ( is_singular( 'wynd_listing' ) ) {
			$maker = wynd_listing_maker( get_the_ID() );
			if ( $maker ) {
				/* translators: 1: listing, 2: maker */
				$parts['title'] = sprintf( __( '%1$s by %2$s', 'wyndwares' ), get_the_title(), get_the_title( $maker ) );
			}
		} elseif ( is_singular( 'wynd_maker' ) ) {
			$area = wynd_post_area( get_the_ID() );
			/* translators: 1: shop, 2: place */
			$parts['title'] = sprintf( __( '%1$s, handmade in %2$s', 'wyndwares' ), get_the_title(), $area ? $area->name : $city );
		}
		if ( ! empty( $parts['title'] ) && ( is_post_type_archive( array( 'wynd_listing', 'wynd_maker' ) ) || is_tax( array( 'wynd_craft', 'wynd_area' ) ) ) && is_paged() ) {
			/* translators: %d: page */
			$parts['page'] = sprintf( __( 'Page %d', 'wyndwares' ), max( 1, get_query_var( 'paged' ) ) );
		}
		return $parts;
	}
);

/**
 * Lower-case a craft name for mid-sentence use, keeping "&".
 *
 * @param string $s Text.
 * @return string
 */
function wyndwares_lc( $s ) {
	return function_exists( 'mb_strtolower' ) ? mb_strtolower( $s ) : strtolower( $s );
}

add_filter(
	'document_title_separator',
	function () {
		return '–';
	}
);

/**
 * Meta description for the current view.
 *
 * @return string
 */
function wyndwares_meta_description() {
	$city = wyndwares_city();
	$d    = '';
	if ( is_front_page() ) {
		$d = wyndwares_mod( 'hero_text' );
	} elseif ( is_singular( 'wynd_listing' ) && wyndwares_core() ) {
		$id    = get_the_ID();
		$maker = wynd_listing_maker( $id );
		$d     = get_the_excerpt( $id );
		/* translators: 1: price, 2: maker, 3: city */
		$d = sprintf( __( '%1$s from %2$s in %3$s.', 'wyndwares' ), wynd_price_label( $id ), $maker ? get_the_title( $maker ) : __( 'a local maker', 'wyndwares' ), $city ) . ' ' . $d;
	} elseif ( is_singular( 'wynd_maker' ) ) {
		$tag = (string) get_post_meta( get_the_ID(), '_wynd_tagline', true );
		$d   = $tag ? $tag . '. ' . wp_trim_words( get_post_field( 'post_content', get_the_ID() ), 22, '…' ) : get_the_excerpt();
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$d = term_description();
	} elseif ( is_post_type_archive( 'wynd_listing' ) ) {
		/* translators: %s: city */
		$d = sprintf( __( 'Browse handmade ceramics, woodwork, knits, jewellery, candles and baskets from makers in %s. Collect from the workshop, get it hand-delivered, or book a class.', 'wyndwares' ), $city );
	} elseif ( is_post_type_archive( 'wynd_maker' ) ) {
		/* translators: %s: city */
		$d = sprintf( __( 'Meet the potters, woodworkers, knitters and jewellers selling on Wyndwares in %s. Every maker is local and checked by a person.', 'wyndwares' ), $city );
	} elseif ( is_singular() ) {
		$d = has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( strip_shortcodes( get_post_field( 'post_content', get_the_ID() ) ) ), 28, '…' );
	} elseif ( is_home() ) {
		/* translators: %s: city */
		$d = sprintf( __( 'Guides to buying handmade locally, maker stories and workshop news from Wyndwares in %s.', 'wyndwares' ), $city );
	}
	$d = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $d ) ) );
	if ( '' === $d ) {
		$d = get_bloginfo( 'description' );
	}
	return mb_strlen( $d ) > 158 ? rtrim( mb_substr( $d, 0, 155 ) ) . '…' : $d;
}

/**
 * Canonical URL for archives (singular pages use core's rel_canonical).
 *
 * @return string
 */
function wyndwares_canonical() {
	if ( is_singular() ) {
		return wp_get_canonical_url();
	}
	$url = '';
	if ( is_front_page() ) {
		$url = home_url( '/' );
	} elseif ( is_post_type_archive() ) {
		$url = get_post_type_archive_link( get_query_var( 'post_type' ) );
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$url = get_term_link( get_queried_object() );
	} elseif ( is_home() ) {
		$blog = (int) get_option( 'page_for_posts' );
		$url  = $blog ? get_permalink( $blog ) : home_url( '/' );
	}
	if ( $url && ! is_wp_error( $url ) && is_paged() ) {
		$url = trailingslashit( $url ) . user_trailingslashit( 'page/' . (int) get_query_var( 'paged' ), 'paged' );
	}
	return is_wp_error( $url ) ? '' : (string) $url;
}

/**
 * Robots: keep filtered results, search, and account pages out of the index.
 */
add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( wyndwares_seo_plugin() ) {
			return $robots;
		}
		$noindex = is_search() || is_404();
		if ( wyndwares_core() && ( is_post_type_archive( array( 'wynd_listing', 'wynd_maker' ) ) || is_tax( array( 'wynd_craft', 'wynd_area' ) ) ) && wynd_has_filters() ) {
			$noindex = true;
		}
		if ( is_page_template( 'page-templates/template-app.php' ) ) {
			$noindex = true;
		}
		if ( is_page_template( 'page-templates/template-compare.php' ) && ! empty( $_GET['ids'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$noindex = true;
		}
		if ( $noindex ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
			unset( $robots['max-image-preview'] );
		}
		return $robots;
	}
);

/**
 * Head meta: description, canonical (archives), Open Graph, Twitter.
 */
add_action(
	'wp_head',
	function () {
		if ( wyndwares_seo_plugin() ) {
			return;
		}
		$desc  = wyndwares_meta_description();
		$canon = wyndwares_canonical();
		$title = wp_get_document_title();
		$img   = '';
		if ( is_singular() && has_post_thumbnail() ) {
			$img = get_the_post_thumbnail_url( null, 'wyndwares-wide' );
		} elseif ( is_tax( 'wynd_craft' ) ) {
			$att = (int) get_term_meta( get_queried_object_id(), '_wynd_image', true );
			$img = $att ? wp_get_attachment_image_url( $att, 'wyndwares-wide' ) : '';
		}
		if ( ! $img ) {
			$img = WYNDWARES_URI . '/screenshot.png';
		}
		$type = is_singular( 'wynd_listing' ) ? 'product' : ( is_singular( 'post' ) ? 'article' : 'website' );

		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		if ( $canon && ! is_singular() && ! ( wyndwares_core() && wynd_has_filters() ) ) {
			echo '<link rel="canonical" href="' . esc_url( $canon ) . '">' . "\n";
		}
		$og = array(
			'og:site_name'   => get_bloginfo( 'name' ),
			'og:type'        => $type,
			'og:title'       => $title,
			'og:description' => $desc,
			'og:url'         => $canon ? $canon : home_url( add_query_arg( array() ) ),
			'og:image'       => $img,
			'og:locale'      => str_replace( '-', '_', get_bloginfo( 'language' ) ),
		);
		foreach ( $og as $k => $v ) {
			if ( $v ) {
				echo '<meta property="' . esc_attr( $k ) . '" content="' . esc_attr( $v ) . '">' . "\n";
			}
		}
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	},
	3
);

/**
 * Print a JSON-LD block.
 *
 * @param array $data Schema.
 */
function wyndwares_jsonld( $data ) {
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}

/**
 * Structured data.
 */
add_action(
	'wp_head',
	function () {
		if ( wyndwares_seo_plugin() && ! is_singular( array( 'wynd_listing', 'wynd_maker' ) ) ) {
			return;
		}
		$city = wyndwares_city();
		$org  = array(
			'@type' => 'Organization',
			'@id'   => home_url( '/#org' ),
			'name'  => get_bloginfo( 'name' ),
			'url'   => home_url( '/' ),
			'logo'  => WYNDWARES_URI . '/assets/img/logo.png',
		);

		if ( is_front_page() ) {
			wyndwares_jsonld(
				array(
					'@context' => 'https://schema.org',
					'@graph'   => array(
						$org,
						array(
							'@type'           => 'WebSite',
							'@id'             => home_url( '/#site' ),
							'url'             => home_url( '/' ),
							'name'            => get_bloginfo( 'name' ),
							'publisher'       => array( '@id' => home_url( '/#org' ) ),
							'potentialAction' => array(
								'@type'       => 'SearchAction',
								'target'      => array(
									'@type'       => 'EntryPoint',
									'urlTemplate' => add_query_arg( 'q', '{search_term_string}', get_post_type_archive_link( 'wynd_listing' ) ? get_post_type_archive_link( 'wynd_listing' ) : home_url( '/listings/' ) ),
								),
								'query-input' => 'required name=search_term_string',
							),
						),
					),
				)
			);
		}

		// Breadcrumbs.
		$crumbs = wyndwares_breadcrumb_items();
		if ( count( $crumbs ) > 1 ) {
			$list = array();
			foreach ( $crumbs as $i => $c ) {
				$list[] = array(
					'@type'    => 'ListItem',
					'position' => $i + 1,
					'name'     => $c[0],
					'item'     => $c[1],
				);
			}
			wyndwares_jsonld(
				array(
					'@context'        => 'https://schema.org',
					'@type'           => 'BreadcrumbList',
					'itemListElement' => $list,
				)
			);
		}

		if ( ! wyndwares_core() ) {
			return;
		}

		// Listings: Product (+ offers, ratings, reviews) or Events for workshops.
		if ( is_singular( 'wynd_listing' ) ) {
			$id    = get_the_ID();
			$d     = wynd_listing_data( $id );
			$maker = $d['maker'];
			$area  = wynd_post_area( $id );
			$imgs  = array();
			if ( has_post_thumbnail( $id ) ) {
				$imgs[] = get_the_post_thumbnail_url( $id, 'large' );
			}
			foreach ( $d['gallery'] as $g ) {
				$u = wp_get_attachment_image_url( $g, 'large' );
				if ( $u ) {
					$imgs[] = $u;
				}
			}
			$seller = $maker ? array(
				'@type' => 'LocalBusiness',
				'name'  => get_the_title( $maker ),
				'url'   => get_permalink( $maker ),
			) : $org;
			$place  = array(
				'@type'   => 'Place',
				'name'    => $d['venue'] ? $d['venue'] : ( $maker ? get_the_title( $maker ) : $city ),
				'address' => array(
					'@type'           => 'PostalAddress',
					'addressLocality' => $area ? $area->name . ', ' . $city : $city,
				),
			);

			if ( 'workshop' === $d['kind'] ) {
				$events = array();
				foreach ( array_slice( $d['sessions'], 0, 6 ) as $s ) {
					$end      = $d['duration'] ? $s['ts'] + $d['duration'] * MINUTE_IN_SECONDS : 0;
					$ev       = array(
						'@context'            => 'https://schema.org',
						'@type'               => 'Event',
						'name'                => get_the_title( $id ),
						'description'         => wp_strip_all_tags( get_the_excerpt( $id ) ),
						'startDate'           => wp_date( 'c', $s['ts'] ),
						'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
						'eventStatus'         => 'https://schema.org/EventScheduled',
						'location'            => $place,
						'image'               => $imgs,
						'organizer'           => $seller,
						'url'                 => get_permalink( $id ),
						'offers'              => array(
							'@type'         => 'Offer',
							'price'         => number_format( $d['price'], 2, '.', '' ),
							'priceCurrency' => wyndwares_currency_code(),
							'availability'  => $s['left'] > 0 ? 'https://schema.org/InStock' : 'https://schema.org/SoldOut',
							'url'           => get_permalink( $id ) . '#request',
							'validFrom'     => get_the_date( 'c', $id ),
						),
					);
					if ( $end ) {
						$ev['endDate'] = wp_date( 'c', $end );
					}
					$events[] = $ev;
				}
				foreach ( $events as $ev ) {
					wyndwares_jsonld( $ev );
				}
				return;
			}

			$avail = 'https://schema.org/InStock';
			if ( 'custom' === $d['kind'] ) {
				$avail = 'https://schema.org/PreOrder';
			} elseif ( null !== $d['stock'] && $d['stock'] < 1 ) {
				$avail = 'https://schema.org/SoldOut';
			} elseif ( null !== $d['stock'] && $d['stock'] <= 2 ) {
				$avail = 'https://schema.org/LimitedAvailability';
			}
			$product = array(
				'@context'    => 'https://schema.org',
				'@type'       => 'Product',
				'name'        => get_the_title( $id ),
				'description' => wp_strip_all_tags( get_the_excerpt( $id ) ),
				'image'       => $imgs,
				'url'         => get_permalink( $id ),
				'sku'         => 'WW-L' . $id,
				'brand'       => array(
					'@type' => 'Brand',
					'name'  => $maker ? get_the_title( $maker ) : get_bloginfo( 'name' ),
				),
			);
			if ( $d['materials'] ) {
				$product['material'] = $d['materials'];
			}
			$craft = wynd_post_craft( $id );
			if ( $craft ) {
				$product['category'] = $craft->name;
			}
			if ( $d['price'] > 0 ) {
				$product['offers'] = array(
					'@type'         => 'Offer',
					'price'         => number_format( $d['price'], 2, '.', '' ),
					'priceCurrency' => wyndwares_currency_code(),
					'availability'  => $avail,
					'itemCondition' => 'https://schema.org/NewCondition',
					'url'           => get_permalink( $id ),
					'seller'        => $seller,
				);
			}
			if ( $d['reviews'] ) {
				$product['aggregateRating'] = array(
					'@type'       => 'AggregateRating',
					'ratingValue' => round( $d['rating'], 1 ),
					'reviewCount' => $d['reviews'],
					'bestRating'  => 5,
					'worstRating' => 1,
				);
				$product['review']          = array();
				foreach ( wynd_get_reviews(
					array(
						'listing' => $id,
						'limit'   => 5,
					)
				) as $c ) {
					$parts               = preg_split( '/\s+/', trim( $c->comment_author ) );
					$product['review'][] = array(
						'@type'         => 'Review',
						'author'        => array(
							'@type' => 'Person',
							'name'  => $parts[0] . ( isset( $parts[1] ) ? ' ' . mb_substr( $parts[1], 0, 1 ) . '.' : '' ),
						),
						'datePublished' => mysql2date( 'Y-m-d', $c->comment_date ),
						'reviewBody'    => wp_strip_all_tags( $c->comment_content ),
						'reviewRating'  => array(
							'@type'       => 'Rating',
							'ratingValue' => (int) get_comment_meta( $c->comment_ID, 'rating', true ),
							'bestRating'  => 5,
						),
					);
				}
			}
			wyndwares_jsonld( $product );
			return;
		}

		// Maker: LocalBusiness.
		if ( is_singular( 'wynd_maker' ) ) {
			$id   = get_the_ID();
			$area = wynd_post_area( $id );
			$biz  = array(
				'@context'    => 'https://schema.org',
				'@type'       => 'LocalBusiness',
				'name'        => get_the_title( $id ),
				'description' => wp_strip_all_tags( (string) get_post_meta( $id, '_wynd_tagline', true ) ),
				'url'         => get_permalink( $id ),
				'address'     => array(
					'@type'           => 'PostalAddress',
					'addressLocality' => $area ? $area->name . ', ' . $city : $city,
				),
				'areaServed'  => $city,
			);
			if ( has_post_thumbnail( $id ) ) {
				$biz['image'] = get_the_post_thumbnail_url( $id, 'large' );
			}
			$n = (int) get_post_meta( $id, '_wynd_rating_count', true );
			if ( $n ) {
				$biz['aggregateRating'] = array(
					'@type'       => 'AggregateRating',
					'ratingValue' => round( (float) get_post_meta( $id, '_wynd_rating_avg', true ), 1 ),
					'reviewCount' => $n,
					'bestRating'  => 5,
				);
			}
			$web = (string) get_post_meta( $id, '_wynd_website', true );
			$ig  = (string) get_post_meta( $id, '_wynd_instagram', true );
			$same = array_filter( array( $web, $ig ? 'https://www.instagram.com/' . $ig . '/' : '' ) );
			if ( $same ) {
				$biz['sameAs'] = array_values( $same );
			}
			wyndwares_jsonld( $biz );
			return;
		}

		// FAQ pages.
		$faq_set = '';
		if ( is_page_template( 'page-templates/template-how.php' ) ) {
			$faq_set = 'how';
		} elseif ( is_page_template( 'page-templates/template-pricing.php' ) ) {
			$faq_set = 'pricing';
		}
		if ( $faq_set ) {
			$qa = array();
			foreach ( wyndwares_faqs( $faq_set ) as $f ) {
				$qa[] = array(
					'@type'          => 'Question',
					'name'           => $f[0],
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => $f[1],
					),
				);
			}
			wyndwares_jsonld(
				array(
					'@context'   => 'https://schema.org',
					'@type'      => 'FAQPage',
					'mainEntity' => $qa,
				)
			);
		}

		// Listing archives: ItemList of the results on this page.
		if ( is_post_type_archive( 'wynd_listing' ) || is_tax( array( 'wynd_craft', 'wynd_area' ) ) ) {
			global $wp_query;
			$items = array();
			foreach ( $wp_query->posts as $i => $p ) {
				$items[] = array(
					'@type'    => 'ListItem',
					'position' => $i + 1,
					'url'      => get_permalink( $p ),
				);
			}
			if ( $items ) {
				wyndwares_jsonld(
					array(
						'@context'        => 'https://schema.org',
						'@type'           => 'ItemList',
						'itemListElement' => $items,
					)
				);
			}
		}
	},
	20
);
