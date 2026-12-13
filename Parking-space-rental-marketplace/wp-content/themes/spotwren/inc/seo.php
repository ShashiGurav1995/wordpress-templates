<?php
/**
 * Titles, descriptions, robots, Open Graph and structured data.
 *
 * Disable with add_filter( 'spotwren_seo', '__return_false' ) when an SEO plugin is active.
 *
 * @package Spotwren
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether theme SEO output is enabled.
 *
 * @return bool
 */
function spotwren_seo_on() {
	return function_exists( 'spw_setting' ) && apply_filters( 'spotwren_seo', ! defined( 'WPSEO_VERSION' ) && ! class_exists( 'RankMath' ) );
}

/**
 * FAQ content shared by templates and FAQPage schema.
 *
 * @param string $set how|host|pricing.
 * @return array<int,array{0:string,1:string}>
 */
function spotwren_faqs( $set ) {
	$fee  = function_exists( 'spw_setting' ) ? (float) spw_setting( 'driver_fee_pct' ) : 10;
	$host = function_exists( 'spw_setting' ) ? (float) spw_setting( 'host_fee_pct' ) : 15;
	$sets = array(
		'how'     => array(
			array( __( 'How does booking a parking space work?', 'spotwren' ), __( 'Search by neighborhood and date, choose hourly, daily or monthly, and check out with your vehicle and plate. Instant-book spaces confirm straight away. For other spaces, the host accepts or declines before your start time. The exact address and access instructions appear in your bookings once confirmed.', 'spotwren' ) ),
			array( __( 'What does it cost?', 'spotwren' ), sprintf( /* translators: %s: percent */ __( 'You pay the host’s rate plus a %s%% service fee, shown before you book. There are no hidden extras.', 'spotwren' ), number_format_i18n( $fee ) ) ),
			array( __( 'Can I cancel?', 'spotwren' ), __( 'Each space shows its policy: Flexible (free until 1 hour before), Moderate (24 hours) or Strict (3 days, 7 for monthly). You can cancel from My bookings at any time before the start.', 'spotwren' ) ),
			array( __( 'Can I message the host before booking?', 'spotwren' ), __( 'Yes. Use “Ask the host” on any space page to check clearance, access or event-day timing. Keep conversations on Parkluma so moderators can help if something goes wrong.', 'spotwren' ) ),
			array( __( 'How are reviews checked?', 'spotwren' ), __( 'Only drivers with a completed booking can review, once per booking. Every review is moderated before it appears and counts toward ratings.', 'spotwren' ) ),
		),
		'host'    => array(
			array( __( 'What can I list?', 'spotwren' ), __( 'Driveways, private garages, alley parking pads, carports, deeded stalls in garage decks, small lots and motorcycle bays that you own or have written permission to rent.', 'spotwren' ) ),
			array( __( 'How much do hosts keep?', 'spotwren' ), sprintf( /* translators: %s: percent */ __( 'You keep the booking subtotal minus a %s%% commission. The listing form shows what you keep for each rate as you type.', 'spotwren' ), number_format_i18n( $host ) ) ),
			array( __( 'Do I have to accept every booking?', 'spotwren' ), __( 'No. Switch instant book off and you approve each request. With instant book on, drivers are confirmed whenever a bay is free.', 'spotwren' ) ),
			array( __( 'How does approval work?', 'spotwren' ), __( 'A moderator reviews every new listing and every edit before it appears in search. Hosts can also request a manual identity check for the verified badge.', 'spotwren' ) ),
		),
		'pricing' => array(
			array( __( 'How much does parking cost in Chicago?', 'spotwren' ), __( 'On Parkluma, hourly bays usually cost $5–$14, daily bookings $18–$45 and monthly spaces $130–$360, depending on the neighborhood, cover and access. The table above is updated from live listings.', 'spotwren' ) ),
			array( __( 'Is monthly parking cheaper than daily?', 'spotwren' ), __( 'If you park more than seven or eight days a month, a monthly bay is usually cheaper than paying daily. Downtown, the gap is larger.', 'spotwren' ) ),
			array( __( 'Why are event days more expensive nearby?', 'spotwren' ), __( 'Demand near Wrigley Field, Soldier Field and Rate Field spikes on game and concert days. Book early, or choose a space a few blocks further out for a lower rate and a quicker exit.', 'spotwren' ) ),
		),
	);
	return $sets[ $set ] ?? array();
}

/**
 * Description for the current view.
 *
 * @return string
 */
function spotwren_meta_description() {
	$city = function_exists( 'spw_setting' ) ? spw_setting( 'city' ) : 'Chicago';
	if ( is_front_page() ) {
		/* translators: %s: city */
		return sprintf( __( 'Rent a private parking space in %s by the hour, day or month. Book driveways, garages and EV bays from verified local hosts, or earn by listing yours.', 'spotwren' ), $city );
	}
	if ( is_singular( 'spw_space' ) ) {
		$id    = get_queried_object_id();
		$d     = spw_space_data( $id );
		$price = spw_headline_price( $id );
		$bits  = array( $d['type'] . ' in ' . $d['area'] . ' (' . $d['cross'] . ')' );
		if ( $price ) {
			/* translators: 1: price, 2: unit */
			$bits[] = sprintf( __( 'from %1$s per %2$s', 'spotwren' ), spw_money( $price['amount'] ), $price['unit'] );
		}
		if ( $d['reviews'] ) {
			/* translators: 1: rating, 2: count */
			$bits[] = sprintf( __( 'rated %1$s from %2$d reviews', 'spotwren' ), number_format_i18n( $d['rating'], 1 ), $d['reviews'] );
		}
		return implode( ', ', $bits ) . '. ' . wp_trim_words( get_the_excerpt( $id ), 18, '…' );
	}
	if ( is_tax( 'spw_area' ) ) {
		$t = get_queried_object();
		$a = spw_areas()[ $t->slug ] ?? null;
		/* translators: 1: area, 2: landmark */
		return $a ? sprintf( __( 'Book parking in %1$s near %2$s. %3$s Compare hourly, daily and monthly prices and reviews.', 'spotwren' ), $t->name, $a['landmark'], $a['blurb'] ) : wp_strip_all_tags( term_description() );
	}
	if ( is_tax( 'spw_type' ) ) {
		/* translators: 1: type, 2: city */
		return sprintf( __( 'Find a %1$s to rent in %2$s. Compare prices, access hours and verified reviews, then book instantly or send a request.', 'spotwren' ), strtolower( single_term_title( '', false ) ), $city );
	}
	if ( is_post_type_archive( 'spw_space' ) ) {
		/* translators: %s: city */
		return sprintf( __( 'Search private parking spaces in %s. Filter by neighborhood, date, price, EV charging, covered and 24/7 access, and see each space on the map.', 'spotwren' ), $city );
	}
	if ( is_author() ) {
		$u = get_queried_object();
		/* translators: 1: host, 2: city */
		return sprintf( __( '%1$s rents parking spaces in %2$s on Parkluma. See their spaces, ratings and reviews.', 'spotwren' ), $u->display_name, $city );
	}
	if ( is_page() ) {
		$map = array(
			'join' => __( 'Create an account to book parking or list your own space for rent.', 'spotwren' ),
			'account' => __( 'Sign in to manage parking reservations, host listings, and messages.', 'spotwren' ),
			'pricing' => sprintf( /* translators: %s: city */ __( 'What parking costs in %s by neighborhood: typical hourly, daily and monthly rates from live listings, plus tips for event days and commuting.', 'spotwren' ), $city ),
			'reviews' => __( 'Read verified reviews of private parking spaces and hosts. Every review comes from a completed booking and is moderated.', 'spotwren' ),
			'how'     => __( 'How to book a private parking space: search, compare, reserve and park. Learn about fees, cancellation, messaging and protected bookings.', 'spotwren' ),
			'host'    => sprintf( /* translators: %s: city */ __( 'Rent out your driveway, garage or parking bay in %s. Set your own prices and hours, approve requests or use instant book, and get paid for empty space.', 'spotwren' ), $city ),
			'compare' => __( 'Compare parking spaces side by side: prices, access, features and reviews.', 'spotwren' ),
		);
		foreach ( $map as $key => $text ) {
			if ( spw_is_page( $key ) ) {
				return $text;
			}
		}
	}
	if ( is_singular() ) {
		return wp_trim_words( get_the_excerpt(), 28, '…' );
	}
	return get_bloginfo( 'description' );
}

/**
 * Title parts.
 */
add_filter(
	'document_title_parts',
	function ( $parts ) {
		if ( ! spotwren_seo_on() ) {
			return $parts;
		}
		$city = spw_setting( 'city' );
		$year = wp_date( 'Y' );
		if ( is_front_page() ) {
			/* translators: %s: city */
			$parts['title'] = sprintf( __( '%s parking space rentals | Book hourly, daily or monthly', 'spotwren' ), $city );
			$parts['site'] = get_bloginfo( 'name' );
			unset( $parts['tagline'] );
		} elseif ( spw_is_page( 'compare' ) ) {
			$parts['title'] = sprintf( __( 'Compare %s parking spaces, rates and reviews', 'spotwren' ), $city );
		} elseif ( spw_is_page( 'join' ) ) {
			$parts['title'] = __( 'Create a driver or host account', 'spotwren' );
		} elseif ( is_singular( 'spw_space' ) ) {
			$id    = get_queried_object_id();
			$d     = spw_space_data( $id );
			$price = spw_headline_price( $id );
			$parts['title'] = get_the_title( $id ) . ' · ' . $d['area'] . ( $price ? ' · ' . spw_money( $price['amount'] ) . '/' . $price['unit'] : '' );
		} elseif ( is_tax( 'spw_area' ) ) {
			$t = get_queried_object();
			$a = spw_areas()[ $t->slug ] ?? null;
			/* translators: 1: landmark, 2: area */
			$parts['title'] = $a ? sprintf( __( 'Parking near %1$s: %2$s driveways and garages', 'spotwren' ), ucfirst( str_replace( 'the ', '', $a['landmark'] ) ), $t->name ) : $t->name;
		} elseif ( is_tax( 'spw_type' ) ) {
			/* translators: 1: type, 2: city */
			$parts['title'] = sprintf( __( '%1$s parking for rent in %2$s', 'spotwren' ), single_term_title( '', false ), $city );
		} elseif ( is_post_type_archive( 'spw_space' ) ) {
			/* translators: %s: city */
			$parts['title'] = sprintf( __( 'Find parking in %s: driveways, garages and EV bays', 'spotwren' ), $city );
		} elseif ( is_page() && spw_is_page( 'pricing' ) ) {
			/* translators: 1: city, 2: year */
			$parts['title'] = sprintf( __( '%1$s parking prices by neighborhood (%2$s)', 'spotwren' ), $city, $year );
		} elseif ( is_page() && spw_is_page( 'reviews' ) ) {
			/* translators: %s: city */
			$parts['title'] = sprintf( __( '%s parking space reviews from verified bookings', 'spotwren' ), $city );
		} elseif ( is_author() ) {
			/* translators: %s: host */
			$parts['title'] = sprintf( __( '%s, parking host', 'spotwren' ), get_queried_object()->display_name );
		}
		return $parts;
	}
);

/**
 * Robots: keep private, personal and filtered views out of the index.
 */
add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( ! function_exists( 'spw_is_page' ) ) {
			return $robots;
		}
		$private = spw_is_page( 'account' ) || spw_is_page( 'join' ) || spw_is_page( 'saved' ) || ( spw_is_page( 'compare' ) && isset( $_GET['ids'] ) );
		$filter  = ( is_post_type_archive( 'spw_space' ) || is_tax( array( 'spw_area', 'spw_type' ) ) ) && spotwren_is_filtered();
		$demo    = is_singular( 'spw_space' ) && spw_is_demo( get_queried_object_id() );
		$dhost   = is_author() && get_user_meta( get_queried_object_id(), 'spw_demo', true );
		if ( $private || $filter || $demo || $dhost ) {
			$robots['noindex'] = true;
			if ( empty( $robots['nofollow'] ) ) {
				$robots['follow'] = true;
			}
			unset( $robots['max-image-preview'] );
		}
		return $robots;
	}
);

/**
 * Description, canonical and social tags.
 */
add_action(
	'wp_head',
	function () {
		if ( ! spotwren_seo_on() ) {
			return;
		}
		$desc = wp_strip_all_tags( spotwren_meta_description() );
		$url  = is_singular() ? get_permalink() : strtok( spotwren_current_url(), '?' );
		if ( ( is_post_type_archive( 'spw_space' ) || is_tax() || is_author() ) ) {
			$paged = (int) get_query_var( 'paged' );
			$base  = is_tax() ? get_term_link( get_queried_object() ) : ( is_author() ? get_author_posts_url( get_queried_object_id() ) : get_post_type_archive_link( 'spw_space' ) );
			$url   = $paged > 1 ? trailingslashit( $base ) . 'page/' . $paged . '/' : $base;
			echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
		}
		$img = '';
		if ( is_singular() && has_post_thumbnail() ) {
			$img = get_the_post_thumbnail_url( null, 'spw-wide' );
		} elseif ( is_front_page() || ! $img ) {
			$first = get_posts( array( 'post_type' => 'spw_space', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_spw_reviews', 'orderby' => 'meta_value_num' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
			$img   = $first ? get_the_post_thumbnail_url( $first[0], 'spw-wide' ) : '';
		}
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
		printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
		printf( '<meta property="og:type" content="%s">' . "\n", is_singular( 'post' ) ? 'article' : 'website' );
		printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( wp_get_document_title() ) );
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
		printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
		printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( get_locale() ) );
		if ( $img ) {
			printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $img ) );
		}
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	},
	3
);

/**
 * JSON-LD graph.
 */
add_action(
	'wp_footer',
	function () {
		if ( ! spotwren_seo_on() ) {
			return;
		}
		$home  = home_url( '/' );
		$city  = spw_setting( 'city' );
		$graph = array(
			array(
				'@type' => 'Organization',
				'@id'   => $home . '#org',
				'name'  => get_bloginfo( 'name' ),
				'url'   => $home,
				'logo'  => get_template_directory_uri() . '/assets/img/mark.svg',
			),
		);
		if ( is_front_page() ) {
			$graph[] = array(
				'@type'           => 'WebSite',
				'@id'             => $home . '#site',
				'url'             => $home,
				'name'            => get_bloginfo( 'name' ),
				'publisher'       => array( '@id' => $home . '#org' ),
				'potentialAction' => array(
					'@type'       => 'SearchAction',
					'target'      => add_query_arg( 'q', '{search_term_string}', get_post_type_archive_link( 'spw_space' ) ),
					'query-input' => 'required name=search_term_string',
				),
			);
		}
		$crumbs = spotwren_crumbs();
		if ( count( $crumbs ) > 1 ) {
			$graph[] = array(
				'@type'           => 'BreadcrumbList',
				'itemListElement' => array_map(
					fn( $c, $i ) => array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => wp_strip_all_tags( $c[0] ), 'item' => is_wp_error( $c[1] ) ? $home : $c[1] ),
					$crumbs,
					array_keys( $crumbs )
				),
			);
		}
		if ( is_singular( 'spw_space' ) && ! spw_is_demo( get_queried_object_id() ) ) {
			$id    = get_queried_object_id();
			$d     = spw_space_data( $id );
			$host  = get_userdata( $d['host'] );
			$units = array( 'hourly' => 'HUR', 'daily' => 'DAY', 'monthly' => 'MON' );
			$place = array(
				'@type'   => 'ParkingFacility',
				'@id'     => get_permalink( $id ) . '#place',
				'name'    => $d['title'],
				'image'   => $d['image'],
				'address' => array( '@type' => 'PostalAddress', 'addressLocality' => $city, 'addressRegion' => 'IL', 'addressCountry' => 'US', 'streetAddress' => $d['cross'] ),
				'geo'     => array( '@type' => 'GeoCoordinates', 'latitude' => round( $d['lat'], 3 ), 'longitude' => round( $d['lng'], 3 ) ),
			);
			if ( $d['reviews'] ) {
				$place['aggregateRating'] = array( '@type' => 'AggregateRating', 'ratingValue' => $d['rating'], 'reviewCount' => $d['reviews'], 'bestRating' => 5 );
				$place['review']          = array_map(
					fn( $r ) => array(
						'@type'         => 'Review',
						'reviewRating'  => array( '@type' => 'Rating', 'ratingValue' => (int) $r->rating, 'bestRating' => 5 ),
						'author'        => array( '@type' => 'Person', 'name' => ( $u = get_userdata( (int) $r->driver_id ) ) ? $u->display_name : 'Driver' ),
						'datePublished' => substr( $r->created_at, 0, 10 ),
						'reviewBody'    => $r->body,
					),
					spw_reviews( array( 'space_id' => $id, 'limit' => 5 ) )
				);
			}
			$graph[] = $place;
			$graph[] = array(
				'@type'       => 'Service',
				'serviceType' => 'Parking space rental',
				'name'        => $d['title'],
				'description' => wp_strip_all_tags( get_the_excerpt( $id ) ),
				'areaServed'  => array( '@type' => 'Place', 'name' => $d['area'] . ', ' . $city ),
				'location'    => array( '@id' => get_permalink( $id ) . '#place' ),
				'provider'    => array( '@type' => 'Person', 'name' => $host ? $host->display_name : '', 'url' => $host ? get_author_posts_url( $host->ID ) : '' ),
				'offers'      => array_values(
					array_map(
						fn( $m, $v ) => array(
							'@type'              => 'Offer',
							'price'              => $v,
							'priceCurrency'      => spw_setting( 'currency_code' ),
							'availability'       => 'https://schema.org/InStock',
							'url'                => get_permalink( $id ),
							'priceSpecification' => array( '@type' => 'UnitPriceSpecification', 'price' => $v, 'priceCurrency' => spw_setting( 'currency_code' ), 'unitCode' => $units[ $m ] ),
						),
						array_keys( $d['rates'] ),
						$d['rates']
					)
				),
			);
		}
		if ( is_tax( 'spw_area' ) || is_post_type_archive( 'spw_space' ) ) {
			global $wp_query;
			$graph[] = array(
				'@type'           => 'ItemList',
				'itemListElement' => array_map( fn( $p, $i ) => array( '@type' => 'ListItem', 'position' => $i + 1, 'url' => get_permalink( $p ) ), $wp_query->posts, array_keys( $wp_query->posts ) ),
			);
		}
		$faq = is_page() ? ( spw_is_page( 'how' ) ? 'how' : ( spw_is_page( 'host' ) ? 'host' : ( spw_is_page( 'pricing' ) ? 'pricing' : '' ) ) ) : '';
		if ( $faq ) {
			$graph[] = array(
				'@type'      => 'FAQPage',
				'mainEntity' => array_map( fn( $q ) => array( '@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $q[1] ) ), spotwren_faqs( $faq ) ),
			);
		}
		if ( is_singular( 'post' ) ) {
			$graph[] = array(
				'@type'         => 'Article',
				'headline'      => get_the_title(),
				'datePublished' => get_the_date( 'c' ),
				'dateModified'  => get_the_modified_date( 'c' ),
				'image'         => get_the_post_thumbnail_url( null, 'spw-wide' ),
				'author'        => array( '@id' => $home . '#org' ),
				'publisher'     => array( '@id' => $home . '#org' ),
			);
		}
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	},
	30
);
