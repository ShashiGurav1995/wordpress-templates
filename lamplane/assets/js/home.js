/* Lamplane home: lamps come on along the street, then answer to the chips. */
( function () {
	'use strict';
	var street = document.querySelector( '[data-street]' );
	if ( street ) {
		var houses = Array.prototype.slice.call( street.querySelectorAll( '.ll-house' ) ), chips = Array.prototype.slice.call( street.querySelectorAll( '[data-key]' ) ), count = street.querySelector( '.ll-count' ), row = street.querySelector( '.ll-street' );
		var light = function ( key ) {
			var on = 0, first = null;
			houses.forEach( function ( h ) {
				var lit = ! key || h.dataset.keys.split( ' ' ).indexOf( key ) > -1;
				h.classList.toggle( 'is-off', ! lit );
				h.style.setProperty( '--d', lit ? ( on++ * 110 ) + 'ms' : '0ms' );
				if ( lit && ! first ) { first = h; }
			} );
			count.textContent = 1 === on ? count.dataset.one : count.dataset.many.replace( '%d', on );
			if ( key && first && row.scrollWidth > row.clientWidth ) { row.scrollTo( { left: first.offsetLeft - 20, behavior: window.cbtCalm() ? 'auto' : 'smooth' } ); }
		};
		chips.forEach( function ( c ) { c.addEventListener( 'click', function () {
			var on = c.getAttribute( 'aria-pressed' ) !== 'true';
			chips.forEach( function ( x ) { x.setAttribute( 'aria-pressed', x === c && on ); } );
			light( on ? c.dataset.key : '' );
		} ); } );
		if ( ! window.cbtCalm() ) {
			houses.forEach( function ( h ) { h.classList.add( 'is-off' ); } );
			setTimeout( function () { light( '' ); }, 500 );
		}
	}
	var check = document.querySelector( '[data-check]' );
	if ( check && ! window.cbtCalm() ) {
		check.classList.add( 'is-waiting' );
		window.cbtSeen( check, function () { check.classList.remove( 'is-waiting' ); }, 0.4 );
	}
}() );
