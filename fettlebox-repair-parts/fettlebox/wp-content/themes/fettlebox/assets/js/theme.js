/**
 * Fettlebox theme behaviour. No dependencies.
 */
(function () {
	'use strict';

	var D = window.FettleboxData || { i18n: {} };
	var T = D.i18n || {};
	var $ = function (sel, ctx) { return (ctx || document).querySelector(sel); };
	var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };

	/* ------------------------------------------------------------------ cookies */
	function setModel(model) {
		model = String(model || '').trim().slice(0, 40);
		if (!model) { return; }
		document.cookie = 'fb_model=' + encodeURIComponent(model) + ';path=' + (D.cookiePath || '/') + ';max-age=' + (180 * 86400) + ';SameSite=Lax' + (location.protocol === 'https:' ? ';Secure' : '');
	}
	function clearModel() {
		document.cookie = 'fb_model=;path=' + (D.cookiePath || '/') + ';max-age=0;SameSite=Lax';
	}

	function ajax(params, method) {
		var body = new URLSearchParams(params);
		if (method === 'POST') {
			return fetch(D.ajaxUrl, { method: 'POST', credentials: 'same-origin', body: body }).then(function (r) { return r.json(); });
		}
		return fetch(D.ajaxUrl + '?' + body.toString(), { credentials: 'same-origin' }).then(function (r) { return r.json(); });
	}

	function escapeHtml(s) {
		return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; });
	}

	/* ------------------------------------------------------------------ navigation drawer */
	var navToggle = $('.menu-toggle');
	var nav = $('#site-nav');
	function setNav(open) {
		if (!nav) { return; }
		nav.classList.toggle('is-open', open);
		document.body.classList.toggle('nav-open', open);
		if (navToggle) { navToggle.setAttribute('aria-expanded', open ? 'true' : 'false'); }
		if (open) { var first = $('a', nav); if (first) { first.focus(); } } else if (navToggle) { navToggle.focus(); }
	}
	if (navToggle) { navToggle.addEventListener('click', function () { setNav(!nav.classList.contains('is-open')); }); }
	$$('.nav-close').forEach(function (b) { b.addEventListener('click', function () { setNav(false); }); });
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && nav && nav.classList.contains('is-open')) { setNav(false); }
	});

	/* ------------------------------------------------------------------ model autocomplete */
	$$('[data-model-ac]').forEach(function (form) {
		var input = $('input[name="fb_model"], input[name="s"]', form);
		var list = $('.ac-list', form);
		if (!input || !list || !D.ajaxUrl) { return; }
		var timer = null;
		var items = [];
		var active = -1;
		var isFit = form.hasAttribute('data-fit');

		function close() { list.hidden = true; active = -1; input.setAttribute('aria-expanded', 'false'); }
		function highlight(i) {
			var links = $$('a', list);
			links.forEach(function (a, n) { a.classList.toggle('is-active', n === i); a.setAttribute('aria-selected', n === i ? 'true' : 'false'); });
			active = i;
			if (links[i]) { links[i].scrollIntoView({ block: 'nearest' }); }
		}
		function choose(i) {
			var it = items[i];
			if (!it) { return; }
			setModel(it.model);
			if (isFit) {
				input.value = it.model;
				close();
				form.dispatchEvent(new Event('submit', { cancelable: true }));
				return;
			}
			window.location.href = it.url;
		}
		function render(data) {
			items = data || [];
			if (!items.length) { close(); return; }
			list.innerHTML = items.map(function (it, i) {
				return '<li role="option" id="' + list.id + '-' + i + '"><a href="' + escapeHtml(it.url) + '" data-i="' + i + '"><strong>' + escapeHtml(it.model) + '</strong><span>' + escapeHtml(it.label) + ' · ' + it.count + ' ' + escapeHtml(T.parts || 'parts') + '</span></a></li>';
			}).join('');
			list.hidden = false;
			input.setAttribute('aria-expanded', 'true');
			active = -1;
		}

		input.setAttribute('role', 'combobox');
		input.setAttribute('aria-expanded', 'false');
		input.addEventListener('input', function () {
			clearTimeout(timer);
			var q = input.value.trim();
			if (q.replace(/[^a-z0-9]/gi, '').length < 2) { close(); return; }
			timer = setTimeout(function () {
				ajax({ action: 'fettlebox_models', nonce: D.nonce, q: q }).then(function (r) {
					if (r && r.success) { render(r.data); }
				}).catch(close);
			}, 180);
		});
		input.addEventListener('keydown', function (e) {
			if (list.hidden) { return; }
			if (e.key === 'ArrowDown') { e.preventDefault(); highlight(Math.min(items.length - 1, active + 1)); }
			else if (e.key === 'ArrowUp') { e.preventDefault(); highlight(Math.max(0, active - 1)); }
			else if (e.key === 'Enter' && active >= 0) { e.preventDefault(); choose(active); }
			else if (e.key === 'Escape') { close(); }
		});
		list.addEventListener('click', function (e) {
			var a = e.target.closest('a[data-i]');
			if (!a) { return; }
			e.preventDefault();
			choose(+a.getAttribute('data-i'));
		});
		document.addEventListener('click', function (e) { if (!form.contains(e.target)) { close(); } });
	});

	/* Remember the model whenever a model form is submitted. */
	$$('[data-model-form]').forEach(function (form) {
		form.addEventListener('submit', function () {
			var input = $('input[name="fb_model"]', form);
			if (input) { setModel(input.value); }
		});
	});

	$$('[data-clear-model]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			clearModel();
			var url = new URL(window.location.href);
			url.searchParams.delete('fb_model');
			window.location.href = url.toString();
		});
	});

	$$('[data-save-model]').forEach(function (a) {
		a.addEventListener('click', function (e) {
			e.preventDefault();
			setModel(a.getAttribute('data-save-model'));
			window.location.reload();
		});
	});

	/* ------------------------------------------------------------------ fit checker */
	$$('form[data-fit]').forEach(function (form) {
		var input = $('input[name="fb_model"]', form);
		var out = $('[data-fit-result]', form);
		var btn = $('button[type="submit"]', form);
		var icons = {
			yes: '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>',
			no: '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4 2.8 19.5h18.4z"/><path d="M12 10v4M12 17h.01"/></svg>',
			info: '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="8.5"/><path d="M12 11v5M12 8h.01"/></svg>'
		};
		function show(status, html) {
			out.className = 'fitcheck__result is-shown is-' + status;
			out.innerHTML = html;
		}
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			var model = input.value.trim();
			if (!model) { show('unknown', icons.info + '<p>' + escapeHtml(T.needModel) + '</p>'); input.focus(); return; }
			btn.disabled = true;
			show('unknown', icons.info + '<p>' + escapeHtml(T.checking) + '</p>');
			ajax({ action: 'fettlebox_fit', nonce: D.nonce, product_id: form.getAttribute('data-fit'), model: model }, 'POST').then(function (r) {
				btn.disabled = false;
				if (!r || !r.success) { show('no', icons.no + '<p>' + escapeHtml((r && r.data && r.data.message) || T.error) + '</p>'); return; }
				var d = r.data;
				if (d.status !== 'unknown') { setModel(model); }
				var extra = '';
				if (d.status === 'no') {
					var url = d.url || (D.shopUrl + (D.shopUrl.indexOf('?') > -1 ? '&' : '?') + 'fb_model=' + encodeURIComponent(model));
					extra = '<small><a href="' + escapeHtml(url) + '">' + escapeHtml(T.seeParts) + '</a></small>';
				}
				var icon = d.status === 'no' ? icons.no : (d.status === 'unknown' ? icons.info : icons.yes);
				show(d.status, icon + '<p>' + escapeHtml(d.message) + extra + '</p>');
			}).catch(function () {
				btn.disabled = false;
				show('no', icons.no + '<p>' + escapeHtml(T.error) + '</p>');
			});
		});
	});

	/* ------------------------------------------------------------------ product tabs from hash */
	function openTabFromHash() {
		if (location.hash.indexOf('#tab-') !== 0) { return; }
		var link = $('.wc-tabs a[href="' + location.hash.replace('#tab-', '#tab-') + '"]');
		if (link) { link.click(); setTimeout(function () { link.scrollIntoView({ behavior: 'smooth', block: 'start' }); }, 60); }
	}
	window.addEventListener('load', openTabFromHash);
	window.addEventListener('hashchange', openTabFromHash);

	/* ------------------------------------------------------------------ compare tray */
	var tray = $('[data-compare-tray]');
	var KEY = 'fettlebox_compare';
	function getIds() {
		try { return (JSON.parse(localStorage.getItem(KEY)) || []).filter(Boolean).slice(0, 4); } catch (e) { return []; }
	}
	function setIds(ids) {
		try { localStorage.setItem(KEY, JSON.stringify(ids)); } catch (e) { /* private mode */ }
		syncCompare();
	}
	function syncCompare() {
		var ids = getIds();
		$$('.js-compare').forEach(function (cb) { cb.checked = ids.indexOf(cb.value) > -1; });
		if (!tray) { return; }
		tray.hidden = ids.length === 0;
		$('[data-compare-count]', tray).textContent = ids.length + ' ' + (T.selected || 'selected');
		var go = $('[data-compare-go]', tray);
		var base = D.compareUrl || go.getAttribute('href');
		go.setAttribute('href', base + (base.indexOf('?') > -1 ? '&' : '?') + 'ids=' + ids.join(',') + '#compare');
		go.setAttribute('aria-disabled', ids.length < 2 ? 'true' : 'false');
		go.style.opacity = ids.length < 2 ? '.55' : '';
	}
	document.addEventListener('change', function (e) {
		if (!e.target.classList || !e.target.classList.contains('js-compare')) { return; }
		var ids = getIds();
		var id = e.target.value;
		if (e.target.checked) {
			if (ids.length >= 4) {
				e.target.checked = false;
				var msg = tray && $('[data-compare-msg]', tray);
				if (msg) { msg.textContent = T.maxCompare; msg.hidden = false; setTimeout(function () { msg.hidden = true; }, 2600); }
				return;
			}
			if (ids.indexOf(id) < 0) { ids.push(id); }
		} else {
			ids = ids.filter(function (x) { return x !== id; });
		}
		setIds(ids);
	});
	if (tray) {
		$('[data-compare-clear]', tray).addEventListener('click', function () { setIds([]); });
		$('[data-compare-go]', tray).addEventListener('click', function (e) { if (getIds().length < 2) { e.preventDefault(); } });
		// Arriving on the compare page from the tray: the table already shows them, so clear the tray.
		if (/[?&]ids=/.test(location.search)) { try { localStorage.removeItem(KEY); } catch (e) { /* ignore */ } }
	}
	syncCompare();
	document.body.addEventListener('updated_wc_div', syncCompare);

	/* ------------------------------------------------------------------ booking slots */
	$$('.fb-booking').forEach(function (wrap) {
		var date = $('#fb_date', wrap);
		var help = $('[data-closed-msg]', wrap);
		var postcode = $('.fb-postcode', wrap);
		var original = help ? help.textContent : '';
		var ajaxUrl = wrap.getAttribute('data-ajax') || D.ajaxUrl;

		function currentType() { var r = $('input[name="fb_type"]:checked', wrap); return r ? r.value : ''; }
		function togglePostcode() {
			var r = $('input[name="fb_type"]:checked', wrap);
			if (postcode) {
				var need = r && r.getAttribute('data-postcode') === '1';
				postcode.hidden = !need;
				var inp = $('input', postcode);
				if (inp) { inp.required = !!need; }
			}
		}
		function loadSlots() {
			if (!date || !date.value) { return; }
			var url = ajaxUrl + '?' + new URLSearchParams({ action: 'fettlebox_slots', date: date.value, type: currentType() }).toString();
			fetch(url, { credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (r) {
				if (!r || !r.success) { return; }
				var full = r.data.full || [];
				$$('.fb-slot', wrap).forEach(function (label) {
					var input = $('input', label);
					var taken = full.indexOf(input.value) > -1;
					input.disabled = taken;
					if (taken && input.checked) { input.checked = false; }
					label.classList.toggle('is-taken', taken && !r.data.closed);
					$('span', label).setAttribute('data-taken', T.taken || 'booked');
				});
				if (help) {
					help.textContent = r.data.closed ? (help.getAttribute('data-closed-msg') || T.closed) : original;
					help.classList.toggle('is-warn', !!r.data.closed);
				}
			}).catch(function () { /* keep all slots enabled; the server re-checks */ });
		}
		$$('input[name="fb_type"]', wrap).forEach(function (r) {
			r.addEventListener('change', function () { togglePostcode(); loadSlots(); });
		});
		if (date) { date.addEventListener('change', loadSlots); }
		togglePostcode();
		loadSlots();
		var err = $('.fb-notice--error', wrap);
		if (err) { err.focus(); }
	});

	/* ------------------------------------------------------------------ repair or replace calculator */
	$$('[data-calc]').forEach(function (calc) {
		var sym = D.currency || '$';
		$$('[data-currency]', calc).forEach(function (s) { s.textContent = sym; });
		var type = $('[data-calc-type]', calc);
		var age = $('[data-calc-age]', calc);
		var life = $('[data-calc-life]', calc);
		var price = $('[data-calc-new]', calc);
		var repair = $('[data-calc-repair]', calc);
		var money = function (n) { return sym + (Math.round(n * 100) / 100).toLocaleString(undefined, { maximumFractionDigits: n < 100 ? 2 : 0 }); };

		function run() {
			var a = Math.max(0, parseFloat(age.value) || 0);
			var l = Math.max(1, parseFloat(life.value) || 1);
			var p = Math.max(0, parseFloat(price.value) || 0);
			var c = Math.max(0, parseFloat(repair.value) || 0);
			var left = Math.max(0, l - a);
			// A repair rarely buys less than a couple of years, even on an old machine.
			var years = Math.max(left, a >= l ? 1 : 2);
			var value = p * (left / l);
			var verdictRepair = c <= value * 0.5 && left > 0;
			var v = $('[data-calc-verdict]', calc);
			v.textContent = verdictRepair ? T.repair : T.replace;
			v.className = 'calc__verdict ' + (verdictRepair ? 'is-repair' : 'is-replace');
			$('[data-calc-years]', calc).textContent = '~' + years;
			$('[data-calc-value]', calc).textContent = money(value);
			$('[data-calc-peryear]', calc).textContent = money(c / years) + ' vs ' + money(p / l);
			var kg = type.options[type.selectedIndex].getAttribute('data-kg');
			$('[data-calc-kg]', calc).textContent = verdictRepair ? '~' + kg + ' kg' : '—';
			$('[data-calc-why]', calc).textContent = verdictRepair ? T.repairWhy : T.replaceWhy;
		}
		type.addEventListener('change', function () { life.value = type.value; run(); });
		[age, life, price, repair].forEach(function (i) { i.addEventListener('input', run); });
		run();
	});

	/* ------------------------------------------------------------------ catalogue filters */
	var filters = $('#shop-filters');
	var openBtn = $('[data-filters-open]');
	function setFilters(open) {
		if (!filters) { return; }
		filters.classList.toggle('is-open', open);
		document.body.classList.toggle('filters-open', open);
		if (openBtn) { openBtn.setAttribute('aria-expanded', open ? 'true' : 'false'); }
	}
	if (openBtn) { openBtn.addEventListener('click', function () { setFilters(true); }); }
	$$('[data-filters-close]').forEach(function (b) { b.addEventListener('click', function () { setFilters(false); if (openBtn) { openBtn.focus(); } }); });
	// On wide screens, apply a filter as soon as it is ticked.
	$$('[data-filters] input[type="checkbox"]').forEach(function (cb) {
		cb.addEventListener('change', function () {
			if (window.matchMedia('(min-width: 961px)').matches) { cb.form.submit(); }
		});
	});

	/* ------------------------------------------------------------------ sticky add to cart (phones) */
	var sticky = $('[data-sticky-atc]');
	var cartForm = $('form.cart');
	if (sticky && cartForm && 'IntersectionObserver' in window) {
		new IntersectionObserver(function (entries) {
			var e = entries[0];
			sticky.classList.toggle('is-shown', !e.isIntersecting && e.boundingClientRect.top < 0);
		}).observe(cartForm);
	}
}());
