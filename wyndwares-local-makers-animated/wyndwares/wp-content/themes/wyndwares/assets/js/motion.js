/**
 * Wyndwares Motion: "walk the wynd" animation engine. No dependencies.
 *
 * Runs only when <html> has .wy-motion, which the boot script in <head> sets unless the
 * visitor prefers reduced motion or paused animations with the footer toggle.
 * Each effect runs in its own try/catch, so one failure never blocks the others, and
 * every effect registers a cleanup so the pause toggle can return the page to the
 * static design without a reload.
 */
( function () {
	'use strict';

	var d = document;
	var w = window;
	var html = d.documentElement;
	var M = w.WyndMotion || {};
	var SVGNS = 'http://www.w3.org/2000/svg';
	var reduce = w.matchMedia && w.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var fine = w.matchMedia && w.matchMedia( '(hover: hover) and (pointer: fine)' ).matches;
	var framed = w.self !== w.top;
	var cleanups = [];
	var stopped = false;

	function $( s, c ) {
		return ( c || d ).querySelector( s );
	}
	function $$( s, c ) {
		return Array.prototype.slice.call( ( c || d ).querySelectorAll( s ) );
	}
	function run( name, fn ) {
		try {
			fn();
		} catch ( e ) {
			if ( w.console ) {
				w.console.warn( 'Wyndwares motion [' + name + ']', e );
			}
		}
	}
	function el( tag, cls, parent ) {
		var n = d.createElement( tag );
		if ( cls ) {
			n.className = cls;
		}
		if ( parent ) {
			parent.appendChild( n );
		}
		return n;
	}
	function svg( tag, attrs, parent ) {
		var n = d.createElementNS( SVGNS, tag );
		Object.keys( attrs || {} ).forEach( function ( k ) {
			n.setAttribute( k, attrs[ k ] );
		} );
		if ( parent ) {
			parent.appendChild( n );
		}
		return n;
	}
	function store( k, v ) {
		try {
			if ( undefined === v ) {
				return w.localStorage.getItem( k );
			}
			if ( null === v ) {
				w.localStorage.removeItem( k );
			} else {
				w.localStorage.setItem( k, v );
			}
		} catch ( e ) {}
		return null;
	}
	function sess( k, v ) {
		try {
			if ( undefined === v ) {
				return w.sessionStorage.getItem( k );
			}
			if ( null === v ) {
				w.sessionStorage.removeItem( k );
			} else {
				w.sessionStorage.setItem( k, v );
			}
		} catch ( e ) {}
		return null;
	}
	function clamp( v, a, b ) {
		return Math.min( b, Math.max( a, v ) );
	}
	function later( fn, ms ) {
		var id = w.setTimeout( fn, ms );
		cleanups.push( function () {
			w.clearTimeout( id );
		} );
		return id;
	}
	function onCleanup( fn ) {
		cleanups.push( fn );
	}
	function retrigger( node, cls ) {
		if ( ! node ) {
			return;
		}
		node.classList.remove( cls );
		void node.offsetWidth; // Restart the CSS animation.
		node.classList.add( cls );
	}
	function removeLater( node, ms ) {
		w.setTimeout( function () {
			if ( node && node.parentNode ) {
				node.parentNode.removeChild( node );
			}
		}, ms );
	}
	var LANE = 'M8.5 11c1.6 6.2 3 15.5 5.6 15.5 2.7 0 3.4-10.6 5.9-10.6s3.2 10.6 5.9 10.6c2.6 0 4-9.3 5.6-15.5';

	/* ---------------------------------------------------------------------
	 * Pause / play toggle (always wired, even when motion is off)
	 * ------------------------------------------------------------------- */
	var toggle = $( '[data-motion-toggle]' );
	function setToggle( on ) {
		if ( ! toggle ) {
			return;
		}
		var label = $( '[data-motion-label]', toggle );
		var icon = $( '.motion-toggle__icon', toggle );
		if ( label ) {
			label.textContent = on ? ( M.pause || 'Pause animations' ) : ( M.play || 'Play animations' );
		}
		if ( icon ) {
			icon.textContent = on ? '❚❚' : '▶';
		}
	}
	if ( toggle ) {
		if ( reduce ) {
			toggle.hidden = true;
		}
		setToggle( html.classList.contains( 'wy-motion' ) );
		toggle.addEventListener( 'click', function () {
			if ( html.classList.contains( 'wy-motion' ) ) {
				stopped = true;
				store( 'wyMotion', 'off' );
				cleanups.splice( 0 ).forEach( function ( fn ) {
					try {
						fn();
					} catch ( e ) {}
				} );
				html.classList.remove( 'wy-motion', 'wy-ready', 'wy-go', 'wy-intro', 'wy-arrive', 'wy-arrive-out' );
				setToggle( false );
			} else {
				store( 'wyMotion', null );
				w.location.reload();
			}
		} );
	}

	if ( ! html.classList.contains( 'wy-motion' ) ) {
		return;
	}

	/* ---------------------------------------------------------------------
	 * Shared frame scheduler: one scroll/resize listener for every effect
	 * ------------------------------------------------------------------- */
	var scrollFns = [];
	var ticking = false;
	function onScroll( fn ) {
		scrollFns.push( fn );
	}
	function tick() {
		ticking = false;
		if ( stopped ) {
			return;
		}
		var y = w.pageYOffset || html.scrollTop;
		scrollFns.forEach( function ( fn ) {
			run( 'scroll', function () {
				fn( y );
			} );
		} );
	}
	function requestTick() {
		if ( ! ticking ) {
			ticking = true;
			w.requestAnimationFrame( tick );
		}
	}
	w.addEventListener( 'scroll', requestTick, { passive: true } );
	w.addEventListener( 'resize', requestTick );
	onCleanup( function () {
		w.removeEventListener( 'scroll', requestTick );
		w.removeEventListener( 'resize', requestTick );
	} );

	/* ---------------------------------------------------------------------
	 * Go: the moment the page entrance starts
	 * ------------------------------------------------------------------- */
	var went = false;
	var goFns = [];
	function onGo( fn ) {
		if ( went ) {
			run( 'go', fn );
		} else {
			goFns.push( fn );
		}
	}
	function go() {
		if ( went || stopped ) {
			return;
		}
		went = true;
		html.classList.add( 'wy-go' );
		goFns.splice( 0 ).forEach( function ( fn ) {
			run( 'go', fn );
		} );
		requestTick();
	}

	/* ---------------------------------------------------------------------
	 * 1. Mark reveal targets (before .wy-ready, so nothing flashes)
	 * ------------------------------------------------------------------- */
	var REVEALS = [
		[ '.section__head', 'head' ],
		[ '.page-head h1, .sell-hero h1, .shop__id h1, .listing__title, .article__head h1, .app__head h1, .lost__copy h1', 'split' ],
		[ '.page-head__lead, .section__lead, .shop__tagline, .sell-hero .hero__lead, .app__head p, .article__meta', 'rise' ],
		[ '.page-head .plates > li, .site-foot .plates > li', 'swing', 60 ],
		[ '.crafts > li', 'card', 70 ],
		[ '.wynd-grid > *', 'card', 80 ],
		[ '.post-grid > *', 'card', 90 ],
		[ '.wynd-sched > li', 'right', 90 ],
		[ '.steps > .step', 'rise', 140 ],
		[ '.trust__list > li', 'rise', 110 ],
		[ '.trust__intro, .split__intro, .rv__summary', 'left' ],
		[ '.review-row > *, .rv__list .wynd-review, .reviews .wynd-review', 'postcard', 110 ],
		[ '.sell-band, .calc, .fee-strip, .maker-box, .table-scroll, .wynd-inbox, .post-navigation, .article__cta', 'rise' ],
		[ '.benefits > *, .facts__list > div, .shop__about > *, .shop__policies > *, .wynd-order, .wynd-mylist__item', 'rise', 80 ],
		[ '.plans > *', 'card', 120 ],
		[ '.faq__item', 'rise', 60 ],
		[ '.cmp tbody tr', 'fade', 70 ],
		[ '.dates__list > li, .book-card, .aside-note', 'right', 70 ],
		[ '.listing__main > section > h2, .shop__section > h2, .shop__about h2, .related h2', 'wipe' ],
		[ '.lgallery, .toolbar, .site-foot__base, .article__img, .sell-hero__img', 'fade' ],
		[ '.pills > *, .chips > li, .wynd-stat, .empty, .cmp-empty, .notice-box', 'pop', 50 ],
		[ '.rail__group, .wynd-dash__nav li', 'left', 50 ],
		[ '.wynd-card, .site-foot__grid > *', 'rise', 90 ],
		[ '.prose > :is(p, h2, h3, ul, ol, blockquote, figure)', 'rise', 40 ]
	];
	var EXCLUDE = '.hero, .compare-tray, .wy-curtain, .wynd-lcard__rating';
	var ROT = [ -3, 2.4, -1.6, 2.8, -2.2 ];

	function splitWords( node ) {
		if ( node.classList.contains( 'wy-split' ) || node.textContent.split( /\s+/ ).length > 40 ) {
			return false;
		}
		var i = 0;
		var frag = d.createDocumentFragment();
		Array.prototype.slice.call( node.childNodes ).forEach( function ( c ) {
			if ( 3 === c.nodeType ) {
				c.textContent.split( /(\s+)/ ).forEach( function ( part ) {
					if ( ! part ) {
						return;
					}
					if ( /^\s+$/.test( part ) ) {
						frag.appendChild( d.createTextNode( part ) );
						return;
					}
					var o = el( 'span', 'wy-w' );
					var inner = el( 'span', 'wy-w__i', o );
					inner.textContent = part;
					inner.style.setProperty( '--i', i++ );
					frag.appendChild( o );
				} );
			} else if ( 1 === c.nodeType ) {
				var o2 = el( 'span', 'wy-w' );
				var inner2 = el( 'span', 'wy-w__i', o2 );
				inner2.appendChild( c );
				inner2.style.setProperty( '--i', i++ );
				frag.appendChild( o2 );
			}
		} );
		node.textContent = '';
		node.appendChild( frag );
		node.classList.add( 'wy-split' );
		return true;
	}

	var revealTargets = [];
	run( 'mark', function () {
		var counts = new w.Map();
		REVEALS.forEach( function ( r ) {
			$$( r[ 0 ] ).forEach( function ( node ) {
				if ( node.hasAttribute( 'data-wy' ) || node.closest( EXCLUDE ) ) {
					return;
				}
				if ( 'split' === r[ 1 ] && ! splitWords( node ) ) {
					return;
				}
				var parent = node.parentNode;
				var n = counts.get( parent ) || 0;
				counts.set( parent, n + 1 );
				node.setAttribute( 'data-wy', r[ 1 ] );
				node.__wyStep = r[ 2 ] || 0;
				if ( 'postcard' === r[ 1 ] ) {
					node.style.setProperty( '--wy-rot', ROT[ n % ROT.length ] + 'deg' );
				}
				revealTargets.push( node );
			} );
		} );
		onCleanup( function () {
			revealTargets.forEach( function ( node ) {
				node.removeAttribute( 'data-wy' );
				node.classList.remove( 'is-in' );
			} );
		} );
	} );

	/* Small per-item indexes used by CSS staggers. */
	run( 'indexes', function () {
		$$( '.primary-nav .menu > li, .account-nav > *' ).forEach( function ( li, i, all ) {
			var siblings = Array.prototype.indexOf.call( li.parentNode.children, li );
			li.style.setProperty( '--i', siblings );
		} );
		$$( '.hero__streets .plates > li' ).forEach( function ( li, i ) {
			li.style.setProperty( '--i', i );
		} );
		$$( '.bars' ).forEach( function ( ul ) {
			$$( '.bars__track span', ul ).forEach( function ( s, i ) {
				s.style.setProperty( '--i', i );
			} );
		} );
	} );

	/* Icons that draw themselves: give each stroke a normalised length. */
	run( 'icons', function () {
		$$( '.trust__list .icon, .yes .icon, .benefit .icon' ).forEach( function ( icon ) {
			icon.classList.add( 'wy-draw-icon' );
			$$( 'path, circle, rect', icon ).forEach( function ( p, j ) {
				p.setAttribute( 'pathLength', '1' );
				p.style.setProperty( '--j', j );
			} );
		} );
		var host = $( '.brand--header .wynd-mark' );
		if ( host ) {
			var paths = $$( 'path', host );
			if ( paths[ 0 ] ) {
				paths[ 0 ].setAttribute( 'pathLength', '1' );
				paths[ 0 ].classList.add( 'wy-mark-lane' );
			}
		}
	} );

	/* Wordmark letters lift on hover; screen readers keep the plain name. */
	run( 'wordmark', function () {
		$$( '.brand__name' ).forEach( function ( name ) {
			var text = name.textContent;
			if ( ! text || text.length > 24 ) {
				return;
			}
			var sr = el( 'span', 'screen-reader-text' );
			sr.textContent = text;
			var vis = el( 'span' );
			vis.setAttribute( 'aria-hidden', 'true' );
			text.split( '' ).forEach( function ( ch, i ) {
				var s = el( 'span', 'wy-l', vis );
				s.textContent = ch;
				s.style.setProperty( '--i', i );
			} );
			name.textContent = '';
			name.appendChild( sr );
			name.appendChild( vis );
		} );
	} );

	/* ---------------------------------------------------------------------
	 * 2. Home hero: split title, background lanes, walker, ticker, typewriter
	 * ------------------------------------------------------------------- */
	var hero = $( '.hero' );
	run( 'hero-prep', function () {
		if ( ! hero ) {
			return;
		}
		var title = $( '.hero__title', hero );
		if ( title ) {
			splitWords( title );
		}
		var lanes = svg( 'svg', { 'class': 'wy-hero-lanes', viewBox: '0 0 1440 760', preserveAspectRatio: 'xMidYMid slice', 'aria-hidden': 'true', focusable: 'false' } );
		[
			'M-60 140 C 280 40, 520 290, 820 190 S 1300 60, 1520 170',
			'M-60 560 C 260 650, 560 400, 900 500 S 1320 660, 1520 540',
			'M-60 360 C 220 320, 440 450, 720 380 S 1180 250, 1520 330'
		].forEach( function ( dd ) {
			svg( 'path', { d: dd }, lanes );
		} );
		hero.insertBefore( lanes, hero.firstChild );
		onCleanup( function () {
			lanes.remove();
		} );
		onScroll( function ( y ) {
			if ( y < hero.offsetHeight + 200 ) {
				lanes.style.transform = 'translate3d(0,' + ( y * 0.18 ).toFixed( 1 ) + 'px,0)';
			}
		} );

		// Street ticker made from the plates and crafts already on the page.
		var areas = $$( '.hero__streets .plate' ).map( function ( p ) {
			return p.textContent.trim();
		} );
		var crafts = $$( '.crafts .craft__name' ).map( function ( p ) {
			return p.textContent.trim();
		} );
		var items = [];
		for ( var i = 0; i < Math.max( areas.length, crafts.length ); i++ ) {
			if ( areas[ i ] ) {
				items.push( [ areas[ i ], 'area' ] );
			}
			if ( crafts[ i ] ) {
				items.push( [ crafts[ i ], 'craft' ] );
			}
		}
		if ( items.length >= 3 ) {
			var base = items.slice();
			while ( items.length < 14 ) {
				items = items.concat( base );
			}
			var ticker = el( 'div', 'wy-ticker' );
			ticker.setAttribute( 'aria-hidden', 'true' );
			var track = el( 'div', 'wy-ticker__track', ticker );
			items.concat( items ).forEach( function ( it ) {
				var s = el( 'span', 'wy-ticker__item wy-ticker__item--' + it[ 1 ], track );
				s.textContent = it[ 0 ];
			} );
			hero.parentNode.insertBefore( ticker, hero.nextSibling );
			onCleanup( function () {
				ticker.remove();
			} );
		}
	} );

	/* ---------------------------------------------------------------------
	 * Ready: hidden states now apply; the page can start
	 * ------------------------------------------------------------------- */
	html.classList.add( 'wy-ready' );

	/* Safety net: if the entrance never started (an error in the intro, say),
	 * show everything after 7s rather than leave content hidden. */
	later( function () {
		if ( hero ) {
			hero.classList.add( 'is-go' );
		}
		if ( went ) {
			return;
		}
		go();
		revealTargets.forEach( function ( n ) {
			n.classList.add( 'is-in' );
		} );
	}, 7000 );

	/* ---------------------------------------------------------------------
	 * 3. Intro / arrival
	 * ------------------------------------------------------------------- */
	run( 'start', function () {
		if ( html.classList.contains( 'wy-intro' ) && ! framed ) {
			sess( 'wyIntro', '1' );
			intro();
			return;
		}
		html.classList.remove( 'wy-intro' );
		if ( html.classList.contains( 'wy-arrive' ) ) {
			w.requestAnimationFrame( function () {
				html.classList.add( 'wy-arrive-out' );
				go();
				later( function () {
					html.classList.remove( 'wy-arrive', 'wy-arrive-out' );
				}, 800 );
			} );
			return;
		}
		w.requestAnimationFrame( go );
	} );

	function intro() {
		var name = M.name || ( $( '.brand__name .screen-reader-text' ) || {} ).textContent || 'Wyndwares';
		var box = el( 'div', 'wy-curtain' );
		el( 'div', 'wy-curtain__half wy-curtain__half--top', box );
		el( 'div', 'wy-curtain__half wy-curtain__half--bot', box );
		var stage = el( 'div', 'wy-curtain__stage', box );
		stage.setAttribute( 'aria-hidden', 'true' );
		var mark = svg( 'svg', { 'class': 'wy-curtain__mark', viewBox: '0 0 40 40' }, stage );
		svg( 'rect', { 'class': 'wy-i-frame', x: '3.6', y: '3.6', width: '32.8', height: '32.8', rx: '5.5', fill: 'none', stroke: '#fff', 'stroke-opacity': '.6', pathLength: '1' }, mark );
		svg( 'path', { 'class': 'wy-i-lane', d: LANE, fill: 'none', stroke: '#fff', 'stroke-width': '5.2', 'stroke-linecap': 'round', 'stroke-linejoin': 'round', pathLength: '1' }, mark );
		svg( 'path', { 'class': 'wy-i-dash', d: LANE, fill: 'none', stroke: '#EDB23A', 'stroke-width': '1.3', 'stroke-dasharray': '1.9 2.1', 'stroke-linecap': 'round' }, mark );
		var word = el( 'p', 'wy-curtain__word', stage );
		name.split( '' ).forEach( function ( ch, i ) {
			var s = el( 'span', '', word );
			s.textContent = ' ' === ch ? ' ' : ch;
			s.style.setProperty( '--i', i );
		} );
		if ( M.tagline ) {
			el( 'p', 'wy-curtain__tag', stage ).textContent = M.tagline;
		}
		var skip = el( 'button', 'wy-curtain__skip', box );
		skip.type = 'button';
		skip.textContent = M.skip || 'Skip intro';
		d.body.appendChild( box );

		var opened = false;
		function open() {
			if ( opened ) {
				return;
			}
			opened = true;
			box.classList.add( 'is-open' );
			html.classList.remove( 'wy-intro' );
			go();
			w.setTimeout( function () {
				box.remove();
			}, 1000 );
			d.removeEventListener( 'keydown', onKey );
		}
		function onKey( e ) {
			if ( 'Tab' !== e.key && 'Shift' !== e.key ) {
				open();
			}
		}
		skip.addEventListener( 'click', open );
		box.addEventListener( 'click', open );
		d.addEventListener( 'keydown', onKey );
		w.setTimeout( open, 2100 );
		onCleanup( function () {
			box.remove();
		} );
	}

	/* ---------------------------------------------------------------------
	 * 4. Reveals on scroll
	 * ------------------------------------------------------------------- */
	var supportsIO = 'IntersectionObserver' in w;
	function watch( nodes, fn, opts ) {
		if ( ! nodes.length ) {
			return;
		}
		if ( ! supportsIO ) {
			nodes.forEach( fn );
			return;
		}
		var io = new w.IntersectionObserver( function ( entries ) {
			entries.forEach( function ( en ) {
				if ( en.isIntersecting ) {
					io.unobserve( en.target );
					run( 'watch', function () {
						fn( en.target );
					} );
				}
			} );
		}, opts || { rootMargin: '0px 0px -8% 0px', threshold: 0 } );
		nodes.forEach( function ( n ) {
			io.observe( n );
		} );
		onCleanup( function () {
			io.disconnect();
		} );
	}

	onGo( function () {
		// Items that arrive together are staggered within their group, so a card far
		// down a long grid starts straight away when it scrolls in.
		if ( supportsIO ) {
			var rio = new w.IntersectionObserver( function ( entries ) {
				var batch = new w.Map();
				entries.forEach( function ( en ) {
					if ( ! en.isIntersecting ) {
						return;
					}
					var n = en.target;
					rio.unobserve( n );
					var k = batch.get( n.parentNode ) || 0;
					batch.set( n.parentNode, k + 1 );
					if ( n.__wyStep ) {
						n.style.setProperty( '--wy-d', Math.min( k, 8 ) * n.__wyStep + 'ms' );
					}
					n.classList.add( 'is-in' );
				} );
			}, { rootMargin: '0px 0px -8% 0px', threshold: 0 } );
			revealTargets.forEach( function ( n ) {
				rio.observe( n );
			} );
			onCleanup( function () {
				rio.disconnect();
			} );
		} else {
			revealTargets.forEach( function ( n ) {
				n.classList.add( 'is-in' );
			} );
		}

		// Stars fill from left; review bars grow.
		var stars = $$( '.wynd-stars' ).filter( function ( s ) {
			return ! s.closest( '.wynd-lcard__rating' );
		} );
		stars.forEach( function ( s ) {
			s.classList.add( 'wy-st' );
		} );
		onCleanup( function () {
			stars.forEach( function ( s ) {
				s.classList.remove( 'wy-st', 'is-in' );
			} );
		} );
		watch( stars.concat( $$( '.bars' ) ), function ( n ) {
			n.classList.add( 'is-in' );
		} );

		// Numbers count up once.
		watch( $$( '.rv__avg, .wynd-stat strong, .plan__price' ), countUp, { threshold: 0.6 } );
	} );

	function countUp( node ) {
		var tn = null;
		var walker = d.createTreeWalker( node, 4, null );
		while ( walker.nextNode() ) {
			if ( /\d/.test( walker.currentNode.nodeValue ) ) {
				tn = walker.currentNode;
				break;
			}
		}
		if ( ! tn ) {
			return;
		}
		var original = tn.nodeValue;
		var m = original.match( /^(\D*?)(\d[\d,]*(?:\.\d+)?)(.*)$/ );
		if ( ! m ) {
			return;
		}
		var target = parseFloat( m[ 2 ].replace( /,/g, '' ) );
		if ( ! target || target > 1e7 ) {
			return;
		}
		var dec = ( m[ 2 ].split( '.' )[ 1 ] || '' ).length;
		var commas = m[ 2 ].indexOf( ',' ) > -1;
		var t0 = null;
		var dur = 1400;
		function fmt( v ) {
			var s = v.toFixed( dec );
			if ( commas ) {
				var parts = s.split( '.' );
				parts[ 0 ] = parts[ 0 ].replace( /\B(?=(\d{3})+(?!\d))/g, ',' );
				s = parts.join( '.' );
			}
			return m[ 1 ] + s + m[ 3 ];
		}
		function step( t ) {
			if ( stopped ) {
				tn.nodeValue = original;
				return;
			}
			if ( null === t0 ) {
				t0 = t;
			}
			var p = clamp( ( t - t0 ) / dur, 0, 1 );
			var e = 1 - Math.pow( 2, -10 * p );
			tn.nodeValue = p < 1 ? fmt( target * e ) : original;
			if ( p < 1 ) {
				w.requestAnimationFrame( step );
			}
		}
		tn.nodeValue = fmt( 0 );
		w.requestAnimationFrame( step );
	}

	/* ---------------------------------------------------------------------
	 * 5. Hero entrance, lane walker, pointer parallax, typewriter
	 * ------------------------------------------------------------------- */
	run( 'hero', function () {
		if ( ! hero ) {
			return;
		}
		onGo( function () {
			w.requestAnimationFrame( function () {
				hero.classList.add( 'is-go' );
			} );
		} );
		onCleanup( function () {
			hero.classList.remove( 'is-go' );
		} );

		var lane = $( '.lane', hero );
		var road = lane && $( '.lane__road', lane );
		var stops = lane ? $$( '.stop', lane ) : [];
		var wide = w.matchMedia( '(min-width: 961px)' );
		if ( ! lane || ! road || ! road.getTotalLength ) {
			return;
		}
		var walker = el( 'span', 'wy-walker', lane );
		walker.setAttribute( 'aria-hidden', 'true' );
		var total = road.getTotalLength();
		var cur = 0;
		var target = 0.06;
		var px = 0;
		var py = 0;
		var tpx = 0;
		var tpy = 0;
		var raf = 0;
		var visible = true;
		var ready = false;
		var DEPTH = [ 14, 22, 12, 26 ];
		var RATE = [ 0.05, 0.1, 0.07, 0.13 ];
		var tops = [];
		function measure() {
			tops = stops.map( function ( s ) {
				return s.offsetTop;
			} );
		}
		measure();
		w.addEventListener( 'resize', measure );
		onCleanup( function () {
			w.removeEventListener( 'resize', measure );
		} );

		function frame() {
			raf = 0;
			if ( stopped || ! wide.matches ) {
				return;
			}
			cur += ( target - cur ) * 0.075;
			px += ( tpx - px ) * 0.08;
			py += ( tpy - py ) * 0.08;
			var W = lane.clientWidth;
			var H = lane.clientHeight;
			var pt = road.getPointAtLength( clamp( cur, 0, 1 ) * total );
			var x = pt.x / 480 * W;
			var y = pt.y / 640 * H;
			walker.style.transform = 'translate3d(' + x.toFixed( 1 ) + 'px,' + y.toFixed( 1 ) + 'px,0)';
			var sy = w.pageYOffset;
			stops.forEach( function ( s, i ) {
				var dpt = DEPTH[ i % 4 ];
				s.style.transform = 'translate3d(' + ( px * dpt ).toFixed( 1 ) + 'px,' + ( py * dpt - sy * RATE[ i % 4 ] ).toFixed( 1 ) + 'px,0)';
				s.classList.toggle( 'is-lit', ready && y >= tops[ i ] + 24 );
			} );
			if ( Math.abs( target - cur ) > 0.0005 || Math.abs( tpx - px ) > 0.002 || Math.abs( tpy - py ) > 0.002 ) {
				kick();
			}
		}
		function kick() {
			if ( ! raf && visible && ! stopped ) {
				raf = w.requestAnimationFrame( frame );
			}
		}
		onScroll( function ( y ) {
			if ( ! ready ) {
				return;
			}
			var span = Math.max( 1, hero.offsetTop + hero.offsetHeight - w.innerHeight * 0.45 );
			target = clamp( 0.1 + ( y / span ) * 0.9, 0.04, 0.985 );
			kick();
		} );
		if ( fine ) {
			hero.addEventListener( 'pointermove', function ( e ) {
				var r = hero.getBoundingClientRect();
				tpx = ( ( e.clientX - r.left ) / r.width - 0.5 ) * 2;
				tpy = ( ( e.clientY - r.top ) / r.height - 0.5 ) * 2;
				kick();
			} );
			hero.addEventListener( 'pointerleave', function () {
				tpx = 0;
				tpy = 0;
				kick();
			} );
		}
		if ( supportsIO ) {
			var vio = new w.IntersectionObserver( function ( en ) {
				visible = en[ 0 ].isIntersecting;
				kick();
			} );
			vio.observe( hero );
			onCleanup( function () {
				vio.disconnect();
			} );
		}
		onGo( function () {
			// The lane draws for ~2s (CSS); the walker sets off once it is drawn.
			later( function () {
				ready = true;
				walker.classList.add( 'is-on' );
				requestTick();
				kick();
			}, 1900 );
		} );
		onCleanup( function () {
			if ( raf ) {
				w.cancelAnimationFrame( raf );
			}
			walker.remove();
			stops.forEach( function ( s ) {
				s.style.transform = '';
				s.classList.remove( 'is-lit' );
			} );
		} );
	} );

	run( 'typewriter', function () {
		var input = $( '#finder-q' );
		var phrases = M.phrases || [];
		if ( ! input || ! phrases.length ) {
			return;
		}
		var original = input.getAttribute( 'placeholder' ) || '';
		var pi = 0;
		var ci = 0;
		var del = false;
		var timer = 0;
		function idle() {
			return ! input.value && d.activeElement !== input;
		}
		function step() {
			if ( stopped ) {
				return;
			}
			if ( ! idle() ) {
				input.setAttribute( 'placeholder', original );
				timer = w.setTimeout( step, 1200 );
				return;
			}
			var p = phrases[ pi % phrases.length ];
			if ( ! del ) {
				ci++;
				input.setAttribute( 'placeholder', p.slice( 0, ci ) + ( ci < p.length ? '|' : '' ) );
				if ( ci >= p.length ) {
					del = true;
					timer = w.setTimeout( step, 1700 );
					return;
				}
				timer = w.setTimeout( step, 55 + Math.random() * 60 );
			} else {
				ci--;
				input.setAttribute( 'placeholder', p.slice( 0, ci ) );
				if ( ci <= 0 ) {
					del = false;
					pi++;
					timer = w.setTimeout( step, 350 );
					return;
				}
				timer = w.setTimeout( step, 28 );
			}
		}
		onGo( function () {
			timer = w.setTimeout( step, 2400 );
		} );
		onCleanup( function () {
			w.clearTimeout( timer );
			input.setAttribute( 'placeholder', original );
		} );
	} );

	/* ---------------------------------------------------------------------
	 * 6. Header: scroll progress, shadow, nav glider
	 * ------------------------------------------------------------------- */
	run( 'header', function () {
		var head = $( '.site-head' );
		if ( ! head ) {
			return;
		}
		onScroll( function ( y ) {
			var max = Math.max( 1, html.scrollHeight - w.innerHeight );
			head.style.setProperty( '--wy-p', clamp( y / max, 0, 1 ).toFixed( 4 ) );
			head.classList.toggle( 'is-scrolled', y > 8 );
		} );
		onCleanup( function () {
			head.classList.remove( 'is-scrolled' );
			head.style.removeProperty( '--wy-p' );
		} );
	} );

	run( 'glider', function () {
		var menu = $( '.primary-nav .menu' );
		if ( ! menu || ! fine ) {
			return;
		}
		var glider = el( 'span', 'wy-glider', menu );
		glider.setAttribute( 'aria-hidden', 'true' );
		function current() {
			return $( '.current-menu-item > a, .current_page_item > a, .current-menu-ancestor > a', menu );
		}
		function moveTo( a ) {
			if ( ! a || w.innerWidth <= 900 ) {
				glider.classList.remove( 'is-on' );
				return;
			}
			var mr = menu.getBoundingClientRect();
			var r = a.getBoundingClientRect();
			glider.style.width = r.width + 'px';
			glider.style.transform = 'translateX(' + ( r.left - mr.left ) + 'px)';
			glider.classList.add( 'is-on' );
		}
		$$( 'a', menu ).forEach( function ( a ) {
			a.addEventListener( 'mouseenter', function () {
				moveTo( a );
			} );
			a.addEventListener( 'focus', function () {
				moveTo( a );
			} );
		} );
		menu.addEventListener( 'mouseleave', function () {
			moveTo( current() );
		} );
		onGo( function () {
			later( function () {
				moveTo( current() );
			}, 700 );
		} );
		w.addEventListener( 'resize', function () {
			moveTo( current() );
		} );
		onCleanup( function () {
			glider.remove();
		} );
	} );

	/* ---------------------------------------------------------------------
	 * 7. Buttons: magnetic pull and ink ripples
	 * ------------------------------------------------------------------- */
	run( 'magnetic', function () {
		if ( ! fine ) {
			return;
		}
		$$( '.btn:not(.btn--wide), .wynd-btn:not(.wynd-btn--wide)' ).forEach( function ( b ) {
			b.classList.add( 'wy-mag' );
			b.addEventListener( 'pointermove', function ( e ) {
				var r = b.getBoundingClientRect();
				var x = clamp( ( e.clientX - r.left - r.width / 2 ) * 0.22, -8, 8 );
				var y = clamp( ( e.clientY - r.top - r.height / 2 ) * 0.3, -6, 6 );
				b.classList.add( 'is-mag' );
				b.style.translate = x.toFixed( 1 ) + 'px ' + y.toFixed( 1 ) + 'px';
			} );
			b.addEventListener( 'pointerleave', function () {
				b.classList.remove( 'is-mag' );
				b.style.translate = '';
			} );
		} );
		onCleanup( function () {
			$$( '.wy-mag' ).forEach( function ( b ) {
				b.style.translate = '';
				b.classList.remove( 'wy-mag', 'is-mag' );
			} );
		} );
	} );

	function onRipple( e ) {
		if ( stopped ) {
			return;
		}
		var b = e.target.closest && e.target.closest( '.btn, .wynd-btn' );
		if ( ! b || b.disabled ) {
			return;
		}
		var r = b.getBoundingClientRect();
		var s = el( 'span', 'wy-ripple', b );
		s.setAttribute( 'aria-hidden', 'true' );
		s.style.left = ( e.clientX - r.left ) + 'px';
		s.style.top = ( e.clientY - r.top ) + 'px';
		s.style.setProperty( '--wy-rs', ( Math.max( r.width, r.height ) * 2.4 / 12 ).toFixed( 1 ) );
		removeLater( s, 700 );
	}
	d.addEventListener( 'pointerdown', onRipple );
	onCleanup( function () {
		d.removeEventListener( 'pointerdown', onRipple );
	} );

	/* ---------------------------------------------------------------------
	 * 8. Cards: 3D tilt with a glare that follows the pointer
	 * ------------------------------------------------------------------- */
	run( 'tilt', function () {
		if ( ! fine ) {
			return;
		}
		var SETS = [
			[ '.wynd-lcard', '.wynd-lcard__media', 7 ],
			[ '.craft', '.craft__img', 9 ],
			[ '.stop__card', null, 6 ],
			[ '.pcard, .post-grid > article', '.pcard__media', 6 ]
		];
		var tilted = [];
		SETS.forEach( function ( set ) {
			$$( set[ 0 ] ).forEach( function ( host ) {
				var target = set[ 1 ] ? $( set[ 1 ], host ) : host;
				if ( ! target || target.classList.contains( 'wy-tilt' ) ) {
					return;
				}
				var max = set[ 2 ];
				var glare = null;
				target.classList.add( 'wy-tilt' );
				tilted.push( target );
				host.addEventListener( 'pointerenter', function () {
					if ( ! glare ) {
						glare = el( 'span', 'wy-glare', target );
						glare.setAttribute( 'aria-hidden', 'true' );
					}
					target.classList.add( 'is-tilting' );
				} );
				host.addEventListener( 'pointermove', function ( e ) {
					var r = target.getBoundingClientRect();
					var x = clamp( ( e.clientX - r.left ) / r.width, 0, 1 );
					var y = clamp( ( e.clientY - r.top ) / r.height, 0, 1 );
					target.style.setProperty( '--ry', ( ( x - 0.5 ) * max * 2 ).toFixed( 2 ) + 'deg' );
					target.style.setProperty( '--rx', ( ( 0.5 - y ) * max * 2 ).toFixed( 2 ) + 'deg' );
					target.style.setProperty( '--gx', ( x * 100 ).toFixed( 1 ) + '%' );
					target.style.setProperty( '--gy', ( y * 100 ).toFixed( 1 ) + '%' );
				} );
				host.addEventListener( 'pointerleave', function () {
					target.classList.remove( 'is-tilting' );
					target.style.setProperty( '--rx', '0deg' );
					target.style.setProperty( '--ry', '0deg' );
				} );
			} );
		} );
		onCleanup( function () {
			tilted.forEach( function ( t ) {
				t.classList.remove( 'wy-tilt', 'is-tilting' );
				$$( '.wy-glare', t ).forEach( function ( g ) {
					g.remove();
				} );
			} );
		} );
	} );

	/* ---------------------------------------------------------------------
	 * 9. Save heart burst, compare fly-to-tray, live number ticks
	 * ------------------------------------------------------------------- */
	var lastSave = null;
	function onSaveClick( e ) {
		var b = e.target.closest && e.target.closest( '[data-wynd-save]' );
		if ( b ) {
			lastSave = b;
		}
	}
	function burst( b ) {
		var r = b.getBoundingClientRect();
		var cx = r.left + r.width / 2;
		var cy = r.top + r.height / 2;
		var colors = [ 'var(--brick)', 'var(--marigold)', 'var(--enamel)', 'var(--moss)' ];
		for ( var i = 0; i < 12; i++ ) {
			var a = ( i / 12 ) * Math.PI * 2 + Math.random() * 0.4;
			var dist = 26 + Math.random() * 26;
			var s = el( 'span', 'wy-spark' + ( i % 3 ? '' : ' wy-spark--heart' ), d.body );
			s.setAttribute( 'aria-hidden', 'true' );
			s.style.left = cx + 'px';
			s.style.top = cy + 'px';
			s.style.setProperty( '--dx', ( Math.cos( a ) * dist ).toFixed( 1 ) + 'px' );
			s.style.setProperty( '--dy', ( Math.sin( a ) * dist ).toFixed( 1 ) + 'px' );
			s.style.setProperty( '--dr', ( Math.random() * 90 - 45 ).toFixed( 0 ) + 'deg' );
			s.style.setProperty( '--wy-c', colors[ i % colors.length ] );
			removeLater( s, 900 );
		}
	}
	function onSaved( e ) {
		if ( stopped || ! e.detail ) {
			return;
		}
		var id = String( e.detail.id );
		var b = lastSave && lastSave.getAttribute( 'data-wynd-save' ) === id ? lastSave : $( '[data-wynd-save="' + id + '"]' );
		if ( ! b ) {
			return;
		}
		if ( e.detail.saved ) {
			retrigger( b, 'wy-thump' );
			burst( b );
		} else {
			retrigger( b, 'wy-deflate' );
		}
	}
	d.addEventListener( 'click', onSaveClick, true );
	d.addEventListener( 'wynd:saved', onSaved );
	onCleanup( function () {
		d.removeEventListener( 'click', onSaveClick, true );
		d.removeEventListener( 'wynd:saved', onSaved );
	} );

	function onCompareClick( e ) {
		if ( stopped ) {
			return;
		}
		var b = e.target.closest && e.target.closest( '[data-compare-toggle]' );
		if ( ! b || 'true' !== b.getAttribute( 'aria-pressed' ) ) {
			return;
		}
		var card = b.closest( '.wynd-lcard' );
		var img = card ? $( '.wynd-lcard__media img', card ) : $( '[data-gallery-main]' );
		var li = $$( '[data-compare-list] li' ).pop();
		if ( ! img || ! li || ! img.animate ) {
			return;
		}
		var from = ( card ? $( '.wynd-lcard__media', card ) : img ).getBoundingClientRect();
		var to = li.getBoundingClientRect();
		var size = Math.min( from.width, 220 );
		var fly = el( 'span', 'wy-fly', d.body );
		fly.setAttribute( 'aria-hidden', 'true' );
		fly.style.backgroundImage = 'url("' + ( img.currentSrc || img.src ) + '")';
		fly.style.width = size + 'px';
		fly.style.height = size + 'px';
		fly.style.left = ( from.left + from.width / 2 - size / 2 ) + 'px';
		fly.style.top = ( from.top + from.height / 2 - size / 2 ) + 'px';
		var dx = ( to.left + to.width / 2 ) - ( from.left + from.width / 2 );
		var dy = ( to.top + to.height / 2 ) - ( from.top + from.height / 2 );
		var end = Math.max( 0.08, to.height / size );
		var anim = fly.animate( [
			{ transform: 'translate(0,0) scale(1) rotate(0deg)', opacity: 1 },
			{ offset: 0.45, transform: 'translate(' + dx * 0.4 + 'px,' + ( dy * 0.4 - 90 ) + 'px) scale(.5) rotate(-8deg)', opacity: 1 },
			{ transform: 'translate(' + dx + 'px,' + dy + 'px) scale(' + end + ') rotate(0deg)', opacity: 0.3 }
		], { duration: 780, easing: 'cubic-bezier(.45,0,.2,1)' } );
		anim.onfinish = function () {
			fly.remove();
			retrigger( li, 'wy-new' );
		};
	}
	d.addEventListener( 'click', onCompareClick );
	onCleanup( function () {
		d.removeEventListener( 'click', onCompareClick );
	} );

	run( 'observers', function () {
		if ( ! ( 'MutationObserver' in w ) ) {
			return;
		}
		var mos = [];
		function observe( node, fn, opts ) {
			var mo = new w.MutationObserver( function () {
				if ( ! stopped ) {
					run( 'mutation', fn );
				}
			} );
			mo.observe( node, opts || { childList: true, characterData: true, subtree: true } );
			mos.push( mo );
		}
		var list = $( '[data-compare-list]' );
		if ( list ) {
			var seen = $$( 'li', list ).map( function ( li ) {
				return li.textContent;
			} );
			observe( list, function () {
				var now = [];
				$$( 'li', list ).forEach( function ( li ) {
					now.push( li.textContent );
					if ( seen.indexOf( li.textContent ) < 0 ) {
						li.classList.add( 'wy-new' );
					}
				} );
				seen = now;
			}, { childList: true } );
		}
		$$( '[data-compare-count], [data-calc-starter], [data-calc-studio], [data-calc-sales], [data-wynd-total]' ).forEach( function ( n ) {
			var last = n.textContent;
			observe( n, function () {
				if ( n.textContent !== last ) {
					last = n.textContent;
					retrigger( n, n.hasAttribute( 'data-compare-count' ) ? 'wy-bump' : 'wy-tick' );
				}
			} );
		} );
		$$( '[data-calc-verdict]' ).forEach( function ( n ) {
			var last = n.textContent;
			var box = n.closest( '.calc__verdict' ) || n;
			observe( n, function () {
				if ( n.textContent !== last ) {
					last = n.textContent;
					retrigger( box, 'wy-flash' );
				}
			} );
		} );
		onCleanup( function () {
			mos.forEach( function ( mo ) {
				mo.disconnect();
			} );
		} );
	} );

	/* ---------------------------------------------------------------------
	 * 10. Sell band: spotlight, marching lanes
	 * ------------------------------------------------------------------- */
	run( 'sell-band', function () {
		$$( '.sell-band' ).forEach( function ( band ) {
			var lanes = svg( 'svg', { 'class': 'wy-band-lanes', viewBox: '0 0 1200 320', preserveAspectRatio: 'xMidYMid slice', 'aria-hidden': 'true', focusable: 'false' } );
			var dd = 'M-40 250 C 220 170, 420 330, 640 230 S 1020 90, 1240 160';
			svg( 'path', { d: dd }, lanes );
			svg( 'path', { d: dd }, lanes );
			band.insertBefore( lanes, band.firstChild );
			if ( fine ) {
				band.addEventListener( 'pointermove', function ( e ) {
					var r = band.getBoundingClientRect();
					band.style.setProperty( '--sx', ( e.clientX - r.left ) + 'px' );
					band.style.setProperty( '--sy', ( e.clientY - r.top ) + 'px' );
				} );
			}
			onCleanup( function () {
				lanes.remove();
			} );
		} );
	} );

	/* ---------------------------------------------------------------------
	 * 11. Marching-ants borders on the featured plan and the booking card
	 * ------------------------------------------------------------------- */
	run( 'ants', function () {
		var nodes = $$( '.plan--main, .book-card' );
		if ( ! nodes.length ) {
			return;
		}
		var ro = 'ResizeObserver' in w ? new w.ResizeObserver( function ( entries ) {
			entries.forEach( function ( en ) {
				size( en.target );
			} );
		} ) : null;
		function size( node ) {
			var rect = node.__wyAnts;
			if ( ! rect ) {
				return;
			}
			var wd = node.offsetWidth;
			var ht = node.offsetHeight;
			rect.setAttribute( 'width', Math.max( 0, wd - 3 ) );
			rect.setAttribute( 'height', Math.max( 0, ht - 3 ) );
		}
		nodes.forEach( function ( node ) {
			var radius = parseFloat( w.getComputedStyle( node ).borderTopLeftRadius ) || 14;
			var s = svg( 'svg', { 'class': 'wy-ants' + ( node.classList.contains( 'plan--main' ) ? ' wy-ants--always' : '' ), 'aria-hidden': 'true', focusable: 'false' } );
			node.__wyAnts = svg( 'rect', { x: '1.5', y: '1.5', rx: radius, ry: radius }, s );
			node.appendChild( s );
			size( node );
			if ( ro ) {
				ro.observe( node );
			}
		} );
		onCleanup( function () {
			if ( ro ) {
				ro.disconnect();
			}
			$$( '.wy-ants' ).forEach( function ( s ) {
				s.remove();
			} );
		} );
	} );

	/* ---------------------------------------------------------------------
	 * 12. FAQ accordions open and close smoothly
	 * ------------------------------------------------------------------- */
	run( 'faq', function () {
		$$( '.faq__item' ).forEach( function ( det ) {
			var sum = $( 'summary', det );
			if ( ! sum || ! det.animate ) {
				return;
			}
			var anim = null;
			sum.addEventListener( 'click', function ( e ) {
				if ( stopped ) {
					return;
				}
				e.preventDefault();
				if ( anim ) {
					anim.cancel();
				}
				var closing = det.open;
				var start = det.offsetHeight;
				var border = parseFloat( w.getComputedStyle( det ).borderBottomWidth ) || 0;
				if ( ! closing ) {
					det.open = true;
				}
				var end = closing ? sum.offsetHeight + border : det.offsetHeight;
				det.style.overflow = 'hidden';
				anim = det.animate( { height: [ start + 'px', end + 'px' ] }, { duration: closing ? 360 : 480, easing: 'cubic-bezier(.16,1,.3,1)' } );
				anim.onfinish = function () {
					anim = null;
					if ( closing ) {
						det.open = false;
					}
					det.style.overflow = '';
				};
			} );
		} );
	} );

	/* ---------------------------------------------------------------------
	 * 13. Listing gallery: crossfade and a loupe to see the making
	 * ------------------------------------------------------------------- */
	run( 'gallery', function () {
		$$( '[data-gallery]' ).forEach( function ( g ) {
			var main = $( '[data-gallery-main]', g );
			var fig = $( '.lgallery__main', g );
			if ( ! main || ! fig ) {
				return;
			}
			g.addEventListener( 'click', function ( e ) {
				if ( ! stopped && e.target.closest( '.lgallery__thumb' ) ) {
					retrigger( main, 'wy-swap' );
				}
			} );
			if ( ! fine ) {
				return;
			}
			fig.addEventListener( 'pointerenter', function () {
				if ( ! stopped ) {
					fig.classList.add( 'is-loupe' );
				}
			} );
			fig.addEventListener( 'pointermove', function ( e ) {
				var r = fig.getBoundingClientRect();
				main.style.transformOrigin = ( ( e.clientX - r.left ) / r.width * 100 ).toFixed( 1 ) + '% ' + ( ( e.clientY - r.top ) / r.height * 100 ).toFixed( 1 ) + '%';
			} );
			fig.addEventListener( 'pointerleave', function () {
				fig.classList.remove( 'is-loupe' );
			} );
			onCleanup( function () {
				fig.classList.remove( 'is-loupe' );
				main.style.transformOrigin = '';
			} );
		} );
	} );

	/* ---------------------------------------------------------------------
	 * 14. Maker shop: cover parallax, tab line that follows the section
	 * ------------------------------------------------------------------- */
	run( 'shop', function () {
		var cover = $( '.shop__cover' );
		if ( cover ) {
			onScroll( function ( y ) {
				var room = cover.offsetHeight * 0.075;
				cover.style.setProperty( '--wy-cov', clamp( y * 0.22, 0, room ).toFixed( 1 ) + 'px' );
			} );
		}
		var nav = $( '.shop__tabs' );
		if ( ! nav ) {
			return;
		}
		var tabs = $$( 'a[href^="#"]', nav );
		var line = el( 'span', 'wy-tabline', nav );
		line.setAttribute( 'aria-hidden', 'true' );
		var active = tabs[ 0 ];
		function moveTo( a ) {
			if ( ! a ) {
				return;
			}
			line.style.width = ( a.offsetWidth * 0.7 ) + 'px';
			line.style.transform = 'translateX(' + ( a.offsetLeft + a.offsetWidth * 0.15 ) + 'px)';
		}
		function setActive( a ) {
			active = a;
			tabs.forEach( function ( t ) {
				t.classList.toggle( 'is-current', t === a );
			} );
			moveTo( a );
		}
		tabs.forEach( function ( a ) {
			a.addEventListener( 'mouseenter', function () {
				moveTo( a );
			} );
			a.addEventListener( 'focus', function () {
				moveTo( a );
			} );
		} );
		nav.addEventListener( 'mouseleave', function () {
			moveTo( active );
		} );
		if ( supportsIO ) {
			var io = new w.IntersectionObserver( function ( entries ) {
				entries.forEach( function ( en ) {
					if ( en.isIntersecting ) {
						var a = tabs.filter( function ( t ) {
							return t.getAttribute( 'href' ) === '#' + en.target.id;
						} )[ 0 ];
						if ( a ) {
							setActive( a );
						}
					}
				} );
			}, { rootMargin: '-30% 0px -60% 0px' } );
			tabs.forEach( function ( a ) {
				var sec = d.getElementById( a.getAttribute( 'href' ).slice( 1 ) );
				if ( sec ) {
					io.observe( sec );
				}
			} );
			onCleanup( function () {
				io.disconnect();
			} );
		}
		onGo( function () {
			later( function () {
				setActive( active );
			}, 300 );
		} );
		onCleanup( function () {
			line.remove();
			tabs.forEach( function ( t ) {
				t.classList.remove( 'is-current' );
			} );
		} );
	} );

	/* ---------------------------------------------------------------------
	 * 15. Messages pop in; back-to-top plate with a progress ring
	 * ------------------------------------------------------------------- */
	run( 'messages', function () {
		$$( '.wynd-thread__msgs' ).forEach( function ( list ) {
			$$( '.wynd-msg', list ).slice( -10 ).forEach( function ( m, i ) {
				m.style.setProperty( '--i', i );
				m.classList.add( 'wy-msg-in' );
			} );
		} );
	} );

	run( 'top', function () {
		var b = el( 'button', 'wy-top', d.body );
		b.type = 'button';
		b.setAttribute( 'aria-label', M.top || 'Back to top' );
		b.tabIndex = -1;
		var ring = svg( 'svg', { 'class': 'wy-top__ring', viewBox: '0 0 52 52', 'aria-hidden': 'true', focusable: 'false' }, b );
		svg( 'circle', { 'class': 'wy-top__track', cx: '26', cy: '26', r: '23' }, ring );
		svg( 'circle', { 'class': 'wy-top__fill', cx: '26', cy: '26', r: '23', pathLength: '1' }, ring );
		var arrow = svg( 'svg', { 'class': 'wy-top__arrow', viewBox: '0 0 24 24', fill: 'none', stroke: 'currentColor', 'stroke-width': '2.2', 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'aria-hidden': 'true', focusable: 'false' }, b );
		svg( 'path', { d: 'M12 19V5M6 11l6-6 6 6' }, arrow );
		onScroll( function ( y ) {
			var max = Math.max( 1, html.scrollHeight - w.innerHeight );
			b.style.setProperty( '--wy-top', ( 1 - clamp( y / max, 0, 1 ) ).toFixed( 4 ) );
			var on = y > w.innerHeight * 0.9;
			b.classList.toggle( 'is-on', on );
			b.tabIndex = on ? 0 : -1;
		} );
		b.addEventListener( 'click', function () {
			w.scrollTo( { top: 0, behavior: 'smooth' } );
			var main = d.getElementById( 'main' );
			if ( main ) {
				main.focus( { preventScroll: true } );
			}
		} );
		onCleanup( function () {
			b.remove();
		} );
	} );

	/* ---------------------------------------------------------------------
	 * 16. Page wipe: the street plate slides across between pages
	 * ------------------------------------------------------------------- */
	run( 'wipe', function () {
		if ( framed || ! w.URL ) {
			return;
		}
		var wipe = null;
		function show() {
			if ( ! wipe ) {
				wipe = el( 'div', 'wy-wipe', d.body );
				wipe.setAttribute( 'aria-hidden', 'true' );
				var s = svg( 'svg', { viewBox: '0 0 40 40' }, wipe );
				svg( 'rect', { x: '3.6', y: '3.6', width: '32.8', height: '32.8', rx: '5.5', fill: 'none', stroke: '#fff', 'stroke-opacity': '.55' }, s );
				svg( 'path', { d: LANE, fill: 'none', stroke: '#fff', 'stroke-width': '5.2', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }, s );
				svg( 'path', { 'class': 'wy-lane-dash', d: LANE, fill: 'none', stroke: '#EDB23A', 'stroke-width': '1.3', 'stroke-dasharray': '1.9 2.1', 'stroke-linecap': 'round' }, s );
				void wipe.offsetWidth;
			}
			wipe.classList.add( 'is-on' );
			sess( 'wyWipe', '1' );
			// If the browser never leaves (a download, a slow 204), give the page back.
			w.setTimeout( hide, 5000 );
		}
		function hide() {
			if ( wipe ) {
				wipe.classList.remove( 'is-on' );
			}
			sess( 'wyWipe', null );
		}
		function eligible( a ) {
			if ( ! a || ! a.href || a.hasAttribute( 'download' ) || ( a.target && '_self' !== a.target ) ) {
				return false;
			}
			if ( a.closest( '#wpadminbar' ) || a.hasAttribute( 'data-wy-no-wipe' ) ) {
				return false;
			}
			var u;
			try {
				u = new w.URL( a.href, w.location.href );
			} catch ( e ) {
				return false;
			}
			if ( u.origin !== w.location.origin || ! /^https?:$/.test( u.protocol ) ) {
				return false;
			}
			if ( /\/wp-(admin|login\.php)|\.(jpe?g|png|gif|webp|svg|pdf|zip|ics|csv)$/i.test( u.pathname ) || /action=logout/.test( u.search ) ) {
				return false;
			}
			if ( u.pathname === w.location.pathname && u.search === w.location.search ) {
				return false; // Same page (a hash jump or a reload).
			}
			return true;
		}
		function onClick( e ) {
			if ( stopped || e.defaultPrevented || 0 !== e.button || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey ) {
				return;
			}
			var a = e.target.closest && e.target.closest( 'a[href]' );
			if ( ! eligible( a ) ) {
				return;
			}
			e.preventDefault();
			show();
			var href = a.href;
			w.setTimeout( function () {
				w.location.href = href;
			}, 430 );
		}
		function onSubmit( e ) {
			var f = e.target;
			if ( stopped || e.defaultPrevented || ! f || ( f.target && '_self' !== f.target ) || f.hasAttribute( 'data-wy-no-wipe' ) ) {
				return;
			}
			var action = f.getAttribute( 'action' ) || w.location.href;
			try {
				if ( new w.URL( action, w.location.href ).origin !== w.location.origin ) {
					return;
				}
			} catch ( err ) {
				return;
			}
			// Let the browser submit as usual; the plate covers the wait.
			show();
		}
		function onShow( e ) {
			if ( e.persisted ) {
				hide();
			}
		}
		d.addEventListener( 'click', onClick );
		d.addEventListener( 'submit', onSubmit );
		w.addEventListener( 'pageshow', onShow );
		onCleanup( function () {
			d.removeEventListener( 'click', onClick );
			d.removeEventListener( 'submit', onSubmit );
			w.removeEventListener( 'pageshow', onShow );
			if ( wipe ) {
				wipe.remove();
			}
			sess( 'wyWipe', null );
		} );
	} );

	requestTick();
}() );
