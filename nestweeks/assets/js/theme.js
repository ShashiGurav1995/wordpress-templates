/* Nestweeks: due-date finder. The date is kept only in this browser. */
( () => {
	const KEY = 'nestweeks-due', DAY = 864e5;
	const calm = matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	const get = () => { try { return localStorage.getItem( KEY ) || ''; } catch { return ''; } };
	const put = ( v ) => { try { v ? localStorage.setItem( KEY, v ) : localStorage.removeItem( KEY ); } catch {} };
	const iso = ( d ) => new Date( d - d.getTimezoneOffset() * 6e4 ).toISOString().slice( 0, 10 );
	const today = () => { const d = new Date(); d.setHours( 12, 0, 0, 0 ); return d; };
	// Pregnancy is counted from 280 days before the due date.
	const age = ( due ) => { const days = 280 - Math.round( ( new Date( due + 'T12:00' ) - today() ) / DAY ); return { days, w: Math.floor( days / 7 ), d: days % 7 }; };
	const el = ( t, c, x ) => { const n = document.createElement( t ); if ( c ) n.className = c; if ( x !== undefined ) n.textContent = x; return n; };
	const plural = ( n, w ) => n + ' ' + w + ( n === 1 ? '' : 's' );

	const mark = ( w ) => {
		document.querySelectorAll( '[data-planner]' ).forEach( ( p ) => { const y = p.querySelector( '.planner__you' ); y.hidden = ! w; if ( w ) { p.style.setProperty( '--you', Math.min( 40, Math.max( 1, w ) ) ); y.firstElementChild.textContent = 'Week ' + w; } p.querySelectorAll( 'li' ).forEach( ( li ) => li.classList.toggle( 'is-now', !! w && w >= Number( li.style.getPropertyValue( '--a' ) ) && w <= Number( li.style.getPropertyValue( '--b' ) ) ) ); } );
		document.querySelectorAll( '.fd-class[data-from]' ).forEach( ( c ) => { const f = Number( c.dataset.from ), t = Number( c.dataset.to ); c.classList.toggle( 'is-fit', !! w && f > 0 && w >= f && w <= t ); } );
	};

	document.querySelectorAll( '[data-weeks]' ).forEach( ( root ) => {
		const cfg = JSON.parse( root.dataset.weeks ), form = root.querySelector( 'form' ), input = root.querySelector( '#due' ), out = root.querySelector( '.weeks__out' ), err = root.querySelector( '.weeks__err' );
		const dots = [ ...root.querySelectorAll( '.wk' ) ];
		const t = today(); input.min = iso( new Date( t - 14 * DAY ) ); input.max = iso( new Date( +t + 280 * DAY ) );
		const show = ( w, head, sub ) => {
			dots.forEach( ( d ) => { const n = Number( d.dataset.w ); d.classList.toggle( 'is-past', n < w ); d.classList.toggle( 'is-now', n === Math.min( 40, Math.max( 1, w ) ) ); } );
			out.replaceChildren(); out.hidden = false;
			const h = el( 'div', 'weeks__head' ); h.append( el( 'h2', '', head ), el( 'p', '', sub ) );
			const fit = cfg.classes.filter( ( c ) => w >= c.from && w <= c.to ), soon = cfg.classes.filter( ( c ) => c.from > w ).sort( ( a, b ) => a.from - b.from );
			const list = ( items, note ) => { const ul = el( 'ul' ); items.slice( 0, 4 ).forEach( ( c ) => { const li = el( 'li' ), a = el( 'a', '', c.title ); a.href = c.url; li.append( a, el( 'span', '', note( c ) ) ); ul.append( li ); } ); return ul; };
			const cols = el( 'div', 'weeks__cols' );
			if ( fit.length ) { const d = el( 'div' ); d.append( el( 'h3', '', 'Good for now' ), list( fit, ( c ) => `${ c.when }, ${ c.price }, ${ c.left ? plural( c.left, 'place' ) + ' left' : 'full' }` ) ); cols.append( d ); }
			if ( soon.length ) { const d = el( 'div' ); d.append( el( 'h3', '', 'Book ahead for later' ), list( soon, ( c ) => `From week ${ c.from }` ) ); cols.append( d ); }
			out.append( h, cols );
			if ( ! calm ) out.animate( [ { opacity: 0, transform: 'translateY(16px)' }, { opacity: 1, transform: 'none' } ], { duration: 320, easing: 'ease-out' } );
			mark( w );
		};
		const fromDate = ( v ) => {
			const a = age( v );
			if ( a.days < 0 || a.days > 294 ) return false;
			const left = 280 - a.days;
			show( a.w, `${ plural( a.w, 'week' ) }${ a.d ? ` and ${ plural( a.d, 'day' ) }` : '' }`, left > 0 ? `${ plural( Math.ceil( left / 7 ), 'week' ) } to go, give or take. Few babies arrive on the exact day.` : 'Any day now. Keep your maternity unit’s number close.' );
			return true;
		};
		form.addEventListener( 'submit', ( e ) => {
			e.preventDefault();
			const ok = input.value && fromDate( input.value );
			err.hidden = !! ok; err.textContent = input.value ? 'That date does not fit a pregnancy that is under way. Check the year.' : 'Pick your due date.';
			if ( ok ) { put( input.value ); if ( innerWidth < 860 ) out.scrollIntoView( { behavior: calm ? 'auto' : 'smooth', block: 'center' } ); }
		} );
		root.querySelector( 'svg' ).addEventListener( 'click', ( e ) => { const g = e.target.closest( '.wk' ); if ( ! g ) return; const w = Number( g.dataset.w ); show( w, 'Week ' + w, 'A look ahead, or back. Enter your due date to see your own week.' ); } );
		const saved = get(); if ( saved ) { input.value = saved; if ( ! fromDate( saved ) ) { put( '' ); input.value = ''; } }
	} );
	if ( ! document.querySelector( '[data-weeks]' ) ) { const s = get(); if ( s ) { const a = age( s ); if ( a.days >= 0 && a.days <= 294 ) mark( a.w ); } }
	document.querySelectorAll( '[data-planner]' ).forEach( ( p ) => { if ( 'IntersectionObserver' in window ) new IntersectionObserver( ( es, o ) => es.forEach( ( e ) => { if ( e.isIntersecting ) { p.classList.add( 'is-seen' ); o.disconnect(); } } ), { threshold: .25 } ).observe( p ); else p.classList.add( 'is-seen' ); } );
	// The booking form can start with the due date already filled in, but only after the person opens the health questions.
	document.addEventListener( 'change', ( e ) => { if ( e.target.dataset && e.target.dataset.consent === 'health' && e.target.checked ) { const f = document.getElementById( 'fd-q-due' ); if ( f && ! f.value ) f.value = get(); } } );
} )();
