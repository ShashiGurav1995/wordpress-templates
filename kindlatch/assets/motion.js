/* Kindlatch: a street of front doors, and who is behind them. */
( function () {
	'use strict';
	var calm = matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var seen = new IntersectionObserver( function ( list ) { list.forEach( function ( e ) { if ( e.isIntersecting ) { e.target.classList.add( 'seen' ); seen.unobserve( e.target ); } } ); }, { threshold: .35 } );
	document.querySelectorAll( '.why-sec, .keys-sec' ).forEach( function ( s ) { seen.observe( s ); } );

	var street = document.querySelector( '[data-street]' );
	if ( ! street ) { return; }
	var match = document.querySelector( '.hero-copy a[href*="match"]' ), base = match ? match.href : '#';
	var homes = [
		{ t: 'Companionship', s: 'A walk, a shared lunch, a lift to the bank. Good company, once a week or every day.', wall: '#f4d8c5', roof: '#7b2e44', door: '#14696a', kind: 'gable', skin: '#8d5a3b', hair: '#d0ccc7', top: '#c4622d', cut: 'short' },
		{ t: 'Personal care', s: 'Help with washing, dressing and moving about, without losing any dignity.', wall: '#c9dcd8', roof: '#32172a', door: '#8f1f4b', kind: 'flat', skin: '#c58a60', hair: '#2b1d18', top: '#2b3766', cut: 'bun' },
		{ t: 'Dementia care', s: 'Calm routines, familiar songs and the same face each time.', wall: '#fbe6b4', roof: '#4a3b6b', door: '#b8531f', kind: 'step', skin: '#6f4430', hair: '#1f1713', top: '#14696a', cut: 'long' },
		{ t: 'Nursing', s: 'Wound care, injections and recovery after hospital, from registered nurses.', wall: '#e9c9d3', roof: '#23504f', door: '#2b3766', kind: 'gable', skin: '#d9a37c', hair: '#3a2a22', top: '#ffffff', cut: 'short' },
		{ t: 'Night care', s: 'Someone awake through the night, so the rest of the house can sleep.', wall: '#c8cbe6', roof: '#2a1f3d', door: '#8a6410', kind: 'flat', skin: '#a86f48', hair: '#1f1713', top: '#8f1f4b', cut: 'veil' }
	];
	var note = document.querySelector( '.pavement' );
	function roof( h ) {
		if ( h.kind === 'gable' ) { return '<path d="M4 122 120 24l116 98Z" fill="' + h.roof + '"/><circle cx="120" cy="88" r="13" class="win"/>'; }
		if ( h.kind === 'step' ) { return '<path d="M14 122V92h34V64h34V38h76v26h34v28h34v30Z" fill="' + h.wall + '"/><path d="M78 30h84v11H78zM44 58h40v9H44zM156 58h40v9h-40zM10 86h40v9H10zM190 86h40v9h-40z" fill="' + h.roof + '"/><rect x="106" y="62" width="28" height="36" rx="14" class="win"/>'; }
		return '<path d="M6 70h228v18H6z" fill="' + h.roof + '"/><path d="M14 88h212v36H14z" fill="' + h.wall + '"/><path d="M176 34h26v36h-26z" fill="' + h.roof + '"/>';
	}
	function person( h ) {
		var hair = { bun: '<circle cx="120" cy="296" r="9" fill="' + h.hair + '"/>', long: '<path d="M98 326c0-20 8-28 22-28s22 8 22 28v24H98Z" fill="' + h.hair + '"/>', veil: '<path d="M94 334c0-24 10-36 26-36s26 12 26 36c0 12 3 20 7 28H87c4-8 7-16 7-28Z" fill="#fdc04e"/>', short: '' }[ h.cut ];
		return '<g class="who">' + hair + '<path d="M84 420c0-38 12-52 36-52s36 14 36 52Z" fill="' + h.top + '"/><path d="M113 350h14v22h-14z" fill="' + h.skin + '"/><ellipse cx="120" cy="332" rx="17" ry="21" fill="' + h.skin + '"/>' + ( h.cut === 'veil' ? '<path d="M102 328c2-14 9-20 18-20s16 6 18 20c-5-7-10-9-18-9s-13 2-18 9Z" fill="#fdc04e"/>' : '<path d="M102 330c0-17 8-24 18-24s18 7 18 24c-3-10-8-13-18-13s-15 3-18 13Z" fill="' + h.hair + '"/>' ) + '<circle cx="113" cy="333" r="2" fill="#1c1715"/><circle cx="127" cy="333" r="2" fill="#1c1715"/><path d="M113 342c4 4 10 4 14 0" fill="none" stroke="#1c1715" stroke-width="2" stroke-linecap="round"/></g>';
	}
	homes.forEach( function ( h, i ) {
		var b = document.createElement( 'button' );
		b.type = 'button'; b.className = 'house'; b.setAttribute( 'aria-expanded', 'false' ); b.setAttribute( 'aria-label', h.t );
		var id = 'kd' + i, arch = 'M80 420v-92a40 40 0 0 1 80 0v92Z';
		b.innerHTML = '<svg viewBox="0 0 240 420" aria-hidden="true"><defs><clipPath id="' + id + '"><path d="' + arch + '"/></clipPath></defs><path d="M14 120h212v300H14z" fill="' + h.wall + '"/>' + roof( h ) +
			'<g><rect x="36" y="150" width="46" height="62" class="win"/><rect x="158" y="150" width="46" height="62" class="win"/><path d="M59 150v62M36 181h46M181 150v62M158 181h46" stroke="' + h.wall + '" stroke-width="4"/><path d="M30 212h58v7H30zM152 212h58v7h-58z" fill="' + h.roof + '"/></g>' +
			'<path d="M72 420v-92a48 48 0 0 1 96 0v92Z" fill="' + h.roof + '"/><g clip-path="url(#' + id + ')"><path d="' + arch + '" fill="#ffd98a"/>' + person( h ) + '</g>' +
			'<g class="leaf"><path d="' + arch + '" fill="' + h.door + '"/><path d="M92 330a28 28 0 0 1 56 0v14H92zM92 356h56v46H92z" fill="#000" opacity=".16"/><circle cx="149" cy="368" r="5" fill="#fdc04e"/></g>' +
			'<path d="M186 288h10v14h-10z" fill="#ffd98a"/><path d="M182 282h18v6h-18z" fill="' + h.roof + '"/></svg>';
		b.addEventListener( 'click', function () { open( i, true ); } );
		street.append( b );
	} );
	var doors = Array.prototype.slice.call( street.children ), touched = false;
	function open( i, byHand ) {
		if ( byHand ) { touched = true; }
		var was = doors[ i ].getAttribute( 'aria-expanded' ) === 'true';
		doors.forEach( function ( d, n ) { var on = n === i && ! was; d.setAttribute( 'aria-expanded', on ? 'true' : 'false' ); if ( on ) { d.classList.add( 'lit' ); } } );
		note.textContent = '';
		var p = document.createElement( 'p' );
		if ( was ) { p.textContent = 'Knock on a door to see who could be behind it.'; } else {
			var s = document.createElement( 'strong' ), t = document.createElement( 'span' ), a = document.createElement( 'a' );
			s.textContent = homes[ i ].t; t.textContent = homes[ i ].s; a.textContent = 'Get matched for this'; a.href = base;
			p.append( s, t, a );
		}
		note.append( p );
	}
	// Dusk: the windows come on one house at a time, then one door opens.
	[ 2, 0, 4, 1, 3 ].forEach( function ( n, k ) { setTimeout( function () { doors[ n ].classList.add( 'lit' ); }, calm ? 0 : 500 + k * 420 ); } );
	setTimeout( function () { if ( ! touched ) { open( innerWidth < 861 ? 0 : 2 ); } }, calm ? 0 : 2300 );
} )();
