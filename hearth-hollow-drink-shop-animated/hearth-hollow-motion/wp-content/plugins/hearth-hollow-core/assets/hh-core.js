/* Hearth & Hollow Core: AJAX form submits with inline errors, subscription builder and booking helpers.
   Every form still works without JS (it posts to admin-post.php). */
(function () {
	'use strict';
	var cfg = window.hhCore || {};

	function msgEl(form) {
		var el = form.querySelector('.hh-form-msg');
		if (!el && form.nextElementSibling && form.nextElementSibling.classList.contains('hh-form-msg')) el = form.nextElementSibling;
		return el;
	}

	function clearErrors(form) {
		form.querySelectorAll('.hh-error').forEach(function (e) { e.textContent = ''; e.hidden = true; });
		form.querySelectorAll('[aria-invalid]').forEach(function (e) { e.removeAttribute('aria-invalid'); });
	}

	function showErrors(form, errors) {
		Object.keys(errors || {}).forEach(function (key) {
			var field = form.querySelector('[name="' + key + '"],[name="' + key + '[]"]');
			if (!field) return;
			var wrap = field.closest('.hh-field,fieldset');
			var err = wrap && wrap.querySelector('.hh-error');
			if (err) { err.textContent = errors[key]; err.hidden = false; }
			if (field.matches('input,select,textarea')) field.setAttribute('aria-invalid', 'true');
		});
		var first = form.querySelector('[aria-invalid=true]');
		if (first) first.focus();
	}

	function submit(form, e) {
		if (!window.fetch || !window.FormData || !cfg.ajaxUrl) return;
		e.preventDefault();
		var btn = form.querySelector('[type=submit]');
		var msg = msgEl(form);
		var label = btn ? btn.textContent : '';
		clearErrors(form);
		if (btn) { btn.disabled = true; btn.textContent = cfg.sending || '…'; }
		fetch(cfg.ajaxUrl, { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (res) {
				var data = res && res.data ? res.data : {};
				if (msg) {
					msg.textContent = data.message || cfg.failed;
					msg.className = msg.className.replace(/\bis-(ok|error)\b/g, '').trim() + (res.success ? ' is-ok' : ' is-error');
				}
				if (res.success) {
					form.reset();
					form.dispatchEvent(new Event('hh:reset'));
					form.classList.add('is-sent');
					if (form.dataset.hhForm === 'booking') {
						var opt = form.querySelector('select[name=slot] option:checked');
						if (opt && opt.value) opt.remove();
					}
				} else {
					showErrors(form, data.errors);
				}
				if (msg && msg.getBoundingClientRect().top < 0) msg.scrollIntoView({ behavior: 'smooth', block: 'center' });
			})
			.catch(function () { if (msg) { msg.textContent = cfg.failed; msg.className += ' is-error'; } })
			.then(function () { if (btn) { btn.disabled = false; btn.textContent = label; } });
	}

	function money(symbol, n) { return symbol + n.toFixed(2); }

	function initSubscription(form) {
		var products = form.querySelectorAll('.hh-product');
		var quote = form.querySelector('.hh-quote__price');
		var note = form.querySelector('.hh-quote__note');
		var grind = form.querySelector('.hh-grind');
		var quoteBox = form.querySelector('.hh-quote');
		var symbol = quoteBox && quoteBox.dataset.currency ? quoteBox.dataset.currency : '$';
		var baseNote = note ? note.textContent : '';

		function plan() { var c = form.querySelector('input[name=plan]:checked'); return c ? c.value : 'both'; }

		function update() {
			var p = plan();
			products.forEach(function (el) {
				var show = p === 'both' || el.dataset.group === p;
				el.hidden = !show;
				if (!show) el.querySelector('input').checked = false;
			});
			if (grind) grind.hidden = p === 'tea';
			var checked = form.querySelectorAll('.hh-product input:checked');
			form.querySelectorAll('.hh-product input').forEach(function (i) { i.disabled = !i.checked && checked.length >= 3; });
			var qty = parseInt((form.querySelector('[name=quantity]') || {}).value || '1', 10);
			var sum = 0;
			checked.forEach(function (i) { sum += parseFloat(i.dataset.price || '0'); });
			var pct = checked.length >= 2 ? 15 : 10;
			if (quote) quote.textContent = checked.length ? money(symbol, Math.round(sum * qty * (100 - pct)) / 100) : '—';
			if (note) note.textContent = checked.length ? (pct + '% off applied · ' + (checked.length < 2 ? 'add a second favorite to save 15%.' : 'shipping is free over $45.')) : baseNote;
		}
		form.addEventListener('change', update);
		form.addEventListener('hh:reset', function () { setTimeout(update, 0); });
		update();
	}

	function initBooking(form) {
		var phone = form.querySelector('[name=phone]');
		var guests = form.querySelector('[name=guests]');
		function update() {
			var c = form.querySelector('input[name=format]:checked');
			var isPhone = c && c.value === 'phone';
			if (phone) phone.required = isPhone;
			if (guests) { guests.disabled = isPhone; if (isPhone) guests.value = '1'; }
		}
		form.addEventListener('change', update);
		update();
	}

	document.addEventListener('DOMContentLoaded', function () {
		document.querySelectorAll('form[data-hh-form]').forEach(function (form) {
			form.addEventListener('submit', function (e) { submit(form, e); });
			if (form.dataset.hhForm === 'subscription') initSubscription(form);
			if (form.dataset.hhForm === 'booking') initBooking(form);
		});
	});
})();
