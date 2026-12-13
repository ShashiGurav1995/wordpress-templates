<?php
/**
 * Template helpers: icons, cards, map, price statistics.
 *
 * @package Spotwren
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Inline stroke icon.
 *
 * @param string $name Icon.
 * @return string
 */
function spotwren_icon( $name ) {
	$p = array(
		'heart'   => '<path d="M12 21 3.7 12.8C-1 7.8 5.8.1 11 5.1l1 1 1-1c5.2-5 12 2.7 7.3 7.7Z"/>',
		'plus'    => '<path d="M12 5v14M5 12h14"/>',
		'down'    => '<path d="m6 9 6 6 6-6"/>',
		'next'    => '<path d="m9 6 6 6-6 6"/>',
		'user'    => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/>',
		'menu'    => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'check'   => '<path d="M5 12.5 10 17l9-10"/>',
		'shield'  => '<path d="M12 3 5 6v5c0 4.5 3 8.3 7 10 4-1.7 7-5.5 7-10V6z"/><path d="m9 12 2 2 4-4"/>',
		'bolt'    => '<path d="M13 2 4 14h7l-1 8 9-12h-7z"/>',
		'star'    => '<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/>',
		'pin'     => '<path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'clock'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'calendar' => '<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 10h18M8 3v4M16 3v4"/>',
		'car'     => '<path d="M5 17h14M6 17l1.5-5.5A2 2 0 0 1 9.4 10h5.2a2 2 0 0 1 1.9 1.5L18 17M7 17v2M17 17v2"/>',
		'chat'    => '<path d="M4 5h16v11H9l-5 4z"/>',
		'arrow'   => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'covered' => '<path d="M3 11 12 5l9 6"/><path d="M6 10v9M18 10v9"/><path d="M8 17h8"/>',
		'ev-charger' => '<path d="M13 2 4 14h7l-1 8 9-12h-7z"/>',
		'gated'   => '<path d="M4 21V7M20 21V7M4 10h16M4 15h16M9 10v11M15 10v11"/>',
		'24-7'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'cctv'    => '<path d="M3 8l13-4 2 6-13 4z"/><path d="M8 13l1 4H5M18 10l3 1"/>',
		'well-lit' => '<path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-4 10.5c.7.7 1 1.5 1 2.5h6c0-1 .3-1.8 1-2.5A6 6 0 0 0 12 3z"/>',
		'keyless' => '<rect x="5" y="3" width="14" height="18" rx="3"/><path d="M9 8h.01M12 8h.01M15 8h.01M9 12h.01M12 12h.01M15 12h.01M12 16h.01"/>',
		'in-out'  => '<path d="M4 9h13l-3-3M20 15H7l3 3"/>',
		'tall-ok' => '<path d="M12 3v18M8 7l4-4 4 4M8 17l4 4 4-4"/>',
		'search'  => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
		'filter'  => '<path d="M4 6h16M7 12h10M10 18h4"/>',
	);
	return '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . ( $p[ $name ] ?? '' ) . '</svg>';
}

/**
 * Current URL.
 *
 * @return string
 */
function spotwren_current_url() {
	$host = isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '';
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
	return ( is_ssl() ? 'https://' : 'http://' ) . $host . $uri;
}

/**
 * Space card.
 *
 * @param int    $id   Space.
 * @param string $mode Preferred price mode.
 */
function spotwren_space_card( $id, $mode = '' ) {
	if ( ! function_exists( 'spw_space_data' ) ) {
		return;
	}
	$d     = spw_space_data( $id );
	$price = spw_headline_price( $id, $mode );
	$host  = $d['host'];
	?>
	<article class="card space-card" data-reveal data-pin-id="<?php echo (int) $id; ?>">
		<div class="card__media">
			<?php
			if ( has_post_thumbnail( $id ) ) {
				echo get_the_post_thumbnail( $id, 'spw-card', array( 'loading' => 'lazy', 'sizes' => '(max-width: 640px) 100vw, 400px' ) );
			}
			?>
			<div class="card__badges">
				<?php if ( $d['instant'] ) : ?><span class="badge badge--instant"><?php echo spotwren_icon( 'bolt' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Instant book', 'spotwren' ); ?></span><?php endif; ?>
				<?php if ( ! $d['instant'] && spw_is_top_host( $host ) ) : ?><span class="badge badge--top"><?php esc_html_e( 'Top host', 'spotwren' ); ?></span><?php endif; ?>
			</div>
			<button type="button" class="save" data-save="<?php echo (int) $id; ?>" aria-pressed="false" aria-label="<?php /* translators: %s: title */ echo esc_attr( sprintf( __( 'Save %s', 'spotwren' ), $d['title'] ) ); ?>"><?php echo spotwren_icon( 'heart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		</div>
		<div class="card__body">
			<div class="card__meta"><span><?php echo esc_html( $d['type'] ); ?></span><span><?php echo esc_html( $d['area'] ); ?></span></div>
			<h3 class="card__title"><a href="<?php echo esc_url( spotwren_booking_link( $d['url'] ) ); ?>"><?php echo esc_html( $d['title'] ); ?></a></h3>
			<p class="muted" style="margin:0;font-size:.9rem"><?php echo esc_html( $d['cross'] ); ?></p>
			<?php if ( $d['features'] ) : ?>
				<div class="feats"><?php foreach ( array_slice( $d['features'], 0, 3 ) as $f ) : ?><span class="feat"><?php echo esc_html( $f ); ?></span><?php endforeach; ?></div>
			<?php endif; ?>
			<div class="card__foot">
				<div>
					<?php if ( $price ) : ?>
						<span class="price"><?php echo esc_html( spw_money( $price['amount'] ) ); ?> <small>/ <?php echo esc_html( $price['unit'] ); ?></small></span>
					<?php endif; ?>
					<?php if ( $d['reviews'] ) : ?>
						<div class="rating"><?php echo spotwren_icon( 'star' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( number_format_i18n( $d['rating'], 2 ) ); ?> <small>(<?php echo (int) $d['reviews']; ?>)</small></div>
					<?php else : ?>
						<div class="rating"><small><?php esc_html_e( 'New listing', 'spotwren' ); ?></small></div>
					<?php endif; ?>
				</div>
				<button type="button" class="cmp-toggle" data-compare="<?php echo (int) $id; ?>" aria-pressed="false"><?php esc_html_e( 'Compare', 'spotwren' ); ?></button>
			</div>
		</div>
	</article>
	<?php
}

/**
 * Projection bounds for the schematic Chicago map.
 *
 * @return array
 */
function spotwren_map_bounds() {
	return array( 'n' => 41.99, 's' => 41.78, 'w' => -87.735, 'e' => -87.565, 'W' => 300, 'H' => 527 );
}

/**
 * Project lat/lng to map coordinates.
 *
 * @param float $lat Lat.
 * @param float $lng Lng.
 * @return array{0:float,1:float}
 */
function spotwren_project( $lat, $lng ) {
	$b = spotwren_map_bounds();
	return array(
		round( ( $lng - $b['w'] ) / ( $b['e'] - $b['w'] ) * $b['W'], 1 ),
		round( ( $b['n'] - $lat ) / ( $b['n'] - $b['s'] ) * $b['H'], 1 ),
	);
}

/**
 * Schematic map of Chicago with area labels and space pins.
 *
 * @param int[] $ids  Spaces to pin.
 * @param array $args here (int) highlight, labels (bool), link_areas (bool).
 */
function spotwren_map( $ids, $args = array() ) {
	if ( ! function_exists( 'spw_areas' ) ) {
		return;
	}
	$args  = wp_parse_args( $args, array( 'here' => 0, 'labels' => true, 'link_areas' => false, 'label' => __( 'Map of parking spaces in Chicago', 'spotwren' ) ) );
	$b     = spotwren_map_bounds();
	$shore = array( array( 41.99, -87.652 ), array( 41.975, -87.646 ), array( 41.955, -87.638 ), array( 41.935, -87.630 ), array( 41.915, -87.624 ), array( 41.900, -87.616 ), array( 41.888, -87.611 ), array( 41.872, -87.613 ), array( 41.857, -87.610 ), array( 41.845, -87.605 ), array( 41.830, -87.600 ), array( 41.815, -87.588 ), array( 41.800, -87.578 ), array( 41.78, -87.571 ) );
	$lake  = 'M' . $b['W'] . ',0 ';
	foreach ( $shore as $pt ) {
		list( $x, $y ) = spotwren_project( $pt[0], $pt[1] );
		$lake         .= "L{$x},{$y} ";
	}
	$lake .= 'L' . $b['W'] . ',' . $b['H'] . ' Z';
	$river = array(
		array( array( 41.8887, -87.6125 ), array( 41.8885, -87.6372 ), array( 41.8935, -87.6420 ), array( 41.9040, -87.6500 ), array( 41.9180, -87.6560 ), array( 41.9330, -87.6700 ), array( 41.9500, -87.6850 ), array( 41.9750, -87.6950 ), array( 41.99, -87.700 ) ),
		array( array( 41.8885, -87.6372 ), array( 41.8730, -87.6375 ), array( 41.8600, -87.6340 ), array( 41.8500, -87.6400 ), array( 41.8440, -87.6600 ), array( 41.8380, -87.6900 ), array( 41.8300, -87.735 ) ),
	);
	?>
	<div class="map" data-map>
		<svg viewBox="0 0 <?php echo (int) $b['W']; ?> <?php echo (int) $b['H']; ?>" role="img" aria-label="<?php echo esc_attr( $args['label'] ); ?>">
			<rect class="land" width="100%" height="100%"/>
			<g class="grid-l">
				<?php for ( $x = 10; $x < $b['W']; $x += 22 ) : ?><line x1="<?php echo (int) $x; ?>" y1="0" x2="<?php echo (int) $x; ?>" y2="<?php echo (int) $b['H']; ?>"/><?php endfor; ?>
				<?php for ( $y = 10; $y < $b['H']; $y += 22 ) : ?><line x1="0" y1="<?php echo (int) $y; ?>" x2="<?php echo (int) $b['W']; ?>" y2="<?php echo (int) $y; ?>"/><?php endfor; ?>
			</g>
			<path class="lake" d="<?php echo esc_attr( $lake ); ?>"/>
			<?php foreach ( $river as $line ) : ?>
				<polyline class="river" points="<?php echo esc_attr( implode( ' ', array_map( fn( $p ) => implode( ',', spotwren_project( $p[0], $p[1] ) ), $line ) ) ); ?>"/>
			<?php endforeach; ?>
			<text x="<?php echo (int) ( $b['W'] - 30 ); ?>" y="150" class="area-label" style="fill:#7f9fab" transform="rotate(90 <?php echo (int) ( $b['W'] - 30 ); ?> 150)"><?php esc_html_e( 'Lake Michigan', 'spotwren' ); ?></text>
			<?php
			if ( $args['labels'] ) :
				foreach ( spw_areas() as $slug => $a ) :
					list( $x, $y ) = spotwren_project( $a['lat'], $a['lng'] );
					$link          = $args['link_areas'] ? get_term_link( $slug, 'spw_area' ) : '';
					?>
					<g class="area" data-area="<?php echo esc_attr( $slug ); ?>">
						<?php if ( $link && ! is_wp_error( $link ) ) : ?><a href="<?php echo esc_url( $link ); ?>"><?php endif; ?>
						<circle class="area-dot" cx="<?php echo esc_attr( $x ); ?>" cy="<?php echo esc_attr( $y ); ?>" r="16" opacity=".35"/>
						<text class="area-label" x="<?php echo esc_attr( $x ); ?>" y="<?php echo esc_attr( $y + 26 ); ?>"><?php echo esc_html( $a['name'] ); ?></text>
						<?php if ( $link && ! is_wp_error( $link ) ) : ?></a><?php endif; ?>
					</g>
					<?php
				endforeach;
			endif;
			foreach ( $ids as $i => $id ) :
				$d             = spw_space_data( $id );
				list( $x, $y ) = spotwren_project( $d['lat'], $d['lng'] );
				$price         = spw_headline_price( $id, spotwren_filters()['mode'] );
				$label         = $price ? spw_money( $price['amount'] ) : '';
				$w             = max( 22, 6 + strlen( $label ) * 4.4 );
				?>
				<a class="pin <?php echo (int) $args['here'] === (int) $id ? 'pin--here is-hot' : ''; ?>" href="<?php echo esc_url( spotwren_booking_link( $d['url'] ) ); ?>" data-pin="<?php echo (int) $id; ?>" style="--i:<?php echo (int) $i; ?>" aria-label="<?php echo esc_attr( $d['title'] . ', ' . $label ); ?>">
					<g transform="translate(<?php echo esc_attr( $x ); ?> <?php echo esc_attr( $y ); ?>)">
						<circle class="halo" r="5"/>
						<rect x="<?php echo esc_attr( -$w / 2 ); ?>" y="-17" width="<?php echo esc_attr( $w ); ?>" height="12" rx="6"/>
						<text y="-8.6"><?php echo esc_html( $label ); ?></text>
						<circle r="3"/>
					</g>
				</a>
			<?php endforeach; ?>
		</svg>
		<span class="map__note"><?php esc_html_e( 'Pins show approximate locations', 'spotwren' ); ?></span>
	</div>
	<?php
}

/**
 * Price statistics by area from published spaces (cached for an hour).
 *
 * @return array<string,array>
 */
function spotwren_area_prices() {
	$cached = get_transient( 'spotwren_area_prices' );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	$out = array();
	foreach ( spw_areas() as $slug => $a ) {
		$ids = get_posts( array( 'post_type' => 'spw_space', 'fields' => 'ids', 'numberposts' => 200, 'tax_query' => array( array( 'taxonomy' => 'spw_area', 'field' => 'slug', 'terms' => $slug ) ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		$row = array( 'name' => $a['name'], 'slug' => $slug, 'count' => count( $ids ), 'landmark' => $a['landmark'] );
		foreach ( array_keys( spw_modes() ) as $mode ) {
			$vals = array_values( array_filter( array_map( fn( $id ) => (float) get_post_meta( $id, spw_modes()[ $mode ]['meta'], true ), $ids ) ) );
			sort( $vals );
			$row[ $mode ] = $vals ? array( 'min' => $vals[0], 'avg' => round( array_sum( $vals ) / count( $vals ), 2 ), 'max' => end( $vals ), 'n' => count( $vals ) ) : null;
		}
		$out[ $slug ] = $row;
	}
	set_transient( 'spotwren_area_prices', $out, HOUR_IN_SECONDS );
	return $out;
}

add_action(
	'save_post_spw_space',
	function () {
		delete_transient( 'spotwren_area_prices' );
	}
);
add_action(
	'transition_post_status',
	function ( $new, $old, $post ) {
		if ( 'spw_space' === $post->post_type ) {
			delete_transient( 'spotwren_area_prices' );
		}
	},
	10,
	3
);

/**
 * Breadcrumbs (also emitted as BreadcrumbList by seo.php).
 *
 * @return array<int,array{0:string,1:string}>
 */
function spotwren_crumbs() {
	$c = array( array( __( 'Home', 'spotwren' ), home_url( '/' ) ) );
	if ( is_singular( 'spw_space' ) ) {
		$c[]  = array( __( 'Parking', 'spotwren' ), get_post_type_archive_link( 'spw_space' ) );
		$area = function_exists( 'spw_space_area' ) ? spw_space_area( get_the_ID() ) : null;
		if ( $area ) {
			$c[] = array( $area->name, get_term_link( $area ) );
		}
		$c[] = array( get_the_title(), get_permalink() );
	} elseif ( is_tax( array( 'spw_area', 'spw_type' ) ) ) {
		$c[] = array( __( 'Parking', 'spotwren' ), get_post_type_archive_link( 'spw_space' ) );
		$c[] = array( single_term_title( '', false ), get_term_link( get_queried_object() ) );
	} elseif ( is_post_type_archive( 'spw_space' ) ) {
		$c[] = array( __( 'Parking', 'spotwren' ), get_post_type_archive_link( 'spw_space' ) );
	} elseif ( is_author() ) {
		$c[] = array( __( 'Hosts', 'spotwren' ), get_post_type_archive_link( 'spw_space' ) );
		$c[] = array( get_queried_object()->display_name, get_author_posts_url( get_queried_object_id() ) );
	} elseif ( is_singular( 'post' ) ) {
		$c[] = array( __( 'Guides', 'spotwren' ), get_permalink( (int) get_option( 'page_for_posts' ) ) );
		$c[] = array( get_the_title(), get_permalink() );
	} elseif ( is_page() && ! is_front_page() ) {
		$c[] = array( get_the_title(), get_permalink() );
	}
	return $c;
}

/**
 * Print breadcrumbs.
 */
function spotwren_breadcrumbs() {
	$c = spotwren_crumbs();
	if ( count( $c ) < 2 ) {
		return;
	}
	echo '<nav class="crumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'spotwren' ) . '">';
	foreach ( $c as $i => $item ) {
		if ( $i === count( $c ) - 1 ) {
			echo '<span aria-current="page">' . esc_html( $item[0] ) . '</span>';
		} else {
			echo '<a href="' . esc_url( $item[1] ) . '">' . esc_html( $item[0] ) . '</a> / ';
		}
	}
	echo '</nav>';
}

/**
 * Attachment credit line for bundled photos.
 *
 * @param int $att Attachment.
 * @return string
 */
function spotwren_credit( $att ) {
	$c = get_post_meta( $att, '_spw_credit', true );
	if ( ! is_array( $c ) || empty( $c['creator'] ) ) {
		return '';
	}
	return '<span class="gallery__credit">' . esc_html__( 'Photo:', 'spotwren' ) . ' <a href="' . esc_url( $c['source'] ) . '" rel="nofollow noopener" target="_blank">' . esc_html( $c['creator'] ) . '</a>, ' . esc_html( $c['license'] ) . '</span>';
}

/**
 * Marketplace totals for the home page.
 *
 * @return array{spaces:int,hosts:int,verified:int,rating:float,reviews:int,areas:int}
 */
function spotwren_totals() {
	$ids    = get_posts( array( 'post_type' => 'spw_space', 'fields' => 'ids', 'numberposts' => -1 ) );
	$hosts  = array_unique( array_map( fn( $id ) => (int) get_post_field( 'post_author', $id ), $ids ) );
	$tot    = function_exists( 'spw_review_totals' ) ? spw_review_totals() : array( 'avg' => 0, 'count' => 0 );
	$areas  = array_unique( array_filter( array_map( fn( $id ) => ( $a = spw_space_area( $id ) ) ? $a->slug : '', $ids ) ) );
	return array(
		'spaces'   => count( $ids ),
		'hosts'    => count( $hosts ),
		'verified' => count( array_filter( $hosts, 'spw_is_verified' ) ),
		'rating'   => (float) $tot['avg'],
		'reviews'  => (int) $tot['count'],
		'areas'    => count( $areas ),
	);
}
