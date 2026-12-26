document.addEventListener('DOMContentLoaded', function () {
	'use strict';

	/* Mobile menu */
	var menuBtn = document.querySelector('.menu-toggle'), nav = document.querySelector('.mobile-nav');
	if (menuBtn && nav) {
		menuBtn.addEventListener('click', function () {
			var open = nav.classList.toggle('is-open');
			menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
			menuBtn.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
		});
	}
	document.querySelectorAll('a[href^="#"]').forEach(function (a) {
		a.addEventListener('click', function () { if (nav) { nav.classList.remove('is-open'); if (menuBtn) menuBtn.setAttribute('aria-expanded', 'false'); } });
	});

	/* Header search panel */
	var searchBtn = document.querySelector('.search-toggle'), panel = document.getElementById('header-search');
	if (searchBtn && panel) {
		var setSearch = function (open) {
			panel.hidden = !open;
			searchBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
			if (open) { var input = panel.querySelector('input[type="search"]'); if (input) input.focus(); }
		};
		searchBtn.addEventListener('click', function () { setSearch(panel.hidden); });
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !panel.hidden) { setSearch(false); searchBtn.focus(); } });
	}

	/* Find Your Cup filters */
	var filters = document.querySelectorAll('.cup-filter');
	filters.forEach(function (btn) {
		btn.addEventListener('click', function () {
			var f = btn.getAttribute('data-filter');
			filters.forEach(function (b) { var on = b === btn; b.classList.toggle('is-active', on); b.setAttribute('aria-pressed', on ? 'true' : 'false'); });
			document.querySelectorAll('.cup-row[data-tags]').forEach(function (row) {
				row.hidden = f !== 'all' && (' ' + row.getAttribute('data-tags') + ' ').indexOf(' ' + f + ' ') === -1;
			});
		});
	});

	/* Subscription builder: live price + grind only for coffee */
	var builder = document.querySelector('.hh-builder');
	if (builder) {
		var one = parseFloat(builder.getAttribute('data-one')) || 0,
			two = parseFloat(builder.getAttribute('data-two')) || 0,
			cur = builder.getAttribute('data-currency') || '$',
			grind = builder.querySelector('.hh-grind-field'),
			total = builder.querySelector('.hh-sub-total'),
			was = builder.querySelector('.hh-sub-was');
		var money = function (n) { return cur + n.toFixed(2); };
		var update = function () {
			var p = builder.querySelector('input[name="add-to-cart"]:checked'),
				q = builder.querySelector('input[name="quantity"]:checked');
			if (!p) return;
			var price = parseFloat(p.getAttribute('data-price')) || 0, qty = q ? parseInt(q.value, 10) : 1,
				pct = qty >= 2 ? two : one, full = price * qty,
				unit = Math.round(price * (1 - pct / 100) * 100) / 100;
			total.textContent = money(unit * qty) + ' (' + pct + '% off)';
			was.textContent = money(full);
			if (grind) {
				var coffee = p.getAttribute('data-coffee') === '1';
				grind.hidden = !coffee;
				grind.querySelector('select').disabled = !coffee;
			}
		};
		builder.addEventListener('change', update);
		update();
	}
});
