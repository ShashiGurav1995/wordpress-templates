( function () {
	'use strict';
	var root = document.documentElement;
	root.classList.remove( 'no-js' );
	/* True when the visitor prefers less movement. */
	window.cbtCalm = function () { return matchMedia( '(prefers-reduced-motion: reduce)' ).matches || root.dataset.motion === 'off'; };
	/* Run something the first time an element scrolls into view. */
	window.cbtSeen = function ( el, run, amount ) {
		if ( ! el ) { return; }
		new IntersectionObserver( function ( list, me ) { list.forEach( function ( e ) { if ( e.isIntersecting ) { me.disconnect(); run( el ); } } ); }, { threshold: amount || 0.35 } ).observe( el );
	};
	var burger = document.querySelector( '.cbt-burger' ), nav = document.getElementById( 'cbt-nav' );
	if ( burger && nav ) {
		var set = function ( open ) { burger.setAttribute( 'aria-expanded', open ); nav.classList.toggle( 'is-open', open ); root.classList.toggle( 'nav-open', open ); };
		burger.addEventListener( 'click', function () { set( burger.getAttribute( 'aria-expanded' ) !== 'true' ); } );
		document.addEventListener( 'keydown', function ( e ) { if ( e.key === 'Escape' && nav.classList.contains( 'is-open' ) ) { set( false ); burger.focus(); } } );
	}
}() );
