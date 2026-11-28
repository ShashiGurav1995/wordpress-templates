/**
 * Cairnwild Motion: "Trail" animation engine.
 *
 * Runs only when <html> has .cw-motion (set pre-paint unless reduced motion or "Motion off").
 * Canvases pause off-screen and in background tabs. No dependencies.
 */
(function () {
	'use strict';

	var d = document, w = window, root = d.documentElement;
	var cfg = w.cairnwildMotion || {};
	var T = cfg.i18n || {};

	/* ------------------------------------------------------------------
	 * Motion on/off toggle (works in both modes)
	 * ------------------------------------------------------------------ */
	var calmBtn = d.querySelector('[data-cw-calm-toggle]');
	if (calmBtn) {
		calmBtn.setAttribute('aria-pressed', root.classList.contains('cw-calm') ? 'true' : 'false');
		calmBtn.addEventListener('click', function () {
			var calm = !root.classList.contains('cw-calm');
			try { w.localStorage.setItem('cwCalm', calm ? '1' : '0'); } catch (e) { /* ignore */ }
			w.location.reload();
		});
	}
	if (!root.classList.contains('cw-motion')) { return; }

	/* ------------------------------------------------------------------
	 * Utilities
	 * ------------------------------------------------------------------ */
	var fine = w.matchMedia && w.matchMedia('(pointer: fine)').matches;
	var DPR = Math.min(w.devicePixelRatio || 1, 1.5);
	var SVGNS = 'http://www.w3.org/2000/svg';

	function $(s, c) { return (c || d).querySelector(s); }
	function $$(s, c) { return Array.prototype.slice.call((c || d).querySelectorAll(s)); }
	function clamp(v, a, b) { return v < a ? a : (v > b ? b : v); }
	function lerp(a, b, k) { return a + (b - a) * k; }
	function rand(a, b) { return a + Math.random() * (b - a); }
	function easeOut(t) { return 1 - Math.pow(1 - t, 3); }
	function svg(tag, attrs) {
		var e = d.createElementNS(SVGNS, tag);
		for (var k in attrs) { if (Object.prototype.hasOwnProperty.call(attrs, k)) { e.setAttribute(k, attrs[k]); } }
		return e;
	}
	function restartClass(el, cls) { el.classList.remove(cls); void el.offsetWidth; el.classList.add(cls); }

	var resizeFns = [];
	var resizeTimer = 0;
	w.addEventListener('resize', function () {
		clearTimeout(resizeTimer);
		resizeTimer = setTimeout(function () { resizeFns.forEach(function (f) { f(); }); }, 180);
	});
	function onResize(f) { resizeFns.push(f); }

	var scrollFns = [];
	var scrollTick = false;
	function runScroll() { scrollTick = false; var y = w.scrollY || w.pageYOffset; scrollFns.forEach(function (f) { f(y); }); }
	w.addEventListener('scroll', function () { if (!scrollTick) { scrollTick = true; w.requestAnimationFrame(runScroll); } }, { passive: true });
	function onScroll(f) { scrollFns.push(f); f(w.scrollY || w.pageYOffset); }

	/** rAF loop that only runs while `el` is on screen and the tab is visible. */
	function loop(el, fn, fps) {
		var visible = false, raf = 0, last = 0, gap = 1000 / (fps || 60);
		function tick(now) {
			raf = w.requestAnimationFrame(tick);
			if (last && now - last < gap - 2) { return; }
			var dt = last ? Math.min(66, now - last) : 16;
			last = now;
			fn(now, dt);
		}
		function start() { if (!raf && visible && !d.hidden) { last = 0; raf = w.requestAnimationFrame(tick); } }
		function stop() { if (raf) { w.cancelAnimationFrame(raf); raf = 0; } }
		if ('IntersectionObserver' in w) {
			new IntersectionObserver(function (es) { visible = es[0].isIntersecting; if (visible) { start(); } else { stop(); } }, { rootMargin: '120px' }).observe(el);
		} else { visible = true; start(); }
		d.addEventListener('visibilitychange', function () { if (d.hidden) { stop(); } else { start(); } });
		return { start: start, stop: stop };
	}

	function fitCanvas(c) {
		var r = c.getBoundingClientRect();
		var W = Math.max(1, Math.round(r.width * DPR)), H = Math.max(1, Math.round(r.height * DPR));
		if (c.width !== W || c.height !== H) { c.width = W; c.height = H; }
		var ctx = c.getContext('2d');
		ctx.setTransform(DPR, 0, 0, DPR, 0, 0);
		return { w: r.width, h: r.height, ctx: ctx };
	}

	/* ------------------------------------------------------------------
	 * Perlin noise (3D) for contours, ridges and sparklines
	 * ------------------------------------------------------------------ */
	var P = new Uint8Array(512);
	(function () {
		var p = [], i, j, t;
		for (i = 0; i < 256; i++) { p[i] = i; }
		for (i = 255; i > 0; i--) { j = Math.floor(Math.random() * (i + 1)); t = p[i]; p[i] = p[j]; p[j] = t; }
		for (i = 0; i < 512; i++) { P[i] = p[i & 255]; }
	})();
	function fade(t) { return t * t * t * (t * (t * 6 - 15) + 10); }
	function grad(h, x, y, z) {
		h &= 15;
		var u = h < 8 ? x : y, v = h < 4 ? y : (h === 12 || h === 14 ? x : z);
		return ((h & 1) ? -u : u) + ((h & 2) ? -v : v);
	}
	function noise3(x, y, z) {
		var X = Math.floor(x) & 255, Y = Math.floor(y) & 255, Z = Math.floor(z) & 255;
		x -= Math.floor(x); y -= Math.floor(y); z -= Math.floor(z);
		var u = fade(x), v = fade(y), q = fade(z);
		var A = P[X] + Y, AA = P[A] + Z, AB = P[A + 1] + Z, B = P[X + 1] + Y, BA = P[B] + Z, BB = P[B + 1] + Z;
		return lerp(
			lerp(lerp(grad(P[AA], x, y, z), grad(P[BA], x - 1, y, z), u), lerp(grad(P[AB], x, y - 1, z), grad(P[BB], x - 1, y - 1, z), u), v),
			lerp(lerp(grad(P[AA + 1], x, y, z - 1), grad(P[BA + 1], x - 1, y, z - 1), u), lerp(grad(P[AB + 1], x, y - 1, z - 1), grad(P[BB + 1], x - 1, y - 1, z - 1), u), v),
			q
		);
	}

	/* ------------------------------------------------------------------
	 * Topographic contour renderer (marching squares)
	 * ------------------------------------------------------------------ */
	function contour(ctx, f, cols, rows, cell, L) {
		ctx.beginPath();
		for (var j = 0; j < rows - 1; j++) {
			for (var i = 0; i < cols - 1; i++) {
				var a = f[j * cols + i], b = f[j * cols + i + 1], c = f[(j + 1) * cols + i + 1], e = f[(j + 1) * cols + i];
				var idx = (a > L ? 8 : 0) | (b > L ? 4 : 0) | (c > L ? 2 : 0) | (e > L ? 1 : 0);
				if (idx === 0 || idx === 15) { continue; }
				var x = i * cell, y = j * cell;
				var tx = x + cell * (L - a) / (b - a), ry = y + cell * (L - b) / (c - b);
				var bx = x + cell * (L - e) / (c - e), ly = y + cell * (L - a) / (e - a);
				switch (idx) {
					case 1: case 14: ctx.moveTo(x, ly); ctx.lineTo(bx, y + cell); break;
					case 2: case 13: ctx.moveTo(bx, y + cell); ctx.lineTo(x + cell, ry); break;
					case 3: case 12: ctx.moveTo(x, ly); ctx.lineTo(x + cell, ry); break;
					case 4: case 11: ctx.moveTo(tx, y); ctx.lineTo(x + cell, ry); break;
					case 5: ctx.moveTo(x, ly); ctx.lineTo(tx, y); ctx.moveTo(bx, y + cell); ctx.lineTo(x + cell, ry); break;
					case 6: case 9: ctx.moveTo(tx, y); ctx.lineTo(bx, y + cell); break;
					case 7: case 8: ctx.moveTo(x, ly); ctx.lineTo(tx, y); break;
					case 10: ctx.moveTo(tx, y); ctx.lineTo(x + cell, ry); ctx.moveTo(x, ly); ctx.lineTo(bx, y + cell); break;
				}
			}
		}
		ctx.stroke();
	}

	function makeTopo(canvas, o) {
		var s, cols, rows, field;
		function resize() {
			s = fitCanvas(canvas);
			cols = Math.ceil(s.w / o.cell) + 2;
			rows = Math.ceil(s.h / o.cell) + 2;
			field = new Float32Array(cols * rows);
		}
		resize();
		return {
			resize: resize,
			draw: function (time, bumps, after) {
				var z = time * o.speed, i, j, k, x, y, v;
				for (j = 0; j < rows; j++) {
					for (i = 0; i < cols; i++) {
						x = i * o.cell; y = j * o.cell;
						v = noise3(x * o.scale, y * o.scale, z) + 0.35 * noise3(x * o.scale * 2.3, y * o.scale * 2.3, z + 9);
						if (bumps) {
							for (k = 0; k < bumps.length; k++) {
								var dx = x - bumps[k].x, dy = y - bumps[k].y;
								v += bumps[k].h * Math.exp(-(dx * dx + dy * dy) / bumps[k].s);
							}
						}
						field[j * cols + i] = v;
					}
				}
				var ctx = s.ctx;
				ctx.setTransform(DPR, 0, 0, DPR, 0, 0);
				ctx.clearRect(0, 0, s.w, s.h);
				for (k = 0; k < o.levels; k++) {
					ctx.strokeStyle = o.color(k);
					ctx.lineWidth = k % 4 === 0 ? 1.3 : 0.75;
					contour(ctx, field, cols, rows, o.cell, -0.55 + 1.1 * (k + 0.5) / o.levels);
				}
				if (after) { after(ctx, s); }
			}
		};
	}

	/* Shared SVG defs: heat-haze filter + gauge gradient */
	(function () {
		var holder = d.createElement('div');
		holder.style.cssText = 'position:absolute;width:0;height:0;overflow:hidden';
		holder.setAttribute('aria-hidden', 'true');
		holder.innerHTML = '<svg width="0" height="0"><defs>' +
			'<filter id="cw-heat" x="-30%" y="-30%" width="160%" height="160%"><feTurbulence type="fractalNoise" baseFrequency="0.03 0.09" numOctaves="2" seed="4" result="n"><animate attributeName="baseFrequency" dur="2.6s" values="0.03 0.09;0.045 0.15;0.03 0.09" repeatCount="indefinite"/></feTurbulence><feDisplacementMap in="SourceGraphic" in2="n" scale="5" xChannelSelector="R" yChannelSelector="G"/></filter>' +
			'<linearGradient id="cw-gauge-grad" x1="0" x2="1"><stop offset="0" stop-color="#4d7a5e"/><stop offset="1" stop-color="#e2622b"/></linearGradient>' +
			'</defs></svg>';
		d.body.appendChild(holder);
	})();

	/* ------------------------------------------------------------------
	 * Reveal observer
	 * ------------------------------------------------------------------ */
	var io = 'IntersectionObserver' in w ? new IntersectionObserver(function (es) {
		es.forEach(function (e) {
			if (!e.isIntersecting) { return; }
			var el = e.target;
			io.unobserve(el);
			el.classList.add('is-in');
			if (el.__cwIn) { el.__cwIn(el); }
			if (el.classList.contains('cw-fog')) {
				var i = parseInt(el.style.getPropertyValue('--i'), 10) || 0;
				setTimeout(function () { el.classList.add('is-done'); }, 1400 + i * 90);
			}
		});
	}, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' }) : null;

	function reveal(el, cls, i, cb) {
		// cls may hold several space-separated classes; classList.add() rejects tokens containing spaces.
		if (cls) { cls.split(/\s+/).forEach(function (c) { if (c) { el.classList.add(c); } }); }
		if (i !== null && i !== undefined) { el.style.setProperty('--i', i); }
		if (cb) { el.__cwIn = cb; }
		if (io) { io.observe(el); } else { el.classList.add('is-in'); if (cb) { cb(el); } }
	}
	function siblingIndex(el) { var i = 0; while ((el = el.previousElementSibling)) { i++; } return i; }

	/* ------------------------------------------------------------------
	 * Ridge-mask headings
	 * ------------------------------------------------------------------ */
	function splitRidge(el) {
		if (!el || el.__cwSplit) { return 0; }
		el.__cwSplit = true;
		var count = 0;
		(function walk(node) {
			Array.prototype.slice.call(node.childNodes).forEach(function (n) {
				if (n.nodeType === 3) {
					var parts = n.textContent.split(/(\s+)/);
					var frag = d.createDocumentFragment();
					parts.forEach(function (p) {
						if (!p) { return; }
						if (/^\s+$/.test(p)) { frag.appendChild(d.createTextNode(p)); return; }
						var outer = d.createElement('span'), inner = d.createElement('span');
						outer.className = 'cw-ridge-word';
						inner.textContent = p;
						inner.style.setProperty('--i', count++);
						outer.appendChild(inner);
						frag.appendChild(outer);
					});
					n.parentNode.replaceChild(frag, n);
				} else if (n.nodeType === 1 && n.tagName !== 'BR' && n.tagName !== 'svg') {
					walk(n);
				}
			});
		})(el);
		return count;
	}
	function playRidge(el, delay) {
		var n = splitRidge(el) || $$('.cw-ridge-word', el).length;
		el.style.setProperty('--cw-delay', (delay || 0) + 'ms');
		el.classList.add('is-ridged');
		setTimeout(function () { el.classList.add('cw-ridge-done'); }, (delay || 0) + n * 85 + 1300);
	}

	/* ------------------------------------------------------------------
	 * 1. Intro
	 * ------------------------------------------------------------------ */
	var introEl = $('[data-cw-intro]');
	var introActive = !!introEl && root.classList.contains('cw-intro-on');
	var introDone = [];
	function afterIntro(fn) { if (introActive) { introDone.push(fn); } else { fn(); } }

	if (introEl && !introActive) { introEl.parentNode.removeChild(introEl); }
	if (introActive) {
		(function () {
			var canvas = $('.cw-intro__topo', introEl);
			var topo = makeTopo(canvas, {
				cell: 16, levels: 14, scale: 0.0038, speed: 0.00004,
				color: function (k) { return k % 4 === 0 ? 'rgba(201,211,180,.5)' : 'rgba(201,211,180,.2)'; }
			});
			var t0 = w.performance.now(), raf = 0, finished = false;
			function frame(now) {
				var p = easeOut(clamp((now - t0) / 1700, 0, 1));
				topo.draw(now, null, function (ctx, s) {
					var r = Math.hypot(s.w, s.h) * 0.62 * p;
					ctx.globalCompositeOperation = 'destination-in';
					var g = ctx.createRadialGradient(s.w / 2, s.h * 0.45, Math.max(0, r - 160), s.w / 2, s.h * 0.45, r + 1);
					g.addColorStop(0, 'rgba(0,0,0,1)');
					g.addColorStop(1, 'rgba(0,0,0,0)');
					ctx.fillStyle = g;
					ctx.fillRect(0, 0, s.w, s.h);
					ctx.globalCompositeOperation = 'source-over';
				});
				if (!finished) { raf = w.requestAnimationFrame(frame); }
			}
			raf = w.requestAnimationFrame(frame);

			function leave() {
				if (finished) { return; }
				finished = true;
				try { w.sessionStorage.setItem('cwIntro', '1'); } catch (e) { /* ignore */ }
				introEl.classList.add('is-leaving');
				setTimeout(function () {
					w.cancelAnimationFrame(raf);
					root.classList.remove('cw-intro-on');
					if (introEl.parentNode) { introEl.parentNode.removeChild(introEl); }
					introActive = false;
					introDone.forEach(function (f) { f(); });
					introDone = [];
				}, 650);
			}
			var auto = setTimeout(leave, 3000);
			var skip = $('[data-cw-intro-skip]', introEl);
			if (skip) { skip.addEventListener('click', function () { clearTimeout(auto); leave(); }); }
			d.addEventListener('keydown', function onKey(e) { if (e.key === 'Escape') { clearTimeout(auto); leave(); d.removeEventListener('keydown', onKey); } });
		})();
	}

	/* ------------------------------------------------------------------
	 * 2. Fog page transitions
	 * ------------------------------------------------------------------ */
	var veil = $('.cw-fog-veil');
	if (veil && root.classList.contains('cw-arrive')) {
		try { w.sessionStorage.removeItem('cwFog'); } catch (e) { /* ignore */ }
		veil.classList.add('is-clearing');
		setTimeout(function () { root.classList.remove('cw-arrive'); veil.classList.remove('is-clearing'); }, 1300);
	}
	d.addEventListener('click', function (e) {
		if (!veil || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) { return; }
		var a = e.target.closest('a[href]');
		if (!a || a.target === '_blank' || a.hasAttribute('download') || a.hasAttribute('data-cart-open')) { return; }
		if (a.classList.contains('ajax_add_to_cart') || a.classList.contains('remove') || a.closest('.cw-drawer, .woocommerce-pagination .no-fog, #wpadminbar')) { return; }
		var url;
		try { url = new URL(a.href, w.location.href); } catch (err) { return; }
		if (url.origin !== w.location.origin) { return; }
		if (url.pathname === w.location.pathname && url.search === w.location.search && url.hash) { return; }
		if (/wp-admin|wp-login|add-to-cart=|remove_item|customer-logout|\.(pdf|zip|jpe?g|png|svg)$/i.test(url.href)) { return; }
		e.preventDefault();
		try { w.sessionStorage.setItem('cwFog', '1'); } catch (err) { /* ignore */ }
		veil.classList.add('is-leaving');
		setTimeout(function () { w.location.href = url.href; }, 560);
	});
	w.addEventListener('pageshow', function (e) {
		if (e.persisted && veil) { veil.classList.remove('is-leaving'); try { w.sessionStorage.removeItem('cwFog'); } catch (err) { /* ignore */ } }
	});

	/* ------------------------------------------------------------------
	 * 3. Elevation + day-cycle progress bar in the header
	 * ------------------------------------------------------------------ */
	(function () {
		var header = $('.site-header');
		if (!header) { return; }
		var bar = d.createElement('div');
		bar.className = 'cw-elev';
		bar.setAttribute('role', 'img');
		bar.setAttribute('aria-label', T.elevation || 'Scroll elevation');
		var N = 120, pts = [], i;
		for (i = 0; i <= N; i++) {
			var x = i / N;
			var hgt = 4 + 26 * Math.pow(x, 1.25) + 6 * noise3(x * 9, 2.3, 0.7) + 2.5 * noise3(x * 31, 7.1, 1.2);
			pts.push(clamp(38 - hgt, 3, 38));
		}
		var dpath = 'M0 40 ' + pts.map(function (y, k) { return 'L' + (k / N * 1000).toFixed(1) + ' ' + y.toFixed(2); }).join(' ') + ' L1000 40 Z';
		var lpath = pts.map(function (y, k) { return (k ? 'L' : 'M') + (k / N * 1000).toFixed(1) + ' ' + y.toFixed(2); }).join(' ');
		var s = svg('svg', { viewBox: '0 0 1000 40', preserveAspectRatio: 'none', 'aria-hidden': 'true' });
		var cp = svg('clipPath', { id: 'cw-elev-clip' });
		var rect = svg('rect', { x: 0, y: 0, width: 0, height: 40 });
		cp.appendChild(rect);
		var defs = svg('defs', {});
		defs.appendChild(cp);
		s.appendChild(defs);
		s.appendChild(svg('path', { d: dpath, 'class': 'cw-elev__base' }));
		s.appendChild(svg('path', { d: dpath, 'class': 'cw-elev__done', 'clip-path': 'url(#cw-elev-clip)' }));
		s.appendChild(svg('path', { d: lpath, 'class': 'cw-elev__line' }));
		var cel = d.createElement('span'); cel.className = 'cw-elev__celestial';
		var hiker = d.createElement('span'); hiker.className = 'cw-elev__hiker';
		var label = d.createElement('span'); label.className = 'cw-elev__label';
		bar.appendChild(s); bar.appendChild(cel); bar.appendChild(hiker); bar.appendChild(label);
		header.appendChild(bar);

		var sky = [[246, 217, 192], [232, 239, 228], [243, 237, 225], [241, 199, 163], [29, 43, 58]];
		var sun = [[226, 98, 43], [242, 181, 58], [242, 181, 58], [226, 98, 43], [233, 228, 216]];
		function mix(stops, p) {
			var f = p * (stops.length - 1), k = Math.min(stops.length - 2, Math.floor(f)), t = f - k;
			var a = stops[k], b = stops[k + 1];
			return 'rgb(' + Math.round(lerp(a[0], b[0], t)) + ',' + Math.round(lerp(a[1], b[1], t)) + ',' + Math.round(lerp(a[2], b[2], t)) + ')';
		}
		onScroll(function (y) {
			var max = Math.max(1, root.scrollHeight - w.innerHeight);
			var p = clamp(y / max, 0, 1);
			rect.setAttribute('width', (p * 1000).toFixed(1));
			var idx = Math.round(p * N);
			var bw = bar.clientWidth, bh = bar.clientHeight;
			hiker.style.transform = 'translate(' + (p * bw).toFixed(1) + 'px,' + (pts[idx] / 40 * bh).toFixed(1) + 'px)';
			label.textContent = 'Elev ' + Math.round(220 + p * 2120).toLocaleString() + ' m';
			bar.style.setProperty('--cw-sky', mix(sky, p));
			bar.style.setProperty('--cw-sun', mix(sun, p));
			bar.style.setProperty('--cw-sun-x', (6 + p * 62).toFixed(1) + '%');
			bar.style.setProperty('--cw-sky-ink', p > 0.82 ? '#e9e4d8' : '#1e3a2f');
		});
	})();

	/* ------------------------------------------------------------------
	 * 4. Trail rail (wide screens)
	 * ------------------------------------------------------------------ */
	(function () {
		var mq = w.matchMedia('(min-width: 1360px)');
		var rail, base, walk, hiker, wps = [], len = 0, y0 = 0, H = 0;
		function build() {
			if (rail) { rail.parentNode.removeChild(rail); rail = null; }
			if (!mq.matches) { return; }
			var header = $('.site-header');
			y0 = header ? header.getBoundingClientRect().bottom + (w.scrollY || 0) + 30 : 120;
			H = Math.max(root.scrollHeight, d.body.scrollHeight) - 40;
			var seg = 240, x = 32, dd = 'M32 ' + y0.toFixed(0), y = y0, k = 0, xs = [32];
			while (y < H) {
				var nx = k % 2 ? 16 : 48, ny = Math.min(H, y + seg);
				dd += ' C' + x + ' ' + (y + seg * 0.5).toFixed(0) + ' ' + nx + ' ' + (ny - seg * 0.5).toFixed(0) + ' ' + nx + ' ' + ny.toFixed(0);
				x = nx; y = ny; k++; xs.push(nx);
			}
			rail = d.createElement('div');
			rail.className = 'cw-rail';
			rail.setAttribute('aria-hidden', 'true');
			rail.style.height = H + 'px';
			var s = svg('svg', { viewBox: '0 0 64 ' + H, preserveAspectRatio: 'none', width: 64, height: H });
			base = svg('path', { d: dd, 'class': 'cw-rail__base' });
			walk = svg('path', { d: dd, 'class': 'cw-rail__walk' });
			s.appendChild(base); s.appendChild(walk);
			wps = [];
			$$('.site-main > section, .site-main > header, .site-main > div > section, .newsletter, .site-footer').forEach(function (sec) {
				var top = sec.getBoundingClientRect().top + (w.scrollY || 0) + 20;
				if (top < y0 + 40 || top > H - 10) { return; }
				var f = (top - y0) / seg, kk = Math.floor(f), t = f - kk;
				var xa = xs[kk] || 32, xb = xs[kk + 1] || xa;
				var cx = lerp(xa, xb, t * t * (3 - 2 * t));
				var g = svg('g', { 'class': 'cw-rail__wp', transform: 'translate(' + (cx + (cx > 32 ? -18 : 18)).toFixed(1) + ' ' + top.toFixed(0) + ')' });
				g.appendChild(svg('ellipse', { cx: 0, cy: 0, rx: 7, ry: 3 }));
				g.appendChild(svg('ellipse', { cx: 0, cy: -5, rx: 5, ry: 2.5 }));
				g.appendChild(svg('ellipse', { cx: 0, cy: -9.5, rx: 3, ry: 2 }));
				s.appendChild(g);
				wps.push({ g: g, y: top });
			});
			hiker = svg('circle', { r: 6, 'class': 'cw-rail__hiker', cx: 32, cy: y0 });
			s.appendChild(hiker);
			rail.appendChild(s);
			d.body.appendChild(rail);
			len = walk.getTotalLength();
			walk.style.strokeDasharray = len + ' ' + len;
			update(w.scrollY || 0);
		}
		function update(y) {
			if (!rail) { return; }
			var head = y + w.innerHeight * 0.55;
			var p = clamp((head - y0) / Math.max(1, H - y0), 0, 1);
			walk.style.strokeDashoffset = (len * (1 - p)).toFixed(1);
			var pt = walk.getPointAtLength(len * p);
			hiker.setAttribute('cx', pt.x.toFixed(1));
			hiker.setAttribute('cy', pt.y.toFixed(1));
			wps.forEach(function (wp) { wp.g.classList.toggle('is-reached', head > wp.y); });
		}
		w.addEventListener('load', build);
		onResize(build);
		onScroll(update);
		setTimeout(build, 600);
	})();

	/* ------------------------------------------------------------------
	 * 5. Hero: live topo, ridges, 3D media, weather, headline
	 * ------------------------------------------------------------------ */
	(function () {
		var hero = $('.hero');
		if (!hero || !$('.hero-grid', hero)) { return; }

		// Live topographic field that rises into a peak under the cursor.
		var c = d.createElement('canvas');
		c.className = 'cw-hero-topo';
		c.setAttribute('aria-hidden', 'true');
		hero.insertBefore(c, hero.firstChild);
		var topo = makeTopo(c, {
			cell: 16, levels: 12, scale: 0.0032, speed: 0.00005,
			color: function (k) { return k % 4 === 0 ? 'rgba(30,58,47,.17)' : 'rgba(30,58,47,.085)'; }
		});
		var m = { x: 0, y: 0, tx: 0, ty: 0, h: 0, th: 0, init: false };
		hero.addEventListener('pointermove', function (e) {
			var r = hero.getBoundingClientRect();
			m.tx = e.clientX - r.left; m.ty = e.clientY - r.top; m.th = 0.6;
			if (!m.init) { m.x = m.tx; m.y = m.ty; m.init = true; }
		});
		hero.addEventListener('pointerleave', function () { m.th = 0; });
		loop(hero, function (now) {
			m.x = lerp(m.x, m.tx, 0.12); m.y = lerp(m.y, m.ty, 0.12); m.h = lerp(m.h, m.th, 0.05);
			topo.draw(now, m.h > 0.01 ? [{ x: m.x, y: m.y, h: m.h, s: 9000 }] : null);
		}, 30);
		onResize(topo.resize);

		// Parallax ridge layers that blend into the trust strip.
		var ridges = d.createElement('div');
		ridges.className = 'cw-ridges';
		ridges.setAttribute('aria-hidden', 'true');
		var layers = [
			{ base: 78, amp: 70, rough: 0.33, fill: 'rgba(77,122,94,.28)', k: 0.32 },
			{ base: 112, amp: 52, rough: 0.5, fill: 'rgba(30,58,47,.55)', k: 0.18 },
			{ base: 148, amp: 26, rough: 0.8, fill: '#1e3a2f', k: 0 }
		];
		layers.forEach(function (L, li) {
			var n = 40, dd = 'M0 170';
			for (var i = 0; i <= n; i++) {
				var y = L.base - L.amp * (0.55 + 0.6 * noise3(i * L.rough, li * 4.7 + 1.3, 0.4)) - L.amp * 0.25 * noise3(i * L.rough * 3.1, li + 9.1, 2.2);
				dd += ' L' + (i / n * 1200).toFixed(1) + ' ' + clamp(y, 4, 168).toFixed(1);
			}
			dd += ' L1200 170 Z';
			var s = svg('svg', { viewBox: '0 0 1200 170', preserveAspectRatio: 'none' });
			s.appendChild(svg('path', { d: dd, fill: L.fill }));
			L.el = s;
			ridges.appendChild(s);
		});
		hero.appendChild(ridges);
		onScroll(function (y) {
			if (y > hero.offsetHeight + 200) { return; }
			layers.forEach(function (L) { L.el.style.transform = 'translate3d(0,' + (y * L.k).toFixed(1) + 'px,0)'; });
		});

		// 3D tilt wrapper around the media.
		var media = $('.hero-media', hero);
		if (media) {
			var tilt = d.createElement('div');
			tilt.className = 'cw-tilt';
			while (media.firstChild) { tilt.appendChild(media.firstChild); }
			media.appendChild(tilt);
			if (fine) {
				media.addEventListener('pointermove', function (e) {
					var r = media.getBoundingClientRect();
					var px = (e.clientX - r.left) / r.width - 0.5, py = (e.clientY - r.top) / r.height - 0.5;
					tilt.style.transform = 'rotateY(' + (px * 14).toFixed(2) + 'deg) rotateX(' + (-py * 12).toFixed(2) + 'deg)';
				});
				media.addEventListener('pointerleave', function () { tilt.style.transform = ''; });
			}
			weather(tilt);
		}

		// Headline: ridge-line reveal + painted trail-blaze under the <em>.
		var h1 = $('h1', hero);
		if (h1) {
			splitRidge(h1);
			var em = $('em', h1);
			if (em) {
				var wrap = d.createElement('span');
				wrap.className = 'cw-blaze-wrap';
				wrap.setAttribute('aria-hidden', 'true');
				wrap.innerHTML = '<svg class="cw-blaze" viewBox="0 0 100 10" preserveAspectRatio="none"><path d="M1 6 C 18 2, 34 9, 52 5 S 84 3, 99 6"/></svg>';
				em.appendChild(wrap);
			}
			afterIntro(function () { playRidge(h1, 120); });
		}

		// Kit finder: compass spins while "plotting" the route.
		var finder = $('.trip-finder', hero);
		if (finder) {
			var spin = 0;
			finder.addEventListener('change', function () {
				spin += 360 + Math.round(rand(40, 200));
				finder.style.setProperty('--cw-spin', spin + 'deg');
				finder.classList.add('is-plotting');
				clearTimeout(finder.__t);
				finder.__t = setTimeout(function () { finder.classList.remove('is-plotting'); }, 1300);
			});
			finder.addEventListener('submit', function (e) {
				if (finder.__go) { return; }
				e.preventDefault();
				spin += 720;
				finder.style.setProperty('--cw-spin', spin + 'deg');
				finder.classList.add('is-plotting');
				var btn = $('button[type="submit"]', finder);
				if (btn) { btn.textContent = T.plotting || 'Plotting route…'; }
				setTimeout(function () { finder.__go = true; finder.submit(); }, 650);
			});
		}
	})();

	/* Weather on the hero photo: clear (sun flare), rain (streaks + splashes), snow. */
	function weather(host) {
		var c = d.createElement('canvas');
		c.className = 'cw-weather';
		c.setAttribute('aria-hidden', 'true');
		var img = $('img', host);
		if (img && img.nextSibling) { host.insertBefore(c, img.nextSibling); } else { host.appendChild(c); }

		var modes = ['clear', 'rain', 'snow'];
		var ui = d.createElement('div');
		ui.className = 'cw-weather-ui';
		ui.innerHTML = '<small>' + (T.weather || 'Test it in any weather') + '</small><div role="group" aria-label="' + (T.weather || 'Weather') + '">' +
			modes.map(function (m) { return '<button type="button" data-mode="' + m + '" aria-pressed="' + (m === 'clear') + '">' + (T[m] || m) + '</button>'; }).join('') + '</div>';
		host.appendChild(ui);

		var mode = 'clear', auto = true, alpha = { clear: 1, rain: 0, snow: 0 };
		var s = fitCanvas(c), wind = 0, windT = 0;
		var drops = [], flakes = [], splashes = [], i;
		for (i = 0; i < 150; i++) { drops.push({ x: Math.random(), y: Math.random(), v: rand(0.9, 1.4), l: rand(10, 22) }); }
		for (i = 0; i < 130; i++) { flakes.push({ x: Math.random(), y: Math.random(), r: rand(0.8, 2.8), v: rand(0.04, 0.12), p: rand(0, 6.28) }); }

		function setMode(m, user) {
			mode = m;
			if (user) { auto = false; }
			$$('button', ui).forEach(function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-mode') === m ? 'true' : 'false'); });
		}
		ui.addEventListener('click', function (e) { var b = e.target.closest('button[data-mode]'); if (b) { setMode(b.getAttribute('data-mode'), true); } });
		setInterval(function () { if (auto && !d.hidden) { setMode(modes[(modes.indexOf(mode) + 1) % modes.length]); } }, 5200);
		host.addEventListener('pointermove', function (e) { var r = host.getBoundingClientRect(); windT = ((e.clientX - r.left) / r.width - 0.5) * 2; });
		onResize(function () { s = fitCanvas(c); });

		loop(host, function (now, dt) {
			var ctx = s.ctx, W = s.w, H = s.h, k = dt / 16;
			wind = lerp(wind, windT, 0.03);
			modes.forEach(function (m) { alpha[m] = lerp(alpha[m], m === mode ? 1 : 0, 0.05 * k); });
			ctx.setTransform(DPR, 0, 0, DPR, 0, 0);
			ctx.clearRect(0, 0, W, H);

			if (alpha.clear > 0.01) {
				var sx = W * (0.78 + wind * 0.06), sy = H * 0.12;
				ctx.globalAlpha = alpha.clear;
				var g = ctx.createRadialGradient(sx, sy, 0, sx, sy, W * 0.55);
				g.addColorStop(0, 'rgba(255,236,190,.55)'); g.addColorStop(0.25, 'rgba(255,200,120,.18)'); g.addColorStop(1, 'rgba(255,200,120,0)');
				ctx.fillStyle = g; ctx.fillRect(0, 0, W, H);
				ctx.save(); ctx.translate(sx, sy); ctx.rotate(now * 0.00008);
				for (var r = 0; r < 10; r++) {
					ctx.rotate(Math.PI * 2 / 10);
					ctx.fillStyle = 'rgba(255,240,210,' + (0.05 + 0.03 * Math.sin(now * 0.001 + r)).toFixed(3) + ')';
					ctx.beginPath(); ctx.moveTo(0, 0); ctx.lineTo(W, -14); ctx.lineTo(W, 14); ctx.closePath(); ctx.fill();
				}
				ctx.restore();
				// lens ghosts along the flare axis
				[0.35, 0.55, 0.8].forEach(function (f, n) {
					var gx = lerp(sx, W - sx, f), gy = lerp(sy, H - sy, f);
					ctx.fillStyle = ['rgba(226,98,43,.12)', 'rgba(201,211,180,.14)', 'rgba(255,255,255,.1)'][n];
					ctx.beginPath(); ctx.arc(gx, gy, [18, 30, 12][n], 0, 6.283); ctx.fill();
				});
			}
			if (alpha.rain > 0.01) {
				ctx.globalAlpha = alpha.rain;
				ctx.fillStyle = 'rgba(16,28,36,.28)'; ctx.fillRect(0, 0, W, H);
				ctx.strokeStyle = 'rgba(210,225,235,.55)'; ctx.lineWidth = 1.1; ctx.beginPath();
				var slant = 0.25 + wind * 0.35;
				drops.forEach(function (p) {
					p.y += p.v * 0.022 * k; p.x += slant * p.v * 0.006 * k;
					if (p.y > 1) {
						if (Math.random() < 0.5) { splashes.push({ x: p.x * W, y: H * rand(0.82, 1), t: 0 }); }
						p.y = -0.05; p.x = Math.random() * 1.2 - 0.1;
					}
					var x = p.x * W, y = p.y * H;
					ctx.moveTo(x, y); ctx.lineTo(x - slant * p.l, y - p.l);
				});
				ctx.stroke();
				ctx.strokeStyle = 'rgba(220,235,245,.5)';
				splashes = splashes.filter(function (sp) {
					sp.t += dt; var q = sp.t / 380; if (q >= 1) { return false; }
					ctx.globalAlpha = alpha.rain * (1 - q);
					ctx.beginPath(); ctx.ellipse(sp.x, sp.y, 2 + q * 9, 1 + q * 2.5, 0, 0, 6.283); ctx.stroke();
					return true;
				});
				if (splashes.length > 80) { splashes.splice(0, splashes.length - 80); }
			}
			if (alpha.snow > 0.01) {
				ctx.globalAlpha = alpha.snow;
				ctx.fillStyle = 'rgba(225,235,245,.12)'; ctx.fillRect(0, 0, W, H);
				ctx.fillStyle = 'rgba(255,255,255,.92)';
				flakes.forEach(function (f) {
					f.y += f.v * 0.01 * k * (0.6 + f.r * 0.3);
					f.x += (Math.sin(now * 0.0012 + f.p) * 0.0008 + wind * 0.0012) * k;
					if (f.y > 1.02) { f.y = -0.02; f.x = Math.random(); }
					if (f.x > 1.02) { f.x = -0.02; } else if (f.x < -0.02) { f.x = 1.02; }
					ctx.beginPath(); ctx.arc(f.x * W, f.y * H, f.r, 0, 6.283); ctx.fill();
				});
			}
			ctx.globalAlpha = 1;
		}, 60);
	}

	/* ------------------------------------------------------------------
	 * 6. Page / section headings, generic reveals
	 * ------------------------------------------------------------------ */
	$$('.page-hero h1, .shop-hero h1').forEach(function (h) { afterIntro(function () { playRidge(h, 250); }); });
	$$('.section-head h2, .faq h2, .refuel h2').forEach(function (h) { splitRidge(h); reveal(h, null, null, function () { playRidge(h, 0); }); });

	var fogGroups = [
		'.section-head > div > p', '.section-head .text-link', '.section-head .eyebrow', '.bundle', '.list-card', '.quote', '.value', '.stat',
		'.faq details', '.faq > div:first-child', '.promo-card', '.refuel', '.rating-summary', '.trust-item', '.post-card',
		'.cw-price-card', '.cw-form', '.cw-order-result', '.term-seo', '.entry-content > *', '.newsletter__inner', '.footer-grid > div',
		'.cw-compare-empty', '.woocommerce-tabs', '.related.products > h2', '.cw-review-summary'
	];
	var isFlow = d.body.classList.contains('woocommerce-cart') || d.body.classList.contains('woocommerce-checkout');
	$$(fogGroups.join(',')).forEach(function (el) {
		if (el.closest('.cw-drawer') || (isFlow && el.closest('.entry-content'))) { return; }
		reveal(el, 'cw-fog', siblingIndex(el) % 6);
	});

	/* Product cards: switchback entrance + elevation rings */
	function prepCards(scope) {
		$$('ul.products > li.product, .cw-products > .cw-card', scope).forEach(function (card) {
			if (card.__cw) { return; }
			card.__cw = true;
			var idx = siblingIndex(card);
			reveal(card, 'cw-switch' + (idx % 2 ? ' cw-switch--r' : ''), idx % 4);
			if (fine) {
				var rings = d.createElement('span');
				rings.className = 'cw-rings';
				rings.setAttribute('aria-hidden', 'true');
				card.appendChild(rings);
			}
		});
	}
	prepCards(d);
	if (fine) {
		var ringRaf = 0, ringEv = null;
		d.addEventListener('pointermove', function (e) {
			ringEv = e;
			if (ringRaf) { return; }
			ringRaf = w.requestAnimationFrame(function () {
				ringRaf = 0;
				var card = ringEv.target.closest && ringEv.target.closest('li.product, .cw-card');
				if (!card) { return; }
				var r = card.querySelector('.cw-rings');
				if (!r) { return; }
				var b = r.getBoundingClientRect();
				r.style.setProperty('--mx', (ringEv.clientX - b.left).toFixed(0) + 'px');
				r.style.setProperty('--my', (ringEv.clientY - b.top).toFixed(0) + 'px');
			});
		}, { passive: true });
	}

	/* ------------------------------------------------------------------
	 * 7. Category tiles: orbit out of a single point + compass bezels
	 * ------------------------------------------------------------------ */
	(function () {
		var grid = $('.cat-grid');
		if (!grid) { return; }
		var cards = $$('.cat-card', grid);
		cards.forEach(function (card, i) {
			card.style.setProperty('--i', i);
			var b = svg('svg', { 'class': 'cw-bezel', viewBox: '0 0 100 100', 'aria-hidden': 'true' });
			b.appendChild(svg('circle', { cx: 50, cy: 50, r: 48.5, fill: 'none', stroke: 'currentColor', 'stroke-opacity': '.25', 'stroke-width': '.8' }));
			for (var a = 0; a < 360; a += 10) {
				if (a % 90 === 0) { continue; }
				var rad = a * Math.PI / 180, r1 = a % 30 === 0 ? 45.5 : 46.8;
				b.appendChild(svg('line', { x1: 50 + Math.sin(rad) * r1, y1: 50 - Math.cos(rad) * r1, x2: 50 + Math.sin(rad) * 48.5, y2: 50 - Math.cos(rad) * 48.5, stroke: 'currentColor', 'stroke-opacity': '.45', 'stroke-width': '.8' }));
			}
			['N', 'E', 'S', 'W'].forEach(function (l, k) {
				var rad2 = k * Math.PI / 2;
				var t = svg('text', { x: 50 + Math.sin(rad2) * 47, y: 50 - Math.cos(rad2) * 47, 'text-anchor': 'middle', 'dominant-baseline': 'central', 'font-size': '5.5' });
				t.textContent = l;
				b.appendChild(t);
			});
			card.appendChild(b);
		});
		function measure() {
			var g = grid.getBoundingClientRect(), gx = g.left + g.width / 2, gy = g.top + g.height / 2;
			cards.forEach(function (card) {
				var r = card.getBoundingClientRect();
				card.style.setProperty('--ox', (gx - (r.left + r.width / 2)).toFixed(0) + 'px');
				card.style.setProperty('--oy', (gy - (r.top + r.height / 2)).toFixed(0) + 'px');
			});
		}
		// Measure real positions first, then jump (without transition) to the collapsed state.
		measure();
		cards.forEach(function (card) { card.style.transition = 'none'; });
		grid.classList.add('is-pre');
		void grid.offsetWidth;
		cards.forEach(function (card) { card.style.transition = ''; });
		reveal(grid, null, null, function () { w.requestAnimationFrame(function () { grid.classList.remove('is-pre'); }); });
	})();

	/* ------------------------------------------------------------------
	 * 8. Night-hike headlamp mode for the bestseller grid
	 * ------------------------------------------------------------------ */
	(function () {
		var zone = $$('.section').filter(function (s) { return s.querySelector('.cw-products, ul.products'); })[0];
		if (!zone || !$('.section-head', zone)) { return; }
		zone.classList.add('cw-night-zone');
		var head = $('.section-head', zone);
		var btn = d.createElement('button');
		btn.type = 'button';
		btn.className = 'cw-night-btn';
		btn.setAttribute('aria-pressed', 'false');
		btn.innerHTML = '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M4.9 19.1 7 17M17 7l2.1-2.1"/></svg><span>' + (T.nightOff || 'Night hike') + '</span>';
		var link = $('.text-link', head);
		if (link) { head.insertBefore(btn, link); } else { head.appendChild(btn); }
		btn.addEventListener('click', function () {
			var on = !zone.classList.contains('is-night');
			zone.classList.toggle('is-night', on);
			btn.setAttribute('aria-pressed', on ? 'true' : 'false');
			$('span', btn).textContent = on ? (T.nightOn || 'Night hike: on') : (T.nightOff || 'Night hike');
		});
		zone.addEventListener('pointermove', function (e) {
			if (!zone.classList.contains('is-night')) { return; }
			var r = zone.getBoundingClientRect();
			zone.style.setProperty('--lx', (e.clientX - r.left).toFixed(0) + 'px');
			zone.style.setProperty('--ly', (e.clientY - r.top).toFixed(0) + 'px');
		});
	})();

	/* ------------------------------------------------------------------
	 * 9. Toss into the pack + carabiner badge
	 * ------------------------------------------------------------------ */
	function toss(img) {
		var target = $('.header-action--cart .icon') || $('.header-action--cart');
		if (!img || !target || !img.animate) { return; }
		var a = img.getBoundingClientRect(), b = target.getBoundingClientRect();
		if (!a.width) { return; }
		var clone = d.createElement('img');
		clone.src = img.currentSrc || img.src;
		clone.alt = '';
		clone.className = 'cw-toss';
		clone.style.cssText = 'left:' + a.left + 'px;top:' + a.top + 'px;width:' + a.width + 'px;height:' + a.height + 'px';
		d.body.appendChild(clone);
		var dx = b.left + b.width / 2 - (a.left + a.width / 2), dy = b.top + b.height / 2 - (a.top + a.height / 2);
		var arc = Math.min(260, 120 + Math.abs(dx) * 0.2), frames = [];
		for (var i = 0; i <= 16; i++) {
			var t = i / 16;
			frames.push({ transform: 'translate(' + (dx * t).toFixed(1) + 'px,' + (dy * t - arc * Math.sin(Math.PI * t)).toFixed(1) + 'px) scale(' + lerp(1, 0.1, Math.pow(t, 1.3)).toFixed(3) + ') rotate(' + (t * 420).toFixed(0) + 'deg)', opacity: t > 0.9 ? 1 - (t - 0.9) * 10 : 1 });
		}
		var anim = clone.animate(frames, { duration: 820, easing: 'cubic-bezier(.45,0,.25,1)' });
		anim.onfinish = function () {
			clone.parentNode.removeChild(clone);
			var cart = $('.header-action--cart');
			if (cart) { restartClass(cart, 'is-stuffed'); setTimeout(function () { cart.classList.remove('is-stuffed'); }, 750); }
		};
	}
	d.addEventListener('click', function (e) {
		var btn = e.target.closest('.ajax_add_to_cart');
		if (!btn) { return; }
		var img = null, card = btn.closest('li.product, .cw-card');
		if (card) { img = $('img', card); }
		var td = btn.closest('td');
		var table = btn.closest('table');
		if (!img && td && table && table.tHead) {
			var th = table.tHead.rows[0] && table.tHead.rows[0].cells[td.cellIndex];
			img = th ? $('img', th) : null;
		}
		toss(img);
	}, true);
	d.addEventListener('click', function (e) {
		var b = e.target.closest('.single_add_to_cart_button');
		if (b && !b.disabled) { restartClass(b, 'cw-clip'); }
	});
	(function () {
		var cart = $('.header-action--cart');
		if (!cart || !('MutationObserver' in w)) { return; }
		new MutationObserver(function (list) {
			list.forEach(function (m) {
				Array.prototype.forEach.call(m.addedNodes, function (n) {
					if (n.nodeType === 1 && n.classList.contains('cart-count')) { restartClass(n, 'cw-swing'); }
				});
			});
		}).observe(cart, { childList: true });
	})();

	/* ------------------------------------------------------------------
	 * 10. Promo cards: embers + balance scale
	 * ------------------------------------------------------------------ */
	(function () {
		var cards = $$('.promo-card');
		if (!cards.length) { return; }
		var fire = cards[0];
		var c = d.createElement('canvas');
		c.className = 'cw-embers';
		c.setAttribute('aria-hidden', 'true');
		fire.insertBefore(c, fire.firstChild.nextSibling);
		var s = fitCanvas(c), parts = [], hot = false, acc = 0;
		fire.addEventListener('pointerenter', function () { hot = true; });
		fire.addEventListener('pointerleave', function () { hot = false; });
		onResize(function () { s = fitCanvas(c); });
		loop(fire, function (now, dt) {
			var ctx = s.ctx;
			acc += dt * (hot ? 0.09 : 0.02);
			while (acc > 1) { acc -= 1; parts.push({ x: rand(0.05, 0.7) * s.w, y: s.h + 4, vx: rand(-12, 12), vy: rand(-90, -40), life: 0, max: rand(1600, 3400), r: rand(0.8, 2.4), h: rand(18, 42) }); }
			ctx.setTransform(DPR, 0, 0, DPR, 0, 0);
			ctx.clearRect(0, 0, s.w, s.h);
			parts = parts.filter(function (p) {
				p.life += dt;
				if (p.life > p.max) { return false; }
				var q = p.life / p.max;
				p.x += (p.vx + Math.sin(now * 0.004 + p.max) * 18) * dt / 1000;
				p.y += p.vy * dt / 1000;
				ctx.fillStyle = 'hsla(' + p.h + ',100%,' + (62 - q * 20) + '%,' + (1 - q).toFixed(2) + ')';
				ctx.shadowColor = 'rgba(255,140,40,.9)';
				ctx.shadowBlur = 8;
				ctx.beginPath(); ctx.arc(p.x, p.y, p.r * (1 - q * 0.5), 0, 6.283); ctx.fill();
				return true;
			});
			ctx.shadowBlur = 0;
		}, 60);

		if (cards[1]) {
			var sc = d.createElement('div');
			sc.innerHTML = '<svg class="cw-scale" viewBox="0 0 92 70" aria-hidden="true"><path d="M46 10v50M30 64h32" stroke="currentColor" stroke-width="3" stroke-linecap="round" fill="none"/><g class="cw-scale__beam"><path d="M10 20h72" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></g><g class="cw-scale__pan cw-scale__pan--l"><path d="M10 20 3 38h14Z" fill="rgba(255,255,255,.15)" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></g><g class="cw-scale__pan cw-scale__pan--r"><path d="M82 20 75 38h14Z" fill="rgba(255,255,255,.15)" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></g><circle cx="46" cy="9" r="4" fill="#e2622b"/></svg>';
			cards[1].appendChild(sc.firstChild);
		}
	})();

	/* ------------------------------------------------------------------
	 * 11. Bundles: pack items one by one
	 * ------------------------------------------------------------------ */
	$$('.bundle').forEach(function (bundle) {
		var items = $$('.bundle__list li', bundle);
		var foot = $('.bundle__foot', bundle);
		if (!items.length || !foot) { return; }
		var meter = d.createElement('div');
		meter.className = 'cw-pack-meter';
		meter.innerHTML = '<span><span>' + (T.packed || 'Packed') + '</span><b>0%</b></span><i></i>';
		foot.parentNode.insertBefore(meter, foot);
		var label = $('b', meter);
		var prev = bundle.__cwIn;
		bundle.__cwIn = function (el) {
			if (prev) { prev(el); }
			items.forEach(function (li, i) {
				setTimeout(function () {
					li.classList.add('is-packed');
					var pct = Math.round((i + 1) / items.length * 100);
					meter.style.setProperty('--fill', pct + '%');
					label.textContent = pct + '%';
					if (i === items.length - 1) { bundle.classList.add('is-packed-all'); }
				}, 500 + i * 300);
			});
		};
	});

	/* ------------------------------------------------------------------
	 * 12. Comparison tables: blaze rows + weight bars
	 * ------------------------------------------------------------------ */
	$$('.compare-mini, .cw-compare-table').forEach(function (table) {
		$$('tr', table).forEach(function (tr, i) { tr.style.setProperty('--i', i); });
		$$('tbody tr', table).forEach(function (tr) {
			var th = $('th', tr);
			if (!th || !/weight/i.test(th.textContent)) { return; }
			var cells = $$('td', tr), grams = cells.map(function (td) {
				var m = td.textContent.replace(',', '.').match(/([\d.]+)\s*(kg|g)\b/i);
				return m ? parseFloat(m[1]) * (m[2].toLowerCase() === 'kg' ? 1000 : 1) : 0;
			});
			var max = Math.max.apply(null, grams);
			if (!max) { return; }
			cells.forEach(function (td, k) {
				if (!grams[k]) { return; }
				var bar = d.createElement('span');
				bar.className = 'cw-wbar';
				bar.setAttribute('aria-hidden', 'true');
				bar.style.setProperty('--w', Math.max(6, grams[k] / max * 100).toFixed(0) + '%');
				td.appendChild(bar);
			});
		});
		reveal(table, 'cw-blaze-rows');
	});

	/* ------------------------------------------------------------------
	 * 13. Field notes: develop photos
	 * ------------------------------------------------------------------ */
	$$('.list-card').forEach(function (card) {
		$$('.list-card__stack img', card).forEach(function (img, j) { img.style.setProperty('--j', j); });
	});

	/* ------------------------------------------------------------------
	 * 14. Reviews: gauge, river bars, igniting stars
	 * ------------------------------------------------------------------ */
	function countUp(el, to, decimals, dur, suffix, prefix, comma) {
		var t0 = w.performance.now();
		(function step(now) {
			var p = clamp((now - t0) / dur, 0, 1), v = to * easeOut(p);
			var txt = v.toFixed(decimals);
			if (comma) { txt = Number(txt).toLocaleString(undefined, { minimumFractionDigits: decimals, maximumFractionDigits: decimals }); }
			el.textContent = (prefix || '') + txt + (suffix || '');
			if (p < 1) { w.requestAnimationFrame(step); }
		})(t0);
	}
	$$('.rating-summary').forEach(function (box) {
		var big = $('.big', box);
		var value = big ? parseFloat(big.textContent.replace(',', '.')) : NaN;
		$$('.rating-bar__fill', box).forEach(function (f, i) { f.style.setProperty('--w', f.style.width || '0%'); f.style.setProperty('--i', i); });
		if (big && !isNaN(value)) {
			var holder = d.createElement('div');
			holder.innerHTML = '<svg class="cw-gauge" viewBox="0 0 150 84" aria-hidden="true"><path class="cw-gauge__track" d="M10 75 A65 65 0 0 1 140 75"/><path class="cw-gauge__fill" d="M10 75 A65 65 0 0 1 140 75"/><g class="cw-gauge__needle"><path d="M75 75 L75 22" stroke="#1b211e" stroke-width="3" stroke-linecap="round"/><circle cx="75" cy="75" r="6" fill="#1b211e"/></g></svg>';
			var gauge = holder.firstChild;
			box.insertBefore(gauge, big);
			var prev = box.__cwIn;
			box.__cwIn = function (el) {
				if (prev) { prev(el); }
				var frac = clamp(value / 5, 0, 1);
				$('.cw-gauge__fill', gauge).style.strokeDashoffset = (205 * (1 - frac)).toFixed(1);
				$('.cw-gauge__needle', gauge).style.transform = 'rotate(' + (-90 + 180 * frac).toFixed(1) + 'deg)';
				countUp(big, value, 1, 1600);
			};
		}
	});
	$$('.quote .stars, .rating-summary .stars').forEach(function (st) {
		var chars = Array.from ? Array.from(st.textContent) : st.textContent.split('');
		st.textContent = '';
		chars.forEach(function (ch, k) {
			var sp = d.createElement('span');
			sp.className = 'cw-star';
			sp.style.setProperty('--s', k);
			sp.textContent = ch;
			st.appendChild(sp);
		});
	});

	/* ------------------------------------------------------------------
	 * 15. Values + stats
	 * ------------------------------------------------------------------ */
	$$('.stat').forEach(function (stat) {
		var strong = $('strong', stat);
		if (!strong) { return; }
		var m = strong.textContent.match(/^([^\d]*)([\d,]+(?:\.\d+)?)(.*)$/);
		var sp = svg('svg', { 'class': 'cw-spark', viewBox: '0 0 220 32', preserveAspectRatio: 'none', 'aria-hidden': 'true' });
		var dd = '', seed = rand(0, 50), last = [0, 0];
		for (var i = 0; i <= 22; i++) {
			var x = i * 10, y = 28 - i * 1.05 - 6 * (0.5 + noise3(i * 0.45, seed, 0.3));
			dd += (i ? 'L' : 'M') + x + ' ' + clamp(y, 3, 30).toFixed(1);
			last = [x, clamp(y, 3, 30)];
		}
		sp.appendChild(svg('path', { d: dd }));
		sp.appendChild(svg('circle', { cx: last[0], cy: last[1], r: 3.5 }));
		stat.appendChild(sp);
		if (m) {
			var num = parseFloat(m[2].replace(/,/g, '')), dec = (m[2].split('.')[1] || '').length;
			strong.textContent = m[1] + '0' + m[3];
			var prev = stat.__cwIn;
			stat.__cwIn = function (el) { if (prev) { prev(el); } countUp(strong, num, dec, 1800, m[3], m[1], m[2].indexOf(',') !== -1); };
		}
	});

	/* FAQ: animated open/close */
	$$('.faq details, .entry-content details').forEach(function (det) {
		var sum = $('summary', det);
		if (!sum || !det.animate) { return; }
		sum.addEventListener('click', function (e) {
			e.preventDefault();
			if (det.__anim) { det.__anim.cancel(); }
			var start = det.offsetHeight;
			det.style.overflow = 'hidden';
			if (!det.open) {
				det.open = true;
				var end = det.offsetHeight;
				det.__anim = det.animate({ height: [start + 'px', end + 'px'] }, { duration: 420, easing: 'cubic-bezier(.2,.8,.2,1)' });
			} else {
				var endC = sum.offsetHeight;
				det.__anim = det.animate({ height: [start + 'px', endC + 'px'] }, { duration: 320, easing: 'ease-in' });
				det.__anim.onfinish = function () { det.open = false; };
			}
			det.__anim.addEventListener('finish', function () { det.style.overflow = ''; det.__anim = null; });
		});
	});

	/* ------------------------------------------------------------------
	 * 16. Newsletter starfield with shooting stars
	 * ------------------------------------------------------------------ */
	(function () {
		var box = $('.newsletter');
		if (!box) { return; }
		var c = d.createElement('canvas');
		c.className = 'cw-stars';
		c.setAttribute('aria-hidden', 'true');
		box.appendChild(c);
		var s = fitCanvas(c), stars = [], shots = [], mx = 0, my = 0, nextShot = 0;
		for (var i = 0; i < 180; i++) { stars.push({ x: Math.random(), y: Math.random(), r: rand(0.3, 1.6), z: rand(0.2, 1), p: rand(0, 6.28) }); }
		box.addEventListener('pointermove', function (e) { var r = box.getBoundingClientRect(); mx = (e.clientX - r.left) / r.width - 0.5; my = (e.clientY - r.top) / r.height - 0.5; });
		onResize(function () { s = fitCanvas(c); });
		function shoot(burst) {
			var n = burst ? 5 : 1;
			for (var k = 0; k < n; k++) { shots.push({ x: rand(0.1, 0.8) * s.w, y: rand(0, 0.4) * s.h, vx: rand(500, 800), vy: rand(160, 300), life: 0, max: rand(700, 1100) }); }
		}
		loop(box, function (now, dt) {
			var ctx = s.ctx;
			ctx.setTransform(DPR, 0, 0, DPR, 0, 0);
			ctx.clearRect(0, 0, s.w, s.h);
			stars.forEach(function (st) {
				var a = 0.35 + 0.65 * (0.5 + 0.5 * Math.sin(now * 0.0016 * st.z + st.p));
				ctx.fillStyle = 'rgba(243,237,225,' + (a * st.z).toFixed(3) + ')';
				ctx.beginPath(); ctx.arc(st.x * s.w - mx * 24 * st.z, st.y * s.h - my * 16 * st.z, st.r, 0, 6.283); ctx.fill();
			});
			if (now > nextShot) { shoot(false); nextShot = now + rand(2500, 5500); }
			shots = shots.filter(function (sh) {
				sh.life += dt; if (sh.life > sh.max) { return false; }
				sh.x += sh.vx * dt / 1000; sh.y += sh.vy * dt / 1000;
				var q = sh.life / sh.max, g = ctx.createLinearGradient(sh.x, sh.y, sh.x - sh.vx * 0.18, sh.y - sh.vy * 0.18);
				g.addColorStop(0, 'rgba(255,240,210,' + (1 - q).toFixed(2) + ')'); g.addColorStop(1, 'rgba(255,240,210,0)');
				ctx.strokeStyle = g; ctx.lineWidth = 2; ctx.beginPath(); ctx.moveTo(sh.x, sh.y); ctx.lineTo(sh.x - sh.vx * 0.18, sh.y - sh.vy * 0.18); ctx.stroke();
				return true;
			});
		}, 60);
		var form = $('.newsletter-form', box);
		if (form) {
			form.addEventListener('submit', function (e) {
				if (form.__go) { return; }
				e.preventDefault();
				form.classList.add('is-launching');
				shoot(true);
				setTimeout(function () { form.__go = true; form.submit(); }, 420);
			});
		}
	})();

	/* ------------------------------------------------------------------
	 * 17. Cursor footprints + click cairns
	 * ------------------------------------------------------------------ */
	if (fine) {
		(function () {
			var pool = [], idx = 0, lx = null, ly = null, acc = 0, side = 1;
			for (var i = 0; i < 22; i++) { var s = d.createElement('span'); s.className = 'cw-step'; s.setAttribute('aria-hidden', 'true'); d.body.appendChild(s); pool.push(s); }
			d.addEventListener('pointermove', function (e) {
				if (e.pointerType !== 'mouse') { return; }
				if (lx === null) { lx = e.clientX; ly = e.clientY; return; }
				var dx = e.clientX - lx, dy = e.clientY - ly, dist = Math.hypot(dx, dy);
				acc += dist; lx = e.clientX; ly = e.clientY;
				if (acc < 34 || dist < 0.5) { return; }
				acc = 0; side = -side;
				var ang = Math.atan2(dy, dx), nx = -Math.sin(ang) * 6 * side, ny = Math.cos(ang) * 6 * side;
				var el = pool[idx++ % pool.length];
				el.style.transform = 'translate(' + (e.clientX + nx + 12).toFixed(0) + 'px,' + (e.clientY + ny + 16).toFixed(0) + 'px) rotate(' + (ang * 180 / Math.PI + 90).toFixed(0) + 'deg)';
				restartClass(el, 'is-on');
			}, { passive: true });
			d.addEventListener('pointerdown', function (e) {
				if (e.pointerType !== 'mouse' || e.target.closest('a,button,input,select,textarea,label,summary,[role="button"],canvas,.cw-drawer')) { return; }
				var c = d.createElement('span');
				c.className = 'cw-pop-cairn';
				c.setAttribute('aria-hidden', 'true');
				c.innerHTML = '<i></i><i></i><i></i>';
				c.style.left = e.clientX + 'px';
				c.style.top = e.clientY + 'px';
				d.body.appendChild(c);
				setTimeout(function () { c.classList.add('is-out'); }, 750);
				setTimeout(function () { if (c.parentNode) { c.parentNode.removeChild(c); } }, 1300);
			});
		})();
	}

	/* ------------------------------------------------------------------
	 * 18. Small widgets: chip stagger, number flips, timeline
	 * ------------------------------------------------------------------ */
	$$('.subcat-chips .chip, .cw-spec-chips li, .cw-timeline li').forEach(function (el) { el.style.setProperty('--i', siblingIndex(el)); });
	if ('MutationObserver' in w) {
		$$('[data-cw-count], [data-cw-estimate]').forEach(function (el) {
			new MutationObserver(function () { restartClass(el, 'cw-flip'); }).observe(el, { childList: true, characterData: true, subtree: true });
		});
	}

	// Products added later by AJAX (filters/blocks/infinite scroll plugins).
	if ('MutationObserver' in w) {
		var shopRoot = $('.shop-main') || $('.site-main'), prepQueued = false;
		if (shopRoot) {
			new MutationObserver(function () {
				if (prepQueued) { return; }
				prepQueued = true;
				w.requestAnimationFrame(function () { prepQueued = false; prepCards(shopRoot); });
			}).observe(shopRoot, { childList: true, subtree: true });
		}
	}
})();
