/* Frontdesk Care: staff workspace. */
( () => {
	document.querySelectorAll( '[data-fd-workspace]' ).forEach( ( root ) => {
		const cfg = JSON.parse( root.dataset.fdWorkspace );
		const esc = ( s ) => String( s ?? '' ).replace( /[&<>"']/g, ( c ) => ( { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ c ] ) );
		const $ = ( s ) => root.querySelector( s );
		const api = async ( path, body ) => {
			const u = cfg.api + path;
			const r = await fetch( u, { method: body ? 'POST' : 'GET', headers: { 'X-WP-Nonce': cfg.nonce, 'Content-Type': 'application/json' }, body: body && JSON.stringify( body ), credentials: 'same-origin' } );
			const d = await r.json().catch( () => ( {} ) );
			if ( ! r.ok ) throw Error( r.status === 403 ? 'You were signed out. Refresh the page and sign in again.' : d.message || 'That did not work. Try again.' );
			return d;
		};
		const views = [ [ 'requests', 'Requests', 'requested' ], [ 'schedule', 'Schedule', 'today' ], [ 'messages', 'Messages', 'unread' ], [ 'all', 'All bookings' ] ];
		if ( cfg.moderate ) views.push( [ 'reviews', 'Reviews', 'reviews' ] );
		if ( cfg.all ) views.push( [ 'log', 'Activity log' ] );
		let view = 'requests', open = 0, counts = {}, list = [];

		root.innerHTML = `<div class="fd-ws__bar"><nav aria-label="Workspace"></nav><p class="fd-ws__links"><a href="${ esc( cfg.listings ) }">Listings</a>${ cfg.settings ? `<a href="${ esc( cfg.settings ) }">Settings</a>` : '' }</p></div><p class="fd-error" role="alert" hidden></p><div class="fd-ws__main"><section class="fd-ws__list" aria-label="List"></section><section class="fd-ws__detail" aria-live="polite" aria-label="Details"></section></div>`;
		const oops = ( e ) => { const n = $( '.fd-error' ); n.textContent = e ? e.message : ''; n.hidden = ! e; };
		const nav = () => ( $( 'nav' ).innerHTML = views.map( ( [ k, l, c ] ) => `<button type="button" data-v="${ k }" ${ k === view ? 'aria-current="page"' : '' }>${ l }${ c && counts[ c ] ? ` <b>${ counts[ c ] }</b>` : '' }</button>` ).join( '' ) );
		const empty = { requests: 'No one is waiting for a reply.', schedule: 'Nothing is confirmed from today on. Confirm a request to see it here.', messages: 'No conversations yet.', all: 'No bookings yet.', reviews: 'No reviews are waiting to be checked.', log: 'Nothing has happened yet.' };

		const row = ( b ) => `<li><button type="button" data-b="${ b.id }" class="is-${ b.status }" ${ b.id === open ? 'aria-current="true"' : '' }><span class="fd-ws__time">${ esc( b.time ) }</span><span class="fd-ws__who"><b>${ esc( b.name ) }</b>${ b.unread ? `<i class="fd-dot">${ b.unread } new</i>` : '' }<small>${ esc( b.title || b.with ) }</small></span><span class="fd-ws__st">${ esc( b.statusLabel ) }</span></button></li>`;
		const drawList = () => {
			const el = $( '.fd-ws__list' );
			if ( ! list.length ) { el.innerHTML = search() + `<p class="fd-ws__none">${ empty[ view ] }</p>`; return; }
			if ( view === 'reviews' ) { el.innerHTML = list.map( ( r ) => `<article class="fd-ws__review"><p><b>${ '★'.repeat( r.rating ) }${ '☆'.repeat( 5 - r.rating ) }</b> ${ esc( r.name ) } about ${ esc( r.provider ) }</p><p>${ esc( r.body ) }</p><p><button type="button" class="fd-btn" data-r="${ r.id }" data-d="publish">Publish</button> <button type="button" class="fd-link" data-r="${ r.id }" data-d="remove">Remove</button></p></article>` ).join( '' ); return; }
			if ( view === 'log' ) { el.innerHTML = '<ul class="fd-ws__log">' + list.map( ( l ) => `<li><time>${ esc( l.when ) }</time><b>${ esc( l.what ) }</b> ${ esc( l.detail ) } ${ l.who ? `<span>${ esc( l.who ) }</span>` : '' }</li>` ).join( '' ) + '</ul>'; return; }
			const days = {};
			list.forEach( ( b ) => ( days[ b.day ] = days[ b.day ] || [] ).push( b ) );
			el.innerHTML = search() + ( view === 'messages' || view === 'all' ? `<ul>${ list.map( row ).join( '' ) }</ul>` : Object.values( days ).map( ( bs ) => `<h3>${ esc( bs[ 0 ].when.replace( /,[^,]*$/, '' ) ) }</h3><ul>${ bs.map( row ).join( '' ) }</ul>` ).join( '' ) );
		};
		const search = () => ( view === 'all' ? `<form class="fd-ws__find" role="search"><label class="screen-reader-text" for="fd-ws-q">Find a booking</label><input id="fd-ws-q" name="q" type="search" placeholder="Name, email or reference"><button class="fd-btn fd-btn--quiet">Find</button></form>` : '' );

		const drawDetail = ( d ) => {
			const el = $( '.fd-ws__detail' );
			if ( ! d ) { el.innerHTML = [ 'reviews', 'log' ].includes( view ) ? '' : '<p class="fd-ws__none">Choose a booking to see its details.</p>'; root.classList.remove( 'has-open' ); return; }
			const b = d.booking;
			const does = { requested: [ [ 'confirmed', 'Confirm' ], [ 'declined', 'Decline' ] ], confirmed: [ [ 'completed', 'Mark completed' ], [ 'no_show', 'Did not come' ], [ 'cancelled', 'Cancel' ] ], no_show: [ [ 'completed', 'Mark completed' ] ], completed: [] }[ b.status ] || [];
			root.classList.add( 'has-open' );
			el.innerHTML = `<button type="button" class="fd-link fd-ws__back" data-close>Back to list</button><header><h2 tabindex="-1">${ esc( b.name ) }</h2><p class="fd-ws__badge is-${ b.status }">${ esc( b.statusLabel ) }</p></header>
				<dl class="fd-ws__facts"><div><dt>When</dt><dd>${ esc( b.when ) }, ${ b.minutes } min</dd></div><div><dt>For</dt><dd>${ esc( b.title || 'Not sure yet' ) }${ b.seats > 1 ? `, ${ b.seats } places` : '' }</dd></div><div><dt>With</dt><dd>${ esc( b.with ) }${ b.mode ? ', ' + esc( b.mode.toLowerCase() ) : '' }</dd></div><div><dt>Who is it for</dt><dd>${ esc( b.forWhom ) }</dd></div><div><dt>Contact</dt><dd><a href="mailto:${ esc( b.email ) }">${ esc( b.email ) }</a>${ b.phone ? `<br><a href="tel:${ esc( b.phone ) }">${ esc( b.phone ) }</a>` : '' }</dd></div><div><dt>Reference</dt><dd>${ esc( b.ref ) }</dd></div></dl>
				${ does.length ? `<p class="fd-ws__do">${ does.map( ( [ s, l ], i ) => `<button type="button" class="${ i ? 'fd-btn fd-btn--quiet' : 'fd-btn' }" data-s="${ s }">${ l }</button>` ).join( '' ) }</p>` : '' }
				<section><h3>Health details</h3>${ d.health ? ( d.intake.length ? `<dl class="fd-ws__intake">${ d.intake.map( ( q ) => `<div><dt>${ esc( q.label ) }</dt><dd>${ esc( q.answer ) }</dd></div>` ).join( '' ) }</dl>` : '<p>They agreed to share but left the questions blank.</p>' ) : '<p>Not shared. Ask at the visit, not by email.</p>' }</section>
				<section><h3>Messages</h3><ul class="fd-chat">${ d.messages.map( ( m ) => `<li class="is-${ m.from === 'staff' ? 'mine' : 'theirs' }"><p>${ esc( m.body ) }</p><time>${ esc( m.when ) }${ m.from === 'staff' && m.read ? ', read' : '' }</time></li>` ).join( '' ) || '<li class="is-none">No messages yet.</li>' }</ul><form data-msg><label for="fd-ws-m">Reply</label><textarea id="fd-ws-m" name="body" rows="3" required></textarea><button class="fd-btn">Send message</button></form></section>
				<div class="fd-ws__two"><section><h3>Consent</h3><ul class="fd-plain">${ d.consents.map( ( c ) => `<li><b>${ esc( c.label ) }</b><span>${ c.granted ? 'Yes' : 'No' }, v${ c.version }, ${ esc( c.when ) }</span></li>` ).join( '' ) }</ul></section>
				<section><h3>Reminders</h3><ul class="fd-plain">${ d.reminders.map( ( r ) => `<li><b>${ esc( r.label ) }</b><span>${ { waiting: esc( r.when ), sent: 'Sent', stopped: 'Stopped', failed: 'Could not send' }[ r.status ] || '' }</span></li>` ).join( '' ) || '<li>None</li>' }</ul></section></div>
				<details><summary>Activity on this booking</summary><ul class="fd-ws__log">${ d.log.map( ( l ) => `<li><time>${ esc( l.when ) }</time><b>${ esc( l.what ) }</b> ${ esc( l.detail ) } ${ l.who ? `<span>${ esc( l.who ) }</span>` : '' }</li>` ).join( '' ) }</ul></details>`;
		};
		const refresh = async ( keep ) => {
			try {
				counts = await api( '/staff/overview' ); nav();
				if ( view === 'reviews' ) list = ( await api( '/staff/reviews' ) ).reviews;
				else if ( view === 'log' ) list = ( await api( '/staff/log' ) ).log;
				else list = ( await api( '/staff/bookings?view=' + view ) ).bookings;
				if ( ! keep ) { open = 0; if ( list[ 0 ] && list[ 0 ].ref && matchMedia( '(min-width: 900px)' ).matches ) { open = list[ 0 ].id; drawDetail( await api( '/staff/bookings/' + open ) ); } else drawDetail( null ); }
				drawList(); oops();
			} catch ( e ) { oops( e ); }
		};
		root.addEventListener( 'click', async ( e ) => {
			const t = e.target.closest( 'button' ); if ( ! t || ! root.contains( t ) ) return;
			try {
				if ( t.dataset.v ) { view = t.dataset.v; list = []; await refresh(); }
				if ( t.dataset.b ) { open = Number( t.dataset.b ); drawDetail( await api( '/staff/bookings/' + open ) ); drawList(); $( '.fd-ws__detail h2' ).focus( { preventScroll: true } ); counts = await api( '/staff/overview' ); nav(); }
				if ( t.dataset.close !== undefined ) { open = 0; drawDetail( null ); drawList(); }
				if ( t.dataset.s ) { t.disabled = true; drawDetail( await api( `/staff/bookings/${ open }/status`, { status: t.dataset.s } ) ); await refresh( true ); }
				if ( t.dataset.r ) { t.disabled = true; await api( '/staff/reviews/' + t.dataset.r, { decision: t.dataset.d } ); await refresh( true ); }
			} catch ( err ) { oops( err ); t.disabled = false; }
		} );
		root.addEventListener( 'submit', async ( e ) => {
			e.preventDefault(); const f = e.target;
			try {
				if ( f.matches( '[data-msg]' ) ) { f.querySelector( 'button' ).disabled = true; drawDetail( await api( `/staff/bookings/${ open }/message`, { body: f.elements.body.value } ) ); }
				if ( f.matches( '.fd-ws__find' ) ) { const q = f.elements.q.value; list = ( await api( '/staff/bookings?view=all&q=' + encodeURIComponent( q ) ) ).bookings; drawList(); $( '#fd-ws-q' ).value = q; }
			} catch ( err ) { oops( err ); }
		} );
		nav(); refresh();
		setInterval( () => { if ( ! document.hidden && ! root.contains( document.activeElement ) ) refresh( true ); }, 60000 );
	} );
} )();
