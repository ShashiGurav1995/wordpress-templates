/* Cuspwell: tooth finder and appointment card. */
( () => {
	const calm = matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	document.querySelectorAll( '[data-arch]' ).forEach( ( root ) => {
		const cfg = JSON.parse( root.dataset.arch );
		const out = root.querySelector( '.arch__out' ), sel = root.querySelector( 'select' );
		const teeth = [ ...root.querySelectorAll( '.tooth' ) ];
		const byKind = { incisor: [ 'check-up-and-cleaning', 'filling', 'whitening' ], canine: [ 'check-up-and-cleaning', 'filling', 'crown' ], premolar: [ 'filling', 'crown', 'root-canal' ], molar: [ 'filling', 'root-canal', 'crown' ], wisdom: [ 'check-up-and-cleaning', 'tooth-removal' ], '': [ 'check-up-and-cleaning' ] };
		const bySign = { check: [ 'check-up-and-cleaning' ], cold: [ 'check-up-and-cleaning', 'filling' ], ache: [ 'root-canal', 'filling', 'tooth-removal' ], chip: [ 'filling', 'crown' ], gums: [ 'gum-care', 'check-up-and-cleaning' ], gap: [ 'implant', 'crown' ], look: [ 'whitening', 'braces-and-aligners' ] };
		let tooth = null, sign = '';
		const draw = () => {
			const kind = tooth ? tooth.dataset.kind : '';
			const list = [ ...new Set( sign ? bySign[ sign ] : byKind[ kind ] ) ].filter( ( s ) => cfg.services[ s ] ).slice( 0, 3 );
			out.replaceChildren();
			const h = document.createElement( 'p' ); h.className = 'arch__name'; h.textContent = tooth ? tooth.dataset.name : 'Your mouth';
			const l = document.createElement( 'p' ); l.className = 'arch__why'; l.textContent = 'People often come in for:';
			const ul = document.createElement( 'ul' );
			list.forEach( ( s ) => { const li = document.createElement( 'li' ), a = document.createElement( 'a' ), b = document.createElement( 'b' ); a.href = cfg.services[ s ].url; a.textContent = cfg.services[ s ].name; b.textContent = cfg.services[ s ].price; li.append( a, b ); ul.append( li ); } );
			out.append( h, l, ul );
			if ( sign === 'ache' ) { const u = document.createElement( 'p' ); u.className = 'arch__urgent'; u.textContent = cfg.urgent; out.append( u ); }
			if ( ! calm ) out.animate( [ { transform: 'scale(.94)', opacity: .4 }, { transform: 'none', opacity: 1 } ], { duration: 220, easing: 'cubic-bezier(.2,.9,.3,1.2)' } );
			root.classList.add( 'has-pick' );
			root.classList.toggle( 'is-gums', sign === 'gums' );
		};
		const pick = ( id ) => {
			teeth.forEach( ( t ) => t.classList.toggle( 'is-on', t.dataset.id === id ) );
			tooth = teeth.find( ( t ) => t.dataset.id === id ) || null;
			sel.value = tooth ? id : '';
			draw();
		};
		root.querySelector( 'svg' ).addEventListener( 'click', ( e ) => { const t = e.target.closest( '.tooth' ); if ( t ) pick( t.dataset.id ); } );
		sel.addEventListener( 'change', () => pick( sel.value ) );
		root.addEventListener( 'change', ( e ) => { if ( e.target.name === 'arch-sign' ) { sign = e.target.value; draw(); } } );
	} );
	document.querySelectorAll( '[data-acard]' ).forEach( ( c ) => {
		const box = c.querySelector( 'input' );
		box.addEventListener( 'change', () => { c.querySelector( '[data-on]' ).hidden = ! box.checked; c.querySelector( '[data-off]' ).hidden = box.checked; } );
		if ( 'IntersectionObserver' in window ) new IntersectionObserver( ( es, o ) => es.forEach( ( e ) => { if ( e.isIntersecting ) { c.classList.add( 'is-seen' ); o.disconnect(); } } ), { threshold: .4 } ).observe( c ); else c.classList.add( 'is-seen' );
	} );
} )();
