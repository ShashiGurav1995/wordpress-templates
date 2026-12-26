/* Kinporch: text size, porch sentence and cost estimator. */
( () => {
	const root = document.documentElement;
	const get = () => { try { return localStorage.getItem( 'kinporch-size' ) || '100'; } catch { return '100'; } };
	const size = ( v ) => { root.style.fontSize = v === '100' ? '' : v + '%'; document.querySelectorAll( '[data-size]' ).forEach( ( b ) => b.setAttribute( 'aria-pressed', String( b.dataset.size === v ) ) ); };
	size( get() );
	document.addEventListener( 'click', ( e ) => { const b = e.target.closest( '[data-size]' ); if ( b ) { size( b.dataset.size ); try { localStorage.setItem( 'kinporch-size', b.dataset.size ); } catch {} } } );

	document.querySelectorAll( '[data-porch]' ).forEach( ( p ) => {
		const list = JSON.parse( p.dataset.porch ), f = p.querySelector( 'form' ), svc = f.elements.service, city = f.elements.city, who = p.querySelector( '[data-who]' ), btn = p.querySelector( '.kbtn' ), out = p.querySelector( '.porch__count' );
		// Each select is only as wide as the words it shows, so the sentence reads naturally.
		const ruler = document.createElement( 'span' ); ruler.className = 'pick__ruler'; ruler.setAttribute( 'aria-hidden', 'true' ); p.querySelector( '.porch__say' ).append( ruler );
		const fit = () => [ svc, who, city ].forEach( ( s ) => { ruler.textContent = s.selectedOptions[ 0 ].textContent; s.style.width = Math.ceil( ruler.offsetWidth + parseFloat( getComputedStyle( s ).fontSize ) * .95 ) + 'px'; } );
		const set = ( touched ) => {
			const n = list.filter( ( l ) => l[ 0 ].includes( svc.value ) && ( ! city.value || l[ 1 ] === city.value ) ).length;
			const self = who.selectedIndex === who.options.length - 1;
			btn.textContent = self ? 'Show who can help me' : 'Show who can help ' + who.value;
			out.textContent = list.length ? ( n ? n + ( n === 1 ? ' service' : ' services' ) + ( city.value ? ' in ' + city.selectedOptions[ 0 ].textContent : '' ) : 'None there yet. Try any city.' ) : '';
			if ( touched ) p.classList.add( 'is-lit' );
			p.classList.toggle( 'is-open', !! touched && n > 0 );
			fit();
		};
		f.addEventListener( 'change', () => set( true ) );
		set( false ); if ( document.fonts ) document.fonts.ready.then( fit ); addEventListener( 'resize', fit );
		document.addEventListener( 'click', ( e ) => { if ( e.target.closest( '[data-size]' ) ) requestAnimationFrame( fit ); } );
		setTimeout( () => p.classList.add( 'is-lit' ), 900 );
	} );

	document.querySelectorAll( '[data-cost]' ).forEach( ( c ) => {
		const cfg = JSON.parse( c.dataset.cost ), q = ( s ) => c.querySelector( s ), money = ( n ) => cfg.cur + Math.round( n ).toLocaleString();
		const [ h, d, r ] = [ 'h', 'd', 'r' ].map( ( k ) => q( '#c-' + k ) ), o = c.querySelectorAll( 'output' );
		const set = () => {
			const m = h.value * d.value * r.value * 52 / 12, top = Math.max( cfg.high, m ) * 1.02;
			o[ 0 ].textContent = h.value; o[ 1 ].textContent = d.value; o[ 2 ].textContent = money( r.value );
			q( '[data-home]' ).textContent = money( m ) + ' a month'; q( '[data-al]' ).textContent = money( cfg.low ) + ' – ' + money( cfg.high ) + ' a month';
			q( '[data-bar]' ).style.width = 100 * m / top + '%';
			const a = q( '[data-albar]' ); a.style.left = 100 * cfg.low / top + '%'; a.style.width = 100 * ( cfg.high - cfg.low ) / top + '%';
			q( '[data-say]' ).textContent = m < cfg.low ? 'At these hours, help at home usually costs less than moving.' : m <= cfg.high ? 'At these hours, the two cost about the same. Compare what is included.' : 'At these hours, help at home usually costs more than assisted living.';
		};
		c.addEventListener( 'input', set ); set();
	} );
} )();
