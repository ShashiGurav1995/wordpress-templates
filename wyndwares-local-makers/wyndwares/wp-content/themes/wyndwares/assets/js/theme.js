/**
 * Wyndwares theme behaviour: menu, filter drawer, sort, gallery,
 * compare tray, fee calculator and toasts. Form behaviour for the
 * marketplace itself lives in the Wyndwares Core plugin (core.js).
 */
( function () {
	'use strict';

	var cfg = window.WyndData || {};
	var t = cfg.i18n || {};
	var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	function $( sel, root ) {
		return ( root || document ).querySelector( sel );
	}
	function each( sel, root, fn ) {
		Array.prototype.forEach.call( ( root || document ).querySelectorAll( sel ), fn );
	}

	/* Toasts --------------------------------------------------------- */
	var toastTimer;
	function toast( msg ) {
		if ( ! msg ) {
			return;
		}
		var el = $( '.toast' );
		if ( ! el ) {
			el = document.createElement( 'div' );
			el.className = 'toast';
			el.setAttribute( 'role', 'status' );
			document.body.appendChild( el );
		}
		el.textContent = msg;
		el.hidden = false;
		clearTimeout( toastTimer );
		toastTimer = setTimeout( function () {
			el.hidden = true;
		}, 2600 );
	}
	document.addEventListener( 'wynd:saved', function ( e ) {
		toast( e.detail && e.detail.message );
	} );
	document.addEventListener( 'wynd:error', function ( e ) {
		toast( e.detail && e.detail.message );
	} );

	/* Mobile menu ---------------------------------------------------- */
	var navBtn = $( '[data-nav-toggle]' );
	var nav = $( '[data-nav]' );
	if ( navBtn && nav ) {
		navBtn.addEventListener( 'click', function () {
			var open = ! nav.classList.contains( 'is-open' );
			nav.classList.toggle( 'is-open', open );
			navBtn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		} );
		document.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key && nav.classList.contains( 'is-open' ) ) {
				nav.classList.remove( 'is-open' );
				navBtn.setAttribute( 'aria-expanded', 'false' );
				navBtn.focus();
			}
		} );
	}

	/* Filter drawer (small screens) ---------------------------------- */
	var rail = $( '[data-rail]' );
	var railOpener = null;
	var scrim = null;
	function closeRail() {
		if ( ! rail || ! rail.classList.contains( 'is-open' ) ) {
			return;
		}
		rail.classList.remove( 'is-open' );
		document.body.style.overflow = '';
		if ( scrim ) {
			scrim.remove();
			scrim = null;
		}
		if ( railOpener ) {
			railOpener.focus();
		}
	}
	if ( rail ) {
		each( '[data-rail-open]', document, function ( btn ) {
			btn.addEventListener( 'click', function () {
				railOpener = btn;
				rail.classList.add( 'is-open' );
				document.body.style.overflow = 'hidden';
				scrim = document.createElement( 'div' );
				scrim.className = 'rail-scrim';
				scrim.addEventListener( 'click', closeRail );
				document.body.appendChild( scrim );
				var first = rail.querySelector( 'input, select, button' );
				if ( first ) {
					first.focus();
				}
			} );
		} );
		each( '[data-rail-close]', rail, function ( btn ) {
			btn.addEventListener( 'click', closeRail );
		} );
		document.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key ) {
				closeRail();
			}
		} );
		// Drop empty fields so result URLs stay short and shareable.
		rail.addEventListener( 'submit', function () {
			each( 'input, select', rail, function ( el ) {
				if ( ( 'radio' !== el.type && 'checkbox' !== el.type && '' === el.value ) || ( 'radio' === el.type && el.checked && '' === el.value ) ) {
					el.disabled = true;
				}
			} );
		} );
	}

	/* Sort auto-submit ------------------------------------------------ */
	each( 'form[data-autosubmit] select', document, function ( sel ) {
		sel.addEventListener( 'change', function () {
			sel.form.submit();
		} );
	} );

	/* Listing gallery ------------------------------------------------- */
	each( '[data-gallery]', document, function ( g ) {
		var main = $( '[data-gallery-main]', g );
		if ( ! main ) {
			return;
		}
		each( '.lgallery__thumb', g, function ( th ) {
			th.addEventListener( 'click', function () {
				main.src = th.getAttribute( 'data-full' );
				var ss = th.getAttribute( 'data-srcset' );
				if ( ss ) {
					main.srcset = ss;
				} else {
					main.removeAttribute( 'srcset' );
				}
				each( '.lgallery__thumb', g, function ( o ) {
					o.classList.toggle( 'is-current', o === th );
					o.setAttribute( 'aria-current', o === th ? 'true' : 'false' );
				} );
			} );
		} );
	} );

	/* Compare tray ---------------------------------------------------- */
	var KEY = 'wyndCompare';
	var MAX = 3;
	var tray = $( '[data-compare-tray]' );

	function load() {
		try {
			var v = JSON.parse( window.localStorage.getItem( KEY ) || '[]' );
			return Array.isArray( v ) ? v.slice( 0, MAX ) : [];
		} catch ( e ) {
			return [];
		}
	}
	function store( list ) {
		try {
			window.localStorage.setItem( KEY, JSON.stringify( list.slice( 0, MAX ) ) );
		} catch ( e ) {}
	}
	function has( list, id ) {
		return list.some( function ( x ) {
			return String( x.id ) === String( id );
		} );
	}
	function compareHref( list ) {
		var base = cfg.compareUrl || '/compare/';
		var ids = list.map( function ( x ) {
			return x.id;
		} ).join( ',' );
		return ids ? base + ( base.indexOf( '?' ) > -1 ? '&' : '?' ) + 'ids=' + ids : base;
	}
	function render() {
		var list = load();
		each( '[data-compare-toggle]', document, function ( b ) {
			b.setAttribute( 'aria-pressed', has( list, b.getAttribute( 'data-compare-toggle' ) ) ? 'true' : 'false' );
		} );
		if ( ! tray ) {
			return;
		}
		tray.hidden = ! list.length;
		document.body.classList.toggle( 'has-tray', !! list.length );
		$( '[data-compare-count]', tray ).textContent = list.length;
		var ul = $( '[data-compare-list]', tray );
		ul.innerHTML = '';
		list.forEach( function ( x ) {
			var li = document.createElement( 'li' );
			var span = document.createElement( 'span' );
			span.textContent = x.title;
			var rm = document.createElement( 'button' );
			rm.type = 'button';
			rm.setAttribute( 'aria-label', ( t.clear || 'Remove' ) + ': ' + x.title );
			rm.innerHTML = '<svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6L6 18"/></svg>';
			rm.addEventListener( 'click', function () {
				toggle( x.id, x.title );
			} );
			li.appendChild( span );
			li.appendChild( rm );
			ul.appendChild( li );
		} );
		var go = $( '[data-compare-go]', tray );
		go.href = compareHref( list );
		go.setAttribute( 'aria-disabled', list.length < 2 ? 'true' : 'false' );
	}
	function toggle( id, title ) {
		var list = load();
		if ( has( list, id ) ) {
			list = list.filter( function ( x ) {
				return String( x.id ) !== String( id );
			} );
		} else {
			if ( list.length >= MAX ) {
				toast( t.compareMax );
				return;
			}
			list.push( { id: parseInt( id, 10 ), title: title } );
		}
		store( list );
		render();
	}

	// A compare checkbox under every listing card.
	each( '.wynd-lcard[data-compare-id]', document, function ( card ) {
		var body = $( '.wynd-lcard__body', card );
		if ( ! body ) {
			return;
		}
		var titleEl = $( '.wynd-lcard__title', card );
		var b = document.createElement( 'button' );
		b.type = 'button';
		b.className = 'lcard-compare';
		b.textContent = t.compare || 'Compare';
		b.setAttribute( 'data-compare-toggle', card.getAttribute( 'data-compare-id' ) );
		b.setAttribute( 'data-compare-title', titleEl ? titleEl.textContent.trim() : '' );
		body.appendChild( b );
	} );
	document.addEventListener( 'click', function ( e ) {
		var b = e.target.closest && e.target.closest( '[data-compare-toggle]' );
		if ( b ) {
			e.preventDefault();
			toggle( b.getAttribute( 'data-compare-toggle' ), b.getAttribute( 'data-compare-title' ) || '' );
		}
	} );
	if ( tray ) {
		$( '[data-compare-clear]', tray ).addEventListener( 'click', function () {
			store( [] );
			render();
		} );
		$( '[data-compare-go]', tray ).addEventListener( 'click', function ( e ) {
			if ( load().length < 2 ) {
				e.preventDefault();
				toast( t.compareMin );
			}
		} );
	}
	// On the compare page, "Remove" drops a column.
	each( '[data-compare-remove]', document, function ( b ) {
		b.addEventListener( 'click', function () {
			var id = b.getAttribute( 'data-compare-remove' );
			var list = load().filter( function ( x ) {
				return String( x.id ) !== String( id );
			} );
			store( list );
			var keep = new URLSearchParams( window.location.search ).get( 'ids' ) || '';
			keep = keep.split( ',' ).filter( function ( x ) {
				return x && x !== id;
			} );
			window.location.href = keep.length ? ( cfg.compareUrl || '' ) + ( ( cfg.compareUrl || '' ).indexOf( '?' ) > -1 ? '&' : '?' ) + 'ids=' + keep.join( ',' ) : ( cfg.compareUrl || window.location.pathname );
		} );
	} );
	window.addEventListener( 'storage', function ( e ) {
		if ( KEY === e.key ) {
			render();
		}
	} );
	render();

	/* Fee calculator -------------------------------------------------- */
	each( '[data-fee-calc]', document, function ( box ) {
		var input = $( '[data-calc-input]', box );
		var cur = box.getAttribute( 'data-currency' ) || '£';
		var fee = parseFloat( box.getAttribute( 'data-fee' ) ) || 0;
		var sFee = parseFloat( box.getAttribute( 'data-studio-fee' ) ) || 0;
		var sPct = parseFloat( box.getAttribute( 'data-studio-pct' ) ) || 0;
		function m( n ) {
			return cur + ( Math.round( n * 100 ) / 100 ).toFixed( 2 );
		}
		function update() {
			var sales = parseFloat( input.value ) || 0;
			var a = sales * fee / 100;
			var b = sFee + sales * sPct / 100;
			$( '[data-calc-sales]', box ).textContent = m( sales );
			$( '[data-calc-starter]', box ).textContent = m( a );
			$( '[data-calc-studio]', box ).textContent = m( b );
			var verdict = $( '[data-calc-verdict]', box );
			if ( Math.abs( a - b ) < 0.005 ) {
				verdict.textContent = t.calcSame || 'Both plans cost the same.';
			} else if ( a < b ) {
				verdict.textContent = ( t.calcStarter || 'Starter is cheaper for you, by %s a month.' ).replace( '%s', m( b - a ) );
			} else {
				verdict.textContent = ( t.calcStudio || 'Studio saves you %s a month.' ).replace( '%s', m( a - b ) );
			}
		}
		input.addEventListener( 'input', update );
		update();
	} );

	/* Smooth in-page jumps, unless reduced motion ---------------------- */
	if ( ! reduce ) {
		document.documentElement.style.scrollBehavior = 'smooth';
	}
}() );

/* Re-enable filter fields when the page comes back from the back/forward cache. */
window.addEventListener( 'pageshow', function () {
	Array.prototype.forEach.call( document.querySelectorAll( '[data-rail] [disabled]' ), function ( el ) {
		el.disabled = false;
	} );
} );
