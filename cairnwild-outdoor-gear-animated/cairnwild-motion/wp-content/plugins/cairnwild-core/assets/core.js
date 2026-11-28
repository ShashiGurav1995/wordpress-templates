/**
 * Cairnwild Core: compare tray + booking estimate.
 */
(function () {
	'use strict';

	var cfg = window.cairnwildCore || { compareUrl: '/compare-gear/', max: 4, currency: '$', i18n: {} };
	var KEY = 'cwCompare';

	/* ---------- Compare ---------- */
	function read() {
		try {
			var v = JSON.parse(window.localStorage.getItem(KEY) || '[]');
			return Array.isArray(v) ? v.map(Number).filter(Boolean) : [];
		} catch (e) {
			return [];
		}
	}
	function write(ids) {
		try { window.localStorage.setItem(KEY, JSON.stringify(ids)); } catch (e) { /* storage unavailable */ }
	}

	var tray = document.querySelector('[data-cw-tray]');
	var msgTimer = null;

	function message(text) {
		if (!tray) { return; }
		var el = tray.querySelector('[data-cw-msg]');
		if (!el) { return; }
		el.textContent = text || '';
		clearTimeout(msgTimer);
		if (text) { msgTimer = setTimeout(function () { el.textContent = ''; }, 3500); }
	}

	function sync() {
		var ids = read();
		document.querySelectorAll('[data-cw-compare]').forEach(function (btn) {
			var on = ids.indexOf(Number(btn.getAttribute('data-cw-compare'))) !== -1;
			btn.setAttribute('aria-pressed', on ? 'true' : 'false');
			btn.classList.toggle('is-active', on);
			var label = btn.querySelector('.cw-compare-label');
			if (label) { label.textContent = on ? (cfg.i18n.added || 'Comparing') : (cfg.i18n.add || 'Compare'); }
		});
		if (!tray) { return; }
		tray.hidden = ids.length === 0;
		var count = tray.querySelector('[data-cw-count]');
		if (count) { count.textContent = String(ids.length); }
		var go = tray.querySelector('[data-cw-go]');
		if (go) {
			var sep = cfg.compareUrl.indexOf('?') === -1 ? '?' : '&';
			go.setAttribute('href', cfg.compareUrl + sep + 'ids=' + ids.join(','));
		}
	}

	document.addEventListener('click', function (e) {
		var btn = e.target.closest('[data-cw-compare]');
		if (btn) {
			e.preventDefault();
			var id = Number(btn.getAttribute('data-cw-compare'));
			var ids = read();
			var i = ids.indexOf(id);
			if (i !== -1) {
				ids.splice(i, 1);
			} else if (ids.length >= (cfg.max || 4)) {
				message(cfg.i18n.limit);
				return;
			} else {
				ids.push(id);
			}
			write(ids);
			sync();
			return;
		}
		if (e.target.closest('[data-cw-clear]')) {
			write([]);
			sync();
		}
	});

	// Keep the tray honest across tabs.
	window.addEventListener('storage', function (e) { if (e.key === KEY) { sync(); } });
	sync();

	/* ---------- Booking estimate ---------- */
	var form = document.querySelector('[data-cw-booking]');
	if (form) {
		var service = form.querySelector('select[name="service"]');
		var qty = form.querySelector('input[name="qty"]');
		var out = form.querySelector('[data-cw-estimate]');
		var qtyLabel = form.querySelector('[data-cw-qty-label]');

		var update = function () {
			var opt = service.options[service.selectedIndex];
			var price = parseFloat(opt.getAttribute('data-price')) || 0;
			var n = Math.max(1, parseInt(qty.value, 10) || 1);
			if (qtyLabel) { qtyLabel.textContent = opt.getAttribute('data-unit') || qtyLabel.textContent; }
			if (out) {
				var total = price * n;
				out.textContent = total > 0 ? cfg.currency + total.toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 2 }) : 'Free';
			}
		};
		service.addEventListener('change', update);
		qty.addEventListener('input', update);
		update();
	}
})();
