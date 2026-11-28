/* Fableboard Motion: scroll reveals, click wobble, cart bump. */
(function () {
	var root = document.documentElement;
	if (!root.classList.contains('fb-motion')) return;

	function ready(fn) {
		if (document.readyState !== 'loading') fn();
		else document.addEventListener('DOMContentLoaded', fn);
	}

	ready(function () {
		/* Reveal blocks as they scroll into view, staggered within each group. */
		var groups = [
			'.section-head', '.categories > .category', '.products > .product', '.story > .story-card',
			'.club-in > *', '.quote > *', '.post-grid > .post-card', '.woocommerce ul.products > li.product',
			'.fb-review', '.info-cards > div', '.footer-grid > div'
		];
		var items = [];
		groups.forEach(function (sel) {
			document.querySelectorAll(sel).forEach(function (el, i) {
				el.classList.add('fb-reveal');
				el.style.setProperty('--fb-i', i % 4);
				items.push(el);
			});
		});
		if ('IntersectionObserver' in window) {
			var io = new IntersectionObserver(function (entries) {
				entries.forEach(function (e) {
					if (e.isIntersecting) {
						e.target.classList.add('is-in');
						io.unobserve(e.target);
					}
				});
			}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
			items.forEach(function (el) { io.observe(el); });
		} else {
			items.forEach(function (el) { el.classList.add('is-in'); });
		}

		/* A little dice-roll wobble when a card is pressed. */
		document.querySelectorAll('.category, .product, .post-card').forEach(function (el) {
			el.addEventListener('pointerdown', function () {
				el.classList.remove('motion-roll');
				void el.offsetWidth;
				el.classList.add('motion-roll');
			});
			el.addEventListener('animationend', function (e) {
				if (e.animationName === 'fb-wobble') el.classList.remove('motion-roll');
			});
		});

		/* Bump the cart pill when WooCommerce adds something by AJAX. */
		if (window.jQuery) {
			window.jQuery(document.body).on('added_to_cart', function () {
				var cart = document.querySelector('.header .cart');
				if (!cart) return;
				cart.classList.remove('fb-bump');
				void cart.offsetWidth;
				cart.classList.add('fb-bump');
			});
		}
	});
})();
