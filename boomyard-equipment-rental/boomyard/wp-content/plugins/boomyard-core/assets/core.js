/* Boomyard Core: tabs, earnings preview, photo previews, saving, rental calculator, inspection slots and message polling. */
(function () {
	'use strict';
	var C = window.BoomyardCore || {};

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

	/* Tabs: [data-by-tabs] with buttons [role=tab][aria-controls]. Arrow keys move between tabs. */
	document.querySelectorAll('[data-by-tabs]').forEach(function (wrap) {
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

	/* Earnings preview for owners and the pricing calculator: day rate (and optional days a month). */
	document.querySelectorAll('[data-by-fee-input]').forEach(function (input) {
		var scope = input.closest('form') || document;
		var out = scope.querySelector('[data-by-fee-out]');
		var daysIn = scope.querySelector('[data-by-fee-days]');
		if (!out) { return; }
		function calc() {
			var rate = parseFloat(input.value) || 0;
			var days = daysIn ? Math.max(1, parseInt(daysIn.value, 10) || 1) : 1;
			var gross = rate * days;
			var fee = Math.max(gross * (C.feePct || 0) / 100, gross ? (C.feeMin || 0) : 0);
			var t = C.i18n || {};
			out.innerHTML = gross
				? '<span>' + (daysIn ? (t.monthHire || 'Hire a month') : (t.dayHire || 'One day on hire')) + '</span><strong data-by-roll>' + money(gross) + '</strong>' +
				  '<span>' + (t.fee || 'Boomyard commission') + ' (' + C.feePct + '%)</span><strong data-by-roll>' + money(fee) + '</strong>' +
				  '<span>' + (t.receive || 'You receive') + '</span><strong class="by-calc__net" data-by-roll>' + money(gross - fee) + '</strong>'
				: '';
			out.dispatchEvent(new CustomEvent('by:update', { bubbles: true }));
		}
		input.addEventListener('input', calc);
		if (daysIn) { daysIn.addEventListener('input', calc); }
		calc();
	});

	/* Show or hide a block with a checkbox. */
	document.querySelectorAll('[data-by-toggle]').forEach(function (box) {
		var el = document.getElementById(box.getAttribute('data-by-toggle'));
		if (!el) { return; }
		function sync() { el.hidden = !box.checked; }
		box.addEventListener('change', sync);
		sync();
	});

	/* Photo previews with a limit. */
	document.querySelectorAll('input[type="file"][data-max]').forEach(function (input) {
		var preview = input.closest('form').querySelector('[data-by-preview]');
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
	document.querySelectorAll('form[data-by-confirm]').forEach(function (f) {
		f.addEventListener('submit', function (e) {
			if (!window.confirm(f.getAttribute('data-by-confirm'))) { e.preventDefault(); }
		});
	});

	/* Save (heart) buttons. */
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('[data-by-save]');
		if (!btn) { return; }
		e.preventDefault();
		if (!C.loggedIn) {
			location.href = C.loginUrl + (C.loginUrl.indexOf('?') > -1 ? '&' : '?') + 'redirect_to=' + encodeURIComponent(location.href);
			return;
		}
		btn.disabled = true;
		post('boomyard_toggle_save', { id: btn.getAttribute('data-by-save') }).then(function (j) {
			btn.disabled = false;
			if (!j.success) { return; }
			document.querySelectorAll('[data-by-save="' + btn.getAttribute('data-by-save') + '"]').forEach(function (b) {
				b.setAttribute('aria-pressed', j.data.saved ? 'true' : 'false');
				var label = b.querySelector('[data-by-save-label]');
				if (label) { label.textContent = j.data.saved ? ((C.i18n && C.i18n.saved) || 'Saved') : ((C.i18n && C.i18n.save) || 'Save'); }
			});
		});
	});

	/* Rates: mirror of boomyard_rates() and boomyard_rate_for_days() in PHP. */
	function rates(r) {
		var day = r.day || 0;
		var week = r.week || day * 5;
		var month = r.month || week * 3.5;
		return { day: day, week: week, month: month };
	}
	function plural(n, one, many) { return n + ' ' + (n === 1 ? one : many); }
	function rateFor(r, days) {
		var t = C.i18n || {};
		var x = rates(r);
		days = Math.max(1, days | 0);
		var months = Math.floor(days / 28);
		var rest = days - months * 28;
		var weeks = Math.floor(rest / 7);
		var odd = rest - weeks * 7;
		var tail = Math.min(odd * x.day, x.week);
		var mixed = months * x.month + weeks * x.week + tail;
		var byDay = days * x.day, byWeek = Math.ceil(days / 7) * x.week, byMonth = Math.ceil(days / 28) * x.month;
		var best = Math.min(mixed, byDay, byWeek, byMonth);
		var label;
		if (best === byDay) {
			label = plural(days, t.day || 'day', t.days || 'days') + ' × ' + money(x.day);
		} else if (best === byMonth && best !== mixed) {
			label = plural(Math.ceil(days / 28), t.monthRate || 'month rate', t.monthRates || 'month rates');
		} else if (best === byWeek && best !== mixed) {
			label = plural(Math.ceil(days / 7), t.weekRate || 'week rate', t.weekRates || 'week rates');
		} else {
			var parts = [];
			if (months) { parts.push(plural(months, t.month || 'month', t.months || 'months')); }
			var w = weeks + (odd && tail === x.week ? 1 : 0);
			if (w) { parts.push(plural(w, t.week || 'week', t.weeks || 'weeks')); }
			if (odd && tail < x.week) { parts.push(plural(odd, t.day || 'day', t.days || 'days')); }
			label = parts.join(' + ');
		}
		return { amount: Math.round(best * 100) / 100, label: label, perDay: best / days };
	}
	window.BoomyardRates = { rates: rates, rateFor: rateFor };

	function daysBetween(a, b) { return Math.round((new Date(b) - new Date(a)) / 86400000) + 1; }
	function addDays(iso, n) {
		var d = new Date(iso + 'T12:00:00');
		d.setDate(d.getDate() + n);
		return d.toISOString().slice(0, 10);
	}
	function json(el, attr, fallback) {
		try { return JSON.parse(el.getAttribute(attr) || ''); } catch (err) { return fallback; }
	}
	function setOut(form, key, value, show) {
		form.querySelectorAll('[data-by-q="' + key + '"]').forEach(function (el) {
			el.textContent = value;
			var row = el.closest('[data-by-q-row]');
			if (row) { row.hidden = show === false; }
		});
	}

	/* Rental and long-term quote forms: live breakdown, minimum and overlap checks. */
	document.querySelectorAll('[data-by-rental], [data-by-quote]').forEach(function (form) {
		var isQuote = form.hasAttribute('data-by-quote');
		var r = json(form, 'data-rates', {});
		var ranges = json(form, 'data-booked', []);
		var start = form.querySelector('input[name="start"]');
		var end = form.querySelector('input[name="end"]');
		var weeksIn = form.querySelector('[name="weeks"]');
		var amount = form.querySelector('input[name="amount"]');
		var op = form.querySelector('input[name="operator"]');
		var msg = form.querySelector('[data-by-rental-msg]');
		var submit = form.querySelector('button[type="submit"]');
		var t = C.i18n || {};
		function choice(name) {
			var el = form.querySelector('input[name="' + name + '"]:checked');
			return el ? el.value : '';
		}
		function sync() {
			var s = start && start.value;
			var e = isQuote ? (s && weeksIn ? addDays(s, (parseInt(weeksIn.value, 10) || 4) * 7 - 1) : '') : (end && end.value);
			if (end && s) { end.min = s; }
			var problem = '';
			var days = s && e && e >= s ? daysBetween(s, e) : 0;
			if (days) {
				if (ranges.some(function (x) { return s <= x[1] && e >= x[0]; })) {
					problem = t.clash || 'Those days overlap another booking.';
				} else if (days < (r.min_days || 1)) {
					problem = (t.minDays || 'Minimum hire: %d days.').replace('%d', r.min_days);
				} else if (!isQuote && days > (r.max_days || 90)) {
					problem = (t.tooLong || 'Book up to %d days, or ask for a long-term quote.').replace('%d', r.max_days || 90);
				}
			}
			if (msg) { msg.textContent = problem; msg.hidden = !problem; }
			if (submit) { submit.disabled = !!problem; }
			form.classList.toggle('has-quote', !!days && !problem);
			if (!days || problem) {
				form.dispatchEvent(new CustomEvent('by:update', { bubbles: true }));
				return;
			}
			var rate = rateFor(r, days);
			var delivery = (r.fulfil === 'delivery' || (r.fulfil === 'both' && choice('fulfil') === 'delivery')) ? (r.delivery || 0) : 0;
			var operator = op && op.checked ? days * (r.operator_day || 0) : 0;
			var machine = rate.amount;
			if (isQuote && amount) {
				var v = parseFloat(amount.value) || 0;
				setOut(form, 'list', money(rate.amount));
				setOut(form, 'gap', v && v < rate.amount ? Math.round((1 - v / rate.amount) * 100) + '% ' + (t.below || 'below the listed price') : '', !!v);
				if (v) { machine = v; }
			}
			var protection = choice('protection') === 'own' ? 0 : Math.round(machine * (r.protection_pct || 0)) / 100;
			var deposit = r.deposit || 0;
			setOut(form, 'days', plural(days, t.day || 'day', t.days || 'days'));
			setOut(form, 'label', rate.label);
			setOut(form, 'rate', money(machine));
			setOut(form, 'perday', money(machine / days) + ' ' + (t.perDay || 'a day'));
			setOut(form, 'delivery', delivery ? money(delivery) : (t.free || 'Free'), r.fulfil !== 'pickup' && (r.fulfil === 'delivery' || choice('fulfil') === 'delivery'));
			setOut(form, 'operator', money(operator), operator > 0);
			setOut(form, 'protection', protection ? money(protection) : (t.ownCover || 'Own insurance'));
			setOut(form, 'deposit', money(deposit), deposit > 0);
			setOut(form, 'total', money(machine + delivery + operator + protection + deposit));
			form.dispatchEvent(new CustomEvent('by:update', { bubbles: true }));
		}
		form.addEventListener('input', sync);
		form.addEventListener('change', sync);
		sync();
	});

	/* Yard inspection: hide taken times for the chosen day. */
	document.querySelectorAll('[data-by-viewing]').forEach(function (form) {
		var taken = json(form, 'data-taken', []);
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

	/* Messages: poll the open thread and the unread badge. */
	var thread = document.querySelector('[data-by-thread]');
	var badges = document.querySelectorAll('[data-by-unread]');
	if (C.loggedIn && (thread || badges.length)) {
		var tick = function () {
			if (document.hidden) { return; }
			var data = {};
			if (thread) {
				data.thread = thread.getAttribute('data-by-thread');
				data.after = thread.getAttribute('data-last') || 0;
			}
			post('boomyard_poll', data).then(function (j) {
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
