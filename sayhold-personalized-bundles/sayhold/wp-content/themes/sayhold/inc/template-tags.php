<?php
/**
 * Template helpers: icons, logo, breadcrumbs, shared copy blocks.
 *
 * @package Sayhold
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Inline SVG icon. Theme UI icons first, then the plugin's format and feature icons.
 *
 * @param string $name Icon name.
 * @param int    $size Pixel size.
 * @return string
 */
function sayhold_t_icon( $name, $size = 20 ) {
	$paths = array(
		'search'  => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/>',
		'bag'     => '<path d="M5 8h14l-1 12H6z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
		'user'    => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/>',
		'menu'    => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'   => '<path d="M6 6l12 12M18 6L6 18"/>',
		'filter'  => '<path d="M4 6h16M7 12h10M10 18h4"/>',
		'arrow'   => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'pin'     => '<path d="M12 21s-7-6.2-7-12a7 7 0 0 1 14 0c0 5.8-7 12-7 12z"/><circle cx="12" cy="9" r="2.5"/>',
		'shield'  => '<path d="M12 3l8 3v6c0 4.5-3.4 8.4-8 9-4.6-.6-8-4.5-8-9V6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>',
		'chevron' => '<path d="M6 9l6 6 6-6"/>',
		'mail'    => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
		'pen'     => '<path d="M4 20l4-1 11-11-3-3L5 16z"/><path d="M14 6l3 3"/>',
		'box'     => '<path d="M3 7l9-4 9 4v10l-9 4-9-4z"/><path d="M3 7l9 4 9-4M12 11v10"/>',
		'recycle' => '<path d="M7 19H4l3-5M17 19h3l-3-5M9 5l3-2 3 2M7.5 14L5 9.5M16.5 14l2.5-4.5M12 3v0"/><path d="M8 19h8"/>',
		'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/>',
		'pinterest' => '<circle cx="12" cy="12" r="9"/><path d="M11 8c3-1 5.5 1 4.5 4s-3.5 3-4 1.5M11.5 10l-2.5 11"/>',
	);
	if ( isset( $paths[ $name ] ) ) {
		return '<svg class="sh-ico sh-ico--' . esc_attr( $name ) . '" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
	}
	if ( function_exists( 'sayhold_icon' ) ) {
		return sayhold_icon( $name );
	}
	return '';
}

/**
 * Echo an icon.
 *
 * @param string $name Icon.
 * @param int    $size Size.
 */
function sayhold_the_icon( $name, $size = 20 ) {
	echo sayhold_t_icon( $name, $size ); // phpcs:ignore WordPress.Security.EscapeOutput
}

/**
 * The brand mark: a gift tag whose hole sends out sound arcs.
 *
 * @param int $size Height in px.
 * @return string
 */
function sayhold_mark_svg( $size = 34 ) {
	return '<svg class="sh-mark" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 48 48" aria-hidden="true" focusable="false"><path d="M10 14.5 20.5 6h17A3.5 3.5 0 0 1 41 9.5v29a3.5 3.5 0 0 1-3.5 3.5h-17L10 33.5z" fill="#b4462a" transform="rotate(-8 24 24)"/><circle cx="19" cy="24" r="3.6" fill="#fffdf9" transform="rotate(-8 24 24)"/><g fill="none" stroke="#fffdf9" stroke-width="2.6" stroke-linecap="round" transform="rotate(-8 24 24)"><path d="M26 18.5a8 8 0 0 1 0 11"/><path d="M31 15a13 13 0 0 1 0 18"/></g></svg>';
}

/**
 * Site logo: custom logo if set, otherwise the mark and wordmark.
 */
function sayhold_logo() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	echo '<a class="sh-logo" href="' . esc_url( home_url( '/' ) ) . '" rel="home">' . sayhold_mark_svg() . '<span class="sh-logo__word">sayhold</span><span class="screen-reader-text">' . esc_html( get_bloginfo( 'name' ) ) . '</span></a>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

/**
 * URL of a Sayhold page (falls back to home when the plugin is off).
 *
 * @param string $key Page key.
 * @return string
 */
function sayhold_url( $key ) {
	if ( function_exists( 'sayhold_page_url' ) ) {
		$u = sayhold_page_url( $key );
		if ( $u ) {
			return $u;
		}
	}
	if ( 'shop' === $key && function_exists( 'wc_get_page_permalink' ) ) {
		return wc_get_page_permalink( 'shop' );
	}
	return home_url( '/' );
}

/**
 * Shop URL.
 *
 * @param array $args Query args.
 * @return string
 */
function sayhold_shop_url( $args = array() ) {
	$base = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
	return $args ? add_query_arg( $args, $base ) : $base;
}

/**
 * Breadcrumb trail as [ label, url ] pairs. The last item has no URL.
 *
 * @return array
 */
function sayhold_breadcrumb_trail() {
	$trail = array( array( __( 'Home', 'sayhold' ), home_url( '/' ) ) );
	$shop  = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'shop' ) : 0;
	if ( function_exists( 'is_product' ) && is_product() ) {
		$trail[] = array( get_the_title( $shop ), get_permalink( $shop ) );
		$terms   = wc_get_product_terms( get_the_ID(), 'product_cat', array( 'orderby' => 'parent' ) );
		if ( $terms ) {
			$trail[] = array( $terms[0]->name, get_term_link( $terms[0] ) );
		}
		$trail[] = array( get_the_title(), '' );
	} elseif ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) {
		$t       = get_queried_object();
		$trail[] = array( get_the_title( $shop ), get_permalink( $shop ) );
		if ( $t && $t->parent ) {
			$p = get_term( $t->parent, $t->taxonomy );
			if ( $p && ! is_wp_error( $p ) ) {
				$trail[] = array( $p->name, get_term_link( $p ) );
			}
		}
		$trail[] = array( $t ? $t->name : '', '' );
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$trail[] = array( get_the_title( $shop ), '' );
	} elseif ( is_singular( 'post' ) ) {
		$blog = (int) get_option( 'page_for_posts' );
		if ( $blog ) {
			$trail[] = array( get_the_title( $blog ), get_permalink( $blog ) );
		}
		$trail[] = array( get_the_title(), '' );
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $a ) {
			$trail[] = array( get_the_title( $a ), get_permalink( $a ) );
		}
		$trail[] = array( get_the_title(), '' );
	} elseif ( is_home() ) {
		$blog    = (int) get_option( 'page_for_posts' );
		$trail[] = array( $blog ? get_the_title( $blog ) : __( 'Journal', 'sayhold' ), '' );
	} elseif ( is_category() || is_tag() ) {
		$trail[] = array( single_term_title( '', false ), '' );
	} elseif ( is_search() ) {
		/* translators: %s: search terms. */
		$trail[] = array( sprintf( __( 'Search: %s', 'sayhold' ), get_search_query() ), '' );
	} elseif ( is_404() ) {
		$trail[] = array( __( 'Not found', 'sayhold' ), '' );
	}
	return $trail;
}

/**
 * Print breadcrumbs.
 */
function sayhold_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}
	$trail = sayhold_breadcrumb_trail();
	echo '<nav class="sh-crumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'sayhold' ) . '"><ol>';
	foreach ( $trail as $i => $c ) {
		if ( $c[1] && $i < count( $trail ) - 1 ) {
			echo '<li><a href="' . esc_url( $c[1] ) . '">' . esc_html( $c[0] ) . '</a></li>';
		} else {
			echo '<li aria-current="page">' . esc_html( $c[0] ) . '</li>';
		}
	}
	echo '</ol></nav>';
}

/**
 * Page heading block used by pages and templates.
 *
 * @param string $title  Title.
 * @param string $lede   Lede text (plain).
 * @param string $eyebrow Small line above.
 */
function sayhold_page_head( $title, $lede = '', $eyebrow = '' ) {
	echo '<header class="sh-pagehead"><div class="sh-wrap">';
	sayhold_breadcrumbs();
	if ( $eyebrow ) {
		echo '<p class="sh-eyebrow">' . esc_html( $eyebrow ) . '</p>';
	}
	echo '<h1 class="sh-h1">' . esc_html( $title ) . '</h1>';
	if ( $lede ) {
		echo '<p class="sh-lede">' . esc_html( $lede ) . '</p>';
	}
	echo '</div></header>';
}

/**
 * The first paragraph of a page's content, as plain text (used as its lede).
 *
 * @param int $id Page.
 * @return string
 */
function sayhold_page_lede( $id = 0 ) {
	$post = get_post( $id ? $id : get_the_ID() );
	if ( ! $post ) {
		return '';
	}
	if ( preg_match( '#<p>(.*?)</p>#s', $post->post_content, $m ) ) {
		return wp_strip_all_tags( $m[1] );
	}
	return '';
}

/**
 * Journal card.
 *
 * @param int|WP_Post $post Post.
 */
function sayhold_post_card( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return;
	}
	?>
	<article class="sh-postcard">
		<a class="sh-postcard__media" href="<?php echo esc_url( get_permalink( $post ) ); ?>" tabindex="-1" aria-hidden="true">
			<?php
			if ( has_post_thumbnail( $post ) ) {
				echo get_the_post_thumbnail( $post, 'sayhold-card', array( 'loading' => 'lazy', 'alt' => '' ) );
			}
			?>
		</a>
		<div class="sh-postcard__body">
			<p class="sh-postcard__meta"><time datetime="<?php echo esc_attr( get_the_date( 'c', $post ) ); ?>"><?php echo esc_html( get_the_date( '', $post ) ); ?></time></p>
			<h3 class="sh-postcard__title"><a href="<?php echo esc_url( get_permalink( $post ) ); ?>"><?php echo esc_html( get_the_title( $post ) ); ?></a></h3>
			<p class="sh-postcard__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt( $post ), 22 ) ); ?></p>
		</div>
	</article>
	<?php
}

/**
 * The four-step flow, used on the home page and How it works.
 *
 * @return array[] Each: icon, title, text.
 */
function sayhold_steps() {
	return array(
		array( 'gift', __( 'Choose the hold', 'sayhold' ), __( 'Pick a piece from one of our six studios and add an engraving: names, a date, a word that only they will get.', 'sayhold' ) ),
		array( 'mic', __( 'Add the say', 'sayhold' ), __( 'Choose a video, voice note, playlist, photo story or timed letter. Record it now, after checkout, or with us on a free call.', 'sayhold' ) ),
		array( 'eye', __( 'Approve your proof', 'sayhold' ), __( 'We email a proof of the engraving within a working day. Nothing is made until you say it looks right.', 'sayhold' ) ),
		array( 'tap', __( 'Tap it for life', 'sayhold' ), __( 'Any phone opens the Say page with a tap, or the printed code. Hosted for life, and you can re-record it whenever you like.', 'sayhold' ) ),
	);
}

/**
 * The "Built to keep" promise.
 *
 * @return array[] Each: icon, title, text.
 */
function sayhold_promises() {
	return array(
		array( 'infinity', __( 'Hosted for life', 'sayhold' ), __( 'No subscription and no hosting fee. The Say page stays up as long as the piece does.', 'sayhold' ) ),
		array( 'shield', __( 'Free replacement tags', 'sayhold' ), __( 'If a tag ever stops working, we post a new one free. The code and the page stay the same.', 'sayhold' ) ),
		array( 'mic', __( 'Re-record any time', 'sayhold' ), __( 'Swap the recording, add a new note for next year, or lock it until a date. Your edit link never expires.', 'sayhold' ) ),
		array( 'leaf', __( 'Honest materials', 'sayhold' ), __( 'Offcuts, reclaimed wood, recycled paper and plastic-free packing, listed on every product page.', 'sayhold' ) ),
	);
}

/**
 * Pricing FAQ, shared by the pricing template and its FAQPage schema.
 *
 * @return array[] Each: question, answer.
 */
function sayhold_pricing_faq() {
	$free = function_exists( 'sayhold_setting' ) ? sayhold_setting( 'free_ship_over' ) : 75;
	$money = function ( $n ) {
		return function_exists( 'sayhold_money' ) ? sayhold_money( $n ) : '$' . $n;
	};
	return array(
		array( __( 'Is there a subscription or hosting fee for the Say page?', 'sayhold' ), __( 'No. The price of the piece includes its Say page, hosted for life. There is nothing to renew.', 'sayhold' ) ),
		/* translators: %s: amount. */
		array( __( 'How much is shipping?', 'sayhold' ), sprintf( __( 'Standard US shipping is %1$s and free on orders over %2$s. Express is %3$s. International tracked shipping is %4$s.', 'sayhold' ), $money( 6.95 ), $money( $free ), $money( 14.95 ), $money( 18 ) ) ),
		array( __( 'Can I change the recording after the gift arrives?', 'sayhold' ), __( 'Yes, as often as you like, from the private edit link in your emails or your account. The tag and code stay the same.', 'sayhold' ) ),
		array( __( 'Do you offer discounts for teams and weddings?', 'sayhold' ), __( 'Yes. Pricing drops automatically in the bag once you order ten or more personalised pieces. See the table above.', 'sayhold' ) ),
		array( __( 'What if I do not like the proof?', 'sayhold' ), __( 'Ask for changes on the proof page and we send a new one. There is no charge for revisions, and nothing is made until you approve.', 'sayhold' ) ),
		array( __( 'Does the recipient need an app?', 'sayhold' ), __( 'No. Most phones open the Say page with a tap. Older phones can scan or type the printed code instead.', 'sayhold' ) ),
	);
}

/**
 * Comparison of Sayhold against other ways to send something personal.
 *
 * @return array [ columns, rows ]
 */
function sayhold_vs_table() {
	$cols = array(
		__( 'Sayhold piece', 'sayhold' ),
		__( 'Engraved-only gift', 'sayhold' ),
		__( 'Video greeting app', 'sayhold' ),
		__( 'Digital photo frame', 'sayhold' ),
	);
	$rows = array(
		array( __( 'Something to keep on a shelf', 'sayhold' ), array( 1, 1, 0, 1 ) ),
		array( __( 'Plays a voice or video', 'sayhold' ), array( 1, 0, 1, 1 ) ),
		array( __( 'Works without an app or account', 'sayhold' ), array( 1, 1, 0, 0 ) ),
		array( __( 'Needs charging or Wi-Fi setup', 'sayhold' ), array( 0, 0, 0, 1 ) ),
		array( __( 'Message can be changed later', 'sayhold' ), array( 1, 0, 2, 1 ) ),
		array( __( 'Proof approved before making', 'sayhold' ), array( 1, 2, 0, 0 ) ),
		array( __( 'Ongoing fees', 'sayhold' ), array( 0, 0, 2, 2 ) ),
		array( __( 'Made by a named small studio', 'sayhold' ), array( 1, 2, 0, 0 ) ),
	);
	return array( $cols, $rows );
}

/**
 * Cell for the comparison table: 1 yes, 0 no, 2 sometimes.
 *
 * @param int $v Value.
 * @return string
 */
function sayhold_vs_cell( $v ) {
	if ( 1 === $v ) {
		return '<span class="sh-yes">' . sayhold_t_icon( 'check', 16 ) . '<span class="screen-reader-text">' . esc_html__( 'Yes', 'sayhold' ) . '</span></span>';
	}
	if ( 2 === $v ) {
		return '<span class="sh-maybe">' . esc_html__( 'Sometimes', 'sayhold' ) . '</span>';
	}
	return '<span class="sh-no" aria-label="' . esc_attr__( 'No', 'sayhold' ) . '">—</span>';
}
