/**
 * Sayhold theme: menu, search, filter drawer, header state, reveal on scroll, price calculator.
 */
( function () {
	'use strict';

	var cfg = window.sayholdTheme || { currency: '$' };
	var html = document.documentElement;
	var scrim = document.querySelector( '[data-sh-scrim]' );
	var openPanel = null;

	function money( n ) {
		var v = Math.round( n * 100 ) / 100;
		return cfg.currency + ( v % 1 === 0 ? v.toFixed( 0 ) : v.toFixed( 2 ) );
	}

	function open( panel, trigger ) {
		close();
		openPanel = { panel: panel, trigger: trigger };
		panel.classList.add( 'is-open' );
		if ( trigger ) {
			trigger.setAttribute( 'aria-expanded', 'true' );
		}
		if ( scrim ) {
			scrim.hidden = false;
		}
		html.classList.add( 'sh-locked' );
		var focusable = panel.querySelector( 'a, button, input, select' );
		if ( focusable ) {
			focusable.focus();
		}
	}

	function close() {
		if ( ! openPanel ) {
			return;
		}
		openPanel.panel.classList.remove( 'is-open' );
		if ( openPanel.trigger ) {
			openPanel.trigger.setAttribute( 'aria-expanded', 'false' );
			openPanel.trigger.focus();
		}
		openPanel = null;
		if ( scrim ) {
			scrim.hidden = true;
		}
		html.classList.remove( 'sh-locked' );
	}

	// Mobile menu.
	var nav = document.querySelector( '[data-sh-nav]' );
	var navBtn = document.querySelector( '[data-sh-nav-toggle]' );
	if ( nav && navBtn ) {
		navBtn.addEventListener( 'click', function () {
			open( nav, navBtn );
		} );
		var navClose = nav.querySelector( '[data-sh-nav-close]' );
		if ( navClose ) {
			navClose.addEventListener( 'click', close );
		}
		// Sub-menus open on tap in the drawer.
		nav.querySelectorAll( '.menu-item-has-children > a' ).forEach( function ( a ) {
			a.setAttribute( 'aria-haspopup', 'true' );
			a.setAttribute( 'aria-expanded', 'false' );
			a.addEventListener( 'click', function ( e ) {
				var li = a.parentNode;
				var isTouch = window.matchMedia( '(max-width: 960px)' ).matches;
				if ( isTouch || a.getAttribute( 'href' ) === '#' ) {
					e.preventDefault();
					var on = ! li.classList.contains( 'is-open' );
					nav.querySelectorAll( '.menu-item-has-children.is-open' ).forEach( function ( o ) {
						if ( o !== li ) {
							o.classList.remove( 'is-open' );
							o.firstElementChild.setAttribute( 'aria-expanded', 'false' );
						}
					} );
					li.classList.toggle( 'is-open', on );
					a.setAttribute( 'aria-expanded', on ? 'true' : 'false' );
				}
			} );
		} );
		document.addEventListener( 'click', function ( e ) {
			if ( ! nav.contains( e.target ) ) {
				nav.querySelectorAll( '.menu-item-has-children.is-open' ).forEach( function ( o ) {
					o.classList.remove( 'is-open' );
					o.firstElementChild.setAttribute( 'aria-expanded', 'false' );
				} );
			}
		} );
	}

	// Search.
	var search = document.querySelector( '[data-sh-search]' );
	var searchBtn = document.querySelector( '[data-sh-search-toggle]' );
	if ( search && searchBtn ) {
		searchBtn.addEventListener( 'click', function () {
			var show = search.hidden;
			search.hidden = ! show;
			searchBtn.setAttribute( 'aria-expanded', show ? 'true' : 'false' );
			if ( show ) {
				var input = search.querySelector( 'input[type="search"]' );
				if ( input ) {
					input.focus();
				}
			}
		} );
	}

	// Filter drawer on small screens.
	var filters = document.querySelector( '[data-sh-filters]' );
	var filterBtn = document.querySelector( '[data-sh-filters-open]' );
	if ( filters && filterBtn ) {
		filterBtn.addEventListener( 'click', function () {
			open( filters, filterBtn );
		} );
		var fc = filters.querySelector( '[data-sh-filters-close]' );
		if ( fc ) {
			fc.addEventListener( 'click', close );
		}
	}

	// Desktop: apply a filter as soon as it is ticked.
	var filterForm = document.querySelector( '[data-sh-filter-form]' );
	if ( filterForm ) {
		filterForm.addEventListener( 'change', function ( e ) {
			if ( e.target.type === 'checkbox' && window.matchMedia( '(min-width: 961px)' ).matches ) {
				filterForm.requestSubmit ? filterForm.requestSubmit() : filterForm.submit();
			}
		} );
	}

	// Drop empty fields and join ticked boxes so filter URLs stay short and shareable.
	document.querySelectorAll( '[data-sh-filter-form], [data-sh-quiz]' ).forEach( function ( form ) {
		form.addEventListener( 'submit', function () {
			var groups = {};
			form.querySelectorAll( 'input[name$="[]"]' ).forEach( function ( el ) {
				var name = el.name.slice( 0, -2 );
				if ( el.checked ) {
					( groups[ name ] = groups[ name ] || [] ).push( el.value );
				}
				el.disabled = true;
			} );
			Object.keys( groups ).forEach( function ( name ) {
				var h = document.createElement( 'input' );
				h.type = 'hidden';
				h.name = name;
				h.value = groups[ name ].join( ',' );
				form.appendChild( h );
			} );
			form.querySelectorAll( 'input, select' ).forEach( function ( el ) {
				if ( ! el.disabled && el.name && ( el.type === 'radio' || el.type === 'checkbox' ? ! el.checked : el.value === '' ) ) {
					el.disabled = true;
				}
			} );
		} );
	} );

	if ( scrim ) {
		scrim.addEventListener( 'click', close );
	}
	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'Escape' ) {
			close();
			if ( search && ! search.hidden ) {
				search.hidden = true;
				searchBtn.setAttribute( 'aria-expanded', 'false' );
			}
		}
	} );

	// Header shadow once scrolled.
	var header = document.querySelector( '[data-sh-header]' );
	if ( header ) {
		var onScroll = function () {
			header.classList.toggle( 'is-scrolled', window.scrollY > 8 );
		};
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		onScroll();
	}

	// Reveal on scroll.
	var reveal = document.querySelectorAll( '.sh-reveal' );
	if ( 'IntersectionObserver' in window && ! window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		html.classList.add( 'sh-js-reveal' );
		var io = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( en ) {
				if ( en.isIntersecting ) {
					en.target.classList.add( 'is-in' );
					io.unobserve( en.target );
				}
			} );
		}, { rootMargin: '0px 0px -8% 0px' } );
		reveal.forEach( function ( el ) {
			io.observe( el );
		} );
	}

	// Pricing calculator.
	var est = document.querySelector( '[data-sh-estimator]' );
	if ( est ) {
		var piece = est.querySelector( '[data-sh-est-piece]' );
		var qty = est.querySelector( '[data-sh-est-qty]' );
		var outBox = est.querySelector( '.sh-estimator__out' );
		var go = est.querySelector( '[data-sh-est-go]' );
		var tiers = [];
		try {
			tiers = JSON.parse( outBox.getAttribute( 'data-tiers' ) || '[]' );
		} catch ( e ) {}
		var freeOver = parseFloat( outBox.getAttribute( 'data-free-ship' ) ) || 0;
		var shipCost = parseFloat( outBox.getAttribute( 'data-ship' ) ) || 0;
		var set = function ( k, v ) {
			var el = outBox.querySelector( '[data-sh-est="' + k + '"]' );
			if ( el ) {
				el.textContent = v;
			}
		};
		var calc = function () {
			var base = parseFloat( piece.value ) || 0;
			var n = Math.max( 1, Math.min( 200, parseInt( qty.value, 10 ) || 1 ) );
			var extra = 0;
			est.querySelectorAll( '[data-sh-est-addon]' ).forEach( function ( a ) {
				var over = parseFloat( a.getAttribute( 'data-free-over' ) );
				var price = parseFloat( a.value ) || 0;
				if ( ! isNaN( over ) && over > 0 && base >= over ) {
					price = 0;
				}
				if ( a.checked ) {
					extra += price;
				}
			} );
			var sub = ( base + extra ) * n;
			var pct = 0;
			tiers.forEach( function ( t ) {
				if ( n >= t[ 0 ] ) {
					pct = t[ 1 ];
				}
			} );
			var disc = sub * pct / 100;
			var after = sub - disc;
			var ship = freeOver > 0 && after >= freeOver ? 0 : shipCost;
			set( 'sub', money( sub ) );
			set( 'disc', pct ? '−' + money( disc ) + ' (' + pct + '%)' : '—' );
			set( 'ship', ship ? money( ship ) : ( cfg.free || 'Free' ) );
			set( 'total', money( after + ship ) );
			var opt = piece.options[ piece.selectedIndex ];
			if ( go && opt ) {
				go.href = opt.getAttribute( 'data-url' );
			}
		};
		est.addEventListener( 'input', calc );
		est.addEventListener( 'change', calc );
		calc();
	}
} )();
