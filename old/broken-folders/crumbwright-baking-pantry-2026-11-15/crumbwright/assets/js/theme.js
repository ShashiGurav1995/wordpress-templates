/**
 * Crumbwright front-end behaviour. No dependencies; every feature degrades to plain links/forms.
 */
( function () {
	'use strict';

	var data = window.CrumbwrightData || { compareUrl: '/compare/', compareMax: 4, i18n: {} };
	var i18n = data.i18n || {};
	var KEY = 'cwCompare';

	/* ---------- Mobile category bar ---------- */
	var navToggle = document.querySelector( '.cw-nav-toggle' );
	var catbar = document.getElementById( 'cw-catbar' );
	if ( navToggle && catbar ) {
		navToggle.addEventListener( 'click', function () {
			var open = catbar.classList.toggle( 'is-open' );
			navToggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		} );
	}

	/* ---------- Header shadow on scroll ---------- */
	var header = document.querySelector( '.cw-header' );
	if ( header ) {
		var onScroll = function () {
			header.classList.toggle( 'is-scrolled', window.scrollY > 8 );
		};
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		onScroll();
	}

	/* ---------- Filter drawer (mobile) ---------- */
	var filters = document.getElementById( 'cw-filters' );
	var openBtn = document.querySelector( '.cw-filter-open' );
	var backdrop = document.querySelector( '.cw-filters-backdrop' );
	function setFilters( open ) {
		if ( ! filters ) {
			return;
		}
		filters.classList.toggle( 'is-open', open );
		document.body.classList.toggle( 'cw-lock', open );
		if ( backdrop ) {
			backdrop.hidden = ! open;
		}
		if ( openBtn ) {
			openBtn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		}
		if ( open ) {
			var first = filters.querySelector( 'button, a, input' );
			if ( first ) {
				first.focus();
			}
		} else if ( openBtn ) {
			openBtn.focus();
		}
	}
	if ( filters && openBtn ) {
		openBtn.addEventListener( 'click', function () {
			setFilters( true );
		} );
		var closeBtn = filters.querySelector( '.cw-filter-close' );
		if ( closeBtn ) {
			closeBtn.addEventListener( 'click', function () {
				setFilters( false );
			} );
		}
		if ( backdrop ) {
			backdrop.addEventListener( 'click', function () {
				setFilters( false );
			} );
		}
		document.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key && filters.classList.contains( 'is-open' ) ) {
				setFilters( false );
			}
		} );
	}

	/* ---------- Clean filter URLs: drop empty fields before submitting ---------- */
	document.querySelectorAll( '.cw-filter-form' ).forEach( function ( form ) {
		form.addEventListener( 'submit', function () {
			form.querySelectorAll( 'input, select' ).forEach( function ( el ) {
				if ( ( 'number' === el.type || 'hidden' === el.type || 'SELECT' === el.tagName ) && '' === el.value ) {
					el.disabled = true;
				}
				if ( 'radio' === el.type && el.checked && '' === el.value ) {
					el.disabled = true;
				}
			} );
		} );
	} );

	/* Header department search: don't send an empty product_cat. */
	var searchForm = document.querySelector( '.cw-search' );
	if ( searchForm ) {
		searchForm.addEventListener( 'submit', function () {
			var dept = searchForm.querySelector( 'select[name="product_cat"]' );
			if ( dept && '' === dept.value ) {
				dept.disabled = true;
			}
		} );
	}

	/* ---------- Compare tray ---------- */
	function readCompare() {
		try {
			var raw = window.localStorage.getItem( KEY );
			var list = raw ? JSON.parse( raw ) : [];
			return Array.isArray( list ) ? list : [];
		} catch ( e ) {
			return [];
		}
	}
	function writeCompare( list ) {
		try {
			window.localStorage.setItem( KEY, JSON.stringify( list ) );
		} catch ( e ) {
			/* Storage unavailable: the tray simply won't persist. */
		}
	}
	function compareHref( list ) {
		var url = data.compareUrl || '/compare/';
		var ids = list.map( function ( item ) {
			return item.id;
		} ).join( ',' );
		return url + ( url.indexOf( '?' ) > -1 ? '&' : '?' ) + 'compare=' + encodeURIComponent( ids ) + '#yours';
	}
	var tray = document.getElementById( 'cw-compare-tray' );
	function render() {
		var list = readCompare();
		document.querySelectorAll( '.cw-compare-toggle' ).forEach( function ( btn ) {
			var on = list.some( function ( item ) {
				return String( item.id ) === btn.getAttribute( 'data-compare-id' );
			} );
			btn.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
			btn.classList.toggle( 'is-on', on );
			var label = btn.querySelector( 'span' );
			if ( label ) {
				label.textContent = on ? ( i18n.comparing || 'Comparing' ) : ( i18n.compare || 'Compare' );
			}
		} );
		if ( ! tray ) {
			return;
		}
		tray.hidden = list.length === 0;
		document.body.classList.toggle( 'has-compare-tray', list.length > 0 );
		var count = tray.querySelector( '[data-cw-tray-count]' );
		if ( count ) {
			count.textContent = String( list.length );
		}
		var ul = tray.querySelector( '.cw-compare-tray__list' );
		if ( ul ) {
			ul.innerHTML = '';
			list.forEach( function ( item ) {
				var li = document.createElement( 'li' );
				var name = document.createElement( 'span' );
				name.textContent = item.name;
				var rm = document.createElement( 'button' );
				rm.type = 'button';
				rm.setAttribute( 'aria-label', ( i18n.clear || 'Remove' ) + ': ' + item.name );
				rm.textContent = '×';
				rm.addEventListener( 'click', function () {
					writeCompare( readCompare().filter( function ( x ) {
						return String( x.id ) !== String( item.id );
					} ) );
					render();
				} );
				li.appendChild( name );
				li.appendChild( rm );
				ul.appendChild( li );
			} );
		}
		var go = tray.querySelector( '[data-cw-tray-go]' );
		if ( go ) {
			go.href = compareHref( list );
			go.classList.toggle( 'is-disabled', list.length < 2 );
		}
	}
	document.addEventListener( 'click', function ( e ) {
		var btn = e.target.closest ? e.target.closest( '.cw-compare-toggle' ) : null;
		if ( btn ) {
			e.preventDefault();
			var id = btn.getAttribute( 'data-compare-id' );
			var list = readCompare();
			var exists = list.some( function ( item ) {
				return String( item.id ) === id;
			} );
			if ( exists ) {
				list = list.filter( function ( item ) {
					return String( item.id ) !== id;
				} );
			} else {
				if ( list.length >= ( data.compareMax || 4 ) ) {
					window.alert( i18n.limit || 'You can compare up to 4 products.' );
					return;
				}
				list.push( { id: parseInt( id, 10 ), name: btn.getAttribute( 'data-compare-name' ) || '' } );
			}
			writeCompare( list );
			render();
			return;
		}
		var clear = e.target.closest ? e.target.closest( '[data-cw-tray-clear], [data-cw-compare-clear]' ) : null;
		if ( clear ) {
			writeCompare( [] );
			render();
			if ( clear.hasAttribute( 'data-cw-tray-clear' ) ) {
				e.preventDefault();
			}
		}
	} );
	/* Re-sync after WooCommerce replaces fragments or loads more products. */
	document.body.addEventListener( 'updated_wc_div', render );
	render();

	/* ---------- Pantry Box monthly/quarterly toggle ---------- */
	document.querySelectorAll( '[data-cw-plans]' ).forEach( function ( wrap ) {
		var radios = wrap.querySelectorAll( 'input[name="cw_period"]' );
		function apply() {
			var period = 'monthly';
			radios.forEach( function ( r ) {
				if ( r.checked ) {
					period = r.value;
				}
			} );
			wrap.querySelectorAll( '[data-period]' ).forEach( function ( el ) {
				el.hidden = el.getAttribute( 'data-period' ) !== period;
			} );
		}
		radios.forEach( function ( r ) {
			r.addEventListener( 'change', apply );
		} );
		apply();
	} );

	/* ---------- Booking: only show the times offered for the chosen session ---------- */
	document.querySelectorAll( '.cw-booking__form' ).forEach( function ( form ) {
		var slots = {};
		try {
			slots = JSON.parse( form.getAttribute( 'data-slots' ) || '{}' );
		} catch ( e ) {
			slots = {};
		}
		var time = form.querySelector( 'select[name="cw_time"]' );
		var guests = form.querySelector( 'select[name="cw_guests"]' );
		function sync() {
			var chosen = form.querySelector( 'input[name="cw_service"]:checked' );
			if ( ! chosen ) {
				return;
			}
			var allowed = slots[ chosen.value ] || [];
			if ( time ) {
				Array.prototype.forEach.call( time.options, function ( opt ) {
					if ( '' === opt.value ) {
						return;
					}
					var ok = allowed.indexOf( opt.value ) > -1;
					opt.hidden = ! ok;
					opt.disabled = ! ok;
				} );
				if ( time.value && allowed.indexOf( time.value ) === -1 ) {
					time.value = '';
				}
			}
			if ( guests ) {
				var cap = parseInt( chosen.getAttribute( 'data-capacity' ) || '1', 10 );
				Array.prototype.forEach.call( guests.options, function ( opt ) {
					var over = parseInt( opt.value, 10 ) > Math.max( 1, cap );
					opt.hidden = over;
					opt.disabled = over;
				} );
				if ( parseInt( guests.value, 10 ) > Math.max( 1, cap ) ) {
					guests.value = '1';
				}
				guests.closest( 'p' ).hidden = cap <= 1;
			}
		}
		form.addEventListener( 'change', function ( e ) {
			if ( e.target && 'cw_service' === e.target.name ) {
				sync();
			}
		} );
		sync();
	} );
}() );
