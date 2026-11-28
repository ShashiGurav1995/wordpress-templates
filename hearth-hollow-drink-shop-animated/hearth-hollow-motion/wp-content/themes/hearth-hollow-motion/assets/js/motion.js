/* Hearth & Hollow Motion: pour-style reveals, clipped headings, scroll "pour line", hero parallax and cart bump.
   Runs only when <html> has .hh-motion (set in <head> unless the visitor prefers reduced motion). */
(function () {
	'use strict';
	var root = document.documentElement;
	if (!root.classList.contains('hh-motion') || !('IntersectionObserver' in window)) return;

	var REVEAL = '.section-head,.category-card,.product-card,.review,.journal-card,.price-card,.story-copy>.eyebrow,.story-copy>p,.story-list li,.story-copy>.button,.trust-item,.newsletter>div,.woocommerce ul.products li.product,.hh-plan,.finder-table tbody tr,.hearth-note,.hh-form,.subscription-grid>div>p';
	var CLIP = '.section-title,.story-copy h2,.subscription h2,.newsletter h2,.woo-page>article>h1,.journal-single__head h1';

	function init() {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				if (!e.isIntersecting) return;
				e.target.classList.add('is-poured');
				io.unobserve(e.target);
			});
		}, { threshold: 0.14, rootMargin: '0px 0px -6% 0px' });

		document.querySelectorAll(REVEAL).forEach(function (el) {
			if (el.closest('.hero-copy')) return;
			// Stagger siblings in groups of four: 0s, .08s, .16s, .24s.
			var i = Array.prototype.indexOf.call(el.parentNode.children, el);
			el.style.setProperty('--hh-d', ((i % 4) * 0.08).toFixed(2) + 's');
			el.classList.add('hh-reveal');
			io.observe(el);
		});
		// Chromium measures a target through its own clip-path, so a fully clipped heading would never
		// intersect. Observe the heading's parent instead and reveal the heading from there.
		var clipIo = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				if (!e.isIntersecting) return;
				e.target.hhClips.forEach(function (c) { c.classList.add('is-poured'); });
				clipIo.unobserve(e.target);
			});
		}, { threshold: 0, rootMargin: '0px 0px -6% 0px' });
		document.querySelectorAll(CLIP).forEach(function (el) {
			if (el.closest('.hero-copy')) return;
			var host = el.parentNode;
			el.classList.add('hh-clip');
			if (!host.hhClips) { host.hhClips = []; clipIo.observe(host); }
			host.hhClips.push(el);
		});

		// Scroll progress + gentle hero parallax, batched per frame.
		var line = document.createElement('div');
		line.className = 'hh-pour-line';
		line.setAttribute('aria-hidden', 'true');
		document.body.appendChild(line);
		var heroImg = document.querySelector('.hero-image img');
		var ticking = false;
		function frame() {
			var max = document.documentElement.scrollHeight - window.innerHeight;
			var y = window.scrollY || window.pageYOffset;
			line.style.setProperty('--hh-progress', max > 0 ? Math.min(1, y / max).toFixed(4) : 0);
			if (heroImg && y < window.innerHeight) heroImg.style.setProperty('--hh-parallax', (y * 0.12).toFixed(1) + 'px');
			ticking = false;
		}
		window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(frame); } }, { passive: true });
		frame();

		// WooCommerce fires added_to_cart through jQuery.
		if (window.jQuery) {
			window.jQuery(document.body).on('added_to_cart', function () {
				document.querySelectorAll('.cart-count').forEach(function (c) {
					c.classList.remove('is-bumped');
					void c.offsetWidth;
					c.classList.add('is-bumped');
				});
			});
		}
	}

	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
