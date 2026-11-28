/* Luma & Lore: inline form submissions, concierge slot lookup, personalization preview. */
(function () {
	'use strict';
	var cfg = window.LLP || {};

	function status(form, ok, msg) {
		var box = form.querySelector('.llp-status');
		if (!box) return;
		box.hidden = false;
		box.setAttribute('data-state', ok ? 'ok' : 'error');
		box.textContent = msg;
	}

	/* Forms: same fields to admin-ajax.php, no page reload. */
	document.addEventListener('submit', function (e) {
		var form = e.target.closest ? e.target.closest('form.llp-form[data-llp-form]') : null;
		if (!form || !window.fetch || !cfg.ajax) return;
		if (!form.checkValidity()) {
			e.preventDefault();
			var bad = form.querySelector(':invalid');
			status(form, false, cfg.i18n && cfg.i18n.missing ? cfg.i18n.missing : 'Please check the highlighted fields.');
			if (bad) bad.focus();
			return;
		}
		e.preventDefault();
		var btn = form.querySelector('button[type=submit]');
		if (btn) { btn.disabled = true; btn.setAttribute('aria-busy', 'true'); }
		fetch(cfg.ajax, { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
			.then(function (r) { return r.json().catch(function () { return { success: false, message: cfg.i18n.error }; }); })
			.then(function (res) {
				status(form, !!res.success, res.message || cfg.i18n.error);
				if (res.success) {
					form.classList.add('is-sent');
					if (form.dataset.llpForm === 'newsletter') {
						var input = form.querySelector('input[type=email]');
						if (input) input.value = '';
					} else {
						form.querySelectorAll('textarea, input[type=text]:not([name=llp_website])').forEach(function (f) { if (!f.readOnly) f.value = ''; });
						if (form.dataset.llpForm === 'concierge') loadSlots(form.querySelector('[name=slot_date]'));
					}
				} else if (res.code === 'taken') {
					loadSlots(form.querySelector('[name=slot_date]'));
				}
			})
			.catch(function () { status(form, false, cfg.i18n.error); })
			.finally(function () { if (btn) { btn.disabled = false; btn.removeAttribute('aria-busy'); } });
	});

	/* Concierge: refresh the time list whenever the date changes. */
	function loadSlots(dateInput) {
		if (!dateInput) return;
		var form = dateInput.form, sel = form.querySelector('[name=slot_time]');
		if (!sel || !sel.dataset.slotsUrl || !dateInput.value) return;
		sel.disabled = true;
		fetch(sel.dataset.slotsUrl + (sel.dataset.slotsUrl.indexOf('?') > -1 ? '&' : '?') + 'date=' + encodeURIComponent(dateInput.value))
			.then(function (r) { return r.json(); })
			.then(function (d) {
				sel.innerHTML = '';
				var first = document.createElement('option');
				first.value = '';
				first.textContent = !d.bookable ? cfg.i18n.closed : (d.times.length ? cfg.i18n.choose : cfg.i18n.full);
				sel.appendChild(first);
				d.times.forEach(function (t) { var o = document.createElement('option'); o.value = t.value; o.textContent = t.label; sel.appendChild(o); });
			})
			.finally(function () { sel.disabled = false; });
	}
	document.addEventListener('change', function (e) {
		if (e.target.matches && e.target.matches('.llp-concierge [name=slot_date]')) loadSlots(e.target);
	});

	/* Personalization: live counter + preview. */
	document.querySelectorAll('.luma-personalization').forEach(function (box) {
		var input = box.querySelector('input[name=luma_personalization]');
		var n = box.querySelector('.luma-count__n');
		var count = box.querySelector('.luma-count');
		var out = box.querySelector('.luma-preview__text');
		var limit = parseInt(box.getAttribute('data-limit'), 10) || 0;
		if (!input) return;
		function sync() {
			var len = Array.from(input.value).length;
			if (n) n.textContent = len;
			if (count) count.classList.toggle('is-near', limit && len >= limit - 3);
			if (out) {
				out.textContent = input.value.trim() || out.getAttribute('data-empty');
				out.classList.toggle('is-empty', !input.value.trim());
			}
		}
		input.addEventListener('input', sync);
		sync();
	});
})();
