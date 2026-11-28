/**
 * Lullhaven Core front-end: compare tray, compare table tools, filter form tidy-up.
 * No dependencies.
 */
(function () {
	'use strict';

	var data = window.lhcData || { compareUrl: '/compare/', compareMax: 4, i18n: {} };
	var KEY = 'lh_compare';

	/* ---------- storage ---------- */
	function read() {
		try {
			var raw = window.localStorage.getItem(KEY);
			var ids = raw ? JSON.parse(raw) : [];
			return Array.isArray(ids) ? ids.map(Number).filter(Boolean) : [];
		} catch (e) {
			return [];
		}
	}
	function write(ids) {
		try {
			window.localStorage.setItem(KEY, JSON.stringify(ids));
		} catch (e) { /* storage unavailable: compare works for this page view only */ }
	}

	var state = read();

	function compareHref(ids) {
		var url = new URL(data.compareUrl, window.location.href);
		if (ids.length) {
			url.searchParams.set('ids', ids.join(','));
		} else {
			url.searchParams.delete('ids');
		}
		return url.toString();
	}

	function announce(msg) {
		var live = document.getElementById('lh-live');
		if (!live) {
			live = document.createElement('div');
			live.id = 'lh-live';
			live.className = 'screen-reader-text';
			live.setAttribute('aria-live', 'polite');
			document.body.appendChild(live);
		}
		live.textContent = '';
		window.setTimeout(function () { live.textContent = msg; }, 50);
	}

	function render() {
		document.querySelectorAll('[data-lh-compare]').forEach(function (btn) {
			var on = state.indexOf(Number(btn.getAttribute('data-lh-compare'))) !== -1;
			btn.setAttribute('aria-pressed', on ? 'true' : 'false');
			btn.classList.toggle('is-active', on);
			var label = btn.querySelector('.lh-compare-toggle__label');
			if (label) {
				label.textContent = on ? (data.i18n.added_l || 'Comparing') : (data.i18n.compare || 'Compare');
			}
		});
		var bar = document.querySelector('[data-lh-compare-bar]');
		if (bar) {
			var onComparePage = !!document.querySelector('[data-lh-compare-table][data-dynamic="1"], [data-lh-compare-empty]');
			bar.hidden = state.length === 0 || onComparePage;
			document.body.classList.toggle('has-compare-bar', !bar.hidden);
			var count = bar.querySelector('[data-lh-compare-count]');
			if (count) { count.textContent = String(state.length); }
			var go = bar.querySelector('[data-lh-compare-go]');
			if (go) {
				go.href = compareHref(state);
				go.classList.toggle('is-disabled', state.length < 2);
			}
		}
	}

	function toggle(id) {
		var i = state.indexOf(id);
		if (i !== -1) {
			state.splice(i, 1);
			announce(data.i18n.removed || 'Removed from compare');
		} else {
			if (state.length >= data.compareMax) {
				announce(data.i18n.full);
				window.alert(data.i18n.full);
				return;
			}
			state.push(id);
			announce(data.i18n.added || 'Added to compare');
		}
		write(state);
		render();
	}

	document.addEventListener('click', function (e) {
		var btn = e.target.closest('[data-lh-compare]');
		if (btn) {
			e.preventDefault();
			toggle(Number(btn.getAttribute('data-lh-compare')));
			return;
		}
		if (e.target.closest('[data-lh-compare-clear]')) {
			state = [];
			write(state);
			render();
			return;
		}
		var rm = e.target.closest('[data-lh-compare-remove]');
		if (rm) {
			var id = Number(rm.getAttribute('data-lh-compare-remove'));
			state = state.filter(function (x) { return x !== id; });
			write(state);
			window.location.href = compareHref(state);
			return;
		}
		// "Full safety details" link → open the product tab.
		var more = e.target.closest('.lh-passport__more');
		if (more) {
			var tab = document.querySelector('#tab-title-lh_safety a');
			if (tab) {
				e.preventDefault();
				tab.click();
				tab.scrollIntoView({ behavior: 'smooth', block: 'start' });
			}
		}
	});

	/* ---------- dynamic compare page: sync URL <-> storage ---------- */
	function syncComparePage() {
		var empty = document.querySelector('[data-lh-compare-empty]');
		var params = new URLSearchParams(window.location.search);
		if (empty && !params.get('ids') && state.length) {
			// Visitor arrived without ids but has a saved selection.
			window.location.replace(compareHref(state));
			return;
		}
		var table = document.querySelector('[data-lh-compare-table][data-dynamic="1"]');
		if (table && params.get('ids')) {
			state = params.get('ids').split(',').map(Number).filter(Boolean).slice(0, data.compareMax);
			write(state);
		}
	}

	/* ---------- compare table: only show differences ---------- */
	document.addEventListener('change', function (e) {
		if (e.target.matches('[data-lh-diff-toggle]')) {
			var table = e.target.closest('[data-lh-compare-table]');
			table.classList.toggle('is-diff-only', e.target.checked);
		}
	});

	/* ---------- filter form: drop empty fields so URLs stay clean ---------- */
	document.addEventListener('submit', function (e) {
		var form = e.target;
		if (!form.classList || !form.classList.contains('lh-filters')) { return; }
		form.querySelectorAll('input, select').forEach(function (el) {
			if ((el.type === 'number' || el.type === 'hidden' || el.tagName === 'SELECT') && el.value === '') {
				el.disabled = true;
			}
			if (el.type === 'radio' && el.checked && el.value === '') {
				el.disabled = true;
			}
		});
	});

	function init() {
		syncComparePage();
		render();
	}
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
