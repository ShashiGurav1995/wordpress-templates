<?php
/**
 * Template helpers: logo, plates, breadcrumbs, filter rail, cards.
 *
 * @package Wyndwares
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The logo mark: an enamel street plate with a winding lane drawn as a W.
 *
 * @param int $size Pixel size.
 * @return string SVG.
 */
function wyndwares_mark( $size = 36 ) {
	$lane = 'M8.5 11c1.6 6.2 3 15.5 5.6 15.5 2.7 0 3.4-10.6 5.9-10.6s3.2 10.6 5.9 10.6c2.6 0 4-9.3 5.6-15.5';
	return '<svg class="wynd-mark" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 40 40" aria-hidden="true" focusable="false">'
		. '<rect x="1" y="1" width="38" height="38" rx="8" fill="#1F3A60"/>'
		. '<rect x="3.6" y="3.6" width="32.8" height="32.8" rx="5.5" fill="none" stroke="#fff" stroke-opacity=".55" stroke-width="1"/>'
		. '<path d="' . $lane . '" fill="none" stroke="#fff" stroke-width="5.2" stroke-linecap="round" stroke-linejoin="round"/>'
		. '<path d="' . $lane . '" fill="none" stroke="#EDB23A" stroke-width="1.3" stroke-dasharray="1.9 2.1" stroke-linecap="round"/>'
		. '</svg>';
}

/**
 * Site logo: custom logo if set, otherwise mark + wordmark.
 *
 * @param string $context header|footer.
 */
function wyndwares_logo( $context = 'header' ) {
	if ( 'header' === $context && has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	printf(
		'<a class="brand brand--%1$s" href="%2$s" rel="home">%3$s<span class="brand__name">%4$s</span></a>',
		esc_attr( $context ),
		esc_url( home_url( '/' ) ),
		wyndwares_mark( 'footer' === $context ? 32 : 36 ), // phpcs:ignore WordPress.Security.EscapeOutput
		esc_html( get_bloginfo( 'name' ) )
	);
}

/**
 * A neighbourhood street plate.
 *
 * @param string $text  Label.
 * @param string $url   Optional link.
 * @param string $class Extra classes.
 * @return string
 */
function wyndwares_plate( $text, $url = '', $class = '' ) {
	$cls = trim( 'plate ' . $class );
	if ( $url ) {
		return '<a class="' . esc_attr( $cls ) . '" href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>';
	}
	return '<span class="' . esc_attr( $cls ) . '">' . esc_html( $text ) . '</span>';
}

/**
 * Areas (neighbourhoods) as plates.
 *
 * @param string $current Current slug.
 * @return string
 */
function wyndwares_area_plates( $current = '' ) {
	$terms = get_terms(
		array(
			'taxonomy'   => 'wynd_area',
			'hide_empty' => false,
		)
	);
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}
	$out = '<ul class="plates" role="list">';
	foreach ( $terms as $t ) {
		$out .= '<li>' . wyndwares_plate( $t->name, get_term_link( $t ), $current === $t->slug ? 'is-current' : '' ) . '</li>';
	}
	return $out . '</ul>';
}

/**
 * Breadcrumb trail as [label, url] pairs. Shared with JSON-LD.
 *
 * @return array<int,array{0:string,1:string}>
 */
function wyndwares_breadcrumb_items() {
	$items = array( array( __( 'Home', 'wyndwares' ), home_url( '/' ) ) );
	$core  = wyndwares_core();
	if ( is_singular( 'wynd_listing' ) ) {
		$items[] = array( __( 'Browse', 'wyndwares' ), get_post_type_archive_link( 'wynd_listing' ) );
		$craft   = $core ? wynd_post_craft( get_the_ID() ) : null;
		if ( $craft ) {
			$items[] = array( $craft->name, get_term_link( $craft ) );
		}
		$items[] = array( get_the_title(), get_permalink() );
	} elseif ( is_singular( 'wynd_maker' ) ) {
		$items[] = array( __( 'Makers', 'wyndwares' ), get_post_type_archive_link( 'wynd_maker' ) );
		$items[] = array( get_the_title(), get_permalink() );
	} elseif ( is_post_type_archive( 'wynd_listing' ) ) {
		$items[] = array( __( 'Browse', 'wyndwares' ), get_post_type_archive_link( 'wynd_listing' ) );
	} elseif ( is_post_type_archive( 'wynd_maker' ) ) {
		$items[] = array( __( 'Makers', 'wyndwares' ), get_post_type_archive_link( 'wynd_maker' ) );
	} elseif ( is_tax( array( 'wynd_craft', 'wynd_area' ) ) ) {
		$items[] = array( __( 'Browse', 'wyndwares' ), get_post_type_archive_link( 'wynd_listing' ) );
		$t       = get_queried_object();
		$items[] = array( $t->name, get_term_link( $t ) );
	} elseif ( is_singular( 'post' ) ) {
		$blog = (int) get_option( 'page_for_posts' );
		if ( $blog ) {
			$items[] = array( get_the_title( $blog ), get_permalink( $blog ) );
		}
		$items[] = array( get_the_title(), get_permalink() );
	} elseif ( is_page() && ! is_front_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $a ) {
			$items[] = array( get_the_title( $a ), get_permalink( $a ) );
		}
		$items[] = array( get_the_title(), get_permalink() );
	} elseif ( is_home() && ! is_front_page() ) {
		$blog    = (int) get_option( 'page_for_posts' );
		$items[] = array( $blog ? get_the_title( $blog ) : __( 'Journal', 'wyndwares' ), $blog ? get_permalink( $blog ) : home_url( '/' ) );
	} elseif ( is_category() || is_tag() ) {
		$t       = get_queried_object();
		$items[] = array( $t->name, get_term_link( $t ) );
	} elseif ( is_search() ) {
		$items[] = array( __( 'Search', 'wyndwares' ), get_search_link() );
	}
	return $items;
}

/**
 * Print breadcrumbs.
 */
function wyndwares_breadcrumbs() {
	$items = wyndwares_breadcrumb_items();
	if ( count( $items ) < 2 ) {
		return;
	}
	echo '<nav class="crumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'wyndwares' ) . '"><ol>';
	$last = count( $items ) - 1;
	foreach ( $items as $i => $it ) {
		if ( $i === $last ) {
			echo '<li aria-current="page">' . esc_html( $it[0] ) . '</li>';
		} else {
			echo '<li><a href="' . esc_url( $it[1] ) . '">' . esc_html( $it[0] ) . '</a></li>';
		}
	}
	echo '</ol></nav>';
}

/**
 * Small inline icons.
 *
 * @param string $name Icon.
 * @return string
 */
function wyndwares_icon( $name ) {
	$p = array(
		'search'  => '<circle cx="11" cy="11" r="6.5"/><path d="M16 16l4.5 4.5"/>',
		'pin'     => '<path d="M12 21s-6.5-6.1-6.5-11a6.5 6.5 0 0113 0c0 4.9-6.5 11-6.5 11z"/><circle cx="12" cy="10" r="2.3"/>',
		'chat'    => '<path d="M4.5 5.5h15v10h-8l-4.5 3.5v-3.5h-2.5z"/>',
		'bag'     => '<path d="M5.5 8.5h13l-1 11.5h-11z"/><path d="M9 8.5V7a3 3 0 016 0v1.5"/>',
		'cal'     => '<rect x="4" y="5.5" width="16" height="14.5" rx="2"/><path d="M4 10h16M8.5 3.5v4M15.5 3.5v4"/>',
		'shield'  => '<path d="M12 3.5l7 2.6v5.3c0 4.4-3 7.7-7 9.1-4-1.4-7-4.7-7-9.1V6.1z"/><path d="M9 12l2.2 2.2L15.5 10"/>',
		'star'    => '<path d="M12 4l2.4 5 5.4.6-4 3.7 1.1 5.4L12 16l-4.9 2.7 1.1-5.4-4-3.7 5.4-.6z"/>',
		'filter'  => '<path d="M4 6.5h16M7 12h10M10 17.5h4"/>',
		'menu'    => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'   => '<path d="M6 6l12 12M18 6L6 18"/>',
		'user'    => '<circle cx="12" cy="8.5" r="3.8"/><path d="M4.5 20c.9-3.9 3.9-6 7.5-6s6.6 2.1 7.5 6"/>',
		'heart'   => '<path d="M12 20.3s-7.5-4.6-9.3-9.2C1.5 7.9 3.6 4.5 7 4.5c2 0 3.6 1.1 5 3 1.4-1.9 3-3 5-3 3.4 0 5.5 3.4 4.3 6.6-1.8 4.6-9.3 9.2-9.3 9.2z"/>',
		'check'   => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
		'arrow'   => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'compare' => '<path d="M8 4v16M16 4v16M4 8h8M12 16h8"/>',
	);
	if ( ! isset( $p[ $name ] ) ) {
		return '';
	}
	return '<svg class="icon icon--' . esc_attr( $name ) . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">' . $p[ $name ] . '</svg>';
}

/**
 * Is a filter value empty (so it can be left out of URLs)? A minimum price
 * of 0 is a real value; a rating or "verified" of 0 is not.
 *
 * @param string $k Key.
 * @param mixed  $v Value.
 * @return bool
 */
function wyndwares_blank_filter( $k, $v ) {
	if ( 'min' === $k || 'max' === $k ) {
		return '' === $v || null === $v;
	}
	return empty( $v );
}

/**
 * Build a URL to the current listing archive, keeping filters and changing some.
 *
 * @param array $change Keys to set ('' / null removes).
 * @return string
 */
function wyndwares_filter_url( $change = array() ) {
	$base = wyndwares_archive_base();
	$f    = wyndwares_core() ? wynd_active_filters() : array();
	$args = array();
	foreach ( array_merge( $f, $change ) as $k => $v ) {
		if ( wyndwares_blank_filter( $k, $v ) ) {
			continue;
		}
		$args[ $k ] = $v;
	}
	return add_query_arg( $args, $base );
}

/**
 * Base URL of the listing archive being viewed (term link on taxonomy pages).
 *
 * @return string
 */
function wyndwares_archive_base() {
	if ( is_tax( array( 'wynd_craft', 'wynd_area' ) ) ) {
		return get_term_link( get_queried_object() );
	}
	if ( is_post_type_archive( 'wynd_maker' ) ) {
		return get_post_type_archive_link( 'wynd_maker' );
	}
	return get_post_type_archive_link( 'wynd_listing' );
}

/**
 * Filter rail for browse pages.
 *
 * @param string $for listings|makers.
 */
function wyndwares_filter_rail( $for = 'listings' ) {
	if ( ! wyndwares_core() ) {
		return;
	}
	$f        = wynd_active_filters();
	$on_craft = is_tax( 'wynd_craft' );
	$on_area  = is_tax( 'wynd_area' );
	$crafts   = get_terms(
		array(
			'taxonomy'   => 'wynd_craft',
			'hide_empty' => false,
		)
	);
	$areas    = get_terms(
		array(
			'taxonomy'   => 'wynd_area',
			'hide_empty' => false,
		)
	);
	?>
	<form class="rail" method="get" action="<?php echo esc_url( wyndwares_archive_base() ); ?>" id="filters" data-rail>
		<div class="rail__head">
			<h2 class="rail__title"><?php esc_html_e( 'Filters', 'wyndwares' ); ?></h2>
			<button type="button" class="rail__close" data-rail-close aria-label="<?php esc_attr_e( 'Close filters', 'wyndwares' ); ?>"><?php echo wyndwares_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
		</div>

		<p class="field">
			<label for="rail-q"><?php echo 'makers' === $for ? esc_html__( 'Maker or craft', 'wyndwares' ) : esc_html__( 'Keyword', 'wyndwares' ); ?></label>
			<input id="rail-q" type="search" name="q" value="<?php echo esc_attr( $f['q'] ); ?>" placeholder="<?php echo 'makers' === $for ? esc_attr__( 'e.g. stoneware', 'wyndwares' ) : esc_attr__( 'e.g. mug, beanie, oak', 'wyndwares' ); ?>">
		</p>

		<?php if ( ! $on_area && $areas && ! is_wp_error( $areas ) ) : ?>
			<fieldset class="rail__group">
				<legend><?php esc_html_e( 'Neighbourhood', 'wyndwares' ); ?></legend>
				<div class="plate-pick">
					<label><input type="radio" name="area" value="" <?php checked( '', $f['area'] ); ?>><span class="plate plate--quiet"><?php esc_html_e( 'Anywhere nearby', 'wyndwares' ); ?></span></label>
					<?php foreach ( $areas as $t ) : ?>
						<label><input type="radio" name="area" value="<?php echo esc_attr( $t->slug ); ?>" <?php checked( $t->slug, $f['area'] ); ?>><span class="plate"><?php echo esc_html( $t->name ); ?></span></label>
					<?php endforeach; ?>
				</div>
			</fieldset>
		<?php endif; ?>

		<?php if ( ! $on_craft && $crafts && ! is_wp_error( $crafts ) ) : ?>
			<p class="field">
				<label for="rail-craft"><?php esc_html_e( 'Craft', 'wyndwares' ); ?></label>
				<select id="rail-craft" name="craft">
					<option value=""><?php esc_html_e( 'All crafts', 'wyndwares' ); ?></option>
					<?php foreach ( $crafts as $t ) : ?>
						<option value="<?php echo esc_attr( $t->slug ); ?>" <?php selected( $t->slug, $f['craft'] ); ?>><?php echo esc_html( $t->name ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
		<?php endif; ?>

		<?php if ( 'listings' === $for ) : ?>
			<fieldset class="rail__group">
				<legend><?php esc_html_e( 'Type', 'wyndwares' ); ?></legend>
				<div class="seg">
					<label><input type="radio" name="kind" value="" <?php checked( '', $f['kind'] ); ?>><span><?php esc_html_e( 'All', 'wyndwares' ); ?></span></label>
					<?php
					$short = array(
						'product'  => __( 'Ready now', 'wyndwares' ),
						'custom'   => __( 'Made to order', 'wyndwares' ),
						'workshop' => __( 'Workshops', 'wyndwares' ),
					);
					foreach ( $short as $k => $label ) :
						?>
						<label><input type="radio" name="kind" value="<?php echo esc_attr( $k ); ?>" <?php checked( $k, $f['kind'] ); ?>><span><?php echo esc_html( $label ); ?></span></label>
					<?php endforeach; ?>
				</div>
			</fieldset>

			<fieldset class="rail__group">
				<legend><?php esc_html_e( 'Price', 'wyndwares' ); ?></legend>
				<div class="range">
					<label><span class="screen-reader-text"><?php esc_html_e( 'Minimum price', 'wyndwares' ); ?></span><span class="range__cur" aria-hidden="true"><?php echo esc_html( wynd_opt( 'currency' ) ); ?></span><input type="number" name="min" min="0" step="1" inputmode="numeric" placeholder="<?php esc_attr_e( 'Min', 'wyndwares' ); ?>" value="<?php echo esc_attr( $f['min'] ); ?>"></label>
					<span aria-hidden="true">to</span>
					<label><span class="screen-reader-text"><?php esc_html_e( 'Maximum price', 'wyndwares' ); ?></span><span class="range__cur" aria-hidden="true"><?php echo esc_html( wynd_opt( 'currency' ) ); ?></span><input type="number" name="max" min="0" step="1" inputmode="numeric" placeholder="<?php esc_attr_e( 'Max', 'wyndwares' ); ?>" value="<?php echo esc_attr( $f['max'] ); ?>"></label>
				</div>
			</fieldset>

			<fieldset class="rail__group">
				<legend><?php esc_html_e( 'How you get it', 'wyndwares' ); ?></legend>
				<?php foreach ( wynd_fulfilment_options() as $k => $label ) : ?>
					<label class="check"><input type="checkbox" name="get[]" value="<?php echo esc_attr( $k ); ?>" <?php checked( in_array( $k, $f['get'], true ) ); ?>> <?php echo esc_html( $label ); ?></label>
				<?php endforeach; ?>
			</fieldset>

			<fieldset class="rail__group">
				<legend><?php esc_html_e( 'Rating', 'wyndwares' ); ?></legend>
				<label class="check"><input type="radio" name="rating" value="" <?php checked( ! $f['rating'] ); ?>> <?php esc_html_e( 'Any', 'wyndwares' ); ?></label>
				<label class="check"><input type="radio" name="rating" value="4" <?php checked( 4.0, (float) $f['rating'] ); ?>> <?php esc_html_e( '4 stars and up', 'wyndwares' ); ?></label>
				<label class="check"><input type="radio" name="rating" value="4.5" <?php checked( 4.5, (float) $f['rating'] ); ?>> <?php esc_html_e( '4.5 stars and up', 'wyndwares' ); ?></label>
			</fieldset>
		<?php endif; ?>

		<fieldset class="rail__group">
			<legend class="screen-reader-text"><?php esc_html_e( 'Makers', 'wyndwares' ); ?></legend>
			<label class="check"><input type="checkbox" name="verified" value="1" <?php checked( $f['verified'] ); ?>> <?php esc_html_e( 'Verified makers only', 'wyndwares' ); ?></label>
		</fieldset>

		<?php if ( $f['sort'] ) : ?>
			<input type="hidden" name="sort" value="<?php echo esc_attr( $f['sort'] ); ?>">
		<?php endif; ?>

		<div class="rail__actions">
			<button class="btn btn--primary btn--wide" type="submit"><?php esc_html_e( 'Show results', 'wyndwares' ); ?></button>
			<?php if ( wynd_has_filters() ) : ?>
				<a class="link-quiet" href="<?php echo esc_url( wyndwares_archive_base() ); ?>"><?php esc_html_e( 'Clear all filters', 'wyndwares' ); ?></a>
			<?php endif; ?>
		</div>
	</form>
	<?php
}

/**
 * Active filter chips (removable).
 */
function wyndwares_active_chips() {
	if ( ! wyndwares_core() ) {
		return;
	}
	$f     = wynd_active_filters();
	$chips = array();
	if ( $f['q'] ) {
		/* translators: %s: keyword */
		$chips[] = array( sprintf( __( '“%s”', 'wyndwares' ), $f['q'] ), array( 'q' => '' ) );
	}
	if ( $f['area'] ) {
		$t = get_term_by( 'slug', $f['area'], 'wynd_area' );
		if ( $t ) {
			$chips[] = array( $t->name, array( 'area' => '' ) );
		}
	}
	if ( $f['craft'] ) {
		$t = get_term_by( 'slug', $f['craft'], 'wynd_craft' );
		if ( $t ) {
			$chips[] = array( $t->name, array( 'craft' => '' ) );
		}
	}
	if ( $f['kind'] ) {
		$chips[] = array( wynd_kinds()[ $f['kind'] ], array( 'kind' => '' ) );
	}
	if ( '' !== $f['min'] || '' !== $f['max'] ) {
		$c       = wynd_opt( 'currency' );
		$label   = ( '' !== $f['min'] ? $c . $f['min'] : $c . '0' ) . '–' . ( '' !== $f['max'] ? $c . $f['max'] : '…' );
		$chips[] = array( $label, array( 'min' => '', 'max' => '' ) );
	}
	foreach ( $f['get'] as $g ) {
		$chips[] = array( wynd_fulfilment_options()[ $g ], array( 'get' => array_values( array_diff( $f['get'], array( $g ) ) ) ) );
	}
	if ( $f['rating'] ) {
		/* translators: %s: rating */
		$chips[] = array( sprintf( __( '%s★ and up', 'wyndwares' ), $f['rating'] ), array( 'rating' => '' ) );
	}
	if ( $f['verified'] ) {
		$chips[] = array( __( 'Verified makers', 'wyndwares' ), array( 'verified' => '' ) );
	}
	if ( ! $chips ) {
		return;
	}
	echo '<ul class="chips" aria-label="' . esc_attr__( 'Active filters', 'wyndwares' ) . '">';
	foreach ( $chips as $c ) {
		/* translators: %s: filter */
		echo '<li><a class="chip" href="' . esc_url( wyndwares_filter_url( $c[1] ) ) . '" aria-label="' . esc_attr( sprintf( __( 'Remove filter: %s', 'wyndwares' ), $c[0] ) ) . '">' . esc_html( $c[0] ) . wyndwares_icon( 'close' ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</ul>';
}

/**
 * Sort dropdown (auto-submits with JS; has a button for no-JS).
 *
 * @param bool $workshops Include "soonest".
 */
function wyndwares_sort_form( $workshops = true ) {
	if ( ! wyndwares_core() ) {
		return;
	}
	$f    = wynd_active_filters();
	$opts = array(
		''           => __( 'Recommended', 'wyndwares' ),
		'price-asc'  => __( 'Price: low to high', 'wyndwares' ),
		'price-desc' => __( 'Price: high to low', 'wyndwares' ),
		'rating'     => __( 'Top rated', 'wyndwares' ),
	);
	if ( $workshops ) {
		$opts['soonest'] = __( 'Soonest workshop', 'wyndwares' );
	}
	?>
	<form class="sort" method="get" action="<?php echo esc_url( wyndwares_archive_base() ); ?>" data-autosubmit>
		<?php
		foreach ( $f as $k => $v ) {
			if ( 'sort' === $k || wyndwares_blank_filter( $k, $v ) ) {
				continue;
			}
			foreach ( (array) $v as $vv ) {
				echo '<input type="hidden" name="' . esc_attr( is_array( $v ) ? $k . '[]' : $k ) . '" value="' . esc_attr( $vv ) . '">';
			}
		}
		?>
		<label for="sort-by"><?php esc_html_e( 'Sort', 'wyndwares' ); ?></label>
		<select id="sort-by" name="sort">
			<?php foreach ( $opts as $k => $label ) : ?>
				<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $k, $f['sort'] ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
		<noscript><button class="btn btn--small" type="submit"><?php esc_html_e( 'Apply', 'wyndwares' ); ?></button></noscript>
	</form>
	<?php
}

/**
 * Journal post card.
 *
 * @param int $id Post.
 */
function wyndwares_post_card( $id ) {
	?>
	<article class="pcard">
		<a class="pcard__media" href="<?php echo esc_url( get_permalink( $id ) ); ?>" tabindex="-1" aria-hidden="true">
			<?php echo has_post_thumbnail( $id ) ? get_the_post_thumbnail( $id, 'wyndwares-wide', array( 'loading' => 'lazy', 'alt' => '' ) ) : ''; ?>
		</a>
		<div class="pcard__body">
			<p class="pcard__meta"><time datetime="<?php echo esc_attr( get_the_date( 'c', $id ) ); ?>"><?php echo esc_html( get_the_date( '', $id ) ); ?></time></p>
			<h3 class="pcard__title"><a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html( get_the_title( $id ) ); ?></a></h3>
			<p class="pcard__excerpt"><?php echo esc_html( get_the_excerpt( $id ) ); ?></p>
		</div>
	</article>
	<?php
}

/**
 * Pagination.
 */
function wyndwares_pagination() {
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => __( 'Previous', 'wyndwares' ),
			'next_text'          => __( 'Next', 'wyndwares' ),
			'screen_reader_text' => __( 'More results', 'wyndwares' ),
		)
	);
}

/**
 * Message shown in place of marketplace sections if the plugin is off.
 */
function wyndwares_needs_core() {
	echo '<div class="notice-box"><p>' . esc_html__( 'Listings, makers and bookings appear here once the Wyndwares Core plugin is active.', 'wyndwares' ) . '</p></div>';
}

/**
 * Flash notices for actions that redirect back (reports, messages, reviews),
 * on pages that don't print them themselves.
 */
function wyndwares_flash() {
	if ( ! wyndwares_core() || is_singular( 'wynd_listing' ) || is_page_template( 'page-templates/template-app.php' ) ) {
		return;
	}
	$out = wynd_flash_render();
	if ( $out ) {
		echo '<div class="wrap flash">' . $out . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}

/**
 * Page links for helper pages, safe when the plugin is off.
 *
 * @param string $key Page key.
 * @return string
 */
function wyndwares_page_url( $key ) {
	if ( wyndwares_core() ) {
		return wynd_page_url( $key );
	}
	return home_url( '/' . $key . '/' );
}
