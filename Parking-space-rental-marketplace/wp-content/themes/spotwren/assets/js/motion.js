/* Spotwren motion: scroll reveals, counters, rotating word, marquees, parallax. */
( function () {
	'use strict';
	var root = document.documentElement;
	var $$ = function ( s, c ) { return Array.prototype.slice.call( ( c || document ).querySelectorAll( s ) ); };
	var motion = root.classList.contains( 'motion' );

	// With reduced motion, freeze the SMIL city and stop here: content is already visible.
	if ( ! motion ) {
		$$( 'svg.city' ).forEach( function ( svg ) { if ( svg.pauseAnimations ) { svg.pauseAnimations(); } } );
		return;
	}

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

	// Rotating hero word.
	$$( '[data-rotate]' ).forEach( function ( el ) {
		var words;
		try { words = JSON.parse( el.getAttribute( 'data-rotate' ) ); } catch ( err ) { return; }
		if ( ! words || words.length < 2 ) { return; }
		var i = 0;
		el.setAttribute( 'aria-live', 'off' );
		setInterval( function () {
			if ( document.hidden ) { return; }
			el.classList.add( 'is-out' );
			setTimeout( function () {
				i = ( i + 1 ) % words.length;
				el.textContent = words[ i ];
				el.classList.remove( 'is-out' );
				el.classList.add( 'is-pre' );
				void el.offsetWidth; // Restart the transition from below.
				el.classList.remove( 'is-pre' );
			}, 450 );
		}, 3200 );
	} );

	// Marquee: duplicate the strip once so the loop is seamless, speed by length.
	$$( '[data-marquee]' ).forEach( function ( track ) {
		$$( ':scope > *', track ).forEach( function ( n ) {
			var c = n.cloneNode( true );
			c.setAttribute( 'aria-hidden', 'true' );
			c.setAttribute( 'tabindex', '-1' );
			track.appendChild( c );
		} );
		track.style.setProperty( '--dur', Math.max( 25, track.children.length * 2.2 ) + 's' );
	} );
	$$( '[data-quotes] .quotes__track' ).forEach( function ( track ) {
		var half = track.children.length / 2;
		$$( ':scope > *', track ).forEach( function ( n, i ) {
			if ( i >= half ) { n.setAttribute( 'aria-hidden', 'true' ); $$( 'a, button', n ).forEach( function ( a ) { a.setAttribute( 'tabindex', '-1' ); } ); }
		} );
		track.style.setProperty( '--dur', Math.max( 35, half * 9 ) + 's' );
	} );

	// Parallax and the scroll line, both on one rAF-throttled listener.
	var para = $$( '[data-parallax]' );
	var line = document.createElement( 'div' );
	line.className = 'scroll-line';
	line.setAttribute( 'aria-hidden', 'true' );
	document.body.appendChild( line );
	var ticking = false;
	var frame = function () {
		ticking = false;
		var y = window.scrollY;
		var max = document.documentElement.scrollHeight - window.innerHeight;
		line.style.transform = 'scaleX(' + ( max > 0 ? Math.min( 1, y / max ) : 0 ) + ')';
		if ( window.innerWidth > 860 ) {
			para.forEach( function ( el ) { el.style.transform = 'translate3d(0,' + ( y * 0.12 ).toFixed( 1 ) + 'px,0)'; } );
		}
	};
	window.addEventListener( 'scroll', function () { if ( ! ticking ) { ticking = true; requestAnimationFrame( frame ); } }, { passive: true } );
	frame();

	// Heart pop on save buttons (the save state itself lives in the plugin script).
	document.addEventListener( 'click', function ( e ) {
		var b = e.target.closest( '[data-save]' );
		if ( ! b ) { return; }
		b.classList.remove( 'is-pop' );
		void b.offsetWidth;
		b.classList.add( 'is-pop' );
	} );

	// Keep the CSS ticket in step with the SMIL car: restart both when the tab returns.
	var city = document.querySelector( 'svg.city' );
	var ticket = document.querySelector( '.hero .ticket' );
	var resync = function () {
		if ( ! city || ! city.setCurrentTime ) { return; }
		city.setCurrentTime( 0 );
		[ ticket, document.querySelector( '.hero .bay' ), document.querySelector( '.hero .pmark' ) ].forEach( function ( el ) {
			if ( ! el ) { return; }
			el.style.animation = 'none';
			void el.getBoundingClientRect();
			el.style.animation = '';
		} );
	};
	document.addEventListener( 'visibilitychange', function () { if ( ! document.hidden ) { resync(); } } );
	window.addEventListener( 'load', resync );
} )();
