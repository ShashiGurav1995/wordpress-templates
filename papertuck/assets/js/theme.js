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

/* Papertuck: tickable checklists, folder tabs, and two small reveals. */
( function () {
	var memory = {};
	function load( id ) { try { return JSON.parse( localStorage.getItem( 'papertuck-' + id ) ) || []; } catch ( e ) { return memory[ id ] || []; } }
	function save( id, v ) { memory[ id ] = v; try { localStorage.setItem( 'papertuck-' + id, JSON.stringify( v ) ); } catch ( e ) { /* Private mode: ticks last for this page only. */ } }

	document.querySelectorAll( '[data-check]' ).forEach( function ( box ) {
		var id = box.dataset.check;
		var inputs = [].slice.call( box.querySelectorAll( 'input' ) );
		var had = load( id );
		inputs.forEach( function ( i ) { i.checked = had.indexOf( i.value ) > -1; } );
		function paint() {
			var on = inputs.filter( function ( i ) { return i.checked; } );
			var next = inputs.filter( function ( i ) { return ! i.checked; } )[ 0 ];
			box.querySelector( '.check__bar i' ).style.width = on.length / inputs.length * 100 + '%';
			box.querySelector( '.check__say' ).textContent = next ? box.dataset.left.replace( '%1$d', on.length ).replace( '%2$d', inputs.length ).replace( '%3$s', next.closest( 'label' ).querySelector( 'b' ).textContent.toLowerCase() ) : box.dataset.done;
			save( id, on.map( function ( i ) { return i.value; } ) );
		}
		box.addEventListener( 'change', paint );
		box.addEventListener( 'papertuck:clear', function () { inputs.forEach( function ( i ) { i.checked = false; } ); paint(); } );
		paint();
	} );
	document.querySelectorAll( '[data-clear]' ).forEach( function ( b ) {
		b.addEventListener( 'click', function () { document.querySelector( '[data-check="' + b.dataset.clear + '"]' ).dispatchEvent( new Event( 'papertuck:clear' ) ); } );
	} );

	document.querySelectorAll( '[data-folder]' ).forEach( function ( box ) {
		var tabs = [].slice.call( box.querySelectorAll( '[role=tab]' ) );
		function pick( tab, focus ) {
			tabs.forEach( function ( t ) {
				t.setAttribute( 'aria-selected', t === tab ? 'true' : 'false' );
				t.tabIndex = t === tab ? 0 : -1;
				document.getElementById( t.getAttribute( 'aria-controls' ) ).hidden = t !== tab;
			} );
			if ( focus ) { tab.focus(); }
		}
		tabs.forEach( function ( t, i ) {
			t.addEventListener( 'click', function () { pick( t ); } );
			t.addEventListener( 'keydown', function ( e ) {
				var step = { ArrowRight: 1, ArrowLeft: -1 }[ e.key ];
				if ( step ) { e.preventDefault(); pick( tabs[ ( i + step + tabs.length ) % tabs.length ], true ); }
			} );
		} );
	} );

	document.querySelectorAll( '[data-clock], [data-share]' ).forEach( function ( s ) {
		if ( ! ( 'IntersectionObserver' in window ) ) { s.classList.add( 'is-seen' ); return; }
		new IntersectionObserver( function ( l, w ) { if ( l[ 0 ].isIntersecting ) { s.classList.add( 'is-seen' ); w.disconnect(); } }, { threshold: .45 } ).observe( s );
	} );
}() );
