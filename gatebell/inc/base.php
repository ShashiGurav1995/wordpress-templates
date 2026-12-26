<?php
/**
 * Supports, assets, menus and the settings this theme passes to Coursebench.
 *
 * @package Gatebell
 */

defined( 'ABSPATH' ) || exit;

/** One value from the theme's config. */
function cbt_get( $key, $default = '' ) {
	static $config = null;
	if ( null === $config ) {
		$config = cbt_config();
	}
	return isset( $config[ $key ] ) ? $config[ $key ] : $default;
}

/** Home page text: the Customizer value, or the theme's default. */
function cbt_t( $key ) {
	$fields = cbt_get( 'text', array() );
	return get_theme_mod( 'cbt_' . $key, isset( $fields[ $key ] ) ? $fields[ $key ][1] : '' );
}

/** One of the theme's photos: the owner's choice from the Customizer, or the one that came with the theme. */
function cbt_img( $key, $class = '', $first = false ) {
	$photos = cbt_get( 'photos', array() );
	if ( ! isset( $photos[ $key ] ) ) {
		return '';
	}
	$own  = (int) get_theme_mod( 'cbt_photo_' . $key, 0 );
	$load = $first ? array( 'loading' => 'eager', 'fetchpriority' => 'high' ) : array( 'loading' => 'lazy' );
	if ( $own && wp_attachment_is_image( $own ) ) {
		return wp_get_attachment_image( $own, 'large', false, array( 'class' => $class ) + $load );
	}
	$file = get_template_directory() . '/assets/img/' . $photos[ $key ][0] . '.webp';
	$size = is_readable( $file ) ? getimagesize( $file ) : array( 1200, 800 );
	$atts = '';
	foreach ( $load as $name => $value ) {
		$atts .= ' ' . $name . '="' . $value . '"';
	}
	return sprintf( '<img class="%s" src="%s" width="%d" height="%d" alt="%s" decoding="async"%s>', esc_attr( $class ), esc_url( get_template_directory_uri() . '/assets/img/' . $photos[ $key ][0] . '.webp' ), $size[0], $size[1], esc_attr( $photos[ $key ][1] ), $atts );
}

/** Is the learning plugin running? */
function cbt_ready() {
	return function_exists( cbt_get( 'needs', 'cbn_card' ) );
}

/** Address of a plugin page. */
function cbt_url( $page, $args = array() ) {
	return cbt_ready() ? cbn_page_url( $page, $args ) : home_url( '/' );
}

/** Address of the catalogue. */
function cbt_catalogue() {
	$link = get_post_type_archive_link( 'cbn_course' );
	return $link ? $link : home_url( '/' );
}

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'gatebell', get_template_directory() . '/languages' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 320, 'flex-width' => true, 'flex-height' => true ) );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		add_editor_style( array( 'assets/css/fonts.css', 'assets/css/editor.css' ) );
		add_post_type_support( 'page', 'excerpt' );
		register_nav_menus( array( 'primary' => __( 'Main menu', 'gatebell' ), 'footer' => __( 'Footer menu', 'gatebell' ) ) );
		if ( ! isset( $GLOBALS['content_width'] ) ) {
			$GLOBALS['content_width'] = 760;
		}
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$uri = get_template_directory_uri();
		wp_enqueue_style( 'cbt-fonts', $uri . '/assets/css/fonts.css', array(), CBT_VERSION );
		wp_enqueue_style( 'cbt-style', get_stylesheet_uri(), array( 'cbt-fonts' ), CBT_VERSION );
		wp_add_inline_style( 'cbt-style', cbt_colour_css() );
		wp_enqueue_script( 'cbt-base', $uri . '/assets/js/base.js', array(), CBT_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
		if ( is_front_page() || cbt_get( 'js_everywhere' ) ) {
			wp_enqueue_script( 'cbt-home', $uri . '/assets/js/home.js', array( 'cbt-base' ), CBT_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
		}
		if ( is_singular( 'post' ) && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
);

/** Load the two main font files early, so headlines don't jump. */
add_action(
	'wp_head',
	function () {
		foreach ( cbt_get( 'preload', array() ) as $file ) {
			printf( '<link rel="preload" as="font" type="font/woff2" crossorigin href="%s">' . "\n", esc_url( get_template_directory_uri() . '/assets/fonts/' . $file ) );
		}
		if ( ! has_site_icon() ) {
			printf( '<link rel="icon" type="image/svg+xml" href="%s">' . "\n", esc_url( get_template_directory_uri() . '/assets/img/logo-mark.svg' ) );
		}
	},
	1
);

/** Logo: the uploaded one, or this theme's mark and the site name. */
function cbt_logo() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	echo '<a class="cbt-logo" href="' . esc_url( home_url( '/' ) ) . '" rel="home">';
	echo cbt_mark(); // phpcs:ignore WordPress.Security.EscapeOutput -- Static SVG from the theme.
	echo '<span>' . esc_html( get_bloginfo( 'name' ) ) . '</span></a>';
}

/** Menu, with a sensible fallback before one is set up. */
function cbt_menu( $location ) {
	wp_nav_menu(
		array(
			'theme_location' => $location,
			'container'      => false,
			'menu_class'     => 'cbt-menu',
			'depth'          => 'primary' === $location ? 2 : 1,
			'fallback_cb'    => function () {
				echo '<ul class="cbt-menu"><li><a href="' . esc_url( cbt_catalogue() ) . '">' . esc_html__( 'Catalogue', 'gatebell' ) . '</a></li></ul>';
			},
		)
	);
}

/** Log in or dashboard links. */
function cbt_account() {
	if ( is_user_logged_in() ) {
		if ( cbt_ready() && cbn_is_instructor() ) {
			echo '<a class="cbt-plain" href="' . esc_url( cbt_url( 'teach' ) ) . '">' . esc_html__( 'Teach', 'gatebell' ) . '</a>';
		}
		echo '<a class="cbn-btn" href="' . esc_url( cbt_url( 'dashboard' ) ) . '">' . esc_html( cbt_get( 'dashboard_label', __( 'My learning', 'gatebell' ) ) ) . '</a>';
		return;
	}
	echo '<a class="cbn-btn" href="' . esc_url( cbt_url( 'login' ) ) . '">' . esc_html__( 'Log in', 'gatebell' ) . '</a>';
}

/** Header controls shared by every theme: menu button plus the menu. */
function cbt_nav() {
	echo '<button class="cbt-burger" type="button" aria-expanded="false" aria-controls="cbt-nav"><i aria-hidden="true"></i><span>' . esc_html__( 'Menu', 'gatebell' ) . '</span></button>';
	echo '<nav class="cbt-nav" id="cbt-nav" aria-label="' . esc_attr__( 'Main', 'gatebell' ) . '">';
	cbt_menu( 'primary' );
	echo '<div class="cbt-account">';
	cbt_account();
	echo '</div></nav>';
}

/** Questions on the home page: editable in the Customizer as "Question | Answer" lines. */
function cbt_faq() {
	$pairs = array();
	foreach ( preg_split( '/\r\n|\r|\n/', cbt_t( 'faq' ) ) as $line ) {
		$pair = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( 2 === count( $pair ) && $pair[0] ) {
			$pairs[] = $pair;
		}
	}
	return $pairs;
}

/** Print the questions. */
function cbt_faq_html() {
	foreach ( cbt_faq() as $pair ) {
		echo '<details class="cbn-faq"><summary>' . esc_html( $pair[0] ) . '</summary><p>' . esc_html( $pair[1] ) . '</p></details>';
	}
}

/** Pass the theme's choices to Coursebench. */
foreach ( array(
	'cbn_home_title'        => 'seo_title',
	'cbn_home_description'  => 'seo_description',
	'cbn_archive_title'     => 'archive_title',
	'cbn_archive_intro'     => 'archive_intro',
	'cbn_slugs'             => 'slugs',
	'cbn_course_names'      => 'names',
	'cbn_parent_signup'     => 'parents',
) as $cbt_hook => $cbt_key ) {
	add_filter(
		$cbt_hook,
		function ( $value ) use ( $cbt_key ) {
			$own = cbt_get( $cbt_key, null );
			if ( null === $own ) {
				return $value;
			}
			return is_array( $own ) && 'slugs' === $cbt_key ? array_merge( $value, $own ) : $own;
		}
	);
}
add_filter( 'cbn_home_faq', 'cbt_faq' );
add_filter( 'cbn_share_image', function () { return get_template_directory_uri() . '/screenshot.png'; } );
add_filter( 'cbn_cover_art', function ( $html, $course_id ) { return cbt_cover( abs( crc32( 'c' . $course_id ) ) % 997 ); }, 10, 2 );
add_filter( 'cbn_page_list', function ( $pages ) { return array_merge( $pages, cbt_get( 'pages', array() ) ); } );

/** Keep only the tabs this site needs, in this order. */
foreach ( array( 'cbn_dashboard_tabs' => 'dashboard_tabs', 'cbn_teach_tabs' => 'teach_tabs' ) as $cbt_hook => $cbt_key ) {
	add_filter(
		$cbt_hook,
		function ( $tabs ) use ( $cbt_key ) {
			$order = cbt_get( $cbt_key, array() );
			return $order ? array_intersect_key( array_replace( array_flip( $order ), $tabs ), array_flip( $order ) ) : $tabs;
		}
	);
}

/** This site's own words for "course" and "instructor" (English only; translations are untouched). */
function cbt_words( $text ) {
	foreach ( cbt_get( 'words', array() ) as $from => $to ) {
		$text = preg_replace( '/\b' . $from . '\b/', $to, $text );
		$text = preg_replace( '/\b' . ucfirst( $from ) . '\b/', ucfirst( $to ), $text );
	}
	return $text;
}
if ( ! is_admin() ) {
	add_filter( 'gettext_coursebench', 'cbt_words' );
	add_filter( 'ngettext_coursebench', 'cbt_words' );
}

/** Without the plugin there is nothing to show yet, so say so. */
add_filter(
	'template_include',
	function ( $template ) {
		return cbt_ready() ? $template : get_template_directory() . '/inc/needs-plugin.php';
	},
	99
);

add_filter( 'excerpt_length', function () { return 28; } );
add_filter( 'excerpt_more', function () { return '…'; } );

/** Friendly gap-filler for a catalogue with nothing in it yet. */
function cbt_none() {
	if ( cbn_featured( 1 ) ) {
		return;
	}
	echo '<div class="cbn-panel cbn-empty"><p>' . esc_html__( 'Nothing here yet. Check back soon.', 'gatebell' ) . '</p>';
	if ( current_user_can( 'edit_cbn_courses' ) ) {
		echo '<p><a class="cbn-btn" href="' . esc_url( admin_url( 'post-new.php?post_type=cbn_course' ) ) . '">' . esc_html__( 'Add the first one', 'gatebell' ) . '</a></p>';
	}
	echo '</div>';
}
