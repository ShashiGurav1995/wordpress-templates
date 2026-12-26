<?php
/**
 * Lampdown's own blocks: lamp, evening planner, sleep stages, breathing guide and sleep diary.
 *
 * @package lampdown
 */

defined( 'ABSPATH' ) || exit;

function lampdown_blocks() {
	return array(
		'brand'   => array( __( 'Logo', 'lampdown' ), 'lampdown_brand' ),
		'lamp'    => array( __( 'Dusk scene with lamp', 'lampdown' ), 'lampdown_lamp' ),
		'evening' => array( __( 'Evening planner', 'lampdown' ), 'lampdown_evening' ),
		'stages'  => array( __( 'Sleep stages', 'lampdown' ), 'lampdown_stages' ),
		'breathe' => array( __( 'Breathing guide', 'lampdown' ), 'lampdown_breathe' ),
		'diary'   => array( __( 'Sleep diary', 'lampdown' ), 'lampdown_diary' ),
	);
}

function lampdown_lamp() {
	$stars = '';
	mt_srand( 7 );
	for ( $i = 0; $i < 70; $i++ ) {
		$stars .= '<circle cx="' . mt_rand( 0, 1440 ) . '" cy="' . mt_rand( 0, 470 ) . '" r="' . ( mt_rand( 7, 20 ) / 10 ) . '" style="--d:' . ( mt_rand( 0, 40 ) / 10 ) . 's"/>';
	}
	mt_srand();
	return '<div class="lampy" data-lamp="on"><svg class="lampy__sky" viewBox="0 0 1440 800" preserveAspectRatio="xMidYMax slice" aria-hidden="true" focusable="false"><g class="stars">' . $stars . '</g><circle class="moon" cx="800" cy="170" r="46"/><path class="hill hill--3" d="M0 610C180 540 330 560 520 600S900 520 1100 560 1340 590 1440 550V800H0Z"/><path class="hill hill--2" d="M0 680C240 610 420 690 660 670S1080 610 1440 670V800H0Z"/><path class="hill hill--1" d="M0 750C300 700 560 760 820 742S1240 710 1440 748V800H0Z"/><g class="house"><path d="M236 716v-50l34-26 34 26v50Z"/><path class="pane" d="M260 676h20v18h-20z"/></g></svg>
		<div class="lampy__copy"><h1>' . esc_html__( 'Put the day down', 'lampdown' ) . '</h1><p class="lead">' . esc_html__( 'Learn how sleep works, keep a one-minute diary, and find someone to talk to if the nights stay hard.', 'lampdown' ) . '</p><div class="lampy__go"><a class="lbtn" href="' . esc_url( home_url( '/diary/' ) ) . '">' . esc_html__( 'Log last night', 'lampdown' ) . '</a><a class="lbtn lbtn--ghost" href="' . esc_url( home_url( '/guides/' ) ) . '">' . esc_html__( 'Learn about sleep', 'lampdown' ) . '</a></div></div>
		<button type="button" class="lampy__lamp" aria-pressed="true"><svg viewBox="0 0 300 560" aria-hidden="true" focusable="false"><defs><linearGradient id="beam" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#FFD36B" stop-opacity=".7"/><stop offset="1" stop-color="#FFD36B" stop-opacity="0"/></linearGradient></defs><path class="beam" d="M62 236h176l62 324H0Z" fill="url(#beam)"/><path class="cable" d="M150 0v120"/><path class="shade" d="M112 120h76l52 116H60Z"/><ellipse class="bulb" cx="150" cy="240" rx="27" ry="22"/><g class="cord"><path d="M212 236v92"/><circle cx="212" cy="338" r="11"/></g></svg><span>' . esc_html__( 'Turn the lamp off', 'lampdown' ) . '</span></button></div>';
}

function lampdown_evening() {
	return '<form class="evening" data-evening onsubmit="return false"><p><label for="ev-t">' . esc_html__( 'I want to be asleep by', 'lampdown' ) . '</label><input id="ev-t" type="time" value="22:45" step="300"></p><ol aria-live="polite">
		<li data-m="480"><time></time><div><b>' . esc_html__( 'Last coffee or strong tea', 'lampdown' ) . '</b><span>' . esc_html__( 'Caffeine hangs around for hours. Some people need an earlier cut-off.', 'lampdown' ) . '</span></div></li>
		<li data-m="180"><time></time><div><b>' . esc_html__( 'Finish the big meal', 'lampdown' ) . '</b><span>' . esc_html__( 'A small snack later is fine.', 'lampdown' ) . '</span></div></li>
		<li data-m="90"><time></time><div><b>' . esc_html__( 'Lamps down', 'lampdown' ) . '</b><span>' . esc_html__( 'Overhead lights off, one small lamp on.', 'lampdown' ) . '</span></div></li>
		<li data-m="60"><time></time><div><b>' . esc_html__( 'Phone goes to charge elsewhere', 'lampdown' ) . '</b><span>' . esc_html__( 'Write tomorrow’s list on paper instead.', 'lampdown' ) . '</span></div></li>
		<li data-m="15"><time></time><div><b>' . esc_html__( 'Into bed', 'lampdown' ) . '</b><span>' . esc_html__( 'Only when you feel sleepy. If you are wide awake, wait.', 'lampdown' ) . '</span></div></li></ol></form>';
}

function lampdown_stages() {
	// Typical shape of an adult night: minutes, level (0 awake, 1 REM, 2 light, 3 deep).
	$night = array( array( 12, 0 ), array( 18, 2 ), array( 48, 3 ), array( 14, 2 ), array( 9, 1 ), array( 26, 2 ), array( 38, 3 ), array( 18, 2 ), array( 17, 1 ), array( 42, 2 ), array( 15, 3 ), array( 22, 2 ), array( 26, 1 ), array( 4, 0 ), array( 52, 2 ), array( 34, 1 ), array( 38, 2 ), array( 40, 1 ), array( 7, 0 ) );
	$y     = array( 22, 86, 150, 214 );
	$x     = 0;
	$line  = '';
	$bars  = '';
	$key   = array( 'awake', 'rem', 'light', 'deep' );
	foreach ( $night as $i => $n ) {
		$w     = $n[0] * 2;
		$line .= ( $i ? 'V' : 'M0 ' ) . $y[ $n[1] ] . 'H' . ( $x + $w );
		$bars .= '<rect class="st st--' . $key[ $n[1] ] . '" x="' . $x . '" y="' . ( $y[ $n[1] ] - 13 ) . '" width="' . $w . '" height="26" rx="6"/>';
		$x    += $w;
	}
	$info = array(
		'awake' => array( __( 'Awake', 'lampdown' ), __( 'Short wake-ups between cycles are normal. You forget most of them.', 'lampdown' ) ),
		'rem'   => array( __( 'REM sleep', 'lampdown' ), __( 'The most vivid dreams happen here. Your eyes move and most muscles are switched off. Each round lasts longer than the one before.', 'lampdown' ) ),
		'light' => array( __( 'Light sleep', 'lampdown' ), __( 'About half the night. Heart rate and temperature drop, and a noise can still wake you.', 'lampdown' ) ),
		'deep'  => array( __( 'Deep sleep', 'lampdown' ), __( 'The hardest stage to wake from, mostly in the first half of the night. Wake now and you feel groggy.', 'lampdown' ) ),
	);
	$tabs = '';
	foreach ( $info as $k => $v ) {
		$tabs .= '<label class="stage stage--' . $k . '"><input type="radio" name="stage" value="' . $k . '"' . checked( 'deep', $k, false ) . '><span><b>' . esc_html( $v[0] ) . '</b><small>' . esc_html( $v[1] ) . '</small></span></label>';
	}
	return '<div class="stagey" data-stages data-on="deep"><div class="stagey__chart"><svg viewBox="0 0 ' . $x . ' 240" preserveAspectRatio="none" role="img" aria-label="' . esc_attr__( 'Chart of a typical eight-hour night. Deep sleep comes mostly early, REM sleep mostly late, with light sleep in between.', 'lampdown' ) . '"><path class="stagey__line" pathLength="1" d="' . $line . '"/>' . $bars . '</svg><p class="stagey__axis"><span>11 pm</span><span>1 am</span><span>3 am</span><span>5 am</span><span>7 am</span></p></div><div class="stagey__tabs" role="radiogroup" aria-label="' . esc_attr__( 'Highlight a stage', 'lampdown' ) . '">' . $tabs . '</div><p class="stagey__note">' . esc_html__( 'A typical adult night. Yours will look different, and that is fine.', 'lampdown' ) . '</p></div>';
}

function lampdown_breathe() {
	return '<div class="breathe" data-breathe><button type="button"><span class="breathe__ring" aria-hidden="true"></span><span class="breathe__word" aria-live="off">' . esc_html__( 'Tap to start', 'lampdown' ) . '</span></button></div>';
}

function lampdown_diary() {
	$habits = array( 'caffeine' => __( 'Coffee after 2pm', 'lampdown' ), 'alcohol' => __( 'Alcohol', 'lampdown' ), 'move' => __( 'Exercise', 'lampdown' ), 'screen' => __( 'Phone in bed', 'lampdown' ), 'nap' => __( 'Nap', 'lampdown' ), 'wind' => __( 'Wind-down', 'lampdown' ) );
	$h      = '';
	foreach ( $habits as $k => $l ) {
		$h .= '<label><input type="checkbox" name="habits" value="' . esc_attr( $k ) . '"><span>' . esc_html( $l ) . '</span></label>';
	}
	$r = '';
	foreach ( array( 1 => __( 'Awful', 'lampdown' ), 2 => __( 'Poor', 'lampdown' ), 3 => __( 'So-so', 'lampdown' ), 4 => __( 'Good', 'lampdown' ), 5 => __( 'Great', 'lampdown' ) ) as $n => $l ) {
		$r .= '<label><input type="radio" name="rest" value="' . $n . '"' . checked( 3, $n, false ) . '><span>' . esc_html( $l ) . '</span></label>';
	}
	return '<div class="diary" data-diary data-book="' . esc_url( home_url( '/specialists/' ) ) . '"><form class="diary__form"><h3>' . esc_html__( 'Last night', 'lampdown' ) . '</h3>
		<p><label for="d-date">' . esc_html__( 'Morning of', 'lampdown' ) . '</label><input id="d-date" name="date" type="date" required></p>
		<p><label for="d-bed">' . esc_html__( 'Went to bed', 'lampdown' ) . '</label><input id="d-bed" name="bed" type="time" value="22:45" required></p>
		<p><label for="d-lat">' . esc_html__( 'Minutes to fall asleep', 'lampdown' ) . '</label><input id="d-lat" name="lat" type="number" min="0" max="480" step="5" value="20" inputmode="numeric" required></p>
		<p><label for="d-awake">' . esc_html__( 'Minutes awake in the night', 'lampdown' ) . '</label><input id="d-awake" name="awake" type="number" min="0" max="720" step="5" value="15" inputmode="numeric" required></p>
		<p><label for="d-up">' . esc_html__( 'Got up', 'lampdown' ) . '</label><input id="d-up" name="up" type="time" value="07:00" required></p>
		<fieldset><legend>' . esc_html__( 'How rested do you feel?', 'lampdown' ) . '</legend><div class="chips">' . $r . '</div></fieldset>
		<fieldset><legend>' . esc_html__( 'Yesterday I had', 'lampdown' ) . '</legend><div class="chips">' . $h . '</div></fieldset>
		<p class="diary__err" role="alert" hidden></p><button class="lbtn">' . esc_html__( 'Save this night', 'lampdown' ) . '</button><p class="diary__priv">' . esc_html__( 'Saved only in this browser. We never see it.', 'lampdown' ) . '</p></form>
		<div class="diary__out" aria-live="polite"></div></div>';
}
