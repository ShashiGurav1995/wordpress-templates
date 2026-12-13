/* Spotwren Market front-end: booking panel, enquiries, inbox, saved, compare, reports. */
(function () {
	'use strict';
	var C = window.SpotwrenMarket || {};
	var T = C.i18n || {};
	var $ = function (s, r) { return (r || document).querySelector(s); };
	var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

	function post(action, data) {
		var fd = new FormData();
		fd.append('action', action);
		fd.append('nonce', C.nonce);
		Object.keys(data || {}).forEach(function (k) { fd.append(k, data[k]); });
		return fetch(C.ajax, { method: 'POST', body: fd, credentials: 'same-origin' }).then(function (r) { return r.json(); });
	}
	function money(n) {
		var v = Math.round(n * 100) / 100;
		return (C.currency || '$') + (v % 1 ? v.toFixed(2) : String(v));
	}
	function store(key, val) {
		if (val === undefined) {
			try { return JSON.parse(localStorage.getItem(key) || '[]'); } catch (e) { return []; }
		}
		try { localStorage.setItem(key, JSON.stringify(val)); } catch (e) { /* private mode */ }
		document.dispatchEvent(new CustomEvent('spw:store', { detail: { key: key, val: val } }));
	}

	/* ---------- Booking panel ---------- */
	function initBooking(form) {
		var maxes = { hourly: +form.dataset.maxHours || 12, daily: +form.dataset.maxDays || 14, monthly: +form.dataset.maxMonths || 6 };
		var unitsSel = $('[name="units"]', form);
		var timeRow = $('[data-time-row]', form);
		var dateIn = $('[name="date"]', form);
		var out = function (k) { return $('[data-q="' + k + '"]', form); };
		var next = $('[data-next]', form);
		var timer = null;
		var last = null;
		var request = 0;
		var selection = new URLSearchParams(window.location.search);
		if (selection.get('time')) {
			var time = $('[name="time"]', form);
			if (Array.from(time.options).some(o => o.value === selection.get('time'))) {
				time.value = selection.get('time');
			}
		}

		function mode() { var m = $('[name="mode"]:checked', form); return m ? m.value : ''; }
		function unitWord(m, n) {
			var w = { hourly: [T.hour, T.hours], daily: [T.day, T.days], monthly: [T.month, T.months] }[m] || ['', ''];
			return n === 1 ? w[0] : w[1];
		}
		function buildUnits(initial) {
			var m = mode();
			var keep = initial ? Math.max(1, parseInt(selection.get('units'), 10) || (m === 'hourly' ? 3 : 1)) : 1;
			var active = $('[name="mode"]:checked', form);
			if (active) {
				$$('.spw-book__price .price, [data-book-bar] .price').forEach(function (el) {
					el.textContent = active.dataset.price;
					el.nextElementSibling.textContent = '/ ' + active.dataset.unit;
				});
			}
			unitsSel.innerHTML = '';
			for (var i = 1; i <= maxes[m]; i++) {
				var o = document.createElement('option');
				o.value = i; o.textContent = i + ' ' + unitWord(m, i);
				if (i === Math.min(keep, maxes[m])) { o.selected = true; }
				unitsSel.appendChild(o);
			}
			if (timeRow) { timeRow.hidden = m !== 'hourly'; }
			$$('[data-mode-note]', form).forEach(function (n) { n.hidden = n.dataset.modeNote !== m; });
		}
		function setPending(on) { form.classList.toggle('is-loading', on); }
		function quote() {
			clearTimeout(timer);
			var current = ++request;
			last = null;
			next.disabled = true;
			setPending(true);
			timer = setTimeout(function () {
				var data = { space_id: form.dataset.space, mode: mode(), date: dateIn.value, time: ($('[name="time"]', form) || {}).value || '', units: unitsSel.value };
				out('avail').textContent = T.checking || '';
				out('avail').className = 'spw-avail';
				setPending(true);
				post('spw_quote', data).then(function (r) {
					if (current !== request) { return; }
					setPending(false);
					if (!r.success) {
						last = null;
						next.disabled = true;
						out('avail').textContent = (r.data && r.data.message) || T.error;
						out('avail').className = 'spw-avail is-bad';
						return;
					}
					last = r.data;
					out('line').textContent = r.data.rate + ' × ' + r.data.units + ' ' + unitWord(data.mode, r.data.units);
					out('subtotal').textContent = r.data.subtotal;
					out('fee').textContent = r.data.fee;
					tween(out('total'), r.data.totalRaw);
					out('label').textContent = r.data.label;
					next.disabled = !r.data.free;
					out('avail').textContent = r.data.free ? (r.data.left > 1 ? form.dataset.leftMany.replace('%d', r.data.left) : form.dataset.leftOne) : form.dataset.full;
					out('avail').className = 'spw-avail ' + (r.data.free ? 'is-good' : 'is-bad');
					form.dispatchEvent(new CustomEvent('spw:quote', { bubbles: true, detail: r.data }));
				}).catch(function () {
					if (current !== request) { return; }
					setPending(false);
					out('avail').textContent = T.error;
				});
			}, 220);
		}
		function tween(el, to) {
			var from = parseFloat((el.dataset.v || '0'));
			el.dataset.v = to;
			if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { el.textContent = money(to); return; }
			var t0 = performance.now();
			(function step(t) {
				var p = Math.min(1, (t - t0) / 420), e = 1 - Math.pow(1 - p, 3);
				el.textContent = money(from + (to - from) * e);
				if (p < 1) { requestAnimationFrame(step); }
			})(t0);
		}
		function go(step) {
			$$('[data-step]', form).forEach(function (s) { s.classList.toggle('is-active', s.dataset.step === String(step)); });
			var tgt = $('[data-step="' + step + '"] input, [data-step="' + step + '"] button', form);
			if (tgt && step === 2) { tgt.focus(); }
		}
		$$('[name="mode"]', form).forEach(function (r) { r.addEventListener('change', function () { buildUnits(); quote(); }); });
		form.addEventListener('change', function (e) { if (e.target.name !== 'mode' && $('[data-step="1"]', form).contains(e.target)) { quote(); } });
		next.addEventListener('click', function () {
			if (!last || !last.free) { return; }
			if (!C.loggedIn) {
				var back = new URL(window.location.href);
				var login = new URL(C.loginUrl);
				['mode', 'date', 'time', 'units'].forEach(function (key) {
					back.searchParams.set(key, form.elements[key].value);
				});
				back.hash = 'book';
				login.searchParams.set('redirect_to', back.href);
				window.location.href = login.href;
				return;
			}
			out('summary').textContent = last.label;
			out('total2').textContent = last.total;
			go(2);
		});
		$$('[data-back]', form).forEach(function (b) { b.addEventListener('click', function () { go(1); }); });
		form.addEventListener('submit', function () { var b = $('[type="submit"]', form); if (b) { b.disabled = true; b.textContent = T.sending; } });
		buildUnits(true);
		quote();
	}
	$$('form.spw-book').forEach(initBooking);

	/* ---------- Enquiry from a space page ---------- */
	$$('form.spw-enquire').forEach(function (f) {
		f.addEventListener('submit', function (e) {
			e.preventDefault();
			if (!C.loggedIn) { window.location.href = C.loginUrl + '?redirect_to=' + encodeURIComponent(window.location.href); return; }
			var status = $('[data-status]', f);
			var btn = $('button', f);
			btn.disabled = true; status.textContent = T.sending;
			post('spw_send', { space_id: f.dataset.space, body: f.body.value }).then(function (r) {
				btn.disabled = false;
				if (r.success) {
					f.body.value = '';
					status.innerHTML = '';
					var a = document.createElement('a'); a.href = r.data.url; a.textContent = f.dataset.sent;
					status.appendChild(a);
					f.classList.add('is-sent');
				} else { status.textContent = (r.data && r.data.message) || T.error; }
			}).catch(function () { btn.disabled = false; status.textContent = T.error; });
		});
	});

	/* ---------- Inbox ---------- */
	var list = $('.spw-thread__list');
	if (list) {
		list.scrollTop = list.scrollHeight;
		var form = $('.spw-thread__form');
		var lastId = function () { var m = $$('.spw-msg', list).pop(); return m ? m.dataset.id : 0; };
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			var ta = form.body; if (!ta.value.trim()) { return; }
			var b = $('button', form); b.disabled = true;
			post('spw_send', { thread: form.dataset.thread, body: ta.value }).then(function (r) {
				b.disabled = false;
				if (r.success) { list.insertAdjacentHTML('beforeend', r.data.html); ta.value = ''; list.scrollTop = list.scrollHeight; }
				else { alert((r.data && r.data.message) || T.error); }
			});
		});
		form.body.addEventListener('keydown', function (e) { if (e.key === 'Enter' && (e.metaKey || e.ctrlKey)) { form.requestSubmit(); } });
		setInterval(function () {
			if (document.hidden) { return; }
			post('spw_poll', { thread: list.dataset.thread, after: lastId() }).then(function (r) {
				if (r.success && r.data.html) { list.insertAdjacentHTML('beforeend', r.data.html); list.scrollTop = list.scrollHeight; }
			});
		}, 15000);
	}

	/* ---------- Saved spaces & compare ---------- */
	function syncButtons() {
		var saved = store('spw_saved'), cmp = store('spw_compare');
		$$('[data-save]').forEach(function (b) {
			var on = saved.indexOf(+b.dataset.save) > -1;
			b.setAttribute('aria-pressed', on); b.classList.toggle('is-on', on);
			var l = $('.spw-save__label', b); if (l) { l.textContent = on ? T.saved : T.save; }
		});
		$$('[data-compare]').forEach(function (b) { var on = cmp.indexOf(+b.dataset.compare) > -1; b.setAttribute('aria-pressed', on); b.classList.toggle('is-on', on); });
		$$('[data-saved-count]').forEach(function (n) { n.textContent = saved.length; n.hidden = !saved.length; });
		var tray = $('#spw-tray');
		if (!tray && cmp.length) {
			tray = document.createElement('div'); tray.id = 'spw-tray'; tray.className = 'spw-tray';
			tray.innerHTML = '<span class="spw-tray__n"></span><a class="btn btn--primary btn--sm" href="#"></a><button type="button" class="spw-link" data-clear-compare>×</button>';
			document.body.appendChild(tray);
		}
		if (tray) {
			tray.classList.toggle('is-on', cmp.length > 0);
			$('.spw-tray__n', tray).textContent = (T.compareN || '%d').replace('%d', cmp.length);
			var a = $('a', tray); a.textContent = T.compare; a.href = C.compareUrl + (C.compareUrl.indexOf('?') > -1 ? '&' : '?') + 'ids=' + cmp.join(',');
		}
	}
	document.addEventListener('click', function (e) {
		var s = e.target.closest('[data-save]');
		if (s) {
			e.preventDefault();
			var id = +s.dataset.save, list = store('spw_saved'), i = list.indexOf(id);
			if (i > -1) { list.splice(i, 1); } else { list.unshift(id); s.classList.add('is-pop'); setTimeout(function () { s.classList.remove('is-pop'); }, 500); }
			store('spw_saved', list.slice(0, 60)); syncButtons();
			return;
		}
		var c = e.target.closest('[data-compare]');
		if (c) {
			e.preventDefault();
			var cid = +c.dataset.compare, cl = store('spw_compare'), ci = cl.indexOf(cid);
			if (ci > -1) { cl.splice(ci, 1); } else if (cl.length >= 3) { alert(T.maxCmp); return; } else { cl.push(cid); }
			store('spw_compare', cl); syncButtons();
			return;
		}
		if (e.target.closest('[data-clear-compare]')) { store('spw_compare', []); syncButtons(); }
		var rem = e.target.closest('[data-remove-compare]');
		if (rem) {
			var rl = store('spw_compare').filter(function (x) { return x !== +rem.dataset.removeCompare; });
			store('spw_compare', rl); window.location.href = C.compareUrl + '?ids=' + rl.join(',');
		}
	});
	syncButtons();

	// Saved and compare pages read IDs from storage when the URL has none.
	var idsPage = $('[data-ids-page]');
	if (idsPage && !/[?&]ids=/.test(window.location.search)) {
		var ids = store(idsPage.dataset.idsPage === 'saved' ? 'spw_saved' : 'spw_compare');
		if (ids.length) { window.location.replace(window.location.pathname + '?ids=' + ids.join(',')); }
	}

	/* ---------- Reports ---------- */
	var dlg = $('#spw-report');
	document.addEventListener('click', function (e) {
		var b = e.target.closest('.spw-report-btn');
		if (!b || !dlg) { return; }
		var f = $('form', dlg);
		f.reset(); f.object_type.value = b.dataset.report; f.object_id.value = b.dataset.id;
		$('.spw-report-status', dlg).textContent = '';
		dlg.showModal();
	});
	if (dlg) {
		$('form', dlg).addEventListener('submit', function (e) {
			var f = e.target;
			if (e.submitter && e.submitter.value === 'cancel') { return; }
			e.preventDefault();
			var r = $('[name="reason"]:checked', f);
			post('spw_report', { object_type: f.object_type.value, object_id: f.object_id.value, reason: r ? r.value : '', details: f.details.value }).then(function (res) {
				$('.spw-report-status', dlg).textContent = res.data && res.data.message ? res.data.message : T.error;
				if (res.success) { setTimeout(function () { dlg.close(); }, 1400); }
			});
		});
	}

	/* ---------- Confirmations ---------- */
	document.addEventListener('submit', function (e) {
		var f = e.target.closest('form[data-confirm]');
		if (f && !window.confirm(f.dataset.confirm)) { e.preventDefault(); }
	}, true);

	/* ---------- Host earnings preview ---------- */
	$$('form[data-earnings]').forEach(function (f) {
		var pct = +f.dataset.earnings || 0;
		function upd() {
			$$('[data-rate]', f).forEach(function (inp) {
				var k = $('[data-keep="' + inp.dataset.rate + '"]', f), v = parseFloat(inp.value);
				k.textContent = v > 0 ? (T.earn + ' ' + money(v * (1 - pct / 100))) : '';
			});
		}
		f.addEventListener('input', upd); upd();
	});
})();
