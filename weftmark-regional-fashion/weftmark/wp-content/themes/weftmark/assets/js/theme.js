/**
 * Weftmark front-end behaviour. No dependencies; every feature degrades to plain links/forms without JS.
 */
( function () {
	'use strict';

	var data = window.WeftmarkData || { i18n: {} };
	var t = function ( key, fallback ) {
		return ( data.i18n && data.i18n[ key ] ) || fallback;
	};
	var live = document.getElementById( 'wm-live' );
	var announce = function ( msg ) {
		if ( live ) {
			live.textContent = '';
			window.setTimeout( function () {
				live.textContent = msg;
			}, 30 );
		}
	};
	var store = {
		get: function ( key ) {
			try {
				var v = JSON.parse( window.localStorage.getItem( key ) || '[]' );
				return Array.isArray( v ) ? v : [];
			} catch ( e ) {
				return [];
			}
		},
		set: function ( key, list ) {
			try {
				window.localStorage.setItem( key, JSON.stringify( list ) );
			} catch ( e ) {}
		},
	};
	var withQuery = function ( url, params ) {
		var u;
		try {
			u = new URL( url, window.location.href );
		} catch ( e ) {
			return url;
		}
		Object.keys( params ).forEach( function ( k ) {
			u.searchParams.set( k, params[ k ] );
		} );
		return u.toString();
	};

	/* Mobile category nav ------------------------------------------------ */
	var navToggle = document.querySelector( '.wm-nav-toggle' );
	var nav = document.getElementById( 'wm-nav' );
	if ( navToggle && nav ) {
		navToggle.addEventListener( 'click', function () {
			var open = nav.classList.toggle( 'is-open' );
			navToggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		} );
	}

	/* Filter drawer ------------------------------------------------------ */
	var filters = document.getElementById( 'wm-filters' );
	var backdrop = document.querySelector( '.wm-filters-backdrop' );
	var openBtn = document.querySelector( '.wm-filter-open' );
	var setFilters = function ( open ) {
		if ( ! filters ) {
			return;
		}
		filters.classList.toggle( 'is-open', open );
		document.body.classList.toggle( 'wm-lock', open );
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
	};
	if ( openBtn ) {
		openBtn.addEventListener( 'click', function () {
			setFilters( true );
		} );
	}
	document.querySelectorAll( '.wm-filter-close' ).forEach( function ( b ) {
		b.addEventListener( 'click', function () {
			setFilters( false );
		} );
	} );
	if ( backdrop ) {
		backdrop.addEventListener( 'click', function () {
			setFilters( false );
		} );
	}
	document.addEventListener( 'keydown', function ( e ) {
		if ( 'Escape' === e.key && filters && filters.classList.contains( 'is-open' ) ) {
			setFilters( false );
		}
	} );

	/* Selection trays (compare + Home Try-On) ---------------------------- */
	function Tray( opts ) {
		this.key = opts.key;
		this.max = opts.max;
		this.attr = opts.attr;
		this.nameAttr = opts.nameAttr;
		this.el = document.getElementById( opts.trayId );
		this.selector = opts.selector;
		this.onLimit = opts.limit;
		this.goUrl = opts.goUrl;
		this.labelOn = opts.labelOn;
		this.labelOff = opts.labelOff;
		this.countEl = this.el ? this.el.querySelector( '[data-tray-count]' ) : null;
		this.bind();
		this.render();
	}
	Tray.prototype.list = function () {
		return store.get( this.key );
	};
	Tray.prototype.has = function ( id ) {
		return this.list().some( function ( i ) {
			return String( i.id ) === String( id );
		} );
	};
	Tray.prototype.toggle = function ( id, name ) {
		var list = this.list();
		if ( this.has( id ) ) {
			list = list.filter( function ( i ) {
				return String( i.id ) !== String( id );
			} );
		} else {
			if ( list.length >= this.max ) {
				announce( this.onLimit );
				window.alert( this.onLimit ); // eslint-disable-line no-alert
				return;
			}
			list.push( { id: String( id ), name: name } );
		}
		store.set( this.key, list );
		this.render();
	};
	Tray.prototype.clear = function () {
		store.set( this.key, [] );
		this.render();
	};
	Tray.prototype.bind = function () {
		var self = this;
		document.addEventListener( 'click', function ( e ) {
			var btn = e.target.closest( self.selector );
			if ( btn ) {
				e.preventDefault();
				self.toggle( btn.getAttribute( self.attr ), btn.getAttribute( self.nameAttr ) || '' );
				announce( ( self.has( btn.getAttribute( self.attr ) ) ? self.labelOn : self.labelOff ) + ': ' + ( btn.getAttribute( self.nameAttr ) || '' ) );
			}
		} );
		if ( ! this.el ) {
			return;
		}
		var clear = this.el.querySelector( '[data-tray-clear]' );
		if ( clear ) {
			clear.addEventListener( 'click', function () {
				self.clear();
			} );
		}
		this.el.addEventListener( 'click', function ( e ) {
			var rm = e.target.closest( '[data-tray-remove]' );
			if ( rm ) {
				self.toggle( rm.getAttribute( 'data-tray-remove' ), '' );
			}
		} );
	};
	Tray.prototype.render = function () {
		var self = this;
		var list = this.list();
		document.querySelectorAll( this.selector ).forEach( function ( btn ) {
			var on = self.has( btn.getAttribute( self.attr ) );
			btn.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
			btn.classList.toggle( 'is-on', on );
			var span = btn.querySelector( 'span' );
			if ( span ) {
				span.textContent = on ? self.labelOn : self.labelOff;
			}
		} );
		if ( ! this.el ) {
			return;
		}
		this.el.hidden = ! list.length;
		document.body.classList.toggle( 'wm-has-' + this.key, !! list.length );
		var ul = this.el.querySelector( '[data-tray-items]' );
		if ( ul ) {
			ul.innerHTML = '';
			list.forEach( function ( i ) {
				var li = document.createElement( 'li' );
				var label = document.createElement( 'span' );
				label.textContent = i.name || '#' + i.id;
				var b = document.createElement( 'button' );
				b.type = 'button';
				b.setAttribute( 'data-tray-remove', i.id );
				b.setAttribute( 'aria-label', t( 'clear', 'Remove' ) + ' ' + ( i.name || '' ) );
				b.textContent = '×';
				li.appendChild( label );
				li.appendChild( b );
				ul.appendChild( li );
			} );
		}
		if ( this.countEl ) {
			this.countEl.textContent = '(' + list.length + '/' + this.max + ')';
		}
		var go = this.el.querySelector( '[data-tray-go]' );
		if ( go ) {
			go.href = this.goUrl(
				list.map( function ( i ) {
					return i.id;
				} )
			);
		}
	};

	var compare = new Tray( {
		key: 'wmCompare',
		max: data.compareMax || 4,
		attr: 'data-compare-id',
		nameAttr: 'data-compare-name',
		trayId: 'wm-compare-tray',
		selector: '.wm-compare-toggle',
		limit: t( 'limit', 'You can compare up to 4 pieces.' ),
		labelOn: t( 'comparing', 'Comparing' ),
		labelOff: t( 'compare', 'Compare' ),
		goUrl: function ( ids ) {
			return withQuery( data.compareUrl || '/compare/', { compare: ids.join( ',' ) } ) + '#wm-compare';
		},
	} );

	var tryon = new Tray( {
		key: 'wmTryon',
		max: data.tryonMax || 4,
		attr: 'data-tryon-id',
		nameAttr: 'data-tryon-name',
		trayId: 'wm-tryon-tray',
		selector: '.wm-tryon-toggle',
		limit: t( 'tryonLimit', 'A Try-On box holds up to 4 pieces.' ),
		labelOn: t( 'tryonAdded', 'In your Try-On box' ),
		labelOff: t( 'tryon', 'Try at home' ),
		goUrl: function ( ids ) {
			return withQuery( data.bookingUrl || '/book-a-fitting/', { service: 'home-tryon', tryon: ids.join( ',' ) } ) + '#wm-booking';
		},
	} );

	document.querySelectorAll( '[data-wm-compare-clear]' ).forEach( function ( a ) {
		a.addEventListener( 'click', function () {
			compare.clear();
		} );
	} );

	/* Booking form ------------------------------------------------------- */
	var form = document.querySelector( '.wm-booking__form' );
	if ( form ) {
		var slots = {};
		try {
			slots = JSON.parse( form.getAttribute( 'data-slots' ) || '{}' );
		} catch ( e ) {}
		var timeSel = form.querySelector( '#wm-b-time' );
		var guests = form.querySelector( '[data-wm-guests]' );
		var guestSel = guests ? guests.querySelector( 'select' ) : null;
		var legend = form.querySelector( '[data-wm-label-default]' );
		var conditional = form.querySelectorAll( '[data-wm-for]' );

		var applyService = function () {
			var checked = form.querySelector( 'input[name="wm_service"]:checked' );
			if ( ! checked ) {
				return;
			}
			var svc = checked.value;
			var cap = parseInt( checked.getAttribute( 'data-capacity' ) || '1', 10 );
			conditional.forEach( function ( el ) {
				var show = el.getAttribute( 'data-wm-for' ) === svc;
				el.hidden = ! show;
				el.disabled = ! show;
			} );
			if ( legend ) {
				legend.textContent = 'home-tryon' === svc ? legend.getAttribute( 'data-wm-label-tryon' ) : legend.getAttribute( 'data-wm-label-default' );
			}
			if ( timeSel && slots[ svc ] ) {
				var current = timeSel.value;
				var placeholder = timeSel.options[ 0 ] ? timeSel.options[ 0 ].cloneNode( true ) : null;
				timeSel.innerHTML = '';
				if ( placeholder && '' === placeholder.value ) {
					timeSel.appendChild( placeholder );
				}
				slots[ svc ].forEach( function ( s ) {
					var o = document.createElement( 'option' );
					o.value = s;
					o.textContent = s;
					if ( s === current ) {
						o.selected = true;
					}
					timeSel.appendChild( o );
				} );
			}
			if ( guests ) {
				var showGuests = cap > 1 && 'home-tryon' !== svc;
				guests.hidden = ! showGuests;
				if ( guestSel ) {
					var max = Math.min( cap, 4 );
					Array.prototype.forEach.call( guestSel.options, function ( o ) {
						o.disabled = parseInt( o.value, 10 ) > max;
					} );
					if ( ! showGuests || parseInt( guestSel.value, 10 ) > max ) {
						guestSel.value = '1';
					}
				}
			}
			form.querySelectorAll( '.wm-service' ).forEach( function ( l ) {
				var input = l.querySelector( 'input' );
				l.classList.toggle( 'is-selected', !! ( input && input.checked ) );
			} );
		};
		form.addEventListener( 'change', function ( e ) {
			if ( e.target && 'wm_service' === e.target.name ) {
				applyService();
			}
		} );
		applyService();

		// Offer the pieces saved in the Try-On tray.
		var empty = form.querySelector( '[data-wm-tryon-empty]' );
		var saved = tryon.list();
		if ( empty && saved.length ) {
			var p = document.createElement( 'p' );
			p.className = 'wm-notice';
			p.textContent = t( 'tryonSaved', 'You have %d piece(s) saved for Home Try-On.' ).replace( '%d', saved.length ) + ' ';
			var a = document.createElement( 'a' );
			a.className = 'wm-btn wm-btn--small';
			a.href = withQuery( data.bookingUrl || window.location.href, {
				service: 'home-tryon',
				tryon: saved
					.map( function ( i ) {
						return i.id;
					} )
					.join( ',' ),
			} ) + '#wm-booking';
			a.textContent = t( 'tryonUse', 'Use my saved pieces' );
			p.appendChild( a );
			empty.parentNode.insertBefore( p, empty );
		}
		form.addEventListener( 'submit', function () {
			var checked = form.querySelector( 'input[name="wm_service"]:checked' );
			if ( checked && 'home-tryon' === checked.value ) {
				try {
					window.sessionStorage.setItem( 'wmTryonSent', '1' );
				} catch ( e ) {}
			}
		} );
	}
	// Empty the Try-On tray once the box request succeeded.
	if ( document.querySelector( '.wm-booking .wm-notice--ok' ) ) {
		try {
			if ( window.sessionStorage.getItem( 'wmTryonSent' ) ) {
				window.sessionStorage.removeItem( 'wmTryonSent' );
				tryon.clear();
			}
		} catch ( e ) {}
	}

	/* Membership period toggle ----------------------------------------- */
	document.querySelectorAll( '[data-wm-plans]' ).forEach( function ( wrap ) {
		var apply = function () {
			var sel = wrap.querySelector( 'input[name="wm_period"]:checked' );
			var period = sel ? sel.value : 'monthly';
			wrap.querySelectorAll( '[data-period]' ).forEach( function ( el ) {
				el.hidden = el.getAttribute( 'data-period' ) !== period;
			} );
			wrap.querySelectorAll( '.wm-plan-toggle label' ).forEach( function ( l ) {
				var i = l.querySelector( 'input' );
				l.classList.toggle( 'is-on', !! ( i && i.checked ) );
			} );
		};
		wrap.addEventListener( 'change', apply );
		apply();
	} );

	/* Dialogs (size guide) --------------------------------------------- */
	document.addEventListener( 'click', function ( e ) {
		var opener = e.target.closest( '[data-wm-dialog]' );
		if ( opener ) {
			var dlg = document.getElementById( opener.getAttribute( 'data-wm-dialog' ) );
			if ( dlg && 'function' === typeof dlg.showModal ) {
				e.preventDefault();
				dlg.showModal();
			}
			return;
		}
		var closer = e.target.closest( '[data-wm-close]' );
		if ( closer ) {
			var d = closer.closest( 'dialog' );
			if ( d ) {
				d.close();
			}
			return;
		}
		if ( e.target.tagName === 'DIALOG' ) {
			var r = e.target.getBoundingClientRect();
			if ( e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom ) {
				e.target.close();
			}
		}
	} );

	/* Checkout: refresh totals when gift wrap toggles -------------------- */
	if ( window.jQuery ) {
		window.jQuery( document.body ).on( 'change', '#wm_giftwrap', function () {
			window.jQuery( document.body ).trigger( 'update_checkout' );
		} );
	}
} )();
