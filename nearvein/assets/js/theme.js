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

/* Nearvein: group finder, next donation date, visit timeline. */
( function () {
	var order = [ 'O-', 'O+', 'A-', 'A+', 'B-', 'B+', 'AB-', 'AB+' ];
	function nice( g ) { return g.replace( '-', '−' ); }
	/* Red cells: every antigen the donor has must be present in the recipient. */
	function fits( donor, person ) {
		return donor.replace( /[+-]/, '' ).split( '' ).every( function ( a ) { return a === 'O' || person.indexOf( a ) > -1; } ) &&
			( donor.slice( -1 ) === '-' || person.slice( -1 ) === '+' );
	}
	document.querySelectorAll( '[data-match]' ).forEach( function ( box ) {
		var mode = 'give';
		var group = 'O+';
		var say = box.querySelector( '.match__say' );
		var draw = function () {
			var from = order.indexOf( group ) * 100 + 50;
			var hits = order.filter( function ( g ) { return mode === 'give' ? fits( group, g ) : fits( g, group ); } );
			box.querySelectorAll( '[data-g][aria-pressed]' ).forEach( function ( b ) { b.setAttribute( 'aria-pressed', b.dataset.g === group ? 'true' : 'false' ); } );
			box.querySelectorAll( '[data-mode]' ).forEach( function ( b ) { b.setAttribute( 'aria-pressed', b.dataset.mode === mode ? 'true' : 'false' ); } );
			order.forEach( function ( g, i ) {
				var to = i * 100 + 50;
				var d = mode === 'give' ? 'M' + from + ' 0 C' + from + ' 90 ' + to + ' 60 ' + to + ' 150' : 'M' + to + ' 150 C' + to + ' 60 ' + from + ' 90 ' + from + ' 0';
				var on = hits.indexOf( g ) > -1;
				var wall = box.querySelector( '.wall[data-i="' + i + '"]' );
				var flow = box.querySelector( '.flow[data-i="' + i + '"]' );
				wall.setAttribute( 'd', on ? d : '' );
				flow.classList.remove( 'is-on' );
				flow.setAttribute( 'd', d );
				var len = Math.hypot( ( to - from ) / 800 * box.offsetWidth, 140 ) * 1.12;
				flow.style.strokeDasharray = len;
				flow.style.setProperty( '--len', len );
				flow.style.opacity = on ? 1 : 0;
				var bag = box.querySelector( '.bag[data-g="' + g + '"]' );
				bag.classList.remove( 'is-on' );
				void flow.getBoundingClientRect();
				if ( on ) { flow.classList.add( 'is-on' ); bag.classList.add( 'is-on' ); }
			} );
			var names = hits.map( nice );
			var list = hits.length === 8 ? say.dataset.all : ( names.length > 1 ? names.slice( 0, -1 ).join( ', ' ) + ' and ' + names[ names.length - 1 ] : names[ 0 ] );
			say.textContent = say.dataset[ mode ].replace( '%1$s', nice( group ) ).replace( '%2$s', list );
		};
		box.addEventListener( 'click', function ( e ) {
			var b = e.target.closest( 'button' );
			if ( ! b ) { return; }
			if ( b.dataset.mode ) { mode = b.dataset.mode; }
			if ( b.dataset.g ) { group = b.dataset.g; }
			draw();
		} );
		var started = false;
		if ( 'IntersectionObserver' in window ) {
			new IntersectionObserver( function ( l, w ) { if ( l[ 0 ].isIntersecting && ! started ) { started = true; w.disconnect(); draw(); } }, { threshold: .3 } ).observe( box );
		} else { draw(); }
	} );

	document.querySelectorAll( '[data-date]' ).forEach( function ( form ) {
		var out = form.querySelector( '[data-out]' );
		var bar = form.querySelector( '.tube i' );
		var last = form.querySelector( 'input[type=date]' );
		var lang = document.documentElement.lang || 'en';
		form.addEventListener( 'submit', function ( e ) { e.preventDefault(); } );
		form.addEventListener( 'input', function () {
			if ( ! last.value ) { return; }
			var p = last.value.split( '-' );
			var from = new Date( p[ 0 ], p[ 1 ] - 1, p[ 2 ] );
			var gap = parseInt( form.dataset[ form.elements.sex.value ], 10 );
			var next = new Date( from.getFullYear(), from.getMonth(), from.getDate() + gap );
			var t = new Date();
			var today = new Date( t.getFullYear(), t.getMonth(), t.getDate() );
			var left = Math.round( ( next - today ) / 864e5 );
			var text = next.toLocaleDateString( lang, { day: 'numeric', month: 'long', year: 'numeric' } );
			bar.style.setProperty( '--f', Math.max( 0, Math.min( 1, 1 - left / gap ) ) );
			out.textContent = ( left > 0 ? out.dataset.wait : out.dataset.ready ).replace( '%1$s', text ).replace( '%2$d', left );
		} );
	} );

	var visit = document.querySelector( '[data-visit]' );
	if ( visit ) {
		if ( 'IntersectionObserver' in window ) {
			new IntersectionObserver( function ( l, w ) { if ( l[ 0 ].isIntersecting ) { visit.classList.add( 'is-seen' ); w.disconnect(); } }, { threshold: .4 } ).observe( visit );
		} else { visit.classList.add( 'is-seen' ); }
	}
}() );
