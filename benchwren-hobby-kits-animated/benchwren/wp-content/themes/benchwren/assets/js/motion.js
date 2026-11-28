/**
 * Benchwren Motion: workbench-themed animation engine. No dependencies.
 *
 * Runs only when <html> has .bw-motion (set by the boot script in <head> unless the
 * visitor prefers reduced motion or paused animations with the footer toggle).
 * Every effect is isolated in its own try/catch so one failure never blocks the rest.
 */
(function () {
	'use strict';

	var d = document;
	var w = window;
	var html = d.documentElement;
	var M = w.BenchwrenMotion || {};
	var SVGNS = 'http://www.w3.org/2000/svg';
	var reduce = w.matchMedia && w.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var stopped = false;
	var cleanups = [];
	var uid = 0;

	function $(s, c) { return (c || d).querySelector(s); }
	function $$(s, c) { return Array.prototype.slice.call((c || d).querySelectorAll(s)); }
	function store(k, v) {
		try {
			if (v === undefined) { return w.localStorage.getItem(k); }
			if (v === null) { w.localStorage.removeItem(k); } else { w.localStorage.setItem(k, v); }
		} catch (e) { /* storage blocked */ }
		return null;
	}
	function sess(k, v) {
		try {
			if (v === undefined) { return w.sessionStorage.getItem(k); }
			if (v === null) { w.sessionStorage.removeItem(k); } else { w.sessionStorage.setItem(k, v); }
		} catch (e) { /* storage blocked */ }
		return null;
	}
	function run(name, fn) {
		try { fn(); } catch (e) { if (w.console) { w.console.warn('Benchwren motion [' + name + ']', e); } }
	}
	function later(fn, ms) { return w.setTimeout(fn, ms); }
	function el(tag, cls, parent) {
		var n = d.createElement(tag);
		if (cls) { n.className = cls; }
		if (parent) { parent.appendChild(n); }
		return n;
	}

	/* ---------------------------------------------------------------------
	 * Pause / play toggle (always wired, even when motion is off)
	 * ------------------------------------------------------------------- */
	var toggle = $('[data-motion-toggle]');
	function setToggle(on) {
		if (!toggle) { return; }
		var label = $('[data-motion-label]', toggle);
		var icon = $('.motion-toggle__icon', toggle);
		if (label) { label.textContent = on ? (M.pause || 'Pause animations') : (M.play || 'Play animations'); }
		if (icon) { icon.textContent = on ? '⏸' : '▶'; }
		toggle.setAttribute('aria-pressed', on ? 'false' : 'true');
	}
	if (toggle) {
		if (reduce && toggle.parentNode) { toggle.parentNode.hidden = true; }
		setToggle(html.classList.contains('bw-motion'));
		toggle.addEventListener('click', function () {
			if (html.classList.contains('bw-motion')) {
				stopped = true;
				store('bwMotion', 'off');
				html.classList.remove('bw-motion', 'bw-intro', 'bw-flaps-in', 'bw-flaps-open', 'bw-flaps-closing');
				cleanups.forEach(function (fn) { try { fn(); } catch (e) { /* ignore */ } });
				setToggle(false);
			} else {
				store('bwMotion', null);
				w.location.reload();
			}
		});
	}

	if (!html.classList.contains('bw-motion')) { return; }
	html.classList.add('bw-ready');

	var fine = w.matchMedia && w.matchMedia('(hover: hover) and (pointer: fine)').matches;

	/* ---------------------------------------------------------------------
	 * Reveal engine (one observer, per-parent stagger, multiple callbacks per element)
	 * ------------------------------------------------------------------- */
	var io = 'IntersectionObserver' in w ? new IntersectionObserver(function (entries) {
		var batch = entries.filter(function (e) { return e.isIntersecting; }).map(function (e) { return e.target; });
		batch.sort(function (a, b) {
			var ra = a.getBoundingClientRect();
			var rb = b.getBoundingClientRect();
			return (ra.top - rb.top) || (ra.left - rb.left);
		});
		var counts = typeof Map === 'function' ? new Map() : null;
		batch.forEach(function (node) {
			io.unobserve(node);
			var i = 0;
			if (counts) { i = counts.get(node.parentNode) || 0; counts.set(node.parentNode, i + 1); }
			var fns = node._bwFns || [];
			node._bwFns = null;
			fns.forEach(function (fn) { run('reveal', function () { fn(node, Math.min(i, 8)); }); });
		});
	}, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 }) : null;

	function onView(node, fn) {
		if (!node) { return; }
		if (!io) { fn(node, 0); return; }
		if (!node._bwFns) { node._bwFns = []; io.observe(node); }
		node._bwFns.push(fn);
	}

	function playOne(node, i, gap) {
		var delay = (i || 0) * (gap || 0.08);
		node.style.setProperty('--d', delay + 's');
		node.classList.remove('bw-pre');
		node.classList.add('bw-in');
		later(function () {
			node.classList.remove('bw-in');
			node.removeAttribute('data-bw');
			node.style.removeProperty('--d');
		}, 1500 + delay * 1000);
	}

	function reveal(sel, type) {
		$$(sel).forEach(function (node) {
			if (node.hasAttribute('data-bw') || node.closest('.bw-intro-stage, .hero')) { return; }
			node.setAttribute('data-bw', type);
			node.classList.add('bw-pre');
			onView(node, function (n, i) { playOne(n, i); });
		});
	}

	/* ---------------------------------------------------------------------
	 * 1. Unboxing intro + 2. cardboard-flap page transitions
	 * ------------------------------------------------------------------- */
	var introWaiters = [];
	var introPending = false;
	function whenIntroDone(fn) { if (introPending) { introWaiters.push(fn); } else { fn(); } }
	function introFinished() {
		introPending = false;
		introWaiters.splice(0).forEach(function (fn) { run('after-intro', fn); });
	}

	run('intro', function () {
		var stage = $('[data-bw-intro]');
		if (!stage) { return; }
		if (!html.classList.contains('bw-intro')) { stage.parentNode.removeChild(stage); return; }
		introPending = true;
		sess('bwIntro', '1');
		stage.classList.add('bwi-play');
		var ended = false;
		function end(now) {
			if (ended) { return; }
			ended = true;
			if (now) { stage.classList.add('bwi-now'); }
			later(function () {
				html.classList.remove('bw-intro');
				if (stage.parentNode) { stage.parentNode.removeChild(stage); }
			}, now ? 460 : 650);
			later(introFinished, now ? 200 : 250);
		}
		later(function () { end(false); }, 2900);
		stage.addEventListener('click', function () { end(true); });
		d.addEventListener('keydown', function (e) { if (e.key === 'Escape') { end(true); } });
		var skip = $('[data-bw-intro-skip]', stage);
		if (skip) { skip.textContent = M.skip || skip.textContent; }
		cleanups.push(function () { end(true); });
	});

	run('flaps', function () {
		if (html.classList.contains('bw-flaps-in')) {
			sess('bwFlap', null);
			introPending = true;
			html.classList.add('bw-flaps-open');
			later(introFinished, 380);
			later(function () { html.classList.remove('bw-flaps-in', 'bw-flaps-open'); }, 950);
		}
		d.addEventListener('click', function (e) {
			if (stopped || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) { return; }
			var a = e.target.closest ? e.target.closest('a[href]') : null;
			if (!a) { return; }
			if ((a.target && a.target !== '_self') || a.hasAttribute('download') || a.hasAttribute('data-no-flap')) { return; }
			if (a.matches('.add_to_cart_button, .ajax_add_to_cart, .remove, .woocommerce-product-gallery a, .wc-tabs a, .is-disabled, .skip-link')) { return; }
			var url;
			try { url = new URL(a.href, w.location.href); } catch (x) { return; }
			if (url.origin !== w.location.origin || !/^https?:$/.test(url.protocol)) { return; }
			if (url.pathname === w.location.pathname && url.search === w.location.search) { return; }
			if (/wp-admin|wp-login|add-to-cart=|remove_item=|customer-logout|\/feed\/?$|\.(pdf|zip|jpe?g|png|webp)$/i.test(url.href)) { return; }
			e.preventDefault();
			sess('bwFlap', '1');
			html.classList.add('bw-flaps-closing');
			later(function () { w.location.href = url.href; }, 620);
		});
		w.addEventListener('pageshow', function (e) {
			if (e.persisted) { html.classList.remove('bw-flaps-closing'); sess('bwFlap', null); }
		});
	});

	/* ---------------------------------------------------------------------
	 * 4. Sprue-snap headlines
	 * ------------------------------------------------------------------- */
	function sprue(node, delay, cb) {
		if (!node || node._bwSprue) { return; }
		node._bwSprue = true;
		var text = (node.textContent || '').replace(/\s+/g, ' ').trim();
		var simple = Array.prototype.every.call(node.childNodes, function (c) { return c.nodeType === 3; });
		if (!simple || !text || text.length > 90) { node.style.opacity = '1'; if (cb) { cb(); } return; }
		node.textContent = '';
		var sr = el('span', 'screen-reader-text', node);
		sr.textContent = text;
		var letters = [];
		text.split(' ').forEach(function (word, wi, arr) {
			var ws = el('span', 'sp-w', node);
			ws.setAttribute('aria-hidden', 'true');
			Array.from(word).forEach(function (ch) {
				var s = el('span', 'sp-l', ws);
				s.textContent = ch;
				s.style.setProperty('--r', (Math.random() * 18 - 9).toFixed(1) + 'deg');
				letters.push(s);
			});
			if (wi < arr.length - 1) { node.appendChild(d.createTextNode(' ')); }
		});
		node.classList.add('bw-sprue');
		var step = Math.max(22, Math.min(48, 900 / letters.length));
		later(function () {
			letters.forEach(function (s, i) {
				later(function () {
					s.classList.add('is-snap');
					if (s.parentNode.lastChild === s) { later(function () { s.parentNode.classList.add('is-free'); }, 220); }
				}, i * step);
			});
			later(function () { node.classList.add('is-done'); if (cb) { cb(); } }, letters.length * step + 1000);
		}, delay || 300);
	}
	cleanups.push(function () {
		$$('.bw-sprue').forEach(function (n) {
			n.classList.add('is-done');
			$$('.sp-l', n).forEach(function (l) { l.classList.add('is-snap'); });
		});
	});

	run('sprue', function () {
		$$('.shop-title, .page-header h1, .landing-hero h1, .product_title').forEach(function (h) {
			onView(h, function (n) { sprue(n, 200); });
		});
	});

	/* ---------------------------------------------------------------------
	 * 5. Label-maker eyebrows
	 * ------------------------------------------------------------------- */
	function labelGo(n) { n.classList.remove('bw-pre'); n.classList.add('bw-in'); }
	run('labels', function () {
		$$('.eyebrow').forEach(function (n) {
			var len = Math.max(4, (n.textContent || '').trim().length);
			n.classList.add('bw-label', 'bw-pre');
			n.style.setProperty('--n', len);
			n.style.setProperty('--t', Math.min(1.4, len * 0.045).toFixed(2) + 's');
			if (n.closest('.hero')) { return; }
			// A fully clip-path-hidden element never "intersects", so watch its parent.
			onView(n.parentNode, function () { labelGo(n); });
		});
	});

	/* ---------------------------------------------------------------------
	 * 6. Laser-cutter engraved headings
	 * ------------------------------------------------------------------- */
	function spark(h, pct) {
		var s = el('span', 'bw-spark', h);
		s.style.left = pct + '%';
		s.style.top = (15 + Math.random() * 70) + '%';
		s.style.setProperty('--sx', (Math.random() * -42).toFixed(0) + 'px');
		s.style.setProperty('--sy', (Math.random() * 44 - 22).toFixed(0) + 'px');
		later(function () { if (s.parentNode) { s.parentNode.removeChild(s); } }, 650);
	}
	function engrave(h) {
		var laser = el('span', 'bw-laser', h);
		laser.setAttribute('aria-hidden', 'true');
		h.classList.remove('bw-pre');
		h.classList.add('bw-scorch');
		var dur = Math.min(1300, 450 + h.offsetWidth * 0.9);
		var t0 = 0;
		var last = 0;
		function finish() {
			h.style.clipPath = '';
			if (laser.parentNode) { laser.parentNode.removeChild(laser); }
			later(function () { h.classList.remove('bw-scorch'); }, 60);
		}
		function frame(t) {
			if (stopped) { finish(); return; }
			if (!t0) { t0 = t; }
			var p = Math.min(1, (t - t0) / dur);
			var e = p < 0.5 ? 2 * p * p : 1 - Math.pow(-2 * p + 2, 2) / 2;
			h.style.clipPath = 'inset(-14px calc(' + ((1 - e) * 100).toFixed(2) + '% - 12px) -14px -14px)';
			laser.style.left = (e * 100).toFixed(2) + '%';
			if (t - last > 45) { last = t; spark(h, e * 100); }
			if (p < 1) { w.requestAnimationFrame(frame); } else { finish(); }
		}
		w.requestAnimationFrame(frame);
	}
	run('laser', function () {
		var sel = '.section-head h2, .mission h2, .newsletter h2, .faq > h2, .included > h2, .guide-grid > h2, .booking-panel > h2, .related > h2, .upsells > h2, .next-steps > h2, .finder__intro h2, .feature-card h2, .cart_totals > h2, .bw-track-head h2';
		$$(sel).forEach(function (h) {
			h.classList.add('bw-engrave', 'bw-pre');
			onView(h.parentNode, function () { engrave(h); });
		});
		cleanups.push(function () { $$('.bw-engrave').forEach(function (h) { h.classList.remove('bw-pre', 'bw-scorch'); h.style.clipPath = ''; }); });
	});

	/* ---------------------------------------------------------------------
	 * 7. Reveal vocabulary
	 * ------------------------------------------------------------------- */
	run('reveals', function () {
		$$('.mission__list li').forEach(function (li) {
			var s = el('span', 'bw-screw');
			s.setAttribute('aria-hidden', 'true');
			li.insertBefore(s, li.firstChild);
		});
		reveal('ul.products li.product, .plan-card, .session-card', 'stand');
		reveal('.craft-tile', 'drawer');
		reveal('.review-card, .faq details', 'receipt');
		reveal('.post-card, .maker-card', 'book');
		reveal('.section-head .text-link, .feature-card, .skill-card, .guide-card, .footer-grid > *, .newsletter__grid > *, .landing-facts li, .promise-band__grid > div, .finder__card, .bw-reviews-summary, .notice-card, .entry-cta, .next-steps, .error-404 > *', 'snap');
		reveal('.mission__list li, .promise-list li, .tab-grid .check-list li, .plan-card .check-list li', 'screw');
		reveal('.kit-stat', 'latch');
		reveal('.kit-card__badges .badge, .single-product .onsale, .best-tag, .plan-card > .badge, .verified, .bw-track-head .badge', 'stamp');
		$$('.compare-table tbody tr, .woocommerce-product-attributes tr').forEach(function (tr) {
			Array.prototype.forEach.call(tr.children, function (cell, c) {
				cell.setAttribute('data-bw', 'ruled');
				cell.classList.add('bw-pre');
				onView(cell, function (n) { playOne(n, c, 0.07); });
			});
		});
		$$('.drawer-nav li').forEach(function (li, i) { li.style.setProperty('--i', i); });
		$$('.drawer .chip-row .chip').forEach(function (c, i) { c.style.setProperty('--i', i + 3); });
		$$('.shop-filters .filter-group').forEach(function (g, i) { g.style.setProperty('--i', i); });
	});

	/* ---------------------------------------------------------------------
	 * 8. Blueprint-to-paint images
	 * ------------------------------------------------------------------- */
	run('blueprint', function () {
		$$('.kit-card__media, .craft-tile, .maker-card__art, .post-card__media, .compare-head__img, .woocommerce-product-gallery__wrapper, .error-404__art').forEach(function (n) {
			n.classList.add('bw-bp');
			onView(n, function (node, i) {
				node.style.setProperty('--d', (i * 0.12).toFixed(2) + 's');
				node.classList.add('bw-paint');
				later(function () { node.classList.add('bw-painted'); node.classList.remove('bw-paint'); }, 2000 + i * 120);
			});
		});
	});

	/* ---------------------------------------------------------------------
	 * 9. Exploded-view hover + dimension callouts
	 * ------------------------------------------------------------------- */
	function prepExplode(svg) {
		if (!svg || svg._bwX) { return; }
		svg._bwX = true;
		var obj = $('.kit-art__obj', svg);
		if (!obj) { return; }
		Array.prototype.forEach.call(obj.children, function (c, i) {
			if (c.hasAttribute('transform')) { return; }
			var b;
			try { b = c.getBBox(); } catch (e) { return; }
			var mx = b.x + b.width / 2 - 200;
			var my = b.y + b.height / 2 - 250;
			var len = Math.sqrt(mx * mx + my * my) || 1;
			var push = 24 + (i % 3) * 12;
			c.setAttribute('data-bwx', '');
			c.style.setProperty('--dx', ((mx / len) * push + (i % 2 ? 6 : -6)).toFixed(1) + 'px');
			c.style.setProperty('--dy', ((my / len) * push - 8).toFixed(1) + 'px');
			c.style.setProperty('--rot', ((i % 2 ? 1 : -1) * (4 + (i % 5) * 2)) + 'deg');
		});
	}
	function addDims(media, size) {
		var nums = size.match(/\d+(?:[.,]\d+)?/g);
		var unitMatch = size.match(/\b(mm|cm|in|m|ml)\b/);
		var unit = unitMatch ? ' ' + unitMatch[1] : '';
		var wd = el('span', 'bw-dim bw-dim--w', media);
		wd.setAttribute('aria-hidden', 'true');
		el('i', '', wd);
		el('b', '', wd).textContent = nums && nums.length >= 2 ? nums[0] + unit : size;
		if (nums && nums.length >= 2) {
			var hd = el('span', 'bw-dim bw-dim--h', media);
			hd.setAttribute('aria-hidden', 'true');
			el('i', '', hd);
			el('b', '', hd).textContent = nums[nums.length >= 3 ? 2 : 1] + unit;
		}
	}
	run('explode', function () {
		$$('.kit-card__media, .craft-tile, .product-art--single, .maker-card__art').forEach(function (media) {
			var svg = $('svg.kit-art', media);
			var size = media.getAttribute('data-bw-size');
			if (!svg && !size) { return; }
			if (svg && media.classList.contains('kit-card__media')) {
				var pcs = media.getAttribute('data-bw-pieces');
				el('span', 'bw-xlabel', media).textContent = (M.exploded || 'Exploded view') + (pcs && pcs !== '0' ? ' · ' + pcs + ' pcs' : '');
			}
			if (size) { addDims(media, size); }
			var host = media.closest('.kit-card') || media;
			if (fine) {
				host.addEventListener('mouseenter', function () { prepExplode(svg); media.classList.add('is-exploded'); });
				host.addEventListener('mouseleave', function () { media.classList.remove('is-exploded'); });
			} else {
				onView(media, function () {
					prepExplode(svg);
					later(function () { media.classList.add('is-exploded'); }, 1600);
					later(function () { media.classList.remove('is-exploded'); }, 3400);
				});
			}
		});
	});

	/* ---------------------------------------------------------------------
	 * 10. Stitched borders
	 * ------------------------------------------------------------------- */
	function rrPath(wd, ht, r) {
		r = Math.max(0, Math.min(r, wd / 2, ht / 2));
		return 'M' + r + ',0 H' + (wd - r) + ' A' + r + ',' + r + ' 0 0 1 ' + wd + ',' + r + ' V' + (ht - r) +
			' A' + r + ',' + r + ' 0 0 1 ' + (wd - r) + ',' + ht + ' H' + r + ' A' + r + ',' + r + ' 0 0 1 0,' + (ht - r) +
			' V' + r + ' A' + r + ',' + r + ' 0 0 1 ' + r + ',0 Z';
	}
	function stitchGeometry(node) {
		var wd = node.clientWidth - 14;
		var ht = node.clientHeight - 14;
		var r = Math.max(0, (parseFloat(w.getComputedStyle(node).borderTopLeftRadius) || 0) - 7);
		return { w: wd, h: ht, d: rrPath(wd, ht, r) };
	}
	var stitched = [];
	function stitch(node) {
		if (stopped || node._bwSt) { return; }
		var g = stitchGeometry(node);
		if (g.w < 40 || g.h < 40) { return; }
		node._bwSt = true;
		node.classList.add('bw-stitched');
		var id = 'bwst' + (++uid);
		var svg = d.createElementNS(SVGNS, 'svg');
		svg.setAttribute('class', 'bw-stitch');
		svg.setAttribute('aria-hidden', 'true');
		svg.setAttribute('focusable', 'false');
		svg.innerHTML = '<defs><mask id="' + id + '" maskUnits="userSpaceOnUse" x="-12" y="-12" width="' + (g.w + 24) + '" height="' + (g.h + 24) + '"><path class="st-mask"/></mask></defs><path class="st-line" mask="url(#' + id + ')"/>';
		svg.setAttribute('width', g.w);
		svg.setAttribute('height', g.h);
		svg.setAttribute('viewBox', '0 0 ' + g.w + ' ' + g.h);
		var paths = svg.querySelectorAll('path');
		paths[0].setAttribute('d', g.d);
		paths[1].setAttribute('d', g.d);
		node.appendChild(svg);
		var len = paths[0].getTotalLength();
		var dur = Math.min(2400, Math.max(1100, len * 1.1));
		paths[0].style.strokeDasharray = len;
		if (paths[0].animate) {
			paths[0].animate([{ strokeDashoffset: len }, { strokeDashoffset: 0 }], { duration: dur, easing: 'linear', fill: 'forwards' });
		}
		if (w.CSS && w.CSS.supports && w.CSS.supports('offset-path', 'path("M0,0 L1,1")')) {
			var needle = el('span', 'bw-needle', node);
			needle.setAttribute('aria-hidden', 'true');
			needle.style.offsetPath = 'path("' + g.d + '")';
			needle.style.setProperty('--t', dur + 'ms');
			w.requestAnimationFrame(function () { needle.classList.add('go'); });
			later(function () { if (needle.parentNode) { needle.parentNode.removeChild(needle); } }, dur + 120);
		}
		stitched.push(node);
	}
	run('stitch', function () {
		$$('.feature-card, .plan-card, .session-card, .skill-card, .finder__card, .booking-panel, .track-panel, .entry-cta, .next-steps, .guide-card, .cart_totals, #order_review').forEach(function (n) {
			onView(n, function (node, i) { later(function () { stitch(node); }, 350 + i * 160); });
		});
		var tid;
		w.addEventListener('resize', function () {
			w.clearTimeout(tid);
			tid = later(function () {
				stitched.forEach(function (node) {
					var svg = $('.bw-stitch', node);
					if (!svg) { return; }
					var g = stitchGeometry(node);
					svg.setAttribute('width', g.w);
					svg.setAttribute('height', g.h);
					svg.setAttribute('viewBox', '0 0 ' + g.w + ' ' + g.h);
					var paths = svg.querySelectorAll('path');
					paths[0].setAttribute('d', g.d);
					paths[1].setAttribute('d', g.d);
					paths[0].style.strokeDasharray = 'none';
				});
			}, 200);
		});
	});

	/* ---------------------------------------------------------------------
	 * 11. Watercolour bloom backgrounds
	 * ------------------------------------------------------------------- */
	run('wash', function () {
		$$('.section--tint, .newsletter, .landing-hero:not(.landing-hero--simple), .bw-reviews-summary, .next-steps, .entry-cta').forEach(function (n) {
			var bg = w.getComputedStyle(n).backgroundColor;
			if (!bg || bg === 'transparent' || bg === 'rgba(0, 0, 0, 0)') { return; }
			n.classList.add('bw-wash');
			n.style.setProperty('--wash', bg);
			n.style.backgroundColor = 'transparent';
			onView(n, function (node) {
				node.style.setProperty('--wx', (20 + Math.random() * 50).toFixed(0) + '%');
				node.style.setProperty('--wy', (25 + Math.random() * 40).toFixed(0) + '%');
				node.classList.add('bw-washing');
				later(function () { node.style.backgroundColor = ''; node.classList.remove('bw-washing'); }, 1900);
			});
		});
		cleanups.push(function () { $$('.bw-wash').forEach(function (n) { n.style.backgroundColor = ''; n.classList.remove('bw-washing'); }); });
	});

	/* ---------------------------------------------------------------------
	 * 12. Kit finder: answers drop into the parts tray, which packs itself
	 * ------------------------------------------------------------------- */
	function flyToken(from, to, text, cb) {
		var a = from.getBoundingClientRect();
		var b = to.getBoundingClientRect();
		if (!a.width || !b.width) { cb(); return; }
		var t = el('span', 'bw-token', d.body);
		t.textContent = text;
		t.style.left = a.left + 'px';
		t.style.top = a.top + 'px';
		var dx = b.left + b.width / 2 - (a.left + t.offsetWidth / 2);
		var dy = b.top + b.height / 2 - (a.top + t.offsetHeight / 2);
		if (!t.animate) { t.parentNode.removeChild(t); cb(); return; }
		var anim = t.animate([
			{ transform: 'translate(0,0) scale(1) rotate(0)', opacity: 1 },
			{ transform: 'translate(' + (dx * 0.5).toFixed(0) + 'px,' + (dy * 0.5 - 70).toFixed(0) + 'px) scale(.8) rotate(-10deg)', opacity: 1, offset: 0.5 },
			{ transform: 'translate(' + dx.toFixed(0) + 'px,' + dy.toFixed(0) + 'px) scale(.35) rotate(8deg)', opacity: 0.3 }
		], { duration: 650, easing: 'cubic-bezier(.5,0,.3,1)' });
		anim.onfinish = function () { if (t.parentNode) { t.parentNode.removeChild(t); } cb(); };
	}
	run('finder', function () {
		var form = $('[data-kit-finder]');
		var tray = $('[data-finder-tray]');
		if (!form || !tray) { return; }
		form.addEventListener('change', function (e) {
			var input = e.target;
			if (!input || input.type !== 'radio') { return; }
			var slot = $('[data-slot="' + input.name + '"]', tray);
			if (!slot) { return; }
			var label = input.parentNode.querySelector('span');
			var text = label ? label.textContent.trim() : input.value;
			flyToken(label || input, slot, text, function () {
				$('b', slot).textContent = text;
				slot.classList.remove('is-filled');
				void slot.offsetWidth;
				slot.classList.add('is-filled');
			});
		});
		d.addEventListener('submit', function (e) {
			if (e.target !== form || form._bwPacked || stopped) { return; }
			var ok = ['interest', 'skill', 'build'].every(function (n) { return !!form.querySelector('input[name="' + n + '"]:checked'); });
			if (!ok) { return; }
			e.preventDefault();
			e.stopPropagation();
			form._bwPacked = true;
			tray.classList.add('is-packed');
			var packed = $('[data-finder-packed]', tray);
			if (packed) { packed.textContent = M.packed || 'Packed!'; }
			later(function () {
				if (form.requestSubmit) { form.requestSubmit(); } else { form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true })); }
			}, 900);
		}, true);
	});

	/* ---------------------------------------------------------------------
	 * 13. How it works: scissors cut along the dotted line
	 * ------------------------------------------------------------------- */
	run('scissors', function () {
		var grid = $('.how-grid');
		if (!grid) { return; }
		var items = $$('.how-grid > li');
		items.forEach(function (li) {
			li.insertAdjacentHTML('afterbegin', '<span class="bw-cut" aria-hidden="true"></span><svg class="bw-scissors" viewBox="0 0 28 28" aria-hidden="true" focusable="false"><g class="bl-a"><circle cx="5" cy="9" r="3.6" fill="none" stroke="currentColor" stroke-width="2.2"/><path d="M8.2 10.2L26 16" stroke="#1d2a24" stroke-width="2.4" stroke-linecap="round"/></g><g class="bl-b"><circle cx="5" cy="19" r="3.6" fill="none" stroke="currentColor" stroke-width="2.2"/><path d="M8.2 17.8L26 12" stroke="#1d2a24" stroke-width="2.4" stroke-linecap="round"/></g></svg>');
		});
		onView(grid, function () {
			var cols = w.getComputedStyle(grid).gridTemplateColumns.split(' ').length || 1;
			items.forEach(function (li, i) {
				var delay = cols >= 4 ? i * 0.9 : (i % cols) * 0.5 + Math.floor(i / cols) * 0.45;
				li.style.setProperty('--d', delay.toFixed(2) + 's');
				li.classList.add('bw-cutting');
			});
		});
	});

	/* ---------------------------------------------------------------------
	 * 14. Mission band: clockwork driven by scroll velocity
	 * ------------------------------------------------------------------- */
	function gearPath(r, n) {
		var out = r + 8;
		var inn = r - 1;
		var pts = [];
		for (var i = 0; i < n; i++) {
			var a = (i / n) * Math.PI * 2;
			var p = (Math.PI * 2) / n;
			[[inn, a], [out, a + p * 0.22], [out, a + p * 0.5], [inn, a + p * 0.72]].forEach(function (q) {
				pts.push((q[0] * Math.cos(q[1])).toFixed(1) + ',' + (q[0] * Math.sin(q[1])).toFixed(1));
			});
		}
		return 'M' + pts.join(' L') + ' Z';
	}
	run('clockwork', function () {
		var band = $('.mission');
		if (!band) { return; }
		var specs = [
			{ x: 310, y: 262, r: 96, t: 24, dir: 1 },
			{ x: 168, y: 194, r: 52, t: 13, dir: -1 },
			{ x: 152, y: 101, r: 34, t: 9, dir: 1 }
		];
		var svg = d.createElementNS(SVGNS, 'svg');
		svg.setAttribute('class', 'bw-clock');
		svg.setAttribute('viewBox', '0 0 420 360');
		svg.setAttribute('aria-hidden', 'true');
		svg.setAttribute('focusable', 'false');
		var groups = specs.map(function (s) {
			var g = d.createElementNS(SVGNS, 'g');
			var spokes = '';
			for (var k = 0; k < 5; k++) {
				var ang = (k / 5) * Math.PI * 2;
				spokes += 'M0,0 L' + (s.r * 0.72 * Math.cos(ang)).toFixed(1) + ',' + (s.r * 0.72 * Math.sin(ang)).toFixed(1) + ' ';
			}
			g.innerHTML = '<path d="' + gearPath(s.r, s.t) + '"/><circle r="' + (s.r * 0.72).toFixed(1) + '"/><path d="' + spokes + '"/><circle r="' + Math.max(5, s.r * 0.14).toFixed(1) + '"/>';
			svg.appendChild(g);
			return g;
		});
		band.insertBefore(svg, band.firstChild);
		var angle = 0;
		var vel = 0.25;
		var running = false;
		var visible = false;
		function draw() {
			specs.forEach(function (s, i) {
				var a = i === 0 ? angle : angle * (specs[0].t / s.t) * s.dir + (i === 1 ? 7 : 3);
				groups[i].setAttribute('transform', 'translate(' + s.x + ' ' + s.y + ') rotate(' + a.toFixed(2) + ')');
			});
		}
		function loop() {
			if (stopped || !visible) { running = false; return; }
			angle += vel;
			vel *= 0.94;
			draw();
			if (Math.abs(vel) > 0.01) { w.requestAnimationFrame(loop); } else { running = false; }
		}
		function kick() { if (!running && visible) { running = true; w.requestAnimationFrame(loop); } }
		draw();
		var lastY = w.pageYOffset;
		w.addEventListener('scroll', function () {
			var y = w.pageYOffset;
			vel += Math.max(-6, Math.min(6, (y - lastY) * 0.06));
			lastY = y;
			kick();
		}, { passive: true });
		if (io) {
			new IntersectionObserver(function (en) { visible = en[0].isIntersecting; if (visible) { vel += 2; kick(); } }).observe(band);
		}
	});

	/* ---------------------------------------------------------------------
	 * 15. Tape-measure footer
	 * ------------------------------------------------------------------- */
	run('tape-measure', function () {
		var foot = $('.site-footer');
		if (!foot) { return; }
		var m = el('div', 'bw-measure');
		m.setAttribute('aria-hidden', 'true');
		m.innerHTML = '<span class="bw-measure__case"></span><span class="bw-measure__tape"><span class="bw-measure__hook"></span></span>';
		foot.insertBefore(m, foot.firstChild);
		var tape = $('.bw-measure__tape', m);
		var width = tape.clientWidth;
		for (var k = 1; k * 50 < width - 24; k++) {
			var s = el('span', '', tape);
			s.textContent = k;
			s.style.left = (k * 50) + 'px';
		}
		onView(foot, function () { m.classList.add('go'); });
	});

	/* ---------------------------------------------------------------------
	 * 17. Logo wren: watches the pointer, hops on scroll direction change
	 * ------------------------------------------------------------------- */
	run('logo', function () {
		var marks = $$('.site-header .brand-mark');
		if (!marks.length) { return; }
		if (fine) {
			var px = 0;
			var py = 0;
			var queued = false;
			w.addEventListener('pointermove', function (e) {
				px = e.clientX;
				py = e.clientY;
				if (queued) { return; }
				queued = true;
				w.requestAnimationFrame(function () {
					queued = false;
					marks.forEach(function (mk) {
						var head = $('.bm-head', mk);
						if (!head) { return; }
						var r = mk.getBoundingClientRect();
						var dx = px - (r.left + r.width / 2);
						var dy = py - (r.top + r.height / 2);
						var ang = Math.atan2(dy, Math.max(40, Math.abs(dx))) * 57.3 * 0.55;
						head.style.transform = 'rotate(' + Math.max(-16, Math.min(24, ang)).toFixed(1) + 'deg)';
					});
				});
			}, { passive: true });
		}
		var lastY = w.pageYOffset;
		var lastDir = 0;
		w.addEventListener('scroll', function () {
			var y = w.pageYOffset;
			var delta = y - lastY;
			lastY = y;
			if (Math.abs(delta) < 4) { return; }
			var dir = delta > 0 ? 1 : -1;
			if (lastDir && dir !== lastDir) {
				marks.forEach(function (mk) {
					mk.classList.remove('bw-hop');
					void mk.getBoundingClientRect();
					mk.classList.add('bw-hop');
					later(function () { mk.classList.remove('bw-hop'); }, 600);
				});
			}
			lastDir = dir;
		}, { passive: true });
	});

	/* ---------------------------------------------------------------------
	 * 19. Commerce micro-motion
	 * ------------------------------------------------------------------- */
	run('ship-bar', function () {
		$$('.ship-bar__fill').forEach(function (f) {
			var target = f.style.width;
			if (!target || !f.animate) { return; }
			f.style.width = '0%';
			onView(f.parentNode, function () {
				f.classList.add('bw-winding');
				var a = f.animate([{ width: '0%' }, { width: target }], { duration: 1400, easing: 'cubic-bezier(.3,.7,.3,1)' });
				f.style.width = target;
				a.onfinish = function () { f.classList.remove('bw-winding'); };
			});
		});
	});

	run('tabs', function () {
		var tabs = $('.woocommerce-tabs ul.tabs');
		if (!tabs) { return; }
		var tape = el('li', 'bw-tab-tape', tabs);
		tape.setAttribute('aria-hidden', 'true');
		tape.setAttribute('role', 'presentation');
		function place() {
			var a = $('li.active a', tabs) || $('li a', tabs);
			if (!a) { return; }
			tape.style.left = (a.offsetLeft + 6) + 'px';
			tape.style.width = Math.max(10, a.offsetWidth - 12) + 'px';
		}
		later(place, 60);
		tabs.addEventListener('click', function () { later(place, 30); });
		w.addEventListener('resize', place);
	});

	run('postmarks', function () {
		var tl = $('.bw-timeline');
		if (!tl) { return; }
		var steps = $$('li.is-done, li.is-current', tl);
		steps.forEach(function (li, i) {
			li.insertAdjacentHTML('beforeend', '<svg class="bw-wavy" viewBox="0 0 38 28" aria-hidden="true" focusable="false"><path d="M0 6q4.5-4 9 0t9 0 9 0 9 0M0 14q4.5-4 9 0t9 0 9 0 9 0M0 22q4.5-4 9 0t9 0 9 0 9 0" fill="none" stroke="currentColor" stroke-width="2"/></svg>');
			li.style.setProperty('--d', (i * 0.45).toFixed(2) + 's');
		});
		onView(tl, function () { steps.forEach(function (li) { li.classList.add('bw-pm'); }); });
	});

	run('split-flap', function () {
		$$('.bw-reviews-avg strong, .landing-facts strong, .kit-stat dd').forEach(function (n) {
			if (n.children.length) { return; }
			var txt = (n.textContent || '').trim();
			if (!txt || txt.length > 12) { return; }
			n.textContent = '';
			var sr = el('span', 'screen-reader-text', n);
			sr.textContent = txt;
			var wrap = el('span', 'bw-flap', n);
			wrap.setAttribute('aria-hidden', 'true');
			var cells = Array.from(txt).map(function (ch) {
				var c = el('span', 'bw-flap__c' + (ch === ' ' ? ' is-space' : ''), wrap);
				c.textContent = ' ';
				return { el: c, ch: ch };
			});
			onView(n, function () {
				cells.forEach(function (c, i) {
					if (c.ch === ' ') { return; }
					var pool = /\d/.test(c.ch) ? '0123456789' : 'ABCDEFGHJKLMNPRSTUVWXYZ';
					var total = 6 + i * 2;
					var k = 0;
					(function tick() {
						k++;
						var done = stopped || k >= total;
						c.el.textContent = done ? c.ch : pool.charAt(Math.floor(Math.random() * pool.length));
						c.el.classList.remove('flip');
						void c.el.offsetWidth;
						c.el.classList.add('flip');
						if (!done) { later(tick, 55); }
					})();
				});
			});
		});
	});

	/* Thread-to-cart (WooCommerce AJAX add to cart) */
	function threadToCart(btn) {
		var cart = $('.site-header .icon-btn--cart');
		if (!btn || !cart || stopped) { return; }
		var a = btn.getBoundingClientRect();
		var b = cart.getBoundingClientRect();
		var x1 = a.left + a.width / 2;
		var y1 = a.top + a.height / 2;
		var x2 = b.left + b.width / 2;
		var y2 = b.top + b.height / 2;
		var svg = d.createElementNS(SVGNS, 'svg');
		svg.setAttribute('class', 'bw-thread');
		svg.setAttribute('aria-hidden', 'true');
		svg.innerHTML = '<path/><polygon class="needle" points="-11,-2.2 11,0 -11,2.2"/>';
		d.body.appendChild(svg);
		var p = svg.querySelector('path');
		var nd = svg.querySelector('.needle');
		p.setAttribute('d', 'M' + x1 + ',' + y1 + ' C' + x1 + ',' + (y1 + 150) + ' ' + (x2 - 70) + ',' + (y2 + 240) + ' ' + x2 + ',' + y2);
		var len = p.getTotalLength();
		p.style.strokeDasharray = len;
		p.style.strokeDashoffset = len;
		var t0 = 0;
		function done() {
			if (nd.parentNode) { nd.parentNode.removeChild(nd); }
			cart.classList.remove('bw-sewn');
			void cart.offsetWidth;
			cart.classList.add('bw-sewn');
			later(function () { cart.classList.remove('bw-sewn'); }, 1000);
			if (p.animate) {
				var out = p.animate([{ strokeDashoffset: 0, opacity: 1 }, { strokeDashoffset: -len, opacity: 0.2 }], { duration: 520, easing: 'ease-in', fill: 'forwards' });
				out.onfinish = function () { if (svg.parentNode) { svg.parentNode.removeChild(svg); } };
			} else if (svg.parentNode) { svg.parentNode.removeChild(svg); }
		}
		function step(t) {
			if (!t0) { t0 = t; }
			var k = Math.min(1, (t - t0) / 780);
			var e = 1 - Math.pow(1 - k, 3);
			p.style.strokeDashoffset = len * (1 - e);
			var pt = p.getPointAtLength(len * e);
			var pt2 = p.getPointAtLength(Math.min(len, len * e + 1));
			var ang = Math.atan2(pt2.y - pt.y, pt2.x - pt.x) * 57.2958;
			nd.setAttribute('transform', 'translate(' + pt.x.toFixed(1) + ' ' + pt.y.toFixed(1) + ') rotate(' + ang.toFixed(1) + ')');
			if (k < 1) { w.requestAnimationFrame(step); } else { done(); }
		}
		w.requestAnimationFrame(step);
	}
	run('thread-to-cart', function () {
		if (w.jQuery) {
			w.jQuery(d.body).on('added_to_cart', function (ev, frags, hash, $btn) {
				run('thread', function () { threadToCart($btn && $btn[0]); });
			});
		}
	});

	/* Merit-patch success badges */
	var markInner = '<polygon points="7,9 15.5,25 19.5,21" fill="#c9a24a"/><polygon points="15.5,25 19.5,21 28,17 31,26" fill="#fbf7ef"/><polygon points="28,17 35.5,15.5 38.5,21 31,26" fill="#f1a27f"/><polygon points="38,18.6 44,20.4 38.5,21.6" fill="#1d2a24"/><polygon points="15.5,25 31,26 26.5,34.5 19,33" fill="#fbe3d9"/><rect x="5" y="38" width="38" height="3.2" rx="1.6" fill="#1d2a24"/>';
	function patch(kind) {
		var text = (M.patches || {})[kind];
		if (!text) { return; }
		var b = el('button', 'bw-patch', d.body);
		b.type = 'button';
		b.setAttribute('aria-label', text);
		b.innerHTML = '<svg viewBox="0 0 110 110" aria-hidden="true" focusable="false"><circle cx="55" cy="55" r="53" fill="#2f5d50"/><circle class="pt-stitch" cx="55" cy="55" r="46" fill="none" stroke="#c9a24a" stroke-width="3"/><circle cx="55" cy="55" r="38" fill="#e0562b"/><g transform="translate(31 30)">' + markInner + '</g></svg><span></span>';
		$('span', b).textContent = text;
		var gone = false;
		function close() {
			if (gone) { return; }
			gone = true;
			b.classList.add('out');
			later(function () { if (b.parentNode) { b.parentNode.removeChild(b); } }, 520);
		}
		b.addEventListener('click', close);
		later(close, 4400);
	}
	run('patches', function () {
		later(function () {
			if ($('.bw-alert--ok')) { patch('booked'); } else if ($('.form-note--ok')) { patch('joined'); } else if ($('.track-panel .bw-track-result')) { patch('found'); } else if ($('.woocommerce-thankyou-order-received, .woocommerce-order-received')) { patch('placed'); }
		}, 900);
	});

	/* ---------------------------------------------------------------------
	 * 3. Hero choreography + scroll-linked exploded scene
	 * ------------------------------------------------------------------- */
	run('hero', function () {
		var hero = $('.hero');
		if (!hero) { return; }
		var title = $('.hero__title', hero);
		var text = $('.hero__text', hero);
		var eyebrow = $('.eyebrow', hero);
		var art = $('.hero-art', hero);
		var btns = $$('.button-row .button', hero);
		var trust = $$('.hero__trust li', hero);
		var peel = null;
		if (text) {
			peel = el('span', 'bw-peel', text);
			peel.setAttribute('aria-hidden', 'true');
			cleanups.push(function () { if (peel && peel.parentNode) { peel.parentNode.removeChild(peel); } });
		}
		btns.forEach(function (b) { b.setAttribute('data-bw', 'stand'); b.classList.add('bw-pre'); });
		trust.forEach(function (li) { li.setAttribute('data-bw', 'stamp'); li.classList.add('bw-pre'); });

		whenIntroDone(function () {
			hero.classList.add('bw-go');
			if (eyebrow) { labelGo(eyebrow); }
			if (title) { sprue(title, 450); }
			later(function () { if (peel) { peel.classList.add('go'); } }, 1350);
			later(function () { if (peel && peel.parentNode) { peel.parentNode.removeChild(peel); } }, 2500);
			later(function () { btns.forEach(function (b, i) { playOne(b, i, 0.12); }); }, 1700);
			later(function () { trust.forEach(function (li, i) { playOne(li, i, 0.12); }); }, 2050);
			later(function () { if (art) { art.classList.add('bw-live'); } }, 1500);
		});

		if (art) {
			var queued = false;
			var update = function () {
				queued = false;
				var r = hero.getBoundingClientRect();
				if (r.bottom < -50 || r.top > w.innerHeight) { return; }
				var p = Math.min(1, Math.max(0, -r.top / (r.height * 0.75)));
				art.style.setProperty('--hx', p.toFixed(3));
			};
			w.addEventListener('scroll', function () {
				if (!queued && !stopped) { queued = true; w.requestAnimationFrame(update); }
			}, { passive: true });
		}
	});

	// No hero on this page: release anything waiting on the intro.
	if (!introPending) { introFinished(); }
})();
