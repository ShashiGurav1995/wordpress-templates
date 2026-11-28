/**
 * Lullhaven Motion — the lullaby animation engine.
 *
 * Every effect is decorative and progressive: the boot script in <head> only adds
 * html.lh-motion when motion is allowed, and content is fully usable without this file.
 * One shared requestAnimationFrame loop drives all continuous effects and pauses when
 * the tab is hidden or the effect is off-screen.
 */
(() => {
	'use strict';

	const w = window;
	const d = document;
	const root = d.documentElement;
	if (!root.classList.contains('lh-motion')) { return; }
	w.lhMotionBooted = true;

	const cfg = w.lhMotion || { level: 'extreme', i18n: {} };
	const EXTREME = cfg.level === 'extreme';
	const FINE = w.matchMedia('(pointer: fine)').matches && w.matchMedia('(hover: hover)').matches;
	const SMALL = w.matchMedia('(max-width: 860px)').matches;

	const $ = (s, c) => (c || d).querySelector(s);
	const $$ = (s, c) => Array.from((c || d).querySelectorAll(s));
	const clamp = (v, a, b) => Math.min(b, Math.max(a, v));
	const rand = (a, b) => a + Math.random() * (b - a);
	const esc = (s) => s.replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

	/* ------------------------------------------------------------------
	 * Shared loop, scroll state, reveal observer
	 * ---------------------------------------------------------------- */
	const loops = new Set();
	let running = false;
	let last = 0;
	function frame(t) {
		const dt = Math.min(0.05, (t - (last || t)) / 1000) || 0.016;
		last = t;
		loops.forEach((fn) => { if (fn(t, dt) === false) { loops.delete(fn); } });
		if (loops.size && !d.hidden) { w.requestAnimationFrame(frame); } else { running = false; last = 0; }
	}
	function loop(fn) {
		loops.add(fn);
		if (!running && !d.hidden) { running = true; w.requestAnimationFrame(frame); }
	}
	d.addEventListener('visibilitychange', () => {
		if (!d.hidden && loops.size && !running) { running = true; w.requestAnimationFrame(frame); }
	});

	const scroll = { y: w.scrollY, v: 0, dir: 0 };
	const scrollSubs = [];
	let scrollTick = false;
	w.addEventListener('scroll', () => {
		if (scrollTick) { return; }
		scrollTick = true;
		w.requestAnimationFrame(() => {
			const y = w.scrollY;
			scroll.v = scroll.v * 0.6 + (y - scroll.y) * 0.4;
			scroll.dir = Math.sign(y - scroll.y) || scroll.dir;
			scroll.y = y;
			scrollSubs.forEach((fn) => fn());
			scrollTick = false;
		});
	}, { passive: true });
	// Let the scroll velocity relax back to zero when scrolling stops.
	setInterval(() => { scroll.v *= 0.5; }, 120);

	const io = 'IntersectionObserver' in w;
	function reveal(els, fn, opts) {
		els = Array.from(els).filter(Boolean);
		if (!els.length) { return; }
		if (!io) { els.forEach((el) => fn(el)); return; }
		// Chromium measures a target through its own clip-path, so an element that starts fully
		// clipped (e.g. the consult iris at circle(0%)) never intersects. Watch its parent instead.
		const proxies = new Map();
		const make = (o) => new IntersectionObserver((entries, ob) => {
			entries.forEach((e) => {
				if (!e.isIntersecting) { return; }
				ob.unobserve(e.target);
				(proxies.get(e.target) || [e.target]).forEach((el) => fn(el));
				proxies.delete(e.target);
			});
		}, o);
		const normal = make(Object.assign({ threshold: 0.18, rootMargin: '0px 0px -6% 0px' }, opts || {}));
		// Elements taller than the screen could never reach a ratio threshold, so they reveal on first sight.
		const tall = make({ threshold: 0, rootMargin: '0px 0px -15% 0px' });
		els.forEach((el) => {
			const clipped = el.parentElement && w.getComputedStyle(el).clipPath !== 'none';
			const target = clipped ? el.parentElement : el;
			if (clipped) { proxies.set(target, (proxies.get(target) || []).concat(el)); }
			const big = target.offsetHeight > w.innerHeight * 0.8;
			(big ? tall : normal).observe(target);
		});
	}
	function whileVisible(el, onChange) {
		if (!io) { onChange(true); return; }
		new IntersectionObserver((entries) => onChange(entries[0].isIntersecting), { threshold: 0 }).observe(el);
	}
	const introDelay = () => (root.classList.contains('lh-intro-on') ? 1900 : 0);

	/* ------------------------------------------------------------------
	 * 1. Lullaby intro (once per session)
	 * ---------------------------------------------------------------- */
	function intro() {
		if (!root.classList.contains('lh-intro-on')) { return; }
		let done = false;
		const end = () => {
			if (done) { return; }
			done = true;
			root.classList.add('lh-intro-out');
			setTimeout(() => root.classList.remove('lh-intro-on', 'lh-intro-out'), 750);
		};
		const timer = setTimeout(end, 1900);
		const skip = () => { clearTimeout(timer); end(); };
		d.addEventListener('keydown', skip, { once: true });
		d.addEventListener('pointerdown', skip, { once: true });
	}

	/* ------------------------------------------------------------------
	 * 2. Split-text "lullaby wave" for headings
	 * ---------------------------------------------------------------- */
	function splitInto(el, wordClass, charClass) {
		if (el.dataset.lhSplit || el.children.length) { return false; }
		const text = el.textContent.replace(/\s+/g, ' ').trim();
		if (!text) { return false; }
		el.dataset.lhSplit = '1';
		let i = 0;
		const words = text.split(' ').map((word) => {
			const inner = charClass
				? Array.from(word).map((ch) => `<span class="${charClass}" style="--i:${i++}">${esc(ch)}</span>`).join('')
				: `<span class="lh-hang__word" style="--i:${i++}">${esc(word)}</span>`;
			return `<span class="${wordClass}">${inner}</span>`;
		});
		el.innerHTML = `<span class="screen-reader-text">${esc(text)}</span><span class="lh-split" aria-hidden="true">${words.join(' ')}</span>`;
		return true;
	}
	function splitTitles() {
		const sel = '.lh-section__title, .lh-page__title, .lh-landing__title, .lh-archive-hero__title, .lh-article__title, .product_title, .lh-compare__title, .lh-faq__title, .lh-consult__copy h2, .lh-404 h1';
		const els = $$(sel).filter((el) => splitInto(el, 'lh-w', 'lh-c'));
		els.forEach((el) => el.classList.add('lh-wave'));
		reveal(els, (el) => {
			const wait = el.closest('.lh-hero, .lh-landing__hero, .lh-archive-hero') ? introDelay() : 0;
			setTimeout(() => el.classList.add('is-in'), wait);
			// After the entrance, switch to the hover-only idle wave so leaving doesn't replay the entrance.
			setTimeout(() => el.classList.add('is-done'), wait + 1000 + $$('.lh-c', el).length * 26);
		});
	}

	/* ------------------------------------------------------------------
	 * 3. Crib-mobile hero headline: words hang on strings and swing
	 * ---------------------------------------------------------------- */
	function cribMobile() {
		const title = $('.lh-hero__title');
		if (!title || !splitInto(title, 'lh-hang', null)) { return; }
		title.classList.add('lh-mobile');
		const hero = $('.lh-hero');
		const words = $$('.lh-hang__word', title).map((el, i) => ({ el, a: 0, v: rand(-1.4, 1.4), i }));
		const hangs = $$('.lh-hang', title);

		// Drop in, one by one, with a bounce.
		hangs.forEach((h, i) => {
			h.animate([
				{ transform: 'translateY(-140%)', opacity: 0 },
				{ transform: 'translateY(12%)', opacity: 1, offset: 0.62 },
				{ transform: 'translateY(-5%)', offset: 0.82 },
				{ transform: 'translateY(0)', opacity: 1 }
			], { duration: 900, delay: introDelay() + 140 * i, easing: 'cubic-bezier(.3,.7,.3,1)', fill: 'backwards' });
		});

		let active = false;
		const K = 34; // spring stiffness
		const C = 2.1; // damping
		const step = (t, dt) => {
			let energy = 0;
			words.forEach((wd) => {
				wd.v += (-K * wd.a - C * wd.v) * dt;
				wd.a = clamp(wd.a + wd.v * dt, -0.55, 0.55);
				energy += Math.abs(wd.a) + Math.abs(wd.v);
				wd.el.style.transform = `rotate(${wd.a.toFixed(4)}rad)`;
			});
			if (energy < 0.004) { active = false; return false; }
			return true;
		};
		const kick = () => { if (!active) { active = true; loop(step); } };
		setTimeout(kick, introDelay() + 200);

		// Pointer: words near the cursor get nudged by its horizontal speed.
		let px = null;
		let pt = 0;
		if (hero) {
			hero.addEventListener('pointermove', (e) => {
				const now = performance.now();
				if (px !== null) {
					const vx = (e.clientX - px) / Math.max(8, now - pt);
					words.forEach((wd) => {
						const r = wd.el.getBoundingClientRect();
						const dist = Math.hypot(e.clientX - (r.left + r.width / 2), e.clientY - (r.top + r.height / 2));
						if (dist < 220) { wd.v += vx * 1.1 * (1 - dist / 220); }
					});
					kick();
				}
				px = e.clientX;
				pt = now;
			});
			hero.addEventListener('pointerleave', () => { px = null; });
		}
		// Scrolling sets the whole mobile swaying.
		scrollSubs.push(() => {
			if (scroll.y > w.innerHeight) { return; }
			words.forEach((wd, i) => { wd.v += scroll.v * 0.0035 * (i % 2 ? 1 : -0.8); });
			kick();
		});
		// Mobile devices: tilt nudges the mobile too.
		w.addEventListener('deviceorientation', (e) => {
			if (e.gamma == null || scroll.y > w.innerHeight) { return; }
			words.forEach((wd) => { wd.v += clamp(e.gamma, -30, 30) * 0.0009; });
			kick();
		});
	}

	/* ------------------------------------------------------------------
	 * 4. Constellation sky behind the hero
	 * ---------------------------------------------------------------- */
	function constellation() {
		const hero = $('.lh-hero');
		if (!hero) { return; }
		const canvas = d.createElement('canvas');
		canvas.className = 'lh-sky';
		canvas.setAttribute('aria-hidden', 'true');
		hero.prepend(canvas);
		const ctx = canvas.getContext('2d');
		const dpr = Math.min(2, w.devicePixelRatio || 1);
		let W = 0;
		let H = 0;
		let stars = [];
		const pointer = { x: -999, y: -999, on: false };

		const size = () => {
			const r = hero.getBoundingClientRect();
			W = r.width; H = r.height;
			canvas.width = W * dpr; canvas.height = H * dpr;
			canvas.style.width = W + 'px'; canvas.style.height = H + 'px';
			ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
			const n = Math.min(SMALL ? 34 : 90, Math.round((W * H) / 14000));
			stars = Array.from({ length: n }, () => ({
				x: rand(0, W), y: rand(0, H), vx: rand(-6, 6), vy: rand(-4, 4),
				r: rand(0.6, 2.2), tw: rand(0.6, 2.2), ph: rand(0, 6.28)
			}));
		};
		size();
		if ('ResizeObserver' in w) { new ResizeObserver(size).observe(hero); }

		hero.addEventListener('pointermove', (e) => {
			const r = canvas.getBoundingClientRect();
			pointer.x = e.clientX - r.left; pointer.y = e.clientY - r.top; pointer.on = true;
		});
		hero.addEventListener('pointerleave', () => { pointer.on = false; });

		let visible = false;
		const draw = (t, dt) => {
			if (!visible) { return false; }
			ctx.clearRect(0, 0, W, H);
			const near = [];
			for (const s of stars) {
				s.x += s.vx * dt; s.y += s.vy * dt;
				if (s.x < -10) { s.x = W + 10; } else if (s.x > W + 10) { s.x = -10; }
				if (s.y < -10) { s.y = H + 10; } else if (s.y > H + 10) { s.y = -10; }
				const a = 0.25 + 0.3 * Math.sin(t * 0.001 * s.tw + s.ph);
				ctx.beginPath();
				ctx.fillStyle = `rgba(36,86,79,${a.toFixed(3)})`;
				ctx.arc(s.x, s.y, s.r, 0, 6.283);
				ctx.fill();
				if (pointer.on) {
					const dist = Math.hypot(s.x - pointer.x, s.y - pointer.y);
					if (dist < 170) { near.push(s); s.dist = dist; }
				}
			}
			if (pointer.on) {
				ctx.lineWidth = 1;
				near.forEach((s, i) => {
					ctx.strokeStyle = `rgba(185,79,49,${(0.38 * (1 - s.dist / 170)).toFixed(3)})`;
					ctx.beginPath(); ctx.moveTo(s.x, s.y); ctx.lineTo(pointer.x, pointer.y); ctx.stroke();
					for (let j = i + 1; j < near.length; j++) {
						const o = near[j];
						const dd = Math.hypot(s.x - o.x, s.y - o.y);
						if (dd < 110) {
							ctx.strokeStyle = `rgba(36,86,79,${(0.28 * (1 - dd / 110)).toFixed(3)})`;
							ctx.beginPath(); ctx.moveTo(s.x, s.y); ctx.lineTo(o.x, o.y); ctx.stroke();
						}
					}
				});
				// The cursor itself is the brightest star.
				ctx.fillStyle = 'rgba(246,201,168,.9)';
				ctx.beginPath(); ctx.arc(pointer.x, pointer.y, 3, 0, 6.283); ctx.fill();
			}
			return true;
		};
		whileVisible(hero, (on) => { visible = on; if (on) { loop(draw); } });
	}

	/* ------------------------------------------------------------------
	 * 5. Living blob mask on the hero photo
	 * ---------------------------------------------------------------- */
	function blob() {
		const img = $('.lh-hero__media img');
		const path = $('#lh-blob path');
		if (!img || !path) { return; }
		img.classList.add('lh-blobbed');
		const N = 7;
		const pull = { x: 0.5, y: 0.5, on: false };
		const media = img.parentElement;
		media.addEventListener('pointermove', (e) => {
			const r = img.getBoundingClientRect();
			pull.x = (e.clientX - r.left) / r.width; pull.y = (e.clientY - r.top) / r.height; pull.on = true;
		});
		media.addEventListener('pointerleave', () => { pull.on = false; });

		const shape = (t) => {
			const pts = [];
			for (let i = 0; i < N; i++) {
				const ang = (i / N) * Math.PI * 2 - Math.PI / 2;
				let r = 0.445 + 0.035 * Math.sin(t * 0.0009 + i * 1.7) + 0.02 * Math.sin(t * 0.0014 + i * 2.9);
				if (pull.on) {
					const dx = Math.cos(ang) * 0.45 + 0.5 - pull.x;
					const dy = Math.sin(ang) * 0.45 + 0.5 - pull.y;
					r += 0.04 * Math.max(0, 1 - Math.hypot(dx, dy) / 0.45);
				}
				pts.push([0.5 + Math.cos(ang) * r, 0.5 + Math.sin(ang) * r]);
			}
			// Closed Catmull-Rom spline → cubic Béziers.
			const P = (k) => pts[(k + N) % N];
			let dstr = `M${P(0)[0].toFixed(4)},${P(0)[1].toFixed(4)}`;
			for (let i = 0; i < N; i++) {
				const p0 = P(i - 1), p1 = P(i), p2 = P(i + 1), p3 = P(i + 2);
				const c1 = [p1[0] + (p2[0] - p0[0]) / 6, p1[1] + (p2[1] - p0[1]) / 6];
				const c2 = [p2[0] - (p3[0] - p1[0]) / 6, p2[1] - (p3[1] - p1[1]) / 6];
				dstr += ` C${c1[0].toFixed(4)},${c1[1].toFixed(4)} ${c2[0].toFixed(4)},${c2[1].toFixed(4)} ${p2[0].toFixed(4)},${p2[1].toFixed(4)}`;
			}
			return dstr + 'Z';
		};
		let visible = false;
		let skip = false;
		const tick = (t) => {
			if (!visible) { return false; }
			skip = !skip;
			if (!skip) { path.setAttribute('d', shape(t)); }
			return true;
		};
		whileVisible(img, (on) => { visible = on; if (on) { loop(tick); } });
	}

	/* ------------------------------------------------------------------
	 * 6. Safety-passport verification scan
	 * ---------------------------------------------------------------- */
	function passportScan() {
		const cards = $$('.lh-passport-card, .lh-passport');
		cards.forEach((card) => {
			$$('.lh-passport-card__chips span, .lh-chip', card).forEach((c, i) => c.style.setProperty('--i', i));
			$$('.lh-chip svg path', card).forEach((p) => p.setAttribute('pathLength', '1'));
		});
		reveal(cards, (card) => setTimeout(() => card.classList.add('is-scanned'), card.closest('.lh-hero') ? introDelay() + 900 : 150));
	}

	/* ------------------------------------------------------------------
	 * 7. Category tiles drop and bounce; age beads slide on a string
	 * ---------------------------------------------------------------- */
	function categories() {
		const grid = $('.lh-cat-grid');
		if (grid) {
			$$(':scope > li', grid).forEach((li, i) => li.style.setProperty('--i', i));
			reveal([grid], (g) => g.classList.add('is-in'));
		}
		const rows = $$('.lh-finder .lh-pill-row, .lh-archive-hero .lh-pill-row');
		rows.forEach((row) => $$(':scope > li', row).forEach((li, i) => li.style.setProperty('--i', i)));
		reveal(rows, (row) => row.classList.add('is-in'));
	}

	/* ------------------------------------------------------------------
	 * 8. Product cards: diagonal blanket unwrap + stamped badges
	 * ---------------------------------------------------------------- */
	function productCards(scope) {
		const cards = $$('ul.products > li.product', scope).filter((li) => !li.dataset.lhCard);
		cards.forEach((li) => {
			li.dataset.lhCard = '1';
			const list = li.parentElement;
			const siblings = Array.from(list.children);
			const cols = Math.max(1, getComputedStyle(list).gridTemplateColumns.split(' ').length);
			const idx = siblings.indexOf(li);
			li.style.setProperty('--d', `${((idx % cols) * 110) + (Math.floor(idx / cols) % 2) * 60}ms`);
			li.classList.add('lh-unwrap');
		});
		reveal(cards, (li) => {
			li.classList.add('is-in');
			if (EXTREME) { $$('.price .woocommerce-Price-amount', li).filter((a) => !a.closest('del')).forEach((a) => odometer(a, parseInt(li.style.getPropertyValue('--d'), 10) + 500)); }
		}, { threshold: 0.12 });
	}

	/* ------------------------------------------------------------------
	 * 9. Odometer prices
	 * ---------------------------------------------------------------- */
	function odometer(amount, delay) {
		if (amount.dataset.lhOdo) { return; }
		amount.dataset.lhOdo = '1';
		const bdi = amount.querySelector('bdi') || amount;
		const vis = bdi.cloneNode(true);
		vis.setAttribute('aria-hidden', 'true');
		vis.classList.add('lh-odo-wrap');
		bdi.classList.add('screen-reader-text');
		bdi.after(vis);
		const walker = d.createTreeWalker(vis, NodeFilter.SHOW_TEXT);
		const nodes = [];
		while (walker.nextNode()) { nodes.push(walker.currentNode); }
		let j = 0;
		nodes.forEach((n) => {
			if (!/\d/.test(n.nodeValue)) { return; }
			const frag = d.createDocumentFragment();
			Array.from(n.nodeValue).forEach((ch) => {
				if (/\d/.test(ch)) {
					const s = d.createElement('span');
					s.className = 'lh-odo';
					s.style.setProperty('--n', String(Number(ch) + 10));
					s.style.setProperty('--j', String(j++));
					s.innerHTML = '<span class="lh-odo__strip">' + '01234567890123456789'.split('').map((x) => `<span>${x}</span>`).join('') + '</span>';
					frag.appendChild(s);
				} else {
					const t = d.createElement('span');
					t.textContent = ch;
					frag.appendChild(t);
				}
			});
			n.parentNode.replaceChild(frag, n);
		});
		setTimeout(() => vis.classList.add('is-rolled'), Math.max(40, delay || 0));
	}
	function prices() {
		// Struck-through "was" prices are skipped: line-through can't reach inside the odometer's boxes.
		const amounts = $$('.summary .price .woocommerce-Price-amount, .lh-price-card__price .woocommerce-Price-amount').filter((a) => !a.closest('del'));
		reveal(amounts, (a) => odometer(a, 200));
	}

	/* ------------------------------------------------------------------
	 * 10. Fly-to-cart, cart gulp and star burst
	 * ---------------------------------------------------------------- */
	function burst(x, y, count, spread) {
		const colors = ['#f6c9a8', '#f7e7b0', '#24564f', '#b94f31', '#cfe0d5'];
		for (let i = 0; i < count; i++) {
			const s = d.createElement('span');
			s.className = 'lh-spark';
			s.style.left = x + 'px';
			s.style.top = y + 'px';
			s.style.background = colors[i % colors.length];
			d.body.appendChild(s);
			const ang = rand(0, Math.PI * 2);
			const dist = rand(spread * 0.4, spread);
			s.animate([
				{ transform: 'translate(-50%,-50%) scale(0) rotate(0deg)', opacity: 1 },
				{ transform: `translate(calc(-50% + ${Math.cos(ang) * dist * 0.7}px), calc(-50% + ${Math.sin(ang) * dist * 0.7}px)) scale(1.3) rotate(120deg)`, opacity: 1, offset: 0.45 },
				{ transform: `translate(calc(-50% + ${Math.cos(ang) * dist}px), calc(-50% + ${Math.sin(ang) * dist + 30}px)) scale(0) rotate(260deg)`, opacity: 0 }
			], { duration: rand(700, 1100), easing: 'cubic-bezier(.2,.7,.3,1)' }).onfinish = () => s.remove();
		}
	}
	function gulp(el) {
		el.classList.remove('is-gulp');
		void el.offsetWidth;
		el.classList.add('is-gulp');
		el.addEventListener('animationend', () => el.classList.remove('is-gulp'), { once: true });
	}
	function flyToCart(img, done) {
		const cart = $('.lh-cart-btn');
		if (!img || !cart) { if (done) { done(); } return; }
		const a = img.getBoundingClientRect();
		const b = cart.getBoundingClientRect();
		if (!a.width) { if (done) { done(); } return; }
		const clone = img.cloneNode(true);
		clone.removeAttribute('srcset');
		clone.removeAttribute('sizes');
		clone.className = 'lh-flyer';
		Object.assign(clone.style, { left: a.left + 'px', top: a.top + 'px', width: a.width + 'px', height: a.height + 'px' });
		d.body.appendChild(clone);
		const ex = b.left + b.width / 2 - (a.left + a.width / 2);
		const ey = b.top + b.height / 2 - (a.top + a.height / 2);
		const cx = ex * 0.35;
		const cy = Math.min(0, ey) - 240;
		const frames = [];
		for (let k = 0; k <= 16; k++) {
			const t = k / 16;
			const x = 2 * (1 - t) * t * cx + t * t * ex;
			const y = 2 * (1 - t) * t * cy + t * t * ey;
			const s = 1 - t * 0.9;
			frames.push({ transform: `translate(${x.toFixed(1)}px,${y.toFixed(1)}px) scale(${s.toFixed(3)}) rotate(${(t * 32).toFixed(1)}deg)`, borderRadius: `${(10 + t * 40).toFixed(0)}%`, opacity: t > 0.92 ? 0.3 : 1 });
		}
		clone.animate(frames, { duration: 880, easing: 'cubic-bezier(.5,0,.25,1)' }).onfinish = () => {
			clone.remove();
			gulp(cart);
			const r = cart.getBoundingClientRect();
			burst(r.left + r.width / 2, r.top + r.height / 2, 16, 70);
			if (done) { done(); }
		};
	}
	function cart() {
		w.lhMotionDrawerDelay = 950;
		d.addEventListener('click', (e) => {
			const btn = e.target.closest('.ajax_add_to_cart');
			if (!btn) { return; }
			const holder = btn.closest('li.product, .lh-price-card, td, .product');
			let img = holder && holder.querySelector('img');
			if (!img && btn.closest('.lh-compare__table')) {
				const col = btn.closest('td').cellIndex;
				const head = btn.closest('table').tHead.rows[0].cells[col];
				img = head && head.querySelector('img');
			}
			if (img) { flyToCart(img); }
		}, true);

		// Single product page: fly the gallery photo, then submit for real.
		const form = $('form.cart');
		if (form && typeof form.requestSubmit === 'function') {
			form.addEventListener('submit', (e) => {
				if (form.dataset.lhFlown || form.classList.contains('variations_form') && !form.querySelector('[name="variation_id"]').value) { return; }
				e.preventDefault();
				form.dataset.lhFlown = '1';
				const submitter = e.submitter;
				flyToCart($('.woocommerce-product-gallery__image img'), () => form.requestSubmit(submitter && submitter.form === form ? submitter : undefined));
			});
		}

		if (w.jQuery) {
			w.jQuery(d.body).on('added_to_cart wc_fragments_refreshed', () => {
				const c = $('.lh-cart-count');
				if (c) { c.classList.add('is-flip'); }
			});
		}
	}

	/* ------------------------------------------------------------------
	 * 11. Compare scale tips
	 * ---------------------------------------------------------------- */
	function compareTip() {
		d.addEventListener('click', (e) => {
			const btn = e.target.closest('[data-lh-compare]');
			if (!btn) { return; }
			const ico = btn.querySelector('svg');
			if (!ico) { return; }
			ico.classList.remove('is-tip');
			void ico.offsetWidth;
			ico.classList.add('is-tip');
		});
	}

	/* ------------------------------------------------------------------
	 * 12. Certification marquee (speeds up and skews with scrolling)
	 * ---------------------------------------------------------------- */
	function marquee() {
		// The certification row is the one whose pills carry shield icons.
		const lists = $$('.lh-finder .lh-pill-row').filter((l) => l.querySelector('.lh-ico'));
		lists.forEach((list) => {
			const wrap = d.createElement('div');
			wrap.className = 'lh-marquee';
			list.parentNode.insertBefore(wrap, list);
			wrap.appendChild(list);
			list.classList.add('lh-marquee__track');
			Array.from(list.children).forEach((li) => {
				const c = li.cloneNode(true);
				c.setAttribute('aria-hidden', 'true');
				$$('a', c).forEach((a) => a.setAttribute('tabindex', '-1'));
				list.appendChild(c);
			});
			let x = 0;
			let skew = 0;
			let paused = false;
			let visible = false;
			wrap.addEventListener('pointerenter', () => { paused = true; });
			wrap.addEventListener('pointerleave', () => { paused = false; });
			wrap.addEventListener('focusin', () => { paused = true; });
			wrap.addEventListener('focusout', () => { paused = false; });
			const tick = (t, dt) => {
				if (!visible) { return false; }
				const half = list.scrollWidth / 2;
				const speed = paused ? 0 : 38 + Math.abs(scroll.v) * 9;
				x -= speed * dt * (scroll.dir < 0 ? -1 : 1);
				if (x <= -half) { x += half; } else if (x > 0) { x -= half; }
				skew += (clamp(-scroll.v * 0.35, -9, 9) - skew) * 0.12;
				list.style.transform = `translate3d(${x.toFixed(1)}px,0,0) skewX(${skew.toFixed(2)}deg)`;
				return true;
			};
			whileVisible(wrap, (on) => { visible = on; if (on) { loop(tick); } });
		});
	}

	/* ------------------------------------------------------------------
	 * 13. Announcement bar message flipper
	 * ---------------------------------------------------------------- */
	function announcer() {
		const p = $('.lh-announce__inner > p:first-child');
		if (!p) { return; }
		const parts = p.textContent.split('·').map((s) => s.trim()).filter(Boolean);
		if (parts.length < 2) { return; }
		p.innerHTML = `<span class="screen-reader-text">${esc(p.textContent)}</span><span class="lh-flip" aria-hidden="true">${parts.map((s, i) => `<span class="lh-flip__item${i ? '' : ' is-on'}">${esc(s)}</span>`).join('')}</span>`;
		const items = $$('.lh-flip__item', p);
		let i = 0;
		setInterval(() => {
			if (d.hidden) { return; }
			items[i].classList.remove('is-on');
			items[i].classList.add('is-off');
			const prev = items[i];
			setTimeout(() => prev.classList.remove('is-off'), 700);
			i = (i + 1) % items.length;
			items[i].classList.add('is-on');
		}, 3200);
	}

	/* ------------------------------------------------------------------
	 * 14. Consult banner: iris reveal + scroll-scrubbed photo
	 * ---------------------------------------------------------------- */
	function consult() {
		const box = $('.lh-consult');
		if (!box) { return; }
		reveal([box], (b) => b.classList.add('is-in'), { threshold: 0.25 });
		const img = $('.lh-consult__img', box);
		if (!img || !EXTREME) { return; }
		let visible = false;
		const update = () => {
			if (!visible) { return; }
			const r = box.getBoundingClientRect();
			const p = clamp(1 - (r.top + r.height) / (w.innerHeight + r.height), 0, 1);
			img.style.transform = `scale(${(1.28 - p * 0.28).toFixed(3)}) translateY(${((p - 0.5) * -30).toFixed(1)}px)`;
		};
		whileVisible(box, (on) => { visible = on; update(); });
		scrollSubs.push(update);
	}

	/* ------------------------------------------------------------------
	 * 15. Reviews deal out like a deck; histogram fills
	 * ---------------------------------------------------------------- */
	function reviews() {
		$$('.lh-reviews__list').forEach((list) => {
			const cards = $$('.lh-review-card', list);
			if (!cards.length) { return; }
			const first = cards[0].getBoundingClientRect();
			cards.forEach((c, i) => {
				const r = c.getBoundingClientRect();
				c.style.setProperty('--dx', `${(first.left - r.left).toFixed(0)}px`);
				c.style.setProperty('--dy', `${(first.top - r.top).toFixed(0)}px`);
				c.style.setProperty('--r', `${rand(-11, 11).toFixed(1)}deg`);
				c.style.setProperty('--i', i);
				c.style.zIndex = String(cards.length - i);
			});
			list.classList.add('is-stacked');
			reveal([list], (l) => setTimeout(() => { l.classList.remove('is-stacked'); l.classList.add('is-dealt'); }, 120), { threshold: 0.15 });
		});
		const hist = $$('.lh-histogram');
		reveal(hist, (h) => {
			h.classList.add('is-in');
			const avg = $('.lh-histogram__avg', h);
			const node = avg && avg.firstChild;
			if (node && node.nodeType === 3) {
				const target = parseFloat(node.nodeValue);
				if (!isNaN(target)) {
					const start = performance.now();
					loop((t) => {
						const p = clamp((t - start) / 1200, 0, 1);
						node.nodeValue = (target * (1 - Math.pow(1 - p, 3))).toFixed(1);
						return p < 1;
					});
				}
			}
		});
	}

	/* ------------------------------------------------------------------
	 * 16. Promise + trust icons draw themselves; blocks unfold like blankets
	 * ---------------------------------------------------------------- */
	function drawings() {
		$$('.lh-promise__icon svg, .lh-trustbar__icon svg, .lh-standard-card__icon svg').forEach((svg) => {
			$$('path, circle, rect', svg).forEach((p) => p.setAttribute('pathLength', '1'));
			svg.classList.add('lh-draw');
		});
		const unfold = $$('.lh-promise__item, .lh-trustbar__item');
		unfold.forEach((el) => el.style.setProperty('--i', Array.from(el.parentElement.children).indexOf(el)));
		reveal(unfold, (el) => el.classList.add('is-in'));
	}

	/* ------------------------------------------------------------------
	 * 17. Generic "sway-in" for content blocks (staggered per parent)
	 * ---------------------------------------------------------------- */
	function swayIns() {
		const sel = '.lh-guide, .lh-post-card, .lh-standard-card, .lh-faq__item, .lh-order-card, .lh-article__cta, .lh-booking .lh-form, .lh-timeline-wrap, .lh-compare-empty, .woocommerce-tabs, .lh-landing__body > p, .lh-landing__body > h2, .lh-content > p, .lh-content > h2, .cart_totals, .woocommerce-MyAccount-navigation';
		const els = $$(sel);
		els.forEach((el) => {
			el.classList.add('lh-sway');
			const sibs = Array.from(el.parentElement.children).filter((c) => c.matches(sel));
			el.style.setProperty('--i', Math.min(6, sibs.indexOf(el)));
		});
		reveal(els, (el) => el.classList.add('is-in'), { threshold: 0.1 });
	}

	/* ------------------------------------------------------------------
	 * 18. Timeline, compare table, pricing cards
	 * ---------------------------------------------------------------- */
	function structured() {
		const tl = $$('.lh-timeline');
		reveal(tl, (el) => el.classList.add('is-in'));

		$$('.lh-compare__table').forEach((t) => {
			$$('tbody tr', t).forEach((tr, i) => tr.style.setProperty('--i', i));
			$$('.lh-compare-list svg path', t).forEach((p) => p.setAttribute('pathLength', '1'));
		});
		reveal($$('.lh-compare__table'), (t) => t.classList.add('is-in'), { threshold: 0.08 });

		const cards = $$('.lh-price-card');
		cards.forEach((c, i) => c.style.setProperty('--i', i));
		reveal(cards, (c) => c.classList.add('is-in'));
	}

	/* ------------------------------------------------------------------
	 * 19. Moon-phase scroll meter
	 * ---------------------------------------------------------------- */
	function moon() {
		const btn = $('[data-lh-moon]');
		if (!btn) { return; }
		const shade = $('.lh-moon__shade', btn);
		const ring = $('.lh-moon__ring', btn);
		const update = () => {
			const max = Math.max(1, d.documentElement.scrollHeight - w.innerHeight);
			const p = clamp(scroll.y / max, 0, 1);
			shade.setAttribute('cx', (24 - p * 30).toFixed(2));
			ring.style.strokeDashoffset = (1 - p).toFixed(4);
			btn.hidden = scroll.y < 400;
			btn.classList.toggle('is-full', p > 0.985);
		};
		scrollSubs.push(update);
		update();
		btn.addEventListener('click', () => {
			w.scrollTo({ top: 0, behavior: 'smooth' });
			const r = btn.getBoundingClientRect();
			burst(r.left + r.width / 2, r.top + r.height / 2, 12, 60);
		});
	}

	/* ------------------------------------------------------------------
	 * 20. Header: tucks away on scroll down; swinging nav "string"
	 * ---------------------------------------------------------------- */
	function header() {
		const head = $('#masthead');
		if (head) {
			scrollSubs.push(() => {
				const tuck = scroll.y > 320 && scroll.dir > 0 && !root.classList.contains('lh-locked') && !head.contains(d.activeElement);
				head.classList.toggle('is-tucked', tuck);
			});
		}
		const nav = $('.lh-primary-nav');
		if (!nav || !FINE) { return; }
		const ink = d.createElement('span');
		ink.className = 'lh-nav-ink';
		ink.setAttribute('aria-hidden', 'true');
		nav.appendChild(ink);
		nav.classList.add('has-ink');
		let lastX = null;
		const moveTo = (a) => {
			if (!a) { ink.style.opacity = '0'; return; }
			const nr = nav.getBoundingClientRect();
			const r = a.getBoundingClientRect();
			const x = r.left - nr.left + 10;
			ink.style.opacity = '1';
			ink.style.width = `${Math.max(12, r.width - 20)}px`;
			ink.style.transform = `translateX(${x}px)`;
			if (lastX !== null && Math.abs(x - lastX) > 2) {
				ink.animate([{ rotate: '0deg' }, { rotate: `${x > lastX ? -7 : 7}deg` }, { rotate: `${x > lastX ? 4 : -4}deg` }, { rotate: '0deg' }], { duration: 650, easing: 'ease-out' });
			}
			lastX = x;
		};
		const current = () => $('.current-menu-item > a, .current-product_cat-ancestor > a', nav);
		$$('.lh-menu--primary > li > a', nav).forEach((a) => {
			a.addEventListener('pointerenter', () => moveTo(a));
			a.addEventListener('focus', () => moveTo(a));
		});
		nav.addEventListener('pointerleave', () => moveTo(current()));
		w.addEventListener('resize', () => moveTo(current()));
		setTimeout(() => moveTo(current()), 300);
	}

	/* ------------------------------------------------------------------
	 * 21. Sliding tab ink (home collections + product tabs)
	 * ---------------------------------------------------------------- */
	function tabInk() {
		const groups = [
			{ wrap: $('.lh-tabs'), active: () => $('.lh-tabs [aria-selected="true"]') },
			{ wrap: $('.woocommerce-tabs ul.tabs'), active: () => $('.woocommerce-tabs ul.tabs li.active') }
		];
		groups.forEach((g) => {
			if (!g.wrap) { return; }
			g.wrap.classList.add('has-ink');
			const ink = d.createElement('span');
			ink.className = 'lh-tab-ink';
			ink.setAttribute('aria-hidden', 'true');
			g.wrap.appendChild(ink);
			const place = () => {
				const a = g.active();
				if (!a) { return; }
				ink.style.width = a.offsetWidth + 'px';
				ink.style.height = a.offsetHeight + 'px';
				ink.style.transform = `translate(${a.offsetLeft}px, ${a.offsetTop}px)`;
			};
			new MutationObserver(() => {
				place();
				// Newly shown product panel deals its cards again.
				$$('[role="tabpanel"]:not([hidden]) li.product.is-in').forEach((li) => {
					li.classList.remove('is-in');
					void li.offsetWidth;
					li.classList.add('is-in');
				});
			}).observe(g.wrap, { attributes: true, subtree: true, attributeFilter: ['aria-selected', 'class'] });
			w.addEventListener('resize', place);
			setTimeout(place, 50);
		});
	}

	/* ------------------------------------------------------------------
	 * 22. Sparkle cursor trail + halo
	 * ---------------------------------------------------------------- */
	function sparkleCursor() {
		const canvas = d.createElement('canvas');
		canvas.className = 'lh-trail';
		canvas.setAttribute('aria-hidden', 'true');
		const halo = d.createElement('div');
		halo.className = 'lh-halo';
		halo.setAttribute('aria-hidden', 'true');
		d.body.append(canvas, halo);
		const ctx = canvas.getContext('2d');
		const dpr = Math.min(2, w.devicePixelRatio || 1);
		const size = () => {
			canvas.width = w.innerWidth * dpr; canvas.height = w.innerHeight * dpr;
			ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
		};
		size();
		w.addEventListener('resize', size);
		const parts = [];
		const colors = ['246,201,168', '247,231,176', '36,86,79', '185,79,49'];
		const m = { x: -100, y: -100, hx: -100, hy: -100, lx: null, ly: null };
		let active = false;
		const star = (x, y, r, rot) => {
			ctx.save(); ctx.translate(x, y); ctx.rotate(rot); ctx.beginPath();
			for (let i = 0; i < 4; i++) {
				ctx.lineTo(0, -r); ctx.quadraticCurveTo(0, 0, r, 0); ctx.rotate(Math.PI / 2);
			}
			ctx.closePath(); ctx.fill(); ctx.restore();
		};
		const tick = (t, dt) => {
			ctx.clearRect(0, 0, w.innerWidth, w.innerHeight);
			for (let i = parts.length - 1; i >= 0; i--) {
				const p = parts[i];
				p.life -= dt * 1.4; p.x += p.vx * dt * 60; p.y += p.vy * dt * 60; p.vy += 0.06 * dt * 60; p.rot += p.vr * dt;
				if (p.life <= 0) { parts.splice(i, 1); continue; }
				ctx.fillStyle = `rgba(${p.c},${(p.life * 0.9).toFixed(3)})`;
				star(p.x, p.y, p.r * (0.4 + p.life * 0.6), p.rot);
			}
			m.hx += (m.x - m.hx) * Math.min(1, dt * 14);
			m.hy += (m.y - m.hy) * Math.min(1, dt * 14);
			halo.style.transform = `translate3d(${m.hx.toFixed(1)}px,${m.hy.toFixed(1)}px,0)`;
			const settled = Math.abs(m.x - m.hx) < 0.3 && Math.abs(m.y - m.hy) < 0.3;
			if (!parts.length && settled) { active = false; return false; }
			return true;
		};
		d.addEventListener('pointermove', (e) => {
			if (e.pointerType !== 'mouse') { return; }
			m.x = e.clientX; m.y = e.clientY;
			halo.classList.add('is-on');
			if (m.lx === null || Math.hypot(m.x - m.lx, m.y - m.ly) > 9) {
				if (parts.length < 140) {
					parts.push({ x: m.x, y: m.y, vx: rand(-0.7, 0.7), vy: rand(-1.1, 0.2), r: rand(2.5, 6), life: 1, rot: rand(0, 3), vr: rand(-4, 4), c: colors[(Math.random() * colors.length) | 0] });
				}
				m.lx = m.x; m.ly = m.y;
			}
			const hot = e.target.closest && e.target.closest('a, button, [role="tab"], label, select, summary');
			const typing = e.target.closest && e.target.closest('input[type="text"], input[type="search"], input[type="email"], input[type="tel"], input[type="number"], textarea');
			halo.classList.toggle('is-hot', !!hot && !typing);
			halo.classList.toggle('is-hidden', !!typing);
			if (!active) { active = true; loop(tick); }
		}, { passive: true });
		d.addEventListener('pointerleave', () => halo.classList.remove('is-on'));
		d.addEventListener('pointerdown', (e) => {
			if (e.pointerType === 'mouse') { halo.classList.add('is-press'); }
		});
		d.addEventListener('pointerup', () => halo.classList.remove('is-press'));
	}

	/* ------------------------------------------------------------------
	 * 23. Magnetic buttons + liquid ripple
	 * ---------------------------------------------------------------- */
	function buttons() {
		if (FINE) {
			$$('.lh-hero__ctas .button, .lh-consult .button, .lh-price-card .button, .single_add_to_cart_button, .wc-proceed-to-checkout .button, #place_order, .lh-article__cta .button').forEach((b) => {
				b.classList.add('lh-magnet');
				const zone = b.parentElement;
				zone.addEventListener('pointermove', (e) => {
					const r = b.getBoundingClientRect();
					const dx = e.clientX - (r.left + r.width / 2);
					const dy = e.clientY - (r.top + r.height / 2);
					if (Math.abs(dx) > r.width / 2 + 40 || Math.abs(dy) > r.height / 2 + 40) {
						b.style.setProperty('--mx', '0px'); b.style.setProperty('--my', '0px');
						return;
					}
					b.style.setProperty('--mx', `${(dx * 0.28).toFixed(1)}px`);
					b.style.setProperty('--my', `${(dy * 0.4).toFixed(1)}px`);
				});
				zone.addEventListener('pointerleave', () => { b.style.setProperty('--mx', '0px'); b.style.setProperty('--my', '0px'); });
			});
		}
		d.addEventListener('pointerdown', (e) => {
			const b = e.target.closest('.button, .lh-btn, .lh-tabs button, .lh-pill, .lh-option-card span');
			if (!b) { return; }
			const r = b.getBoundingClientRect();
			const s = d.createElement('span');
			s.className = 'lh-ripple';
			const size = Math.max(r.width, r.height) * 2.2;
			Object.assign(s.style, { width: size + 'px', height: size + 'px', left: (e.clientX - r.left - size / 2) + 'px', top: (e.clientY - r.top - size / 2) + 'px' });
			b.classList.add('has-ripple');
			b.appendChild(s);
			s.addEventListener('animationend', () => s.remove(), { once: true });
		});
	}

	/* ------------------------------------------------------------------
	 * 24. Iris page transitions (cross-document View Transitions)
	 * ---------------------------------------------------------------- */
	function pageTransitions() {
		d.addEventListener('click', (e) => {
			const a = e.target.closest('a[href]');
			if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || a.target || a.hasAttribute('download')) { return; }
			const url = new URL(a.href, w.location.href);
			if (url.origin !== w.location.origin || url.hash && url.pathname === w.location.pathname) { return; }
			try {
				w.sessionStorage.setItem('lh_vt', `${((e.clientX / w.innerWidth) * 100).toFixed(1)},${((e.clientY / w.innerHeight) * 100).toFixed(1)}`);
			} catch (err) { /* storage blocked: transition starts from the centre */ }
		});
	}

	/* ------------------------------------------------------------------
	 * 25. Little delights: confetti on success, ship-bar party, booking moon, gallery
	 * ---------------------------------------------------------------- */
	function delights() {
		const params = new URLSearchParams(w.location.search);
		const party = (el) => {
			if (!el) { return; }
			const r = el.getBoundingClientRect();
			burst(r.left + r.width / 2, r.top + Math.min(r.height, 60) / 2, 26, 120);
		};
		if (params.get('lh_news') === 'ok') { setTimeout(() => party($('#lh-newsletter')), 600); }
		if (params.get('lh_booking') === 'sent') { setTimeout(() => party($('.lh-alert--success')), 600); }

		// Free shipping unlocked → one celebration per session.
		const checkShip = () => {
			const bar = $('.lh-ship-bar.is-complete');
			if (!bar || !bar.offsetParent) { return; }
			try { if (w.sessionStorage.getItem('lh_ship_party')) { return; } w.sessionStorage.setItem('lh_ship_party', '1'); } catch (e) { return; }
			setTimeout(() => party(bar), 400);
		};
		new MutationObserver(checkShip).observe(d.body, { childList: true, subtree: true, attributes: true, attributeFilter: ['class', 'aria-hidden'] });
		checkShip();

		// Booking: the submit button turns into a rocking moon.
		const booking = $('.lh-booking form');
		if (booking) { booking.addEventListener('submit', () => { const b = $('button[type="submit"]', booking); if (b) { b.classList.add('is-sending'); } }); }

		// Option chips jelly when chosen.
		d.addEventListener('change', (e) => {
			const card = e.target.closest('.lh-option-card, .lh-check');
			if (!card) { return; }
			card.classList.remove('is-jelly');
			void card.offsetWidth;
			card.classList.add('is-jelly');
		});
	}

	/* ------------------------------------------------------------------
	 * Boot
	 * ---------------------------------------------------------------- */
	const run = (fn) => { try { fn(); } catch (err) { if (w.console) { w.console.warn('[Lullhaven Motion]', fn.name, err); } } };

	run(intro);
	run(splitTitles);
	run(categories);
	run(() => productCards(d));
	run(passportScan);
	run(consult);
	run(reviews);
	run(drawings);
	run(swayIns);
	run(structured);
	run(moon);
	run(tabInk);
	run(compareTip);

	if (EXTREME) {
		run(cribMobile);
		if (!SMALL) { run(constellation); }
		run(blob);
		run(prices);
		run(cart);
		run(marquee);
		run(announcer);
		run(header);
		run(buttons);
		run(pageTransitions);
		run(delights);
		if (FINE) { run(sparkleCursor); }
	}

	// Products added later (e.g. AJAX-loaded blocks) still get their entrance.
	if (w.jQuery) { w.jQuery(d.body).on('wc_fragments_loaded post-load', () => run(() => productCards(d))); }
})();
