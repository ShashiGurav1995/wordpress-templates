/*
 * Resonest motion layer.
 * Runs only when html.rn-motion is set (no reduced-motion preference).
 * Strings you can pluck, scroll reveals, 3D card tilt, magnetic buttons,
 * count-ups, parallax, a sliding tab pill, FAQ easing and a pick cursor.
 */
(function () {
	'use strict';
	var root = document.documentElement;
	if (!root.classList.contains('rn-motion')) { return; }

	var fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
	var raf = window.requestAnimationFrame.bind(window);
	var $ = function (s, c) { return (c || document).querySelector(s); };
	var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
	var clamp = function (v, a, b) { return Math.max(a, Math.min(b, v)); };

	/* -----------------------------------------------------------------
	 * Intro curtain, once per visit
	 * -------------------------------------------------------------- */
	var intro = $('.rn-intro');
	if (intro) {
		if (root.classList.contains('rn-intro-on')) {
			try { sessionStorage.setItem('rnIntro', '1'); } catch (e) { /* private mode */ }
			setTimeout(function () { intro.remove(); root.classList.remove('rn-intro-on'); }, 2100);
		} else {
			intro.remove();
		}
	}

	/* -----------------------------------------------------------------
	 * Scroll progress (JS fallback) and the header
	 * -------------------------------------------------------------- */
	var progress = document.createElement('div');
	progress.className = 'rn-progress';
	progress.setAttribute('aria-hidden', 'true');
	document.body.appendChild(progress);

	var header = $('.rn-header');
	var lastY = window.scrollY;
	var scrollJobs = [];
	function onScroll() {
		var y = window.scrollY;
		var max = document.documentElement.scrollHeight - window.innerHeight;
		progress.style.setProperty('--rn-p', max > 0 ? (y / max).toFixed(4) : 0);
		if (header) {
			header.classList.toggle('is-scrolled', y > 8);
			var down = y > lastY;
			if (Math.abs(y - lastY) > 6) {
				header.classList.toggle('is-hidden', down && y > 320 && !document.body.classList.contains('rn-noscroll'));
			}
		}
		lastY = y;
		scrollJobs.forEach(function (fn) { fn(y); });
	}
	var ticking = false;
	window.addEventListener('scroll', function () {
		if (ticking) { return; }
		ticking = true;
		raf(function () { onScroll(); ticking = false; });
	}, { passive: true });
	if (header) {
		header.addEventListener('focusin', function () { header.classList.add('has-focus'); });
		header.addEventListener('focusout', function () { header.classList.remove('has-focus'); });
	}

	/* Logo letters wave on hover */
	$$('.rn-logo__word').forEach(function (w) {
		var text = w.textContent;
		w.setAttribute('aria-label', text);
		w.textContent = '';
		text.split('').forEach(function (ch, i) {
			var s = document.createElement('span');
			s.className = 'rn-ch';
			s.setAttribute('aria-hidden', 'true');
			s.textContent = ch;
			s.style.setProperty('--w', (Math.sin(i * 0.9) * 3 + 3).toFixed(1));
			s.style.transitionDelay = (i * 25) + 'ms';
			w.appendChild(s);
		});
	});

	/* Mobile menu items get an index for the staggered wave */
	$$('.rn-primary li').forEach(function (li, i) { li.style.setProperty('--i', i); });

	/* -----------------------------------------------------------------
	 * Hero: split headline, strings canvas, equaliser, tag physics
	 * -------------------------------------------------------------- */
	var heroTitle = $('.rn-hero__title');
	if (heroTitle) {
		var words = heroTitle.textContent.trim().split(/\s+/);
		heroTitle.setAttribute('aria-label', heroTitle.textContent.trim());
		heroTitle.innerHTML = '';
		words.forEach(function (word, i) {
			var outer = document.createElement('span');
			outer.className = 'rn-word';
			outer.setAttribute('aria-hidden', 'true');
			var inner = document.createElement('span');
			inner.textContent = word;
			outer.style.setProperty('--i', i);
			inner.style.setProperty('--i', i);
			outer.appendChild(inner);
			heroTitle.appendChild(outer);
			if (i < words.length - 1) { heroTitle.appendChild(document.createTextNode(' ')); }
		});
	}
	$$('.rn-hero__quick li').forEach(function (li, i) { li.style.setProperty('--i', i); });

	var just = $('.rn-hero__just');
	if (just) {
		var eq = document.createElement('span');
		eq.className = 'rn-eq';
		eq.setAttribute('aria-hidden', 'true');
		eq.innerHTML = '<i></i><i></i><i></i><i></i>';
		just.insertBefore(eq, just.firstChild);
	}

	var hero = $('.rn-hero');
	if (hero) { strings(hero); }

	/**
	 * Six strings stretched across the hero. Moving the pointer across a
	 * string plucks it; it rings with a damped standing wave.
	 */
	function strings(host) {
		var canvas = document.createElement('canvas');
		canvas.className = 'rn-strings';
		canvas.setAttribute('aria-hidden', 'true');
		host.insertBefore(canvas, host.firstChild);
		var ctx = canvas.getContext('2d');
		var dpr = Math.min(window.devicePixelRatio || 1, 2);
		var W = 0, H = 0, list = [], visible = true, idle = 0;
		var pointer = { x: -1, y: -1, px: -1, py: -1 };

		function build() {
			var r = host.getBoundingClientRect();
			W = r.width; H = r.height;
			canvas.width = W * dpr; canvas.height = H * dpr;
			ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
			list = [];
			var n = 6;
			for (var i = 0; i < n; i++) {
				var t = (i + 1) / (n + 1);
				list.push({
					y0: H * (0.18 + t * 0.7),
					tilt: (t - 0.5) * H * 0.18,
					amp: 0, phase: 0, at: 0.5, freq: 0.26 + i * 0.045,
					width: 0.6 + (n - i) * 0.32,
					hue: i % 2 ? 'rgba(14,58,51,' : 'rgba(181,140,0,'
				});
			}
		}
		function yAt(s, x) { return s.y0 + s.tilt * (x / W - 0.5); }

		function frame() {
			if (!visible) { return; }
			ctx.clearRect(0, 0, W, H);
			var moving = false;
			list.forEach(function (s, i) {
				// Pluck when the pointer crosses the string between two frames.
				if (pointer.px >= 0) {
					var a = pointer.py - yAt(s, pointer.px);
					var b = pointer.y - yAt(s, pointer.x);
					if ((a <= 0 && b > 0) || (a >= 0 && b < 0)) {
						var v = clamp(Math.abs(pointer.y - pointer.py), 4, 40);
						s.amp = Math.min(26, s.amp + v * 0.7);
						s.at = clamp(pointer.x / W, 0.08, 0.92);
						s.phase = 0;
					}
				}
				s.phase += s.freq;
				s.amp *= 0.965;
				if (s.amp > 0.05) { moving = true; }
				var alpha = 0.16 + Math.min(0.5, s.amp / 40);
				ctx.beginPath();
				ctx.lineWidth = s.width;
				ctx.strokeStyle = s.hue + alpha.toFixed(3) + ')';
				var steps = 48;
				for (var k = 0; k <= steps; k++) {
					var x = (k / steps) * W;
					var u = x / W;
					// Triangle shape peaked at the pluck point, sent through a standing sine.
					var shape = u < s.at ? u / s.at : (1 - u) / (1 - s.at);
					var wob = Math.sin(s.phase) * s.amp * shape + Math.sin(u * Math.PI * 2 + s.phase * 1.7) * s.amp * 0.18 * Math.sin(u * Math.PI);
					var y = yAt(s, x) + wob + Math.sin(u * 6 + idle * 0.02 + i) * 1.2;
					if (k === 0) { ctx.moveTo(x, y); } else { ctx.lineTo(x, y); }
				}
				ctx.stroke();
			});
			pointer.px = pointer.x; pointer.py = pointer.y;
			idle++;
			raf(frame);
			return moving;
		}

		host.addEventListener('pointermove', function (e) {
			var r = host.getBoundingClientRect();
			pointer.x = e.clientX - r.left; pointer.y = e.clientY - r.top;
			if (pointer.px < 0) { pointer.px = pointer.x; pointer.py = pointer.y; }
		}, { passive: true });
		host.addEventListener('pointerleave', function () { pointer.px = pointer.x = -1; });

		// A gentle strum when the page opens.
		setTimeout(function () {
			list.forEach(function (s, i) {
				setTimeout(function () { s.amp = 14 - i; s.at = 0.3 + i * 0.08; s.phase = 0; }, i * 70);
			});
		}, parseInt(getComputedStyle(root).getPropertyValue('--rn-start'), 10) || 300);

		new IntersectionObserver(function (en) {
			var was = visible;
			visible = en[0].isIntersecting;
			if (visible && !was) { raf(frame); }
		}).observe(host);

		var rt;
		window.addEventListener('resize', function () { clearTimeout(rt); rt = setTimeout(build, 150); });
		build();
		raf(frame);
	}

	/* Hero hang tag: a pendulum that answers the pointer */
	var heroTag = $('.rn-hero__feature .rn-hangtag--hang');
	if (heroTag && fine) {
		var ang = 0, vel = 0, lastX = null, run = false;
		var feature = heroTag.closest('.rn-hero__feature');
		setTimeout(function () { heroTag.classList.add('is-physics'); }, 2400);
		var step = function () {
			vel += -ang * 0.028;
			vel *= 0.955;
			ang += vel;
			heroTag.style.transform = 'rotate(' + ang.toFixed(2) + 'deg)';
			if (Math.abs(vel) > 0.01 || Math.abs(ang) > 0.05) { raf(step); } else { run = false; heroTag.style.transform = ''; }
		};
		feature.addEventListener('pointermove', function (e) {
			if (!heroTag.classList.contains('is-physics')) { return; }
			if (lastX !== null) { vel += clamp((e.clientX - lastX) * 0.12, -3, 3); }
			lastX = e.clientX;
			if (!run) { run = true; raf(step); }
		});
		feature.addEventListener('pointerleave', function () { lastX = null; });
	}

	/* -----------------------------------------------------------------
	 * Reveal on scroll
	 * -------------------------------------------------------------- */
	var groups = [
		['.rn-section__head', 'up'],
		['.rn-families > .rn-family', 'flip', 70],
		['.rn-grid > .rn-card, .rn-grid > .rn-post-card', 'up', 80],
		['.rn-try__img', 'wipe'],
		['.rn-try__copy > *', 'right', 90],
		['.rn-try__ways > div', 'right', 110],
		['.rn-flow > .rn-wrap > h2, .rn-flow > h2', 'up'],
		['.rn-flow__steps > li', 'up', 120],
		['.rn-proof__prices, .rn-proof__reviews', 'up', 140],
		['.rn-proof__reviews .rn-review', 'left', 110],
		['.rn-table tbody tr', 'left', 45],
		['.rn-sellband__copy > *', 'left', 90],
		['.rn-sellband__img', 'iris'],
		['.rn-archive__head > *', 'up', 70],
		['.rn-landing__head > *', 'up', 80],
		['.rn-familynotes > *', 'up', 120],
		['.rn-faq__item', 'up', 60],
		['.rn-fee', 'up', 110],
		['.rn-fees__calc', 'scale'],
		['.rn-role', 'flip', 110],
		['.rn-split > div:first-child', 'left'],
		['.rn-split__img', 'wipe'],
		['.rn-cta-band', 'scale'],
		['.rn-item__section', 'up', 90],
		['.rn-item__side > *', 'right', 90],
		['.rn-gallery', 'blur'],
		['.rn-dealbox', 'right'],
		['.rn-svc-intro > *', 'up', 60],
		['.rn-profile__head > *', 'up', 90],
		['.rn-member', 'up'],
		['.rn-review', 'up', 50],
		['.rn-deal', 'left', 70],
		['.rn-stats > li', 'scale', 80],
		['.rn-dash__section', 'up', 80],
		['.rn-checklist > li', 'left', 60],
		['.rn-sell__step', 'up', 80],
		['.rn-reviews-hub__summary', 'left'],
		['.rn-auth', 'scale'],
		['.rn-empty', 'scale'],
		['.rn-footer__grid > *', 'up', 90],
		['.rn-article__img', 'wipe'],
		['.rn-prose > *', 'up', 40]
	];
	var revealIO = new IntersectionObserver(function (entries) {
		entries.forEach(function (en) {
			if (!en.isIntersecting) { return; }
			var el = en.target;
			el.classList.add('is-in');
			revealIO.unobserve(el);
			var d = parseInt(el.style.getPropertyValue('--rn-d'), 10) || 0;
			setTimeout(function () {
				el.removeAttribute('data-rn-reveal');
				el.style.removeProperty('--rn-d');
				el.classList.add('is-done');
			}, 1500 + d);
		});
	}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

	function revealAll(scope) {
		groups.forEach(function (g) {
			var parents = new Map();
			$$(g[0], scope).forEach(function (el) {
				if (el.hasAttribute('data-rn-reveal') || el.classList.contains('is-done') || el.closest('.rn-hero')) { return; }
				var p = el.parentNode;
				var idx = parents.get(p) || 0;
				parents.set(p, idx + 1);
				el.setAttribute('data-rn-reveal', g[1]);
				if (g[2]) { el.style.setProperty('--rn-d', Math.min(idx, 8) * g[2]); }
				revealIO.observe(el);
			});
		});
	}
	revealAll(document);

	/* Section heads inside a revealed wrapper also need their highlight */
	$$('.rn-try h2, .rn-sellband h2').forEach(function (h) { revealIO.observe(h); });

	/* -----------------------------------------------------------------
	 * Count-ups
	 * -------------------------------------------------------------- */
	var countSel = '.rn-stats strong, .rn-fee__amount, .rn-big-rating strong, .rn-reviews-hub__summary .rn-big-rating, .rn-pricefacts dd, .rn-profile__stats dd, .rn-family__count, .rn-proof__prices .rn-num:not(.rn-muted)';
	var countIO = new IntersectionObserver(function (entries) {
		entries.forEach(function (en) {
			if (!en.isIntersecting) { return; }
			countIO.unobserve(en.target);
			countUp(en.target);
		});
	}, { threshold: 0.6 });
	$$(countSel).forEach(function (el) {
		// Only animate the first text node so nested labels stay put.
		var node = null;
		for (var i = 0; i < el.childNodes.length; i++) {
			if (el.childNodes[i].nodeType === 3 && /\d/.test(el.childNodes[i].nodeValue)) { node = el.childNodes[i]; break; }
		}
		if (!node) { return; }
		var m = node.nodeValue.match(/^([^\d]*)([\d.,]+)(.*)$/);
		if (!m) { return; }
		var raw = m[2];
		var decimals = (raw.split('.')[1] || '').length;
		var target = parseFloat(raw.replace(/,/g, ''));
		if (!isFinite(target) || target === 0) { return; }
		el._rnCount = { node: node, pre: m[1], post: m[3], target: target, dec: decimals, comma: raw.indexOf(',') > -1 };
		node.nodeValue = m[1] + (0).toFixed(decimals) + m[3];
		countIO.observe(el);
	});
	function countUp(el) {
		var c = el._rnCount;
		if (!c) { return; }
		var t0 = performance.now();
		var dur = 1400 + Math.min(800, c.target / 10);
		(function tick(now) {
			var p = clamp((now - t0) / dur, 0, 1);
			var e = 1 - Math.pow(1 - p, 4);
			var v = c.target * e;
			var s = v.toFixed(c.dec);
			if (c.comma) { s = Number(s).toLocaleString('en-US', { minimumFractionDigits: c.dec, maximumFractionDigits: c.dec }); }
			c.node.nodeValue = c.pre + s + c.post;
			if (p < 1) { raf(tick); }
		})(t0);
	}

	/* Bars and stars fill when seen */
	var fillIO = new IntersectionObserver(function (entries) {
		entries.forEach(function (en) {
			if (!en.isIntersecting) { return; }
			en.target.classList.add('is-filled');
			fillIO.unobserve(en.target);
		});
	}, { threshold: 0.4 });
	$$('.rn-bars').forEach(function (b) {
		$$('li', b).forEach(function (li, i) { var s = $('.rn-bar > span', li); if (s) { s.style.setProperty('--i', i); } });
		fillIO.observe(b);
	});
	$$('.rn-stars').forEach(function (s) { fillIO.observe(s); });

	/* Big price digits roll in */
	$$('.rn-dealbox .rn-bigprice, .rn-package__head .rn-bigprice').forEach(function (p) {
		if (p.children.length) { return; }
		var t = p.textContent;
		p.setAttribute('aria-label', t);
		p.textContent = '';
		t.split('').forEach(function (ch, i) {
			var s = document.createElement('span');
			s.className = 'rn-digit';
			s.setAttribute('aria-hidden', 'true');
			s.style.setProperty('--i', i);
			s.textContent = ch;
			p.appendChild(s);
		});
	});

	/* Flow steps: the connecting line follows scroll */
	$$('.rn-flow__steps').forEach(function (ol) {
		scrollJobs.push(function () {
			var r = ol.getBoundingClientRect();
			var vh = window.innerHeight;
			var p = clamp((vh * 0.85 - r.top) / (r.height + vh * 0.35), 0, 1);
			ol.style.setProperty('--rn-line-p', p.toFixed(3));
		});
	});

	/* -----------------------------------------------------------------
	 * Parallax
	 * -------------------------------------------------------------- */
	var para = $$('.rn-try__img img, .rn-split__img img, .rn-sellband__img img, .rn-hero__photo img, .rn-article__img img');
	para.forEach(function (img) { img.setAttribute('data-rn-parallax', ''); });
	if (para.length) {
		scrollJobs.push(function () {
			var vh = window.innerHeight;
			para.forEach(function (img) {
				var box = img.parentNode.getBoundingClientRect();
				if (box.bottom < -100 || box.top > vh + 100) { return; }
				var mid = (box.top + box.height / 2 - vh / 2) / vh;
				var strength = img.closest('.rn-hero__photo') ? 40 : 60;
				img.style.setProperty('--rn-py', (mid * -strength).toFixed(1) + 'px');
				img.style.setProperty('--rn-ps', '1.12');
			});
		});
	}

	/* Ticker speeds up with scroll velocity */
	var ticker = $('.rn-ticker__track');
	if (ticker && ticker.getAnimations) {
		var lastT = window.scrollY, boost = 1;
		scrollJobs.push(function (y) {
			var anims = ticker.getAnimations();
			if (!anims.length) { return; }
			boost = clamp(1 + Math.abs(y - lastT) * 0.08, 1, 5);
			lastT = y;
			anims[0].playbackRate = boost;
			clearTimeout(ticker._rt);
			ticker._rt = setTimeout(function () { anims[0].playbackRate = 1; }, 160);
		});
	}

	onScroll();

	/* -----------------------------------------------------------------
	 * 3D tilt with glare (fine pointers only)
	 * -------------------------------------------------------------- */
	if (fine) {
		document.addEventListener('pointerover', function (e) {
			var card = e.target.closest('.rn-card, .rn-family a, .rn-fee, .rn-role');
			if (!card || card._rnTilt || card.closest('.rn-dash')) { return; }
			card._rnTilt = true;
			var glare = document.createElement('span');
			glare.className = 'rn-glare';
			glare.setAttribute('aria-hidden', 'true');
			card.appendChild(glare);
			var max = card.classList.contains('rn-fee') || card.classList.contains('rn-role') ? 5 : 8;
			card.addEventListener('pointermove', function (ev) {
				if (card.hasAttribute('data-rn-reveal')) { return; }
				var r = card.getBoundingClientRect();
				var x = (ev.clientX - r.left) / r.width;
				var y = (ev.clientY - r.top) / r.height;
				card.classList.add('is-tilting');
				card.style.setProperty('--ry', ((x - 0.5) * max * 2).toFixed(2) + 'deg');
				card.style.setProperty('--rx', ((0.5 - y) * max * 2).toFixed(2) + 'deg');
				card.style.setProperty('--gx', (x * 100).toFixed(1) + '%');
				card.style.setProperty('--gy', (y * 100).toFixed(1) + '%');
			});
			card.addEventListener('pointerleave', function () {
				card.classList.remove('is-tilting');
				card.style.setProperty('--rx', '0deg');
				card.style.setProperty('--ry', '0deg');
			});
		});

		/* Magnetic buttons */
		$$('.rn-btn--primary, .rn-btn--sell, .rn-search button, .rn-save').forEach(function (b) {
			b.classList.add('rn-magnetic');
			b.addEventListener('pointermove', function (e) {
				var r = b.getBoundingClientRect();
				var x = e.clientX - r.left - r.width / 2;
				var y = e.clientY - r.top - r.height / 2;
				b.classList.add('is-near');
				b.style.transform = 'translate(' + (x * 0.22).toFixed(1) + 'px,' + (y * 0.3).toFixed(1) + 'px)';
			});
			b.addEventListener('pointerleave', function () {
				b.classList.remove('is-near');
				b.style.transform = '';
			});
		});

		/* Gallery zoom lens */
		$$('.rn-gallery__main').forEach(function (g) {
			var img = $('img', g);
			if (!img) { return; }
			g.addEventListener('pointermove', function (e) {
				var r = g.getBoundingClientRect();
				g.style.setProperty('--zx', ((e.clientX - r.left) / r.width * 100).toFixed(1) + '%');
				g.style.setProperty('--zy', ((e.clientY - r.top) / r.height * 100).toFixed(1) + '%');
			});
			g.addEventListener('pointerenter', function () { g.classList.add('is-zoom'); });
			g.addEventListener('pointerleave', function () { g.classList.remove('is-zoom'); });
		});

		cursor();
	}

	/* Button ripple */
	document.addEventListener('pointerdown', function (e) {
		var b = e.target.closest('.rn-btn');
		if (!b) { return; }
		var r = b.getBoundingClientRect();
		var size = Math.max(r.width, r.height) * 2.2;
		var dot = document.createElement('span');
		dot.className = 'rn-ripple';
		dot.style.width = dot.style.height = size + 'px';
		dot.style.left = (e.clientX - r.left - size / 2) + 'px';
		dot.style.top = (e.clientY - r.top - size / 2) + 'px';
		b.appendChild(dot);
		setTimeout(function () { dot.remove(); }, 750);
	});

	/* Heart burst when something is saved */
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('[data-rn-save]');
		if (!btn || btn.getAttribute('aria-pressed') === 'true') { return; }
		btn.classList.remove('is-popping');
		void btn.offsetWidth;
		btn.classList.add('is-popping');
		var r = btn.getBoundingClientRect();
		var burst = document.createElement('span');
		burst.className = 'rn-burst';
		burst.style.left = (r.left + r.width / 2) + 'px';
		burst.style.top = (r.top + r.height / 2) + 'px';
		var colours = ['#e4572e', '#ffd23f', '#2a7a69', '#f5bd00'];
		var notes = ['♪', '♫', '♩', '♬'];
		for (var i = 0; i < 12; i++) {
			var p = document.createElement('i');
			var a = (i / 12) * Math.PI * 2 + Math.random() * 0.4;
			var d = 30 + Math.random() * 34;
			if (i % 3 === 0) { p.className = 'n'; p.textContent = notes[i % 4]; }
			p.style.setProperty('--x', (Math.cos(a) * d).toFixed(1) + 'px');
			p.style.setProperty('--y', (Math.sin(a) * d - 10).toFixed(1) + 'px');
			p.style.setProperty('--c', colours[i % 4]);
			p.style.animationDelay = (Math.random() * 60) + 'ms';
			burst.appendChild(p);
		}
		document.body.appendChild(burst);
		setTimeout(function () { burst.remove(); }, 1000);
	}, true);

	/* Card photo morphs into the listing photo on the next page */
	document.addEventListener('click', function (e) {
		var a = e.target.closest('.rn-card a[href]');
		if (!a || e.metaKey || e.ctrlKey || e.shiftKey || e.button) { return; }
		var img = $('.rn-card__media img', a.closest('.rn-card'));
		$$('.rn-card__media img').forEach(function (i) { i.style.viewTransitionName = ''; });
		$$('[data-rn-gallery-main]').forEach(function (i) { i.style.viewTransitionName = 'none'; });
		if (img) { img.style.viewTransitionName = 'rn-photo'; }
	});

	/* -----------------------------------------------------------------
	 * Tabs: sliding pill under the selected tab
	 * -------------------------------------------------------------- */
	$$('.rn-dealtabs__list, .rn-auth__tabs').forEach(function (list) {
		var pill = document.createElement('span');
		pill.className = 'rn-tabpill';
		pill.setAttribute('aria-hidden', 'true');
		list.insertBefore(pill, list.firstChild);
		list.classList.add('has-pill');
		function place() {
			var on = $('[role="tab"][aria-selected="true"]', list);
			if (!on) { pill.style.width = '0'; return; }
			pill.style.width = on.offsetWidth + 'px';
			pill.style.transform = 'translateX(' + (on.offsetLeft) + 'px)';
		}
		new MutationObserver(place).observe(list, { attributes: true, subtree: true, attributeFilter: ['aria-selected'] });
		window.addEventListener('resize', place);
		place();
		setTimeout(place, 300);
	});

	/* Gallery: crossfade between photos */
	$$('[data-rn-gallery]').forEach(function (g) {
		var main = $('[data-rn-gallery-main]', g);
		if (!main) { return; }
		$$('[data-rn-gallery-src]', g).forEach(function (b) {
			b.addEventListener('click', function () {
				main.classList.add('is-swapping');
				var done = function () { main.classList.remove('is-swapping'); main.removeEventListener('load', done); };
				main.addEventListener('load', done);
				setTimeout(done, 500);
			}, true);
		});
	});

	/* -----------------------------------------------------------------
	 * FAQ: animate the height when a question opens or closes
	 * -------------------------------------------------------------- */
	$$('.rn-faq__item').forEach(function (d) {
		var sum = $('summary', d);
		if (!sum) { return; }
		sum.addEventListener('click', function (e) {
			e.preventDefault();
			if (d.classList.contains('is-animating')) { return; }
			var start = d.offsetHeight;
			var opening = !d.open;
			d.open = true;
			var end = opening ? d.scrollHeight : sum.offsetHeight + 2;
			d.style.height = start + 'px';
			d.classList.add('is-animating');
			void d.offsetHeight;
			d.style.height = end + 'px';
			var fin = function () {
				d.removeEventListener('transitionend', fin);
				d.classList.remove('is-animating');
				d.style.height = '';
				if (!opening) { d.open = false; }
			};
			d.addEventListener('transitionend', fin);
			setTimeout(fin, 600);
		});
	});

	/* Messages stagger in */
	$$('.rn-thread').forEach(function (t) {
		$$('.rn-msg', t).slice(-12).forEach(function (m, i) { m.style.setProperty('--i', i); });
	});

	/* Footer: a giant wordmark */
	var footer = $('.rn-footer');
	var word = $('.rn-logo--footer .rn-logo__word');
	if (footer && word) {
		var giant = document.createElement('div');
		giant.className = 'rn-footer__giant';
		giant.setAttribute('aria-hidden', 'true');
		(word.getAttribute('aria-label') || word.textContent).split('').forEach(function (ch, i) {
			var s = document.createElement('span');
			s.textContent = ch;
			s.style.setProperty('--i', i);
			giant.appendChild(s);
		});
		footer.appendChild(giant);
		new IntersectionObserver(function (en, io) {
			if (en[0].isIntersecting) { giant.classList.add('is-in'); io.disconnect(); }
		}, { threshold: 0.3 }).observe(giant);
	}

	/* -----------------------------------------------------------------
	 * Pick cursor
	 * -------------------------------------------------------------- */
	function cursor() {
		var c = document.createElement('div');
		c.className = 'rn-cursor';
		c.setAttribute('aria-hidden', 'true');
		c.innerHTML = '<span></span>';
		document.body.appendChild(c);
		var label = $('span', c);
		var tx = -100, ty = -100, x = -100, y = -100, vx = 0, running = false;
		function loop() {
			x += (tx - x) * 0.2;
			var ny = y + (ty - y) * 0.2;
			vx = tx - x;
			y = ny;
			c.style.transform = 'translate3d(' + x.toFixed(1) + 'px,' + y.toFixed(1) + 'px,0)';
			c.style.setProperty('--rot', clamp(vx * 0.6, -35, 35).toFixed(1) + 'deg');
			if (Math.abs(tx - x) > 0.1 || Math.abs(ty - y) > 0.1) { raf(loop); } else { running = false; }
		}
		document.addEventListener('pointermove', function (e) {
			if (e.pointerType !== 'mouse') { return; }
			tx = e.clientX; ty = e.clientY;
			c.classList.add('is-on');
			if (!running) { running = true; raf(loop); }
			var t = e.target;
			var card = t.closest && t.closest('.rn-card__media, .rn-family a, .rn-hero__photo, .rn-post-card__media');
			var link = t.closest && t.closest('a, button, label, summary, select, [role="tab"]');
			var text = t.closest && t.closest('input, textarea');
			c.classList.toggle('is-view', !!card);
			c.classList.toggle('is-link', !card && !!link);
			c.classList.toggle('is-text', !!text);
			label.textContent = card ? (root.lang && root.lang.indexOf('en') !== 0 ? '→' : 'View') : '';
		}, { passive: true });
		document.addEventListener('pointerdown', function () { c.classList.add('is-down'); });
		document.addEventListener('pointerup', function () { c.classList.remove('is-down'); });
		document.documentElement.addEventListener('pointerleave', function () { c.classList.remove('is-on'); });
	}
})();
