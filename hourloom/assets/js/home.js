/* Hourloom home: the week weaves itself, thread by thread. */
( function () {
	'use strict';
	var cloth = document.querySelector( '[data-cloth]' );
	if ( ! cloth || window.cbtCalm() ) { return; }
	cloth.classList.add( 'is-loose' );
	window.cbtSeen( cloth, function () { requestAnimationFrame( function () { cloth.classList.remove( 'is-loose' ); cloth.classList.add( 'is-weaving' ); } ); }, 0.2 );
}() );
