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

/* Limbary: a small two-dimensional rig that draws every exercise, the body map, and the plan. */
( function () {
	var calm = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var NS = 'http://www.w3.org/2000/svg';
	var L = { thigh: 44, shin: 44, trunk: 52, head: 21, arm: 28, fore: 27, foot: 15 };
	var RAD = Math.PI / 180;

	/* h hip, t trunk angle, a/b near and far ankle, f/g foot angles, u upper arm and forearm angles, w hand target. */
	var stand = { h: [ 110, 87 ], t: -90, a: [ 110, 174 ], b: [ 114, 174 ], f: 22, g: 22 };
	function pose( o ) { return Object.assign( {}, stand, o ); }
	var chair = 'M60 84V178M60 134h48v44';
	var counter = 'M146 84h44M156 84v94';
	var MOVES = {
		'sit-to-stand': { joint: 'knee', prop: chair, k: [ pose( { h: [ 88, 126 ], t: -94, a: [ 132, 174 ], b: [ 128, 174 ], u: [ 62, 8 ] } ), pose( { h: [ 97, 121 ], t: -52, a: [ 132, 174 ], b: [ 128, 174 ], u: [ 30, -4 ] } ), pose( { h: [ 129, 88 ], t: -89, a: [ 132, 174 ], b: [ 128, 174 ], u: [ 92, 78 ] } ) ] },
		'knee-extension': { joint: 'knee', prop: chair, band: 'leg', k: [ pose( { h: [ 88, 126 ], t: -94, a: [ 132, 172 ], b: [ 126, 174 ], u: [ 98, 64 ] } ), pose( { h: [ 88, 126 ], t: -96, a: [ 174, 118 ], b: [ 126, 174 ], f: -72, u: [ 98, 64 ] } ) ] },
		'mini-squat': { joint: 'knee', prop: counter, k: [ pose( { w: [ 150, 80 ] } ), pose( { h: [ 92, 109 ], t: -64, w: [ 150, 80 ] } ) ] },
		'calf-raise': { joint: 'ankle', prop: 'M172 20V178', k: [ pose( { w: [ 166, 44 ] } ), pose( { h: [ 117, 79 ], a: [ 117, 166 ], b: [ 121, 166 ], f: 62, g: 62, w: [ 166, 42 ] } ) ] },
		'march': { joint: 'hip', prop: counter, k: [ pose( { w: [ 150, 80 ] } ), pose( { a: [ 148, 132 ], f: 18, w: [ 150, 80 ] } ) ] },
		'heel-slide': { joint: 'knee', prop: 'M30 180h200', k: [ pose( { h: [ 120, 168 ], t: 180, a: [ 206, 171 ], b: [ 206, 172 ], f: -80, g: -80, u: [ 6, 2 ] } ), pose( { h: [ 120, 168 ], t: 180, a: [ 160, 172 ], b: [ 206, 172 ], f: -30, g: -80, u: [ 6, 2 ] } ) ] },
		'leg-raise': { joint: 'hip', prop: 'M30 180h200', k: [ pose( { h: [ 120, 168 ], t: 180, a: [ 206, 171 ], b: [ 166, 174 ], f: -80, g: 15, u: [ 6, 2 ] } ), pose( { h: [ 120, 168 ], t: 180, a: [ 187, 113 ], b: [ 166, 174 ], f: -125, g: 15, u: [ 6, 2 ] } ) ] },
		'bridge': { joint: 'hip', prop: 'M30 180h200', k: [ pose( { h: [ 114, 168 ], t: 180, a: [ 154, 174 ], b: [ 158, 174 ], f: 15, g: 15, u: [ 8, 2 ] } ), pose( { h: [ 108, 143 ], t: 152, a: [ 154, 174 ], b: [ 158, 174 ], f: 15, g: 15, u: [ 8, 2 ] } ) ] },
		'arm-raise': { joint: 'shoulder', k: [ pose( { u: [ 84, 82 ] } ), pose( { u: [ -72, -76 ] } ) ] },
		'elbow-curl': { joint: 'elbow', band: 'hand', k: [ pose( { u: [ 88, 74 ] } ), pose( { u: [ 86, -56 ] } ) ] },
		'wall-press': { joint: 'elbow', prop: 'M166 12V178', k: [ pose( { h: [ 96, 89 ], t: -78, a: [ 78, 174 ], b: [ 82, 174 ], w: [ 160, 46 ] } ), pose( { h: [ 110, 93 ], t: -68, a: [ 78, 174 ], b: [ 82, 174 ], w: [ 160, 46 ] } ) ] },
		'hip-extension': { joint: 'hip', prop: counter, band: 'feet', k: [ pose( { w: [ 150, 80 ] } ), pose( { a: [ 74, 164 ], f: 48, t: -88, w: [ 150, 80 ] } ) ] }
	};

	function to( p, deg, len ) { return [ p[ 0 ] + Math.cos( deg * RAD ) * len, p[ 1 ] + Math.sin( deg * RAD ) * len ]; }
	function mix( a, b, t ) {
		if ( Array.isArray( a ) ) { return a.map( function ( v, i ) { return mix( v, b[ i ], t ); } ); }
		return a + ( b - a ) * t;
	}
	function blend( a, b, t ) {
		var o = {};
		Object.keys( a ).forEach( function ( k ) { o[ k ] = b[ k ] === undefined ? a[ k ] : mix( a[ k ], b[ k ], t ); } );
		return o;
	}
	/* Middle joint of a two-part limb. side 1 bends knees forward, -1 bends elbows down and back. */
	function bend( p, q, l1, l2, side ) {
		var dx = q[ 0 ] - p[ 0 ], dy = q[ 1 ] - p[ 1 ];
		var d = Math.min( Math.hypot( dx, dy ) || 1, l1 + l2 - .01 );
		var a = ( l1 * l1 - l2 * l2 + d * d ) / ( 2 * d );
		var h = Math.sqrt( Math.max( 0, l1 * l1 - a * a ) );
		var n = Math.hypot( dx, dy ) || 1;
		dx /= n; dy /= n;
		return [ p[ 0 ] + dx * a + dy * h * side, p[ 1 ] + dy * a - dx * h * side ];
	}
	function line( ps ) { return 'M' + ps.map( function ( p ) { return p[ 0 ].toFixed( 1 ) + ' ' + p[ 1 ].toFixed( 1 ); } ).join( 'L' ); }
	function dir( p, q ) { return Math.atan2( q[ 1 ] - p[ 1 ], q[ 0 ] - p[ 0 ] ) / RAD; }

	function build( svg ) {
		svg.innerHTML = '';
		var parts = {};
		[ [ 'path', 'prop' ], [ 'path', 'floor' ], [ 'path', 'far', 'legB' ], [ 'path', 'near trunk', 'trunk' ], [ 'circle', 'head' ], [ 'path', 'near', 'legA' ], [ 'path', 'band' ], [ 'path', 'near arm', 'arm' ], [ 'path', 'ray' ], [ 'path', 'arc' ], [ 'circle', 'pivot' ], [ 'text', 'deg' ] ].forEach( function ( d ) {
			var e = document.createElementNS( NS, d[ 0 ] );
			e.setAttribute( 'class', d[ 1 ] );
			svg.appendChild( e );
			parts[ d[ 2 ] || d[ 1 ] ] = e;
		} );
		parts.head.setAttribute( 'r', 11 );
		parts.pivot.setAttribute( 'r', 4 );
		parts.floor.setAttribute( 'd', 'M16 181h212' );
		return parts;
	}

	function draw( svg, P, m, s ) {
		var knee = bend( s.h, s.a, L.thigh, L.shin, 1 ), knee2 = bend( s.h, s.b, L.thigh, L.shin, 1 );
		var sh = to( s.h, s.t, L.trunk ), neck = to( sh, s.t, L.head );
		var elbow, hand;
		if ( s.w ) { hand = s.w; elbow = bend( sh, s.w, L.arm, L.fore, -1 ); } else { elbow = to( sh, s.u[ 0 ], L.arm ); hand = to( elbow, s.u[ 1 ], L.fore ); }
		var toe = to( s.a, s.f, L.foot ), toe2 = to( s.b, s.g, L.foot );
		P.prop.setAttribute( 'd', m.prop || '' );
		P.legB.setAttribute( 'd', line( [ s.h, knee2, s.b, toe2 ] ) );
		P.legA.setAttribute( 'd', line( [ s.h, knee, s.a, toe ] ) );
		P.trunk.setAttribute( 'd', line( [ s.h, sh ] ) );
		P.arm.setAttribute( 'd', line( [ sh, elbow, hand ] ) );
		P.head.setAttribute( 'cx', neck[ 0 ] );
		P.head.setAttribute( 'cy', neck[ 1 ] );
		var on = svg.dataset.band && svg.dataset.band !== 'no';
		var b = on && { leg: [ [ 106, 172 ], s.a ], hand: [ hand, [ 116, 178 ] ], feet: [ s.b, s.a ] }[ m.band ];
		P.band.setAttribute( 'd', b ? line( b ) : '' );
		var j = { knee: [ knee, s.h, s.a ], hip: [ s.h, sh, knee ], shoulder: [ sh, s.h, elbow ], elbow: [ elbow, sh, hand ], ankle: [ s.a, knee, toe ] }[ m.joint ];
		var a1 = dir( j[ 0 ], j[ 1 ] ), a2 = dir( j[ 0 ], j[ 2 ] );
		var gap = ( ( a2 - a1 ) % 360 + 540 ) % 360 - 180;
		var r = m.joint === 'ankle' ? 17 : 24;
		var p1 = to( j[ 0 ], a1, r ), p2 = to( j[ 0 ], a2, r );
		P.arc.setAttribute( 'd', 'M' + j[ 0 ] + 'L' + p1 + 'A' + r + ' ' + r + ' 0 0 ' + ( gap > 0 ? 1 : 0 ) + ' ' + p2 + 'Z' );
		P.ray.setAttribute( 'd', line( [ to( j[ 0 ], a1, r + 10 ), j[ 0 ], to( j[ 0 ], a2, r + 10 ) ] ) );
		P.pivot.setAttribute( 'cx', j[ 0 ][ 0 ] );
		P.pivot.setAttribute( 'cy', j[ 0 ][ 1 ] );
		var inner = Math.abs( gap );
		var show = m.joint === 'shoulder' || m.joint === 'ankle' ? inner : 180 - inner;
		var at = to( j[ 0 ], a1 + gap / 2, r + 13 );
		P.deg.setAttribute( 'x', at[ 0 ] );
		P.deg.setAttribute( 'y', at[ 1 ] + 4 );
		P.deg.setAttribute( 'text-anchor', 'middle' );
		P.deg.textContent = Math.round( show ) + '°';
	}

	function ease( t ) { return t < .5 ? 4 * t * t * t : 1 - Math.pow( -2 * t + 2, 3 ) / 2; }
	/* Position in the loop: out, pause, back, pause. */
	function phase( ms ) {
		var t = ms % 4600;
		if ( t < 1500 ) { return ease( t / 1500 ); }
		if ( t < 2400 ) { return 1; }
		if ( t < 4000 ) { return 1 - ease( ( t - 2400 ) / 1600 ); }
		return 0;
	}
	function state( m, x ) {
		var n = m.k.length - 1, i = Math.min( n - 1, Math.floor( x * n ) );
		return blend( m.k[ i ], m.k[ i + 1 ], x * n - i );
	}

	var live = new Map();
	var stopped = false;
	var watch = 'IntersectionObserver' in window ? new IntersectionObserver( function ( list ) {
		list.forEach( function ( e ) { var f = live.get( e.target ); if ( f ) { f.on = e.isIntersecting; } } );
	}, { rootMargin: '80px' } ) : null;
	function start( svg ) {
		var m = MOVES[ svg.dataset.motion ] || MOVES[ 'mini-squat' ];
		var f = { m: m, parts: build( svg ), t0: performance.now(), on: ! watch };
		live.set( svg, f );
		draw( svg, f.parts, m, state( m, calm ? 1 : 0 ) );
		if ( watch ) { watch.observe( svg ); }
	}
	function tick( now ) {
		if ( ! stopped ) { live.forEach( function ( f, svg ) { if ( f.on && svg.isConnected ) { draw( svg, f.parts, f.m, state( f.m, phase( now - f.t0 ) ) ); } } ); }
		requestAnimationFrame( tick );
	}
	document.querySelectorAll( '.fig' ).forEach( start );
	if ( ! calm ) { requestAnimationFrame( tick ); }

	document.querySelectorAll( '.pause' ).forEach( function ( b ) {
		if ( calm ) { b.hidden = true; }
		b.addEventListener( 'click', function () { stopped = ! stopped; b.setAttribute( 'aria-pressed', stopped ? 'true' : 'false' ); } );
	} );
	document.querySelectorAll( '[data-show]' ).forEach( function ( b ) {
		b.addEventListener( 'click', function () {
			var svg = document.querySelector( '.hero .fig' );
			document.querySelectorAll( '[data-show]' ).forEach( function ( x ) { x.setAttribute( 'aria-pressed', x === b ? 'true' : 'false' ); } );
			svg.dataset.motion = b.dataset.show;
			svg.dataset.band = { 'knee-extension': 'yellow', 'elbow-curl': 'green' }[ b.dataset.show ] || '';
			svg.setAttribute( 'aria-label', b.textContent );
			start( svg );
		} );
	} );

	/* Body map */
	var joints = document.querySelectorAll( '[data-joint]' );
	function pull( slug ) {
		joints.forEach( function ( j ) { j.setAttribute( 'aria-pressed', j.dataset.joint === slug ? 'true' : 'false' ); } );
		document.querySelectorAll( '.shelf .ex' ).forEach( function ( x ) { x.hidden = x.dataset.topic !== slug; } );
	}
	joints.forEach( function ( j ) { j.addEventListener( 'click', function () { pull( j.dataset.joint ); } ); } );
	if ( joints.length ) { pull( 'knee' ); }

	/* Plan kept in this browser */
	var KEY = 'limbary-plan';
	function read() { try { return ( JSON.parse( localStorage.getItem( KEY ) ) || [] ).filter( Number.isInteger ); } catch ( e ) { return []; } }
	function write( ids ) { try { localStorage.setItem( KEY, JSON.stringify( ids ) ); } catch ( e ) { /* Private mode: the plan lasts for this page only. */ } mark( ids ); }
	var tab = document.querySelector( '.plan-tab' );
	function mark( ids ) {
		document.querySelectorAll( '[data-add]' ).forEach( function ( b ) { b.setAttribute( 'aria-pressed', ids.indexOf( parseInt( b.dataset.add, 10 ) ) > -1 ? 'true' : 'false' ); } );
		if ( tab ) {
			tab.hidden = ! ids.length || !! document.getElementById( 'planner' );
			tab.querySelector( '[data-count]' ).textContent = ids.length;
		}
	}
	document.addEventListener( 'click', function ( e ) {
		var b = e.target.closest( '[data-add]' );
		if ( ! b ) { return; }
		var id = parseInt( b.dataset.add, 10 ), ids = read(), i = ids.indexOf( id );
		if ( i > -1 ) { ids.splice( i, 1 ); } else { ids.push( id ); }
		write( ids );
		if ( tab ) { tab.classList.remove( 'is-bump' ); void tab.offsetWidth; tab.classList.add( 'is-bump' ); }
	} );
	mark( read() );

	var page = document.getElementById( 'planner' );
	if ( ! page ) { return; }
	var ALL = JSON.parse( page.dataset.all || '{}' );
	var link = new URLSearchParams( location.search ).get( 'ids' );
	var ids = link ? link.split( ',' ).map( Number ) : read();
	if ( ! ids.length ) { ids = JSON.parse( page.dataset.saved || '[]' ); }
	ids = ids.filter( function ( id ) { return ALL[ id ]; } );
	var list = page.querySelector( '.planlist' ), status = page.querySelector( '.cpk-status' );
	var name = page.querySelector( '.coach__name' ), say = page.querySelector( '.coach__say' ), clock = page.querySelector( '.coach__time' ), go = page.querySelector( '[data-do=go]' ), holder = page.querySelector( '.coach__fig' );
	var steps = [], at = -1, left = 0, timer = null;

	function figure( x ) {
		var svg = document.createElementNS( NS, 'svg' );
		svg.setAttribute( 'class', 'fig' );
		svg.setAttribute( 'viewBox', '0 0 240 200' );
		svg.setAttribute( 'aria-hidden', 'true' );
		svg.dataset.motion = x.motion;
		svg.dataset.band = x.band;
		return svg;
	}
	function show( id ) {
		holder.innerHTML = '';
		var svg = figure( ALL[ id ] );
		holder.appendChild( svg );
		start( svg );
		name.textContent = ALL[ id ].title;
		list.querySelectorAll( 'li' ).forEach( function ( li, i ) { li.classList.toggle( 'is-now', at > -1 && ids[ i ] === id ); } );
	}
	function time( s ) { clock.textContent = Math.floor( s / 60 ) + ':' + ( '0' + s % 60 ).slice( -2 ); }
	function plan() {
		steps = [];
		ids.forEach( function ( id ) {
			var x = ALL[ id ];
			for ( var s = 1; s <= x.sets; s++ ) {
				steps.push( { id: id, say: 'Set ' + s + ' of ' + x.sets + ', ' + x.reps + ' times', sec: Math.max( 20, x.reps * ( 3 + x.hold ) ) } );
				steps.push( { id: id, say: 'Rest', sec: 30 } );
			}
		} );
		steps.pop();
	}
	function total() { return steps.reduce( function ( n, s ) { return n + s.sec; }, 0 ); }
	function idle() {
		clearInterval( timer ); timer = null; at = -1;
		plan();
		show( ids[ 0 ] );
		say.textContent = 'About ' + Math.max( 1, Math.round( total() / 60 ) ) + ' minutes with rests. The timer paces each set.';
		time( total() );
		go.textContent = 'Start session';
	}
	function next() {
		at++;
		if ( at >= steps.length ) { idle(); name.textContent = 'Done for today'; say.textContent = 'Note how it felt. Tell your physiotherapist if anything hurt.'; time( 0 ); return; }
		left = steps[ at ].sec;
		show( steps[ at ].id );
		say.textContent = steps[ at ].say;
		time( left );
	}
	function run() { clearInterval( timer ); timer = setInterval( function () { left--; if ( left < 0 ) { next(); } else { time( left ); } }, 1000 ); go.textContent = 'Pause'; }
	function paint() {
		page.querySelector( '.planner__empty' ).hidden = !! ids.length;
		page.querySelector( '.planner' ).hidden = ! ids.length;
		list.innerHTML = '';
		ids.forEach( function ( id, i ) {
			var x = ALL[ id ], li = document.createElement( 'li' ), svg = figure( x ), text = document.createElement( 'div' ), tools = document.createElement( 'div' );
			var h = document.createElement( 'h3' ), a = document.createElement( 'a' ), p = document.createElement( 'p' );
			a.href = x.url; a.textContent = x.title; h.appendChild( a );
			p.textContent = x.dose + '. ' + x.needs;
			text.appendChild( h ); text.appendChild( p );
			tools.className = 'tools no-print';
			[ [ '↑', 'Move up', i > 0, function () { ids.splice( i - 1, 0, ids.splice( i, 1 )[ 0 ] ); } ], [ '↓', 'Move down', i < ids.length - 1, function () { ids.splice( i + 1, 0, ids.splice( i, 1 )[ 0 ] ); } ], [ '×', 'Remove', true, function () { ids.splice( i, 1 ); } ] ].forEach( function ( d ) {
				var b = document.createElement( 'button' );
				b.type = 'button'; b.textContent = d[ 0 ]; b.setAttribute( 'aria-label', d[ 1 ] + ': ' + x.title ); b.disabled = ! d[ 2 ];
				b.addEventListener( 'click', function () { d[ 3 ](); write( ids ); paint(); } );
				tools.appendChild( b );
			} );
			li.appendChild( svg ); li.appendChild( text ); li.appendChild( tools );
			list.appendChild( li );
			start( svg );
		} );
		var check = page.querySelector( '[data-check]' );
		check.search = '?for=' + ids.join( ',' );
		if ( ids.length ) { idle(); }
	}
	page.addEventListener( 'click', function ( e ) {
		var b = e.target.closest( '[data-do]' );
		if ( ! b ) { return; }
		var d = b.dataset.do;
		if ( d === 'go' ) { if ( timer ) { clearInterval( timer ); timer = null; go.textContent = 'Continue'; } else { if ( at < 0 ) { next(); } run(); } }
		if ( d === 'skip' && at > -1 ) { next(); }
		if ( d === 'print' ) { window.print(); }
		if ( d === 'share' ) {
			var url = location.origin + location.pathname + '?ids=' + ids.join( ',' );
			var done = function () { status.textContent = 'Link copied. Anyone with it can see these exercises.'; };
			if ( navigator.clipboard ) { navigator.clipboard.writeText( url ).then( done, function () { window.prompt( 'Copy this link', url ); } ); } else { window.prompt( 'Copy this link', url ); }
		}
		if ( d === 'save' ) { window.CPKCall( 'plan', { ids: ids.join( ',' ) } ).then( function ( r ) { status.textContent = r.message; }, function ( r ) { status.textContent = r.message; } ); }
	} );
	if ( ! link && ids.length ) { write( ids ); }
	paint();
}() );
