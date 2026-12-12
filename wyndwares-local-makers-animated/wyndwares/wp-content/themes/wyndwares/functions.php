<?php
/**
 * Wyndwares theme bootstrap.
 *
 * @package Wyndwares
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WYNDWARES_VERSION', '1.1.0' );
define( 'WYNDWARES_DIR', get_template_directory() );
define( 'WYNDWARES_URI', get_template_directory_uri() );

require_once WYNDWARES_DIR . '/inc/template-tags.php';
require_once WYNDWARES_DIR . '/inc/customizer.php';
require_once WYNDWARES_DIR . '/inc/seo.php';

/**
 * Is the marketplace plugin active?
 *
 * @return bool
 */
function wyndwares_core() {
	return function_exists( 'wynd_listing_card' );
}

/**
 * Theme supports, menus, image sizes.
 */
function wyndwares_setup() {
	load_theme_textdomain( 'wyndwares', WYNDWARES_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_image_size( 'wyndwares-wide', 1200, 675, true );
	add_image_size( 'wyndwares-square', 640, 640, true );

	register_nav_menus(
		array(
			'primary'        => __( 'Primary navigation', 'wyndwares' ),
			'footer-explore' => __( 'Footer: Explore', 'wyndwares' ),
			'footer-sell'    => __( 'Footer: Makers', 'wyndwares' ),
			'footer-help'    => __( 'Footer: Help', 'wyndwares' ),
		)
	);
}
add_action( 'after_setup_theme', 'wyndwares_setup' );

add_action(
	'after_setup_theme',
	function () {
		$GLOBALS['content_width'] = 760;
	},
	0
);

/**
 * Widget area for the journal.
 */
add_action(
	'widgets_init',
	function () {
		register_sidebar(
			array(
				'name'          => __( 'Journal sidebar', 'wyndwares' ),
				'id'            => 'journal',
				'before_widget' => '<section id="%1$s" class="side-box widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="side-box__title">',
				'after_title'   => '</h2>',
			)
		);
	}
);

/**
 * Assets.
 */
function wyndwares_assets() {
	wp_enqueue_style(
		'wyndwares-fonts',
		'https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wdth,wght@12..96,75..100,300..800&display=swap',
		array(),
		null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	);
	wp_enqueue_style( 'wyndwares', get_stylesheet_uri(), array( 'wyndwares-fonts' ), WYNDWARES_VERSION );
	wp_enqueue_script( 'wyndwares', WYNDWARES_URI . '/assets/js/theme.js', array(), WYNDWARES_VERSION, true );
	wp_localize_script(
		'wyndwares',
		'WyndData',
		array(
			'currency'   => function_exists( 'wynd_opt' ) ? wynd_opt( 'currency' ) : '£',
			'compareUrl' => function_exists( 'wynd_page_url' ) ? wynd_page_url( 'compare' ) : home_url( '/compare/' ),
			'i18n'       => array(
				'compare'     => __( 'Compare', 'wyndwares' ),
				'compareMax'  => __( 'You can compare up to 3 listings. Remove one first.', 'wyndwares' ),
				'compareMin'  => __( 'Pick at least 2 listings to compare.', 'wyndwares' ),
				'clear'       => __( 'Remove', 'wyndwares' ),
				/* translators: %s: amount */
				'calcStarter' => __( 'Starter is cheaper for you, by %s a month.', 'wyndwares' ),
				/* translators: %s: amount */
				'calcStudio'  => __( 'Studio saves you %s a month.', 'wyndwares' ),
				'calcSame'    => __( 'Both plans cost the same at this level.', 'wyndwares' ),
			),
		)
	);
	// Motion layer (animated edition).
	wp_enqueue_style( 'wyndwares-motion', WYNDWARES_URI . '/assets/css/motion.css', array( 'wyndwares' ), WYNDWARES_VERSION );
	wp_enqueue_script( 'wyndwares-motion', WYNDWARES_URI . '/assets/js/motion.js', array( 'wyndwares' ), WYNDWARES_VERSION, true );
	wp_localize_script(
		'wyndwares-motion',
		'WyndMotion',
		array(
			'name'    => get_bloginfo( 'name' ),
			/* translators: %s: city */
			'tagline' => function_exists( 'wynd_city' ) ? sprintf( __( 'Made by hand along the lanes of %s', 'wyndwares' ), wynd_city() ) : __( 'Made by hand, sold close to home', 'wyndwares' ),
			'pause'   => __( 'Pause animations', 'wyndwares' ),
			'play'    => __( 'Play animations', 'wyndwares' ),
			'skip'    => __( 'Skip intro', 'wyndwares' ),
			'top'     => __( 'Back to top', 'wyndwares' ),
			'phrases' => array(
				__( 'A mug for slow mornings…', 'wyndwares' ),
				__( 'A wedding gift, made to order…', 'wyndwares' ),
				__( 'A pottery class for two…', 'wyndwares' ),
				__( 'Hand-knitted socks…', 'wyndwares' ),
				__( 'A silver ring that fits…', 'wyndwares' ),
			),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'wyndwares_assets' );

/**
 * Motion boot script: runs before paint so starting states, the intro and the
 * page wipe never flash. Motion is skipped for prefers-reduced-motion and when the
 * visitor paused it. If motion.js has not started within 4s, the page falls back
 * to the static design.
 */
function wyndwares_motion_boot() {
	$intro = is_front_page() && ! is_customize_preview() && ! is_paged();
	?>
	<script>
	(function (d, w) {
		var h = d.documentElement, off = false, seen = false, wipe = false;
		try { off = w.localStorage.getItem('wyMotion') === 'off'; } catch (e) {}
		if (off || (w.matchMedia && w.matchMedia('(prefers-reduced-motion: reduce)').matches)) { return; }
		try { seen = w.sessionStorage.getItem('wyIntro') === '1'; wipe = w.sessionStorage.getItem('wyWipe') === '1'; w.sessionStorage.removeItem('wyWipe'); } catch (e) {}
		h.classList.add('wy-motion');
		if (wipe) { h.classList.add('wy-arrive'); } else if (<?php echo $intro ? 'true' : 'false'; ?> && !seen && w.self === w.top) { h.classList.add('wy-intro'); }
		w.setTimeout(function () {
			if (!h.classList.contains('wy-ready')) { h.classList.remove('wy-motion', 'wy-intro', 'wy-arrive'); }
		}, 4000);
	})(document, window);
	</script>
	<?php
}
add_action( 'wp_head', 'wyndwares_motion_boot', 1 );

/**
 * Preconnect to Google Fonts.
 */
add_filter(
	'wp_resource_hints',
	function ( $urls, $type ) {
		if ( 'preconnect' === $type ) {
			$urls[] = array(
				'href' => 'https://fonts.gstatic.com',
				'crossorigin',
			);
		}
		return $urls;
	},
	10,
	2
);

/**
 * Flag JS early so no-JS visitors keep the open filter rail and menu.
 */
add_action(
	'wp_head',
	function () {
		echo "<script>document.documentElement.classList.add('js');</script>\n";
	},
	0
);

/**
 * Favicon fallback when no site icon is set.
 */
add_action(
	'wp_head',
	function () {
		if ( ! has_site_icon() ) {
			echo '<link rel="icon" href="' . esc_url( WYNDWARES_URI . '/assets/img/favicon.svg' ) . '" type="image/svg+xml">' . "\n";
		}
		echo '<meta name="theme-color" content="#1F3A60">' . "\n";
	},
	2
);

/**
 * Body classes.
 */
add_filter(
	'body_class',
	function ( $classes ) {
		if ( is_page_template( 'page-templates/template-app.php' ) ) {
			$classes[] = 'is-app';
		}
		if ( ! wyndwares_core() ) {
			$classes[] = 'no-core';
		}
		return $classes;
	}
);

/**
 * Excerpt length / more.
 */
add_filter(
	'excerpt_length',
	function () {
		return 26;
	}
);
add_filter(
	'excerpt_more',
	function () {
		return '…';
	}
);

/**
 * Remind admins to activate the plugin.
 */
add_action(
	'admin_notices',
	function () {
		if ( ! wyndwares_core() && current_user_can( 'activate_plugins' ) ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'The Wyndwares theme needs the Wyndwares Core plugin for listings, makers, bookings and messaging. Activate it under Plugins.', 'wyndwares' ) . '</p></div>';
		}
	}
);
