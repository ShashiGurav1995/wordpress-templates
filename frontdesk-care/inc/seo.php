<?php
/** Titles, descriptions, breadcrumbs and structured data. Steps back when a dedicated SEO plugin is active, except for the booking-specific schema. */
defined( 'ABSPATH' ) || exit;

function fdc_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}

function fdc_term_title( $t ) {
	$many = fdc_profile( 'provider' )['many'];
	/* translators: 1: service or providers 2: providers or city */
	return 'fdc_city' === $t->taxonomy ? sprintf( __( '%1$s in %2$s', 'frontdesk-care' ), ucfirst( $many ), $t->name ) : sprintf( __( '%1$s: prices and %2$s', 'frontdesk-care' ), $t->name, $many );
}

add_filter( 'document_title_parts', function ( $p ) {
	if ( fdc_seo_plugin() ) {
		return $p;
	}
	$many = fdc_profile( 'provider' )['many'];
	if ( is_post_type_archive( 'fdc_provider' ) ) {
		/* translators: %s: providers */
		$p['title'] = sprintf( __( 'Find %s: compare prices, reviews and free times', 'frontdesk-care' ), $many );
	} elseif ( is_tax( 'fdc_service' ) ) {
		/* translators: 1: service 2: providers */
		$p['title'] = sprintf( __( '%1$s: price guide, %2$s and booking', 'frontdesk-care' ), get_queried_object()->name, $many );
	} elseif ( is_tax( 'fdc_city' ) ) {
		/* translators: 1: providers 2: city */
		$p['title'] = sprintf( __( '%1$s in %2$s: reviews, prices and online booking', 'frontdesk-care' ), ucfirst( $many ), get_queried_object()->name );
	} elseif ( is_singular( 'fdc_provider' ) ) {
		$c = fdc_first_term( get_the_ID(), 'fdc_city' );
		/* translators: 1: name 2: provider 3: city */
		$p['title'] = sprintf( __( '%1$s, %2$s%3$s: reviews and booking', 'frontdesk-care' ), get_the_title(), fdc_profile( 'provider' )['one'], $c ? ' ' . sprintf( /* translators: %s: city */ __( 'in %s', 'frontdesk-care' ), $c->name ) : '' );
	}
	return $p;
} );

function fdc_description() {
	if ( is_singular() ) {
		$d = has_excerpt() ? get_the_excerpt() : ( is_singular( 'fdc_provider' ) ? fdc_meta( get_the_ID(), 'headline' ) . ' ' . wp_strip_all_tags( get_post_field( 'post_content', get_the_ID() ) ) : '' );
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$d = term_description();
	} elseif ( is_post_type_archive( 'fdc_provider' ) ) {
		/* translators: %s: providers */
		$d = sprintf( __( 'Compare %s by price, reviews, languages and the next free time, then send a booking request online.', 'frontdesk-care' ), fdc_profile( 'provider' )['many'] );
	} else {
		$d = is_front_page() ? get_bloginfo( 'description' ) : '';
	}
	return trim( wp_html_excerpt( wp_strip_all_tags( (string) $d ), 158, '…' ) );
}

add_filter( 'wp_robots', function ( $r ) {
	$pages = (array) get_option( 'fdc_pages', array() );
	$hide  = false;
	foreach ( array( 'my-booking', 'workspace', 'book' ) as $k ) {
		$hide = $hide || ( ! empty( $pages[ $k ] ) && is_page( $pages[ $k ] ) );
	}
	// Sample listings and filtered views never belong in search results.
	$hide = $hide || ( is_singular( array( 'fdc_provider', 'fdc_class' ) ) && fdc_meta( get_the_ID(), 'sample', 0 ) );
	$hide = $hide || ( ( is_post_type_archive( 'fdc_provider' ) || is_tax( array( 'fdc_service', 'fdc_city' ) ) ) && array_diff_key( fdc_filters(), array( 'pg' => 1 ) ) );
	if ( $hide ) {
		$r['noindex'] = true;
		$r['follow']  = true;
	}
	return $r;
} );
add_filter( 'wp_sitemaps_posts_query_args', function ( $a, $type ) {
	if ( in_array( $type, array( 'fdc_provider', 'fdc_class' ), true ) ) {
		$a['meta_query'] = array( 'relation' => 'OR', array( 'key' => '_fdc_sample', 'compare' => 'NOT EXISTS' ), array( 'key' => '_fdc_sample', 'value' => '1', 'compare' => '!=' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	if ( 'page' === $type ) {
		$p                 = (array) get_option( 'fdc_pages', array() );
		$a['post__not_in'] = array_filter( array_map( 'intval', array_intersect_key( $p, array( 'my-booking' => 1, 'workspace' => 1, 'book' => 1 ) ) ) );
	}
	return $a;
}, 10, 2 );

function fdc_crumbs() {
	$c = array( array( __( 'Home', 'frontdesk-care' ), home_url( '/' ) ) );
	$d = array( ucfirst( fdc_profile( 'provider' )['many'] ), get_post_type_archive_link( 'fdc_provider' ) );
	if ( is_post_type_archive( 'fdc_provider' ) ) {
		$c[] = $d;
	} elseif ( is_tax( array( 'fdc_service', 'fdc_city' ) ) ) {
		$c[] = $d;
		$c[] = array( get_queried_object()->name, get_term_link( get_queried_object() ) );
	} elseif ( is_singular( 'fdc_provider' ) ) {
		$c[] = $d;
		$t   = fdc_first_term( get_the_ID(), 'fdc_city' );
		if ( $t ) {
			$c[] = array( $t->name, get_term_link( $t ) );
		}
		$c[] = array( get_the_title(), get_permalink() );
	} elseif ( is_singular( 'fdc_class' ) ) {
		$c[] = array( ucfirst( fdc_profile( 'class' )['many'] ), fdc_page( 'timetable' ) );
		$c[] = array( get_the_title(), get_permalink() );
	} elseif ( is_singular( 'post' ) ) {
		$b = (int) get_option( 'page_for_posts' );
		if ( $b ) {
			$c[] = array( get_the_title( $b ), get_permalink( $b ) );
		}
		$c[] = array( get_the_title(), get_permalink() );
	} elseif ( is_page() && ! is_front_page() ) {
		$c[] = array( get_the_title(), get_permalink() );
	}
	return $c;
}

function fdc_schema() {
	$g    = array();
	$site = home_url( '/' );
	if ( is_front_page() ) {
		$g[] = array( '@type' => 'WebSite', '@id' => $site . '#website', 'url' => $site, 'name' => get_bloginfo( 'name' ), 'description' => get_bloginfo( 'description' ), 'inLanguage' => get_bloginfo( 'language' ) );
	}
	$c = fdc_crumbs();
	if ( count( $c ) > 1 ) {
		$items = array();
		foreach ( $c as $i => $x ) {
			$items[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $x[0], 'item' => $x[1] );
		}
		$g[] = array( '@type' => 'BreadcrumbList', 'itemListElement' => $items );
	}
	if ( is_singular( 'fdc_provider' ) && ! fdc_meta( get_the_ID(), 'sample', 0 ) ) {
		$id   = get_the_ID();
		$city = fdc_first_term( $id, 'fdc_city' );
		$n    = array_filter( array(
			'@type'      => fdc_profile( 'schema' ),
			'@id'        => get_permalink() . '#provider',
			'name'       => get_the_title(),
			'url'        => get_permalink(),
			'description'=> fdc_meta( $id, 'headline' ),
			'image'      => get_the_post_thumbnail_url( $id, 'large' ),
			'telephone'  => fdc_meta( $id, 'phone' ),
			'priceRange' => fdc_meta( $id, 'price' ) ? sprintf( /* translators: %s: price */ __( 'From %s', 'frontdesk-care' ), fdc_price( fdc_meta( $id, 'price' ) ) ) : '',
			'address'    => fdc_meta( $id, 'address' ) ? array_filter( array( '@type' => 'PostalAddress', 'streetAddress' => fdc_meta( $id, 'address' ), 'addressLocality' => $city ? $city->name : '' ) ) : '',
			'knowsLanguage' => array_filter( array_map( 'trim', explode( ',', (string) fdc_meta( $id, 'languages' ) ) ) ),
		) );
		$r = fdc_rating( $id );
		// Only genuine reviews from completed bookings are ever reported.
		if ( $r['real'] ) {
			$n['aggregateRating'] = array( '@type' => 'AggregateRating', 'ratingValue' => $r['real_avg'], 'reviewCount' => $r['real'], 'bestRating' => 5 );
		}
		$g[] = $n;
	}
	if ( is_singular( 'fdc_class' ) && ! fdc_meta( get_the_ID(), 'sample', 0 ) ) {
		$id  = get_the_ID();
		$tz  = wp_timezone();
		foreach ( fdc_class_dates( $id, 3 ) as $d ) {
			$start = new DateTimeImmutable( $d['iso'], $tz );
			$video = 'video' === fdc_meta( $id, 'mode' );
			$g[]   = array(
				'@type'               => 'Event',
				'name'                => get_the_title(),
				'startDate'           => $start->format( 'c' ),
				'endDate'             => $start->modify( '+' . (int) fdc_meta( $id, 'minutes', 60 ) . ' minutes' )->format( 'c' ),
				'eventAttendanceMode' => 'https://schema.org/' . ( $video ? 'OnlineEventAttendanceMode' : 'OfflineEventAttendanceMode' ),
				'location'            => $video ? array( '@type' => 'VirtualLocation', 'url' => get_permalink() ) : array( '@type' => 'Place', 'name' => fdc_meta( $id, 'place' ), 'address' => fdc_meta( $id, 'place' ) ),
				'organizer'           => array( '@type' => 'Person', 'name' => get_the_title( (int) fdc_meta( $id, 'provider', 0 ) ), 'url' => get_permalink( (int) fdc_meta( $id, 'provider', 0 ) ) ),
				'offers'              => array( '@type' => 'Offer', 'price' => (float) fdc_meta( $id, 'price', 0 ), 'priceCurrency' => fdc_currency_code(), 'availability' => 'https://schema.org/' . ( $d['left'] ? 'InStock' : 'SoldOut' ), 'url' => get_permalink() ),
			);
		}
	}
	if ( is_post_type_archive( 'fdc_provider' ) || is_tax( array( 'fdc_service', 'fdc_city' ) ) ) {
		$list = array();
		foreach ( get_posts( array_merge( fdc_directory_args( is_tax() ? array( 'fdc_city' === get_queried_object()->taxonomy ? 'city' : 'service' => get_queried_object()->slug ) : array() ), array( 'numberposts' => 12, 'suppress_filters' => false ) ) ) as $i => $p ) {
			if ( ! fdc_meta( $p->ID, 'sample', 0 ) ) {
				$list[] = array( '@type' => 'ListItem', 'position' => count( $list ) + 1, 'url' => get_permalink( $p ), 'name' => $p->post_title );
			}
		}
		if ( $list ) {
			$g[] = array( '@type' => 'ItemList', 'itemListElement' => $list );
		}
	}
	if ( is_singular() && ! is_singular( array( 'fdc_provider', 'fdc_class' ) ) ) {
		$qa = array();
		$walk = function ( $blocks ) use ( &$walk, &$qa ) {
			foreach ( $blocks as $b ) {
				if ( 'core/details' === $b['blockName'] && preg_match( '#<summary>(.*?)</summary>#s', $b['innerHTML'], $m ) ) {
					$a = '';
					foreach ( $b['innerBlocks'] as $x ) {
						$a .= render_block( $x );
					}
					$qa[] = array( '@type' => 'Question', 'name' => wp_strip_all_tags( $m[1] ), 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => trim( wp_strip_all_tags( $a ) ) ) );
				} elseif ( $b['innerBlocks'] ) {
					$walk( $b['innerBlocks'] );
				}
			}
		};
		$walk( parse_blocks( get_post_field( 'post_content', get_the_ID() ) ) );
		if ( $qa ) {
			$g[] = array( '@type' => 'FAQPage', 'mainEntity' => $qa );
		}
	}
	if ( is_singular( 'post' ) && ! fdc_seo_plugin() ) {
		$g[] = array_filter( array( '@type' => 'Article', 'headline' => get_the_title(), 'description' => fdc_description(), 'image' => get_the_post_thumbnail_url( null, 'large' ), 'datePublished' => get_the_date( 'c' ), 'dateModified' => get_the_modified_date( 'c' ), 'mainEntityOfPage' => get_permalink(), 'author' => array( '@type' => 'Organization', 'name' => get_bloginfo( 'name' ), 'url' => $site ) ) );
	}
	return $g;
}
function fdc_currency_code() {
	$m = array( '$' => 'USD', '£' => 'GBP', '€' => 'EUR', '₹' => 'INR' );
	$s = fdc_setting( 'currency' );
	return isset( $m[ $s ] ) ? $m[ $s ] : $s;
}

add_action( 'wp_head', function () {
	if ( ! fdc_seo_plugin() ) {
		$d = fdc_description();
		$t = wp_get_document_title();
		if ( $d ) {
			echo '<meta name="description" content="' . esc_attr( $d ) . '">' . "\n";
		}
		if ( ! is_singular() && ( is_tax() || is_post_type_archive() ) ) {
			echo '<link rel="canonical" href="' . esc_url( is_tax() ? get_term_link( get_queried_object() ) : get_post_type_archive_link( get_query_var( 'post_type' ) ) ) . '">' . "\n";
		}
		echo '<meta property="og:title" content="' . esc_attr( $t ) . '"><meta property="og:type" content="' . ( is_singular( 'post' ) ? 'article' : 'website' ) . '"><meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">';
		echo $d ? '<meta property="og:description" content="' . esc_attr( $d ) . '">' : '';
		$img = is_singular() && has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'large' ) : get_theme_file_uri( 'screenshot.png' );
		echo '<meta property="og:image" content="' . esc_url( $img ) . '"><meta name="twitter:card" content="summary_large_image">' . "\n";
	}
	$g = fdc_schema();
	if ( $g ) {
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $g ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . '</script>' . "\n"; // phpcs:ignore
	}
}, 5 );
