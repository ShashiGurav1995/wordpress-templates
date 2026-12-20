<?php
/**
 * Template helpers: logo, icons, condition tags, price stickers, badges, breadcrumbs and FAQs.
 *
 * @package Boomyard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is the companion plugin active?
 *
 * @return bool
 */
function boomyard_core_active() {
	return function_exists( 'boomyard_listing' );
}

/**
 * The Boomyard mark: a sound hole with three strings curving into a nest around a note-head egg.
 *
 * @param int $size Pixel size.
 * @return string
 */
function boomyard_mark( $size = 40 ) {
	return sprintf(
		'<svg class="by-mark" width="%1$d" height="%1$d" viewBox="0 0 48 48" aria-hidden="true" focusable="false"><circle cx="24" cy="22" r="15" fill="none" stroke="currentColor" stroke-width="2.5"/><path d="M5 27c4 12 34 12 38 0" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/><path d="M8 33c6 8 26 8 32 0" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/><path d="M12 38.5c6 4 18 4 24 0" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/><ellipse cx="24" cy="23" rx="7" ry="5" transform="rotate(-24 24 23)" fill="#ffd23f" stroke="currentColor" stroke-width="2.5"/></svg>',
		(int) $size
	);
}

/**
 * Site logo: custom logo if set, otherwise the mark and wordmark.
 */
function boomyard_logo() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	printf(
		'<a class="by-logo" href="%1$s" rel="home">%2$s<span class="by-logo__word">%3$s</span></a>',
		esc_url( home_url( '/' ) ),
		boomyard_mark( 38 ), // phpcs:ignore WordPress.Security.EscapeOutput
		esc_html( strtolower( get_bloginfo( 'name' ) ) )
	);
}

/**
 * Inline icon.
 *
 * @param string $name Icon.
 * @param int    $size Size.
 * @return string
 */
function boomyard_icon( $name, $size = 20 ) {
	$paths = array(
		'search'   => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
		'heart'    => '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/>',
		'chat'     => '<path d="M4 5h16v11H9l-5 4z"/>',
		'user'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4-6 8-6s7 2 8 6"/>',
		'pin'      => '<path d="M12 21s-6-5.5-6-11a6 6 0 0 1 12 0c0 5.5-6 11-6 11z"/><circle cx="12" cy="10" r="2"/>',
		'truck'    => '<path d="M3 6h11v10H3zM14 10h4l3 3v3h-7"/><circle cx="7" cy="18" r="1.6"/><circle cx="17" cy="18" r="1.6"/>',
		'calendar' => '<rect x="4" y="5" width="16" height="15" rx="2"/><path d="M4 10h16M9 3v4M15 3v4"/>',
		'shield'   => '<path d="M12 3 5 6v6c0 4.5 3 7.5 7 9 4-1.5 7-4.5 7-9V6z"/><path d="m9 12 2 2 4-4"/>',
		'check'    => '<path d="m5 12 4 4 10-10"/>',
		'wrench'   => '<path d="M14 6a4 4 0 0 0 5 5l-8 8a2 2 0 0 1-3-3l8-8a4 4 0 0 0-2-2z"/>',
		'play'     => '<path d="M7 5v14l11-7z"/>',
		'key'      => '<circle cx="8" cy="15" r="4"/><path d="m11 12 9-9M16 7l3 3"/>',
		'menu'     => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'    => '<path d="M6 6l12 12M18 6 6 18"/>',
		'filter'   => '<path d="M4 6h16M7 12h10M10 18h4"/>',
		'compare'  => '<path d="M8 4v16M16 4v16M4 8h4M16 16h4"/>',
		'plus'     => '<path d="M12 5v14M5 12h14"/>',
		'video'    => '<rect x="3" y="6" width="13" height="12" rx="2"/><path d="m16 10 5-3v10l-5-3"/>',
		'home'     => '<path d="M4 11 12 4l8 7v9h-5v-6H9v6H4z"/>',
		'clock'    => '<circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/>',
		'flag'     => '<path d="M5 21V4h12l-2 4 2 4H5"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return sprintf( '<svg class="by-icon by-icon--%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>', esc_attr( $name ), (int) $size, $paths[ $name ] );
}

/**
 * A hang tag showing the condition grade using the scale configured by the plugin.
 *
 * @param string $key   Condition key.
 * @param bool   $hang  Draw it as a hanging tag with a string.
 * @return string
 */
function boomyard_condition_tag( $key, $hang = false ) {
	if ( ! boomyard_core_active() ) {
		return '';
	}
	$c = boomyard_conditions();
	if ( ! isset( $c[ $key ] ) ) {
		return '';
	}
	$dots = '';
	for ( $i = boomyard_grade_max(); $i >= 1; $i-- ) {
		$dots .= '<i class="' . ( $i <= $c[ $key ]['grade'] ? 'on' : '' ) . '"></i>';
	}
	return sprintf(
		'<span class="by-hangtag%1$s by-hangtag--%2$s" title="%3$s"><span class="by-hangtag__label">%4$s</span><span class="by-hangtag__grade" aria-hidden="true">%5$s</span><span class="screen-reader-text">%6$s</span></span>',
		$hang ? ' by-hangtag--hang' : '',
		esc_attr( $key ),
		esc_attr( $c[ $key ]['desc'] ),
		esc_html( $c[ $key ]['label'] ),
		$dots,
		/* translators: 1: grade, 2: highest grade, 3: description */
		esc_html( sprintf( __( 'Condition %1$d of %2$d. %3$s', 'boomyard' ), $c[ $key ]['grade'], boomyard_grade_max(), $c[ $key ]['desc'] ) )
	);
}

/**
 * The round yellow price sticker.
 *
 * @param float  $amount Amount.
 * @param string $note   Small text under the price.
 * @param string $mod    Modifier class.
 * @return string
 */
function boomyard_price_sticker( $amount, $note = '', $mod = '' ) {
	return sprintf(
		'<span class="by-sticker%1$s"><span class="by-sticker__price">%2$s</span>%3$s</span>',
		$mod ? ' by-sticker--' . esc_attr( $mod ) : '',
		esc_html( boomyard_money( $amount ) ),
		$note ? '<span class="by-sticker__note">' . esc_html( $note ) . '</span>' : ''
	);
}

/**
 * Trust badges as a list.
 *
 * @param int  $user_id Member.
 * @param bool $small   Compact.
 * @return string
 */
function boomyard_badges_html( $user_id, $small = false ) {
	if ( ! boomyard_core_active() ) {
		return '';
	}
	$icons = array(
		'verified' => 'shield',
		'top'      => 'check',
		'quick'    => 'clock',
	);
	$out   = '';
	foreach ( boomyard_badges( $user_id ) as $k => $label ) {
		$out .= '<li class="by-badge by-badge--' . esc_attr( $k ) . '">' . boomyard_icon( $icons[ $k ] ?? 'check', $small ? 14 : 16 ) . '<span>' . esc_html( $label ) . '</span></li>';
	}
	return $out ? '<ul class="by-badges' . ( $small ? ' by-badges--small' : '' ) . '">' . $out . '</ul>' : '';
}

/**
 * Representative image for a family: the newest listing photo in it.
 *
 * @param int $term_id Term.
 * @return int Attachment ID.
 */
function boomyard_category_image( $term_id ) {
	$ids = get_posts(
		array(
			'post_type'   => 'by_listing',
			'post_status' => 'publish',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_key'    => '_thumbnail_id', // phpcs:ignore WordPress.DB.SlowDBQuery
			'tax_query'   => array( array( 'taxonomy' => 'by_category', 'terms' => $term_id, 'include_children' => true ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	return $ids ? (int) get_post_thumbnail_id( $ids[0] ) : 0;
}

/**
 * Number of active equipment listings in a family.
 *
 * @param int $term_id Term.
 * @return int
 */
function boomyard_category_count( $term_id ) {
	$q = new WP_Query(
		array(
			'post_type'      => 'by_listing',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'tax_query'      => array( array( 'taxonomy' => 'by_category', 'terms' => $term_id, 'include_children' => true ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_query'     => array( array( 'key' => '_by_paused', 'compare' => 'NOT EXISTS' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	return (int) $q->found_posts;
}

/**
 * Breadcrumb trail items for the current view.
 *
 * @return array [label, url] pairs.
 */
function boomyard_breadcrumb_items() {
	$items = array( array( __( 'Home', 'boomyard' ), home_url( '/' ) ) );
	if ( is_singular( 'by_listing' ) ) {
		$items[] = array( __( 'Equipment', 'boomyard' ), get_post_type_archive_link( 'by_listing' ) );
		$terms   = get_the_terms( get_the_ID(), 'by_category' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$t = $terms[0];
			foreach ( array_reverse( get_ancestors( $t->term_id, 'by_category' ) ) as $a ) {
				$at      = get_term( $a, 'by_category' );
				$items[] = array( $at->name, get_term_link( $at ) );
			}
			$items[] = array( $t->name, get_term_link( $t ) );
		}
		$items[] = array( get_the_title(), '' );
	} elseif ( is_singular( 'by_service' ) ) {
		$items[] = array( __( 'Pros', 'boomyard' ), get_post_type_archive_link( 'by_service' ) );
		$terms   = get_the_terms( get_the_ID(), 'by_skill' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$items[] = array( $terms[0]->name, get_term_link( $terms[0] ) );
		}
		$items[] = array( get_the_title(), '' );
	} elseif ( is_tax( 'by_category' ) || is_tax( 'by_make' ) ) {
		$items[] = array( __( 'Equipment', 'boomyard' ), get_post_type_archive_link( 'by_listing' ) );
		$t       = get_queried_object();
		foreach ( array_reverse( get_ancestors( $t->term_id, $t->taxonomy ) ) as $a ) {
			$at      = get_term( $a, $t->taxonomy );
			$items[] = array( $at->name, get_term_link( $at ) );
		}
		$items[] = array( $t->name, '' );
	} elseif ( is_tax( 'by_skill' ) ) {
		$items[] = array( __( 'Pros', 'boomyard' ), get_post_type_archive_link( 'by_service' ) );
		$items[] = array( single_term_title( '', false ), '' );
	} elseif ( is_post_type_archive( 'by_listing' ) ) {
		$items[] = array( __( 'Equipment', 'boomyard' ), '' );
	} elseif ( is_post_type_archive( 'by_service' ) ) {
		$items[] = array( __( 'Pros', 'boomyard' ), '' );
	} elseif ( is_author() ) {
		$items[] = array( boomyard_core_active() ? boomyard_member_name( get_queried_object_id() ) : get_the_author(), '' );
	} elseif ( is_singular( 'post' ) ) {
		$blog = get_option( 'page_for_posts' );
		if ( $blog ) {
			$items[] = array( get_the_title( $blog ), get_permalink( $blog ) );
		}
		$items[] = array( get_the_title(), '' );
	} elseif ( is_page() ) {
		$items[] = array( get_the_title(), '' );
	} elseif ( is_home() ) {
		$items[] = array( single_post_title( '', false ), '' );
	} elseif ( is_search() ) {
		$items[] = array( __( 'Search', 'boomyard' ), '' );
	}
	return $items;
}

/**
 * Print breadcrumbs.
 */
function boomyard_breadcrumbs() {
	$items = boomyard_breadcrumb_items();
	if ( count( $items ) < 2 ) {
		return;
	}
	echo '<nav class="by-crumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'boomyard' ) . '"><ol>';
	foreach ( $items as $i => $it ) {
		$last = count( $items ) - 1 === $i;
		echo '<li>' . ( $it[1] && ! $last ? '<a href="' . esc_url( $it[1] ) . '">' . esc_html( $it[0] ) . '</a>' : '<span' . ( $last ? ' aria-current="page"' : '' ) . '>' . esc_html( $it[0] ) . '</span>' ) . '</li>';
	}
	echo '</ol></nav>';
}

/**
 * FAQ list, also collected for FAQPage schema.
 *
 * @param array $items [question, answer] pairs.
 */
function boomyard_faq( $items ) {
	$GLOBALS['boomyard_faq'] = array_merge( $GLOBALS['boomyard_faq'] ?? array(), $items );
	echo '<div class="by-faq">';
	foreach ( $items as $qa ) {
		echo '<details class="by-faq__item"><summary>' . esc_html( $qa[0] ) . '</summary><div class="by-faq__a"><p>' . esc_html( $qa[1] ) . '</p></div></details>';
	}
	echo '</div>';
}

/**
 * Seller line for cards: avatar, name, rating.
 *
 * @param int $user_id Member.
 */
function boomyard_seller_line( $user_id ) {
	$r = boomyard_rating( $user_id );
	echo '<span class="by-sellerline">' . get_avatar( $user_id, 24, '', '', array( 'class' => 'by-avatar' ) ) . '<span class="by-sellerline__name">' . esc_html( boomyard_member_name( $user_id ) ) . '</span>';
	if ( 'verified' === get_user_meta( $user_id, '_by_verified', true ) ) {
		echo '<span class="by-verified" title="' . esc_attr__( 'ID verified', 'boomyard' ) . '">' . boomyard_icon( 'shield', 14 ) . '<span class="screen-reader-text">' . esc_html__( 'ID verified', 'boomyard' ) . '</span></span>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	if ( $r['count'] ) {
		/* translators: 1: average, 2: count */
		echo '<span class="by-sellerline__rating"><span aria-hidden="true">★ </span>' . esc_html( number_format_i18n( $r['avg'], 1 ) ) . ' <span class="by-muted">(' . esc_html( $r['count'] ) . ')</span><span class="screen-reader-text">' . esc_html( sprintf( __( 'Rated %1$s from %2$d reviews', 'boomyard' ), number_format_i18n( $r['avg'], 1 ), $r['count'] ) ) . '</span></span>';
	}
	echo '</span>';
}

/**
 * Section heading with an optional link.
 *
 * @param string $title Heading.
 * @param string $intro Intro.
 * @param string $link  URL.
 * @param string $label Link label.
 * @param string $id    Heading ID.
 */
function boomyard_section_head( $title, $intro = '', $link = '', $label = '', $id = '' ) {
	echo '<header class="by-section__head"><div><h2' . ( $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . '>' . esc_html( $title ) . '</h2>';
	if ( $intro ) {
		echo '<p>' . esc_html( $intro ) . '</p>';
	}
	echo '</div>';
	if ( $link ) {
		echo '<a class="by-more" href="' . esc_url( $link ) . '">' . esc_html( $label ) . '</a>';
	}
	echo '</header>';
}
