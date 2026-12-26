/* Farstill home: the quiet slider, the horizon line and the months. */
( function () {
	'use strict';
	var hero = document.querySelector( '[data-quiet]' );
	if ( hero ) {
		var range = hero.querySelector( 'input' ), views = hero.querySelectorAll( '.fs-views>div' ), lists = hero.querySelectorAll( '[data-for]' );
		var set = function () {
			var v = +range.value;
			hero.dataset.level = v;
			views.forEach( function ( el, i ) { el.classList.toggle( 'is-on', i === v ); } );
			lists.forEach( function ( el, i ) { el.hidden = i !== v; if ( i === v ) { range.setAttribute( 'aria-valuetext', el.dataset.name ); } } );
		};
		range.addEventListener( 'input', set );
		set();
	}
	var line = document.querySelector( '[data-horizon]' );
	if ( line && ! window.cbtCalm() ) { line.classList.add( 'is-waiting' ); window.cbtSeen( line, function () { line.classList.remove( 'is-waiting' ); }, 0.4 ); }
	var when = document.querySelector( '[data-when]' );
	if ( when ) {
		var months = when.querySelectorAll( '[data-month]' );
		months.forEach( function ( b ) { b.addEventListener( 'click', function () {
			months.forEach( function ( x ) { x.setAttribute( 'aria-pressed', x === b ); } );
			when.querySelectorAll( '[data-m]' ).forEach( function ( li ) { li.hidden = li.dataset.m !== b.dataset.month; } );
		} ); } );
	}
}() );
