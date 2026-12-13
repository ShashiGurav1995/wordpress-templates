/* Parkluma motion: scroll reveals, counters and review highlights. */
( function () {
	'use strict';
	var root = document.documentElement;
	var $$ = function ( s, c ) { return Array.prototype.slice.call( ( c || document ).querySelectorAll( s ) ); };
	var motion = root.classList.contains( 'motion' );

	if ( ! motion ) { return; }

	// Stagger children of [data-stagger] groups.
	$$( '[data-stagger]' ).forEach( function ( group ) {
		$$( '[data-reveal]', group ).forEach( function ( el, i ) { el.style.setProperty( '--d', ( Math.min( i, 8 ) * 0.07 ) + 's' ); } );
	} );
	$$( '[data-steps]' ).forEach( function ( group ) {
		$$( '.step', group ).forEach( function ( el, i ) { el.style.setProperty( '--d', ( i * 0.18 ) + 's' ); } );
	} );
	$$( '[data-bars]' ).forEach( function ( group ) {
		$$( 'i b', group ).forEach( function ( el, i ) { el.style.setProperty( '--d', ( i * 0.08 ) + 's' ); } );
	} );

	// Count-up numbers.
	var countUp = function ( el ) {
		var end = parseFloat( el.getAttribute( 'data-count' ) ) || 0;
		var dec = parseInt( el.getAttribute( 'data-decimals' ) || '0', 10 );
		var t0 = performance.now(), dur = 1400;
		var fmt = function ( n ) { return n.toLocaleString( 'en-US', { minimumFractionDigits: dec, maximumFractionDigits: dec } ); };
		var step = function ( t ) {
			var p = Math.min( 1, ( t - t0 ) / dur );
			el.textContent = fmt( end * ( 1 - Math.pow( 1 - p, 4 ) ) );
			if ( p < 1 ) { requestAnimationFrame( step ); }
		};
		el.textContent = fmt( 0 );
		requestAnimationFrame( step );
	};

	// One observer for everything that animates in.
	var targets = $$( '[data-reveal], [data-steps], [data-bars], [data-map], [data-count]' );
	if ( 'IntersectionObserver' in window ) {
		var io = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( e ) {
				if ( ! e.isIntersecting ) { return; }
				var el = e.target;
				el.classList.add( 'is-in' );
				if ( el.hasAttribute( 'data-count' ) ) { countUp( el ); }
				io.unobserve( el );
			} );
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 } );
		targets.forEach( function ( el ) { io.observe( el ); } );
		// Anything already on screen at load shows at once, without waiting for a scroll.
		requestAnimationFrame( function () {
			targets.forEach( function ( el ) {
				var r = el.getBoundingClientRect();
				if ( r.top < window.innerHeight && r.bottom > 0 && ! el.hasAttribute( 'data-count' ) ) { el.classList.add( 'is-in' ); }
			} );
		} );
	} else {
		targets.forEach( function ( el ) { el.classList.add( 'is-in' ); } );
	}

	$$( '[data-quotes] .quotes__track' ).forEach( function ( track ) {
		var half = track.children.length / 2;
		$$( ':scope > *', track ).forEach( function ( n, i ) {
			if ( i >= half ) { n.setAttribute( 'aria-hidden', 'true' ); $$( 'a, button', n ).forEach( function ( a ) { a.setAttribute( 'tabindex', '-1' ); } ); }
		} );
		track.style.setProperty( '--dur', Math.max( 35, half * 9 ) + 's' );
	} );

	// Heart pop on save buttons (the save state itself lives in the plugin script).
	document.addEventListener( 'click', function ( e ) {
		var b = e.target.closest( '[data-save]' );
		if ( ! b ) { return; }
		b.classList.remove( 'is-pop' );
		void b.offsetWidth;
		b.classList.add( 'is-pop' );
	} );

} )();
