/*
 * Boomyard motion layer.
 * Runs only when html.by-motion is set (no reduced-motion preference).
 * Strings you can pluck, scroll reveals, 3D card tilt, magnetic buttons,
 * count-ups, parallax, a sliding tab pill, FAQ easing and a pick cursor.
 */
(function () {
	'use strict';
	var root = document.documentElement;
	if (!root.classList.contains('by-motion')) { return; }

	var fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
	var raf = window.requestAnimationFrame.bind(window);
	var $ = function (s, c) { return (c || document).querySelector(s); };
	var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
	var clamp = function (v, a, b) { return Math.max(a, Math.min(b, v)); };

	/* -----------------------------------------------------------------
	 * Intro curtain, once per visit
	 * -------------------------------------------------------------- */
	var intro = $('.by-intro');
	if (intro) {
		if (root.classList.contains('by-intro-on')) {
			try { sessionStorage.setItem('byIntro', '1'); } catch (e) { /* private mode */ }
			setTimeout(function () { intro.remove(); root.classList.remove('by-intro-on'); }, 2100);
		} else {
			intro.remove();
		}
	}

	/* -----------------------------------------------------------------
	 * Scroll progress (JS fallback) and the header
	 * -------------------------------------------------------------- */
	var progress = document.createElement('div');
	progress.className = 'by-progress';
	progress.setAttribute('aria-hidden', 'true');
	document.body.appendChild(progress);

	var header = $('.by-header');
	var lastY = window.scrollY;
	var scrollJobs = [];
	function onScroll() {
		var y = window.scrollY;
		var max = document.documentElement.scrollHeight - window.innerHeight;
		progress.style.setProperty('--by-p', max > 0 ? (y / max).toFixed(4) : 0);
		if (header) {
			header.classList.toggle('is-scrolled', y > 8);
			var down = y > lastY;
			if (Math.abs(y - lastY) > 6) {
				header.classList.toggle('is-hidden', down && y > 320 && !document.body.classList.contains('by-noscroll'));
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
	$$('.by-logo__word').forEach(function (w) {
		var text = w.textContent;
		w.setAttribute('aria-label', text);
		w.textContent = '';
		text.split('').forEach(function (ch, i) {
			var s = document.createElement('span');
			s.className = 'by-ch';
			s.setAttribute('aria-hidden', 'true');
			s.textContent = ch;
			s.style.setProperty('--w', (Math.sin(i * 0.9) * 3 + 3).toFixed(1));
			s.style.transitionDelay = (i * 25) + 'ms';
			w.appendChild(s);
		});
	});

	/* Mobile menu items get an index for the staggered wave */
	$$('.by-primary li').forEach(function (li, i) { li.style.setProperty('--i', i); });

	/* -----------------------------------------------------------------
	 * Hero: split headline, strings canvas, equaliser, tag physics
	 * -------------------------------------------------------------- */
	var heroTitle = $('.by-hero__title');
	if (heroTitle) {
		var words = heroTitle.textContent.trim().split(/\s+/);
		heroTitle.setAttribute('aria-label', heroTitle.textContent.trim());
		heroTitle.innerHTML = '';
		words.forEach(function (word, i) {
			var outer = document.createElement('span');
			outer.className = 'by-word';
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
	$$('.by-hero__quick li').forEach(function (li, i) { li.style.setProperty('--i', i); });

	var just = $('.by-hero__just');
	if (just) {
		var eq = document.createElement('span');
		eq.className = 'by-eq';
		eq.setAttribute('aria-hidden', 'true');
		eq.innerHTML = '<i></i><i></i><i></i><i></i>';
		just.insertBefore(eq, just.firstChild);
	}

	var hero = $('.by-hero');
	if (hero) { strings(hero); }

	/**
	 * Six strings stretched across the hero. Moving the pointer across a
	 * string plucks it; it rings with a damped standing wave.
	 */
	function strings(host) {
		var canvas = document.createElement('canvas');
		canvas.className = 'by-strings';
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
		}, parseInt(getComputedStyle(root).getPropertyValue('--by-start'), 10) || 300);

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
	var heroTag = $('.by-hero__feature .by-hangtag--hang');
	if (heroTag && fine) {
		var ang = 0, vel = 0, lastX = null, run = false;
		var feature = heroTag.closest('.by-hero__feature');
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
		['.by-section__head', 'up'],
		['.by-families > .by-family', 'flip', 70],
		['.by-grid > .by-card, .by-grid > .by-post-card', 'up', 80],
		['.by-try__img', 'wipe'],
		['.by-try__copy > *', 'right', 90],
		['.by-try__ways > div', 'right', 110],
		['.by-flow > .by-wrap > h2, .by-flow > h2', 'up'],
		['.by-flow__steps > li', 'up', 120],
		['.by-proof__prices, .by-proof__reviews', 'up', 140],
		['.by-proof__reviews .by-review', 'left', 110],
		['.by-table tbody tr', 'left', 45],
		['.by-sellband__copy > *', 'left', 90],
		['.by-sellband__img', 'iris'],
		['.by-archive__head > *', 'up', 70],
		['.by-landing__head > *', 'up', 80],
		['.by-familynotes > *', 'up', 120],
		['.by-faq__item', 'up', 60],
		['.by-fee', 'up', 110],
		['.by-fees__calc', 'scale'],
		['.by-role', 'flip', 110],
		['.by-split > div:first-child', 'left'],
		['.by-split__img', 'wipe'],
		['.by-cta-band', 'scale'],
		['.by-item__section', 'up', 90],
		['.by-item__side > *', 'right', 90],
		['.by-gallery', 'blur'],
		['.by-dealbox', 'right'],
		['.by-svc-intro > *', 'up', 60],
		['.by-profile__head > *', 'up', 90],
		['.by-member', 'up'],
		['.by-review', 'up', 50],
		['.by-deal', 'left', 70],
		['.by-stats > li', 'scale', 80],
		['.by-dash__section', 'up', 80],
		['.by-checklist > li', 'left', 60],
		['.by-sell__step', 'up', 80],
		['.by-reviews-hub__summary', 'left'],
		['.by-auth', 'scale'],
		['.by-empty', 'scale'],
		['.by-footer__grid > *', 'up', 90],
		['.by-article__img', 'wipe'],
		['.by-prose > *', 'up', 40]
	];
	var revealIO = new IntersectionObserver(function (entries) {
		entries.forEach(function (en) {
			if (!en.isIntersecting) { return; }
			var el = en.target;
			el.classList.add('is-in');
			revealIO.unobserve(el);
			var d = parseInt(el.style.getPropertyValue('--by-d'), 10) || 0;
			setTimeout(function () {
				el.removeAttribute('data-by-reveal');
				el.style.removeProperty('--by-d');
				el.classList.add('is-done');
			}, 1500 + d);
		});
	}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

	function revealAll(scope) {
		groups.forEach(function (g) {
			var parents = new Map();
			$$(g[0], scope).forEach(function (el) {
				if (el.hasAttribute('data-by-reveal') || el.classList.contains('is-done') || el.closest('.by-hero')) { return; }
				var p = el.parentNode;
				var idx = parents.get(p) || 0;
				parents.set(p, idx + 1);
				el.setAttribute('data-by-reveal', g[1]);
				if (g[2]) { el.style.setProperty('--by-d', Math.min(idx, 8) * g[2]); }
				revealIO.observe(el);
			});
		});
	}
	revealAll(document);

	/* Section heads inside a revealed wrapper also need their highlight */
	$$('.by-try h2, .by-sellband h2').forEach(function (h) { revealIO.observe(h); });

	/* -----------------------------------------------------------------
	 * Count-ups
	 * -------------------------------------------------------------- */
	var countSel = '.by-stats strong, .by-fee__amount, .by-big-rating strong, .by-reviews-hub__summary .by-big-rating, .by-pricefacts dd, .by-profile__stats dd, .by-family__count, .by-proof__prices .by-num:not(.by-muted)';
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
	$$('.by-bars').forEach(function (b) {
		$$('li', b).forEach(function (li, i) { var s = $('.by-bar > span', li); if (s) { s.style.setProperty('--i', i); } });
		fillIO.observe(b);
	});
	$$('.by-stars').forEach(function (s) { fillIO.observe(s); });

	/* Big price digits roll in */
	$$('.by-dealbox .by-bigprice, .by-package__head .by-bigprice').forEach(function (p) {
		if (p.children.length) { return; }
		var t = p.textContent;
		p.setAttribute('aria-label', t);
		p.textContent = '';
		t.split('').forEach(function (ch, i) {
			var s = document.createElement('span');
			s.className = 'by-digit';
			s.setAttribute('aria-hidden', 'true');
			s.style.setProperty('--i', i);
			s.textContent = ch;
			p.appendChild(s);
		});
	});

	/* Flow steps: the connecting line follows scroll */
	$$('.by-flow__steps').forEach(function (ol) {
		scrollJobs.push(function () {
			var r = ol.getBoundingClientRect();
			var vh = window.innerHeight;
			var p = clamp((vh * 0.85 - r.top) / (r.height + vh * 0.35), 0, 1);
			ol.style.setProperty('--by-line-p', p.toFixed(3));
		});
	});

	/* -----------------------------------------------------------------
	 * Parallax
	 * -------------------------------------------------------------- */
	var para = $$('.by-try__img img, .by-split__img img, .by-sellband__img img, .by-hero__photo img, .by-article__img img');
	para.forEach(function (img) { img.setAttribute('data-by-parallax', ''); });
	if (para.length) {
		scrollJobs.push(function () {
			var vh = window.innerHeight;
			para.forEach(function (img) {
				var box = img.parentNode.getBoundingClientRect();
				if (box.bottom < -100 || box.top > vh + 100) { return; }
				var mid = (box.top + box.height / 2 - vh / 2) / vh;
				var strength = img.closest('.by-hero__photo') ? 40 : 60;
				img.style.setProperty('--by-py', (mid * -strength).toFixed(1) + 'px');
				img.style.setProperty('--by-ps', '1.12');
			});
		});
	}

	/* Ticker speeds up with scroll velocity */
	var ticker = $('.by-ticker__track');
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
			var card = e.target.closest('.by-card, .by-family a, .by-fee, .by-role');
			if (!card || card._rnTilt || card.closest('.by-dash')) { return; }
			card._rnTilt = true;
			var glare = document.createElement('span');
			glare.className = 'by-glare';
			glare.setAttribute('aria-hidden', 'true');
			card.appendChild(glare);
			var max = card.classList.contains('by-fee') || card.classList.contains('by-role') ? 5 : 8;
			card.addEventListener('pointermove', function (ev) {
				if (card.hasAttribute('data-by-reveal')) { return; }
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
		$$('.by-btn--primary, .by-btn--sell, .by-search button, .by-save').forEach(function (b) {
			b.classList.add('by-magnetic');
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
		$$('.by-gallery__main').forEach(function (g) {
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
		var b = e.target.closest('.by-btn');
		if (!b) { return; }
		var r = b.getBoundingClientRect();
		var size = Math.max(r.width, r.height) * 2.2;
		var dot = document.createElement('span');
		dot.className = 'by-ripple';
		dot.style.width = dot.style.height = size + 'px';
		dot.style.left = (e.clientX - r.left - size / 2) + 'px';
		dot.style.top = (e.clientY - r.top - size / 2) + 'px';
		b.appendChild(dot);
		setTimeout(function () { dot.remove(); }, 750);
	});

	/* Heart burst when something is saved */
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('[data-by-save]');
		if (!btn || btn.getAttribute('aria-pressed') === 'true') { return; }
		btn.classList.remove('is-popping');
		void btn.offsetWidth;
		btn.classList.add('is-popping');
		var r = btn.getBoundingClientRect();
		var burst = document.createElement('span');
		burst.className = 'by-burst';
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
		var a = e.target.closest('.by-card a[href]');
		if (!a || e.metaKey || e.ctrlKey || e.shiftKey || e.button) { return; }
		var img = $('.by-card__media img', a.closest('.by-card'));
		$$('.by-card__media img').forEach(function (i) { i.style.viewTransitionName = ''; });
		$$('[data-by-gallery-main]').forEach(function (i) { i.style.viewTransitionName = 'none'; });
		if (img) { img.style.viewTransitionName = 'by-photo'; }
	});

	/* -----------------------------------------------------------------
	 * Tabs: sliding pill under the selected tab
	 * -------------------------------------------------------------- */
	$$('.by-dealtabs__list, .by-auth__tabs').forEach(function (list) {
		var pill = document.createElement('span');
		pill.className = 'by-tabpill';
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
	$$('[data-by-gallery]').forEach(function (g) {
		var main = $('[data-by-gallery-main]', g);
		if (!main) { return; }
		$$('[data-by-gallery-src]', g).forEach(function (b) {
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
	$$('.by-faq__item').forEach(function (d) {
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
	$$('.by-thread').forEach(function (t) {
		$$('.by-msg', t).slice(-12).forEach(function (m, i) { m.style.setProperty('--i', i); });
	});

	/* Footer: a giant wordmark */
	var footer = $('.by-footer');
	var word = $('.by-logo--footer .by-logo__word');
	if (footer && word) {
		var giant = document.createElement('div');
		giant.className = 'by-footer__giant';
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
		c.className = 'by-cursor';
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
			var card = t.closest && t.closest('.by-card__media, .by-family a, .by-hero__photo, .by-post-card__media');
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
