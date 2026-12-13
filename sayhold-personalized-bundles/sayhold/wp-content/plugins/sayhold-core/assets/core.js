/**
 * Sayhold core: personaliser preview and price, character counters, compare tray, session slot picker.
 * No dependencies.
 */
( function () {
	'use strict';

	var cfg = window.sayholdCore || { currency: '$', compareUrl: '', compareMax: 3, i18n: {} };
	var t = function ( k, fallback ) {
		return ( cfg.i18n && cfg.i18n[ k ] ) || fallback;
	};

	function money( n ) {
		var v = Math.round( n * 100 ) / 100;
		return cfg.currency + ( v % 1 === 0 ? v.toFixed( 0 ) : v.toFixed( 2 ) );
	}

	function ready( fn ) {
		if ( document.readyState !== 'loading' ) {
			fn();
		} else {
			document.addEventListener( 'DOMContentLoaded', fn );
		}
	}

	/* Personaliser ---------------------------------------------------- */

	function initPersonaliser( root ) {
		var form = root.closest( 'form' ) || document;
		var preview = document.querySelector( '[data-sh-preview]' );
		var base = parseFloat( root.getAttribute( 'data-base' ) ) || 0;
		var totalEl = root.querySelector( '[data-sh-total]' );
		var shipEl = root.querySelector( '[data-sh-shipby]' );
		var qtyEl = form.querySelector ? form.querySelector( 'input.qty' ) : null;
		var defaults = {};

		if ( preview ) {
			preview.querySelectorAll( '[data-sh-out]' ).forEach( function ( el ) {
				defaults[ el.getAttribute( 'data-sh-out' ) ] = el.textContent;
			} );
		}

		function out( key, value ) {
			if ( ! preview ) {
				return;
			}
			preview.querySelectorAll( '[data-sh-out="' + key + '"]' ).forEach( function ( el ) {
				el.textContent = value !== '' ? value : ( defaults[ key ] || '' );
			} );
		}

		function syncText( input ) {
			var key = input.getAttribute( 'data-sh-in' );
			if ( key === 'format' ) {
				if ( ! input.checked ) {
					return;
				}
				out( 'format', input.getAttribute( 'data-label' ) || '' );
				var iconHolder = preview && preview.querySelector( '[data-sh-out="format-icon"]' );
				var svg = input.parentNode.querySelector( 'svg' );
				if ( iconHolder && svg ) {
					var old = iconHolder.querySelector( 'svg' );
					var copy = svg.cloneNode( true );
					if ( old ) {
						iconHolder.replaceChild( copy, old );
					} else {
						iconHolder.insertBefore( copy, iconHolder.firstChild );
					}
				}
				if ( preview ) {
					preview.setAttribute( 'data-format', input.value );
				}
				return;
			}
			out( key, input.value.trim() );
		}

		function syncCount( input ) {
			var c = root.querySelector( '[data-sh-count="' + input.id + '"]' );
			if ( c && input.maxLength > 0 ) {
				c.textContent = input.value.length + '/' + input.maxLength;
				c.classList.toggle( 'is-near', input.value.length >= input.maxLength * 0.9 );
			}
		}

		function recalc() {
			var extra = 0;
			root.querySelectorAll( 'input[data-price]' ).forEach( function ( el ) {
				if ( el.checked ) {
					extra += parseFloat( el.getAttribute( 'data-price' ) ) || 0;
				}
			} );
			var qty = qtyEl ? Math.max( 1, parseInt( qtyEl.value, 10 ) || 1 ) : 1;
			if ( totalEl ) {
				totalEl.textContent = money( ( base + extra ) * qty ) + ( qty > 1 ? ' (' + qty + ' × ' + money( base + extra ) + ')' : '' );
			}
			var rush = root.querySelector( '[data-sh-rush]' );
			if ( shipEl ) {
				shipEl.textContent = rush && rush.checked ? root.getAttribute( 'data-shipby-rush' ) : root.getAttribute( 'data-shipby' );
			}
			var finish = root.querySelector( 'input[name="sh_finish"]:checked' );
			if ( preview && finish ) {
				preview.setAttribute( 'data-finish', finish.getAttribute( 'data-finish' ) || '' );
			}
		}

		root.addEventListener( 'input', function ( e ) {
			var el = e.target;
			if ( el.hasAttribute( 'data-sh-in' ) ) {
				syncText( el );
			}
			if ( el.id ) {
				syncCount( el );
			}
		} );
		root.addEventListener( 'change', function ( e ) {
			if ( e.target.hasAttribute( 'data-sh-in' ) ) {
				syncText( e.target );
			}
			recalc();
		} );
		if ( qtyEl ) {
			qtyEl.addEventListener( 'input', recalc );
			qtyEl.addEventListener( 'change', recalc );
		}

		root.querySelectorAll( '[data-sh-in]' ).forEach( function ( el ) {
			if ( el.type === 'radio' ) {
				if ( el.checked ) {
					syncText( el );
				}
			} else if ( el.value ) {
				syncText( el );
			}
			if ( el.id ) {
				syncCount( el );
			}
		} );
		recalc();
	}

	/* Compare tray ---------------------------------------------------- */

	var KEY = 'sayholdCompare';

	function readList() {
		try {
			var v = JSON.parse( window.localStorage.getItem( KEY ) || '[]' );
			return Array.isArray( v ) ? v.filter( function ( x ) {
				return x && x.id;
			} ) : [];
		} catch ( e ) {
			return [];
		}
	}

	function saveList( list ) {
		try {
			window.localStorage.setItem( KEY, JSON.stringify( list ) );
		} catch ( e ) {}
	}

	var tray;

	function renderTray() {
		var list = readList();
		document.querySelectorAll( '[data-sh-compare]' ).forEach( function ( btn ) {
			var on = list.some( function ( x ) {
				return String( x.id ) === btn.getAttribute( 'data-sh-compare' );
			} );
			btn.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
			btn.classList.toggle( 'is-on', on );
		} );
		if ( ! cfg.compareUrl ) {
			return;
		}
		if ( ! tray ) {
			tray = document.createElement( 'aside' );
			tray.className = 'sh-tray';
			tray.setAttribute( 'aria-label', t( 'tray', 'Pieces to compare' ) );
			document.body.appendChild( tray );
		}
		if ( ! list.length || document.querySelector( '.sh-compare' ) ) {
			tray.hidden = true;
			return;
		}
		tray.hidden = false;
		tray.innerHTML = '';
		var ul = document.createElement( 'ul' );
		ul.className = 'sh-tray__list';
		list.forEach( function ( x ) {
			var li = document.createElement( 'li' );
			var name = document.createElement( 'span' );
			name.textContent = x.name;
			var rm = document.createElement( 'button' );
			rm.type = 'button';
			rm.className = 'sh-tray__rm';
			rm.setAttribute( 'aria-label', t( 'remove', 'Remove' ) + ' ' + x.name );
			rm.textContent = '×';
			rm.addEventListener( 'click', function () {
				saveList( readList().filter( function ( y ) {
					return String( y.id ) !== String( x.id );
				} ) );
				renderTray();
			} );
			li.appendChild( name );
			li.appendChild( rm );
			ul.appendChild( li );
		} );
		var go = document.createElement( 'a' );
		go.className = 'sh-btn sh-tray__go';
		var sep = cfg.compareUrl.indexOf( '?' ) === -1 ? '?' : '&';
		go.href = cfg.compareUrl + sep + 'ids=' + list.map( function ( x ) {
			return x.id;
		} ).join( ',' );
		go.textContent = t( 'compareNow', 'Compare now' ) + ' (' + list.length + ')';
		var clear = document.createElement( 'button' );
		clear.type = 'button';
		clear.className = 'sh-tray__clear';
		clear.textContent = t( 'clear', 'Clear' );
		clear.addEventListener( 'click', function () {
			saveList( [] );
			renderTray();
		} );
		tray.appendChild( ul );
		tray.appendChild( go );
		tray.appendChild( clear );
	}

	function initCompare() {
		document.addEventListener( 'click', function ( e ) {
			var btn = e.target.closest ? e.target.closest( '[data-sh-compare]' ) : null;
			if ( ! btn ) {
				return;
			}
			e.preventDefault();
			var id = btn.getAttribute( 'data-sh-compare' );
			var list = readList();
			var idx = -1;
			list.forEach( function ( x, i ) {
				if ( String( x.id ) === id ) {
					idx = i;
				}
			} );
			if ( idx > -1 ) {
				list.splice( idx, 1 );
			} else {
				if ( list.length >= ( cfg.compareMax || 3 ) ) {
					window.alert( t( 'compareFull', 'You can compare up to 3 pieces.' ) );
					return;
				}
				list.push( { id: id, name: btn.getAttribute( 'data-name' ) || id } );
			}
			saveList( list );
			renderTray();
		} );
		// On the compare page, remember what is shown so the buttons stay in step.
		var page = document.querySelector( '.sh-compare[data-ids]' );
		if ( page ) {
			var ids = ( page.getAttribute( 'data-ids' ) || '' ).split( ',' ).filter( Boolean );
			var names = {};
			readList().forEach( function ( x ) {
				names[ x.id ] = x.name;
			} );
			page.querySelectorAll( '[data-sh-name]' ).forEach( function ( el ) {
				names[ el.getAttribute( 'data-sh-name' ) ] = el.textContent.trim();
			} );
			saveList( ids.map( function ( id ) {
				return { id: id, name: names[ id ] || id };
			} ) );
		}
		renderTray();
	}

	/* Session slot picker -------------------------------------------- */

	function initBooking( form ) {
		var slots = {};
		try {
			slots = JSON.parse( form.getAttribute( 'data-slots' ) || '{}' );
		} catch ( e ) {}
		var holder = form.querySelector( '[data-sh-times]' );
		if ( ! holder ) {
			return;
		}
		function label( hm ) {
			var p = hm.split( ':' );
			var h = parseInt( p[ 0 ], 10 );
			var ap = h >= 12 ? 'pm' : 'am';
			var h12 = h % 12 || 12;
			return h12 + ':' + p[ 1 ] + ' ' + ap;
		}
		function draw( date ) {
			var times = slots[ date ] || [];
			holder.innerHTML = '';
			if ( ! times.length ) {
				var p = document.createElement( 'p' );
				p.className = 'sh-hint';
				p.textContent = t( 'noTimes', 'No times left on this day.' );
				holder.appendChild( p );
				return;
			}
			times.forEach( function ( hm, i ) {
				var l = document.createElement( 'label' );
				l.className = 'sh-time';
				var r = document.createElement( 'input' );
				r.type = 'radio';
				r.name = 'sh_time';
				r.value = hm;
				r.required = true;
				r.checked = i === 0;
				var s = document.createElement( 'span' );
				s.textContent = label( hm );
				l.appendChild( r );
				l.appendChild( s );
				holder.appendChild( l );
			} );
		}
		form.addEventListener( 'change', function ( e ) {
			if ( e.target.name === 'sh_date' ) {
				draw( e.target.value );
			}
		} );
	}

	ready( function () {
		document.querySelectorAll( '[data-sh-personaliser]' ).forEach( initPersonaliser );
		document.querySelectorAll( '[data-sh-booking]' ).forEach( initBooking );
		initCompare();
	} );
} )();
