/* Lampdown: lamp, evening planner, stages, breathing guide, clock and sleep diary. */
( () => {
	const $ = ( s, r = document ) => r.querySelector( s ), $$ = ( s, r = document ) => [ ...r.querySelectorAll( s ) ];
	const calm = matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	const hm = ( m ) => { m = ( ( Math.round( m ) % 1440 ) + 1440 ) % 1440; return String( Math.floor( m / 60 ) ).padStart( 2, '0' ) + ':' + String( m % 60 ).padStart( 2, '0' ); };
	const say = ( m ) => { const d = new Date( 2000, 0, 1 ); d.setMinutes( m ); return d.toLocaleTimeString( [], { hour: 'numeric', minute: '2-digit' } ); };
	const mins = ( t ) => { const [ h, m ] = t.split( ':' ).map( Number ); return h * 60 + m; };
	const dur = ( m ) => Math.floor( m / 60 ) + ' h ' + String( Math.round( m % 60 ) ).padStart( 2, '0' ) + ' min';

	/* Lamp */
	$$( '.lampy' ).forEach( ( root ) => {
		const b = $( '.lampy__lamp', root );
		b.addEventListener( 'click', () => {
			const off = root.dataset.lamp === 'on';
			root.dataset.lamp = off ? 'off' : 'on';
			b.setAttribute( 'aria-pressed', String( ! off ) );
			$( 'span', b ).textContent = off ? 'Turn the lamp on' : 'Turn the lamp off';
		} );
	} );

	/* Evening planner */
	$$( '[data-evening]' ).forEach( ( f ) => {
		const i = $( 'input', f );
		const set = () => i.value && $$( 'li', f ).forEach( ( li ) => ( $( 'time', li ).textContent = say( mins( i.value ) - Number( li.dataset.m ) ) ) );
		i.addEventListener( 'input', set ); set();
	} );

	/* Stages */
	$$( '[data-stages]' ).forEach( ( r ) => {
		r.addEventListener( 'change', ( e ) => ( r.dataset.on = e.target.value ) );
		if ( 'IntersectionObserver' in window ) new IntersectionObserver( ( es, o ) => es.forEach( ( e ) => { if ( e.isIntersecting ) { r.classList.add( 'is-seen' ); o.disconnect(); } } ), { threshold: .3 } ).observe( r ); else r.classList.add( 'is-seen' );
	} );

	/* Breathing: four in, six out */
	$$( '[data-breathe]' ).forEach( ( r ) => {
		const b = $( 'button', r ), w = $( '.breathe__word', r ), ring = $( '.breathe__ring', r );
		let t = 0, on = false;
		const step = ( inn ) => {
			if ( ! on ) return;
			w.textContent = inn ? 'Breathe in' : 'Breathe out';
			ring.style.transitionDuration = ( inn ? 4 : 6 ) + 's';
			ring.style.transform = calm ? 'none' : `scale(${ inn ? 1 : .55 })`;
			t = setTimeout( () => step( ! inn ), ( inn ? 4 : 6 ) * 1000 );
		};
		b.addEventListener( 'click', () => {
			on = ! on; clearTimeout( t ); r.classList.toggle( 'is-on', on );
			if ( on ) step( true ); else { w.textContent = 'Tap to start'; ring.style.transitionDuration = '1s'; ring.style.transform = ''; }
		} );
	} );

	/* Clock rail: the page is one night long */
	const marks = $$( '.home-main .s' ).filter( ( n ) => /\bat-\d{4}/.test( n.className ) ).map( ( n ) => { const m = n.className.match( /\bat-(\d\d)(\d\d)/ ); let v = m[ 1 ] * 60 + Number( m[ 2 ] ); return { n, v: v < 1200 ? v + 1440 : v }; } );
	if ( marks.length > 3 ) {
		const c = document.createElement( 'div' ); c.className = 'nightclock'; c.setAttribute( 'aria-hidden', 'true' ); c.innerHTML = '<i></i><span></span>'; document.body.append( c );
		let tick = false;
		const run = () => {
			tick = false;
			const y = scrollY + innerHeight * .5;
			const pts = marks.map( ( m ) => ( { y: m.n.offsetTop + ( m.n.offsetParent ? m.n.offsetParent.offsetTop : 0 ), v: m.v } ) );
			let v = pts[ 0 ].v;
			for ( let i = 0; i < pts.length - 1; i++ ) if ( y >= pts[ i ].y ) v = pts[ i ].v + ( pts[ i + 1 ].v - pts[ i ].v ) * Math.min( 1, ( y - pts[ i ].y ) / ( pts[ i + 1 ].y - pts[ i ].y ) );
			$( 'span', c ).textContent = say( Math.round( v / 5 ) * 5 );
			c.style.setProperty( '--p', Math.min( 1, Math.max( 0, ( v - pts[ 0 ].v ) / ( pts[ pts.length - 1 ].v - pts[ 0 ].v ) ) ) );
			c.classList.toggle( 'is-day', v > 1440 + 420 );
		};
		addEventListener( 'scroll', () => { if ( ! tick ) { tick = true; requestAnimationFrame( run ); } }, { passive: true } ); addEventListener( 'resize', run ); run();
	}

	/* Sleep diary */
	const KEY = 'lampdown-diary';
	const HABITS = { caffeine: 'coffee after 2pm', alcohol: 'alcohol', move: 'exercise', screen: 'a phone in bed', nap: 'a nap', wind: 'a wind-down' };
	const iso = ( d ) => new Date( d - d.getTimezoneOffset() * 6e4 ).toISOString().slice( 0, 10 );
	const calc = ( e ) => { let inBed = mins( e.up ) - mins( e.bed ); if ( inBed <= 0 ) inBed += 1440; const asleep = Math.max( 0, inBed - e.lat - e.awake ); return { ...e, inBed, asleep, eff: Math.round( 100 * asleep / inBed ) }; };
	$$( '[data-diary]' ).forEach( ( root ) => {
		const form = $( 'form', root ), out = $( '.diary__out', root );
		let rows = [], example = false, canSave = true;
		try { rows = JSON.parse( localStorage.getItem( KEY ) ) || []; } catch { canSave = false; }
		if ( ! Array.isArray( rows ) ) rows = [];
		const save = () => { try { localStorage.setItem( KEY, JSON.stringify( rows ) ); } catch { canSave = false; } };
		form.elements.date.value = iso( new Date() ); form.elements.date.max = iso( new Date() );
		const sample = () => { const o = []; for ( let i = 13; i >= 0; i-- ) { const d = new Date(); d.setDate( d.getDate() - i ); const bad = [ 2, 3, 6, 9, 10 ].includes( i ), w = Math.sin( i * 2.1 ) * 18; o.push( { date: iso( d ), bed: hm( 1365 + ( bad ? 48 : 0 ) + w ), lat: bad ? 45 : 15, awake: bad ? 50 : 15, up: hm( 415 + w / 2 ), rest: bad ? 2 : 4, habits: bad ? [ 'screen', 'caffeine' ] : [ 'wind', 'move' ].slice( 0, 1 + i % 2 ) } ); } return o; };
		const avg = ( a, k ) => a.reduce( ( s, x ) => s + x[ k ], 0 ) / a.length;
		const el = ( tag, cls, text ) => { const n = document.createElement( tag ); if ( cls ) n.className = cls; if ( text !== undefined ) n.textContent = text; return n; };
		const chart = ( list ) => {
			// Vertical axis runs from 20:00 to 12:00 the next day.
			const box = el( 'div', 'nights' ); box.setAttribute( 'role', 'img' ); box.setAttribute( 'aria-label', 'Your last ' + list.length + ' nights: ' + list.map( ( e ) => e.date + ', ' + dur( e.asleep ) + ' asleep' ).join( '; ' ) );
			const pos = ( t ) => { let m = mins( t ) - 1200; if ( m < 0 ) m += 1440; return Math.min( 100, m / 9.6 ); };
			const axis = el( 'div', 'nights__axis' ); [ '8 pm', '12 am', '4 am', '8 am', '12 pm' ].forEach( ( t ) => axis.append( el( 'span', '', t ) ) ); box.append( axis );
			list.forEach( ( e, i ) => {
				const c = el( 'div', 'night' ), b = el( 'i', 'night__bed' ), s = el( 'i', 'night__sleep r' + e.rest );
				const a = pos( e.bed ), z = pos( e.up ), h = Math.max( 2, z - a );
				b.style.cssText = `top:${ a }%;height:${ h }%;--i:${ i }`; s.style.cssText = `top:${ Math.min( 90, 100 * e.lat / e.inBed ) }%;height:${ Math.max( 4, 100 * e.asleep / e.inBed ) }%`;
				b.append( s ); c.append( b, el( 'span', '', new Date( e.date + 'T12:00' ).toLocaleDateString( undefined, { weekday: 'narrow' } ) ) ); c.title = e.date + ': ' + dur( e.asleep ); box.append( c );
			} );
			return box;
		};
		const summary = ( list ) => `${ list.length } nights: average ${ dur( avg( list, 'asleep' ) ) } asleep, ${ Math.round( avg( list, 'eff' ) ) }% efficiency, usual bedtime ${ say( avg( list.map( ( e ) => ( { b: ( mins( e.bed ) + 720 ) % 1440 } ) ), 'b' ) - 720 ) }, rested ${ avg( list, 'rest' ).toFixed( 1 ) } out of 5.`;
		const draw = () => {
			out.replaceChildren();
			const all = ( example ? sample() : rows ).map( calc ).sort( ( a, b ) => a.date.localeCompare( b.date ) ), list = all.slice( -14 );
			if ( ! list.length ) {
				const e = el( 'div', 'diary__empty' ); e.append( el( 'h3', '', 'Your chart starts tomorrow morning' ), el( 'p', '', 'Save a night and it appears here. After seven you will see your averages and any patterns.' ) );
				const b = el( 'button', 'lbtn lbtn--line', 'Show me an example' ); b.type = 'button'; b.onclick = () => { example = true; draw(); }; e.append( b ); out.append( e ); return;
			}
			if ( example ) { const n = el( 'p', 'diary__ex' ); n.append( 'This is made-up data. ' ); const b = el( 'button', '', 'Clear the example' ); b.type = 'button'; b.onclick = () => { example = false; draw(); }; n.append( b ); out.append( n ); }
			const st = el( 'dl', 'diary__stats' );
			[ [ 'Time asleep', dur( avg( list, 'asleep' ) ) ], [ 'Sleep efficiency', Math.round( avg( list, 'eff' ) ) + '%' ], [ 'Nights logged', String( all.length ) ] ].forEach( ( [ k, v ] ) => { const d = el( 'div' ); d.append( el( 'dt', '', k ), el( 'dd', '', v ) ); st.append( d ); } );
			out.append( st, chart( list ) );
			const pats = Object.keys( HABITS ).map( ( h ) => { const y = list.filter( ( e ) => e.habits.includes( h ) ), n = list.filter( ( e ) => ! e.habits.includes( h ) ); return y.length >= 3 && n.length >= 3 ? { h, d: avg( y, 'asleep' ) - avg( n, 'asleep' ) } : null; } ).filter( ( x ) => x && Math.abs( x.d ) >= 15 ).sort( ( a, b ) => Math.abs( b.d ) - Math.abs( a.d ) ).slice( 0, 2 );
			if ( pats.length ) { const u = el( 'ul', 'diary__pats' ); pats.forEach( ( p ) => u.append( el( 'li', '', `On days with ${ HABITS[ p.h ] } you slept about ${ Math.round( Math.abs( p.d ) / 5 ) * 5 } minutes ${ p.d < 0 ? 'less' : 'more' }.` ) ) ); out.append( u, el( 'p', 'diary__fine', 'These went together. That does not prove one caused the other.' ) ); }
			else if ( list.length < 7 ) out.append( el( 'p', 'diary__fine', `${ 7 - list.length } more ${ 7 - list.length === 1 ? 'night' : 'nights' } until patterns start to mean something.` ) );
			const acts = el( 'p', 'diary__acts' );
			const act = ( t, fn ) => { const b = el( 'button', '', t ); b.type = 'button'; b.onclick = () => fn( b ); acts.append( b ); };
			act( 'Copy summary for a specialist', async ( b ) => { try { await navigator.clipboard.writeText( summary( list ) ); b.textContent = 'Copied. Paste it in the booking form.'; } catch { b.textContent = summary( list ); } } );
			if ( ! example ) {
				act( 'Download as a file', () => { const a = document.createElement( 'a' ); a.href = URL.createObjectURL( new Blob( [ 'date,went_to_bed,minutes_to_fall_asleep,minutes_awake,got_up,minutes_asleep,efficiency_percent,rested_1_to_5,habits\n' + all.map( ( e ) => [ e.date, e.bed, e.lat, e.awake, e.up, e.asleep, e.eff, e.rest, e.habits.join( ' ' ) ].join( ',' ) ).join( '\n' ) ], { type: 'text/csv' } ) ); a.download = 'sleep-diary.csv'; a.click(); setTimeout( () => URL.revokeObjectURL( a.href ), 2000 ); } );
				act( 'Delete everything', ( b ) => { if ( b.dataset.sure ) { rows = []; save(); draw(); } else { b.dataset.sure = 1; b.textContent = 'Yes, delete all nights'; } } );
			}
			out.append( acts );
			if ( ! canSave ) out.append( el( 'p', 'diary__fine', 'This browser is blocking storage, so your nights will be gone when you close the page.' ) );
		};
		form.addEventListener( 'submit', ( e ) => {
			e.preventDefault(); const f = new FormData( form ), err = $( '.diary__err', form );
			const n = { date: f.get( 'date' ), bed: f.get( 'bed' ), up: f.get( 'up' ), lat: Number( f.get( 'lat' ) ), awake: Number( f.get( 'awake' ) ), rest: Number( f.get( 'rest' ) ), habits: f.getAll( 'habits' ) }, c = calc( n );
			err.hidden = c.inBed <= 960 && n.lat + n.awake <= c.inBed;
			if ( ! err.hidden ) { err.textContent = c.inBed > 960 ? 'That is more than 16 hours in bed. Check the two times.' : 'You were awake for longer than you were in bed. Check the minutes.'; return; }
			example = false; rows = rows.filter( ( r ) => r.date !== n.date ).concat( n ); save(); draw();
			const b = $( 'button', form ); b.textContent = 'Saved'; setTimeout( () => ( b.textContent = 'Save this night' ), 1800 );
			if ( innerWidth < 860 ) out.scrollIntoView( { behavior: calm ? 'auto' : 'smooth' } );
		} );
		draw();
	} );
} )();
