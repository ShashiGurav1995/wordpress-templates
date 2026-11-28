<?php
/**
 * Motion layer: assets, pre-paint flags, intro overlay, fog veil and the "Calm trail" toggle.
 *
 * Everything animated is scoped under html.cw-motion, which is only set when the visitor
 * has not asked for reduced motion and has not switched motion off. The base theme stays
 * fully usable without JavaScript.
 *
 * @package Cairnwild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue motion CSS/JS.
 */
function cairnwild_motion_assets() {
	wp_enqueue_style( 'cairnwild-motion', get_template_directory_uri() . '/assets/css/motion.css', array( 'cairnwild' ), CAIRNWILD_VERSION );
	wp_enqueue_script( 'cairnwild-motion', get_template_directory_uri() . '/assets/js/motion.js', array(), CAIRNWILD_VERSION, true );
	wp_localize_script(
		'cairnwild-motion',
		'cairnwildMotion',
		array(
			'i18n' => array(
				'nightOn'   => __( 'Night hike: on', 'cairnwild' ),
				'nightOff'  => __( 'Night hike', 'cairnwild' ),
				'weather'   => __( 'Test it in any weather', 'cairnwild' ),
				'clear'     => __( 'Clear', 'cairnwild' ),
				'rain'      => __( 'Rain', 'cairnwild' ),
				'snow'      => __( 'Snow', 'cairnwild' ),
				'plotting'  => __( 'Plotting route…', 'cairnwild' ),
				'packed'    => __( 'Packed', 'cairnwild' ),
				'elevation' => __( 'Scroll elevation', 'cairnwild' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'cairnwild_motion_assets', 20 );

/**
 * Pre-paint flags (runs before CSS paints to avoid flashes).
 */
function cairnwild_motion_head_flags() {
	$intro = is_front_page() ? 1 : 0;
	?>
	<script>
	(function (d, w) {
		var r = d.documentElement, calm = false, rm = false;
		r.classList.add('cw-js');
		try { rm = w.matchMedia('(prefers-reduced-motion: reduce)').matches; } catch (e) {}
		try { calm = w.localStorage.getItem('cwCalm') === '1'; } catch (e) {}
		if (rm || calm) { r.classList.add('cw-calm'); return; }
		r.classList.add('cw-motion');
		try {
			if (<?php echo (int) $intro; ?> && !w.sessionStorage.getItem('cwIntro') && !/[?&]nointro/.test(w.location.search)) { r.classList.add('cw-intro-on'); }
			if (w.sessionStorage.getItem('cwFog')) { r.classList.add('cw-arrive'); }
		} catch (e) {}
	})(document, window);
	</script>
	<?php
}
add_action( 'wp_head', 'cairnwild_motion_head_flags', 0 );

/**
 * Intro overlay (front page, once per session) + fog veil for page transitions.
 */
function cairnwild_motion_body_open() {
	?>
	<div class="cw-fog-veil" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
	<?php
	if ( ! is_front_page() ) {
		return;
	}
	$word = 'Cairnwild';
	?>
	<div class="cw-intro" data-cw-intro>
		<canvas class="cw-intro__topo" aria-hidden="true"></canvas>
		<div class="cw-intro__stage" aria-hidden="true">
			<svg class="cw-intro__cairn" viewBox="0 0 200 170">
				<circle class="cw-i-sun" cx="134" cy="44" r="13" fill="#e2622b"/>
				<path class="cw-i-ridge" d="M8 128 L62 58 L92 98 L122 62 L192 128" fill="none" stroke="#c9d3b4" stroke-width="3" stroke-linejoin="round" stroke-linecap="round"/>
				<path class="cw-i-snow" d="M62 58 L50 74 L62 69 L72 75 Z" fill="#c9d3b4"/>
				<ellipse class="cw-i-stone cw-i-stone--1" cx="100" cy="132" rx="36" ry="14" fill="#f3ede1"/>
				<ellipse class="cw-i-stone cw-i-stone--2" cx="97" cy="108" rx="26" ry="12" fill="#f3ede1"/>
				<ellipse class="cw-i-stone cw-i-stone--3" cx="101" cy="88" rx="16" ry="9.5" fill="#f3ede1"/>
				<path class="cw-i-ground" d="M44 152 H156" stroke="#c9d3b4" stroke-width="3" stroke-linecap="round"/>
			</svg>
			<p class="cw-intro__word">
				<?php foreach ( str_split( $word ) as $i => $ch ) : ?>
					<span style="--i:<?php echo (int) $i; ?>"><?php echo esc_html( $ch ); ?></span>
				<?php endforeach; ?>
			</p>
			<p class="cw-intro__coords"><?php esc_html_e( 'Trailhead · N 46°51′ · E 9°32′ · Elev 2,340 m', 'cairnwild' ); ?></p>
		</div>
		<button type="button" class="cw-intro__skip" data-cw-intro-skip><?php esc_html_e( 'Skip intro', 'cairnwild' ); ?></button>
	</div>
	<?php
}
add_action( 'wp_body_open', 'cairnwild_motion_body_open', 1 );

/**
 * "Calm trail" motion toggle (persists per visitor).
 */
function cairnwild_motion_toggle() {
	?>
	<button type="button" class="cw-calm-toggle" data-cw-calm-toggle aria-pressed="false">
		<span class="cw-calm-toggle__dot" aria-hidden="true"></span>
		<span class="cw-calm-toggle__on"><?php esc_html_e( 'Motion on', 'cairnwild' ); ?></span>
		<span class="cw-calm-toggle__off"><?php esc_html_e( 'Motion off', 'cairnwild' ); ?></span>
	</button>
	<?php
}
add_action( 'wp_footer', 'cairnwild_motion_toggle', 5 );

/**
 * Add a hook class so motion can target the product image wrapper reliably.
 *
 * @param array $classes Classes.
 * @return array
 */
function cairnwild_motion_body_class( $classes ) {
	$classes[] = 'cw-motion-theme';
	return $classes;
}
add_filter( 'body_class', 'cairnwild_motion_body_class' );
