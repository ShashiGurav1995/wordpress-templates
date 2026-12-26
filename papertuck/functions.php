<?php
/**
 * Papertuck theme setup.
 *
 * @package Papertuck
 */

defined( 'ABSPATH' ) || exit;

define( 'PAPERTUCK_VERSION', '1.0.0' );

require get_template_directory() . '/inc/helpers.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/portal.php';

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'papertuck', get_template_directory() . '/languages' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 80,
				'width'       => 320,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);
		add_theme_support( 'care-portal', 'insurance' );
		add_editor_style( array( 'assets/css/fonts.css', 'assets/css/editor.css' ) );
		register_nav_menus(
			array(
				'primary' => __( 'Main menu', 'papertuck' ),
				'footer'  => __( 'Footer menu', 'papertuck' ),
			)
		);
		add_image_size( 'papertuck-card', 720, 460, true );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$dir = get_template_directory_uri() . '/assets/';
		wp_enqueue_style( 'papertuck-fonts', $dir . 'css/fonts.css', array(), PAPERTUCK_VERSION );
		wp_enqueue_style( 'papertuck', $dir . 'css/theme.css', array( 'papertuck-fonts' ), PAPERTUCK_VERSION );
		wp_enqueue_script(
			'papertuck',
			$dir . 'js/theme.js',
			array(),
			PAPERTUCK_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
);

add_action(
	'wp_head',
	function () {
		echo '<link rel="preload" href="' . esc_url( get_template_directory_uri() . '/assets/fonts/hepta-slab-latin-wght-normal.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
		if ( ! has_site_icon() ) {
			echo '<link rel="icon" href="' . esc_url( get_template_directory_uri() . '/assets/brand/icon.svg' ) . '" type="image/svg+xml"><link rel="apple-touch-icon" href="' . esc_url( get_template_directory_uri() . '/assets/brand/icon.png' ) . '">' . "\n";
		}
		echo '<meta name="theme-color" content="#1c2f9e">' . "\n";
	},
	2
);

add_filter(
	'excerpt_more',
	function () {
		return '…';
	}
);

add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'no-js';
		return $classes;
	}
);

add_action(
	'wp_body_open',
	function () {
		echo '<script>document.body.classList.replace("no-js","js")</script>';
	},
	1
);

/** Papers of a checklist: array of array( name, hint ). */
function papertuck_papers( $id ) {
	$out = array();
	foreach ( array_filter( array_map( 'trim', explode( "\n", cpk_meta( $id, 'papers' ) ) ) ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		$out[] = array( $parts[0], $parts[1] ?? '' );
	}
	return $out;
}

/** Tickable checklist. Ticks are kept in this browser only. */
function papertuck_checklist( $id, $level = 'h3' ) {
	$papers = papertuck_papers( $id );
	?>
	<div class="check" data-check="<?php echo (int) $id; ?>" data-done="<?php esc_attr_e( 'All papers ready. Scan them before you hand anything over.', 'papertuck' ); ?>" data-left="<?php esc_attr_e( '%1$d of %2$d ready. Next: %3$s', 'papertuck' ); ?>">
		<<?php echo tag_escape( $level ); ?> class="check__name"><?php echo esc_html( get_the_title( $id ) ); ?></<?php echo tag_escape( $level ); ?>>
		<ul>
			<?php foreach ( $papers as $i => $paper ) : ?>
				<li><label><input type="checkbox" value="<?php echo (int) $i; ?>"><span class="box" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 12.500l5.500 6L20 5.500"/></svg></span><span><b><?php echo esc_html( $paper[0] ); ?></b><?php echo $paper[1] ? '<small>' . esc_html( $paper[1] ) . '</small>' : ''; ?></span></label></li>
			<?php endforeach; ?>
		</ul>
		<div class="check__bar"><i></i></div>
		<p class="check__say" aria-live="polite"></p>
	</div>
	<?php
}
