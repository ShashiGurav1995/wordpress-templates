/**
 * Crumbwright Motion — "bakehouse physics" engine.
 * No libraries. Everything here is decorative: if it fails, the fail-safe in <head> shows the static theme.
 */
( function () {
	'use strict';

	var root = document.documentElement;
	var D = window.CrumbwrightMotion || {};
	var T = D.i18n || {};
	var KEY = 'cwMotion';
	window.CW_MOTION_LIVE = true;

	function store( k, v ) {
		try {
			if ( null === v ) {
				window.localStorage.removeItem( k );
			} else {
				window.localStorage.setItem( k, v );
			}
		} catch ( e ) { /* Storage blocked: the choice just won't persist. */ }
	}
	function qsa( sel, ctx ) {
		return Array.prototype.slice.call( ( ctx || document ).querySelectorAll( sel ) );
	}
	function rand( a, b ) {
		return a + Math.random() * ( b - a );
	}
	function retrigger( el, cls, ms ) {
		el.classList.remove( cls );
		void el.offsetWidth; // Restart the CSS animation.
		el.classList.add( cls );
		window.setTimeout( function () {
			el.classList.remove( cls );
		}, ms || 1600 );
	}

	/* ---------- Shared animation loop (pauses when the tab is hidden) ---------- */
	var tasks = [];
	var running = true;
	var rafId = 0;
	function loop( now ) {
		rafId = 0;
		if ( ! running ) {
			return;
		}
		var any = false;
		for ( var i = 0; i < tasks.length; i++ ) {
			if ( tasks[ i ].active && ! document.hidden ) {
				tasks[ i ].fn( now );
				any = true;
			}
		}
		if ( any ) {
			rafId = window.requestAnimationFrame( loop );
		}
	}
	function wake() {
		if ( ! rafId && running ) {
			rafId = window.requestAnimationFrame( loop );
		}
	}
	function addTask( fn ) {
		var t = { fn: fn, active: false };
		tasks.push( t );
		return t;
	}
	document.addEventListener( 'visibilitychange', function () {
		if ( ! document.hidden ) {
			wake();
		}
	} );
	/** Run a task only while its host element is on screen. */
	function whileVisible( host, task ) {
		if ( ! ( 'IntersectionObserver' in window ) ) {
			task.active = true;
			wake();
			return;
		}
		new IntersectionObserver( function ( entries ) {
			task.active = entries[ 0 ].isIntersecting;
			if ( task.active ) {
				wake();
			}
		} ).observe( host );
	}

	/* ---------- Pause / play (always wired, even when motion is off) ---------- */
	var toggle = document.querySelector( '.cw-motion-toggle' );
	var reduced = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	function syncToggle() {
		if ( ! toggle ) {
			return;
		}
		var on = root.classList.contains( 'cw-motion' );
		toggle.setAttribute( 'aria-pressed', on ? 'false' : 'true' );
		toggle.textContent = on ? ( T.pause || '⏸ Pause animations' ) : ( T.play || '▶ Play animations' );
	}
	function stopAll() {
		running = false;
		if ( rafId ) {
			window.cancelAnimationFrame( rafId );
			rafId = 0;
		}
		root.classList.remove( 'cw-motion', 'cw-armed', 'cw-intro', 'cw-arriving' );
		root.classList.add( 'cw-still' );
		syncToggle();
	}
	if ( toggle ) {
		if ( reduced ) {
			toggle.hidden = true; // The device asked for reduced motion; nothing to toggle.
		}
		toggle.addEventListener( 'click', function () {
			if ( root.classList.contains( 'cw-motion' ) ) {
				store( KEY, 'off' );
				stopAll();
			} else {
				store( KEY, null );
				window.location.reload();
			}
		} );
	}
	syncToggle();
	if ( ! root.classList.contains( 'cw-motion' ) ) {
		return;
	}

	function init() {
		injectDefs();
		var introDone = intro();
		window.setTimeout( function () {
			root.classList.remove( 'cw-arriving' );
		}, 900 );
		prepareReveals();
		introDone( startReveals );
		heroFlour();
		steam();
		counters();
		waves();
		jar();
		piping();
		announce();
		bakeTimer();
		plans();
		loaves();
		pageDoors();
	}

	/* ---------- SVG filter for curling steam ---------- */
	function injectDefs() {
		var wrap = document.createElement( 'div' );
		wrap.className = 'cwm-defs';
		wrap.setAttribute( 'aria-hidden', 'true' );
		wrap.innerHTML = '<svg width="0" height="0" focusable="false"><defs>'
			+ '<filter id="cwm-steam-f" x="-50%" y="-50%" width="200%" height="200%">'
			+ '<feTurbulence type="fractalNoise" baseFrequency="0.02 0.06" numOctaves="2" seed="4" result="n">'
			+ '<animate attributeName="baseFrequency" dur="10s" values="0.02 0.06;0.03 0.09;0.02 0.06" repeatCount="indefinite"/>'
			+ '</feTurbulence><feDisplacementMap in="SourceGraphic" in2="n" scale="16" xChannelSelector="R" yChannelSelector="G"/>'
			+ '</filter></defs></svg>';
		document.body.appendChild( wrap );
	}

	/* ---------- Preheat intro: the temperature climbs, the loaf rises, ding, the door drops ---------- */
	function intro() {
		var oven = document.querySelector( '.cw-intro-oven' );
		var waiting = [];
		var finished = ! root.classList.contains( 'cw-intro' ) || ! oven;
		function done( cb ) {
			if ( finished ) {
				cb();
			} else {
				waiting.push( cb );
			}
		}
		if ( finished ) {
			return done;
		}
		var temp = oven.querySelector( '.cw-intro-oven__temp' );
		var start = performance.now();
		( function count( now ) {
			var t = Math.min( 1, ( now - start ) / 1900 );
			var eased = 1 - Math.pow( 1 - t, 3 );
			if ( temp ) {
				temp.textContent = Math.round( eased * 220 ) + '°C';
			}
			if ( t < 1 && ! finished ) {
				window.requestAnimationFrame( count );
			}
		}( start ) );
		function finish() {
			if ( finished ) {
				return;
			}
			finished = true;
			root.classList.remove( 'cw-intro' );
			oven.parentNode.removeChild( oven );
			waiting.forEach( function ( cb ) {
				cb();
			} );
		}
		function skip() {
			if ( finished ) {
				return;
			}
			oven.classList.add( 'is-skip' );
			window.setTimeout( finish, 300 );
		}
		oven.addEventListener( 'click', skip );
		document.addEventListener( 'keydown', function onKey( e ) {
			if ( 'Escape' === e.key || 'Enter' === e.key || ' ' === e.key ) {
				document.removeEventListener( 'keydown', onKey );
				skip();
			}
		} );
		window.setTimeout( finish, 3350 );
		return done;
	}

	/* ---------- Reveal choreography ---------- */
	var MAP = [
		[ '.cw-hero h1, .cw-landing-hero h1, .cw-archive-head h1, .cw-page-head h1, .product_title', 'words' ],
		[ '.cw-section-head h2', 'pour' ],
		[ '.cw-eyebrow', 'chars' ],
		[ '.cw-lede, .cw-verdict', 'knead' ],
		[ '.cw-hero__ctas .cw-btn', 'squish' ],
		[ '.cw-hero__proof li, .cw-checklist li, .cw-product-trust li', 'sprinkle' ],
		[ '.cw-hero__tile', 'rack' ],
		[ '.cw-hero__tag', 'sticker' ],
		[ 'ul.products li.product, .cw-unit-card, .cw-track-card, .cw-review-summary, .cw-booking__form fieldset', 'proof' ],
		[ '.cw-depts li', 'roll' ],
		[ '.cw-bakes li', 'cutter' ],
		[ '.cw-list-card, .cw-newsletter-band .cw-newsletter', 'pin' ],
		[ '.cw-origins article, .cw-aside-card, .cw-glossary div', 'stamp' ],
		[ '.cw-review-card', 'receipt' ],
		[ '.cw-plan, .woocommerce-product-gallery', 'oven' ],
		[ '.cw-stats p', 'scale' ],
		[ '.cw-post-card', 'door' ],
		[ '.cw-vs', 'clash' ],
		[ '.cw-sessions li, .cw-band__steps li', 'belt' ],
		[ '.cw-faq details', 'whisk' ],
		[ '.cw-tier-table tbody tr, .cw-compare-table tbody tr', 'lattice' ],
		[ '.cw-spec-chips div', 'measure' ],
		[ '.cw-bulk li', 'stack' ],
		[ '.cw-chip', 'pop' ],
		[ '.cw-histogram, .cw-progress', 'mark' ]
	];
	var staged = [];

	function siblingIndex( el, sel ) {
		var i = 0;
		var n = el.previousElementSibling;
		while ( n ) {
			if ( n.matches( sel ) ) {
				i++;
			}
			n = n.previousElementSibling;
		}
		return i;
	}

	function prepareReveals() {
		MAP.forEach( function ( row ) {
			qsa( row[ 0 ] ).forEach( function ( el ) {
				if ( el.hasAttribute( 'data-cwm' ) ) {
					return;
				}
				var fx = row[ 1 ];
				var idx = siblingIndex( el, row[ 0 ] );
				el.style.setProperty( '--i', idx % 8 );
				if ( 'lattice' === fx && idx % 2 ) {
					fx = 'lattice-r';
				}
				el.setAttribute( 'data-cwm', fx );
				if ( 'sprinkle' === fx || 'stack' === fx ) {
					el.style.setProperty( '--r', Math.round( rand( -24, 24 ) ) + 'deg' );
				}
				if ( 'words' === fx ) {
					splitWords( el );
				} else if ( 'chars' === fx ) {
					splitChars( el );
				} else if ( 'pour' === fx ) {
					addDrip( el );
				}
				staged.push( el );
			} );
		} );
	}

	function splitWords( el ) {
		if ( el.children.length ) {
			return;
		}
		var text = el.textContent;
		var parts = text.split( /(\s+)/ );
		var frag = document.createDocumentFragment();
		var n = 0;
		parts.forEach( function ( part ) {
			if ( ! part ) {
				return;
			}
			if ( /^\s+$/.test( part ) ) {
				frag.appendChild( document.createTextNode( part ) );
				return;
			}
			var w = document.createElement( 'span' );
			w.className = 'cwm-w';
			w.style.setProperty( '--i', n++ );
			w.textContent = part;
			frag.appendChild( w );
		} );
		el.textContent = '';
		el.appendChild( frag );
		if ( el.closest( '.cw-hero' ) ) {
			accentWord( el );
		}
	}

	/* The hero's key word gets caramel colour and a ganache drip that pours beneath it. */
	function accentWord( h1 ) {
		var words = qsa( '.cwm-w', h1 );
		if ( ! words.length ) {
			return;
		}
		var pick = words.filter( function ( w ) {
			return /hoard/i.test( w.textContent );
		} )[ 0 ];
		if ( ! pick ) {
			pick = words.reduce( function ( a, b ) {
				return b.textContent.length > a.textContent.length ? b : a;
			} );
		}
		var wrap = document.createElement( 'span' );
		wrap.className = 'cwm-accent';
		pick.parentNode.insertBefore( wrap, pick );
		wrap.appendChild( pick );
		var drips = [ [ 8, 10 ], [ 24, 16 ], [ 41, 8 ], [ 57, 19 ], [ 74, 11 ], [ 89, 14 ] ];
		var svg = '<svg class="cwm-ganache cwm-decor" viewBox="0 0 100 26" preserveAspectRatio="none" aria-hidden="true" focusable="false"><rect class="b" x="0" y="0" width="100" height="5" rx="2.5"/>';
		drips.forEach( function ( d, k ) {
			svg += '<rect class="d" style="--k:' + k + '" x="' + d[ 0 ] + '" y="2" width="5" height="' + d[ 1 ] + '" rx="2.5"/>';
		} );
		svg += '<rect class="o" x="58" y="21" width="3" height="4" rx="1.5"/></svg>';
		wrap.insertAdjacentHTML( 'beforeend', svg );
	}

	function splitChars( el ) {
		if ( el.children.length || el.closest( '.cw-intro-oven' ) ) {
			return;
		}
		var text = el.textContent;
		el.setAttribute( 'aria-label', text.trim() );
		var inner = document.createElement( 'span' );
		inner.setAttribute( 'aria-hidden', 'true' );
		Array.prototype.forEach.call( text, function ( ch ) {
			var s = document.createElement( 'span' );
			s.className = 'cwm-ch';
			s.textContent = ch;
			s.style.setProperty( '--d', rand( 0, 0.45 ).toFixed( 2 ) + 's' );
			s.style.setProperty( '--r', Math.round( rand( -40, 40 ) ) + 'deg' );
			inner.appendChild( s );
		} );
		el.textContent = '';
		el.appendChild( inner );
	}

	function addDrip( h2 ) {
		var next = h2.nextElementSibling;
		if ( next && next.classList.contains( 'cwm-drip' ) ) {
			return;
		}
		var drips = [ [ 6, 9 ], [ 20, 15 ], [ 37, 7 ], [ 52, 18 ], [ 70, 10 ], [ 88, 13 ], [ 108, 8 ], [ 126, 16 ] ];
		var svg = '<svg class="cwm-drip cwm-decor" viewBox="0 0 150 26" aria-hidden="true" focusable="false"><rect class="b" x="0" y="0" width="150" height="5" rx="2.5"/>';
		drips.forEach( function ( d, k ) {
			svg += '<rect class="d" style="--k:' + k + '" x="' + d[ 0 ] + '" y="2" width="6" height="' + d[ 1 ] + '" rx="3"/>';
		} );
		svg += '<circle class="o" cx="55" cy="22" r="2.6"/></svg>';
		h2.insertAdjacentHTML( 'afterend', svg );
	}

	function reveal( el ) {
		if ( el.classList.contains( 'is-in' ) ) {
			return;
		}
		el.classList.add( 'is-in' );
		var fx = el.getAttribute( 'data-cwm' );
		if ( 'scale' === fx && el.cwmCount ) {
			el.cwmCount();
		}
		if ( 'mark' === fx ) {
			qsa( ':scope > li', el ).forEach( function ( li, i ) {
				li.style.setProperty( '--i', i );
			} );
		}
	}

	function startReveals() {
		// Geometry check: reveals whatever is on screen now, and backs up the observer while scrolling.
		var pending = false;
		function checkNow() {
			pending = false;
			var limit = window.innerHeight * 0.94;
			staged = staged.filter( function ( el ) {
				if ( el.classList.contains( 'is-in' ) ) {
					return false;
				}
				var r = el.getBoundingClientRect();
				if ( r.top < limit && r.bottom > 0 && ( r.width || r.height ) ) {
					reveal( el );
					return false;
				}
				return true;
			} );
		}
		function queue() {
			if ( ! pending ) {
				pending = true;
				window.requestAnimationFrame( checkNow );
			}
		}
		checkNow();
		window.addEventListener( 'scroll', queue, { passive: true } );
		window.addEventListener( 'resize', queue );
		if ( ! ( 'IntersectionObserver' in window ) ) {
			return;
		}
		var io = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					reveal( entry.target );
					io.unobserve( entry.target );
				}
			} );
		}, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' } );
		staged.forEach( function ( el ) {
			io.observe( el );
		} );
	}

	/* ---------- Hero flour: sifted from the top, piles up, and you can blow it around ---------- */
	var flourApi = null;
	function heroFlour() {
		var hero = document.querySelector( '.cw-hero' );
		if ( ! hero ) {
			return;
		}
		var canvas = document.createElement( 'canvas' );
		canvas.className = 'cwm-flour cwm-decor';
		canvas.setAttribute( 'aria-hidden', 'true' );
		hero.insertBefore( canvas, hero.firstChild );
		var ctx = canvas.getContext( '2d' );
		if ( ! ctx ) {
			return;
		}
		var dpr = Math.min( 2, window.devicePixelRatio || 1 );
		var W = 0;
		var H = 0;
		var COL = 4;
		var heights = new Float32Array( 1 );
		var parts = [];
		var small = window.innerWidth < 700;
		var MAX = small ? 140 : 380;
		var rate = small ? 0.45 : 1.1;
		var mouse = { x: -999, y: -999, vx: 0, vy: 0, t: 0 };
		var last = 0;

		function size() {
			var r = hero.getBoundingClientRect();
			W = Math.max( 1, r.width );
			H = Math.max( 1, r.height );
			canvas.width = Math.round( W * dpr );
			canvas.height = Math.round( H * dpr );
			ctx.setTransform( dpr, 0, 0, dpr, 0, 0 );
			var cols = Math.ceil( W / COL ) + 1;
			var old = heights;
			heights = new Float32Array( cols );
			for ( var i = 0; i < cols && i < old.length; i++ ) {
				heights[ i ] = old[ i ];
			}
		}
		size();
		window.addEventListener( 'resize', size );

		function spawn( x, y, vx, vy ) {
			if ( parts.length >= MAX ) {
				return;
			}
			parts.push( {
				x: x,
				y: y,
				vx: vx,
				vy: vy,
				r: rand( 0.8, 2.3 ),
				a: rand( 0.45, 0.95 ),
				s: rand( 0, 6.28 )
			} );
		}
		function puff( x, y, n ) {
			for ( var i = 0; i < ( n || 26 ); i++ ) {
				var ang = rand( -Math.PI, 0 );
				var sp = rand( 0.6, 3.2 );
				spawn( x + rand( -12, 12 ), y + rand( -6, 6 ), Math.cos( ang ) * sp, Math.sin( ang ) * sp - 0.6 );
			}
			wake();
		}
		flourApi = {
			puffAt: function ( clientX, clientY, n ) {
				var r = hero.getBoundingClientRect();
				puff( clientX - r.left, clientY - r.top, n );
			}
		};

		hero.addEventListener( 'pointermove', function ( e ) {
			var r = hero.getBoundingClientRect();
			var x = e.clientX - r.left;
			var y = e.clientY - r.top;
			if ( mouse.t ) {
				mouse.vx = ( x - mouse.x ) * 0.5 + mouse.vx * 0.5;
				mouse.vy = ( y - mouse.y ) * 0.5 + mouse.vy * 0.5;
			}
			mouse.x = x;
			mouse.y = y;
			mouse.t = performance.now();
		} );
		hero.addEventListener( 'pointerleave', function () {
			mouse.x = -999;
			mouse.t = 0;
		} );

		function settle( p ) {
			var c = Math.max( 0, Math.min( heights.length - 1, Math.round( p.x / COL ) ) );
			heights[ c ] = Math.min( 48, heights[ c ] + p.r * 0.9 );
			// Sand-pile relaxation: steep steps slide down to their neighbours.
			for ( var k = 0; k < 3; k++ ) {
				for ( var j = Math.max( 1, c - 6 ); j < Math.min( heights.length - 1, c + 6 ); j++ ) {
					var dl = heights[ j ] - heights[ j - 1 ];
					var dr = heights[ j ] - heights[ j + 1 ];
					if ( dl > 2.2 ) {
						heights[ j ] -= dl * 0.25;
						heights[ j - 1 ] += dl * 0.25;
					}
					if ( dr > 2.2 ) {
						heights[ j ] -= dr * 0.25;
						heights[ j + 1 ] += dr * 0.25;
					}
				}
			}
		}

		var task = addTask( function ( now ) {
			var dt = Math.min( 3, last ? ( now - last ) / 16.7 : 1 );
			last = now;
			var gust = mouse.t && now - mouse.t < 120;
			// Sift new flour in across the top.
			var n = rate * dt;
			while ( n > 0 ) {
				if ( Math.random() < n ) {
					spawn( rand( 0, W ), -4, rand( -0.15, 0.15 ), rand( 0.2, 0.6 ) );
				}
				n -= 1;
			}
			ctx.clearRect( 0, 0, W, H );
			for ( var i = parts.length - 1; i >= 0; i-- ) {
				var p = parts[ i ];
				p.vy = Math.min( 0.9 + p.r * 0.18, p.vy + 0.014 * dt );
				p.vx += Math.sin( p.y * 0.02 + p.s ) * 0.012 * dt;
				if ( gust ) {
					var dx = p.x - mouse.x;
					var dy = p.y - mouse.y;
					var d2 = dx * dx + dy * dy;
					if ( d2 < 16000 ) {
						var f = ( 1 - d2 / 16000 ) * 0.18;
						p.vx += mouse.vx * f * 0.25 + ( dx > 0 ? 1 : -1 ) * f;
						p.vy += mouse.vy * f * 0.25 - f * 0.6;
					}
				}
				p.vx *= 0.985;
				p.x += p.vx * dt;
				p.y += p.vy * dt;
				var col = Math.max( 0, Math.min( heights.length - 1, Math.round( p.x / COL ) ) );
				if ( p.y >= H - heights[ col ] ) {
					settle( p );
					parts.splice( i, 1 );
					continue;
				}
				if ( p.x < -20 || p.x > W + 20 || p.y < -60 ) {
					parts.splice( i, 1 );
					continue;
				}
				ctx.globalAlpha = p.a;
				ctx.fillStyle = '#ffffff';
				ctx.beginPath();
				ctx.arc( p.x, p.y, p.r, 0, 6.283 );
				ctx.fill();
				ctx.globalAlpha = p.a * 0.35;
				ctx.strokeStyle = 'rgba(150,110,70,.6)';
				ctx.lineWidth = 0.6;
				ctx.stroke();
			}
			// Blow the pile when the pointer skims it.
			if ( gust && mouse.y > H - 70 ) {
				var mc = Math.round( mouse.x / COL );
				for ( var j = Math.max( 0, mc - 8 ); j < Math.min( heights.length, mc + 8 ); j++ ) {
					if ( heights[ j ] > 1.5 && Math.random() < 0.3 ) {
						heights[ j ] -= 1.2;
						spawn( j * COL, H - heights[ j ], mouse.vx * 0.2 + rand( -1, 1 ), rand( -2.6, -1 ) );
					}
				}
			}
			// The pile slowly settles so it never overflows.
			ctx.globalAlpha = 1;
			ctx.beginPath();
			ctx.moveTo( 0, H );
			for ( var c = 0; c < heights.length; c++ ) {
				heights[ c ] *= 0.9996;
				ctx.lineTo( c * COL, H - heights[ c ] );
			}
			ctx.lineTo( W, H );
			ctx.closePath();
			var g = ctx.createLinearGradient( 0, H - 50, 0, H );
			g.addColorStop( 0, '#ffffff' );
			g.addColorStop( 1, '#efe2c8' );
			ctx.fillStyle = g;
			ctx.fill();
			ctx.strokeStyle = 'rgba(180,140,90,.35)';
			ctx.lineWidth = 1;
			ctx.stroke();
		} );
		whileVisible( hero, task );

		// The flour-sack tile puffs on hover and click, and every few seconds on its own.
		var sack = hero.querySelector( '.cw-hero__tile--c' );
		if ( sack ) {
			var lastPuff = 0;
			var sackPuff = function () {
				var now = performance.now();
				if ( now - lastPuff < 500 ) {
					return;
				}
				lastPuff = now;
				var r = sack.getBoundingClientRect();
				flourApi.puffAt( r.left + r.width / 2, r.top + r.height * 0.3, 34 );
				retrigger( sack, 'is-puff', 700 );
			};
			sack.addEventListener( 'pointerenter', sackPuff );
			sack.addEventListener( 'click', sackPuff );
			window.setInterval( function () {
				if ( task.active && ! document.hidden && running ) {
					sackPuff();
				}
			}, 6500 );
		}
	}

	/* ---------- Steam: warm products steam, heat-sensitive ones frost ---------- */
	function steamEl() {
		var s = document.createElement( 'span' );
		s.className = 'cwm-steam cwm-decor';
		s.setAttribute( 'aria-hidden', 'true' );
		s.innerHTML = '<i></i><i></i><i></i>';
		return s;
	}
	function steam() {
		var bottle = document.querySelector( '.cw-hero__tile--b' );
		if ( bottle ) {
			bottle.appendChild( steamEl() );
		}
		qsa( 'li.product.cw-card' ).forEach( function ( card ) {
			var media = card.querySelector( '.cw-card__media' );
			if ( media && ! card.querySelector( '.cw-card__cool' ) ) {
				media.appendChild( steamEl() );
			}
		} );
		var gallery = document.querySelector( '.cw-illustrated-gallery' );
		if ( gallery ) {
			if ( document.querySelector( '.cw-product-trust li.is-cool' ) ) {
				gallery.classList.add( 'cwm-frosty' );
			} else {
				gallery.appendChild( steamEl() );
			}
		}
	}

	/* ---------- Kitchen-scale counters: the number and needle overshoot, then settle ---------- */
	function counters() {
		qsa( '.cw-stats p[data-cwm="scale"]' ).forEach( function ( p ) {
			var strong = p.querySelector( 'strong' );
			if ( ! strong ) {
				return;
			}
			var text = strong.textContent;
			var m = text.match( /^(\D*)(\d+)(.*)$/ );
			var target = m ? parseInt( m[ 2 ], 10 ) : 0;
			p.insertAdjacentHTML( 'afterbegin', '<svg class="cwm-gauge cwm-decor" viewBox="0 0 60 34" aria-hidden="true" focusable="false"><path d="M6 30a24 24 0 0 1 48 0"/><path class="t" d="M10 30a20 20 0 0 1 40 0"/><line x1="30" y1="30" x2="30" y2="11"/><circle cx="30" cy="30" r="3.5"/></svg>' );
			var needle = p.querySelector( '.cwm-gauge line' );
			var num = null;
			if ( m ) {
				strong.textContent = '';
				var sr = document.createElement( 'span' );
				sr.className = 'screen-reader-text';
				sr.textContent = text;
				var vis = document.createElement( 'span' );
				vis.setAttribute( 'aria-hidden', 'true' );
				vis.appendChild( document.createTextNode( m[ 1 ] ) );
				num = document.createElement( 'span' );
				num.textContent = '0';
				vis.appendChild( num );
				vis.appendChild( document.createTextNode( m[ 3 ] ) );
				strong.appendChild( sr );
				strong.appendChild( vis );
			}
			p.cwmCount = function () {
				var t0 = performance.now();
				( function step( now ) {
					var t = ( now - t0 ) / 1000;
					var f = 1 - Math.exp( -4.2 * t ) * Math.cos( 10 * t );
					if ( num ) {
						num.textContent = String( Math.max( 0, Math.round( target * f ) ) );
					}
					var ang = target ? -80 + 160 * Math.min( 1.12, f ) : -80 + 40 * Math.exp( -3 * t ) * Math.sin( 12 * t );
					if ( needle ) {
						needle.style.transform = 'rotate(' + ang.toFixed( 1 ) + 'deg)';
					}
					if ( t < 1.8 && running ) {
						window.requestAnimationFrame( step );
					} else if ( num ) {
						num.textContent = String( target );
					}
				}( t0 ) );
			};
		} );
	}

	/* ---------- Batter waves along section edges ---------- */
	function bg( el ) {
		var c = window.getComputedStyle( el ).backgroundColor;
		return ( ! c || 'transparent' === c || /rgba\(.*,\s*0\)$/.test( c ) ) ? '' : c;
	}
	function colourAbove( el ) {
		var prev = el.previousElementSibling;
		while ( prev ) {
			var c = bg( prev );
			if ( c ) {
				return c;
			}
			if ( 'MAIN' === prev.tagName && prev.lastElementChild ) {
				prev = prev.lastElementChild;
				continue;
			}
			break;
		}
		return bg( document.body ) || '#fffaf1';
	}
	function waves() {
		qsa( '.cw-band, .cw-stats, .cw-footer, .cw-section--tint' ).forEach( function ( sec, n ) {
			var fill = colourAbove( sec );
			if ( fill === bg( sec ) ) {
				return;
			}
			var NS = 'http://www.w3.org/2000/svg';
			var svg = document.createElementNS( NS, 'svg' );
			svg.setAttribute( 'class', 'cwm-wave cwm-decor' );
			svg.setAttribute( 'viewBox', '0 0 1000 22' );
			svg.setAttribute( 'preserveAspectRatio', 'none' );
			svg.setAttribute( 'aria-hidden', 'true' );
			var path = document.createElementNS( NS, 'path' );
			path.setAttribute( 'fill', fill );
			svg.appendChild( path );
			sec.insertBefore( svg, sec.firstChild );
			var phase = n * 1.7;
			var task = addTask( function ( now ) {
				var t = now / 1000;
				var d = 'M0 0';
				for ( var x = 0; x <= 1000; x += 40 ) {
					var y = 9 + 5 * Math.sin( x * 0.012 + t * 1.3 + phase ) + 3 * Math.sin( x * 0.027 - t * 0.8 );
					d += 'L' + x + ' ' + y.toFixed( 1 );
				}
				path.setAttribute( 'd', d + 'L1000 0Z' );
			} );
			whileVisible( sec, task );
		} );
	}

	/* ---------- Proofing-jar scroll gauge: the dough rises as you read ---------- */
	function jar() {
		var btn = document.createElement( 'button' );
		btn.type = 'button';
		btn.className = 'cwm-jar cwm-decor';
		btn.setAttribute( 'aria-label', T.toTop || 'Back to top' );
		btn.innerHTML = '<svg viewBox="0 0 48 60" aria-hidden="true" focusable="false">'
			+ '<defs><clipPath id="cwm-jar-clip"><path d="M10 2h28v48a6 6 0 0 1-6 6H16a6 6 0 0 1-6-6z"/></clipPath></defs>'
			+ '<path d="M10 16h28v34a6 6 0 0 1-6 6H16a6 6 0 0 1-6-6z" fill="rgba(255,255,255,.85)"/>'
			+ '<g clip-path="url(#cwm-jar-clip)"><g class="cwm-jar__dough" style="transform:translateY(40px)">'
			+ '<path class="cwm-jar__dome" d="M8 18c4-7 28-7 32 0z" fill="#f3dfbb"/>'
			+ '<rect x="8" y="17.5" width="32" height="50" fill="#f3dfbb"/>'
			+ '<circle cx="18" cy="34" r="1.8"/><circle cx="28" cy="40" r="1.4"/><circle cx="33" cy="30" r="1.2"/>'
			+ '</g></g>'
			+ '<path d="M10 16h28v34a6 6 0 0 1-6 6H16a6 6 0 0 1-6-6z" fill="none" stroke="#3b241a" stroke-width="2.4"/>'
			+ '<path d="M14 22v22" stroke="#fff" stroke-width="2.5" stroke-linecap="round" opacity=".7"/>'
			+ '<rect class="cwm-jar__lid" x="8" y="9" width="32" height="7" rx="2" fill="#c8743a" stroke="#3b241a" stroke-width="2"/>'
			+ '</svg><span class="cwm-jar__label"></span>';
		document.body.appendChild( btn );
		var dough = btn.querySelector( '.cwm-jar__dough' );
		var label = btn.querySelector( '.cwm-jar__label' );
		var ticking = false;
		function update() {
			ticking = false;
			var max = document.documentElement.scrollHeight - window.innerHeight;
			var p = max > 0 ? Math.min( 1, Math.max( 0, window.scrollY / max ) ) : 0;
			root.style.setProperty( '--cwm-p', p.toFixed( 3 ) );
			dough.style.transform = 'translateY(' + ( 40 - p * 42 ).toFixed( 1 ) + 'px)';
			btn.classList.toggle( 'is-shown', window.scrollY > 320 );
			var ready = p > 0.98;
			btn.classList.toggle( 'is-ready', ready );
			label.textContent = ready ? ( T.ready || 'Ready! Back to top' ) : ( T.proofing || 'Proofing' ) + ' ' + Math.round( p * 100 ) + '%';
		}
		window.addEventListener( 'scroll', function () {
			if ( ! ticking ) {
				ticking = true;
				window.requestAnimationFrame( update );
			}
		}, { passive: true } );
		window.addEventListener( 'resize', update );
		update();
		btn.addEventListener( 'click', function () {
			window.scrollTo( { top: 0, behavior: 'smooth' } );
		} );
	}

	/* ---------- Piping-bag trail: the pointer pipes frosting that sets and fades ---------- */
	function piping() {
		if ( ! window.matchMedia( '(pointer: fine)' ).matches || window.innerWidth < 900 ) {
			return;
		}
		var canvas = document.createElement( 'canvas' );
		canvas.className = 'cwm-pipe cwm-decor';
		canvas.setAttribute( 'aria-hidden', 'true' );
		document.body.appendChild( canvas );
		var ctx = canvas.getContext( '2d' );
		var dpr = Math.min( 2, window.devicePixelRatio || 1 );
		function size() {
			canvas.width = Math.round( window.innerWidth * dpr );
			canvas.height = Math.round( window.innerHeight * dpr );
			ctx.setTransform( dpr, 0, 0, dpr, 0, 0 );
		}
		size();
		window.addEventListener( 'resize', size );
		var pts = [];
		var LIFE = 650;
		document.addEventListener( 'pointermove', function ( e ) {
			if ( 'mouse' !== e.pointerType || ! running ) {
				return;
			}
			var t = e.target;
			var c = '#f2c46d';
			if ( t.closest ) {
				if ( t.closest( '.cw-card, .cw-list-card, .cw-review-card' ) ) {
					c = '#ec9bb0';
				} else if ( t.closest( 'a, button, summary, label' ) ) {
					c = '#8a5536';
				} else if ( t.closest( '.cw-band, .cw-footer, .cw-announce' ) ) {
					c = '#fbf4e6';
				}
			}
			pts.push( { x: e.clientX, y: e.clientY, t: performance.now(), c: c } );
			if ( pts.length > 70 ) {
				pts.shift();
			}
			task.active = true;
			wake();
		}, { passive: true } );
		var task = addTask( function ( now ) {
			ctx.clearRect( 0, 0, window.innerWidth, window.innerHeight );
			while ( pts.length && now - pts[ 0 ].t > LIFE ) {
				pts.shift();
			}
			if ( pts.length < 2 ) {
				task.active = pts.length > 0;
				return;
			}
			ctx.lineCap = 'round';
			ctx.lineJoin = 'round';
			for ( var i = 1; i < pts.length; i++ ) {
				var a = pts[ i - 1 ];
				var b = pts[ i ];
				var life = 1 - ( now - b.t ) / LIFE;
				var dist = Math.hypot( b.x - a.x, b.y - a.y );
				var w = Math.max( 2, ( 3 + 9 * life ) * Math.max( 0.45, 1 - dist / 90 ) );
				ctx.globalAlpha = Math.max( 0, life ) * 0.85;
				ctx.strokeStyle = b.c;
				ctx.lineWidth = w;
				ctx.beginPath();
				ctx.moveTo( a.x, a.y );
				ctx.lineTo( b.x, b.y );
				ctx.stroke();
				ctx.globalAlpha = Math.max( 0, life ) * 0.5;
				ctx.strokeStyle = '#ffffff';
				ctx.lineWidth = w * 0.28;
				ctx.beginPath();
				ctx.moveTo( a.x - w * 0.18, a.y - w * 0.18 );
				ctx.lineTo( b.x - w * 0.18, b.y - w * 0.18 );
				ctx.stroke();
			}
			ctx.globalAlpha = 1;
		} );
	}

	/* ---------- Announcement bar: messages cut in like a pie slice ---------- */
	function announce() {
		var p = document.querySelector( '.cw-announce p' );
		if ( ! p ) {
			return;
		}
		var msgs = [ p.textContent ].concat( D.announce || [] ).filter( Boolean );
		if ( msgs.length < 2 ) {
			return;
		}
		var i = 0;
		var hold = false;
		var bar = p.closest( '.cw-announce' );
		bar.addEventListener( 'mouseenter', function () {
			hold = true;
		} );
		bar.addEventListener( 'mouseleave', function () {
			hold = false;
		} );
		bar.addEventListener( 'focusin', function () {
			hold = true;
		} );
		bar.addEventListener( 'focusout', function () {
			hold = false;
		} );
		window.setInterval( function () {
			if ( hold || document.hidden || ! running ) {
				return;
			}
			i = ( i + 1 ) % msgs.length;
			p.textContent = msgs[ i ];
			p.classList.remove( 'cwm-wipe' );
			void p.offsetWidth;
			p.classList.add( 'cwm-wipe' );
		}, 4800 );
	}

	/* ---------- Bake timer: add to cart sets a timer, then the oven dings ---------- */
	function addTimer( btn ) {
		btn.classList.add( 'is-baking' );
		if ( ! btn.querySelector( '.cwm-timer' ) ) {
			var s = document.createElement( 'span' );
			s.className = 'cwm-timer cwm-decor';
			s.setAttribute( 'aria-hidden', 'true' );
			btn.appendChild( s );
		}
		window.setTimeout( function () {
			clearTimer( btn );
		}, 9000 );
	}
	function clearTimer( btn ) {
		btn.classList.remove( 'is-baking' );
		var s = btn.querySelector( '.cwm-timer' );
		if ( s ) {
			s.parentNode.removeChild( s );
		}
	}
	function bakeTimer() {
		var $ = window.jQuery;
		var cart = document.querySelector( '.cw-header__cart' );
		if ( $ ) {
			$( document.body ).on( 'adding_to_cart', function ( e, $btn ) {
				if ( $btn && $btn[ 0 ] ) {
					addTimer( $btn[ 0 ] );
				}
			} );
			$( document.body ).on( 'added_to_cart', function ( e, fragments, hash, $btn ) {
				var btn = $btn && $btn[ 0 ];
				if ( btn ) {
					clearTimer( btn );
					retrigger( btn, 'is-ding', 900 );
					var card = btn.closest( 'li.product' );
					if ( card ) {
						retrigger( card, 'is-baked', 2200 );
					}
				}
				if ( cart ) {
					retrigger( cart, 'is-jelly', 1000 );
				}
			} );
		}
		qsa( '.cw-booking__form' ).forEach( function ( form ) {
			form.addEventListener( 'submit', function () {
				var b = form.querySelector( 'button[type="submit"]' );
				if ( b ) {
					addTimer( b );
				}
			} );
		} );
	}

	/* ---------- Plans: switching period re-pours the prices ---------- */
	function plans() {
		qsa( '[data-cw-plans]' ).forEach( function ( wrap ) {
			wrap.addEventListener( 'change', function ( e ) {
				if ( ! e.target || 'cw_period' !== e.target.name ) {
					return;
				}
				qsa( '.cw-plan', wrap ).forEach( function ( plan, i ) {
					window.setTimeout( function () {
						retrigger( plan, 'cwm-jiggle', 700 );
					}, i * 70 );
				} );
				qsa( '.cw-plan__price:not([hidden]) strong', wrap ).forEach( function ( s ) {
					retrigger( s, 'cwm-pour-now', 900 );
				} );
			} );
		} );
	}

	/* ---------- Footer: a row of loaves bakes golden when you reach it ---------- */
	function loaves() {
		var footer = document.querySelector( '.cw-footer' );
		if ( ! footer ) {
			return;
		}
		var shapes = [
			[ 'boule', '#c8743a' ], [ 'baguette', '#d98b3a' ], [ 'batard', '#a4552a' ],
			[ 'boule', '#b8652c' ], [ 'baguette', '#c8743a' ], [ 'batard', '#d98b3a' ]
		];
		var html = '';
		shapes.forEach( function ( s, i ) {
			var body;
			var score;
			if ( 'baguette' === s[ 0 ] ) {
				body = '<rect class="crust" x="6" y="30" width="108" height="20" rx="10"/>';
				score = '<path class="score" d="M22 42l14-7M50 42l14-7M78 42l14-7"/>';
			} else if ( 'batard' === s[ 0 ] ) {
				body = '<ellipse class="crust" cx="60" cy="40" rx="52" ry="15"/>';
				score = '<path class="score" d="M22 40q38-12 76 0"/>';
			} else {
				body = '<path class="crust" d="M18 52c-4-22 14-36 42-36s46 14 42 36z"/>';
				score = '<path class="score" d="M34 38q26-14 52 0"/>';
			}
			html += '<svg viewBox="0 0 120 60" style="--i:' + i + ';--cwm-done:' + s[ 1 ] + '" focusable="false"><ellipse class="shadow" cx="60" cy="54" rx="50" ry="4"/>' + body + score + '</svg>';
		} );
		var row = document.createElement( 'div' );
		row.className = 'cwm-loaves cwm-decor';
		row.setAttribute( 'aria-hidden', 'true' );
		row.innerHTML = html;
		row.appendChild( steamEl() );
		footer.insertBefore( row, footer.firstChild.nextSibling );
		if ( ! ( 'IntersectionObserver' in window ) ) {
			row.classList.add( 'is-in' );
			return;
		}
		var io = new IntersectionObserver( function ( entries ) {
			if ( entries[ 0 ].isIntersecting ) {
				row.classList.add( 'is-in' );
				io.disconnect();
			}
		}, { threshold: 0.4 } );
		io.observe( row );
	}

	/* ---------- Page changes: the oven door closes, then drops open on the next page ---------- */
	function pageDoors() {
		document.addEventListener( 'click', function ( e ) {
			if ( e.defaultPrevented || 0 !== e.button || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || ! running ) {
				return;
			}
			var a = e.target.closest ? e.target.closest( 'a[href]' ) : null;
			if ( ! a || ( a.target && '_self' !== a.target ) || a.hasAttribute( 'download' ) ) {
				return;
			}
			if ( a.matches( '.ajax_add_to_cart, .remove, .add_to_cart_button, [data-cw-compare-clear], [role="tab"], .wc-tabs a' ) ) {
				return;
			}
			var url;
			try {
				url = new URL( a.href, window.location.href );
			} catch ( err ) {
				return;
			}
			if ( url.origin !== window.location.origin || /^(mailto|tel|javascript):/i.test( a.getAttribute( 'href' ) ) ) {
				return;
			}
			if ( url.pathname === window.location.pathname && url.search === window.location.search ) {
				return; // Same page (anchors, hash links).
			}
			if ( /wp-admin|wp-login|add-to-cart=|customer-logout|remove_item|\.(pdf|zip|jpe?g|png|webp|svg)$/i.test( url.href ) ) {
				return;
			}
			e.preventDefault();
			try {
				window.sessionStorage.setItem( 'cwNav', '1' );
			} catch ( err ) { /* No storage: the next page simply won't play the door. */ }
			var door = document.createElement( 'div' );
			door.className = 'cwm-leave cwm-decor';
			document.body.appendChild( door );
			window.setTimeout( function () {
				window.location.href = a.href;
			}, 320 );
		} );
		window.addEventListener( 'pageshow', function ( e ) {
			if ( e.persisted ) {
				qsa( '.cwm-leave' ).forEach( function ( d ) {
					d.parentNode.removeChild( d );
				} );
			}
		} );
	}

	/* ---------- Start (last, so every table above is defined) ---------- */
	try {
		init();
	} catch ( err ) {
		// Never leave content staged off-screen.
		root.classList.remove( 'cw-armed', 'cw-intro', 'cw-arriving' );
		if ( window.console ) {
			window.console.warn( 'Crumbwright Motion stopped:', err );
		}
	}
}() );
