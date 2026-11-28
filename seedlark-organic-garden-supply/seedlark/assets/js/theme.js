/**
 * Seedlark front-end behaviour: mobile nav, filter drawer, compare tray, plan billing toggle.
 * Everything degrades gracefully without JavaScript.
 */
(function () {
	'use strict';

	var d = document;
	var data = window.SeedlarkData || {};
	var i18n = data.i18n || { compare: 'Compare', comparing: 'Comparing', limit: 'You can compare up to 4 products.' };

	/* ---------- Mobile navigation ---------- */
	var navToggle = d.querySelector('.sl-menu-toggle');
	var nav = d.getElementById('sl-nav');
	if (navToggle && nav) {
		navToggle.addEventListener('click', function () {
			var open = nav.classList.toggle('is-open');
			navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}

	/* ---------- Filter drawer (mobile) ---------- */
	var filterToggle = d.querySelector('.sl-filter-toggle');
	var filters = d.getElementById('sl-filters');
	function closeFilters() {
		if (!filters || !filters.classList.contains('is-open')) { return; }
		filters.classList.remove('is-open');
		d.body.classList.remove('sl-no-scroll');
		if (filterToggle) { filterToggle.setAttribute('aria-expanded', 'false'); filterToggle.focus(); }
	}
	if (filterToggle && filters) {
		filterToggle.addEventListener('click', function () {
			filters.classList.add('is-open');
			d.body.classList.add('sl-no-scroll');
			filterToggle.setAttribute('aria-expanded', 'true');
			var close = filters.querySelector('.sl-filters__close');
			if (close) { close.focus(); }
		});
		var closeBtn = filters.querySelector('.sl-filters__close');
		if (closeBtn) { closeBtn.addEventListener('click', closeFilters); }
		d.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closeFilters(); } });
	}

	/* Strip empty fields so URLs stay clean (and an empty max price never filters everything out). */
	Array.prototype.forEach.call(d.querySelectorAll('.sl-filters form'), function (form) {
		form.addEventListener('submit', function () {
			Array.prototype.forEach.call(form.querySelectorAll('input, select'), function (el) {
				var skip = (el.type === 'radio' || el.type === 'checkbox') && !el.checked;
				if (!skip && el.value === '') { el.disabled = true; }
			});
		});
	});

	/* ---------- Compare tray ---------- */
	var KEY = 'seedlarkCompare';
	var max = data.compareMax || 4;
	var compareUrl = data.compareUrl || '/';
	var bar = d.getElementById('sl-compare-bar');

	function load() {
		try {
			var v = JSON.parse(window.localStorage.getItem(KEY) || '[]');
			return Array.isArray(v) ? v : [];
		} catch (e) { return []; }
	}
	function save(list) {
		try { window.localStorage.setItem(KEY, JSON.stringify(list)); } catch (e) { /* storage unavailable */ }
	}
	function indexOf(list, id) {
		for (var i = 0; i < list.length; i++) { if (String(list[i].id) === String(id)) { return i; } }
		return -1;
	}
	function urlFor(list) {
		var ids = list.map(function (item) { return item.id; }).join(',');
		return compareUrl + (compareUrl.indexOf('?') > -1 ? '&' : '?') + 'compare=' + encodeURIComponent(ids);
	}

	var list = load();

	function render() {
		Array.prototype.forEach.call(d.querySelectorAll('[data-compare-id]'), function (btn) {
			var on = indexOf(list, btn.getAttribute('data-compare-id')) > -1;
			btn.setAttribute('aria-pressed', on ? 'true' : 'false');
			btn.textContent = (on ? '✓ ' + i18n.comparing : '+ ' + i18n.compare);
		});
		if (!bar) { return; }
		if (list.length) {
			bar.classList.add('is-visible');
			bar.querySelector('.sl-compare-bar__label').textContent = list.length + ' / ' + max + ' ' + i18n.compare.toLowerCase();
			bar.querySelector('.sl-compare-go').setAttribute('href', urlFor(list));
		} else {
			bar.classList.remove('is-visible');
		}
	}

	d.addEventListener('click', function (e) {
		var target = e.target.closest ? e.target : null;
		if (!target) { return; }

		var toggle = target.closest('[data-compare-id]');
		if (toggle) {
			e.preventDefault();
			var id = toggle.getAttribute('data-compare-id');
			var idx = indexOf(list, id);
			if (idx > -1) {
				list.splice(idx, 1);
			} else if (list.length >= max) {
				window.alert(i18n.limit);
				return;
			} else {
				list.push({ id: id, name: toggle.getAttribute('data-compare-name') || '' });
			}
			save(list);
			render();
			return;
		}

		var remove = target.closest('[data-compare-remove]');
		if (remove) {
			e.preventDefault();
			var rid = remove.getAttribute('data-compare-remove');
			var ri = indexOf(list, rid);
			if (ri > -1) { list.splice(ri, 1); save(list); }
			var remaining = (remove.getAttribute('data-compare-ids') || '').split(',').filter(function (x) { return x && x !== rid; });
			window.location.href = remaining.length ? compareUrl + (compareUrl.indexOf('?') > -1 ? '&' : '?') + 'compare=' + remaining.join(',') : compareUrl;
			return;
		}

		if (target.closest('.sl-compare-clear')) {
			list = [];
			save(list);
			render();
		}
	});

	render();

	/* ---------- Plans: monthly / seasonal billing toggle ---------- */
	Array.prototype.forEach.call(d.querySelectorAll('.sl-plans-wrap'), function (wrap) {
		var plans = wrap.querySelector('.sl-plans');
		Array.prototype.forEach.call(wrap.querySelectorAll('[data-billing]'), function (btn) {
			btn.addEventListener('click', function () {
				var mode = btn.getAttribute('data-billing');
				plans.setAttribute('data-billing', mode);
				Array.prototype.forEach.call(wrap.querySelectorAll('[data-billing]'), function (b) {
					b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
				});
			});
		});
	});
})();
