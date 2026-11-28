<?php
/**
 * Lullhaven Motion: the animation layer.
 *
 * Levels (Customizer → Lullhaven → Motion): extreme | gentle | off.
 * Visitors with "reduce motion" switched on in their OS always get no animation.
 * Hidden-before-reveal states only apply once html.lh-motion is set, and a failsafe
 * removes that class if the motion script never boots, so content can't get stuck hidden.
 *
 * @package Lullhaven
 */

defined( 'ABSPATH' ) || exit;

/**
 * Current motion level.
 *
 * @return string
 */
function lullhaven_motion_level() {
	$level = get_theme_mod( 'lh_motion_level', 'extreme' );
	return in_array( $level, array( 'extreme', 'gentle', 'off' ), true ) ? $level : 'extreme';
}

/**
 * Customizer setting.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function lullhaven_motion_customize( $wp_customize ) {
	$wp_customize->add_section(
		'lh_motion',
		array(
			'title'    => __( 'Motion & animation', 'lullhaven-motion' ),
			'panel'    => 'lullhaven',
			'priority' => 1,
		)
	);
	$wp_customize->add_setting(
		'lh_motion_level',
		array(
			'default'           => 'extreme',
			'sanitize_callback' => function ( $value ) {
				return in_array( $value, array( 'extreme', 'gentle', 'off' ), true ) ? $value : 'extreme';
			},
		)
	);
	$wp_customize->add_control(
		'lh_motion_level',
		array(
			'label'       => __( 'Animation level', 'lullhaven-motion' ),
			'description' => __( 'Extreme: every effect (intro, crib-mobile headline, star sky, sparkle cursor, fly-to-cart, page transitions…). Gentle: reveal animations only. Off: no animation. Visitors who ask their device for reduced motion always get none.', 'lullhaven-motion' ),
			'section'     => 'lh_motion',
			'type'        => 'radio',
			'choices'     => array(
				'extreme' => __( 'Extreme', 'lullhaven-motion' ),
				'gentle'  => __( 'Gentle', 'lullhaven-motion' ),
				'off'     => __( 'Off', 'lullhaven-motion' ),
			),
		)
	);
}
add_action( 'customize_register', 'lullhaven_motion_customize', 20 );

/**
 * Boot script in <head>: decides the motion level before first paint, plays the intro once
 * per session, picks up the page-transition origin and arms the failsafe.
 */
function lullhaven_motion_head() {
	$level = lullhaven_motion_level();
	?>
	<script id="lh-motion-boot">
	(function (d, w) {
		var h = d.documentElement, l = <?php echo wp_json_encode( $level ); ?>;
		try {
			if (l === 'off' || w.matchMedia('(prefers-reduced-motion: reduce)').matches) { h.classList.add('lh-motion-off'); return; }
			h.classList.add('lh-motion', 'lh-motion--' + l);
			if (l === 'extreme') {
				try {
					if (!w.sessionStorage.getItem('lh_intro')) { h.classList.add('lh-intro-on'); w.sessionStorage.setItem('lh_intro', '1'); }
					var vt = w.sessionStorage.getItem('lh_vt');
					if (vt) { vt = vt.split(','); h.style.setProperty('--vt-x', vt[0] + '%'); h.style.setProperty('--vt-y', vt[1] + '%'); w.sessionStorage.removeItem('lh_vt'); }
				} catch (e) {}
			}
			w.setTimeout(function () { if (!w.lhMotionBooted) { h.classList.remove('lh-motion', 'lh-motion--' + l, 'lh-intro-on'); } }, 4000);
		} catch (e) {}
	})(document, window);
	</script>
	<?php if ( 'extreme' === $level ) : ?>
		<style id="lh-motion-vt">@media (prefers-reduced-motion: no-preference) { @view-transition { navigation: auto; } }</style>
	<?php endif; ?>
	<?php
}
add_action( 'wp_head', 'lullhaven_motion_head', 1 );

/**
 * Assets.
 */
function lullhaven_motion_enqueue() {
	$level = lullhaven_motion_level();
	if ( 'off' === $level ) {
		return;
	}
	wp_enqueue_style( 'lullhaven-motion', LULLHAVEN_URI . '/assets/css/motion.css', array( 'lullhaven' ), LULLHAVEN_VERSION );
	wp_enqueue_script( 'lullhaven-motion', LULLHAVEN_URI . '/assets/js/motion.js', array( 'lullhaven' ), LULLHAVEN_VERSION, true );
	wp_localize_script(
		'lullhaven-motion',
		'lhMotion',
		array(
			'level' => $level,
			'i18n'  => array(
				'top' => __( 'Back to top', 'lullhaven-motion' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'lullhaven_motion_enqueue', 30 );

/**
 * Global decorative markup: intro overlay, blob clip path, moon-phase scroll meter.
 */
function lullhaven_motion_body_open() {
	$level = lullhaven_motion_level();
	if ( 'off' === $level ) {
		return;
	}
	if ( 'extreme' === $level ) :
		?>
		<div class="lh-intro" aria-hidden="true">
			<div class="lh-intro__stage">
				<svg class="lh-intro__mark" viewBox="0 0 48 48" width="120" height="120">
					<path class="lh-intro__house" pathLength="1" d="M24 5.5c.9 0 1.8.3 2.5.9l14 11.6c.9.8 1.5 1.9 1.5 3.1V37a6 6 0 0 1-6 6H12a6 6 0 0 1-6-6V21.1c0-1.2.5-2.3 1.5-3.1l14-11.6c.7-.6 1.6-.9 2.5-.9z"/>
					<g class="lh-intro__moon">
						<circle cx="23" cy="29" r="8.5" fill="#f6c9a8"/>
						<circle cx="27.2" cy="25.6" r="7.2" fill="#24564f"/>
					</g>
					<path class="lh-intro__star" d="M33.5 15.5l1 2.4 2.4 1-2.4 1-1 2.4-1-2.4-2.4-1 2.4-1z" fill="#f7e7b0"/>
				</svg>
				<p class="lh-intro__word"><?php echo esc_html( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Lullhaven' ); ?></p>
				<p class="lh-intro__hush"><?php esc_html_e( 'shh… safe things inside', 'lullhaven-motion' ); ?></p>
			</div>
			<span class="lh-intro__blanket"></span>
		</div>
		<svg class="lh-svg-defs" width="0" height="0" aria-hidden="true" focusable="false">
			<defs>
				<clipPath id="lh-blob" clipPathUnits="objectBoundingBox">
					<path d="M0.5,0.04 C0.76,0.04 0.96,0.22 0.96,0.5 C0.96,0.78 0.76,0.96 0.5,0.96 C0.24,0.96 0.04,0.78 0.04,0.5 C0.04,0.22 0.24,0.04 0.5,0.04 Z"/>
				</clipPath>
			</defs>
		</svg>
		<?php
	endif;
	?>
	<button type="button" class="lh-moon" data-lh-moon hidden>
		<span class="screen-reader-text"><?php esc_html_e( 'Back to top', 'lullhaven-motion' ); ?></span>
		<svg viewBox="0 0 48 48" width="52" height="52" aria-hidden="true" focusable="false">
			<defs>
				<mask id="lh-moon-mask">
					<rect width="48" height="48" fill="#fff"/>
					<circle class="lh-moon__shade" cx="24" cy="24" r="14.5" fill="#000"/>
				</mask>
			</defs>
			<circle class="lh-moon__track" cx="24" cy="24" r="21" pathLength="1"/>
			<circle class="lh-moon__ring" cx="24" cy="24" r="21" pathLength="1"/>
			<circle class="lh-moon__dark" cx="24" cy="24" r="14"/>
			<circle class="lh-moon__lit" cx="24" cy="24" r="14" mask="url(#lh-moon-mask)"/>
		</svg>
	</button>
	<?php
}
add_action( 'wp_body_open', 'lullhaven_motion_body_open', 1 );

/**
 * Night sky in the footer: undulating blanket edge, twinkling stars, shooting stars and a snoozing moon.
 */
function lullhaven_motion_footer_sky() {
	if ( 'off' === lullhaven_motion_level() ) {
		return;
	}
	// Deterministic star field so markup is cache-friendly.
	mt_srand( 7 ); // phpcs:ignore WordPress.WP.AlternativeFunctions.rand_seeding_mt_srand
	$stars = '';
	for ( $i = 0; $i < 42; $i++ ) {
		$stars .= sprintf(
			'<span class="lh-star" style="--x:%1$d%%;--y:%2$d%%;--s:%3$s;--t:%4$ss;--dl:%5$ss"></span>',
			mt_rand( 1, 99 ), // phpcs:ignore WordPress.WP.AlternativeFunctions.rand_mt_rand
			mt_rand( 8, 92 ), // phpcs:ignore WordPress.WP.AlternativeFunctions.rand_mt_rand
			number_format( mt_rand( 6, 16 ) / 10, 1 ), // phpcs:ignore WordPress.WP.AlternativeFunctions.rand_mt_rand
			number_format( mt_rand( 18, 50 ) / 10, 1 ), // phpcs:ignore WordPress.WP.AlternativeFunctions.rand_mt_rand
			number_format( mt_rand( 0, 40 ) / 10, 1 ) // phpcs:ignore WordPress.WP.AlternativeFunctions.rand_mt_rand
		);
	}
	mt_srand(); // phpcs:ignore WordPress.WP.AlternativeFunctions.rand_seeding_mt_srand
	?>
	<div class="lh-night" aria-hidden="true">
		<svg class="lh-night__edge" viewBox="0 0 2880 70" preserveAspectRatio="none">
			<path d="M0 0H2880V28C2700 58 2520 58 2340 28S1980 -2 1800 28 1440 58 1260 28 900 -2 720 28 360 58 180 28 0 -2 0 28Z"/>
		</svg>
		<div class="lh-night__stars"><?php echo $stars; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above from integers. ?></div>
		<span class="lh-shooting lh-shooting--1"></span>
		<span class="lh-shooting lh-shooting--2"></span>
		<div class="lh-night__moon">
			<?php echo lullhaven_mark( 64, 'light' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span class="lh-z lh-z--1">z</span><span class="lh-z lh-z--2">z</span><span class="lh-z lh-z--3">Z</span>
		</div>
	</div>
	<?php
}
add_action( 'lullhaven_footer_top', 'lullhaven_motion_footer_sky' );
