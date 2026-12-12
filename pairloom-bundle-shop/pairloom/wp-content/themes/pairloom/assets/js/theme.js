/**
 * Pairloom theme scripts. No dependencies.
 */
( function () {
	'use strict';

	var data = window.pairloomData || { i18n: {} };
	var t = function ( key, fallback ) {
		return ( data.i18n && data.i18n[ key ] ) || fallback || key;
	};
	var $ = function ( sel, ctx ) {
		return ( ctx || document ).querySelector( sel );
	};
	var $$ = function ( sel, ctx ) {
		return Array.prototype.slice.call( ( ctx || document ).querySelectorAll( sel ) );
	};
	var fmt = function ( str, val ) {
		return String( str ).replace( /%(\d\$)?[sd]/, val );
	};

	document.documentElement.classList.add( 'pl-js' );

	/* Header shadow on scroll ------------------------------------------- */
	var header = $( '[data-pl-header]' );
	if ( header ) {
		var onScroll = function () {
			header.classList.toggle( 'is-scrolled', window.scrollY > 8 );
		};
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		onScroll();
	}

	/* Focus trap helper ------------------------------------------------- */
	var focusables = 'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select, textarea, [tabindex]:not([tabindex="-1"])';
	function trap( container, e ) {
		if ( e.key !== 'Tab' ) {
			return;
		}
		var items = $$( focusables, container ).filter( function ( el ) {
			return el.offsetParent !== null;
		} );
		if ( ! items.length ) {
			return;
		}
		var first = items[ 0 ];
		var last = items[ items.length - 1 ];
		if ( e.shiftKey && document.activeElement === first ) {
			last.focus();
			e.preventDefault();
		} else if ( ! e.shiftKey && document.activeElement === last ) {
			first.focus();
			e.preventDefault();
		}
	}

	/* Mobile drawer ----------------------------------------------------- */
	var drawer = $( '[data-pl-drawer]' );
	var drawerBtn = $( '[data-pl-drawer-open]' );
	function setDrawer( open ) {
		if ( ! drawer ) {
			return;
		}
		drawer.hidden = ! open;
		document.body.classList.toggle( 'pl-lock', open );
		if ( drawerBtn ) {
			drawerBtn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		}
		if ( open ) {
			var first = $( 'input, a, button', $( '.pl-drawer__panel', drawer ) );
			if ( first ) {
				first.focus();
			}
		} else if ( drawerBtn ) {
			drawerBtn.focus();
		}
	}
	if ( drawer && drawerBtn ) {
		drawerBtn.addEventListener( 'click', function () {
			setDrawer( true );
		} );
		$$( '[data-pl-drawer-close]', drawer ).forEach( function ( el ) {
			el.addEventListener( 'click', function () {
				setDrawer( false );
			} );
		} );
		drawer.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' ) {
				setDrawer( false );
			}
			trap( drawer, e );
		} );
	}

	/* Search panel ------------------------------------------------------ */
	var search = $( '[data-pl-search]' );
	var searchBtn = $( '[data-pl-search-open]' );
	function setSearch( open ) {
		if ( ! search ) {
			return;
		}
		search.hidden = ! open;
		if ( searchBtn ) {
			searchBtn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		}
		if ( open ) {
			var input = $( 'input[type="search"]', search );
			if ( input ) {
				input.focus();
			}
		} else if ( searchBtn ) {
			searchBtn.focus();
		}
	}
	if ( search && searchBtn ) {
		searchBtn.addEventListener( 'click', function () {
			setSearch( search.hidden );
		} );
		$$( '[data-pl-search-close]', search ).forEach( function ( el ) {
			el.addEventListener( 'click', function () {
				setSearch( false );
			} );
		} );
		search.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' ) {
				setSearch( false );
			}
		} );
	}

	/* Shop filters: drawer on small screens, auto-submit on wide -------- */
	var filters = $( '[data-pl-filters]' );
	var filterBtn = $( '[data-pl-filters-open]' );
	var filterBackdrop = $( '.pl-filters__backdrop' );
	var wide = window.matchMedia( '(min-width: 1025px)' );
	function setFilters( open ) {
		if ( ! filters ) {
			return;
		}
		filters.classList.toggle( 'is-open', open );
		if ( filterBackdrop ) {
			filterBackdrop.hidden = ! open;
		}
		document.body.classList.toggle( 'pl-lock', open );
		if ( filterBtn ) {
			filterBtn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		}
		if ( open ) {
			var first = $( 'input', filters );
			if ( first ) {
				first.focus();
			}
		} else if ( filterBtn && ! wide.matches ) {
			filterBtn.focus();
		}
	}
	if ( filters ) {
		if ( filterBtn ) {
			filterBtn.addEventListener( 'click', function () {
				setFilters( true );
			} );
		}
		$$( '[data-pl-filters-close]' ).forEach( function ( el ) {
			el.addEventListener( 'click', function () {
				setFilters( false );
			} );
		} );
		filters.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' && filters.classList.contains( 'is-open' ) ) {
				setFilters( false );
			}
		} );
		var form = $( '[data-pl-filter-form]', filters );
		if ( form ) {
			form.addEventListener( 'change', function ( e ) {
				if ( wide.matches && e.target.type === 'checkbox' ) {
					form.submit();
				}
			} );
			// Drop empty price inputs so URLs stay clean.
			form.addEventListener( 'submit', function () {
				$$( 'input[type="number"]', form ).forEach( function ( el ) {
					if ( el.value === '' ) {
						el.disabled = true;
					}
				} );
			} );
		}
	}

	/* Compare tray (max 3, stored locally) ------------------------------ */
	var KEY = 'pl_compare';
	var tray = $( '[data-pl-compare-tray]' );
	function readCompare() {
		try {
			var v = JSON.parse( window.localStorage.getItem( KEY ) || '[]' );
			return Array.isArray( v ) ? v.slice( 0, 3 ) : [];
		} catch ( e ) {
			return [];
		}
	}
	function writeCompare( list ) {
		try {
			window.localStorage.setItem( KEY, JSON.stringify( list ) );
		} catch ( e ) {}
	}
	function esc( s ) {
		var d = document.createElement( 'div' );
		d.textContent = s;
		return d.innerHTML;
	}
	function renderCompare() {
		var list = readCompare();
		$$( '.pl-compare-toggle input' ).forEach( function ( box ) {
			box.checked = list.some( function ( p ) {
				return String( p.id ) === box.getAttribute( 'data-id' );
			} );
		} );
		if ( ! tray ) {
			return;
		}
		if ( ! list.length || ! data.compareUrl ) {
			tray.hidden = true;
			tray.innerHTML = '';
			return;
		}
		var url = data.compareUrl + ( data.compareUrl.indexOf( '?' ) > -1 ? '&' : '?' ) + 'ids=' + list.map( function ( p ) {
			return p.id;
		} ).join( ',' );
		var items = list.map( function ( p ) {
			return '<li><img src="' + esc( p.img || '' ) + '" alt="' + esc( p.name ) + '"><button type="button" data-remove="' + esc( String( p.id ) ) + '" aria-label="' + esc( fmt( t( 'remove', 'Remove %s' ), p.name ) ) + '">×</button></li>';
		} ).join( '' );
		tray.innerHTML = '<ul class="pl-compare-tray__items">' + items + '</ul>' +
			'<a class="pl-btn pl-btn--primary" href="' + esc( url ) + '">' + esc( list.length > 1 ? fmt( t( 'compareN', 'Compare %d Pairs' ), list.length ) : t( 'compare', 'Compare' ) ) + '</a>' +
			'<button type="button" class="pl-compare-tray__clear" data-clear>' + esc( t( 'clear', 'Clear' ) ) + '</button>';
		tray.hidden = false;
	}
	document.addEventListener( 'change', function ( e ) {
		var box = e.target;
		if ( ! box.matches || ! box.matches( '.pl-compare-toggle input' ) ) {
			return;
		}
		var list = readCompare();
		var id = box.getAttribute( 'data-id' );
		if ( box.checked ) {
			if ( list.length >= 3 ) {
				box.checked = false;
				window.alert( t( 'max', 'You can compare up to 3 Pairs.' ) );
				return;
			}
			list.push( { id: id, name: box.getAttribute( 'data-name' ), img: box.getAttribute( 'data-img' ) } );
		} else {
			list = list.filter( function ( p ) {
				return String( p.id ) !== id;
			} );
		}
		writeCompare( list );
		renderCompare();
	} );
	if ( tray ) {
		tray.addEventListener( 'click', function ( e ) {
			var rm = e.target.closest( '[data-remove]' );
			if ( rm ) {
				writeCompare( readCompare().filter( function ( p ) {
					return String( p.id ) !== rm.getAttribute( 'data-remove' );
				} ) );
				renderCompare();
			} else if ( e.target.closest( '[data-clear]' ) ) {
				writeCompare( [] );
				renderCompare();
			}
		} );
	}
	renderCompare();

	/* Personaliser: live preview, counters, delivery, rush -------------- */
	$$( '[data-pl-personaliser]' ).forEach( function ( box ) {
		var form = box.closest( 'form' ) || box;
		var preview = $( '.pl-preview', box );

		function formatDate( v ) {
			if ( ! v ) {
				return '';
			}
			var parts = v.split( '-' );
			if ( parts.length !== 3 ) {
				return v;
			}
			var d = new Date( Number( parts[ 0 ] ), Number( parts[ 1 ] ) - 1, Number( parts[ 2 ] ) );
			try {
				return d.toLocaleDateString( document.documentElement.lang || undefined, { day: 'numeric', month: 'long', year: 'numeric' } );
			} catch ( e ) {
				return v;
			}
		}

		function sync( input ) {
			var name = input.name;
			if ( preview ) {
				$$( '[data-pl-out="' + name + '"]', preview ).forEach( function ( out ) {
					var val = input.value.trim();
					if ( out.getAttribute( 'data-format' ) === 'date' ) {
						val = formatDate( val );
					}
					out.textContent = val || out.getAttribute( 'data-empty' ) || '';
					out.classList.toggle( 'is-empty', ! val );
				} );
			}
			var count = $( '[data-pl-count-for="' + name + '"]', box );
			if ( count ) {
				count.textContent = String( input.value.length );
			}
		}

		$$( 'input[name="pl_name"], input[name="pl_date"], textarea[name="pl_message"]', box ).forEach( function ( input ) {
			input.addEventListener( 'input', function () {
				sync( input );
			} );
			sync( input );
		} );

		$$( 'input[name="pl_style"]', box ).forEach( function ( radio ) {
			radio.addEventListener( 'change', function () {
				if ( preview && radio.checked ) {
					preview.setAttribute( 'data-style', radio.value.toLowerCase().trim().replace( /[^a-z0-9]+/g, '-' ).replace( /^-|-$/g, '' ) );
				}
			} );
		} );

		var schedule = $( '[data-pl-schedule]', box );
		function syncDelivery() {
			var picked = $( 'input[name="pl_delivery"]:checked', box );
			var on = picked && picked.value === 'scheduled';
			if ( schedule ) {
				schedule.hidden = ! on;
				$$( 'input', schedule ).forEach( function ( el ) {
					el.required = on;
				} );
			}
		}
		$$( 'input[name="pl_delivery"]', box ).forEach( function ( r ) {
			r.addEventListener( 'change', syncDelivery );
		} );
		syncDelivery();

		var rush = $( '[data-pl-rush]', box );
		var shipby = $( '[data-pl-shipby]', box );
		if ( rush && shipby ) {
			var syncRush = function () {
				var label = rush.checked ? shipby.getAttribute( 'data-rush' ) : shipby.getAttribute( 'data-normal' );
				var strong = $( 'strong', shipby );
				if ( strong ) {
					strong.textContent = label;
				}
			};
			rush.addEventListener( 'change', syncRush );
			syncRush();
		}

		// Required name: scroll to the field instead of a silent browser bubble off-screen.
		form.addEventListener( 'invalid', function ( e ) {
			if ( e.target.closest && e.target.closest( '[data-pl-personaliser]' ) ) {
				e.target.scrollIntoView( { block: 'center', behavior: 'smooth' } );
			}
		}, true );
	} );

	/* Booking: load open slots for the chosen date ---------------------- */
	$$( '[data-pl-booking]' ).forEach( function ( form ) {
		var date = $( 'input[name="pl_date"]', form );
		var time = $( 'select[name="pl_time"]', form );
		var rest = form.getAttribute( 'data-rest' );
		if ( ! date || ! time || ! rest || ! window.fetch ) {
			return;
		}
		var wanted = time.getAttribute( 'data-selected' ) || '';
		function option( value, label, disabled ) {
			var o = document.createElement( 'option' );
			o.value = value;
			o.textContent = label;
			o.disabled = !! disabled;
			return o;
		}
		function load() {
			time.innerHTML = '';
			if ( ! date.value ) {
				time.appendChild( option( '', t( 'chooseDate', 'Choose a date first' ) ) );
				return;
			}
			time.appendChild( option( '', t( 'loading', 'Loading times…' ) ) );
			time.disabled = true;
			var url = rest + ( rest.indexOf( '?' ) > -1 ? '&' : '?' ) + 'date=' + encodeURIComponent( date.value );
			window.fetch( url, { credentials: 'same-origin' } )
				.then( function ( r ) {
					return r.json();
				} )
				.then( function ( res ) {
					time.innerHTML = '';
					var slots = ( res && res.slots ) || [];
					var open = slots.filter( function ( s ) {
						return s.available;
					} );
					if ( ! slots.length ) {
						time.appendChild( option( '', t( 'closed', 'Closed that day' ) ) );
						return;
					}
					if ( ! open.length ) {
						time.appendChild( option( '', t( 'noSlots', 'No times left that day' ) ) );
						return;
					}
					time.appendChild( option( '', t( 'chooseTime', 'Choose a time' ) ) );
					slots.forEach( function ( s ) {
						var o = option( s.time, s.available ? s.time : s.time + ' ' + t( 'taken', '(taken)' ), ! s.available );
						if ( s.time === wanted && s.available ) {
							o.selected = true;
						}
						time.appendChild( o );
					} );
					wanted = '';
				} )
				.catch( function () {
					time.innerHTML = '';
					time.appendChild( option( '', t( 'noSlots', 'No times left that day' ) ) );
				} )
				.then( function () {
					time.disabled = false;
				} );
		}
		date.addEventListener( 'change', load );
		if ( date.value ) {
			load();
		}
	} );

	/* Reveal on scroll -------------------------------------------------- */
	var reveals = $$( '.pl-reveal' );
	if ( 'IntersectionObserver' in window && reveals.length ) {
		var io = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					var el = entry.target;
					var siblings = el.parentNode ? $$( ':scope > .pl-reveal', el.parentNode ) : [];
					var i = Math.max( 0, siblings.indexOf( el ) );
					el.style.transitionDelay = Math.min( i * 70, 350 ) + 'ms';
					el.classList.add( 'is-in' );
					io.unobserve( el );
				}
			} );
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.05 } );
		reveals.forEach( function ( el ) {
			io.observe( el );
		} );
	} else {
		reveals.forEach( function ( el ) {
			el.classList.add( 'is-in' );
		} );
	}
	// Safety: never leave content hidden.
	window.setTimeout( function () {
		reveals.forEach( function ( el ) {
			if ( el.getBoundingClientRect().top < window.innerHeight ) {
				el.classList.add( 'is-in' );
			}
		} );
	}, 1200 );

	/* Back to top ------------------------------------------------------- */
	var top = $( '[data-pl-top]' );
	if ( top ) {
		top.addEventListener( 'click', function ( e ) {
			e.preventDefault();
			window.scrollTo( { top: 0, behavior: 'smooth' } );
			var skip = $( '.pl-skip' );
			if ( skip ) {
				skip.focus( { preventScroll: true } );
			}
		} );
	}

	/* WooCommerce: keep compare checkboxes in sync after AJAX fragments - */
	if ( window.jQuery ) {
		window.jQuery( document.body ).on( 'wc_fragments_refreshed added_to_cart', renderCompare );
	}
}() );
