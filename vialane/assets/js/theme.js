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

/* Vialane: price basket, lane map and fasting planner. */
( function () {
	var calm = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	document.querySelectorAll( '[data-basket]' ).forEach( function ( box ) {
		var data = JSON.parse( box.dataset.basket );
		var list = box.querySelector( '.ranks' );
		var sum = box.querySelector( '.basket__sum' );
		var fast = box.querySelector( '.basket__fast' );
		var home = box.querySelector( '[data-home]' );
		var rows = {};
		function money( n ) { return box.dataset.currency + n.toLocaleString( 'en-IN' ); }
		Object.keys( data.labs ).forEach( function ( id ) {
			var lab = data.labs[ id ], li = document.createElement( 'li' );
			li.innerHTML = '<div class="ranks__lab"><a></a><small></small></div><span class="ranks__bar"><i></i></span><strong></strong><a class="btn btn--small">Book</a>';
			li.querySelector( '.ranks__lab a' ).textContent = lab.title;
			li.querySelector( '.ranks__lab a' ).href = lab.url;
			rows[ id ] = li;
		} );
		function paint() {
			var tests = [].slice.call( box.querySelectorAll( '.tick input:checked' ) ).map( function ( i ) { return i.value; } );
			var ranked = Object.keys( data.labs ).map( function ( id ) {
				var lab = data.labs[ id ], miss = [], total = 0;
				tests.forEach( function ( t ) { if ( lab.prices[ t ] === undefined ) { miss.push( data.tests[ t ].title ); } else { total += lab.prices[ t ]; } } );
				var away = home.checked && ! lab.home;
				if ( home.checked && lab.home ) { total += lab.fee; }
				return { id: id, lab: lab, total: total, miss: miss, away: away, ok: ! miss.length && ! away };
			} ).sort( function ( a, b ) { return b.ok - a.ok || a.total - b.total; } );
			var top = Math.max.apply( null, ranked.map( function ( r ) { return r.ok ? r.total : 0; } ) ) || 1;
			var before = {};
			Object.keys( rows ).forEach( function ( id ) { if ( rows[ id ].isConnected ) { before[ id ] = rows[ id ].getBoundingClientRect().top; } } );
			ranked.forEach( function ( r ) {
				var li = rows[ r.id ], book = li.querySelector( '.btn' );
				li.classList.toggle( 'is-short', ! r.ok );
				li.querySelector( 'small' ).textContent = r.lab.area + ( home.checked && r.lab.home ? ( r.lab.fee ? ', includes ' + money( r.lab.fee ) + ' home visit' : ', free home visit' ) : '' );
				li.querySelector( 'i' ).style.width = r.ok && tests.length ? r.total / top * 100 + '%' : '0';
				li.querySelector( 'strong' ).textContent = ! tests.length ? '' : ( r.ok ? money( r.total ) : ( r.away ? 'No home visits' : 'Missing ' + r.miss.length ) );
				book.style.visibility = r.ok && tests.length ? 'visible' : 'hidden';
				book.href = box.dataset.book + ( box.dataset.book.indexOf( '?' ) > -1 ? '&' : '?' ) + 'provider=' + r.id + '&for=' + tests.join( ',' );
				book.setAttribute( 'aria-label', 'Book at ' + r.lab.title );
				list.appendChild( li );
			} );
			if ( ! calm ) {
				Object.keys( before ).forEach( function ( id ) {
					var d = before[ id ] - rows[ id ].getBoundingClientRect().top;
					if ( d && rows[ id ].animate ) { rows[ id ].animate( [ { transform: 'translateY(' + d + 'px)' }, { transform: 'none' } ], { duration: 420, easing: 'cubic-bezier(.3,.8,.3,1)' } ); }
				} );
			}
			var good = ranked.filter( function ( r ) { return r.ok; } );
			if ( ! tests.length ) { sum.textContent = 'Tick at least one test.'; } else if ( ! good.length ) { sum.textContent = 'No single lab does all of these. Remove one, or split them between two labs.'; } else {
				var gap = good[ good.length - 1 ].total - good[ 0 ].total;
				sum.textContent = tests.length + ( tests.length === 1 ? ' test. ' : ' tests. ' ) + good[ 0 ].lab.title + ' has the lowest total' + ( gap ? ', ' + money( gap ) + ' less than the highest.' : '.' );
			}
			var need = tests.map( function ( t ) { return data.tests[ t ]; } ).filter( function ( t ) { return t.fast; } );
			fast.textContent = need.length ? 'Fasting needed for ' + need.map( function ( t ) { return t.title.toLowerCase(); } ).join( ' and ' ) + ': about ' + Math.max.apply( null, need.map( function ( t ) { return t.fast; } ) ) + ' hours. Book a morning slot.' : '';
		}
		box.addEventListener( 'change', paint );
		paint();
	} );

	var pins = document.querySelectorAll( '[data-pin]' );
	function pick( id ) {
		pins.forEach( function ( p ) { p.setAttribute( 'aria-pressed', p.dataset.pin === id ? 'true' : 'false' ); } );
		document.querySelectorAll( '[data-lab]' ).forEach( function ( c ) { c.hidden = c.dataset.lab !== id; } );
	}
	pins.forEach( function ( p ) { p.addEventListener( 'click', function () { pick( p.dataset.pin ); } ); } );
	if ( pins.length ) { pick( pins[ 0 ].dataset.pin ); }

	var plan = document.querySelector( '[data-fast]' );
	if ( plan ) {
		var slot = plan.querySelector( '#slot' ), hours = plan.querySelector( '#hours' ), say = plan.querySelector( '.fasting__say' ), svg = plan.querySelector( '.night' );
		/* The arc runs from noon (0) through midnight (12) to noon (24). */
		var spot = function ( h ) { var a = Math.PI - h / 24 * Math.PI; return [ 240 + 178 * Math.cos( a ), 240 - 178 * Math.sin( a ) ]; };
		var name = function ( m ) { m = ( m + 1440 ) % 1440; var h = Math.floor( m / 60 ); return ( h % 12 || 12 ) + ':' + ( '0' + m % 60 ).slice( -2 ) + ( h < 12 ? ' am' : ' pm' ); };
		var paintNight = function () {
			if ( ! slot.value ) { return; }
			var p = slot.value.split( ':' ), end = p[ 0 ] * 60 + parseInt( p[ 1 ], 10 ), start = end - hours.value * 60;
			var b = Math.min( 24, ( end + 720 ) / 60 ), a = Math.max( 0, ( start + 720 ) / 60 );
			if ( end > 720 ) { b = 24; }
			[ [ 'a', a, start, -1 ], [ 'b', b, end, 1 ] ].forEach( function ( d ) {
				var at = spot( d[ 1 ] ), c = svg.querySelector( '.night__' + d[ 0 ] ), t = svg.querySelector( '.night__t' + d[ 0 ] );
				c.setAttribute( 'cx', at[ 0 ] ); c.setAttribute( 'cy', at[ 1 ] );
				c.style.cx = at[ 0 ] + 'px'; c.style.cy = at[ 1 ] + 'px';
				t.setAttribute( 'x', at[ 0 ] + d[ 3 ] * 22 ); t.setAttribute( 'y', at[ 1 ] - 12 );
				t.setAttribute( 'text-anchor', d[ 3 ] < 0 ? 'end' : 'start' );
				t.textContent = name( d[ 2 ] );
			} );
			var on = svg.querySelector( '.night__on' );
			on.style.strokeDasharray = Math.max( .01, b - a ) + ' 99';
			on.style.strokeDashoffset = -a;
			say.textContent = ( start < 0 ? say.dataset.say : say.dataset.same ).replace( '%s', name( start ) );
		};
		plan.addEventListener( 'input', paintNight );
		paintNight();
	}
}() );
