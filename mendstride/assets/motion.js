/* Mendstride: the knee, the walk and the sharing demo. */
( function () {
	'use strict';
	var calm = matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var NS = 'http://www.w3.org/2000/svg';
	var fig = document.querySelector( '[data-figure]' );

	if ( fig ) {
		var svg = fig.querySelector( 'svg' ), slider = fig.querySelector( 'input' ), title = document.querySelector( '.hero-copy h1' );
		var el = function ( t, a ) { var n = document.createElementNS( NS, t ); for ( var k in a ) { n.setAttribute( k, a[ k ] ); } svg.appendChild( n ); return n; };
		var tape = function ( c, w ) { return el( 'path', { fill: 'none', stroke: c, 'stroke-width': w, 'stroke-linecap': 'round', 'stroke-linejoin': 'round' } ); };
		el( 'path', { d: 'M0 588H560', stroke: '#14264a', 'stroke-width': 3 } );
		var ring = el( 'circle', { r: 112, fill: '#fff', stroke: '#14264a', 'stroke-width': 2 } ), ticks = el( 'g', { stroke: '#14264a', 'stroke-width': 2 } );
		for ( var i = 0; i < 72; i++ ) { var l = document.createElementNS( NS, 'line' ), r = i % 6 ? 104 : 96; l.setAttribute( 'x1', 112 * Math.cos( i * Math.PI / 36 ) ); l.setAttribute( 'y1', 112 * Math.sin( i * Math.PI / 36 ) ); l.setAttribute( 'x2', r * Math.cos( i * Math.PI / 36 ) ); l.setAttribute( 'y2', r * Math.sin( i * Math.PI / 36 ) ); ticks.appendChild( l ); }
		var wedge = el( 'path', { fill: '#ffd0da' } );
		var arm = tape( '#17b3a3', 30 ), torso = tape( '#14264a', 66 ), thigh = tape( '#ff6f91', 56 ), shin = tape( '#1747d1', 46 ), foot = tape( '#1747d1', 34 );
		var head = el( 'circle', { r: 40, fill: '#14264a' } ), joint = el( 'circle', { r: 11, fill: '#fff', stroke: '#14264a', 'stroke-width': 4 } );
		var num = el( 'text', { 'class': 'fig-num', 'text-anchor': 'middle' } );
		var rad = Math.PI / 180;
		var pose = function ( b ) {
			var flex = 6 + 104 * b, s = 30 * b * rad, th = ( flex * rad - s ), t = ( 3 + 38 * b ) * rad, a = ( 18 + 78 * b ) * rad;
			var A = [ 255, 556 ], K = [ A[ 0 ] + 158 * Math.sin( s ), A[ 1 ] - 158 * Math.cos( s ) ], H = [ K[ 0 ] - 158 * Math.sin( th ), K[ 1 ] - 158 * Math.cos( th ) ];
			var S = [ H[ 0 ] + 142 * Math.sin( t ), H[ 1 ] - 142 * Math.cos( t ) ], N = [ S[ 0 ] + 74 * Math.sin( t * .7 ), S[ 1 ] - 74 * Math.cos( t * .7 ) ];
			var E = [ S[ 0 ] + 82 * Math.sin( a ), S[ 1 ] + 82 * Math.cos( a ) ], W = [ E[ 0 ] + 76 * Math.sin( a + .35 ), E[ 1 ] + 76 * Math.cos( a + .35 ) ];
			var p = function ( x ) { return x[ 0 ].toFixed( 1 ) + ' ' + x[ 1 ].toFixed( 1 ); };
			shin.setAttribute( 'd', 'M' + p( A ) + 'L' + p( K ) ); thigh.setAttribute( 'd', 'M' + p( K ) + 'L' + p( H ) ); torso.setAttribute( 'd', 'M' + p( H ) + 'L' + p( S ) );
			arm.setAttribute( 'd', 'M' + p( S ) + 'L' + p( E ) + 'L' + p( W ) ); foot.setAttribute( 'd', 'M' + p( [ A[ 0 ], A[ 1 ] + 14 ] ) + 'h52' );
			head.setAttribute( 'cx', N[ 0 ] ); head.setAttribute( 'cy', N[ 1 ] );
			[ ring, joint ].forEach( function ( c ) { c.setAttribute( 'cx', K[ 0 ] ); c.setAttribute( 'cy', K[ 1 ] ); } );
			ticks.setAttribute( 'transform', 'translate(' + p( K ) + ')' );
			// Pink wedge: how far the thigh has moved from the line of the shin.
			var u1 = s, u2 = -th, q1 = [ K[ 0 ] + 96 * Math.sin( u1 ), K[ 1 ] - 96 * Math.cos( u1 ) ], q2 = [ K[ 0 ] + 96 * Math.sin( u2 ), K[ 1 ] - 96 * Math.cos( u2 ) ];
			wedge.setAttribute( 'd', 'M' + p( K ) + 'L' + p( q1 ) + 'A96 96 0 0 0 ' + p( q2 ) + 'Z' );
			num.textContent = Math.round( flex ) + '°';
			num.setAttribute( 'x', K[ 0 ] + 58 ); num.setAttribute( 'y', K[ 1 ] + 16 );
			if ( title ) { title.style.setProperty( '--stretch', ( 118 - 50 * b ).toFixed( 1 ) + '%' ); }
		};
		var now = .12, run;
		var go = function ( to, ms, then ) {
			cancelAnimationFrame( run );
			var from = now, t0 = performance.now();
			( function f( t ) { var u = Math.min( 1, ( t - t0 ) / ms ), e = u < .5 ? 2 * u * u : 1 - Math.pow( -2 * u + 2, 2 ) / 2; now = from + ( to - from ) * e; pose( now ); slider.value = now * 100; if ( u < 1 ) { run = requestAnimationFrame( f ); } else if ( then ) { then(); } } )( t0 );
		};
		pose( now );
		slider.addEventListener( 'input', function () { cancelAnimationFrame( run ); now = slider.value / 100; pose( now ); } );
		if ( ! calm ) { setTimeout( function () { go( .92, 1300, function () { go( .12, 1500 ); } ); }, 700 ); }
	}

	document.querySelectorAll( '.walk i' ).forEach( function ( f, n ) { f.style.setProperty( '--n', n ); } );
	var seen = new IntersectionObserver( function ( list ) { list.forEach( function ( e ) { if ( e.isIntersecting ) { e.target.classList.add( 'seen' ); seen.unobserve( e.target ); } } ); }, { threshold: .35 } );
	document.querySelectorAll( '.walk-sec' ).forEach( function ( s ) { seen.observe( s ); } );

	document.querySelectorAll( '[data-see]' ).forEach( function ( box ) {
		box.addEventListener( 'change', function ( e ) {
			box.querySelectorAll( '[data-see-row="' + e.target.dataset.seeKey + '"]' ).forEach( function ( r ) { r.classList.toggle( 'is-shown', e.target.checked ); } );
		} );
	} );
} )();
