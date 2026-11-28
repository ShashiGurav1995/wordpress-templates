/**
 * Seedlark Motion engine.
 *
 * Runs only when <html> has .sl-motion (set by the boot script in header.php). Respects
 * prefers-reduced-motion and the footer "Pause animations" toggle, pauses canvas/marquee
 * loops off-screen, and degrades to the static theme if anything here fails.
 */
(function () {
	'use strict';

	var d = document;
	var w = window;
	var html = d.documentElement;
	var data = w.SeedlarkData || {};
	var t = data.i18n || {};
	var each = function (sel, fn, root) { Array.prototype.forEach.call((root || d).querySelectorAll(sel), fn); };
	var stoppers = [];
	function stopAll() { stoppers.forEach(function (fn) { try { fn(); } catch (e) { /* ignore */ } }); stoppers = []; }

	/* ---------- Pause / play toggle (always wired, even when motion is off) ---------- */
	each('.sl-motion-toggle', function (btn) {
		btn.setAttribute('aria-pressed', html.classList.contains('sl-motion') ? 'false' : 'true');
		btn.addEventListener('click', function () {
			if (html.classList.contains('sl-motion')) {
				try { w.localStorage.setItem('seedlarkMotion', 'off'); } catch (e) { /* storage unavailable */ }
				stopAll();
				html.classList.remove('sl-motion', 'sl-intro', 'sl-has-cursor', 'sl-header-hidden');
				html.classList.add('sl-motion-off');
				btn.setAttribute('aria-pressed', 'true');
			} else {
				try { w.localStorage.removeItem('seedlarkMotion'); } catch (e) { /* storage unavailable */ }
				w.location.reload();
			}
		});
	});

	if (!html.classList.contains('sl-motion')) { return; }
	w.SeedlarkMotion = true;

	var finePointer = w.matchMedia && w.matchMedia('(pointer: fine)').matches;
	var d0 = parseFloat(getComputedStyle(html).getPropertyValue('--sl-d0')) || 0;

	/* ---------- Germination intro: click to skip ---------- */
	var germ = d.querySelector('.sl-germinate');
	if (germ && html.classList.contains('sl-intro')) {
		germ.addEventListener('click', function () { html.classList.remove('sl-intro'); });
	}

	/* ---------- Text splitting ---------- */
	function splitWords(el) {
		var idx = 0;
		(function walk(node) {
			Array.prototype.slice.call(node.childNodes).forEach(function (child) {
				if (child.nodeType === 3) {
					var frag = d.createDocumentFragment();
					child.textContent.split(/(\s+)/).forEach(function (part) {
						if (!part) { return; }
						if (/^\s+$/.test(part)) { frag.appendChild(d.createTextNode(part)); return; }
						var outer = d.createElement('span');
						var inner = d.createElement('span');
						outer.className = 'sl-w';
						inner.className = 'sl-w__in';
						inner.style.setProperty('--i', idx++);
						inner.textContent = part;
						outer.appendChild(inner);
						frag.appendChild(outer);
					});
					node.replaceChild(frag, child);
				} else if (child.nodeType === 1 && child.tagName !== 'BR' && child.tagName !== 'svg') {
					walk(child);
				}
			});
		})(el);
	}

	var heroTitle = d.querySelector('.sl-hero h1');
	if (heroTitle) {
		splitWords(heroTitle);
		var em = heroTitle.querySelector('em');
		if (em) {
			em.insertAdjacentHTML('beforeend', '<svg class="sl-underline" viewBox="0 0 300 20" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M4 14C60 4 120 18 180 8s90 2 112 5"/></svg>');
		}
	}
	each('.sl-page-hero h1, .sl-shop .page-title, .single-product .product_title', splitWords);

	var eyebrow = d.querySelector('.sl-hero .sl-eyebrow');
	if (eyebrow) {
		var text = eyebrow.textContent;
		eyebrow.setAttribute('aria-label', text);
		eyebrow.textContent = '';
		text.split('').forEach(function (ch, i) {
			var s = d.createElement('span');
			s.className = 'sl-ch';
			s.setAttribute('aria-hidden', 'true');
			s.style.setProperty('--i', i);
			s.textContent = ch;
			eyebrow.appendChild(s);
		});
		eyebrow.classList.add('is-typing');
		w.setTimeout(function () { eyebrow.classList.remove('is-typing'); }, (d0 + 0.1) * 1000 + text.length * 28 + 1400);
	}

	/* Stagger indexes for CSS-driven cascades */
	each('.sl-trust-pills li, .sl-nav li, .sl-chip', function (el, i) { el.style.setProperty('--i', i); });
	each('.sl-filters .sl-filter-group, .sl-filters .sl-filters__actions', function (el, i) { el.style.setProperty('--i', i); });
	each('.sl-hero__actions .sl-btn', function (btn) {
		btn.addEventListener('animationend', function () { btn.classList.add('is-popped'); });
	});

	/* ---------- Reveal choreography ---------- */
	var revealMap = [
		['.sl-section-head, .woocommerce-products-header', 'mask'],
		['.sl-cat-tile', 'sprout'],
		['.sl-goal', 'deal'],
		['ul.products > li.product', 'pop'],
		['.sl-stat', 'pop'],
		['.sl-list-card', 'unfold'],
		['.sl-maker', 'drop'],
		['.sl-post-card, .woocommerce-product-gallery', 'iris'],
		['.sl-newsletter', 'wipe'],
		['.sl-table-wrap', 'curtain'],
		['.sl-review, .sl-review-summary, .single-product div.product > .summary', 'blur'],
		['.sl-plan', 'flip'],
		['.sl-steps li, .sl-faq details, .sl-aside-card .sl-checklist li', 'slide'],
		['.sl-aside-card, .sl-booking, .sl-order-tracking-card, .sl-product-trust, .woocommerce-tabs', 'swing']
	];
	var keep = { progress: true };

	function reveal(el) {
		if (el.classList.contains('is-in')) { return; }
		el.classList.add('is-in');
		var type = el.getAttribute('data-sl-reveal');
		if (keep[type]) { return; }
		var i = parseFloat(el.style.getPropertyValue('--sl-i')) || 0;
		/* Hand the element back to its normal hover/transition styles once the entrance is done. */
		w.setTimeout(function () {
			el.removeAttribute('data-sl-reveal');
			el.classList.remove('is-in');
			el.style.removeProperty('--sl-i');
		}, 1300 + i * 80);
	}

	var io = ('IntersectionObserver' in w) ? new IntersectionObserver(function (entries) {
		entries.forEach(function (entry) {
			if (!entry.isIntersecting) { return; }
			io.unobserve(entry.target);
			if (entry.target.__slOnIn) { entry.target.__slOnIn(); } else { reveal(entry.target); }
		});
	}, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' }) : null;

	function watch(el, onIn) {
		if (onIn) { el.__slOnIn = onIn; }
		if (io) { io.observe(el); } else if (onIn) { onIn(); } else { reveal(el); }
	}

	revealMap.forEach(function (pair) {
		each(pair[0], function (el) {
			if (el.hasAttribute('data-sl-reveal') || el.closest('.sl-hero')) { return; }
			var parent = el.parentNode;
			parent.__slCount = (parent.__slCount || 0) + 1;
			el.setAttribute('data-sl-reveal', pair[1]);
			el.style.setProperty('--sl-i', Math.min(parent.__slCount - 1, 8));
			watch(el);
		});
	});

	/* ---------- Odometer counters ---------- */
	each('[data-odometer]', function (el) {
		var original = el.textContent.trim();
		var wrap = d.createElement('span');
		var strips = [];
		var col = 0;
		wrap.className = 'sl-odo';
		wrap.setAttribute('aria-hidden', 'true');
		original.split('').forEach(function (ch) {
			if (/\d/.test(ch)) {
				var c = d.createElement('span');
				var strip = d.createElement('span');
				c.className = 'sl-odo__col';
				strip.className = 'sl-odo__strip';
				strip.style.setProperty('--c', col++);
				strip.setAttribute('data-digit', ch);
				for (var k = 0; k < 20; k++) {
					var n = d.createElement('span');
					n.textContent = String(k % 10);
					strip.appendChild(n);
				}
				c.appendChild(strip);
				wrap.appendChild(c);
				strips.push(strip);
			} else {
				var s = d.createElement('span');
				s.textContent = ch;
				wrap.appendChild(s);
			}
		});
		el.setAttribute('aria-label', original);
		el.textContent = '';
		el.appendChild(wrap);
		watch(el, function () {
			strips.forEach(function (strip) {
				strip.style.transform = 'translateY(' + (-(10 + parseInt(strip.getAttribute('data-digit'), 10)) * 1.1).toFixed(2) + 'em)';
			});
		});
		stoppers.push(function () { el.textContent = original; });
	});

	/* ---------- Stars fill when seen ---------- */
	each('.sl-stars', function (el) { watch(el, function () { el.classList.add('is-filled'); }); });

	/* ---------- Order tracker: truck drives to the current step ---------- */
	each('.sl-progress', function (ol) {
		var step = 0;
		each('li', function (li, i) {
			li.style.setProperty('--i', i);
			if (li.classList.contains('is-current')) { step = i; }
		}, ol);
		ol.style.setProperty('--sl-step', step);
		ol.setAttribute('data-sl-reveal', 'progress');
		watch(ol);
	});

	/* ---------- Scroll: vine progress, smart header, hero depth ---------- */
	var vineBar = d.querySelector('.sl-vine__bar');
	var header = d.querySelector('.sl-header');
	var heroArt = d.querySelector('.sl-hero__art');
	var lastY = w.pageYOffset;
	var velocity = 0;
	var ticking = false;

	function onScroll() {
		if (!ticking) { ticking = true; w.requestAnimationFrame(updateScroll); }
	}
	function updateScroll() {
		ticking = false;
		var y = w.pageYOffset;
		var max = d.documentElement.scrollHeight - w.innerHeight;
		if (vineBar) {
			vineBar.style.width = (max > 0 ? Math.min(100, (y / max) * 100) : 0).toFixed(2) + '%';
			vineBar.style.setProperty('--sl-tip', ((y * 0.5) % 360).toFixed(1) + 'deg');
		}
		if (header) {
			header.classList.toggle('is-scrolled', y > 20);
			var busy = d.querySelector('.sl-nav.is-open, .sl-filters.is-open') || header.contains(d.activeElement);
			html.classList.toggle('sl-header-hidden', y > lastY && y > 280 && !busy);
		}
		if (heroArt && y < w.innerHeight * 1.2) {
			heroArt.style.transform = 'translate3d(0,' + (y * 0.12).toFixed(1) + 'px,0)';
		}
		velocity = y - lastY;
		lastY = y;
	}
	w.addEventListener('scroll', onScroll, { passive: true });
	if (header) { header.addEventListener('focusin', function () { html.classList.remove('sl-header-hidden'); }); }
	updateScroll();
	stoppers.push(function () {
		w.removeEventListener('scroll', onScroll);
		if (heroArt) { heroArt.style.transform = ''; }
	});

	/* ---------- Mouse-depth parallax on the hero garden ---------- */
	var hero = d.querySelector('.sl-hero');
	if (hero && heroArt && finePointer) {
		var layers = heroArt.querySelectorAll('.sl-layer');
		var onMove = function (e) {
			var nx = e.clientX / w.innerWidth - 0.5;
			var ny = e.clientY / w.innerHeight - 0.5;
			Array.prototype.forEach.call(layers, function (layer) {
				var depth = parseFloat(layer.getAttribute('data-depth')) || 0;
				layer.style.transform = 'translate(' + (-nx * depth * 70).toFixed(1) + 'px,' + (-ny * depth * 40).toFixed(1) + 'px)';
			});
		};
		hero.addEventListener('mousemove', onMove);
		stoppers.push(function () { hero.removeEventListener('mousemove', onMove); });
	}

	/* ---------- Velocity marquee ---------- */
	each('.sl-marquee', function (marquee) {
		var tracks = marquee.querySelectorAll('.sl-marquee__track');
		var pos = [];
		var boost = 0;
		var raf = 0;
		var hover = false;
		function frame() {
			boost = Math.max(boost * 0.94, Math.min(9, Math.abs(velocity) * 0.18));
			velocity *= 0.6;
			Array.prototype.forEach.call(tracks, function (track, i) {
				var half = track.scrollWidth / 2;
				var dir = i % 2 ? 1 : -1;
				if (pos[i] === undefined) { pos[i] = dir > 0 ? -half : 0; }
				pos[i] += dir * ((hover ? 0.15 : 0.7) + boost);
				if (pos[i] <= -half) { pos[i] += half; }
				if (pos[i] > 0) { pos[i] -= half; }
				track.style.transform = 'translate3d(' + pos[i].toFixed(2) + 'px,0,0)';
			});
			raf = w.requestAnimationFrame(frame);
		}
		marquee.addEventListener('mouseenter', function () { hover = true; });
		marquee.addEventListener('mouseleave', function () { hover = false; });
		var mio = 'IntersectionObserver' in w ? new IntersectionObserver(function (entries) {
			if (entries[0].isIntersecting) { if (!raf) { raf = w.requestAnimationFrame(frame); } } else { w.cancelAnimationFrame(raf); raf = 0; }
		}) : null;
		if (mio) { mio.observe(marquee); } else { raf = w.requestAnimationFrame(frame); }
		stoppers.push(function () {
			w.cancelAnimationFrame(raf);
			if (mio) { mio.disconnect(); }
			Array.prototype.forEach.call(tracks, function (track) { track.style.transform = ''; });
		});
	});

	/* ---------- Canvas particles: pollen (hero, cursor-repelled) and falling leaves ---------- */
	each('[data-particles]', function (section) {
		var mode = section.getAttribute('data-particles');
		var canvas = d.createElement('canvas');
		var ctx = canvas.getContext && canvas.getContext('2d');
		if (!ctx) { return; }
		canvas.className = 'sl-particles-canvas';
		canvas.setAttribute('aria-hidden', 'true');
		if (getComputedStyle(section).position === 'static') { section.style.position = 'relative'; }
		section.insertBefore(canvas, section.firstChild);

		var dpr = Math.min(2, w.devicePixelRatio || 1);
		var W = 0, H = 0, parts = [], raf = 0, mouse = { x: -999, y: -999 };
		var leafColors = ['rgba(125,185,85,.75)', 'rgba(168,211,127,.7)', 'rgba(244,199,107,.7)', 'rgba(217,87,59,.55)'];

		function resize() {
			W = section.offsetWidth;
			H = section.offsetHeight;
			canvas.width = W * dpr;
			canvas.height = H * dpr;
			ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
		}
		function make(initial) {
			var leaf = mode === 'leaves';
			return {
				x: Math.random() * W,
				y: initial ? Math.random() * H : (leaf ? -20 : H + 10),
				r: leaf ? 5 + Math.random() * 6 : 1 + Math.random() * 2.4,
				vx: (Math.random() - 0.5) * 0.4,
				vy: leaf ? 0.35 + Math.random() * 0.7 : -(0.15 + Math.random() * 0.4),
				a: Math.random() * Math.PI * 2,
				va: (Math.random() - 0.5) * 0.04,
				ph: Math.random() * Math.PI * 2,
				c: leafColors[Math.floor(Math.random() * leafColors.length)]
			};
		}
		function seed() {
			resize();
			var count = mode === 'leaves' ? 16 : 46;
			if (W < 640) { count = Math.round(count * 0.5); }
			parts = [];
			for (var i = 0; i < count; i++) { parts.push(make(true)); }
		}
		function frame() {
			ctx.clearRect(0, 0, W, H);
			parts.forEach(function (p, i) {
				p.ph += 0.02;
				p.a += p.va;
				p.x += p.vx + Math.sin(p.ph) * (mode === 'leaves' ? 0.8 : 0.25);
				p.y += p.vy;
				if (mode !== 'leaves') {
					var dx = p.x - mouse.x, dy = p.y - mouse.y, dist = Math.sqrt(dx * dx + dy * dy);
					if (dist < 100 && dist > 0) { p.x += (dx / dist) * (100 - dist) * 0.06; p.y += (dy / dist) * (100 - dist) * 0.06; }
				}
				if (p.y < -30 || p.y > H + 30 || p.x < -30 || p.x > W + 30) { parts[i] = make(false); return; }
				ctx.save();
				ctx.translate(p.x, p.y);
				if (mode === 'leaves') {
					ctx.rotate(p.a);
					ctx.fillStyle = p.c;
					ctx.beginPath();
					ctx.ellipse(0, 0, p.r, p.r * 0.45, 0, 0, Math.PI * 2);
					ctx.fill();
					ctx.strokeStyle = 'rgba(31,59,45,.35)';
					ctx.lineWidth = 0.8;
					ctx.beginPath();
					ctx.moveTo(-p.r, 0);
					ctx.lineTo(p.r, 0);
					ctx.stroke();
				} else {
					var alpha = 0.35 + Math.sin(p.ph * 2) * 0.3;
					ctx.fillStyle = 'rgba(224,163,37,' + alpha.toFixed(2) + ')';
					ctx.shadowColor = 'rgba(244,199,107,.9)';
					ctx.shadowBlur = 8;
					ctx.beginPath();
					ctx.arc(0, 0, p.r, 0, Math.PI * 2);
					ctx.fill();
				}
				ctx.restore();
			});
			raf = w.requestAnimationFrame(frame);
		}
		var onMove = function (e) {
			var b = canvas.getBoundingClientRect();
			mouse.x = e.clientX - b.left;
			mouse.y = e.clientY - b.top;
		};
		var onLeave = function () { mouse.x = mouse.y = -999; };
		section.addEventListener('mousemove', onMove);
		section.addEventListener('mouseleave', onLeave);
		w.addEventListener('resize', resize);
		seed();
		var pio = 'IntersectionObserver' in w ? new IntersectionObserver(function (entries) {
			if (entries[0].isIntersecting) { if (!raf) { raf = w.requestAnimationFrame(frame); } } else { w.cancelAnimationFrame(raf); raf = 0; }
		}) : null;
		if (pio) { pio.observe(section); } else { raf = w.requestAnimationFrame(frame); }
		stoppers.push(function () {
			w.cancelAnimationFrame(raf);
			if (pio) { pio.disconnect(); }
			w.removeEventListener('resize', resize);
			section.removeEventListener('mousemove', onMove);
			canvas.remove();
		});
	});

	/* ---------- Spotlight cards ---------- */
	each('.sl-card, .sl-goal, .sl-list-card, .sl-plan, .sl-maker, .sl-cat-tile, .sl-post-card, .sl-review', function (el) { el.classList.add('sl-spot'); });
	d.addEventListener('pointermove', function (e) {
		var spot = e.target.closest && e.target.closest('.sl-spot');
		if (!spot) { return; }
		var b = spot.getBoundingClientRect();
		spot.style.setProperty('--mx', (e.clientX - b.left) + 'px');
		spot.style.setProperty('--my', (e.clientY - b.top) + 'px');
	}, { passive: true });

	/* ---------- Liquid-fill origin + magnetic buttons ---------- */
	d.addEventListener('mouseover', function (e) {
		var btn = e.target.closest && e.target.closest('.sl-btn, .button');
		if (!btn || btn.contains(e.relatedTarget)) { return; }
		var b = btn.getBoundingClientRect();
		btn.style.setProperty('--bx', (e.clientX - b.left) + 'px');
		btn.style.setProperty('--by', (e.clientY - b.top) + 'px');
	});
	if (finePointer) {
		each('.sl-btn', function (btn) {
			btn.classList.add('is-magnetic');
			btn.addEventListener('mousemove', function (e) {
				var b = btn.getBoundingClientRect();
				var x = e.clientX - b.left, y = e.clientY - b.top;
				btn.style.transform = 'translate(' + ((x - b.width / 2) * 0.22).toFixed(1) + 'px,' + ((y - b.height / 2) * 0.35).toFixed(1) + 'px)';
			});
			btn.addEventListener('mouseleave', function () { btn.style.transform = ''; });
		});
	}

	/* ---------- Seed-burst on click ---------- */
	var burstColors = ['#7db955', '#f4c76b', '#d9573b', '#3e6b48', '#a8d37f'];
	function burst(x, y) {
		for (var i = 0; i < 12; i++) {
			var s = d.createElement('span');
			var ang = Math.random() * Math.PI * 2;
			var dist = 40 + Math.random() * 70;
			s.className = 'sl-burst';
			s.style.setProperty('--x0', x + 'px');
			s.style.setProperty('--y0', y + 'px');
			s.style.setProperty('--tx', (Math.cos(ang) * dist).toFixed(1) + 'px');
			s.style.setProperty('--ty', (Math.sin(ang) * dist - 30).toFixed(1) + 'px');
			s.style.setProperty('--r', (Math.random() * 540 - 270).toFixed(0) + 'deg');
			s.style.setProperty('--c', burstColors[i % burstColors.length]);
			d.body.appendChild(s);
			w.setTimeout(s.remove.bind(s), 900);
		}
	}
	d.addEventListener('click', function (e) {
		if (!html.classList.contains('sl-motion')) { return; }
		if (e.target.tagName === 'INPUT' && e.target.closest('.sl-service')) { return; } // label already burst
		var el = e.target.closest && e.target.closest('.sl-btn, .button, .sl-compare-toggle, .sl-service');
		if (!el) { return; }
		var x = e.clientX, y = e.clientY;
		if (!x && !y) { var b = el.getBoundingClientRect(); x = b.left + b.width / 2; y = b.top + b.height / 2; }
		burst(x, y);
	});

	/* ---------- Custom seed cursor ---------- */
	var cursor = d.querySelector('.sl-cursor');
	if (cursor && finePointer) {
		html.classList.add('sl-has-cursor');
		var label = cursor.querySelector('.sl-cursor__label');
		var mx = -100, my = -100, rx = -100, ry = -100, craf = 0;
		var move = function (e) {
			mx = e.clientX;
			my = e.clientY;
			cursor.style.setProperty('--dx', mx + 'px');
			cursor.style.setProperty('--dy', my + 'px');
		};
		var follow = function () {
			rx += (mx - rx) * 0.18;
			ry += (my - ry) * 0.18;
			cursor.style.setProperty('--rx', rx.toFixed(1) + 'px');
			cursor.style.setProperty('--ry', ry.toFixed(1) + 'px');
			craf = w.requestAnimationFrame(follow);
		};
		var over = function (e) {
			var target = e.target.closest ? e.target : null;
			if (!target) { return; }
			var text = '';
			if (target.closest('.add_to_cart_button, .single_add_to_cart_button')) {
				text = t.add || 'Add';
			} else if (!target.closest('button, .button') && target.closest('.sl-post-card')) {
				text = t.read || 'Read';
			} else if (!target.closest('button, .button') && target.closest('.sl-card, .sl-cat-tile, .sl-goal')) {
				text = t.view || 'View';
			}
			cursor.classList.toggle('is-hover', !!(text || target.closest('a, button, input, select, textarea, label, summary')));
			cursor.classList.toggle('has-label', !!text);
			label.textContent = text;
		};
		var down = function () { cursor.classList.add('is-down'); };
		var up = function () { cursor.classList.remove('is-down'); };
		var leave = function () { mx = my = -100; cursor.style.setProperty('--dx', '-100px'); cursor.style.setProperty('--dy', '-100px'); };
		d.addEventListener('mousemove', move, { passive: true });
		d.addEventListener('mouseover', over);
		d.addEventListener('mousedown', down);
		d.addEventListener('mouseup', up);
		d.documentElement.addEventListener('mouseleave', leave);
		craf = w.requestAnimationFrame(follow);
		stoppers.push(function () {
			w.cancelAnimationFrame(craf);
			d.removeEventListener('mousemove', move);
			d.removeEventListener('mouseover', over);
		});
	}

	/* ---------- Fly-to-cart (WooCommerce AJAX add to cart) ---------- */
	function bumpCart() {
		var link = d.querySelector('.sl-cart-link');
		if (!link) { return; }
		link.classList.remove('is-bump');
		void link.offsetWidth;
		link.classList.add('is-bump');
	}
	function flyToCart(source) {
		var cart = d.querySelector('.sl-cart-link');
		if (!cart || !source || !html.classList.contains('sl-motion')) { bumpCart(); return; }
		var wasHidden = html.classList.contains('sl-header-hidden');
		html.classList.remove('sl-header-hidden');
		w.setTimeout(function () {
			var a = source.getBoundingClientRect();
			var b = cart.getBoundingClientRect();
			var size = Math.max(48, Math.min(a.width, 130));
			var fly = d.createElement('div');
			fly.className = 'sl-fly';
			fly.appendChild(source.cloneNode(true));
			fly.style.left = (a.left + a.width / 2 - size / 2) + 'px';
			fly.style.top = (a.top + a.height / 2 - size * 0.4) + 'px';
			fly.style.width = size + 'px';
			fly.style.height = (size * 0.8) + 'px';
			d.body.appendChild(fly);
			if (!fly.animate) { fly.remove(); bumpCart(); return; }
			var dx = b.left + b.width / 2 - (a.left + a.width / 2);
			var dy = b.top + b.height / 2 - (a.top + a.height / 2);
			var anim = fly.animate([
				{ transform: 'translate(0,0) scale(1) rotate(0)', opacity: 1 },
				{ transform: 'translate(' + (dx * 0.4) + 'px,' + (dy * 0.4 - 170) + 'px) scale(.75) rotate(-16deg)', opacity: 1, offset: 0.45 },
				{ transform: 'translate(' + dx + 'px,' + dy + 'px) scale(.1) rotate(25deg)', opacity: 0.3 }
			], { duration: 950, easing: 'cubic-bezier(.5,0,.3,1)' });
			anim.onfinish = function () { fly.remove(); bumpCart(); };
		}, wasHidden ? 460 : 0);
	}
	if (w.jQuery) {
		w.jQuery(d.body).on('adding_to_cart', function (e, $button) {
			var btn = $button && $button[0];
			if (!btn) { return; }
			var holder = btn.closest('li.product, td, .product');
			var src = holder && holder.querySelector('.sl-card__media img, .sl-card__media svg, .sl-compare-media img, .sl-compare-media svg');
			flyToCart(src || btn);
		});
	}

	/* ---------- Plans: sliding pill + price flip ---------- */
	each('.sl-billing-toggle', function (toggle) {
		toggle.classList.add('has-pill');
		var place = function () {
			var on = toggle.querySelector('[aria-pressed="true"]');
			if (!on) { return; }
			toggle.style.setProperty('--pill-x', on.offsetLeft + 'px');
			toggle.style.setProperty('--pill-w', on.offsetWidth + 'px');
		};
		place();
		w.addEventListener('resize', place);
		w.addEventListener('load', place);
		if (d.fonts && d.fonts.ready) { d.fonts.ready.then(place); }
		toggle.addEventListener('click', function (e) {
			if (!e.target.closest('[data-billing]')) { return; }
			w.setTimeout(place, 0);
			var plans = toggle.parentNode.querySelector('.sl-plans');
			if (plans) {
				plans.classList.remove('is-flipping');
				void plans.offsetWidth;
				plans.classList.add('is-flipping');
				w.setTimeout(function () { plans.classList.remove('is-flipping'); }, 700);
			}
		});
	});

	/* ---------- Booking: sending state ---------- */
	each('.sl-booking form', function (form) {
		form.addEventListener('submit', function () { form.classList.add('is-sending'); });
	});
})();
