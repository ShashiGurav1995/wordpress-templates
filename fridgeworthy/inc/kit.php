<?php
/** Theme set-up, editable text, menus and the one-click installer. */
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'fridgeworthy', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 320, 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_editor_style( 'assets/kit.css' );
	register_nav_menus( array( 'main' => __( 'Main menu', 'fridgeworthy' ), 'footer' => __( 'Footer menu', 'fridgeworthy' ) ) );
	if ( ! isset( $GLOBALS['content_width'] ) ) {
		$GLOBALS['content_width'] = 760;
	}
} );

add_action( 'wp_enqueue_scripts', function () {
	$v = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'fridgeworthy-kit', get_template_directory_uri() . '/assets/kit.css', wp_style_is( 'lce', 'registered' ) ? array( 'lce' ) : array(), $v );
	wp_enqueue_style( 'fridgeworthy', get_template_directory_uri() . '/assets/theme.css', array( 'fridgeworthy-kit' ), $v );
	wp_enqueue_script( 'fridgeworthy-kit', get_template_directory_uri() . '/assets/kit.js', array(), $v, true );
	wp_enqueue_script( 'fridgeworthy', get_template_directory_uri() . '/assets/theme.js', array_merge( array( 'fridgeworthy-kit' ), wp_script_is( 'lce-planner', 'registered' ) ? array( 'lce-planner' ) : array() ), $v, true );
	$accent = get_theme_mod( 'frw_accent' );
	if ( $accent && sanitize_hex_color( $accent ) ) {
		$c   = sscanf( $accent, '#%2x%2x%2x' );
		$lum = ( 299 * $c[0] + 587 * $c[1] + 114 * $c[2] ) / 1000;
		wp_add_inline_style( 'fridgeworthy', ':root{--accent:' . sanitize_hex_color( $accent ) . ';--on-accent:' . ( $lum > 140 ? '#111827' : '#ffffff' ) . '}' );
	}
	if ( is_singular() && comments_open() ) {
		wp_enqueue_script( 'comment-reply' );
	}
}, 20 );

add_action( 'wp_head', function () {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( get_template_directory_uri() . '/assets/icon.svg' ) . "\">\n";
	}
}, 3 );

/** Text on the home page. Edit it under Appearance > Customize > Home page. */
function frw_t( $key ) {
	$d = frw_texts();
	return get_theme_mod( 'frw_' . $key, isset( $d[ $key ] ) ? $d[ $key ][1] : '' );
}

add_action( 'customize_register', function ( $c ) {
	$c->add_section( 'frw_home', array( 'title' => __( 'Home page', 'fridgeworthy' ), 'priority' => 30 ) );
	foreach ( frw_texts() as $k => $f ) {
		$c->add_setting( 'frw_' . $k, array( 'default' => $f[1], 'sanitize_callback' => 'sanitize_textarea_field' ) );
		$c->add_control( 'frw_' . $k, array( 'section' => 'frw_home', 'label' => $f[0], 'type' => strlen( $f[1] ) > 60 ? 'textarea' : 'text' ) );
	}
	$c->add_setting( 'frw_accent', array( 'default' => '', 'sanitize_callback' => 'sanitize_hex_color' ) );
	$c->add_control( new WP_Customize_Color_Control( $c, 'frw_accent', array( 'section' => 'colors', 'label' => __( 'Button colour', 'fridgeworthy' ) ) ) );
} );

function frw_ready() {
	return function_exists( 'lce_tpl' ) && get_option( 'lce_pages' );
}

function frw_link( $key ) {
	return function_exists( 'lce_page_url' ) ? lce_page_url( $key ) : home_url( '/' );
}

function frw_archive( $type = 'course' ) {
	$l = get_post_type_archive_link( 'lce_' . $type );
	return $l ? $l : home_url( '/' );
}

/** Used until the owner builds a menu of their own. */
function frw_menu_fallback( $args ) {
	echo '<ul class="' . esc_attr( $args['menu_class'] ) . '">';
	foreach ( frw_default_menu() as $m ) {
		$here = untrailingslashit( strtok( $m[1], '?' ) ) === untrailingslashit( home_url( strtok( isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/', '?' ) ) );
		printf( '<li%s><a href="%s"%s>%s</a></li>', $here ? ' class="current-menu-item"' : '', esc_url( $m[1] ), $here ? ' aria-current="page"' : '', esc_html( $m[0] ) );
	}
	echo '</ul>';
}

function frw_nav( $location = 'main' ) {
	wp_nav_menu( array( 'theme_location' => $location, 'container' => false, 'menu_class' => 'nav-list', 'depth' => 'main' === $location ? 2 : 1, 'fallback_cb' => 'frw_menu_fallback' ) );
}

function frw_brand() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	echo '<a class="brand" href="' . esc_url( home_url( '/' ) ) . '" rel="home">' . frw_logo() . '<span>' . esc_html( get_bloginfo( 'name' ) ) . '</span></a>'; // phpcs:ignore -- fixed SVG.
}

function frw_account_link() {
	if ( ! frw_ready() ) {
		return;
	}
	printf( '<a class="head-account" href="%s">%s</a>', esc_url( frw_link( is_user_logged_in() ? 'dashboard' : 'account' ) ), esc_html( is_user_logged_in() ? lce_profile( 'dashboard' ) : __( 'Log in', 'fridgeworthy' ) ) );
}

function frw_courses( $n = 6 ) {
	return frw_ready() ? lce_get_courses( array( 'count' => $n ) ) : array();
}

function frw_providers( $n = 6 ) {
	return frw_ready() ? get_posts( array( 'post_type' => 'lce_provider', 'numberposts' => $n ) ) : array();
}

function frw_terms( $tax, $n = 20 ) {
	$t = frw_ready() ? get_terms( array( 'taxonomy' => 'lce_' . $tax, 'number' => $n, 'orderby' => 'count', 'order' => 'DESC' ) ) : array();
	return is_wp_error( $t ) ? array() : $t;
}

/** Position of a course's subject in the list of subjects, for steady colours. */
function frw_subject_no( $id ) {
	static $all = null;
	if ( null === $all ) {
		$t   = get_terms( array( 'taxonomy' => 'lce_subject', 'hide_empty' => false, 'orderby' => 'term_id', 'fields' => 'ids' ) );
		$all = is_wp_error( $t ) ? array() : array_flip( $t );
	}
	$k = lce_term( $id, 'subject', 'term_id' );
	return isset( $all[ $k ] ) ? $all[ $k ] : 0;
}

function frw_faq_html() {
	$q = frw_faq();
	echo '<div class="faq">';
	foreach ( $q as $x ) {
		echo '<details><summary>' . esc_html( $x[0] ) . '</summary><p>' . esc_html( $x[1] ) . '</p></details>';
	}
	echo '</div>';
	if ( function_exists( 'lce_ld_faq' ) ) {
		lce_ld_faq( $q );
	}
}

/** Real reviews only: this prints nothing until learners have written some. */
function frw_latest_reviews( $n = 3 ) {
	return frw_ready() ? get_comments( array( 'type' => 'lce_review', 'status' => 'approve', 'number' => $n ) ) : array();
}

function frw_reviews_html( $title ) {
	$r = frw_latest_reviews();
	if ( ! $r ) {
		return;
	}
	echo '<section class="band band-reviews"><div class="wrap"><h2>' . esc_html( $title ) . '</h2><div class="quotes">';
	foreach ( $r as $c ) {
		echo '<blockquote>' . lce_stars( (int) get_comment_meta( $c->comment_ID, 'lce_rating', true ) ) . '<p>' . esc_html( wp_trim_words( $c->comment_content, 45 ) ) . '</p><footer>' . esc_html( $c->comment_author ) . ', <a href="' . esc_url( get_permalink( $c->comment_post_ID ) ) . '">' . esc_html( get_the_title( $c->comment_post_ID ) ) . '</a></footer></blockquote>'; // phpcs:ignore
	}
	echo '</div></div></section>';
}

function frw_guides_html( $title ) {
	$p = get_posts( array( 'numberposts' => 3 ) );
	if ( ! $p ) {
		return;
	}
	echo '<section class="band band-guides"><div class="wrap"><h2>' . esc_html( $title ) . '</h2><ul class="guides">';
	foreach ( $p as $x ) {
		echo '<li><a href="' . esc_url( get_permalink( $x ) ) . '">' . esc_html( get_the_title( $x ) ) . '</a><p>' . esc_html( get_the_excerpt( $x ) ) . '</p></li>';
	}
	echo '</ul></div></section>';
}

/* ---------- One-click set-up ---------- */

add_action( 'admin_menu', function () {
	/* translators: %s: theme name */
	add_theme_page( sprintf( __( 'Set up %s', 'fridgeworthy' ), 'Fridgeworthy' ), sprintf( __( 'Set up %s', 'fridgeworthy' ), 'Fridgeworthy' ), 'activate_plugins', 'fridgeworthy-setup', 'frw_setup_page' );
} );
add_action( 'admin_notices', function () {
	$s = get_current_screen();
	if ( current_user_can( 'activate_plugins' ) && ( ! get_option( 'lce_ready' ) || frw_engine_old() ) && $s && 'appearance_page_fridgeworthy-setup' !== $s->id ) {
		/* translators: %s: theme name */
		echo '<div class="notice notice-info"><p><strong>' . esc_html( sprintf( __( '%s needs one more step.', 'fridgeworthy' ), 'Fridgeworthy' ) ) . '</strong> <a class="button button-primary" href="' . esc_url( admin_url( 'themes.php?page=fridgeworthy-setup' ) ) . '">' . esc_html__( 'Finish set-up', 'fridgeworthy' ) . '</a></p></div>';
	}
} );

/** True when this theme brings a newer engine than the one installed. */
function frw_engine_old() {
	return defined( 'LCE_VERSION' ) && version_compare( LCE_VERSION, '1.1.0', '<' );
}

function frw_put_engine() {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	$ok = WP_Filesystem() && true === unzip_file( get_template_directory() . '/bundled/learncore-engine.zip', WP_PLUGIN_DIR );
	wp_clean_plugins_cache();
	if ( function_exists( 'wp_opcache_invalidate_directory' ) ) {
		wp_opcache_invalidate_directory( WP_PLUGIN_DIR . '/learncore-engine' );
	}
	return $ok;
}

function frw_setup_page() {
	echo '<div class="wrap"><h1>' . esc_html( sprintf( /* translators: %s: theme name */ __( 'Set up %s', 'fridgeworthy' ), 'Fridgeworthy' ) ) . '</h1>';
	if ( isset( $_GET['fail'] ) ) { // phpcs:ignore
		echo '<div class="notice notice-error"><p>' . esc_html__( 'The Learncore Engine plugin couldn’t be installed automatically. Upload learncore-engine.zip from the theme’s “bundled” folder under Plugins > Add New, activate it, then come back.', 'fridgeworthy' ) . '</p></div>';
	}
	if ( get_option( 'lce_ready' ) && function_exists( 'lce_tpl' ) && ! frw_engine_old() ) {
		echo '<p>' . esc_html__( 'Your site is ready.', 'fridgeworthy' ) . '</p><p><a class="button button-primary" href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'View site', 'fridgeworthy' ) . '</a> <a class="button" href="' . esc_url( admin_url( 'admin.php?page=lce' ) ) . '">' . esc_html__( 'Payments and settings', 'fridgeworthy' ) . '</a> <a class="button" href="' . esc_url( admin_url( 'customize.php' ) ) . '">' . esc_html__( 'Change text and logo', 'fridgeworthy' ) . '</a></p><h2>' . esc_html__( 'Sample content', 'fridgeworthy' ) . '</h2><p>' . esc_html( sprintf( /* translators: %s: theme name */ __( 'Load the sample content made for %s. This first deletes sample content from this or another of our themes, including samples you’ve edited. Anything you created yourself stays.', 'fridgeworthy' ), 'Fridgeworthy' ) ) . '</p><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="frw_samples">';
		wp_nonce_field( 'frw_samples' );
		submit_button( __( 'Load sample content', 'fridgeworthy' ), 'secondary' );
		echo '</form></div>';
		return;
	}
	if ( get_option( 'lce_ready' ) && frw_engine_old() ) {
		echo '<p>' . esc_html__( 'This theme comes with a newer Learncore Engine plugin. Updating adds any missing pages and keeps your content, orders and settings as they are.', 'fridgeworthy' ) . '</p><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="frw_setup">';
		wp_nonce_field( 'frw_setup' );
		submit_button( __( 'Update the engine', 'fridgeworthy' ) );
		echo '</form></div>';
		return;
	}
	echo '<p>' . esc_html__( 'This installs the Learncore Engine plugin that comes with the theme, creates the pages, and sets your home page.', 'fridgeworthy' ) . '</p><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="frw_setup">';
	wp_nonce_field( 'frw_setup' );
	echo '<p><label><input type="checkbox" name="demo" value="1" checked> ' . esc_html__( 'Add sample content so the site isn’t empty (you can remove it in one click)', 'fridgeworthy' ) . '</label></p>';
	submit_button( __( 'Install and set up', 'fridgeworthy' ) );
	echo '</form></div>';
}

add_action( 'admin_post_frw_setup', function () {
	check_admin_referer( 'frw_setup' );
	if ( ! current_user_can( 'activate_plugins' ) || ! current_user_can( 'install_plugins' ) ) {
		wp_die( esc_html__( 'You can’t install plugins on this site.', 'fridgeworthy' ) );
	}
	// An update never adds sample content to a site that's already running.
	$demo = ! empty( $_REQUEST['demo'] ) && ! get_option( 'lce_ready' );
	if ( frw_engine_old() && empty( $_REQUEST['tried'] ) ) {
		$url = add_query_arg( array( 'tried' => 1, 'action' => 'frw_setup', 'demo' => $demo ? 1 : 0, '_wpnonce' => wp_create_nonce( 'frw_setup' ) ), admin_url( 'admin-post.php' ) );
		wp_safe_redirect( frw_put_engine() ? $url : admin_url( 'themes.php?page=fridgeworthy-setup&fail=1' ) );
		exit;
	}
	if ( ! function_exists( 'lce_tpl' ) ) {
		$file = 'learncore-engine/learncore-engine.php';
		if ( ! file_exists( WP_PLUGIN_DIR . '/' . $file ) && ! frw_put_engine() ) {
			wp_safe_redirect( admin_url( 'themes.php?page=fridgeworthy-setup&fail=1' ) );
			exit;
		}
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
		if ( is_wp_error( activate_plugin( $file ) ) ) {
			wp_safe_redirect( admin_url( 'themes.php?page=fridgeworthy-setup&fail=1' ) );
			exit;
		}
		// Load the plugin the normal way before building pages with it.
		wp_safe_redirect( add_query_arg( array( 'action' => 'frw_setup', 'demo' => $demo ? 1 : 0, '_wpnonce' => wp_create_nonce( 'frw_setup' ) ), admin_url( 'admin-post.php' ) ) );
		exit;
	}
	lce_setup_site( $demo );
	wp_safe_redirect( admin_url( 'themes.php?page=fridgeworthy-setup' ) );
	exit;
} );

add_action( 'admin_post_frw_samples', function () {
	check_admin_referer( 'frw_samples' );
	if ( ! current_user_can( 'activate_plugins' ) || ! function_exists( 'lce_setup_site' ) ) {
		wp_die( esc_html__( 'You can’t do that on this site.', 'fridgeworthy' ) );
	}
	lce_demo_remove();
	lce_setup_site( true );
	wp_safe_redirect( admin_url( 'themes.php?page=fridgeworthy-setup' ) );
	exit;
} );
