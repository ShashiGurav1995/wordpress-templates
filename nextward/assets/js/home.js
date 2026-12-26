/* Nextward home: the split-flap board, the times board and the sharing switch. */
( function () {
	'use strict';
	var hero = document.querySelector( '[data-board]' );
	if ( hero ) {
		var stops = Array.prototype.slice.call( hero.querySelectorAll( '.nw-stops button:not([data-pause])' ) ), photos = hero.querySelectorAll( '.nw-photo' ), say = hero.querySelector( '[data-say]' ), pause = hero.querySelector( '[data-pause]' ), at = 0, timer = 0;
		var flip = function ( box, value ) {
			var text = ( value < 10 ? '0' : '' ) + value;
			box.querySelectorAll( 'i' ).forEach( function ( cell, i ) {
				if ( cell.textContent === text[ i ] ) { return; }
				if ( window.cbtCalm() ) { cell.textContent = text[ i ]; return; }
				var steps = 3 + i * 2, n = 0;
				( function tick() {
					cell.textContent = n === steps ? text[ i ] : String( Math.floor( Math.random() * 10 ) );
					cell.classList.remove( 'is-flip' ); void cell.offsetWidth; cell.classList.add( 'is-flip' );
					if ( n++ < steps ) { setTimeout( tick, 85 ); }
				}() );
			} );
		};
		var go = function ( i ) {
			at = i;
			stops.forEach( function ( b, k ) { b.setAttribute( 'aria-pressed', k === i ); } );
			photos.forEach( function ( p, k ) { p.classList.toggle( 'is-on', k === i ); } );
			flip( hero.querySelector( '[data-f=now]' ), +stops[ i ].dataset.now );
			flip( hero.querySelector( '[data-f=min]' ), +stops[ i ].dataset.min );
			say.textContent = stops[ i ].dataset.text;
			hero.classList.toggle( 'is-back', i === stops.length - 1 );
		};
		var stop = function () { clearInterval( timer ); timer = 0; pause.textContent = pause.dataset.play; };
		var label = pause.textContent;
		var play = function () { timer = setInterval( function () { if ( ! document.hidden ) { go( ( at + 1 ) % stops.length ); } }, 4200 ); pause.textContent = label; };
		stops.forEach( function ( b, i ) { b.addEventListener( 'click', function () { stop(); go( i ); } ); } );
		pause.addEventListener( 'click', function () { if ( timer ) { stop(); } else { play(); } } );
		if ( window.cbtCalm() ) { stop(); } else { play(); }
	}
	var rows = document.querySelector( '[data-rows]' );
	if ( rows && ! window.cbtCalm() ) {
		rows.classList.add( 'is-waiting' );
		window.cbtSeen( rows, function () { rows.classList.remove( 'is-waiting' ); rows.classList.add( 'is-in' ); }, 0.2 );
	}
	var share = document.querySelector( '[data-share]' );
	if ( share ) {
		var sw = share.querySelector( 'button' );
		sw.addEventListener( 'click', function () { var on = sw.getAttribute( 'aria-checked' ) !== 'true'; sw.setAttribute( 'aria-checked', on ); share.classList.toggle( 'is-shared', on ); } );
	}
}() );
