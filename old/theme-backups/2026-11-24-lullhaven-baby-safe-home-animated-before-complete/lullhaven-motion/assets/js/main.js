/**
 * Lullhaven theme UI: menu + cart drawers, mobile filters, homepage tabs, live product search.
 * Vanilla JS; uses jQuery only to listen for WooCommerce's added_to_cart event when present.
 */
(function () {
	'use strict';

	var cfg = window.lhTheme || { storeApi: '', cartPage: false, i18n: {} };
	var overlay = document.querySelector('[data-lh-overlay]');
	var lastFocus = null;
	var openPanel = null;

	/* ---------- generic drawer ---------- */
	function focusables(el) {
		return Array.prototype.slice.call(el.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select, textarea, [tabindex]:not([tabindex="-1"])'))
			.filter(function (n) { return n.offsetParent !== null; });
	}

	function open(panel, trigger) {
		if (!panel) { return; }
		if (openPanel && openPanel !== panel) { close(); }
		lastFocus = trigger || document.activeElement;
		panel.classList.add('is-open');
		panel.setAttribute('aria-hidden', 'false');
		if (overlay) { overlay.hidden = false; }
		document.documentElement.classList.add('lh-locked');
		if (trigger && trigger.hasAttribute('aria-expanded')) { trigger.setAttribute('aria-expanded', 'true'); }
		openPanel = panel;
		var f = focusables(panel);
		(f[0] || panel).focus();
	}

	function close() {
		if (!openPanel) { return; }
		openPanel.classList.remove('is-open');
		openPanel.setAttribute('aria-hidden', 'true');
		if (overlay) { overlay.hidden = true; }
		document.documentElement.classList.remove('lh-locked');
		document.querySelectorAll('[aria-expanded="true"][aria-controls="' + openPanel.id + '"]').forEach(function (b) {
			b.setAttribute('aria-expanded', 'false');
		});
		openPanel = null;
		if (lastFocus && lastFocus.focus) { lastFocus.focus(); }
	}

	document.addEventListener('keydown', function (e) {
		if (!openPanel) { return; }
		if (e.key === 'Escape') { close(); return; }
		if (e.key === 'Tab') {
			var f = focusables(openPanel);
			if (!f.length) { return; }
			var first = f[0], last = f[f.length - 1];
			if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
			else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
		}
	});

	document.addEventListener('click', function (e) {
		var t = e.target;
		var menuBtn = t.closest('.lh-menu-toggle');
		if (menuBtn) { open(document.getElementById('lh-drawer'), menuBtn); return; }

		var cartBtn = t.closest('[data-lh-cart-open]');
		var cartDrawer = document.getElementById('lh-cart-drawer');
		if (cartBtn && cartDrawer && !cfg.cartPage) {
			e.preventDefault();
			open(cartDrawer, cartBtn);
			return;
		}

		var filterBtn = t.closest('.lh-filter-toggle');
		if (filterBtn) { open(document.getElementById('lh-shop-filters'), filterBtn); return; }

		if (t.closest('[data-lh-close]') || t.closest('[data-lh-filter-close]') || t === overlay) { close(); }
	});

	// Open the cart drawer after AJAX add-to-cart.
	if (window.jQuery) {
		window.jQuery(document.body).on('added_to_cart', function () {
			var drawer = document.getElementById('lh-cart-drawer');
			if (drawer && !cfg.cartPage) {
				// Motion edition: let the fly-to-cart animation land before the drawer slides in.
				window.setTimeout(function () { open(drawer, null); }, window.lhMotionDrawerDelay || 0);
			}
		});
	}

	// Filters panel becomes a static sidebar on wide screens.
	var mq = window.matchMedia('(min-width: 1024px)');
	function syncFilters() {
		var panel = document.getElementById('lh-shop-filters');
		if (!panel) { return; }
		if (mq.matches) {
			if (openPanel === panel) { close(); }
			panel.removeAttribute('aria-hidden');
		} else if (!panel.classList.contains('is-open')) {
			panel.setAttribute('aria-hidden', 'true');
		}
	}
	if (mq.addEventListener) { mq.addEventListener('change', syncFilters); }
	syncFilters();

	/* ---------- sticky header shadow ---------- */
	var header = document.getElementById('masthead');
	if (header) {
		var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}

	/* ---------- tabs ---------- */
	document.querySelectorAll('[data-lh-tabs]').forEach(function (wrap) {
		var tabs = Array.prototype.slice.call(wrap.querySelectorAll('[role="tab"]'));
		function select(tab) {
			tabs.forEach(function (t) {
				var on = t === tab;
				t.setAttribute('aria-selected', on ? 'true' : 'false');
				t.tabIndex = on ? 0 : -1;
				var panel = document.getElementById(t.getAttribute('aria-controls'));
				if (panel) { panel.hidden = !on; }
			});
		}
		tabs.forEach(function (tab, i) {
			tab.addEventListener('click', function () { select(tab); });
			tab.addEventListener('keydown', function (e) {
				var next = null;
				if (e.key === 'ArrowRight') { next = tabs[(i + 1) % tabs.length]; }
				if (e.key === 'ArrowLeft') { next = tabs[(i - 1 + tabs.length) % tabs.length]; }
				if (next) { e.preventDefault(); select(next); next.focus(); }
			});
		});
	});

	/* ---------- live product search (WooCommerce Store API) ---------- */
	var form = document.querySelector('[data-lh-search]');
	if (form && cfg.storeApi && window.fetch) {
		var input = form.querySelector('input[type="search"]');
		var box = form.querySelector('.lh-search__results');
		var timer = null;
		var controller = null;

		var esc = function (s) {
			var d = document.createElement('div');
			d.textContent = s == null ? '' : String(s);
			return d.innerHTML;
		};
		var decode = function (s) {
			var t = document.createElement('textarea');
			t.innerHTML = s;
			return t.value;
		};
		var price = function (p) {
			if (!p || p.price === undefined) { return ''; }
			var unit = Math.pow(10, p.currency_minor_unit || 0);
			var val = (parseInt(p.price, 10) / unit).toFixed(p.currency_minor_unit || 0);
			return decode(p.currency_prefix || '') + val + decode(p.currency_suffix || '');
		};
		var hide = function () {
			box.hidden = true;
			input.setAttribute('aria-expanded', 'false');
		};
		var show = function (html) {
			box.innerHTML = html;
			box.hidden = false;
			input.setAttribute('aria-expanded', 'true');
		};

		input.addEventListener('input', function () {
			var q = input.value.trim();
			window.clearTimeout(timer);
			if (q.length < 2) { hide(); return; }
			timer = window.setTimeout(function () {
				if (controller) { controller.abort(); }
				controller = window.AbortController ? new AbortController() : null;
				show('<p class="lh-search__status">' + esc(cfg.i18n.searching) + '</p>');
				var url = cfg.storeApi + (cfg.storeApi.indexOf('?') === -1 ? '?' : '&') + 'per_page=5&search=' + encodeURIComponent(q);
				fetch(url, { signal: controller ? controller.signal : undefined, credentials: 'same-origin' })
					.then(function (r) { return r.ok ? r.json() : []; })
					.then(function (items) {
						if (!items.length) {
							show('<p class="lh-search__status">' + esc(cfg.i18n.noResults) + '</p>');
							return;
						}
						var html = '<ul>';
						items.forEach(function (p) {
							var img = p.images && p.images[0] ? (p.images[0].thumbnail || p.images[0].src) : '';
							html += '<li role="option"><a href="' + esc(p.permalink) + '">' +
								(img ? '<img src="' + esc(img) + '" alt="" width="44" height="44">' : '<span class="lh-search__noimg"></span>') +
								'<span class="lh-search__name">' + esc(decode(p.name)) + '</span>' +
								'<span class="lh-search__price">' + esc(price(p.prices)) + '</span></a></li>';
						});
						html += '</ul><button type="submit" class="lh-search__all">' + esc(cfg.i18n.seeAll) + ' →</button>';
						show(html);
					})
					.catch(function () { /* aborted or offline: keep normal search working */ });
			}, 220);
		});

		input.addEventListener('keydown', function (e) {
			if (e.key === 'Escape') { hide(); }
			if (e.key === 'ArrowDown' && !box.hidden) {
				var first = box.querySelector('a');
				if (first) { e.preventDefault(); first.focus(); }
			}
		});
		box.addEventListener('keydown', function (e) {
			var links = Array.prototype.slice.call(box.querySelectorAll('a'));
			var i = links.indexOf(document.activeElement);
			if (e.key === 'ArrowDown' && i > -1 && i < links.length - 1) { e.preventDefault(); links[i + 1].focus(); }
			if (e.key === 'ArrowUp') { e.preventDefault(); (i > 0 ? links[i - 1] : input).focus(); }
			if (e.key === 'Escape') { hide(); input.focus(); }
		});
		document.addEventListener('click', function (e) {
			if (!form.contains(e.target)) { hide(); }
		});
	}
})();
