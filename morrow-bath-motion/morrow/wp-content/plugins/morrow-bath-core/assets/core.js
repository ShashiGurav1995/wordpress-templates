/* Morrow Bath Core: live slot availability for the consultation form,
   gift field emphasis, and the return form's address toggle. */
(function () {
	'use strict';

	function ready(fn) {
		if (document.readyState !== 'loading') { fn(); } else { document.addEventListener('DOMContentLoaded', fn); }
	}

	ready(function () {
		var cfg = window.morrowCore || {};
		var t = cfg.i18n || {};

		document.querySelectorAll('.mb-consult-form').forEach(function (form) {
			var date = form.querySelector('input[name="consult_date"]');
			var slot = form.querySelector('select[name="time_slot"]');
			var hint = form.querySelector('.mb-slot-hint');
			var baseHint = hint ? hint.textContent : '';
			var openDays = (form.getAttribute('data-open-days') || '').split(',').map(Number);
			var req = 0;

			function setOptions(list, placeholder) {
				slot.innerHTML = '';
				var first = document.createElement('option');
				first.value = '';
				first.textContent = placeholder;
				slot.appendChild(first);
				list.forEach(function (s) {
					var o = document.createElement('option');
					o.value = s.value;
					o.textContent = s.label;
					slot.appendChild(o);
				});
				slot.disabled = list.length === 0;
			}

			function isoDay(value) {
				var d = new Date(value + 'T12:00:00');
				var n = d.getDay();
				return n === 0 ? 7 : n;
			}

			function load() {
				if (!date.value) { setOptions([], t.pickDate || 'Choose a date first'); return; }
				if (openDays.length && openDays.indexOf(isoDay(date.value)) === -1) {
					setOptions([], t.closed || 'Closed');
					if (hint) { hint.textContent = t.closed || ''; }
					return;
				}
				var mine = ++req;
				setOptions([], t.loading || 'Loading…');
				fetch(cfg.slotsUrl + (cfg.slotsUrl.indexOf('?') > -1 ? '&' : '?') + 'date=' + encodeURIComponent(date.value), { credentials: 'same-origin' })
					.then(function (r) { return r.json(); })
					.then(function (data) {
						if (mine !== req) { return; }
						var slots = (data && data.slots) || [];
						if (!data.open) {
							setOptions([], t.closed || 'Closed');
						} else if (!slots.length) {
							setOptions([], t.none || 'Fully booked');
						} else {
							setOptions(slots, '—');
							slot.selectedIndex = 1;
						}
						if (hint) { hint.textContent = !data.open ? (t.closed || '') : (!slots.length ? (t.none || '') : baseHint); }
					})
					.catch(function () {
						// Fall back to the server-rendered list; the server re-checks on submit.
						slot.disabled = false;
					});
			}

			if (date && slot && cfg.slotsUrl) {
				setOptions([], t.pickDate || 'Choose a date first');
				date.addEventListener('change', load);
			}

			function syncGift() {
				var picked = form.querySelector('input[name="session_type"]:checked');
				form.classList.toggle('is-gift', !!picked && picked.value === 'gift');
			}
			form.querySelectorAll('input[name="session_type"]').forEach(function (r) { r.addEventListener('change', syncGift); });
			syncGift();
		});

		document.querySelectorAll('.mb-return-form').forEach(function (form) {
			function sync() {
				var m = form.querySelector('input[name="method"]:checked');
				form.classList.toggle('is-dropoff', !!m && m.value === 'dropoff');
			}
			form.querySelectorAll('input[name="method"]').forEach(function (r) { r.addEventListener('change', sync); });
			sync();
		});
	});
}());
