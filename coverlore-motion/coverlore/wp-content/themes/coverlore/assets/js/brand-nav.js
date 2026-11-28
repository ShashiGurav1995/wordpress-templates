/**
 * Brand nav: sliding highlight pill on the primary menu, current-page detection,
 * and a tiny "settle" on the logo when the header compacts.
 */
(function () {
	'use strict';

	var path = function (u) {
		try { var x = new URL(u, window.location.href); return (x.origin + x.pathname).replace(/\/+$/, ''); } catch (e) { return ''; }
	};
	var here = path(window.location.href);

	/* Mark the current item when WordPress didn't (e.g. shop archives, fallbacks). */
	function markCurrent(menu, cls) {
		if (!menu || menu.querySelector('.current-menu-item, .current_page_item, .current-menu-ancestor, .is-current')) { return; }
		var best = null, bestLen = 0, home = path((document.querySelector('a[rel="home"]') || {}).href || '');
		Array.prototype.forEach.call(menu.querySelectorAll('a[href]'), function (a) {
			var p = path(a.href);
			if (!p || p === home) { return; }
			if ((here === p || here.indexOf(p + '/') === 0) && p.length > bestLen) { best = a; bestLen = p.length; }
		});
		if (best && best.parentNode) { best.parentNode.classList.add(cls); }
	}

	/* Primary rail (Benchwren / Brimloop / Coverlore) */
	var nav = document.querySelector('.primary-nav');
	var menu = nav && nav.querySelector('.menu');
	if (menu && !menu.querySelector('.nav-glider')) {
		markCurrent(menu, 'current-menu-item');
		var glider = document.createElement('span');
		glider.className = 'nav-glider';
		glider.setAttribute('aria-hidden', 'true');
		menu.insertBefore(glider, menu.firstChild);
		nav.classList.add('has-glider');
		var current = menu.querySelector('.current-menu-item > a, .current_page_item > a, .current-menu-ancestor > a');
		var moveTo = function (a, instant) {
			if (!a || !a.offsetWidth) { glider.classList.remove('is-on'); return; }
			if (instant) { glider.style.transition = 'none'; }
			glider.style.width = a.offsetWidth + 'px';
			glider.style.transform = 'translateX(' + (a.parentNode.offsetLeft + a.offsetLeft) + 'px)';
			glider.classList.add('is-on');
			if (instant) { void glider.offsetWidth; glider.style.transition = ''; }
		};
		var rest = function () { moveTo(current, false); };
		menu.addEventListener('mouseover', function (e) {
			var a = e.target.closest && e.target.closest('a');
			if (a && menu.contains(a)) { moveTo(a, !glider.classList.contains('is-on')); }
		});
		menu.addEventListener('focusin', function (e) { if (e.target.tagName === 'A') { moveTo(e.target, false); } });
		menu.addEventListener('mouseleave', rest);
		menu.addEventListener('focusout', function (e) { if (!menu.contains(e.relatedTarget)) { rest(); } });
		/* Fit: drop rail icons, then tighten, only if the rail would touch the logo or header actions. */
		var row = nav.parentNode;
		var actions = row && row.querySelector('.header-actions');
		var brand = row && row.querySelector('.brand, .custom-logo-link');
		var collides = function () {
			var m = menu.getBoundingClientRect();
			if (!m.width) { return false; }
			if (menu.scrollWidth > menu.clientWidth + 1) { return true; }
			var items = menu.querySelectorAll(':scope > li');
			var right = m.right, left = m.left;
			if (items.length) {
				right = Math.max(right, items[items.length - 1].getBoundingClientRect().right);
				left = Math.min(left, items[0].getBoundingClientRect().left);
			}
			var a = actions ? actions.getBoundingClientRect() : null;
			var b = brand ? brand.getBoundingClientRect() : null;
			return (a && right > a.left - 8) || (b && left < b.right + 8);
		};
		var fit = function () {
			nav.classList.remove('bn-compact', 'bn-tight');
			if (row) { row.classList.remove('bn-no-tag'); }
			var steps = [
				function () { nav.classList.add('bn-compact'); },
				function () { nav.classList.add('bn-tight'); },
				function () { if (row) { row.classList.add('bn-no-tag'); } }
			];
			for (var i = 0; i < steps.length && collides(); i++) { steps[i](); }
		};
		var place = function () { fit(); moveTo(current, true); };
		window.addEventListener('resize', place, { passive: true });
		if (document.fonts && document.fonts.ready) { document.fonts.ready.then(place); }
		window.addEventListener('load', place);
		place();
	}

	/* Drawer menu: stagger index for the slide-in */
	Array.prototype.forEach.call(document.querySelectorAll('.drawer-nav .menu > li, .mobile-nav__panel .menu > li, .mobile-nav__panel > ul > li'), function (li, i) {
		li.style.setProperty('--bn-i', i);
	});

	/* Category strip (Cairnwild): mark current and keep it scrolled into view */
	var strip = document.querySelector('.category-nav ul');
	if (strip) {
		markCurrent(strip, 'is-current');
		var cur = strip.querySelector('.is-current, .current-menu-item');
		if (cur && strip.scrollWidth > strip.clientWidth) {
			strip.scrollLeft = Math.max(0, cur.offsetLeft - (strip.clientWidth - cur.offsetWidth) / 2);
		}
		var edges = function () {
			var max = strip.scrollWidth - strip.clientWidth - 2;
			strip.classList.toggle('bn-fade-l', strip.scrollLeft > 2);
			strip.classList.toggle('bn-fade-r', strip.scrollLeft < max);
		};
		strip.addEventListener('scroll', edges, { passive: true });
		window.addEventListener('resize', edges, { passive: true });
		edges();
	}
})();
