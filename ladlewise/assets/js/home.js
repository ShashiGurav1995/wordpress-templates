/* Ladlewise home: habits fill the bowl, days can be ticked, promises cross themselves out. */
( function () {
	'use strict';
	var picks = document.querySelector( '[data-picks]' );
	if ( picks ) {
		var slices = document.querySelectorAll( '.lw-slice' ), bowl = document.querySelector( '.lw-bowl' ), say = document.querySelector( '.lw-say' );
		picks.addEventListener( 'click', function ( e ) {
			var b = e.target.closest( 'button' );
			if ( ! b ) { return; }
			var on = b.getAttribute( 'aria-pressed' ) !== 'true';
			b.setAttribute( 'aria-pressed', on );
			slices[ b.dataset.slice ].classList.toggle( 'is-on', on );
			var n = picks.querySelectorAll( '[aria-pressed=true]' ).length;
			say.textContent = n ? ( n > 4 ? say.dataset.many : say.dataset.few ) : say.dataset[ '0' ];
			if ( ! window.cbtCalm() ) { bowl.classList.remove( 'is-nudge' ); void bowl.offsetWidth; bowl.classList.add( 'is-nudge' ); }
		} );
		if ( ! window.cbtCalm() ) { bowl.classList.add( 'is-new' ); }
	}
	var week = document.querySelector( '[data-week]' );
	if ( week ) { week.addEventListener( 'click', function ( e ) { var b = e.target.closest( 'button' ); if ( b ) { b.setAttribute( 'aria-pressed', b.getAttribute( 'aria-pressed' ) !== 'true' ); } } ); }
	var never = document.querySelector( '[data-never]' );
	if ( never && ! window.cbtCalm() ) { never.classList.add( 'is-waiting' ); window.cbtSeen( never, function () { never.classList.remove( 'is-waiting' ); }, 0.45 ); }
}() );
