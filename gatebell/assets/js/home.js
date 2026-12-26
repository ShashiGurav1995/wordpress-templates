( function () {
	'use strict';
	/* The bell moves a sample school day on by one notice each time. */
	var day = document.querySelector( '[data-day]' );
	if ( day ) {
		var bell = day.querySelector( '[data-bell]' ), pins = Array.prototype.slice.call( day.querySelectorAll( '.gb-pins li' ) ), list = day.querySelector( '.gb-pins' ), clock = day.querySelector( '.gb-clock' ), at = 0, turns = 0, sound = null;
		var time = function ( i ) {
			var t = pins[ i ].dataset.time.split( ':' ), h = Number( t[ 0 ] ), m = Number( t[ 1 ] );
			clock.querySelector( '[data-clock]' ).textContent = pins[ i ].dataset.time;
			clock.style.setProperty( '--h', ( turns * 360 + ( h + m / 60 ) * 30 ) + 'deg' );
			clock.style.setProperty( '--m', ( turns * 8640 + h * 360 + m * 6 ) + 'deg' );
		};
		/* A short, quiet bell made in the browser, only when someone presses it. */
		var ding = function () {
			try {
				sound = sound || new ( window.AudioContext || window.webkitAudioContext )();
				[ [ 660, .09, 1.6 ], [ 1325, .05, 1.1 ], [ 1990, .025, .7 ] ].forEach( function ( p ) {
					var o = sound.createOscillator(), g = sound.createGain(), n = sound.currentTime;
					o.frequency.value = p[ 0 ]; g.gain.setValueAtTime( p[ 1 ], n ); g.gain.exponentialRampToValueAtTime( .0001, n + p[ 2 ] );
					o.connect( g ).connect( sound.destination ); o.start( n ); o.stop( n + p[ 2 ] );
				} );
			} catch ( e ) {}
		};
		var next = function () {
			at++;
			if ( at >= pins.length ) { at = 0; turns++; pins.forEach( function ( p, i ) { p.hidden = i > 0; p.classList.remove( 'is-new', 'is-old' ); } ); }
			else {
				var p = pins[ at ]; list.insertBefore( p, list.firstChild ); p.hidden = false; p.classList.add( 'is-new' );
				pins.forEach( function ( x, i ) { x.classList.toggle( 'is-old', i < at ); if ( i < at - 2 ) { x.hidden = true; } } );
			}
			time( at );
		};
		var ring = function () { bell.classList.remove( 'is-ringing' ); void bell.offsetWidth; bell.classList.add( 'is-ringing' ); };
		bell.addEventListener( 'click', function () { ring(); ding(); next(); } );
		list.addEventListener( 'click', function ( e ) { var b = e.target.closest( 'button' ); if ( b ) { b.textContent = b.dataset.yes; b.disabled = true; } } );
		time( 0 );
		/* One silent ring and two notices when the page opens, so the bell looks like something to press. */
		if ( ! window.cbtCalm() ) { var used = false; bell.addEventListener( 'click', function () { used = true; } ); setTimeout( function () { if ( ! used ) { ring(); next(); } }, 1200 ); setTimeout( function () { if ( ! used ) { next(); } }, 3600 ); }
	}
	/* Role tabs, with arrow keys. */
	var box = document.querySelector( '[data-roles]' );
	if ( box ) {
		var tabs = Array.prototype.slice.call( box.querySelectorAll( '[role=tab]' ) );
		var pick = function ( t ) { tabs.forEach( function ( x ) { var on = x === t; x.setAttribute( 'aria-selected', on ); x.tabIndex = on ? 0 : -1; document.getElementById( x.getAttribute( 'aria-controls' ) ).hidden = ! on; } ); };
		tabs.forEach( function ( t, i ) {
			t.addEventListener( 'click', function () { pick( t ); } );
			t.addEventListener( 'keydown', function ( e ) { var d = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0; if ( d ) { var n = tabs[ ( i + d + tabs.length ) % tabs.length ]; pick( n ); n.focus(); } } );
		} );
	}
}() );
