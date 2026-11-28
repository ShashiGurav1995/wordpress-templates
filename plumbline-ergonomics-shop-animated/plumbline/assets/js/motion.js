/**
 * Plumbline Motion — animation engine. No dependencies.
 *
 * Runs only when <html> has .pl-motion (set in <head> unless the visitor prefers
 * reduced motion or switched motion off with the footer toggle).
 */
(function () {
	'use strict';

	var root = document.documentElement;
	var M = window.PlumblineMotion || {};
	var $ = function (s, c) { return (c || document).querySelector(s); };
	var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

	/* ------------------------------------------------------------------
	 * Motion toggle (works whether motion is on or off)
	 * ---------------------------------------------------------------- */
	var motionOn = root.classList.contains('pl-motion');
	$$('[data-motion-toggle]').forEach(function (btn) {
		btn.textContent = motionOn ? (M.motionOn || 'Motion: on') : (M.motionOff || 'Motion: off');
		btn.setAttribute('aria-pressed', String(motionOn));
		btn.addEventListener('click', function () {
			try { window.localStorage.setItem('pl-motion', motionOn ? 'off' : 'on'); } catch (e) { /* ignore */ }
			window.location.reload();
		});
	});
	if (!motionOn) { return; }

	var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
	var raf = window.requestAnimationFrame.bind(window);
	var clamp = function (v, a, b) { return Math.max(a, Math.min(b, v)); };

	/* ------------------------------------------------------------------
	 * Split text
	 * ---------------------------------------------------------------- */
	function split(el, mode) {
		if (!el || el.getAttribute('data-split')) { return; }
		var label = el.textContent.replace(/\s+/g, ' ').trim();
		var i = 0;
		(function walk(node) {
			Array.prototype.slice.call(node.childNodes).forEach(function (n) {
				if (n.nodeType === 3) {
					var frag = document.createDocumentFragment();
					n.textContent.split(/(\s+)/).forEach(function (part) {
						if (!part) { return; }
						if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(' ')); return; }
						var w = document.createElement('span');
						w.className = 'pl-w';
						w.setAttribute('aria-hidden', 'true');
						Array.from(part).forEach(function (ch) {
							var c = document.createElement('span');
							c.className = 'pl-c';
							c.textContent = ch;
							c.style.setProperty('--i', i++);
							if (mode === 'gravity') {
								c.style.setProperty('--r', (Math.random() * 90 - 45).toFixed(1) + 'deg');
								c.style.setProperty('--x', (Math.random() * 70 - 35).toFixed(0) + 'px');
							}
							w.appendChild(c);
						});
						frag.appendChild(w);
					});
					n.parentNode.replaceChild(frag, n);
				} else if (n.nodeType === 1 && !/^(svg|br|script|style)$/i.test(n.nodeName)) {
					walk(n);
				}
			});
		})(el);
		if (!el.hasAttribute('aria-hidden')) { el.setAttribute('aria-label', label); }
		el.setAttribute('data-split', mode);
	}

	/* ------------------------------------------------------------------
	 * Text scramble (eyebrows decode like a measuring readout)
	 * ---------------------------------------------------------------- */
	function scramble(el) {
		if (!el || el.getAttribute('data-scrambled') || el.children.length) { return; }
		el.setAttribute('data-scrambled', '1');
		var finalText = el.textContent;
		var glyphs = '|/\\-_=+<>[]#';
		var frame = 0;
		var total = Math.min(30, finalText.length + 12);
		el.setAttribute('aria-label', finalText.trim());
		(function tick() {
			frame++;
			var out = '';
			for (var k = 0; k < finalText.length; k++) {
				var ch = finalText[k];
				out += (ch === ' ' || k < (frame / total) * finalText.length) ? ch : glyphs[Math.floor(Math.random() * glyphs.length)];
			}
			el.textContent = out;
			if (frame < total) { setTimeout(tick, 32); } else { el.textContent = finalText; }
		})();
	}

	/* ------------------------------------------------------------------
	 * Odometer counters
	 * ---------------------------------------------------------------- */
	function buildOdometer(el) {
		if (el.getAttribute('data-odo')) { return; }
		var tn = Array.prototype.slice.call(el.childNodes).filter(function (n) { return n.nodeType === 3 && /\d/.test(n.textContent); })[0];
		if (!tn) { return; }
		var m = tn.textContent.match(/^(\s*[^\d]*)(\d[\d.,]*)([\s\S]*)$/);
		if (!m) { return; }
		el.setAttribute('data-odo', '1');
		var sr = document.createElement('span');
		sr.className = 'screen-reader-text';
		sr.textContent = m[2];
		var wrap = document.createElement('span');
		wrap.className = 'pl-odo';
		wrap.setAttribute('aria-hidden', 'true');
		var cols = [];
		Array.from(m[2]).forEach(function (ch, k) {
			if (/\d/.test(ch)) {
				var col = document.createElement('span');
				col.className = 'pl-odo__col';
				var strip = document.createElement('span');
				strip.className = 'pl-odo__strip';
				for (var r = 0; r < 20; r++) {
					var s = document.createElement('span');
					s.textContent = r % 10;
					strip.appendChild(s);
				}
				strip.style.setProperty('--dd', (k * 110) + 'ms');
				col.appendChild(strip);
				wrap.appendChild(col);
				cols.push([strip, parseInt(ch, 10)]);
			} else {
				var sep = document.createElement('span');
				sep.textContent = ch;
				wrap.appendChild(sep);
			}
		});
		var frag = document.createDocumentFragment();
		if (m[1]) { frag.appendChild(document.createTextNode(m[1])); }
		frag.appendChild(sr);
		frag.appendChild(wrap);
		if (m[3]) { frag.appendChild(document.createTextNode(m[3])); }
		el.replaceChild(frag, tn);
		el._odo = cols;
	}
	function runOdometer(el) {
		(el._odo || []).forEach(function (c) { c[0].style.transform = 'translateY(-' + (10 + c[1]) + 'em)'; });
	}

	/* ------------------------------------------------------------------
	 * Confetti burst
	 * ---------------------------------------------------------------- */
	var colors = ['#c2872b', '#2c49d6', '#4f6b4a', '#c4593a', '#f4e4c4'];
	function burst(x, y, count) {
		if (!Element.prototype.animate) { return; }
		for (var k = 0; k < (count || 28); k++) {
			var p = document.createElement('span');
			p.className = 'pl-confetti';
			p.style.left = x + 'px';
			p.style.top = y + 'px';
			p.style.background = colors[k % colors.length];
			document.body.appendChild(p);
			var ang = Math.random() * Math.PI * 2;
			var dist = 70 + Math.random() * 150;
			var dx = Math.cos(ang) * dist;
			var dy = Math.sin(ang) * dist * 0.7 - 60;
			var rot = (Math.random() * 720 - 360);
			p.animate([
				{ transform: 'translate(0,0) rotate(0)', opacity: 1 },
				{ transform: 'translate(' + dx + 'px,' + dy + 'px) rotate(' + rot / 2 + 'deg)', opacity: 1, offset: 0.35 },
				{ transform: 'translate(' + dx * 1.25 + 'px,' + (dy + 190) + 'px) rotate(' + rot + 'deg)', opacity: 0 }
			], { duration: 1100 + Math.random() * 600, easing: 'cubic-bezier(.2,.6,.4,1)' }).onfinish = (function (el) {
				return function () { el.remove(); };
			})(p);
		}
	}
	function burstAt(el, count) {
		if (!el) { return; }
		var r = el.getBoundingClientRect();
		if (r.bottom < 0 || r.top > window.innerHeight) { return; }
		burst(r.left + r.width / 2, r.top + Math.min(r.height / 2, 40), count);
	}

	/* ------------------------------------------------------------------
	 * Prepare DOM: reveal map, illustrations, icons, odometers
	 * ---------------------------------------------------------------- */
	var EXCLUDE = '.hero, .pl-loader, .drawer, .compare-bar, .sticky-atc, .search-panel';
	var REVEALS = [
		['.section--ink, .section--cream, .page-hero, .shop-hero', 'laser', 0],
		['.focus-card', 'draw', 80],
		['.cat-tile', 'unfold', 110],
		['.product-grid > li, ul.products > li', 'drop', 85],
		['.review-card', 'flip', 110],
		['.post-card', 'mask', 110],
		['.price-card', 'pop', 120],
		['.service, .guide-card, .thankyou-next a', 'unfold', 100],
		['.band, .newsletter, .panel, .mission-visual, .no-results-box', 'wipe', 0],
		['.woocommerce-product-gallery', 'wipe-x', 0],
		['.faq-list details', 'slide', 80],
		['.trust-row li, .steps-list li, .band__steps li, .shop-filters fieldset, .track-items li, .woocommerce-MyAccount-navigation li, .single-product .summary > *', 'tick', 60],
		['.compare-table tbody tr', 'row', 55],
		['.rating-bars, .track-timeline, .review-summary, .mission-stats > div, .price-breakdown > div, .track-meta > div, .compare-wrap, .ship-progress, .woocommerce-cart-form, .cart-collaterals, #customer_details, .woocommerce-checkout-review-order, .post-thumb, .entry-content > *', 'blur', 70],
		['.eyebrow', 'scramble', 0]
	];
	var SPLITS = [
		['.section-head h2, .faq-grid h2, .quiz h2, .band h2, .mission h2, .newsletter h2, .related > h2, .upsells > h2, .template-grid h2, .no-results-box h2', 'focus'],
		['.page-hero h1, .shop-hero h1, .not-found h1, .post-header h1', 'gravity'],
		['.single-product .product_title', 'rise'],
		['.footer-giant', 'level']
	];

	function excluded(el) { return !!el.closest(EXCLUDE) && !el.matches('.footer-giant'); }

	REVEALS.forEach(function (row) {
		$$(row[0]).forEach(function (el) {
			if (el.hasAttribute('data-reveal') || excluded(el)) { return; }
			el.setAttribute('data-reveal', row[1]);
			el.setAttribute('data-step', row[2]);
		});
	});
	SPLITS.forEach(function (row) {
		$$(row[0]).forEach(function (el) {
			if (el.closest('.hero') || el.closest('.drawer')) { return; }
			split(el, row[1]);
			if (!el.hasAttribute('data-reveal')) {
				el.setAttribute('data-reveal', 'split');
				el.setAttribute('data-step', 0);
			}
		});
	});

	// Illustration parts assemble one by one (skip parts with SVG transforms).
	$$('.illustration').forEach(function (svg) {
		Array.prototype.slice.call(svg.children).forEach(function (child, idx) {
			child.style.setProperty('--i', idx);
			if (child.hasAttribute('transform')) { child.classList.add('pl-noscale'); }
		});
	});
	// Line icons draw themselves.
	$$('.focus-card .icon, .trust-list .icon, .guide-card .icon, .trust-row .icon, .thankyou-next .icon, .hero-proof .icon').forEach(function (icon) {
		icon.classList.add('pl-draw-icon');
		Array.prototype.slice.call(icon.children).forEach(function (s) { s.setAttribute('pathLength', '1'); });
	});
	// Stagger indexes for bars and timelines.
	$$('.rating-bars, .track-timeline').forEach(function (list) {
		Array.prototype.slice.call(list.children).forEach(function (li, n) { li.style.setProperty('--n', n); });
	});
	// Odometers.
	var odometers = $$('.mission-stats strong, .review-summary .big, .price-card .amount, .service .amount, .price-breakdown strong');
	odometers.forEach(buildOdometer);

	/* ------------------------------------------------------------------
	 * Reveal observer (stagger per batch)
	 * ---------------------------------------------------------------- */
	function reveal(el, delay) {
		el.style.setProperty('--d', delay + 'ms');
		el.classList.add('is-in');
		if (el.getAttribute('data-reveal') === 'scramble') { setTimeout(function () { scramble(el); }, delay); }
		$$('.eyebrow', el).forEach(function (e) { if (!e.getAttribute('data-scrambled') && e.getAttribute('data-reveal') !== 'scramble') { scramble(e); } });
		setTimeout(function () { el.classList.add('is-settled'); }, delay + 1500);
	}
	var revealIO = 'IntersectionObserver' in window ? new IntersectionObserver(function (entries) {
		var batch = entries.filter(function (e) { return e.isIntersecting; }).map(function (e) { return e.target; });
		batch.sort(function (a, b) { return a.compareDocumentPosition(b) & Node.DOCUMENT_POSITION_FOLLOWING ? -1 : 1; });
		var counters = {};
		batch.forEach(function (el) {
			revealIO.unobserve(el);
			var step = parseInt(el.getAttribute('data-step'), 10) || 0;
			var key = el.getAttribute('data-reveal');
			counters[key] = (counters[key] || 0);
			reveal(el, Math.min(counters[key], 8) * step);
			counters[key]++;
		});
	}, { rootMargin: '0px 0px -8% 0px', threshold: 0 }) : null;

	function observeAll() {
		$$('[data-reveal]').forEach(function (el) {
			if (revealIO) { revealIO.observe(el); } else { reveal(el, 0); }
		});
	}

	if ('IntersectionObserver' in window) {
		var odoIO = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				if (e.isIntersecting) { odoIO.unobserve(e.target); setTimeout(function () { runOdometer(e.target); }, 250); }
			});
		}, { threshold: 0.4 });
		odometers.forEach(function (el) { odoIO.observe(el); });
	} else {
		odometers.forEach(runOdometer);
	}

	/* ------------------------------------------------------------------
	 * Preloader → hero intro
	 * ---------------------------------------------------------------- */
	var loader = $('.pl-loader');
	var showLoader = loader && !root.classList.contains('pl-loaded-before') && getComputedStyle(loader).display !== 'none';
	var heroH1 = $('.hero h1');
	if (heroH1) { split(heroH1, 'gravity'); }

	var isReady = false;
	function ready() {
		if (isReady) { return; }
		isReady = true;
		root.classList.add('pl-ready');
		if (heroH1) { heroH1.classList.add('is-in'); }
		$$('.hero .eyebrow').forEach(function (e) { scramble(e); });
		setTimeout(function () { root.classList.add('pl-settled'); }, 3000);
		observeAll();
		celebrate();
	}

	if (showLoader) {
		var t0 = performance.now();
		var finished = false;
		var finish = function () {
			if (finished) { return; }
			finished = true;
			setTimeout(function () {
				loader.classList.add('is-done');
				try { window.sessionStorage.setItem('pl-loaded', '1'); } catch (e) { /* ignore */ }
				setTimeout(ready, 300);
				setTimeout(function () { loader.remove(); }, 1300);
			}, Math.max(0, 2150 - (performance.now() - t0)));
		};
		if (document.readyState === 'complete') { finish(); } else { window.addEventListener('load', finish); }
		setTimeout(finish, 3800);
	} else {
		if (loader) { loader.remove(); }
		raf(function () { raf(ready); });
	}

	/* ------------------------------------------------------------------
	 * Celebrations for success states
	 * ---------------------------------------------------------------- */
	function celebrate() {
		setTimeout(function () {
			burstAt($('.notice-inline:not(.notice-inline--error)') || $('.track-result h2') || $('.woocommerce-notice--success'), 36);
		}, 600);
	}

	/* ------------------------------------------------------------------
	 * Marquees: announcement bar + trust strip
	 * ---------------------------------------------------------------- */
	function marquee(track, speed) {
		var items = Array.prototype.slice.call(track.children);
		if (!items.length) { return; }
		track.classList.add('pl-track');
		var setW = track.scrollWidth;
		if (!setW) { return; }
		var copies = Math.ceil((window.innerWidth * 1.3) / setW) + 1;
		for (var c = 0; c < copies; c++) {
			items.forEach(function (it) {
				var cl = it.cloneNode(true);
				cl.setAttribute('aria-hidden', 'true');
				$$('a, button', cl).forEach(function (a) { a.setAttribute('tabindex', '-1'); });
				track.appendChild(cl);
			});
		}
		track.style.setProperty('--shift', setW + 'px');
		track.style.setProperty('--dur', (setW / speed).toFixed(1) + 's');
	}
	var announce = $('.announce');
	if (announce && !announce.querySelector('.pl-track')) {
		var text = announce.innerHTML;
		announce.innerHTML = '';
		var track = document.createElement('div');
		var item = document.createElement('span');
		item.innerHTML = text;
		track.appendChild(item);
		announce.appendChild(track);
		marquee(track, 45);
	}
	var trust = $('.trust-strip .trust-list');
	if (trust) { marquee(trust, 40); }

	/* ------------------------------------------------------------------
	 * Pointer: cursor pendulum, magnetic buttons, hero depth, spotlight
	 * ---------------------------------------------------------------- */
	var cursor = null, ring = null, string = null;
	if (finePointer) {
		cursor = document.createElement('div');
		cursor.className = 'pl-cursor is-hidden';
		cursor.setAttribute('aria-hidden', 'true');
		cursor.innerHTML = '<span class="pl-cursor__string"></span><span class="pl-cursor__ring"></span>';
		document.body.appendChild(cursor);
		ring = $('.pl-cursor__ring', cursor);
		string = $('.pl-cursor__string', cursor);
	}
	var ptr = { tx: -100, ty: -100, x: -100, y: -100, lastX: -100, lastVx: 0, ang: 0, angV: 0 };
	var magnet = null;
	var MAGNET = '.button, .icon-btn, .chip';

	function resetMagnet() {
		if (magnet) {
			magnet.style.removeProperty('--tx');
			magnet.style.removeProperty('--ty');
			magnet.classList.remove('is-magnet');
			magnet = null;
		}
	}

	var hero = $('.hero');
	var heroScene = $('.hero-scene');
	var level = $('.pl-level');
	var levelLabel = level ? $('.pl-level__label', level) : null;
	function setDepth(mx, my) {
		if (heroScene) {
			heroScene.style.setProperty('--mx', mx.toFixed(3));
			heroScene.style.setProperty('--my', my.toFixed(3));
		}
		if (level) {
			level.style.setProperty('--bx', (clamp(mx, -1, 1) * 58).toFixed(1) + 'px');
			var flat = Math.abs(mx) < 0.08;
			level.classList.toggle('is-level', flat);
			if (levelLabel) { levelLabel.textContent = flat ? (M.aligned || 'Aligned') : (M.tilted || 'Level me'); }
		}
	}

	if (finePointer) {
		document.addEventListener('pointermove', function (e) {
			ptr.tx = e.clientX;
			ptr.ty = e.clientY;
			var t = e.target && e.target.closest ? e.target : null;

			if (cursor) {
				cursor.classList.remove('is-hidden');
				var view = t && t.closest('.product-card, .cat-tile, .post-card__media') && !t.closest('button, .button, .compare-toggle, .product-card__foot');
				var link = !view && t && t.closest('a, button, input, select, textarea, label, summary, [role="button"]');
				cursor.classList.toggle('is-view', !!view);
				cursor.classList.toggle('is-link', !!link);
				ring.textContent = view ? (M.view || 'View') : '';
			}

			var m = t && t.closest(MAGNET);
			if (m !== magnet) { resetMagnet(); }
			if (m && m.tagName !== 'INPUT') {
				magnet = m;
				var r = m.getBoundingClientRect();
				var curX = parseFloat(m.style.getPropertyValue('--tx')) || 0;
				var curY = parseFloat(m.style.getPropertyValue('--ty')) || 0;
				var dx = e.clientX - (r.left - curX + r.width / 2);
				var dy = e.clientY - (r.top - curY + r.height / 2);
				m.classList.add('is-magnet');
				m.style.setProperty('--tx', clamp(dx * 0.28, -12, 12).toFixed(1) + 'px');
				m.style.setProperty('--ty', clamp(dy * 0.38, -9, 9).toFixed(1) + 'px');
			}

			var tile = t && t.closest('.cat-tile');
			if (tile) {
				var tr = tile.getBoundingClientRect();
				tile.style.setProperty('--sx', (e.clientX - tr.left) + 'px');
				tile.style.setProperty('--sy', (e.clientY - tr.top) + 'px');
			}

			if (hero && heroScene) {
				var hr = hero.getBoundingClientRect();
				if (e.clientY >= hr.top && e.clientY <= hr.bottom) {
					setDepth((e.clientX - (hr.left + hr.width / 2)) / (hr.width / 2), (e.clientY - (hr.top + hr.height / 2)) / (hr.height / 2));
				}
			}
		}, { passive: true });
		document.addEventListener('pointerdown', function () { cursor && cursor.classList.add('is-down'); });
		document.addEventListener('pointerup', function () { cursor && cursor.classList.remove('is-down'); });
		root.addEventListener('mouseleave', function () { cursor && cursor.classList.add('is-hidden'); resetMagnet(); });
		hero && hero.addEventListener('pointerleave', function () { setDepth(0, 0); });
	} else if (level) {
		window.addEventListener('deviceorientation', function (e) {
			if (typeof e.gamma === 'number') { setDepth(clamp(e.gamma / 30, -1, 1), clamp(((e.beta || 45) - 45) / 45, -1, 1)); }
		}, { passive: true });
	}

	/* Ripple on press */
	document.addEventListener('pointerdown', function (e) {
		var el = e.target.closest && e.target.closest('.button, .quiz-option, .chip, .icon-btn, .compare-toggle');
		if (!el || el.tagName === 'INPUT') { return; }
		var r = el.getBoundingClientRect();
		var size = Math.max(r.width, r.height) * 2.2;
		var rip = document.createElement('span');
		rip.className = 'pl-ripple';
		rip.style.width = rip.style.height = size + 'px';
		rip.style.left = (e.clientX - r.left - size / 2) + 'px';
		rip.style.top = (e.clientY - r.top - size / 2) + 'px';
		el.appendChild(rip);
		setTimeout(function () { rip.remove(); }, 800);
	});

	/* ------------------------------------------------------------------
	 * Scroll gauge, header, parallax + cursor physics (one rAF loop)
	 * ---------------------------------------------------------------- */
	var gauge = document.createElement('div');
	gauge.className = 'pl-scrollline';
	gauge.setAttribute('aria-hidden', 'true');
	gauge.innerHTML = '<span class="pl-scrollline__line"></span><span class="pl-scrollline__bob"></span>';
	document.body.appendChild(gauge);

	var header = $('.site-header');
	var searchPanel = $('#search-panel');
	var parallax = $$('.cat-tile .cat-art, .band__visual svg, .mission-visual svg, .page-hero .lede').map(function (el) {
		return { el: el, box: el.parentElement, speed: el.matches('.cat-art') ? 0.12 : (el.matches('.lede') ? -0.06 : 0.08) };
	});
	var lastY = window.scrollY;
	var bobA = 0, bobV = 0;

	function frame() {
		var y = window.scrollY;
		var vh = window.innerHeight;
		var max = document.documentElement.scrollHeight - vh;
		var p = max > 0 ? clamp(y / max, 0, 1) : 0;
		var v = y - lastY;
		lastY = y;

		// Plumb-line scroll gauge: bob lags and swings with scroll speed.
		bobV += (clamp(-v * 1.6, -55, 55) - bobA) * 0.12;
		bobV *= 0.8;
		bobA += bobV;
		gauge.style.setProperty('--p', p.toFixed(4));
		gauge.style.setProperty('--y', (p * (vh - 50)).toFixed(1) + 'px');
		gauge.style.setProperty('--a', bobA.toFixed(2) + 'deg');

		// Header hides on the way down, returns on the way up.
		if (header) {
			var busy = (searchPanel && !searchPanel.hidden) || document.body.classList.contains('is-locked');
			if (y > 160 && v > 5 && !busy) { header.classList.add('pl-hide'); }
			if (v < -5 || y < 160) { header.classList.remove('pl-hide'); }
			header.classList.toggle('pl-scrolled', y > 24);
		}

		// Hero sinks and shrinks slightly as you leave it.
		if (heroScene && y < vh * 1.3) {
			var hp = clamp(y / vh, 0, 1);
			heroScene.style.translate = '0 ' + (y * 0.14).toFixed(1) + 'px';
			heroScene.style.scale = (1 - hp * 0.07).toFixed(4);
		}

		// Scroll parallax (measured on the parent so translate never feeds back).
		for (var k = 0; k < parallax.length; k++) {
			var it = parallax[k];
			var r = it.box.getBoundingClientRect();
			if (r.bottom < -100 || r.top > vh + 100) { continue; }
			var offset = (r.top + r.height / 2) - vh / 2;
			it.el.style.translate = '0 ' + (-offset * it.speed).toFixed(1) + 'px';
		}

		// Cursor: eased follow + pendulum bob driven by pointer acceleration.
		if (cursor) {
			ptr.x += (ptr.tx - ptr.x) * 0.24;
			ptr.y += (ptr.ty - ptr.y) * 0.24;
			var vx = ptr.x - ptr.lastX;
			ptr.lastX = ptr.x;
			var ax = vx - ptr.lastVx;
			ptr.lastVx = vx;
			ptr.angV += ax * 0.022 - 0.05 * Math.sin(ptr.ang) - vx * 0.0015;
			ptr.angV *= 0.93;
			ptr.ang = clamp(ptr.ang + ptr.angV, -1.3, 1.3);
			cursor.style.transform = 'translate3d(' + ptr.x.toFixed(1) + 'px,' + ptr.y.toFixed(1) + 'px,0)';
			string.style.transform = 'rotate(' + ptr.ang.toFixed(3) + 'rad)';
		}

		raf(frame);
	}
	raf(frame);

	/* ------------------------------------------------------------------
	 * Fly to cart + cart reactions
	 * ---------------------------------------------------------------- */
	function cartIcon() {
		var count = $('.site-header .cart-count');
		return count ? count.closest('a') : null;
	}
	function flyToCart(src) {
		var target = cartIcon();
		if (!src || !target || !Element.prototype.animate) { return; }
		var s = src.getBoundingClientRect();
		var t = target.getBoundingClientRect();
		var clone = document.createElement('div');
		clone.className = 'pl-fly';
		clone.appendChild(src.firstElementChild ? src.firstElementChild.cloneNode(true) : src.cloneNode(true));
		clone.style.left = s.left + 'px';
		clone.style.top = s.top + 'px';
		clone.style.width = s.width + 'px';
		clone.style.height = s.height + 'px';
		document.body.appendChild(clone);
		if (header) { header.classList.remove('pl-hide'); }
		var dx = (t.left + t.width / 2) - (s.left + s.width / 2);
		var dy = (t.top + t.height / 2) - (s.top + s.height / 2);
		clone.animate([
			{ transform: 'translate(0,0) scale(1) rotate(0)', borderRadius: '16px', opacity: 1 },
			{ transform: 'translate(' + dx * 0.35 + 'px,' + (dy * 0.35 - 180) + 'px) scale(.5) rotate(-14deg)', borderRadius: '40%', opacity: 1, offset: 0.45 },
			{ transform: 'translate(' + dx + 'px,' + dy + 'px) scale(.06) rotate(24deg)', borderRadius: '50%', opacity: 0.4 }
		], { duration: 950, easing: 'cubic-bezier(.55,0,.35,1)' }).onfinish = function () {
			clone.remove();
			target.classList.remove('pl-jiggle');
			void target.offsetWidth;
			target.classList.add('pl-jiggle');
			var tr = target.getBoundingClientRect();
			burst(tr.left + tr.width / 2, tr.top + tr.height / 2, 14);
		};
	}
	document.addEventListener('click', function (e) {
		var btn = e.target.closest && e.target.closest('.ajax_add_to_cart');
		if (!btn) { return; }
		var card = btn.closest('.product-card') || btn.closest('li.product');
		flyToCart(card ? $('.product-card__media', card) : null);
	}, true);
	if (window.jQuery) {
		window.jQuery(document.body).on('added_to_cart', function () {
			var c = $('.site-header .cart-count');
			if (c) { c.classList.remove('pl-pop'); void c.offsetWidth; c.classList.add('pl-pop'); }
		});
	}

	/* ------------------------------------------------------------------
	 * FAQ accordion with real height animation
	 * ---------------------------------------------------------------- */
	if (Element.prototype.animate) {
		$$('.faq-list details').forEach(function (d) {
			var summary = $('summary', d);
			var answer = $('.faq-answer', d);
			if (!summary) { return; }
			summary.addEventListener('click', function (e) {
				e.preventDefault();
				if (d._anim) { d._anim.cancel(); }
				var start = d.offsetHeight;
				d.style.overflow = 'hidden';
				if (d.open) {
					d._anim = d.animate({ height: [start + 'px', summary.offsetHeight + 'px'] }, { duration: 420, easing: 'cubic-bezier(.7,0,.3,1)' });
					d._anim.onfinish = function () { d.open = false; d._anim = null; d.style.overflow = ''; };
				} else {
					d.open = true;
					var end = d.scrollHeight;
					d._anim = d.animate({ height: [start + 'px', end + 'px'] }, { duration: 560, easing: 'cubic-bezier(.16,1,.3,1)' });
					d._anim.onfinish = function () { d._anim = null; d.style.overflow = ''; };
					if (answer) { answer.animate({ opacity: [0, 1], transform: ['translateY(-10px)', 'none'] }, { duration: 520, easing: 'ease-out' }); }
				}
			});
		});
	}

	/* ------------------------------------------------------------------
	 * Quiz: card-turn between steps, confetti on result
	 * ---------------------------------------------------------------- */
	if ('MutationObserver' in window) {
		$$('.quiz-step').forEach(function (step) {
			new MutationObserver(function () {
				if (step.hidden) { return; }
				step.classList.remove('pl-step-in');
				void step.offsetWidth;
				step.classList.add('pl-step-in');
				if (step.getAttribute('data-step') === 'result') {
					setTimeout(function () { burstAt($('[data-quiz-headline]', step), 40); }, 250);
				}
			}).observe(step, { attributes: true, attributeFilter: ['hidden'] });
		});
	}
	$$('.quiz-step').forEach(function (step) {
		step.addEventListener('animationend', function () { step.classList.remove('pl-step-in'); });
	});
})();
