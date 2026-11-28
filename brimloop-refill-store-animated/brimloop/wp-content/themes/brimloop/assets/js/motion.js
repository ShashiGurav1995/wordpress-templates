/**
 * Brimloop Motion: pour-and-refill animation engine. No dependencies.
 *
 * Runs only when <html> has .bl-motion (set by the boot script in <head> unless the
 * visitor prefers reduced motion or paused animations with the footer toggle).
 * Every effect is isolated in its own try/catch so one failure never blocks the rest.
 */
(function () {
	'use strict';

	var d = document;
	var w = window;
	var html = d.documentElement;
	var M = w.BrimloopMotion || {};
	var reduce = w.matchMedia && w.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var stopped = false;
	var cleanups = [];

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
		try { fn(); } catch (e) { if (w.console) { w.console.warn('Brimloop motion [' + name + ']', e); } }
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
		setToggle(html.classList.contains('bl-motion'));
		toggle.addEventListener('click', function () {
			if (html.classList.contains('bl-motion')) {
				stopped = true;
				store('blMotion', 'off');
				cleanups.forEach(function (fn) { try { fn(); } catch (e) { /* ignore */ } });
				html.classList.remove('bl-motion', 'bl-intro', 'bl-pour-in', 'bl-pour-open', 'bl-pour-closing', 'bl-hero-go');
				setToggle(false);
			} else {
				store('blMotion', null);
				w.location.reload();
			}
		});
	}

	if (!html.classList.contains('bl-motion')) { return; }
	html.classList.add('bl-ready');

	var fine = w.matchMedia && w.matchMedia('(hover: hover) and (pointer: fine)').matches;

	/* ---------------------------------------------------------------------
	 * Reveal engine (one observer, per-parent stagger, several callbacks per element)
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
			var fns = node._blFns || [];
			node._blFns = null;
			fns.forEach(function (fn) { run('reveal', function () { fn(node, Math.min(i, 8)); }); });
		});
	}, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 }) : null;

	function onView(node, fn) {
		if (!node) { return; }
		if (!io) { fn(node, 0); return; }
		if (!node._blFns) { node._blFns = []; io.observe(node); }
		node._blFns.push(fn);
	}

	function playOne(node, i, gap) {
		var delay = (i || 0) * (gap || 0.08);
		node.style.setProperty('--d', delay + 's');
		node.classList.remove('bl-pre');
		node.classList.add('bl-in');
		later(function () {
			node.classList.remove('bl-in');
			node.removeAttribute('data-bl');
			node.style.removeProperty('--d');
		}, 1600 + delay * 1000);
	}

	function reveal(sel, type, gap) {
		$$(sel).forEach(function (node) {
			if (node.hasAttribute('data-bl') || node.closest('.bl-intro-stage, .hero')) { return; }
			node.setAttribute('data-bl', type);
			node.classList.add('bl-pre');
			onView(node, function (n, i) { playOne(n, i, gap); });
		});
	}

	/* Unhide everything still waiting (used when motion is paused mid-page). */
	cleanups.push(function () {
		$$('[data-bl]').forEach(function (n) { n.classList.remove('bl-pre', 'bl-in'); n.removeAttribute('data-bl'); });
		$$('.bl-words').forEach(function (n) { n.classList.add('bl-on'); });
		if (io) { io.disconnect(); }
	});

	/* ---------------------------------------------------------------------
	 * 1. Fill-up intro + 2. liquid page transitions
	 * ------------------------------------------------------------------- */
	var introWaiters = [];
	var introPending = false;
	function whenIntroDone(fn) { if (introPending) { introWaiters.push(fn); } else { fn(); } }
	function introFinished() {
		introPending = false;
		introWaiters.splice(0).forEach(function (fn) { run('after-intro', fn); });
	}

	run('intro', function () {
		var stage = $('[data-bl-intro]');
		if (!stage) { return; }
		if (!html.classList.contains('bl-intro')) { stage.parentNode.removeChild(stage); return; }
		introPending = true;
		sess('blIntro', '1');
		stage.classList.add('bli-play');
		var ended = false;
		function end(now) {
			if (ended) { return; }
			ended = true;
			if (now) { stage.classList.add('bli-now'); }
			stage.classList.add('bli-out');
			later(function () {
				html.classList.remove('bl-intro');
				if (stage.parentNode) { stage.parentNode.removeChild(stage); }
			}, now ? 420 : 720);
			later(introFinished, now ? 150 : 320);
		}
		later(function () { end(false); }, 2700);
		stage.addEventListener('click', function () { end(true); });
		d.addEventListener('keydown', function (e) { if (e.key === 'Escape') { end(true); } });
		var skip = $('[data-bl-intro-skip]', stage);
		if (skip) { skip.textContent = M.skip || skip.textContent; }
		cleanups.push(function () { end(true); });
	});

	function pourOut(go) {
		sess('blPour', '1');
		html.classList.add('bl-pour-closing');
		later(go, 560);
	}

	run('pour', function () {
		if (html.classList.contains('bl-pour-in')) {
			sess('blPour', null);
			introPending = true;
			w.requestAnimationFrame(function () {
				w.requestAnimationFrame(function () { html.classList.add('bl-pour-open'); });
			});
			later(introFinished, 300);
			later(function () { html.classList.remove('bl-pour-in', 'bl-pour-open'); }, 900);
		}
		d.addEventListener('click', function (e) {
			if (stopped || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) { return; }
			var a = e.target.closest ? e.target.closest('a[href]') : null;
			if (!a) { return; }
			if ((a.target && a.target !== '_self') || a.hasAttribute('download') || a.hasAttribute('data-no-pour')) { return; }
			if (a.matches('.add_to_cart_button, .ajax_add_to_cart, .remove, .woocommerce-product-gallery a, .wc-tabs a, .is-disabled, .skip-link')) { return; }
			var url;
			try { url = new URL(a.href, w.location.href); } catch (x) { return; }
			if (url.origin !== w.location.origin || !/^https?:$/.test(url.protocol)) { return; }
			if (url.pathname === w.location.pathname && url.search === w.location.search) { return; }
			if (/wp-admin|wp-login|add-to-cart=|remove_item=|customer-logout|\/feed\/?$|\.(pdf|zip|jpe?g|png|webp)$/i.test(url.href)) { return; }
			e.preventDefault();
			pourOut(function () { w.location.href = url.href; });
		});
		w.addEventListener('pageshow', function (e) {
			if (e.persisted) { html.classList.remove('bl-pour-closing'); sess('blPour', null); }
		});
	});

	/* ---------------------------------------------------------------------
	 * 3. Corner bottle that drains as you scroll + 13. turning refill loop
	 * ------------------------------------------------------------------- */
	run('scroll', function () {
		var gauge = $('[data-bl-gauge]');
		var ring = $('.how__ring');
		var ticking = false;
		if (gauge) {
			gauge.hidden = false;
			gauge.addEventListener('click', function () { w.scrollTo({ top: 0, behavior: 'smooth' }); });
			cleanups.push(function () { gauge.hidden = true; });
		}
		function update() {
			ticking = false;
			var max = d.documentElement.scrollHeight - w.innerHeight;
			if (gauge) {
				var p = max > 0 ? Math.min(1, w.scrollY / max) : 0;
				gauge.style.setProperty('--p', p.toFixed(4));
				gauge.classList.toggle('is-on', w.scrollY > w.innerHeight * 0.8);
			}
			if (ring) {
				var r = ring.getBoundingClientRect();
				var t = (w.innerHeight - r.top) / (w.innerHeight + r.height);
				ring.style.setProperty('--turn', Math.max(0, Math.min(1, t)).toFixed(4) * 0.5);
			}
		}
		function onScroll() { if (!ticking) { ticking = true; w.requestAnimationFrame(update); } }
		w.addEventListener('scroll', onScroll, { passive: true });
		w.addEventListener('resize', onScroll);
		update();
	});

	/* ---------------------------------------------------------------------
	 * 5. Hero (after the intro) + pointer parallax
	 * ------------------------------------------------------------------- */
	whenIntroDone(function () { html.classList.add('bl-hero-go'); });

	run('hero-parallax', function () {
		var art = $('.hero__art');
		if (!art || !fine) { return; }
		art.addEventListener('pointermove', function (e) {
			var r = art.getBoundingClientRect();
			art.style.setProperty('--px', (((e.clientX - r.left) / r.width) - 0.5).toFixed(3));
			art.style.setProperty('--py', (((e.clientY - r.top) / r.height) - 0.5).toFixed(3));
		});
		art.addEventListener('pointerleave', function () { art.style.setProperty('--px', 0); art.style.setProperty('--py', 0); });
	});

	/* ---------------------------------------------------------------------
	 * 6. Bubble-rise headlines
	 * ------------------------------------------------------------------- */
	function splitWords(h) {
		if (h.classList.contains('bl-words') || h.children.length) { return false; }
		var words = h.textContent.trim().split(/\s+/);
		if (!words.length || words.length > 18) { return false; }
		h.textContent = '';
		words.forEach(function (word, i) {
			var s = el('span', 'bl-w', h);
			s.style.setProperty('--i', i);
			s.textContent = word;
			if (i < words.length - 1) { h.appendChild(d.createTextNode(' ')); }
		});
		h.classList.add('bl-words');
		return true;
	}

	run('headlines', function () {
		var hero = $('.hero__title');
		if (hero && splitWords(hero)) {
			whenIntroDone(function () { later(function () { hero.classList.add('bl-on'); }, 80); });
		}
		$$('.section-head h2, .finder h2, .how h2, .mission h2, .page-header h1, .page-hero h1, .entry-header h1').forEach(function (h) {
			if (h.closest('.hero') || !splitWords(h)) { return; }
			onView(h, function (n) { n.classList.add('bl-on'); });
		});
	});

	/* ---------------------------------------------------------------------
	 * 7. Scroll reveals
	 * ------------------------------------------------------------------- */
	run('reveals', function () {
		reveal('.room-tile', 'wipe', 0.1);
		reveal('ul.products > li.item-card', 'rise', 0.07);
		reveal('.scent-card', 'pop', 0.09);
		reveal('.review-card, .post-card', 'rise', 0.08);
		reveal('.how-steps li', 'slide', 0.14);
		reveal('.trust-strip__list > p, .promise-band__grid > div', 'rise', 0.07);
		reveal('.plan-card, .session-card, .guide-card, .faq details, .finder__card, .how__visual', 'rise', 0.08);
		reveal('.feature-card', 'pop', 0.1);
		reveal('.mission .container > *', 'rise', 0.1);
	});

	/* ---------------------------------------------------------------------
	 * 9. Card tilt (fine pointers)
	 * ------------------------------------------------------------------- */
	run('tilt', function () {
		if (!fine) { return; }
		d.addEventListener('pointermove', function (e) {
			var media = e.target.closest ? e.target.closest('.item-card__media') : null;
			if (!media) { return; }
			var r = media.getBoundingClientRect();
			media.style.setProperty('--rx', ((((e.clientX - r.left) / r.width) - 0.5) * 9).toFixed(2) + 'deg');
			media.style.setProperty('--ry', ((0.5 - ((e.clientY - r.top) / r.height)) * 7).toFixed(2) + 'deg');
		});
		d.addEventListener('pointerout', function (e) {
			var media = e.target.closest ? e.target.closest('.item-card__media') : null;
			if (media && !media.contains(e.relatedTarget)) { media.style.removeProperty('--rx'); media.style.removeProperty('--ry'); }
		});
	});

	/* ---------------------------------------------------------------------
	 * 10. Droplet to cart + toast
	 * ------------------------------------------------------------------- */
	var toastEl = null;
	var toastTimer = 0;
	function toast(text) {
		if (!text) { return; }
		if (!toastEl) {
			toastEl = el('div', 'bl-toast', d.body);
			toastEl.setAttribute('role', 'status');
			toastEl.setAttribute('aria-live', 'polite');
		}
		toastEl.textContent = text;
		w.clearTimeout(toastTimer);
		w.requestAnimationFrame(function () { toastEl.classList.add('is-on'); });
		toastTimer = later(function () { toastEl.classList.remove('is-on'); }, 2600);
	}

	function cartTarget() {
		var cart = $('.site-header .icon-btn--cart');
		return cart && cart.getBoundingClientRect().width ? cart : null;
	}

	function glug() {
		var cart = cartTarget();
		if (!cart) { return; }
		cart.classList.remove('bl-glug');
		void cart.offsetWidth;
		cart.classList.add('bl-glug');
		var count = $('.cart-count', cart);
		if (count) { count.classList.remove('bl-pop'); void count.offsetWidth; count.classList.add('bl-pop'); }
	}

	/* A spray-bottle spritz: a cone of mist puffs up and out of the button's top corner. */
	function spritz(from) {
		if (!from || typeof from.getBoundingClientRect !== 'function') { return; }
		var a = from.getBoundingClientRect();
		var x0 = a.right - Math.min(18, a.width / 4);
		var y0 = a.top + 4;
		for (var i = 0; i < 14; i++) {
			var dot = el('span', 'bl-mist', d.body);
			dot.style.left = x0 + 'px';
			dot.style.top = y0 + 'px';
			var size = 3 + Math.random() * 5;
			dot.style.width = dot.style.height = size + 'px';
			if (!dot.animate) { d.body.removeChild(dot); continue; }
			var ang = (-80 + Math.random() * 70) * Math.PI / 180;
			var dist = 26 + Math.random() * 46;
			var anim = dot.animate([
				{ transform: 'translate(0,0) scale(.4)', opacity: 0.85 },
				{ transform: 'translate(' + (Math.cos(ang) * dist).toFixed(1) + 'px,' + (Math.sin(ang) * dist).toFixed(1) + 'px) scale(1.3)', opacity: 0 }
			], { duration: 520 + Math.random() * 380, delay: Math.random() * 90, easing: 'cubic-bezier(.1,.7,.3,1)', fill: 'forwards' });
			anim.onfinish = (function (n) { return function () { if (n.parentNode) { n.parentNode.removeChild(n); } }; })(dot);
		}
	}

	run('cart', function () {
		d.addEventListener('click', function (e) {
			var btn = e.target.closest ? e.target.closest('.ajax_add_to_cart, .single_add_to_cart_button') : null;
			if (btn && !stopped) { spritz(btn); }
		});
		if (w.jQuery) {
			w.jQuery(d.body).on('added_to_cart', function () { if (!stopped) { glug(); toast(M.done && M.done.added); } });
		}
	});

	/* ---------------------------------------------------------------------
	 * 11. Free-shipping bar: refill on view
	 * ------------------------------------------------------------------- */
	run('ship-bar', function () {
		$$('.ship-bar__fill').forEach(function (fill) {
			fill.style.animationPlayState = 'paused';
			onView(fill.parentNode, function () { fill.style.animationPlayState = 'running'; });
		});
	});

	/* ---------------------------------------------------------------------
	 * 12. Refill finder bottle
	 * ------------------------------------------------------------------- */
	run('finder', function () {
		var form = $('[data-finder]');
		var bottle = $('[data-finder-bottle]');
		if (!form || !bottle) { return; }
		var level = $('[data-finder-level]', bottle);
		var names = ['room', 'scent', 'have'];
		function count() {
			return names.filter(function (n) { return form.querySelector('input[name="' + n + '"]:checked'); }).length;
		}
		function update() {
			var n = count();
			bottle.style.setProperty('--lvl', n);
			if (level) { level.textContent = n + ' / 3'; }
			bottle.classList.toggle('is-full', n === 3);
		}
		form.addEventListener('change', update);
		update();
		var mixed = false;
		form.addEventListener('submit', function (e) {
			if (mixed || stopped || count() < 3) { return; }
			e.preventDefault();
			e.stopImmediatePropagation();
			mixed = true;
			bottle.classList.remove('is-full');
			bottle.classList.add('is-mixing');
			if (level && M.mixing) { level.textContent = M.mixing; }
			later(function () {
				pourOut(function () {
					if (form.requestSubmit) { form.requestSubmit(); } else { form.dispatchEvent(new Event('submit', { cancelable: true })); }
				});
			}, 650);
		}, true);
	});

	/* ---------------------------------------------------------------------
	 * 14. Stars fill like liquid
	 * ------------------------------------------------------------------- */
	run('stars', function () {
		/* @property is declared in CSS; browsers without it simply show the stars already full. */
		$$('.review-card .stars, .item-card .stars, .reviews-summary .stars').forEach(function (s) {
			s.classList.add('bl-pre');
			onView(s, function (n) { n.classList.remove('bl-pre'); n.classList.add('bl-fill'); });
		});
	});

	/* ---------------------------------------------------------------------
	 * Success moments: booking, newsletter and order lookup
	 * ------------------------------------------------------------------- */
	run('success', function () {
		var done = M.done || {};
		var q = w.location.search;
		var text = '';
		if (/[?&]booking=received\b/.test(q)) { text = done.booked; }
		else if (/[?&]bl_news=ok\b/.test(q)) { text = done.joined; }
		else if ($('.bl-track-result')) { text = done.found; }
		if (text) { whenIntroDone(function () { later(function () { toast(text); }, 500); }); }
	});
})();
