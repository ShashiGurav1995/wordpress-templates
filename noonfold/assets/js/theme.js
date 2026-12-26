/* Menu, shared by every page. */
( function () {
	var toggle = document.querySelector( '.nav-toggle' );
	var nav = document.getElementById( 'site-nav' );
	if ( ! toggle || ! nav ) { return; }
	function set( open ) {
		toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		nav.classList.toggle( 'is-open', open );
		document.documentElement.classList.toggle( 'nav-open', open );
	}
	toggle.addEventListener( 'click', function () { set( toggle.getAttribute( 'aria-expanded' ) !== 'true' ); } );
	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'Escape' && nav.classList.contains( 'is-open' ) ) { set( false ); toggle.focus(); }
	} );
}() );

/* Noonfold: the working day, the folded sheet, role tabs and the cost estimate. */
( function () {
	var calm = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	var hero = document.querySelector( '[data-day]' );
	var range = document.getElementById( 'sun' );
	if ( hero && range ) {
		var flaps = [].slice.call( hero.querySelectorAll( '.flap' ) );
		var tips = [].slice.call( hero.querySelectorAll( '.tip' ) );
		var shown = 0;
		var touched = false;
		var show = function ( i ) {
			if ( i === shown ) { return; }
			shown = i;
			tips.forEach( function ( t, n ) { t.hidden = n !== i; } );
		};
		var place = function ( at, tell ) {
			hero.style.setProperty( '--at', at );
			var near = 0;
			flaps.forEach( function ( f, i ) {
				var d = Math.abs( parseFloat( f.dataset.at ) - at );
				if ( d < Math.abs( parseFloat( flaps[ near ].dataset.at ) - at ) ) { near = i; }
			} );
			flaps.forEach( function ( f, i ) { f.classList.toggle( 'is-open', i === near ); } );
			if ( tell ) { show( near ); }
			var h = Math.floor( at );
			range.setAttribute( 'aria-valuetext', h + ':' + ( '0' + Math.round( ( at - h ) * 60 ) ).slice( -2 ) );
		};
		range.addEventListener( 'input', function () { touched = true; place( parseFloat( range.value ), true ); } );
		flaps.forEach( function ( f ) {
			f.addEventListener( 'click', function () { touched = true; range.value = f.dataset.at; place( parseFloat( f.dataset.at ), true ); } );
		} );
		if ( calm ) {
			place( 12.5, true );
		} else {
			var from = null;
			var run = function ( now ) {
				if ( touched ) { return; }
				from = from || now;
				var t = Math.min( 1, ( now - from ) / 2600 );
				var e = 1 - Math.pow( 1 - t, 3 );
				place( 9 + 4 * e, t === 1 );
				range.value = 9 + 4 * e;
				if ( t < 1 ) { requestAnimationFrame( run ); }
			};
			place( 9, true );
			setTimeout( function () { requestAnimationFrame( run ); }, 350 );
		}
	}

	var seen = document.querySelector( '[data-seen]' );
	if ( seen && 'IntersectionObserver' in window ) {
		new IntersectionObserver( function ( list, watch ) {
			if ( list[ 0 ].isIntersecting ) { seen.classList.add( 'is-seen' ); watch.disconnect(); }
		}, { threshold: .35 } ).observe( seen );
	} else if ( seen ) { seen.classList.add( 'is-seen' ); }

	document.querySelectorAll( '[data-tabs]' ).forEach( function ( box ) {
		var tabs = [].slice.call( box.querySelectorAll( '[role=tab]' ) );
		var pick = function ( tab, focus ) {
			tabs.forEach( function ( t ) {
				var on = t === tab;
				t.setAttribute( 'aria-selected', on ? 'true' : 'false' );
				t.tabIndex = on ? 0 : -1;
				document.getElementById( t.getAttribute( 'aria-controls' ) ).hidden = ! on;
			} );
			if ( focus ) { tab.focus(); }
		};
		tabs.forEach( function ( t, i ) {
			t.addEventListener( 'click', function () { pick( t ); } );
			t.addEventListener( 'keydown', function ( e ) {
				var step = { ArrowRight: 1, ArrowLeft: -1 }[ e.key ];
				if ( step ) { e.preventDefault(); pick( tabs[ ( i + step + tabs.length ) % tabs.length ], true ); }
			} );
		} );
	} );

	var cost = document.querySelector( '[data-cost]' );
	if ( cost ) {
		var people = document.getElementById( 'people' );
		var now = {};
		var paint = function () {
			var n = parseInt( people.value, 10 );
			cost.querySelector( 'output' ).textContent = n.toLocaleString( 'en-IN' );
			cost.querySelectorAll( '.plan' ).forEach( function ( plan, i ) {
				var goal = n * parseFloat( plan.dataset.price );
				var out = plan.querySelector( '.plan__sum strong' );
				var start = now[ i ] || goal * .9;
				var t0 = performance.now();
				now[ i ] = goal;
				var step = function ( t ) {
					var k = calm ? 1 : Math.min( 1, ( t - t0 ) / 260 );
					if ( now[ i ] !== goal ) { return; }
					out.textContent = cost.dataset.currency + Math.round( start + ( goal - start ) * k ).toLocaleString( 'en-IN' );
					if ( k < 1 ) { requestAnimationFrame( step ); }
				};
				step( t0 );
				requestAnimationFrame( step );
			} );
		};
		people.addEventListener( 'input', paint );
		paint();
	}
}() );
