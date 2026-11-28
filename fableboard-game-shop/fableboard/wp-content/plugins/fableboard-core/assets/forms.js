/* Fableboard Core — live Game Table availability + error focus. */
(function () {
	'use strict';
	var cfg = window.fableboardForms || {};

	function onReady(fn) {
		if (document.readyState !== 'loading') { fn(); } else { document.addEventListener('DOMContentLoaded', fn); }
	}

	onReady(function () {
		var alert = document.querySelector('.fb-form .fb-alert--error');
		if (alert) { alert.focus(); }

		var date = document.getElementById('fb-date');
		var slot = document.getElementById('fb-slot');
		var help = document.getElementById('fb-date-help');
		if (!date || !slot || !cfg.ajax) { return; }
		var defaultHelp = help ? help.textContent : '';

		// Remember each option's base label so "— full" suffixes can be re-applied.
		Array.prototype.forEach.call(slot.options, function (o) {
			o.dataset.label = o.textContent.replace(/\s+—\s+.*$/, '');
		});

		function update() {
			if (!date.value) { return; }
			if (help) { help.textContent = cfg.loading; }
			fetch(cfg.ajax + '?action=fableboard_slots&date=' + encodeURIComponent(date.value), { credentials: 'same-origin' })
				.then(function (r) { return r.json(); })
				.then(function (res) {
					var data = res && res.data ? res.data : { open: false, slots: [] };
					var left = {};
					data.slots.forEach(function (s) { left[s.slot] = s.left; });
					var anyFree = false;
					Array.prototype.forEach.call(slot.options, function (o) {
						if (!o.value) { return; }
						var n = data.open ? (left[o.value] || 0) : 0;
						o.disabled = n < 1;
						o.textContent = o.dataset.label + (data.open ? (n < 1 ? ' — ' + cfg.full : ' — ' + cfg.left.replace('%d', n)) : '');
						if (n > 0) { anyFree = true; }
					});
					if (slot.selectedOptions[0] && slot.selectedOptions[0].disabled) { slot.value = ''; }
					if (help) {
						help.textContent = !data.open ? cfg.closed : (anyFree ? defaultHelp : cfg.allFull);
						help.classList.toggle('fb-help--warn', !data.open || !anyFree);
					}
				})
				.catch(function () { if (help) { help.textContent = defaultHelp; } });
		}

		date.addEventListener('change', update);
		if (date.value) { update(); }
	});
})();
