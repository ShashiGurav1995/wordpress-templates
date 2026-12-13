/* Spotwren theme behavior: header, menu, filters, calculators, map sync, book bar. */
( function () {
	'use strict';
	var cfg = window.SpotwrenTheme || { hostPct: 15, currency: '$' };
	var $ = function ( s, c ) { return ( c || document ).querySelector( s ); };
	var $$ = function ( s, c ) { return Array.prototype.slice.call( ( c || document ).querySelectorAll( s ) ); };
	var money = function ( n ) { return cfg.currency + Math.round( n ).toLocaleString( 'en-US' ); };

	// Tapping a label or its icon should also open the neighborhood or duration menu.
	$$( '.finder select' ).forEach( select => {
		select.closest( 'label' ).addEventListener( 'click', event => {
			if ( event.target === select || ! select.showPicker ) { return; }
			select.focus();
			try { select.showPicker(); event.preventDefault(); } catch { /* Native label behavior remains available. */ }
		} );
	} );

	// Keep the native date picker and give the selected day a readable label.
	const date = $( '.finder-date input' );
	if ( date && date.showPicker && date.valueAsDate ) {
		const label = document.createElement( 'strong' );
		label.setAttribute( 'aria-hidden', 'true' );
		date.after( label );
		const formatDay = () => {
			label.textContent = date.valueAsDate ? date.valueAsDate.toLocaleDateString( 'en-US', {
				month: 'short', day: 'numeric', year: 'numeric', timeZone: 'UTC'
			} ) : 'Choose date';
		};
		formatDay();
		date.addEventListener( 'input', formatDay );
		window.addEventListener( 'pageshow', formatDay );
		date.addEventListener( 'click', () => {
			try { date.showPicker(); } catch { label.remove(); }
		} );
	}

	// The same rail supports touch, keyboard focus and the two arrow controls.
	const rail = $( '.rail' );
	if ( rail ) {
		const controls = $$( '[data-slide]' );
		const update = () => {
			const max = rail.scrollWidth - rail.clientWidth;
			controls.forEach( button => {
				button.hidden = max <= 1;
				button.disabled = button.dataset.slide === '-1' ? rail.scrollLeft <= 1 : rail.scrollLeft >= max - 1;
			} );
		};
		controls.forEach( button => button.addEventListener( 'click', () => {
			if ( rail.children.length < 2 ) { return; }
			const step = rail.children[1].offsetLeft - rail.children[0].offsetLeft;
			rail.scrollBy( { left: step * Number( button.dataset.slide ), behavior: matchMedia( '(prefers-reduced-motion: reduce)' ).matches ? 'instant' : 'smooth' } );
		} ) );
		rail.addEventListener( 'scroll', update, { passive: true } );
		window.addEventListener( 'resize', update );
		window.addEventListener( 'pageshow', update );
		update();
	}

	// Header shadow on scroll.
	var header = $( '[data-header]' );
	if ( header ) {
		var onScroll = function () { header.classList.toggle( 'is-scrolled', window.scrollY > 8 ); };
		onScroll();
		window.addEventListener( 'scroll', onScroll, { passive: true } );
	}

	// Mobile menu.
	var toggle = $( '[data-menu]' );
	var nav = $( '#primary-nav' );
	if ( toggle && nav ) {
		var setMenu = function ( open ) {
			nav.classList.toggle( 'is-open', open );
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			document.body.classList.toggle( 'menu-open', open );
		};
		toggle.addEventListener( 'click', function () { setMenu( ! nav.classList.contains( 'is-open' ) ); } );
		document.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key && nav.classList.contains( 'is-open' ) ) { setMenu( false ); toggle.focus(); }
		} );
		nav.addEventListener( 'click', function ( e ) { if ( e.target.closest( 'a' ) ) { setMenu( false ); } } );
	}

	// Filters: "More" toggle, sort select, instant submit on the mode switch.
	var filters = $( '[data-filters]' );
	if ( filters ) {
		var more = $( '[data-more]', filters );
		if ( more ) {
			more.addEventListener( 'click', function () {
				var open = ! filters.classList.contains( 'is-more' );
				filters.classList.toggle( 'is-more', open );
				more.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			} );
		}
		$$( 'input[name="mode"]', filters ).forEach( function ( r ) {
			r.addEventListener( 'change', function () { filters.requestSubmit ? filters.requestSubmit() : filters.submit(); } );
		} );
		// Drop empty fields so shared URLs stay short.
		filters.addEventListener( 'submit', function () {
			$$( 'input, select', filters ).forEach( function ( el ) {
				if ( ( 'radio' !== el.type && 'checkbox' !== el.type && '' === el.value ) || ( 'radio' === el.type && el.checked && '' === el.value ) ) {
					el.disabled = true;
				}
			} );
		} );
		window.addEventListener( 'pageshow', function () { $$( ':disabled', filters ).forEach( function ( el ) { el.disabled = false; } ); } );
	}
	var sort = $( '[data-sort]' );
	if ( sort ) {
		sort.addEventListener( 'change', function () {
			var hidden = filters && $( 'input[name="sort"]', filters );
			if ( hidden ) {
				hidden.value = sort.value;
				filters.requestSubmit ? filters.requestSubmit() : filters.submit();
			} else {
				var url = new URL( window.location.href );
				url.searchParams.set( 'sort', sort.value );
				url.searchParams.delete( 'paged' );
				window.location.href = url.toString();
			}
		} );
	}

	// Host earnings calculators.
	$$( '[data-calc]' ).forEach( function ( calc ) {
		var get = function ( k ) { var el = $( '[data-in="' + k + '"]', calc ); return el ? parseFloat( el.value ) || 0 : 1; };
		var set = function ( k, v ) { var el = $( '[data-out="' + k + '"]', calc ); if ( el ) { el.textContent = v; } };
		var shown = 0;
		var raf = 0;
		var update = function () {
			var days = get( 'days' ), rate = get( 'rate' ), bays = get( 'bays' );
			var earn = days * rate * bays * ( 1 - ( parseFloat( cfg.hostPct ) || 0 ) / 100 );
			set( 'days', days );
			set( 'rate', money( rate ) );
			set( 'bays', bays );
			var out = $( '[data-out="earn"]', calc );
			if ( ! out ) { return; }
			cancelAnimationFrame( raf );
			var from = shown, t0 = performance.now();
			var reduce = ! document.documentElement.classList.contains( 'motion' );
			var step = function ( t ) {
				var p = reduce ? 1 : Math.min( 1, ( t - t0 ) / 380 );
				shown = from + ( earn - from ) * ( 1 - Math.pow( 1 - p, 3 ) );
				out.textContent = money( shown );
				if ( p < 1 ) { raf = requestAnimationFrame( step ); }
			};
			raf = requestAnimationFrame( step );
		};
		$$( '[data-in]', calc ).forEach( function ( el ) { el.addEventListener( 'input', update ); } );
		update();
	} );

	// Map pins and result cards highlight each other.
	var hot = function ( id, on, front ) {
		$$( '[data-pin="' + id + '"]' ).forEach( function ( p ) {
			if ( ! p.classList.contains( 'pin--here' ) ) { p.classList.toggle( 'is-hot', on ); }
			if ( on && front && p.parentNode ) { p.parentNode.appendChild( p ); } // Bring to front.
		} );
		$$( '[data-pin-id="' + id + '"]' ).forEach( function ( c ) { c.classList.toggle( 'is-hot', on ); } );
	};
	$$( '[data-pin-id]' ).forEach( function ( card ) {
		var id = card.getAttribute( 'data-pin-id' );
		card.addEventListener( 'mouseenter', function () { hot( id, true, true ); } );
		card.addEventListener( 'mouseleave', function () { hot( id, false ); } );
		card.addEventListener( 'focusin', function () { hot( id, true, true ); } );
		card.addEventListener( 'focusout', function () { hot( id, false ); } );
	} );
	$$( '[data-pin]' ).forEach( function ( pin ) {
		var id = pin.getAttribute( 'data-pin' );
		pin.addEventListener( 'mouseenter', function () { hot( id, true ); } );
		pin.addEventListener( 'mouseleave', function () { hot( id, false ); } );
	} );

	// Neighborhood list and map areas highlight each other.
	$$( '[data-area-link]' ).forEach( function ( link ) {
		var slug = link.getAttribute( 'data-area-link' );
		var areas = $$( '.map [data-area="' + slug + '"]' );
		var on = function ( v ) { areas.forEach( function ( a ) { a.classList.toggle( 'is-hot', v ); } ); link.classList.toggle( 'is-hot', v ); };
		link.addEventListener( 'mouseenter', function () { on( true ); } );
		link.addEventListener( 'mouseleave', function () { on( false ); } );
		link.addEventListener( 'focus', function () { on( true ); } );
		link.addEventListener( 'blur', function () { on( false ); } );
		areas.forEach( function ( a ) {
			a.addEventListener( 'mouseenter', function () { on( true ); } );
			a.addEventListener( 'mouseleave', function () { on( false ); } );
		} );
	} );

	// Mobile book bar shows while the booking panel is off screen.
	var bar = $( '[data-book-bar]' );
	var panel = $( '#book' );
	if ( bar && panel && 'IntersectionObserver' in window ) {
		var seen = false;
		new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( e ) {
				seen = e.isIntersecting;
				bar.classList.toggle( 'is-on', ! seen && window.scrollY > 200 );
			} );
		} ).observe( panel );
		window.addEventListener( 'scroll', function () { bar.classList.toggle( 'is-on', ! seen && window.scrollY > 200 ); }, { passive: true } );
	}

	// Smooth anchor jumps that respect the sticky header.
	document.addEventListener( 'click', function ( e ) {
		var a = e.target.closest( 'a[href^="#"]' );
		if ( ! a || a.getAttribute( 'href' ).length < 2 ) { return; }
		var target = document.getElementById( a.getAttribute( 'href' ).slice( 1 ) );
		if ( ! target ) { return; }
		e.preventDefault();
		var y = target.getBoundingClientRect().top + window.scrollY - ( header ? header.offsetHeight + 12 : 12 );
		window.scrollTo( { top: y, behavior: document.documentElement.classList.contains( 'motion' ) ? 'smooth' : 'auto' } );
		if ( history.replaceState ) { history.replaceState( null, '', a.getAttribute( 'href' ) ); }
	} );
} )();
