<?php
/**
 * Hemkind Motion: animation layer (assets, first-visit zipper intro, marquee markup).
 *
 * Everything animated is scoped to `html.hk-motion`, a class added before first paint only when the
 * visitor's OS does not request reduced motion and they haven't chosen "Reduce motion" in the display panel.
 *
 * @package Hemkind
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue motion CSS/JS after the base theme assets.
 */
function hemkind_motion_assets() {
	wp_enqueue_style( 'hemkind-motion', HEMKIND_URI . '/assets/css/motion.css', array( 'hemkind' ), HEMKIND_VERSION );
	$deps = array( 'hemkind' );
	if ( wp_script_is( 'jquery', 'registered' ) && class_exists( 'WooCommerce' ) ) {
		$deps[] = 'jquery'; // Only to listen for WooCommerce's `added_to_cart` event.
	}
	wp_enqueue_script( 'hemkind-motion', HEMKIND_URI . '/assets/js/motion.js', $deps, HEMKIND_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_localize_script(
		'hemkind-motion',
		'hemkindMotion',
		array(
			'pause' => __( 'Pause', 'hemkind' ),
			'play'  => __( 'Play', 'hemkind' ),
			'view'  => __( 'View', 'hemkind' ),
			'shop'  => __( 'Shop', 'hemkind' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'hemkind_motion_assets', 20 );

/**
 * First visit per browser session: a zipper curtain that "unzips" to reveal the page.
 * Injected synchronously at the top of <body> so there is no flash of content underneath,
 * and it removes itself with CSS even if JavaScript fails later.
 */
function hemkind_motion_intro() {
	$letters = '';
	foreach ( str_split( 'hemkind' ) as $i => $letter ) {
		$letters .= '<i style="--i:' . $i . '">' . $letter . '</i>';
	}
	$html = '<div class="hk-intro-half hk-intro-l"></div><div class="hk-intro-half hk-intro-r"></div>'
		. '<div class="hk-intro-teeth"></div><div class="hk-intro-pull"></div>'
		. '<div class="hk-intro-logo"><svg viewBox="0 0 48 48" aria-hidden="true">'
		. '<path class="d" pathLength="1" d="M13 12.5 24 23.5 35 12.5"/>'
		. '<path class="s" d="M24 23.5v9.5"/>'
		. '<circle cx="24" cy="28.4" r="3.4"/>'
		. '<path class="d d2" pathLength="1" d="M12 36.5c3.4 3 7.4 4.5 12 4.5s8.6-1.5 12-4.5"/>'
		. '</svg><span class="hk-intro-word">' . $letters . '</span></div>';

	$js = "(function(d){try{var h=d.documentElement;if(!h.classList.contains('hk-motion')||sessionStorage.getItem('hkIntro'))return;sessionStorage.setItem('hkIntro','1');h.classList.add('hk-intro-on');var o=d.createElement('div');o.className='hk-intro';o.setAttribute('aria-hidden','true');o.innerHTML=" . wp_json_encode( $html ) . ";d.body.insertBefore(o,d.body.firstChild);}catch(e){}})(document);";
	wp_print_inline_script_tag( $js );
}
add_action( 'wp_body_open', 'hemkind_motion_intro', 1 );

/**
 * Feature marquee (static, wrapped list without motion; endless scroll-reactive ticker with motion).
 */
function hemkind_motion_marquee() {
	$items = array(
		__( 'Magnetic closures', 'hemkind' ),
		__( 'Seated cuts', 'hemkind' ),
		__( 'Tagless & flat seams', 'hemkind' ),
		__( 'Side-zip access', 'hemkind' ),
		__( 'One-hand fastening', 'hemkind' ),
		__( 'Open-back wraps', 'hemkind' ),
		__( 'Free fit calls', 'hemkind' ),
	);
	?>
	<section class="hk-marquee" aria-label="<?php esc_attr_e( 'What makes Hemkind different', 'hemkind' ); ?>">
		<div class="hk-marquee-track">
			<ul class="hk-marquee-list">
				<?php foreach ( $items as $item ) : ?>
					<li><?php echo esc_html( $item ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<button type="button" class="hk-marquee-toggle" aria-pressed="false" hidden><?php esc_html_e( 'Pause', 'hemkind' ); ?></button>
	</section>
	<?php
}
