/* Dosedial: the blister strip, its countdown and the stamp. */
( function () {
	'use strict';
	var calm = matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var seen = new IntersectionObserver( function ( list ) { list.forEach( function ( e ) { if ( e.isIntersecting ) { e.target.classList.add( 'seen' ); e.target.dispatchEvent( new Event( 'seen' ) ); seen.unobserve( e.target ); } } ); }, { threshold: .45 } );
	document.querySelectorAll( '.rx-sec' ).forEach( function ( s ) { seen.observe( s ); } );

	document.querySelectorAll( '[data-strip]' ).forEach( function ( strip ) {
		var count = document.querySelector( '[data-count]' ), touched = false;
		[ 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun' ].forEach( function ( d ) {
			var b = document.createElement( 'button' );
			b.type = 'button'; b.setAttribute( 'aria-pressed', 'false' );
			b.append( document.createElement( 'i' ), d );
			b.addEventListener( 'click', function () { touched = true; flip( b ); } );
			strip.append( b );
		} );
		var pills = Array.prototype.slice.call( strip.children );
		function flip( b ) {
			b.setAttribute( 'aria-pressed', b.getAttribute( 'aria-pressed' ) === 'true' ? 'false' : 'true' );
			var n = pills.filter( function ( p ) { return p.getAttribute( 'aria-pressed' ) === 'false'; } ).length;
			if ( ! count ) { return; }
			count.querySelector( 'b' ).textContent = n;
			count.querySelector( '.count-num' ).lastChild.textContent = n === 1 ? ' day left' : ' days left';
			count.querySelector( '.count-by' ).textContent = n > 5 ? 'Ask for a refill in ' + ( n - 5 ) + ( n - 5 === 1 ? ' day.' : ' days.' ) : n ? 'Ask for a refill today.' : 'This strip is empty.';
			count.classList.toggle( 'is-low', n <= 5 );
		}
		strip.addEventListener( 'seen', function () { if ( calm ) { return; } [ 0, 1, 2 ].forEach( function ( i ) { setTimeout( function () { if ( ! touched ) { flip( pills[ i ] ); } }, 500 + i * 650 ); } ); } );
		seen.observe( strip );
	} );
} )();
