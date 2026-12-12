/* Resonest Core: tabs, fee preview, photo previews, saving, booking helpers and message polling. */
(function () {
	'use strict';
	var C = window.ResonestCore || {};

	function money(n) {
		var v = Math.round(n * 100) / 100;
		return (C.currency || '$') + v.toLocaleString(undefined, { minimumFractionDigits: v % 1 ? 2 : 0, maximumFractionDigits: 2 });
	}

	function post(action, data) {
		var body = new FormData();
		body.append('action', action);
		body.append('nonce', C.nonce);
		Object.keys(data || {}).forEach(function (k) { body.append(k, data[k]); });
		return fetch(C.ajax, { method: 'POST', credentials: 'same-origin', body: body }).then(function (r) {
			return r.json().then(function (j) { j.status = r.status; return j; });
		});
	}

	/* Tabs: [data-rn-tabs] with buttons [role=tab][aria-controls]. Arrow keys move between tabs. */
	document.querySelectorAll('[data-rn-tabs]').forEach(function (wrap) {
		var tabs = Array.prototype.slice.call(wrap.querySelectorAll('[role="tab"]'));
		function show(tab, focus) {
			tabs.forEach(function (t) {
				var on = t === tab;
				t.setAttribute('aria-selected', on ? 'true' : 'false');
				t.tabIndex = on ? 0 : -1;
				var panel = document.getElementById(t.getAttribute('aria-controls'));
				if (panel) { panel.hidden = !on; }
			});
			if (focus) { tab.focus(); }
		}
		tabs.forEach(function (t, i) {
			t.tabIndex = t.getAttribute('aria-selected') === 'true' ? 0 : -1;
			t.addEventListener('click', function () { show(t); });
			t.addEventListener('keydown', function (e) {
				var n = e.key === 'ArrowRight' ? i + 1 : e.key === 'ArrowLeft' ? i - 1 : null;
				if (n === null) { return; }
				e.preventDefault();
				show(tabs[(n + tabs.length) % tabs.length], true);
			});
		});
		var hashTab = location.hash && wrap.querySelector('[role="tab"][aria-controls="' + location.hash.slice(1) + '"]');
		if (hashTab) { show(hashTab); }
	});

	/* Fee preview for sellers and the pricing calculator. */
	document.querySelectorAll('[data-rn-fee-input]').forEach(function (input) {
		var scope = input.closest('form') || document;
		var out = scope.querySelector('[data-rn-fee-out]');
		if (!out) { return; }
		function calc() {
			var price = parseFloat(input.value) || 0;
			var fee = Math.max(price * (C.feePct || 0) / 100, price ? (C.feeMin || 0) : 0);
			out.innerHTML = price
				? '<span>' + ((C.i18n && C.i18n.fee) || 'Resonest fee') + ' (' + C.feePct + '%)</span><strong>' + money(fee) + '</strong><span>' + ((C.i18n && C.i18n.receive) || 'You receive') + '</span><strong class="rn-calc__net">' + money(price - fee) + '</strong>'
				: '';
		}
		input.addEventListener('input', calc);
		calc();
	});

	/* Show or hide a block with a checkbox. */
	document.querySelectorAll('[data-rn-toggle]').forEach(function (box) {
		var el = document.getElementById(box.getAttribute('data-rn-toggle'));
		if (!el) { return; }
		function sync() { el.hidden = !box.checked; }
		box.addEventListener('change', sync);
		sync();
	});

	/* Photo previews with a limit. */
	document.querySelectorAll('input[type="file"][data-max]').forEach(function (input) {
		var preview = input.closest('form').querySelector('[data-rn-preview]');
		input.addEventListener('change', function () {
			var max = parseInt(input.getAttribute('data-max'), 10) || 8;
			if (input.files.length > max) {
				alert((C.i18n && C.i18n.tooMany) || 'Too many photos.');
				input.value = '';
			}
			if (!preview) { return; }
			preview.innerHTML = '';
			Array.prototype.slice.call(input.files, 0, max).forEach(function (f) {
				var img = document.createElement('img');
				img.alt = '';
				img.src = URL.createObjectURL(f);
				preview.appendChild(img);
			});
		});
	});

	/* Confirm destructive forms. */
	document.querySelectorAll('form[data-rn-confirm]').forEach(function (f) {
		f.addEventListener('submit', function (e) {
			if (!window.confirm(f.getAttribute('data-rn-confirm'))) { e.preventDefault(); }
		});
	});

	/* Save (heart) buttons. */
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('[data-rn-save]');
		if (!btn) { return; }
		e.preventDefault();
		if (!C.loggedIn) {
			location.href = C.loginUrl + (C.loginUrl.indexOf('?') > -1 ? '&' : '?') + 'redirect_to=' + encodeURIComponent(location.href);
			return;
		}
		btn.disabled = true;
		post('resonest_toggle_save', { id: btn.getAttribute('data-rn-save') }).then(function (j) {
			btn.disabled = false;
			if (!j.success) { return; }
			document.querySelectorAll('[data-rn-save="' + btn.getAttribute('data-rn-save') + '"]').forEach(function (b) {
				b.setAttribute('aria-pressed', j.data.saved ? 'true' : 'false');
				var label = b.querySelector('[data-rn-save-label]');
				if (label) { label.textContent = j.data.saved ? ((C.i18n && C.i18n.saved) || 'Saved') : ((C.i18n && C.i18n.save) || 'Save'); }
			});
		});
	});

	/* Play-test: hide taken times for the chosen day. */
	document.querySelectorAll('[data-rn-playtest]').forEach(function (form) {
		var taken = [];
		try { taken = JSON.parse(form.getAttribute('data-taken') || '[]'); } catch (err) { taken = []; }
		var date = form.querySelector('input[name="date"]');
		var radios = form.querySelectorAll('input[name="slot"]');
		function sync() {
			radios.forEach(function (r) {
				var busy = taken.indexOf(date.value + ' ' + r.value) > -1;
				r.disabled = busy;
				r.closest('label').classList.toggle('is-taken', busy);
				if (busy && r.checked) { r.checked = false; }
			});
		}
		date.addEventListener('change', sync);
		sync();
	});

	/* Rent-to-try: live total and overlap warning. */
	document.querySelectorAll('[data-rn-rental]').forEach(function (form) {
		var rate = parseFloat(form.getAttribute('data-rate')) || 0;
		var deposit = parseFloat(form.getAttribute('data-deposit')) || 0;
		var ranges = [];
		try { ranges = JSON.parse(form.getAttribute('data-booked') || '[]'); } catch (err) { ranges = []; }
		var start = form.querySelector('input[name="start"]');
		var end = form.querySelector('input[name="end"]');
		var out = form.querySelector('[data-rn-rental-out]');
		var submit = form.querySelector('button[type="submit"]');
		function sync() {
			if (start.value) { end.min = start.value; }
			if (!start.value || !end.value || end.value < start.value) { out.textContent = ''; submit.disabled = false; return; }
			var days = Math.round((new Date(end.value) - new Date(start.value)) / 86400000) + 1;
			var clash = ranges.some(function (r) { return start.value <= r[1] && end.value >= r[0]; });
			if (clash) {
				out.textContent = out.getAttribute('data-clash');
				submit.disabled = true;
				return;
			}
			if (days > 14) {
				out.textContent = out.getAttribute('data-long');
				submit.disabled = true;
				return;
			}
			submit.disabled = false;
			out.textContent = days + ' × ' + money(rate) + ' = ' + money(days * rate) + (deposit ? ' + ' + money(deposit) + ' ' + out.getAttribute('data-deposit-label') : '');
		}
		start.addEventListener('change', sync);
		end.addEventListener('change', sync);
		sync();
	});

	/* Offer: show the gap to the asking price. */
	document.querySelectorAll('[data-rn-offer]').forEach(function (form) {
		var price = parseFloat(form.getAttribute('data-price')) || 0;
		var input = form.querySelector('input[name="amount"]');
		var out = form.querySelector('[data-rn-offer-out]');
		input.addEventListener('input', function () {
			var v = parseFloat(input.value) || 0;
			out.textContent = v && price ? Math.round((1 - v / price) * 100) + '% ' + out.getAttribute('data-below') : '';
		});
	});

	/* Messages: poll the open thread and the unread badge. */
	var thread = document.querySelector('[data-rn-thread]');
	var badges = document.querySelectorAll('[data-rn-unread]');
	if (C.loggedIn && (thread || badges.length)) {
		var tick = function () {
			if (document.hidden) { return; }
			var data = {};
			if (thread) {
				data.thread = thread.getAttribute('data-rn-thread');
				data.after = thread.getAttribute('data-last') || 0;
			}
			post('resonest_poll', data).then(function (j) {
				if (!j.success) { return; }
				badges.forEach(function (b) {
					b.textContent = j.data.unread;
					b.hidden = !j.data.unread;
				});
				if (thread && j.data.html) {
					thread.insertAdjacentHTML('beforeend', j.data.html);
					thread.setAttribute('data-last', j.data.last);
					thread.lastElementChild.scrollIntoView({ block: 'nearest' });
				}
			}).catch(function () {});
		};
		setInterval(tick, thread ? 12000 : 60000);
	}
	if (thread && thread.lastElementChild) {
		thread.scrollTop = thread.scrollHeight;
	}
})();
