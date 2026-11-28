/**
 * Cairnwild theme interactions: mobile nav, cart drawer, filter drawer, sticky header.
 * No dependencies; hooks into WooCommerce's jQuery events when available.
 */
(function () {
	'use strict';

	var body = document.body;
	var lastFocus = null;

	function lock(on) {
		body.classList.toggle('is-locked', on);
	}

	/* Sticky header shadow */
	var header = document.querySelector('[data-header]');
	if (header) {
		var onScroll = function () {
			header.classList.toggle('is-scrolled', window.scrollY > 8);
		};
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}

	/* Mobile navigation */
	var nav = document.querySelector('[data-mobile-nav]');
	var navToggle = document.querySelector('[data-nav-toggle]');
	function setNav(open) {
		if (!nav) { return; }
		nav.hidden = !open;
		lock(open);
		if (navToggle) { navToggle.setAttribute('aria-expanded', open ? 'true' : 'false'); }
		if (open) {
			lastFocus = document.activeElement;
			var first = nav.querySelector('a, button');
			if (first) { first.focus(); }
		} else if (lastFocus) {
			lastFocus.focus();
		}
	}
	if (navToggle) {
		navToggle.addEventListener('click', function () { setNav(true); });
	}
	if (nav) {
		nav.addEventListener('click', function (e) {
			if (e.target === nav || e.target.closest('[data-nav-close]')) { setNav(false); }
		});
	}

	/* Cart drawer */
	var drawer = document.querySelector('[data-cart-drawer]');
	function setDrawer(open) {
		if (!drawer) { return; }
		drawer.classList.toggle('is-open', open);
		drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
		lock(open);
		if (open) {
			lastFocus = document.activeElement;
			var panel = drawer.querySelector('.cw-drawer__panel');
			if (panel) { panel.focus(); }
		} else if (lastFocus) {
			lastFocus.focus();
		}
	}
	document.addEventListener('click', function (e) {
		var opener = e.target.closest('[data-cart-open]');
		if (opener && drawer) {
			e.preventDefault();
			setDrawer(true);
			return;
		}
		if (e.target.closest('[data-cart-close]')) {
			setDrawer(false);
		}
	});

	// Open the drawer after an AJAX add-to-cart (WooCommerce triggers this via jQuery).
	// The motion layer first "tosses" the product into the pack icon, so wait for it.
	if (window.jQuery) {
		window.jQuery(document.body).on('added_to_cart', function () {
			var delay = document.documentElement.classList.contains('cw-motion') ? 850 : 0;
			setTimeout(function () { setDrawer(true); }, delay);
		});
	}

	/* Shop filter drawer (mobile) */
	var layout = document.querySelector('[data-shop-layout]');
	document.addEventListener('click', function (e) {
		var t = e.target.closest('[data-filter-toggle]');
		if (!t || !layout) { return; }
		var open = !layout.classList.contains('filters-open');
		layout.classList.toggle('filters-open', open);
		lock(open);
		document.querySelectorAll('.filter-toggle').forEach(function (b) {
			b.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	});

	/* Escape closes any overlay */
	document.addEventListener('keydown', function (e) {
		if (e.key !== 'Escape') { return; }
		if (drawer && drawer.classList.contains('is-open')) { setDrawer(false); }
		if (nav && !nav.hidden) { setNav(false); }
		if (layout && layout.classList.contains('filters-open')) {
			layout.classList.remove('filters-open');
			lock(false);
		}
	});
})();
