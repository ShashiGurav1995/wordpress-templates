/* Frontdesk Care: public behaviour. No dependencies. */
( () => {
	const cfg = window.frontdesk || {};
	const $ = ( s, r = document ) => r.querySelector( s );
	const $$ = ( s, r = document ) => [ ...r.querySelectorAll( s ) ];
	const esc = ( s ) => String( s ?? '' ).replace( /[&<>"']/g, ( c ) => ( { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ c ] ) );
	const calm = matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	const store = { get: ( k ) => { try { return JSON.parse( sessionStorage.getItem( k ) ); } catch { return null; } }, set: ( k, v ) => { try { sessionStorage.setItem( k, JSON.stringify( v ) ); } catch {} } };

	const api = async ( path, body ) => {
		let r;
		try {
			r = await fetch( cfg.api + path, body ? { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify( body ) } : {} );
		} catch {
			throw { message: 'You seem to be offline. Check your connection and try again.' };
		}
		const d = await r.json().catch( () => ( {} ) );
		if ( ! r.ok ) throw { message: d.message || 'Something went wrong on our side. Try again in a minute.', fields: d.data && d.data.fields, code: d.code };
		return d;
	};
	const swap = ( fn ) => {
		if ( ! document.startViewTransition || calm || document.hidden ) return fn();
		const t = document.startViewTransition( fn );
		[ t.ready, t.finished, t.updateCallbackDone ].forEach( ( x ) => x.catch( () => {} ) );
	};
	const busy = ( b, on ) => { b.toggleAttribute( 'aria-busy', on ); b.disabled = on; };

	/* ---- Directory: filter without a full reload, and the compare tray ---- */
	const PICKS = 'fd-compare';
	const drawTray = () => {
		const picks = store.get( PICKS ) || [];
		$$( '[data-fd-pick]' ).forEach( ( c ) => { c.checked = picks.some( ( p ) => p.id === c.dataset.fdPick ); c.disabled = ! c.checked && picks.length >= 4; } );
		$$( '[data-fd-tray]' ).forEach( ( t ) => {
			t.hidden = ! picks.length;
			$( 'p', t ).textContent = picks.length === 1 ? picks[ 0 ].name + ' picked. Add one more to compare.' : picks.map( ( p ) => p.name ).join( ', ' );
			const u = new URL( t.dataset.url, location.href );
			u.searchParams.set( 'ids', picks.map( ( p ) => p.id ).join( ',' ) );
			$( 'a', t ).href = u;
			$( 'a', t ).hidden = picks.length < 2;
		} );
	};
	document.addEventListener( 'change', ( e ) => {
		const c = e.target.closest( '[data-fd-pick]' );
		if ( ! c ) return;
		let picks = ( store.get( PICKS ) || [] ).filter( ( p ) => p.id !== c.dataset.fdPick );
		if ( c.checked ) picks.push( { id: c.dataset.fdPick, name: c.dataset.name } );
		store.set( PICKS, picks.slice( 0, 4 ) );
		drawTray();
	} );
	document.addEventListener( 'click', ( e ) => {
		if ( e.target.closest( '[data-fd-tray] button' ) ) { store.set( PICKS, [] ); drawTray(); }
	} );
	$$( '[data-fd="directory"], [data-fd="classes"]' ).forEach( ( box ) => {
		const kind = box.dataset.fd;
		const load = async ( url, push ) => {
			box.setAttribute( 'aria-busy', 'true' );
			try {
				const html = await ( await fetch( url ) ).text();
				const next = $( `[data-fd="${ kind }"]`, new DOMParser().parseFromString( html, 'text/html' ) );
				if ( ! next ) throw 0;
				const focus = document.activeElement && document.activeElement.id;
				swap( () => { box.replaceChildren( ...next.childNodes ); drawTray(); if ( focus && document.getElementById( focus ) ) document.getElementById( focus ).focus(); } );
				if ( push ) history.pushState( {}, '', url );
			} catch { location.href = url; }
			box.removeAttribute( 'aria-busy' );
		};
		const go = ( form ) => {
			const u = new URL( form.getAttribute( 'action' ) || location.pathname, location.href );
			new FormData( form ).forEach( ( v, k ) => v && u.searchParams.set( k, v ) );
			load( u.href, true );
		};
		box.addEventListener( 'change', ( e ) => { const f = e.target.closest( '.fd-filters' ); if ( f ) go( f ); } );
		box.addEventListener( 'submit', ( e ) => { if ( e.target.matches( '.fd-filters' ) ) { e.preventDefault(); go( e.target ); } } );
		box.addEventListener( 'click', ( e ) => { const a = e.target.closest( '.fd-pages a' ); if ( a ) { e.preventDefault(); load( a.href, true ); box.scrollIntoView( { behavior: calm ? 'auto' : 'smooth' } ); } } );
		if ( $( '.fd-filters', box ) ) addEventListener( 'popstate', () => load( location.href, false ) );
	} );
	drawTray();

	/* ---- Price bars draw in when seen ---- */
	const seen = 'IntersectionObserver' in window ? new IntersectionObserver( ( es ) => es.forEach( ( e ) => { if ( e.isIntersecting ) { e.target.classList.add( 'is-seen' ); seen.unobserve( e.target ); } } ), { threshold: .2 } ) : null;
	$$( '.fd-price, .fd-score' ).forEach( ( n ) => ( seen ? seen.observe( n ) : n.classList.add( 'is-seen' ) ) );

	/* ---- Booking ---- */
	const fail = ( form, err ) => {
		const box = $( '.fd-error', form );
		$$( '[aria-invalid]', form ).forEach( ( n ) => n.removeAttribute( 'aria-invalid' ) );
		$$( '.fd-hint', form ).forEach( ( n ) => n.remove() );
		if ( ! err ) { box.hidden = true; return; }
		box.textContent = err.message; box.hidden = false;
		let first;
		Object.entries( err.fields || {} ).forEach( ( [ k, msg ] ) => {
			const name = k.replace( /^consent-(.+)/, 'consents[$1]' ).replace( /^intake-(.+)/, 'intake[$1]' );
			const f = form.elements[ name ];
			const n = f && f.length && ! f.tagName ? f[ 0 ] : f;
			if ( ! n ) return;
			n.setAttribute( 'aria-invalid', 'true' );
			const h = document.createElement( 'span' ); h.className = 'fd-hint'; h.textContent = msg; h.id = 'h-' + k;
			n.setAttribute( 'aria-describedby', h.id );
			( n.closest( '.fd-field, .fd-consent' ) || n ).append( h );
			first = first || n;
		} );
		return first;
	};
	const ics = ( b ) => {
		const t = ( s ) => String( s ).replace( /([,;\\])/g, '\\$1' );
		const txt = [ 'BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//Frontdesk Care//EN', 'BEGIN:VEVENT', 'UID:' + b.ref + '@' + location.host, 'DTSTAMP:' + b.startUtc, 'DTSTART:' + b.startUtc, 'DTEND:' + b.endUtc, 'SUMMARY:' + t( 'Booking with ' + b.with ), b.address ? 'LOCATION:' + t( b.address ) : '', 'END:VEVENT', 'END:VCALENDAR' ].filter( Boolean ).join( '\r\n' );
		return 'data:text/calendar;charset=utf-8,' + encodeURIComponent( txt );
	};

	$$( '[data-fd="booking"]' ).forEach( ( root ) => {
		const form = $( 'form', root ), steps = $$( '[data-step]', form ), marks = $$( '.fd-steps li', form );
		const times = $( '[data-times]', form ), sum = $( '[data-summary]', root );
		const isClass = Number( root.dataset.class ) > 0;
		let at = root.dataset.at, label = '', from = '', step = 0;

		const drawSum = () => {
			const svc = form.elements.service_id, rows = [];
			if ( svc && svc.value !== '0' ) rows.push( [ 'For', svc.selectedOptions[ 0 ].textContent ] );
			if ( label ) rows.push( [ 'When', label ] );
			const mode = $( '[name="mode"]:checked + span', form );
			if ( mode ) rows.push( [ 'How', mode.textContent ] );
			sum.innerHTML = rows.map( ( r ) => `<div><dt>${ r[ 0 ] }</dt><dd>${ esc( r[ 1 ] ) }</dd></div>` ).join( '' );
		};
		const choose = ( iso, text ) => { at = iso; label = text; drawSum(); fail( form ); };

		const loadTimes = async () => {
			times.setAttribute( 'aria-busy', 'true' );
			try {
				if ( isClass ) {
					const { dates } = await api( '/class-dates?class=' + root.dataset.class );
					times.innerHTML = '<div class="fd-day"><h3>Dates</h3><ul>' + dates.map( ( d ) => `<li><label class="fd-slot"><input type="radio" name="when" value="${ d.iso }" data-label="${ esc( d.label + ', ' + d.time ) }" ${ d.left ? '' : 'disabled' }><span>${ esc( d.label ) }</span> <b>${ d.left ? d.left + ' left' : 'Full' }</b></label></li>` ).join( '' ) + '</ul></div>';
				} else {
					const q = new URLSearchParams( { provider: root.dataset.provider, days: 7, from } );
					const { days } = await api( '/slots?' + q );
					const week = `<div class="fd-week"><button type="button" class="fd-link" data-w="-7" ${ from ? '' : 'disabled' }>Earlier</button><button type="button" class="fd-link" data-w="7">Later</button></div>`;
					times.innerHTML = week + ( days.length ? days.map( ( d ) => `<div class="fd-day"><h3>${ esc( d.label ) }</h3><ul>${ d.slots.map( ( s ) => `<li><label class="fd-slot"><input type="radio" name="when" value="${ s.iso }" data-label="${ esc( d.label + ', ' + s.label ) }"><b>${ esc( s.label ) }</b></label></li>` ).join( '' ) }</ul></div>` ).join( '' ) : '<p>No free times this week. Try “Later”.</p>' );
				}
				const pre = $$( '[name="when"]', times ).find( ( i ) => i.value === at && ! i.disabled );
				if ( pre ) { pre.checked = true; choose( pre.value, pre.dataset.label ); } else if ( at && label ) { choose( '', '' ); }
			} catch ( e ) { times.innerHTML = `<p>${ esc( e.message ) }</p><button type="button" class="fd-btn fd-btn--quiet" data-again>Try again</button>`; }
			times.removeAttribute( 'aria-busy' );
		};
		times.addEventListener( 'click', ( e ) => {
			const w = e.target.closest( '[data-w]' );
			if ( e.target.closest( '[data-again]' ) ) loadTimes();
			if ( ! w ) return;
			const d = from ? new Date( from + 'T12:00' ) : new Date();
			d.setDate( d.getDate() + Number( w.dataset.w ) );
			from = d <= new Date() ? '' : new Date( d - d.getTimezoneOffset() * 6e4 ).toISOString().slice( 0, 10 );
			at = ''; label = ''; drawSum(); loadTimes();
		} );
		form.addEventListener( 'change', ( e ) => {
			const t = e.target;
			if ( t.name === 'when' ) choose( t.value, t.dataset.label );
			if ( t.dataset.consent === 'health' ) $( '[data-intake]', form ).hidden = ! t.checked;
			if ( t.dataset.consent === 'reminders' ) { const r = $( '[data-reminders]', form ); if ( r ) r.hidden = ! t.checked; }
			drawSum();
		} );
		const show = ( n, focus = true ) => swap( () => {
			step = n;
			steps.forEach( ( s, i ) => ( s.hidden = i !== n ) );
			marks.forEach( ( m, i ) => { m.classList.toggle( 'is-done', i < n ); i === n ? m.setAttribute( 'aria-current', 'step' ) : m.removeAttribute( 'aria-current' ); } );
			$( '[data-back]', form ).hidden = n === 0;
			$( '[data-next]', form ).hidden = n === steps.length - 1;
			$( '[data-send]', form ).hidden = n !== steps.length - 1;
			fail( form );
			if ( focus ) { $( 'legend', steps[ n ] ).focus( { preventScroll: true } ); root.scrollIntoView( { block: 'start', behavior: calm ? 'auto' : 'smooth' } ); }
		} );
		const check = () => {
			if ( step === 0 && ! at ) return { message: 'Choose a time to continue.' };
			if ( step === 1 ) {
				const fields = {};
				if ( form.elements.name.value.trim().length < 2 ) fields.name = 'Enter your name.';
				if ( ! form.elements.email.checkValidity() || ! form.elements.email.value ) fields.email = 'Enter an email address like name@example.com.';
				if ( Object.keys( fields ).length ) return { message: 'Check the highlighted answers.', fields };
			}
		};
		$( '[data-next]', form ).addEventListener( 'click', () => { const bad = check(); if ( bad ) { const f = fail( form, bad ); f && f.focus(); } else show( step + 1 ); } );
		$( '[data-back]', form ).addEventListener( 'click', () => show( step - 1 ) );
		form.addEventListener( 'submit', async ( e ) => {
			e.preventDefault();
			if ( step < steps.length - 1 ) { $( '[data-next]', form ).click(); return; }
			const fd = new FormData( form );
			const body = { provider_id: Number( root.dataset.provider ), class_id: Number( root.dataset.class ), when: at, service_id: Number( fd.get( 'service_id' ) || 0 ), seats: Number( fd.get( 'seats' ) || 1 ), consents: {}, intake: {}, reminders: fd.getAll( 'reminders[]' ) };
			[ 'mode', 'name', 'email', 'phone', 'for_whom', 'note', 'website' ].forEach( ( k ) => ( body[ k ] = fd.get( k ) || '' ) );
			fd.forEach( ( v, k ) => {
				let m = k.match( /^consents\[(.+)\]$/ ); if ( m ) body.consents[ m[ 1 ] ] = 1;
				m = k.match( /^intake\[([^\]]+)\](\[\])?$/ ); if ( m && v ) { if ( m[ 2 ] ) ( body.intake[ m[ 1 ] ] = body.intake[ m[ 1 ] ] || [] ).push( v ); else body.intake[ m[ 1 ] ] = v; }
			} );
			if ( ! body.consents.health ) body.intake = {};
			const btn = $( '[data-send]', form ); busy( btn, true );
			try {
				const r = await api( '/bookings', body ), b = r.booking;
				swap( () => {
					root.innerHTML = `<div class="fd-done"><svg class="fd-done__tick" viewBox="0 0 80 80" aria-hidden="true"><circle cx="40" cy="40" r="35"/><path d="m24 41 11 11 22-24"/></svg>
						<h2 tabindex="-1">Request sent</h2><p>${ esc( b.with ) } will reply soon. The time is held for you until then.</p>
						<dl><div><dt>When</dt><dd>${ esc( b.when ) }</dd></div>${ b.title ? `<div><dt>For</dt><dd>${ esc( b.title ) }</dd></div>` : '' }<div><dt>Reference</dt><dd>${ esc( b.ref ) }</dd></div>${ r.reminders.length ? `<div><dt>Reminders</dt><dd>${ r.reminders.map( ( x ) => esc( x.label ) ).join( ', ' ) }</dd></div>` : '' }</dl>
						<p class="fd-done__go"><a class="fd-btn" href="${ esc( r.manage ) }">Open my booking</a><a class="fd-btn fd-btn--quiet" download="booking-${ esc( b.ref ) }.ics" href="${ ics( b ) }">Add to calendar</a></p>
						<p class="fd-note">We have emailed you a private link. Anyone with it can see this booking, so keep it to yourself.</p></div>`;
					$( 'h2', root ).focus( { preventScroll: true } ); root.scrollIntoView( { block: 'start' } );
				} );
			} catch ( err ) {
				busy( btn, false );
				const taken = [ 'taken', 'full', 'when' ].includes( err.code );
				if ( taken ) { at = ''; label = ''; drawSum(); await loadTimes(); show( 0 ); }
				const f = err.fields && Object.keys( err.fields )[ 0 ];
				if ( f && [ 'name', 'email' ].includes( f ) ) show( 1, false ); else if ( f && f.startsWith( 'intake' ) ) show( 2, false );
				setTimeout( () => { const n = fail( form, err ); n && n.focus(); }, 60 );
			}
		} );
		show( 0, false ); drawSum(); loadTimes();
	} );

	/* ---- My booking (guest side) ---- */
	$$( '[data-fd="manage"]' ).forEach( ( root ) => {
		const find = $( '[data-find]', root ), out = $( '[data-out]', root );
		let key = null;
		const read = ( s ) => { const m = String( s || '' ).match( /([A-Z0-9]{8})\.([a-f0-9]{40})/i ); return m && { ref: m[ 1 ], token: m[ 2 ] }; };
		const say = ( msg ) => { const n = $( '[data-say]', out ); if ( n ) { n.textContent = msg; n.hidden = ! msg; } };
		const draw = ( v ) => {
			const b = v.booking, open = [ 'requested', 'confirmed' ].includes( b.status );
			const flow = [ 'cancelled', 'declined', 'no_show' ].includes( b.status ) ? [ [ 'requested', 'Sent' ], [ b.status, b.statusLabel ] ] : [ [ 'requested', 'Sent' ], [ 'confirmed', 'Confirmed' ], [ 'completed', 'Completed' ] ];
			const now = flow.findIndex( ( f ) => f[ 0 ] === b.status );
			out.innerHTML = `<div class="fd-my"><header class="fd-panel fd-my__head"><h2 tabindex="-1">${ esc( b.title || 'Your booking' ) }</h2><p>With <a href="${ esc( b.withUrl ) }">${ esc( b.with ) }</a></p><p class="fd-my__when">${ esc( b.when ) }</p>${ b.address ? `<p>${ esc( b.address ) }</p>` : '' }
				<ol class="fd-flow">${ flow.map( ( f, i ) => `<li class="${ i <= now ? 'is-on' : '' }" ${ i === now ? 'aria-current="step"' : '' }>${ esc( f[ 1 ] ) }</li>` ).join( '' ) }</ol>
				<p class="fd-my__do"><a class="fd-btn fd-btn--quiet" download="booking-${ esc( b.ref ) }.ics" href="${ ics( b ) }">Add to calendar</a>${ open ? '<button type="button" class="fd-link" data-cancel>Cancel booking</button>' : '' }</p><p class="fd-error" data-say role="alert" hidden></p></header>
				${ b.status === 'completed' && ! v.reviewed ? `<form class="fd-panel" data-review><h3>How did it go?</h3><div class="fd-starpick" role="radiogroup" aria-label="Stars">${ [ 5, 4, 3, 2, 1 ].map( ( n ) => `<input type="radio" name="rating" id="st${ n }" value="${ n }"><label for="st${ n }"><span class="screen-reader-text">${ n } stars</span></label>` ).join( '' ) }</div><p class="fd-field fd-field--wide"><label for="fd-rv">Your review</label><textarea id="fd-rv" name="body" rows="4"></textarea></p><button class="fd-btn">Send review</button><p class="fd-note">Shown with your first name and initial. Leave out health details you do not want public.</p></form>` : '' }
				${ v.reviewed ? '<p class="fd-panel">Thank you. Your review has been sent for checking.</p>' : '' }
				<section class="fd-panel"><h3>Messages</h3><ul class="fd-chat">${ v.messages.map( ( m ) => `<li class="is-${ m.from === 'guest' ? 'mine' : 'theirs' }"><p>${ esc( m.body ) }</p><time>${ m.from === 'guest' ? 'You' : esc( b.with ) }, ${ esc( m.when ) }</time></li>` ).join( '' ) || '<li class="is-none">No messages yet. Ask about parking, forms or anything else.</li>' }</ul>
				<form data-message><label for="fd-ms">Write a message</label><textarea id="fd-ms" name="body" rows="3" required></textarea><button class="fd-btn">Send message</button></form></section>
				<div class="fd-my__two"><section class="fd-panel"><h3>Reminders</h3>${ v.reminders.length ? `<ul class="fd-plain">${ v.reminders.map( ( r ) => `<li><b>${ esc( r.label ) }</b><span>${ r.status === 'waiting' ? esc( r.when ) : r.status === 'sent' ? 'Sent' : 'Off' }</span></li>` ).join( '' ) }</ul>` : '<p>None set.</p>' }</section>
				<section class="fd-panel"><h3>What you agreed to</h3><ul class="fd-agree">${ v.consents.map( ( c ) => `<li><label class="fd-switch"><input type="checkbox" data-c="${ esc( c.id ) }" ${ c.granted ? 'checked' : '' } ${ c.required ? 'disabled' : '' }><span></span><b>${ esc( c.label ) }</b></label><details><summary>Read the wording</summary><p>${ esc( c.text ) }</p><p>Version ${ c.version }, ${ esc( c.when ) }</p></details></li>` ).join( '' ) }</ul><p class="fd-note">Turning off health details deletes your answers straight away.</p></section></div></div>`;
			find.hidden = true;
		};
		const load = async () => { try { const v = await api( '/manage', key ); swap( () => draw( v ) ); } catch ( e ) { find.hidden = false; const x = $( '.fd-error', find ); x.textContent = e.message; x.hidden = false; } };
		const act = async ( path, body, el ) => { el && busy( el, true ); try { draw( await api( path, { ...key, ...body } ) ); } catch ( e ) { say( e.message ); el && busy( el, false ); $( '[data-say]', out )?.scrollIntoView( { block: 'center' } ); } };
		find.addEventListener( 'submit', ( e ) => { e.preventDefault(); key = read( find.elements.link.value ); if ( key ) load(); else { const x = $( '.fd-error', find ); x.textContent = 'That does not look like a full booking link. Copy it again from your email.'; x.hidden = false; } } );
		out.addEventListener( 'submit', ( e ) => {
			e.preventDefault(); const f = e.target, d = Object.fromEntries( new FormData( f ) );
			if ( f.matches( '[data-message]' ) ) act( '/manage/message', d, $( 'button', f ) );
			if ( f.matches( '[data-review]' ) ) act( '/manage/review', d, $( 'button', f ) );
		} );
		out.addEventListener( 'change', ( e ) => { const c = e.target.dataset.c; if ( c ) act( '/manage/consent', { purpose: c, granted: e.target.checked } ); } );
		out.addEventListener( 'click', ( e ) => {
			const c = e.target.closest( '[data-cancel]' );
			if ( ! c ) return;
			if ( c.dataset.sure ) act( '/manage/cancel', {}, c ); else { c.dataset.sure = 1; c.textContent = 'Yes, cancel this booking'; c.classList.add( 'is-sure' ); }
		} );
		const start = () => { key = read( location.hash ); if ( key ) load(); };
		addEventListener( 'hashchange', start ); start();
	} );

	/* ---- List your practice ---- */
	$$( '[data-fd="join"]' ).forEach( ( form ) => form.addEventListener( 'submit', async ( e ) => {
		e.preventDefault(); const b = $( 'button', form ); busy( b, true );
		try { await api( '/join', Object.fromEntries( new FormData( form ) ) ); swap( () => ( form.innerHTML = '<h2>Sent for checking</h2><p>We will email you when the listing is live, or if we need anything else.</p>' ) ); }
		catch ( err ) { fail( form, err ); busy( b, false ); }
	} ) );
} )();
