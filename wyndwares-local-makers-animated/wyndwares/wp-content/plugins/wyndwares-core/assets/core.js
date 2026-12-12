/**
 * Wyndwares Core: behaviour for the plugin's own markup.
 * Works with any theme; no dependencies.
 *
 * Fires `wynd:saved` on document after a save toggle ({ id, saved }).
 */
( function () {
	'use strict';

	var cfg = window.WyndCore || {};
	var t = cfg.i18n || {};

	function money( n ) {
		return ( cfg.currency || '£' ) + ( Math.round( n * 100 ) / 100 ).toFixed( 2 );
	}

	function each( sel, root, fn ) {
		Array.prototype.forEach.call( ( root || document ).querySelectorAll( sel ), fn );
	}

	/* Request / booking form: running total and delivery address. */
	each( '[data-wynd-request]', document, function ( form ) {
		var price = parseFloat( form.getAttribute( 'data-price' ) ) || 0;
		var out = form.querySelector( '[data-wynd-total]' );
		var addr = form.querySelector( '[data-wynd-address]' );
		var qty = form.querySelector( 'input[name="qty"]' );

		function update() {
			var q = qty ? Math.max( 1, parseInt( qty.value, 10 ) || 1 ) : 1;
			var f = form.querySelector( 'input[name="fulfil"]:checked' );
			var fee = f ? parseFloat( f.getAttribute( 'data-fee' ) ) || 0 : 0;
			if ( out ) {
				out.textContent = money( price * q + fee );
			}
			if ( addr ) {
				var needs = !! f && ( 'delivery' === f.value || 'post' === f.value );
				addr.hidden = ! needs;
				var ta = addr.querySelector( 'textarea' );
				if ( ta ) {
					ta.required = needs;
				}
			}
		}
		form.addEventListener( 'change', update );
		form.addEventListener( 'input', update );
		update();
	} );

	/* Listing editor: show the fields that fit the listing kind. */
	each( '[data-wynd-editor]', document, function ( form ) {
		function kind() {
			var r = form.querySelector( 'input[name="kind"]:checked' );
			return r ? r.value : 'product';
		}
		function update() {
			var k = kind();
			each( '[data-show-kind]', form, function ( el ) {
				var on = el.getAttribute( 'data-show-kind' ).split( /\s+/ ).indexOf( k ) > -1;
				el.hidden = ! on;
			} );
			each( '[data-hide-kind]', form, function ( el ) {
				var off = el.getAttribute( 'data-hide-kind' ).split( /\s+/ ).indexOf( k ) > -1;
				el.hidden = off;
			} );
		}
		form.addEventListener( 'change', function ( e ) {
			if ( 'kind' === e.target.name ) {
				update();
			}
		} );
		update();
	} );

	/* Sign-up: maker fields only for makers. */
	each( '[data-wynd-signup]', document, function ( form ) {
		var box = form.querySelector( '[data-wynd-maker-fields]' );
		if ( ! box ) {
			return;
		}
		function update() {
			var r = form.querySelector( 'input[name="role"]:checked' );
			var maker = r && 'maker' === r.value;
			box.hidden = ! maker;
			each( 'input[name="shop"], input[name="pledge"]', box, function ( el ) {
				el.required = maker;
			} );
		}
		form.addEventListener( 'change', update );
		update();
	} );

	/* Photo previews before upload. */
	each( 'input[data-wynd-preview]', document, function ( input ) {
		var scope = input.closest( 'fieldset, form' ) || document;
		var out = scope.querySelector( '[data-wynd-preview-out]' );
		if ( ! out || ! window.URL ) {
			return;
		}
		input.addEventListener( 'change', function () {
			out.innerHTML = '';
			Array.prototype.slice.call( input.files || [], 0, 6 ).forEach( function ( f ) {
				if ( ! /^image\//.test( f.type ) ) {
					return;
				}
				var img = document.createElement( 'img' );
				img.alt = '';
				img.src = URL.createObjectURL( f );
				img.onload = function () {
					URL.revokeObjectURL( img.src );
				};
				out.appendChild( img );
			} );
		} );
	} );

	/* Confirm before destructive actions. */
	document.addEventListener( 'submit', function ( e ) {
		var msg = e.target.getAttribute && e.target.getAttribute( 'data-wynd-confirm' );
		if ( msg && ! window.confirm( msg ) ) {
			e.preventDefault();
		}
	}, true );
	document.addEventListener( 'click', function ( e ) {
		var el = e.target.closest && e.target.closest( 'a[data-wynd-confirm], button[data-wynd-confirm]' );
		if ( el && ! window.confirm( el.getAttribute( 'data-wynd-confirm' ) ) ) {
			e.preventDefault();
		}
	} );

	/* Save (heart) toggle. */
	document.addEventListener( 'click', function ( e ) {
		var btn = e.target.closest && e.target.closest( '[data-wynd-save]' );
		if ( ! btn || ! cfg.ajaxUrl ) {
			return;
		}
		e.preventDefault();
		if ( btn.classList.contains( 'is-busy' ) ) {
			return;
		}
		var id = btn.getAttribute( 'data-wynd-save' );
		var body = new FormData();
		body.append( 'action', 'wynd_save' );
		body.append( 'nonce', cfg.saveNonce || '' );
		body.append( 'id', id );
		body.append( 'ref', window.location.href );
		btn.classList.add( 'is-busy' );
		fetch( cfg.ajaxUrl, { method: 'POST', body: body, credentials: 'same-origin' } )
			.then( function ( r ) {
				return r.json();
			} )
			.then( function ( res ) {
				btn.classList.remove( 'is-busy' );
				if ( res && res.success ) {
					var saved = !! res.data.saved;
					each( '[data-wynd-save="' + id + '"]', document, function ( b ) {
						b.classList.toggle( 'is-saved', saved );
						b.setAttribute( 'aria-pressed', saved ? 'true' : 'false' );
						var label = b.getAttribute( 'aria-label' ) || '';
						var name = label.indexOf( ': ' ) > -1 ? label.slice( label.indexOf( ': ' ) + 2 ) : '';
						b.setAttribute( 'aria-label', ( saved ? t.unsave : t.save ) + ( name ? ': ' + name : '' ) );
					} );
					document.dispatchEvent( new CustomEvent( 'wynd:saved', { detail: { id: id, saved: saved, message: saved ? t.saved : t.gone } } ) );
				} else if ( res && res.data && res.data.login ) {
					window.location.href = res.data.login;
				} else {
					document.dispatchEvent( new CustomEvent( 'wynd:error', { detail: { message: t.error } } ) );
				}
			} )
			.catch( function () {
				btn.classList.remove( 'is-busy' );
				document.dispatchEvent( new CustomEvent( 'wynd:error', { detail: { message: t.error } } ) );
			} );
	} );

	/* Conversations open at the latest message. */
	each( '.wynd-thread__msgs', document, function ( list ) {
		list.scrollTop = list.scrollHeight;
	} );
}() );
