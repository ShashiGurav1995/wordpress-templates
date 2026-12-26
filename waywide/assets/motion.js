/* Waywide: display controls first, then two quiet scroll cues. */
( function () {
	'use strict';
	var root = document.documentElement, saved = {};
	try { saved = JSON.parse( localStorage.getItem( 'ww_display' ) ) || {}; } catch ( e ) {}
	var bar = document.createElement( 'div' ), row = document.createElement( 'div' );
	bar.className = 'ww-bar'; bar.setAttribute( 'role', 'group' ); bar.setAttribute( 'aria-label', 'Display controls' );
	[ [ 'big-text', 'Larger text' ], [ 'more-contrast', 'High contrast' ], [ 'less-motion', 'Less movement' ] ].forEach( function ( o ) {
		var b = document.createElement( 'button' );
		b.type = 'button'; b.textContent = o[ 1 ];
		var set = function ( on ) { root.classList.toggle( o[ 0 ], on ); b.setAttribute( 'aria-pressed', on ? 'true' : 'false' ); saved[ o[ 0 ] ] = on; };
		set( !! saved[ o[ 0 ] ] );
		b.addEventListener( 'click', function () { set( ! saved[ o[ 0 ] ] ); try { localStorage.setItem( 'ww_display', JSON.stringify( saved ) ); } catch ( e ) {} } );
		row.append( b );
	} );
	bar.append( row );
	var head = document.querySelector( '.wp-site-blocks' );
	if ( head ) { head.prepend( bar ); }

	var seen = new IntersectionObserver( function ( list ) { list.forEach( function ( e ) { if ( e.isIntersecting ) { e.target.classList.add( 'seen' ); seen.unobserve( e.target ); } } ); }, { threshold: .4 } );
	document.querySelectorAll( '.plan, .way-sec' ).forEach( function ( s ) { seen.observe( s ); } );
} )();
