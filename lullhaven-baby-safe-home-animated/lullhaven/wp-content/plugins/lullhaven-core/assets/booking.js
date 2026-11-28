/**
 * Lullhaven consult booking: live availability for the chosen date.
 * Disables full time windows and explains closed / fully booked days.
 * The server re-checks everything, so this is purely a convenience.
 */
(function () {
	'use strict';

	var cfg = window.lhcBooking;
	var form = document.querySelector('.lh-booking__form');
	if (!cfg || !form || !window.fetch) { return; }

	var date = form.querySelector('#lh_date');
	var slot = form.querySelector('#lh_slot');
	var help = form.querySelector('#lh_date_help');
	var submit = form.querySelector('button[type="submit"]');
	var baseHelp = help ? help.textContent.trim() : '';
	var seq = 0;

	function say(msg, bad) {
		if (!help) { return; }
		help.textContent = msg;
		help.classList.toggle('is-error', !!bad);
	}

	function reset() {
		Array.prototype.forEach.call(slot.options, function (o) {
			o.disabled = false;
			o.textContent = o.getAttribute('data-label');
		});
		if (submit) { submit.disabled = false; }
	}

	function check() {
		reset();
		if (!date.value) { say(baseHelp, false); return; }
		var mine = ++seq;
		say(cfg.i18n.checking, false);
		var url = cfg.api + (cfg.api.indexOf('?') === -1 ? '?' : '&') + 'date=' + encodeURIComponent(date.value);
		fetch(url, { credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (res) {
				if (mine !== seq) { return; }
				if (res.problem === 'closed') {
					say(cfg.i18n.closed, true);
					if (submit) { submit.disabled = true; }
					return;
				}
				if (!res.open) {
					say(cfg.i18n.full, true);
					if (submit) { submit.disabled = true; }
					return;
				}
				var firstOpen = null;
				(res.slots || []).forEach(function (s) {
					var o = slot.querySelector('option[value="' + s.slot + '"]');
					if (!o) { return; }
					o.disabled = s.left < 1;
					o.textContent = o.getAttribute('data-label') + ' — ' + (s.left < 1 ? cfg.i18n.none : cfg.i18n.left.replace('%d', s.left));
					if (!o.disabled && !firstOpen) { firstOpen = o; }
				});
				if (slot.selectedOptions[0] && slot.selectedOptions[0].disabled && firstOpen) {
					slot.value = firstOpen.value;
				}
				say(cfg.i18n.open, false);
			})
			.catch(function () {
				if (mine === seq) { say(baseHelp, false); }
			});
	}

	date.addEventListener('change', check);
	if (date.value) { check(); }
})();
