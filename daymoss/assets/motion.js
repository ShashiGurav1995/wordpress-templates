/* Daymoss: the fortnight that keeps growing, and the breathing ring. */
( function () {
	'use strict';
	var calm = matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var seen = new IntersectionObserver( function ( list ) { list.forEach( function ( e ) { if ( e.isIntersecting ) { e.target.classList.add( 'seen' ); seen.unobserve( e.target ); } } ); }, { threshold: .4 } );

	document.querySelectorAll( '.fortnight' ).forEach( function ( box ) {
		var n = 0;
		[ 3, 1, 0, 2, 4, 0, 0, 1, 3, 0, 2, 2, 4, 3 ].forEach( function ( c ) {
			var day = document.createElement( 'span' );
			for ( var i = 0; i < c; i++ ) { var b = document.createElement( 'b' ); b.style.setProperty( '--n', n++ ); day.append( b ); }
			box.append( day );
		} );
		box.nextElementSibling.textContent = 'Four empty days in two weeks. ' + n + ' tufts all the same.';
		seen.observe( box.parentNode );
	} );

	document.querySelectorAll( '[data-breath]' ).forEach( function ( box ) {
		var svg = box.querySelector( 'svg' ), ring = box.querySelector( '.breath-ring' ), word = box.querySelector( '.breath-word' ), btn = box.querySelector( 'button' ), timer, left = 0;
		var greens = [ '#46662a', '#76983f', '#a5c264', '#b7d072' ], html = '';
		// A wreath of moss: three loose rings of dots.
		for ( var i = 0; i < 190; i++ ) {
			var a = i * 2.399, r = 118 + ( i % 7 ) * 5.2, s = 5 + ( i * 37 % 11 ) * .8;
			html += '<circle cx="' + ( 160 + Math.cos( a ) * r ).toFixed( 1 ) + '" cy="' + ( 160 + Math.sin( a ) * r ).toFixed( 1 ) + '" r="' + s.toFixed( 1 ) + '" fill="' + greens[ i * 7 % 4 ] + '"/>';
		}
		svg.innerHTML = html;
		function set( scale, secs, text ) { if ( ! calm ) { ring.style.setProperty( '--t', secs + 's' ); ring.style.setProperty( '--b', scale ); } word.textContent = text; }
		function stop( text ) { clearTimeout( timer ); left = 0; set( .8, 1.2, text ); btn.textContent = 'Start a minute'; }
		function round() {
			if ( ! left ) { stop( 'Well done' ); return; }
			left--;
			set( 1, 4, 'Breathe in' );
			timer = setTimeout( function () { set( .8, 6, 'Breathe out' ); timer = setTimeout( round, 6000 ); }, 4000 );
		}
		btn.addEventListener( 'click', function () { if ( left || btn.textContent === 'Stop' ) { stop( 'Ready when you are' ); return; } left = 6; btn.textContent = 'Stop'; round(); } );
	} );
} )();
