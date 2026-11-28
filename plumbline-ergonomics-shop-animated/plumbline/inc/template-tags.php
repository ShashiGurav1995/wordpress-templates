<?php
/**
 * Template helpers: brand, icons, illustrations, URLs, shared content.
 *
 * @package Plumbline
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plumb-bob logo mark (SVG). The bob touching the level line forms an
 * upright figure — the brand idea of "aligned work".
 *
 * @param string $class Extra class.
 * @return string
 */
function plumbline_logo_mark( $class = 'brand-mark' ) {
	return '<svg class="' . esc_attr( $class ) . '" viewBox="0 0 40 40" aria-hidden="true" focusable="false">'
		. '<rect width="40" height="40" rx="11" fill="#17181c"/>'
		. '<circle cx="20" cy="7.5" r="2.4" fill="none" stroke="#f4e4c4" stroke-width="1.8"/>'
		. '<path d="M20 10v7" stroke="#f4e4c4" stroke-width="1.8" stroke-linecap="round"/>'
		. '<path d="M12.5 18.5c4.6-2.2 10.4-2.2 15 0L20 32.5z" fill="#c2872b"/>'
		. '<path d="M9 33h22" stroke="#2c49d6" stroke-width="2.6" stroke-linecap="round"/>'
		. '</svg>';
}

/**
 * Full brand lockup, respecting a Customizer custom logo.
 *
 * @param bool $link Wrap in home link.
 */
function plumbline_brand( $link = true ) {
	if ( has_custom_logo() && $link ) {
		the_custom_logo();
		return;
	}
	$inner = plumbline_logo_mark() . '<span class="brand-word">plumb<em>line</em></span>';
	if ( $link ) {
		printf(
			'<a class="brand" href="%1$s" rel="home" aria-label="%2$s">%3$s</a>',
			esc_url( home_url( '/' ) ),
			esc_attr( get_bloginfo( 'name' ) . ' — ' . __( 'home', 'plumbline' ) ),
			$inner // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG markup.
		);
	} else {
		echo '<span class="brand">' . $inner . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}

/**
 * Stroke icon set (24px grid).
 *
 * @param string $name  Icon key.
 * @param string $class Extra classes.
 * @return string
 */
function plumbline_icon( $name, $class = '' ) {
	$paths = array(
		'menu'     => '<path d="M4 7h16M4 12h16M4 17h10"/>',
		'close'    => '<path d="M6 6l12 12M18 6 6 18"/>',
		'search'   => '<circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.2-4.2"/>',
		'user'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.2-4.2 4.3-6 8-6s6.8 1.8 8 6"/>',
		'bag'      => '<path d="M5 8h14l-1 13H6z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
		'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'check'    => '<path d="m5 12.5 4.2 4.2L19 7"/>',
		'truck'    => '<path d="M3 6h11v10H3zM14 9h4l3 3.5V16h-7"/><circle cx="7" cy="18" r="1.8"/><circle cx="17.5" cy="18" r="1.8"/>',
		'shield'   => '<path d="M12 3 5 6v6c0 4.4 3 7.8 7 9 4-1.2 7-4.6 7-9V6z"/><path d="m9 12 2 2 4-4"/>',
		'return'   => '<path d="M4 9h11a5 5 0 0 1 0 10H8"/><path d="m8 5-4 4 4 4"/>',
		'calendar' => '<rect x="3.5" y="5" width="17" height="15.5" rx="2.5"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
		'ruler'    => '<path d="m3 16 13-13 5 5L8 21z"/><path d="m7 12 2 2M10 9l2 2M13 6l2 2"/>',
		'neck'     => '<circle cx="12" cy="6" r="3.2"/><path d="M10.6 9.4V12M13.4 9.4V12M4 20.5c.6-4.6 3.7-7.5 8-7.5s7.4 2.9 8 7.5"/>',
		'back'     => '<path d="M12 2.5c-2.4 2.4-2.4 4.6 0 7s2.4 4.6 0 7-2.4 3.4 0 5"/><path d="M8.5 6h7M8 11.8h8M8.5 17.6h7"/>',
		'wrist'    => '<path d="M8 21v-4.5L5.6 12a1.6 1.6 0 0 1 2.7-1.7L10 13V5.2a1.5 1.5 0 0 1 3 0V11 4a1.5 1.5 0 0 1 3 0v7-4.6a1.5 1.5 0 0 1 3 0V14c0 4-2.5 7-6 7z"/>',
		'legs'     => '<path d="M9 3v9.5L6.5 18H13"/><path d="M3 21.5 21 17"/>',
		'eye'      => '<path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"/><circle cx="12" cy="12" r="3"/>',
		'filter'   => '<path d="M4 6h16M7 12h10M10 18h4"/>',
		'phone'    => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
		'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m4 7 8 6 8-6"/>',
		'wrench'   => '<path d="M14.5 6.5a4 4 0 0 0 5 5l-9 9a2.1 2.1 0 0 1-3-3l9-9a4 4 0 0 1-2-2z"/><path d="M14.5 6.5 17 4l3 3-2.5 2.5"/>',
		'chat'     => '<path d="M4 5h16v11H9l-5 4z"/>',
		'clock'    => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
		'box'      => '<path d="M3.5 7.5 12 3l8.5 4.5v9L12 21l-8.5-4.5z"/><path d="M3.5 7.5 12 12l8.5-4.5M12 12v9"/>',
		'leaf'     => '<path d="M5 19c0-8 5-13 15-14-1 10-6 15-14 15"/><path d="M5 19 13 11"/>',
		'video'    => '<rect x="3" y="6" width="13" height="12" rx="2.5"/><path d="m16 10 5-3v10l-5-3"/>',
		'spark'    => '<path d="M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2.5 2.5M15.5 15.5 18 18M6 18l2.5-2.5M15.5 8.5 18 6"/>',
		'lock'     => '<rect x="5" y="10.5" width="14" height="10" rx="2.5"/><path d="M8.5 10.5V7.5a3.5 3.5 0 0 1 7 0v3"/>',
		'compare'  => '<path d="M8 4v16M16 4v16M3 8h5M16 16h5M3 16h5M16 8h5"/>',
	);
	$svg = isset( $paths[ $name ] ) ? $paths[ $name ] : $paths['spark'];
	return '<svg class="icon ' . esc_attr( $class ) . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $svg . '</svg>';
}

/**
 * Echo an icon.
 *
 * @param string $name  Icon.
 * @param string $class Class.
 */
function plumbline_the_icon( $name, $class = '' ) {
	echo plumbline_icon( $name, $class ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
}

/**
 * Original product illustrations used as fallbacks when a product has no photo.
 *
 * @param string $key   Illustration key.
 * @param string $label Accessible label.
 * @return string
 */
function plumbline_illustration( $key, $label = '' ) {
	$shadow = '<ellipse class="il-shadow" cx="100" cy="182" rx="66" ry="8"/>';
	$art    = array();

	$art['chair'] = $shadow
		. '<rect class="il-cobalt" x="62" y="20" width="76" height="86" rx="28"/>'
		. '<path class="il-stroke-paper" d="M76 38h48M72 52h56M72 66h56"/>'
		. '<rect class="il-brass" x="70" y="78" width="60" height="13" rx="6.5"/>'
		. '<rect class="il-ink" x="95" y="100" width="10" height="20" rx="3"/>'
		. '<path class="il-stroke" d="M57 97v17M143 97v17"/>'
		. '<rect class="il-ink" x="42" y="89" width="30" height="9" rx="4.5"/>'
		. '<rect class="il-ink" x="128" y="89" width="30" height="9" rx="4.5"/>'
		. '<rect class="il-ink" x="48" y="113" width="104" height="21" rx="10.5"/>'
		. '<rect class="il-ink2" x="94" y="134" width="12" height="26" rx="3"/>'
		. '<path class="il-stroke" d="M100 160 56 171M100 160l44 11M100 160v14"/>'
		. '<circle class="il-ink" cx="56" cy="175" r="6.5"/><circle class="il-ink" cx="144" cy="175" r="6.5"/><circle class="il-ink" cx="100" cy="178" r="6.5"/>';

	$art['desk'] = $shadow
		. '<rect class="il-ink" x="64" y="30" width="72" height="46" rx="5"/>'
		. '<rect class="il-cobalt-soft" x="69" y="35" width="62" height="36" rx="2"/>'
		. '<path class="il-stroke-thin" d="M80 48h30M80 56h40" style="stroke:var(--cobalt)"/>'
		. '<rect class="il-ink" x="96" y="76" width="8" height="14"/>'
		. '<rect class="il-ink" x="84" y="88" width="32" height="6" rx="3"/>'
		. '<rect class="il-clay" x="142" y="80" width="18" height="14" rx="3"/>'
		. '<path class="il-sage-deep" d="M150 80c-7-13 1-22 5-24 2 8 1 17-5 24zm1 0c4-11 13-14 17-13-3 7-9 12-17 13z"/>'
		. '<rect class="il-brass" x="20" y="94" width="160" height="12" rx="4"/>'
		. '<rect class="il-ink" x="42" y="106" width="13" height="40" rx="2"/>'
		. '<rect class="il-ink" x="145" y="106" width="13" height="40" rx="2"/>'
		. '<rect class="il-ink2" x="44.5" y="146" width="8" height="28"/>'
		. '<rect class="il-ink2" x="147.5" y="146" width="8" height="28"/>'
		. '<rect class="il-ink" x="28" y="172" width="42" height="8" rx="4"/>'
		. '<rect class="il-ink" x="130" y="172" width="42" height="8" rx="4"/>'
		. '<rect class="il-ink" x="120" y="106" width="22" height="7" rx="2"/><circle class="il-cobalt" cx="136" cy="109.5" r="2"/>'
		. '<path class="il-stroke-thin" style="stroke:var(--cobalt)" d="M100 122v42M93 129l7-7 7 7M93 157l7 7 7-7"/>';

	$art['arm'] = $shadow
		. '<rect class="il-brass" x="18" y="150" width="164" height="12" rx="4"/>'
		. '<rect class="il-ink" x="38" y="132" width="22" height="18" rx="3"/>'
		. '<path class="il-stroke" d="M43 162v12h14"/>'
		. '<rect class="il-ink" x="45" y="68" width="9" height="66" rx="3"/>'
		. '<path class="il-stroke" style="stroke-width:9" d="M50 76 98 58l38 22"/>'
		. '<circle class="il-brass" cx="50" cy="76" r="6"/><circle class="il-brass" cx="98" cy="58" r="6"/>'
		. '<rect class="il-ink" x="112" y="56" width="74" height="48" rx="5"/>'
		. '<rect class="il-cobalt-soft" x="117" y="61" width="64" height="38" rx="2"/>'
		. '<path class="il-stroke-thin" style="stroke:var(--cobalt)" d="M126 74h34M126 82h44"/>';

	$keys = '';
	foreach ( array( array( 22, 0 ), array( 104, 1 ) ) as $half ) {
		list( $x0, $side ) = $half;
		$rot   = $side ? 8 : -8;
		$cx    = $x0 + 37;
		$keys .= '<g transform="rotate(' . $rot . ' ' . $cx . ' 108)">';
		$keys .= '<rect class="il-sage" x="' . ( $x0 + 2 ) . '" y="128" width="70" height="22" rx="10"/>';
		$keys .= '<rect class="il-ink" x="' . $x0 . '" y="80" width="74" height="52" rx="10"/>';
		for ( $r = 0; $r < 3; $r++ ) {
			for ( $c = 0; $c < 5; $c++ ) {
				$keys .= '<rect class="il-stone" x="' . ( $x0 + 7 + $c * 12.5 ) . '" y="' . ( 87 + $r * 12 ) . '" width="10" height="9" rx="2"/>';
			}
		}
		$keys .= '<rect class="il-brass" x="' . ( $side ? $x0 + 7 : $x0 + 42 ) . '" y="123" width="25" height="5" rx="2.5"/>';
		$keys .= '</g>';
	}
	$art['keyboard'] = $shadow . $keys;

	$art['mouse'] = $shadow
		. '<ellipse class="il-stone" cx="104" cy="172" rx="62" ry="12"/>'
		. '<path class="il-ink" d="M66 166c-10-40 0-100 42-118 30-8 42 22 38 62-3 30-14 54-36 58z"/>'
		. '<path class="il-cobalt" d="M108 48c30-8 42 22 38 58l-30-6c-1-22-1-38-8-52z"/>'
		. '<path class="il-stroke-paper" style="opacity:1" d="M116 100l30 6"/>'
		. '<rect class="il-brass" x="122" y="66" width="7" height="16" rx="3.5"/>'
		. '<path class="il-stroke-paper" d="M76 120c6-20 14-34 26-44"/>';

	$art['footrest'] = $shadow
		. '<path class="il-ink" d="M44 150c20 34 92 34 112 0z"/>'
		. '<path class="il-ink2" d="M60 158c18 16 62 16 80 0z"/>'
		. '<g transform="rotate(-10 100 136)"><rect class="il-brass" x="32" y="124" width="136" height="20" rx="10"/>'
		. '<path class="il-stroke-paper" style="opacity:.9" d="M52 134h96"/></g>'
		. '<path class="il-sage-deep" d="M92 62c10-2 18 6 18 18v34c0 6 12 6 24 8 10 2 10 14 0 14H96c-8 0-12-6-12-14V76c0-8 2-12 8-14z"/>';

	$art['lamp'] = $shadow
		. '<path class="il-brass-soft" d="M132 80 100 178h86l-28-104z"/>'
		. '<rect class="il-ink" x="54" y="168" width="60" height="10" rx="5"/>'
		. '<path class="il-stroke" d="M84 168 68 106l58-46"/>'
		. '<circle class="il-brass" cx="68" cy="106" r="7"/>'
		. '<g transform="rotate(28 140 66)"><rect class="il-ink" x="114" y="56" width="56" height="18" rx="9"/><rect class="il-brass" x="122" y="70" width="40" height="5" rx="2.5"/></g>';

	$art['stand'] = $shadow
		. '<rect class="il-ink" x="46" y="30" width="108" height="70" rx="6"/>'
		. '<rect class="il-cobalt-soft" x="52" y="36" width="96" height="58" rx="2"/>'
		. '<path class="il-stroke-thin" style="stroke:var(--cobalt)" d="M64 52h50M64 62h70M64 72h40"/>'
		. '<path class="il-ink2" d="M40 100h120l8 12H32z"/>'
		. '<path class="il-stroke" d="M72 120l14 52M128 120l-14 52"/>'
		. '<rect class="il-brass" x="60" y="112" width="80" height="9" rx="3"/>'
		. '<rect class="il-ink" x="74" y="170" width="52" height="8" rx="4"/>';

	$art['cushion'] = $shadow
		. '<rect class="il-ink" x="16" y="96" width="168" height="7" rx="3.5"/>'
		. '<path class="il-sage-deep" d="M38 100c0-30 32-40 62-30 30-10 62 0 62 30s-32 40-62 32c-30 8-62-2-62-32z"/>'
		. '<path class="il-sage" d="M56 96c0-16 22-22 44-15 22-7 44-1 44 15"/>'
		. '<path class="il-stroke-paper" style="opacity:.9" d="M60 108c22-8 58-8 80 0"/>'
		. '<rect class="il-brass" x="92" y="126" width="16" height="8" rx="4"/>';

	$art['mat'] = $shadow
		. '<path class="il-sage-deep" d="M24 128 162 112l18 38-142 18z"/>'
		. '<path class="il-stroke-paper" style="opacity:.8" d="M46 132l118-14M50 142l118-14M54 152l118-14"/>'
		. '<ellipse class="il-ink" cx="84" cy="128" rx="11" ry="24" transform="rotate(-20 84 128)"/>'
		. '<ellipse class="il-ink" cx="118" cy="122" rx="11" ry="24" transform="rotate(-20 118 122)"/>'
		. '<path class="il-brass" d="M70 102h10v-58h-10zM104 96h10V40h-10z"/>';

	$art['session'] = '<rect class="il-paper" x="20" y="34" width="160" height="110" rx="10"/>'
		. '<rect class="il-cobalt-soft" x="28" y="42" width="96" height="94" rx="6"/>'
		. '<g class="ss-speaker"><circle class="il-brass" cx="76" cy="78" r="16"/>'
		. '<path class="il-ink" d="M48 136c2-20 14-30 28-30s26 10 28 30z"/></g>'
		. '<rect class="il-sage" x="130" y="42" width="42" height="44" rx="6"/>'
		. '<g class="ss-listener"><circle class="il-sage-deep" cx="151" cy="58" r="7"/><path class="il-sage-deep" d="M139 86c1-10 6-14 12-14s11 4 12 14z"/></g>'
		. '<rect class="il-stone" x="130" y="92" width="42" height="8" rx="4"/><rect class="il-stone" x="130" y="106" width="30" height="8" rx="4"/>'
		. '<rect class="il-ink" x="84" y="144" width="32" height="18"/><rect class="il-ink" x="62" y="160" width="76" height="8" rx="4"/>'
		. '<g class="ss-cal"><rect class="il-brass-soft" x="118" y="118" width="64" height="58" rx="8"/><rect class="il-brass" x="118" y="118" width="64" height="16" rx="8"/>'
		. '<path class="il-stroke-thin" d="M130 148h10M146 148h10M162 148h8M130 162h10M146 162h10"/><circle class="il-cobalt ss-dot" cx="166" cy="162" r="6"/></g>';

	$art['mark'] = '<g class="mk-bob"><circle cx="100" cy="30" r="12" fill="none" stroke="#f4e4c4" stroke-width="7"/>'
		. '<path d="M100 42v40" stroke="#f4e4c4" stroke-width="7" stroke-linecap="round"/>'
		. '<path d="M58 88c26-12 58-12 84 0l-42 78z" fill="#c2872b"/></g>'
		. '<path class="mk-base" pathLength="1" d="M36 172h128" stroke="#2c49d6" stroke-width="11" stroke-linecap="round"/>';

	if ( ! isset( $art[ $key ] ) ) {
		$key = 'chair';
	}
	$aria = $label ? ' role="img" aria-label="' . esc_attr( $label ) . '"' : ' aria-hidden="true"';
	return '<svg class="illustration illustration--' . esc_attr( $key ) . '" viewBox="0 0 200 200"' . $aria . ' focusable="false">' . $art[ $key ] . '</svg>';
}

/**
 * Large hero scene: an aligned home-office corner with the brand plumb line.
 *
 * @return string
 */
function plumbline_hero_scene() {
	// Motion edition: parts are grouped so CSS can animate them independently.
	// *-in wrappers carry the intro + pointer parallax; inner groups carry the loops.
	return '<svg class="hero-svg" viewBox="0 0 400 400" role="img" aria-label="' . esc_attr__( 'Illustrated home office: a standing desk rising and lowering, an ergonomic chair, monitor arm and task lamp', 'plumbline' ) . '">'
		. '<g class="hs-window-in"><g class="hs-window">'
		. '<rect class="il-paper" x="40" y="28" width="120" height="132" rx="60" opacity=".8"/>'
		. '<path class="il-stroke-thin" style="stroke:var(--stone);stroke-width:4" d="M100 32v124M44 96h112"/>'
		. '</g></g>'
		. '<g class="hs-bob-in"><g class="hs-bob">'
		. '<path d="M316 0v124" stroke="#9c6a1b" stroke-width="2.5"/>'
		. '<path class="il-brass" d="M303 124c8-4 18-4 26 0l-13 26z"/>'
		. '</g></g>'
		. '<ellipse class="il-shadow hs-shadow" cx="210" cy="378" rx="170" ry="14"/>'
		// Static lower (telescoping) legs and feet.
		. '<rect class="il-ink2" x="91" y="270" width="10" height="94"/><rect class="il-ink2" x="325" y="270" width="10" height="94"/>'
		. '<rect class="il-ink" x="68" y="362" width="56" height="9" rx="4.5"/><rect class="il-ink" x="302" y="362" width="56" height="9" rx="4.5"/>'
		// Anti-fatigue mat (appears in the standing phase).
		. '<g class="hs-mat"><g transform="rotate(-8 150 350)"><rect class="il-sage-deep" x="106" y="342" width="90" height="13" rx="6.5"/></g></g>'
		// Everything that rides on the desk frame.
		. '<g class="hs-desk-in"><g class="hs-desk">'
		. '<rect class="il-ink" x="72" y="140" width="8" height="94" rx="3"/>'
		. '<g class="hs-arm"><path class="il-stroke" style="stroke-width:8" d="M76 152l46-14 30 16"/>'
		. '<circle class="il-brass" cx="76" cy="152" r="6"/><circle class="il-brass" cx="122" cy="138" r="6"/></g>'
		. '<g class="hs-monitor"><rect class="il-ink" x="130" y="112" width="132" height="82" rx="7"/>'
		. '<rect class="il-cobalt-soft" x="137" y="119" width="118" height="68" rx="3"/>'
		. '<path class="il-stroke-thin hs-line" pathLength="1" style="stroke:var(--cobalt)" d="M152 138h52"/>'
		. '<path class="il-stroke-thin hs-line" pathLength="1" style="stroke:var(--cobalt)" d="M152 151h80"/>'
		. '<path class="il-stroke-thin hs-line" pathLength="1" style="stroke:var(--cobalt)" d="M152 164h60"/></g>'
		. '<path class="il-brass-soft hs-light" d="M330 168 296 236h76l-24-70z" opacity=".9"/>'
		. '<path class="il-stroke" style="stroke-width:5" d="M352 234 340 194l-24-30"/>'
		. '<g transform="rotate(-24 316 160)"><rect class="il-ink" x="292" y="152" width="46" height="15" rx="7.5"/></g>'
		. '<g class="hs-plant"><rect class="il-clay" x="94" y="210" width="26" height="22" rx="4"/>'
		. '<path class="il-sage-deep" d="M106 210c-10-20 2-34 8-36 3 12 1 26-8 36zm2 0c6-17 20-21 26-19-4 10-14 18-26 19z"/></g>'
		. '<rect class="il-ink2" x="168" y="220" width="84" height="12" rx="4"/>'
		. '<rect class="il-brass" x="52" y="232" width="320" height="16" rx="5"/>'
		. '<rect class="il-ink" x="88" y="248" width="16" height="64" rx="2"/>'
		. '<rect class="il-ink" x="322" y="248" width="16" height="64" rx="2"/>'
		. '</g></g>'
		// Chair (rolls aside while the desk is raised).
		. '<g class="hs-chair-in"><g class="hs-chair">'
		. '<rect class="il-cobalt" x="186" y="214" width="104" height="112" rx="36"/>'
		. '<path class="il-stroke-paper" d="M204 238h68M198 256h80M198 274h80"/>'
		. '<rect class="il-brass" x="196" y="290" width="84" height="15" rx="7.5"/>'
		. '<rect class="il-ink" x="170" y="318" width="136" height="24" rx="12"/>'
		. '<rect class="il-ink2" x="230" y="342" width="16" height="18" rx="3"/>'
		. '<path class="il-stroke" d="M238 360l-48 12M238 360l48 12"/>'
		. '<circle class="il-ink" cx="190" cy="374" r="7"/><circle class="il-ink" cx="286" cy="374" r="7"/>'
		. '</g></g>'
		. '</svg>';
}

/**
 * Map a product category slug to an illustration key.
 *
 * @param string $slug Category slug.
 * @return string
 */
function plumbline_illustration_for_category( $slug ) {
	$map = array(
		'chairs'         => 'chair',
		'seating'        => 'chair',
		'standing-desks' => 'desk',
		'desks'          => 'desk',
		'monitor-arms'   => 'arm',
		'keyboards-mice' => 'keyboard',
		'footrests-mats' => 'footrest',
		'lighting'       => 'lamp',
		'accessories'    => 'stand',
	);
	return isset( $map[ $slug ] ) ? $map[ $slug ] : 'chair';
}

/**
 * Default catalogue structure used by the home page (and by Plumbline Core's demo importer).
 *
 * @return array
 */
function plumbline_default_categories() {
	return array(
		'chairs'         => array( __( 'Ergonomic chairs', 'plumbline' ), __( 'Lumbar-led task seating, sized to you.', 'plumbline' ), 'chair' ),
		'standing-desks' => array( __( 'Standing desks', 'plumbline' ), __( 'Quiet dual-motor frames, 4 memory presets.', 'plumbline' ), 'desk' ),
		'monitor-arms'   => array( __( 'Monitor arms', 'plumbline' ), __( 'Eye-level screens, reclaimed desk space.', 'plumbline' ), 'arm' ),
		'keyboards-mice' => array( __( 'Keyboards & mice', 'plumbline' ), __( 'Split, tented and vertical input.', 'plumbline' ), 'keyboard' ),
		'footrests-mats' => array( __( 'Footrests & mats', 'plumbline' ), __( 'Keep moving, sitting or standing.', 'plumbline' ), 'footrest' ),
		'lighting'       => array( __( 'Task lighting', 'plumbline' ), __( 'Glare-free light for long focus.', 'plumbline' ), 'lamp' ),
		'accessories'    => array( __( 'Stands & accessories', 'plumbline' ), __( 'Laptop stands, cushions, cable care.', 'plumbline' ), 'stand' ),
	);
}

/**
 * Body-focus areas (shop-by-need). Matches the Plumbline Core "body_focus" taxonomy.
 *
 * @return array slug => [label, short, icon]
 */
function plumbline_default_focus() {
	return array(
		'neck-shoulders' => array( __( 'Neck & shoulders', 'plumbline' ), __( 'Screens too low?', 'plumbline' ), 'neck' ),
		'lower-back'     => array( __( 'Lower back', 'plumbline' ), __( 'Slumping by 3pm?', 'plumbline' ), 'back' ),
		'wrists-hands'   => array( __( 'Wrists & hands', 'plumbline' ), __( 'Tingling or ache?', 'plumbline' ), 'wrist' ),
		'legs-circulation' => array( __( 'Legs & circulation', 'plumbline' ), __( 'Restless or stiff?', 'plumbline' ), 'legs' ),
		'eyes-focus'     => array( __( 'Eyes & focus', 'plumbline' ), __( 'Squinting at glare?', 'plumbline' ), 'eye' ),
	);
}

/**
 * URL for a product category (falls back to shop with query var).
 *
 * @param string $slug Slug.
 * @return string
 */
function plumbline_category_url( $slug ) {
	if ( taxonomy_exists( 'product_cat' ) ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			$link = get_term_link( $term );
			if ( ! is_wp_error( $link ) ) {
				return $link;
			}
		}
	}
	return add_query_arg( 'product_cat', $slug, plumbline_shop_url() );
}

/**
 * URL for a body-focus landing page.
 *
 * @param string $slug Slug.
 * @return string
 */
function plumbline_focus_url( $slug ) {
	if ( taxonomy_exists( 'body_focus' ) ) {
		$term = get_term_by( 'slug', $slug, 'body_focus' );
		if ( $term && ! is_wp_error( $term ) ) {
			$link = get_term_link( $term );
			if ( ! is_wp_error( $link ) ) {
				return $link;
			}
		}
	}
	return add_query_arg( 'focus[]', $slug, plumbline_shop_url() );
}

/**
 * Shop URL.
 *
 * @return string
 */
function plumbline_shop_url() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		return wc_get_page_permalink( 'shop' );
	}
	return home_url( '/shop/' );
}

/**
 * Locate a Plumbline page (booking, pricing, reviews, compare, track) by
 * Plumbline Core's stored IDs, then by page template, then by slug.
 *
 * @param string $key Page key.
 * @return string
 */
function plumbline_page_url( $key ) {
	static $cache = array();
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}
	$map = array(
		'booking' => array( 'page-templates/template-booking.php', 'book-a-fit-session' ),
		'pricing' => array( 'page-templates/template-pricing.php', 'pricing' ),
		'reviews' => array( 'page-templates/template-reviews.php', 'reviews' ),
		'compare' => array( 'page-templates/template-compare.php', 'compare' ),
		'track'   => array( 'page-templates/template-track-order.php', 'track-order' ),
	);
	if ( ! isset( $map[ $key ] ) ) {
		return home_url( '/' );
	}

	$stored = get_option( 'plumbline_pages', array() );
	if ( ! empty( $stored[ $key ] ) && 'publish' === get_post_status( $stored[ $key ] ) ) {
		$cache[ $key ] = get_permalink( $stored[ $key ] );
		return $cache[ $key ];
	}

	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => $map[ $key ][0], // phpcs:ignore WordPress.DB.SlowDBQuery
			'no_found_rows'  => true,
		)
	);
	if ( $pages ) {
		$cache[ $key ] = get_permalink( $pages[0] );
		return $cache[ $key ];
	}

	$cache[ $key ] = home_url( '/' . $map[ $key ][1] . '/' );
	return $cache[ $key ];
}

/**
 * Targets used by the fit quiz (passed to JS).
 *
 * @return array
 */
function plumbline_quiz_targets() {
	$cats = array();
	foreach ( plumbline_default_categories() as $slug => $data ) {
		$cats[ $slug ] = array(
			'label' => $data[0],
			'url'   => plumbline_category_url( $slug ),
		);
	}
	$focus = array();
	foreach ( plumbline_default_focus() as $slug => $data ) {
		$focus[ $slug ] = array(
			'label' => $data[0],
			'url'   => plumbline_focus_url( $slug ),
		);
	}
	return array(
		'categories' => $cats,
		'focus'      => $focus,
	);
}

/**
 * Star rating markup.
 *
 * @param float $rating Rating out of 5.
 * @param int   $count  Review count (optional).
 * @return string
 */
function plumbline_stars( $rating, $count = null ) {
	$rating = max( 0, min( 5, (float) $rating ) );
	/* translators: %s: rating */
	$label = sprintf( __( 'Rated %s out of 5', 'plumbline' ), number_format_i18n( $rating, 1 ) );
	$html  = '<span class="stars" style="--pct:' . esc_attr( $rating / 5 * 100 ) . '%" role="img" aria-label="' . esc_attr( $label ) . '"></span>';
	if ( null !== $count ) {
		$html = '<span class="rating-line">' . $html . ' <span>' . esc_html( number_format_i18n( $rating, 1 ) ) . ' (' . esc_html( number_format_i18n( $count ) ) . ')</span></span>';
	}
	return $html;
}

/**
 * Simple breadcrumbs for non-WooCommerce pages.
 */
function plumbline_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}
	$items = array( '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'plumbline' ) . '</a>' );
	if ( is_singular( 'post' ) ) {
		$blog = get_option( 'page_for_posts' );
		if ( $blog ) {
			$items[] = '<a href="' . esc_url( get_permalink( $blog ) ) . '">' . esc_html( get_the_title( $blog ) ) . '</a>';
		}
		$items[] = '<span>' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor ) {
			$items[] = '<a href="' . esc_url( get_permalink( $ancestor ) ) . '">' . esc_html( get_the_title( $ancestor ) ) . '</a>';
		}
		$items[] = '<span>' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_search() ) {
		$items[] = '<span>' . esc_html__( 'Search', 'plumbline' ) . '</span>';
	} elseif ( is_archive() ) {
		$items[] = '<span>' . wp_strip_all_tags( get_the_archive_title() ) . '</span>';
	}
	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'plumbline' ) . '">' . implode( ' <span aria-hidden="true">/</span> ', $items ) . '</nav>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
}

/**
 * Shared FAQ sets (also emitted as FAQPage structured data by inc/seo.php).
 *
 * @param string $set Set key.
 * @return array question => answer
 */
function plumbline_faqs( $set = 'home' ) {
	$trial = (int) plumbline_opt( 'trial_nights' );
	$ship  = plumbline_opt( 'free_shipping' );
	$sets  = array(
		'home'    => array(
			__( 'How do I know which ergonomic chair fits me?', 'plumbline' )                    => sprintf( __( 'Every chair page lists the user-height range it was designed for, plus seat height and depth. Enter your height in the fit checker, take the 60-second fit quiz, or book a free 20-minute video fit session with our setup team.', 'plumbline' ) ),
			__( 'Can I try a chair or desk at home before committing?', 'plumbline' )          => sprintf( /* translators: %d nights */ __( 'Yes. Chairs and desks include a %d-night home trial. If it is not right, we collect it for free and refund you in full.', 'plumbline' ), $trial ),
			__( 'How much does shipping cost?', 'plumbline' )                                    => sprintf( /* translators: %s amount */ __( 'Shipping is free on orders over %s. Desks and chairs ship in recyclable packaging and arrive mostly assembled.', 'plumbline' ), $ship ),
			__( 'What does the warranty cover?', 'plumbline' )                                   => __( 'Chairs carry a 12-year warranty and desks a 10-year frame warranty. We sell spare parts for life — casters, gas lifts, armrest pads — so you can repair rather than replace.', 'plumbline' ),
			__( 'Is a standing desk better than a good chair?', 'plumbline' )                     => __( 'The best posture is your next posture. A height-adjustable desk lets you change position through the day, but a supportive chair still matters for the hours you sit. Most customers start with whichever addresses their main discomfort.', 'plumbline' ),
		),
		'pricing' => array(
			__( 'Are the fit sessions really free?', 'plumbline' )                                => __( 'The 20-minute video fit session is free with no obligation. The 45-minute in-depth setup review has a fee that is credited back in full against any order over the same amount within 30 days.', 'plumbline' ),
			__( 'Do bundles cost less than buying items separately?', 'plumbline' )                => __( 'Yes — each kit is priced below the sum of its parts, and the saving is shown on the kit before you check out.', 'plumbline' ),
			__( 'Do you price-match?', 'plumbline' )                                             => __( 'Our products are designed in-house, so there is nothing identical to match. We keep prices steady instead of running constant sales, and we refund the difference if we lower a price within 14 days of your order.', 'plumbline' ),
			__( 'Which payment methods do you accept?', 'plumbline' )                            => __( 'All major cards, Apple Pay and Google Pay, plus pay-in-four on orders over $150 where available.', 'plumbline' ),
		),
	);
	return isset( $sets[ $set ] ) ? $sets[ $set ] : array();
}

/**
 * Render an FAQ accordion.
 *
 * @param string $set Set key.
 */
function plumbline_faq_list( $set = 'home' ) {
	echo '<div class="faq-list">';
	$first = true;
	foreach ( plumbline_faqs( $set ) as $q => $a ) {
		printf(
			'<details%1$s><summary>%2$s</summary><div class="faq-answer"><p>%3$s</p></div></details>',
			$first ? ' open' : '',
			esc_html( $q ),
			esc_html( $a )
		);
		$first = false;
	}
	echo '</div>';
}

/**
 * Menu fallback used before menus are assigned.
 */
function plumbline_menu_fallback() {
	$links = array(
		plumbline_shop_url()                    => __( 'Shop all', 'plumbline' ),
		plumbline_category_url( 'chairs' )      => __( 'Chairs', 'plumbline' ),
		plumbline_category_url( 'standing-desks' ) => __( 'Desks', 'plumbline' ),
		plumbline_page_url( 'compare' )         => __( 'Compare', 'plumbline' ),
		plumbline_page_url( 'pricing' )         => __( 'Pricing', 'plumbline' ),
		plumbline_page_url( 'reviews' )         => __( 'Reviews', 'plumbline' ),
	);
	echo '<ul class="menu">';
	foreach ( $links as $url => $label ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Footer menu fallback.
 *
 * @param string $which shop|help.
 */
function plumbline_footer_fallback( $which ) {
	if ( 'shop' === $which ) {
		$links = array();
		foreach ( plumbline_default_categories() as $slug => $data ) {
			$links[ plumbline_category_url( $slug ) ] = $data[0];
		}
	} else {
		$links = array(
			plumbline_page_url( 'booking' ) => __( 'Book a fit session', 'plumbline' ),
			plumbline_page_url( 'track' )   => __( 'Track your order', 'plumbline' ),
			plumbline_page_url( 'pricing' ) => __( 'Pricing & kits', 'plumbline' ),
			plumbline_page_url( 'compare' ) => __( 'Compare products', 'plumbline' ),
			plumbline_page_url( 'reviews' ) => __( 'Customer reviews', 'plumbline' ),
		);
		if ( function_exists( 'wc_get_page_permalink' ) ) {
			$links[ wc_get_page_permalink( 'myaccount' ) ] = __( 'My account', 'plumbline' );
		}
	}
	echo '<ul>';
	foreach ( $links as $url => $label ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Page hero used by page templates.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Title (defaults to page title).
 * @param string $lede    Lede.
 */
function plumbline_page_hero( $eyebrow = '', $title = '', $lede = '' ) {
	$title = $title ? $title : get_the_title();
	echo '<header class="page-hero"><div class="container">';
	plumbline_breadcrumbs();
	if ( $eyebrow ) {
		echo '<span class="eyebrow">' . esc_html( $eyebrow ) . '</span>';
	}
	echo '<h1>' . esc_html( $title ) . '</h1>';
	if ( $lede ) {
		echo '<p class="lede">' . esc_html( $lede ) . '</p>';
	}
	echo '</div></header>';
}

/**
 * Whether Plumbline Core plugin is active.
 *
 * @return bool
 */
function plumbline_has_core() {
	return defined( 'PLUMBLINE_CORE_VERSION' );
}

/**
 * Render a Plumbline Core shortcode or a helpful notice for admins.
 *
 * @param string $shortcode Shortcode string.
 */
function plumbline_core_shortcode( $shortcode ) {
	if ( plumbline_has_core() ) {
		echo do_shortcode( $shortcode ); // phpcs:ignore WordPress.Security.EscapeOutput
	} elseif ( current_user_can( 'activate_plugins' ) ) {
		echo '<p class="notice-inline notice-inline--error">' . esc_html__( 'Activate the Plumbline Core plugin to enable this feature.', 'plumbline' ) . '</p>';
	}
}
