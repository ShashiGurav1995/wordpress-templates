/**
 * Coverlore Motion – scroll reveals, hero parallax, progress line, cart bump.
 * No dependencies. Bails out entirely for prefers-reduced-motion.
 */
(function () {
	'use strict';

	var root = document.documentElement;
	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	if (reduce) {
		root.classList.remove('cm-js');
		return;
	}

	/* ---------------------------------------------------------------------
	 * Scroll reveals
	 * ------------------------------------------------------------------- */
	var GROUPS = [
		// [selector, variant]
		['.section-head', ''],
		['.room-tile', 'zoom'],
		['.finder__card', ''],
		['.item-card', ''],
		['.how__visual', 'left'],
		['.how-steps > li', 'right'],
		['.device-card', ''],
		['.mission__grid > div', 'left'],
		['.mission__list > li', 'right'],
		['.feature-card', ''],
		['.review-card', ''],
		['.post-card', ''],
		['.newsletter', 'zoom'],
		['.plan-card', ''],
		['.session-card', ''],
		['.guide-card', ''],
		['.spec-stat', ''],
		['.promise-list > li', ''],
		['.faq details', ''],
		['.booking-panel', ''],
		['.track-panel', ''],
		['.compare-table', ''],
		['.notice-card', ''],
		['.landing-facts > *', ''],
		['.steps-row > *', ''],
		['.site-footer .footer-col', ''],
		['.site-footer .footer-brand', '']
	];
	var STEP = 0.075; // seconds between siblings
	var MAX_STAGGER = 6;

	var io = 'IntersectionObserver' in window ? new IntersectionObserver(function (entries) {
		entries.forEach(function (e) {
			if (e.isIntersecting) {
				e.target.classList.add('is-in');
				io.unobserve(e.target);
			}
		});
	}, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' }) : null;

	function siblingIndex(el, selector) {
		var i = 0, n = el.previousElementSibling;
		while (n) {
			if (n.matches(selector)) { i++; }
			n = n.previousElementSibling;
		}
		return i;
	}

	function prepare(scope) {
		GROUPS.forEach(function (g) {
			var list = scope.querySelectorAll ? scope.querySelectorAll(g[0]) : [];
			if (scope.matches && scope.matches(g[0])) {
				list = [scope].concat(Array.prototype.slice.call(list));
			}
			Array.prototype.forEach.call(list, function (el) {
				if (el.hasAttribute('data-cm')) { return; }
				el.setAttribute('data-cm', g[1]);
				var d = (siblingIndex(el, g[0]) % MAX_STAGGER) * STEP;
				if (d) { el.style.setProperty('--cm-d', d.toFixed(3) + 's'); }
				if (io) { io.observe(el); } else { el.classList.add('is-in'); }
			});
		});
	}

	prepare(document);

	// Safety net: never leave content hidden (e.g. print, odd browsers, anchors jumped past).
	window.addEventListener('load', function () {
		setTimeout(function () {
			document.querySelectorAll('[data-cm]:not(.is-in)').forEach(function (el) {
				var r = el.getBoundingClientRect();
				if (r.bottom < 0) { el.classList.add('is-in'); }
			});
		}, 600);
	});
	window.addEventListener('beforeprint', function () {
		document.querySelectorAll('[data-cm]').forEach(function (el) { el.classList.add('is-in'); });
	});

	// Content injected later (filters, fragments, AJAX tabs).
	if ('MutationObserver' in window) {
		new MutationObserver(function (records) {
			records.forEach(function (r) {
				r.addedNodes.forEach(function (n) {
					if (n.nodeType === 1 && !n.closest('.compare-tray')) { prepare(n); }
				});
			});
		}).observe(document.body, { childList: true, subtree: true });
	}

	/* ---------------------------------------------------------------------
	 * Hero illustration parallax (fine pointers only)
	 * ------------------------------------------------------------------- */
	var art = document.querySelector('.hero__art');
	if (art && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
		var svg = art.querySelector('svg');
		var raf = 0, mx = 0, my = 0;
		var apply = function () {
			raf = 0;
			if (svg) {
				svg.style.setProperty('--cm-mx', mx.toFixed(3));
				svg.style.setProperty('--cm-my', my.toFixed(3));
			}
		};
		var hero = art.closest('.hero') || art;
		hero.addEventListener('pointermove', function (e) {
			var r = art.getBoundingClientRect();
			mx = Math.max(-1, Math.min(1, ((e.clientX - r.left) / r.width) * 2 - 1));
			my = Math.max(-1, Math.min(1, ((e.clientY - r.top) / r.height) * 2 - 1));
			if (!raf) { raf = requestAnimationFrame(apply); }
		});
		hero.addEventListener('pointerleave', function () {
			mx = 0; my = 0;
			if (!raf) { raf = requestAnimationFrame(apply); }
		});
	}

	/* ---------------------------------------------------------------------
	 * Scroll progress line
	 * ------------------------------------------------------------------- */
	var bar = document.querySelector('.cm-progress');
	if (bar) {
		var ticking = false;
		var update = function () {
			ticking = false;
			var max = document.documentElement.scrollHeight - window.innerHeight;
			var p = max > 0 ? Math.min(1, Math.max(0, window.scrollY / max)) : 0;
			bar.style.setProperty('--cm-p', p.toFixed(4));
		};
		window.addEventListener('scroll', function () {
			if (!ticking) { ticking = true; requestAnimationFrame(update); }
		}, { passive: true });
		window.addEventListener('resize', update);
		update();
	}

	/* ---------------------------------------------------------------------
	 * Free-shipping bar sweeps to its value
	 * ------------------------------------------------------------------- */
	function sweepShipBars(scope) {
		(scope || document).querySelectorAll('.ship-bar__fill').forEach(function (fill) {
			if (fill.dataset.cmSwept) { return; }
			fill.dataset.cmSwept = '1';
			var target = fill.style.width;
			if (!target) { return; }
			fill.style.width = '0';
			requestAnimationFrame(function () {
				requestAnimationFrame(function () { fill.style.width = target; });
			});
		});
	}
	sweepShipBars();

	/* ---------------------------------------------------------------------
	 * Cart feedback (WooCommerce fires jQuery events)
	 * ------------------------------------------------------------------- */
	function bumpCart() {
		document.querySelectorAll('.cart-count').forEach(function (c) {
			c.classList.remove('cm-bump');
			void c.offsetWidth;
			c.classList.add('cm-bump');
		});
	}
	if (window.jQuery) {
		window.jQuery(document.body)
			.on('added_to_cart', bumpCart)
			.on('updated_cart_totals updated_checkout', function () { sweepShipBars(); });
	}
	// The classic (non-AJAX) add-to-cart reloads the page with a success notice.
	if (document.querySelector('.woocommerce-message .wc-forward, .woocommerce-message a.button')) {
		setTimeout(bumpCart, 400);
	}
})();
