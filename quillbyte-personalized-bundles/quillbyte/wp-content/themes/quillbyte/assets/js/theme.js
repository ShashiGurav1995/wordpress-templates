/**
 * Quillbyte theme scripts: drawer, search, filters, home personaliser, product proof preview,
 * gift scheduling toggle, compare tray, sticky add-to-cart and booking slot availability.
 * No dependencies.
 */
(function () {
	'use strict';

	var data = window.QuillbyteData || { i18n: {} };
	var i18n = data.i18n || {};
	var body = document.body;
	var NAME_KEY = 'quillbyte_for';

	function $(sel, ctx) { return (ctx || document).querySelector(sel); }
	function $$(sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); }

	function store(key, value) {
		try {
			if (value === undefined) { return JSON.parse(window.localStorage.getItem(key) || 'null'); }
			if (value === null) { window.localStorage.removeItem(key); return null; }
			window.localStorage.setItem(key, JSON.stringify(value));
		} catch (e) { /* storage unavailable */ }
		return null;
	}

	/* Focus trap for dialogs ------------------------------------------------------ */
	var lastFocus = null;
	function trap(panel, e) {
		if (e.key !== 'Tab' || !panel) { return; }
		var f = $$('a[href], button:not([disabled]), input:not([disabled]), select, textarea, [tabindex]:not([tabindex="-1"])', panel)
			.filter(function (el) { return el.offsetParent !== null; });
		if (!f.length) { return; }
		var first = f[0], last = f[f.length - 1];
		if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
		else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
	}

	/* Mobile drawer ---------------------------------------------------------------- */
	var drawer = $('[data-drawer]');
	var drawerBtn = $('[data-drawer-open]');
	function openDrawer() {
		if (!drawer) { return; }
		lastFocus = document.activeElement;
		drawer.hidden = false;
		body.classList.add('is-locked');
		if (drawerBtn) { drawerBtn.setAttribute('aria-expanded', 'true'); }
		requestAnimationFrame(function () { drawer.classList.add('is-open'); });
		var close = $('.drawer__head [data-drawer-close]', drawer);
		if (close) { close.focus(); }
	}
	function closeDrawer() {
		if (!drawer || drawer.hidden) { return; }
		drawer.classList.remove('is-open');
		body.classList.remove('is-locked');
		if (drawerBtn) { drawerBtn.setAttribute('aria-expanded', 'false'); }
		setTimeout(function () { drawer.hidden = true; }, 220);
		if (lastFocus) { lastFocus.focus(); }
	}
	if (drawerBtn) { drawerBtn.addEventListener('click', openDrawer); }
	$$('[data-drawer-close]').forEach(function (b) { b.addEventListener('click', closeDrawer); });
	if (drawer) { drawer.addEventListener('keydown', function (e) { trap($('.drawer__panel', drawer), e); }); }

	/* Search panel ----------------------------------------------------------------- */
	var searchBtn = $('[data-search-toggle]');
	var searchPanel = $('[data-search-panel]');
	function setSearch(open) {
		if (!searchPanel) { return; }
		searchPanel.hidden = !open;
		if (searchBtn) { searchBtn.setAttribute('aria-expanded', open ? 'true' : 'false'); }
		if (open) { var input = $('input[type="search"]', searchPanel); if (input) { input.focus(); } }
	}
	if (searchBtn && searchPanel) {
		searchBtn.addEventListener('click', function () { setSearch(searchPanel.hidden); });
	}

	/* Shop filters: drawer on small screens, apply on change on large ones ------------ */
	var filters = $('[data-filters]');
	var filtersBtn = $('[data-filters-open]');
	var mq = window.matchMedia('(min-width: 960px)');
	function openFilters() {
		if (!filters) { return; }
		lastFocus = document.activeElement;
		filters.classList.add('is-open');
		body.classList.add('is-locked');
		if (filtersBtn) { filtersBtn.setAttribute('aria-expanded', 'true'); }
		var c = $('[data-filters-close]', filters); if (c) { c.focus(); }
	}
	function closeFilters() {
		if (!filters || !filters.classList.contains('is-open')) { return; }
		filters.classList.remove('is-open');
		body.classList.remove('is-locked');
		if (filtersBtn) { filtersBtn.setAttribute('aria-expanded', 'false'); }
		if (lastFocus) { lastFocus.focus(); }
	}
	if (filtersBtn) { filtersBtn.addEventListener('click', openFilters); }
	$$('[data-filters-close]').forEach(function (b) { b.addEventListener('click', closeFilters); });
	if (filters) { filters.addEventListener('keydown', function (e) { if (filters.classList.contains('is-open')) { trap(filters, e); } }); }

	var filterForm = $('[data-filter-form]');
	if (filterForm) {
		// Drop empty params so unfiltered URLs stay clean and indexable.
		filterForm.addEventListener('submit', function () {
			$$('input, select', filterForm).forEach(function (el) {
				var choice = el.type === 'radio' || el.type === 'checkbox';
				if (choice ? (el.checked && !el.value) : !el.value) { el.disabled = true; }
			});
		});
		filterForm.addEventListener('change', function () {
			if (mq.matches) {
				if (filterForm.requestSubmit) { filterForm.requestSubmit(); } else { filterForm.submit(); }
			}
		});
	}

	/* Escape closes overlays ------------------------------------------------------- */
	document.addEventListener('keydown', function (e) {
		if (e.key !== 'Escape') { return; }
		closeDrawer();
		closeFilters();
		if (searchPanel && !searchPanel.hidden) { setSearch(false); if (searchBtn) { searchBtn.focus(); } }
	});

	/* Home personaliser: the name appears on the print and the phone ----------------- */
	var heroForm = $('[data-hero-form]');
	if (heroForm) {
		var heroName = $('[data-hero-name]', heroForm);
		var heroOcc = $('[data-hero-occasion]', heroForm);
		var heroBtn = $('[data-hero-submit]', heroForm);
		var outs = $$('[data-hero-out]');
		var lineOut = $('[data-hero-occasion-out]');
		var placeholder = i18n.previewName || 'Their name';
		var syncHero = function () {
			var name = heroName ? heroName.value.trim() : '';
			outs.forEach(function (o) {
				o.textContent = name || placeholder;
				o.classList.toggle('is-empty', !name);
			});
			if (heroBtn) {
				heroBtn.textContent = name ? (i18n.shopFor || 'Find a bundle for %s').replace('%s', name) : (i18n.shopAny || 'Find a bundle');
			}
			if (lineOut && heroOcc) {
				var opt = heroOcc.options[heroOcc.selectedIndex];
				lineOut.textContent = (opt && opt.getAttribute('data-line')) || lineOut.getAttribute('data-default') || '';
			}
		};
		if (heroName) {
			var saved = store(NAME_KEY);
			if (saved && !heroName.value) { heroName.value = String(saved).slice(0, 30); }
			heroName.addEventListener('input', syncHero);
		}
		if (heroOcc) { heroOcc.addEventListener('change', syncHero); }
		heroForm.addEventListener('submit', function () {
			var name = heroName ? heroName.value.trim() : '';
			store(NAME_KEY, name || null);
			if (heroName && !name) { heroName.disabled = true; }
			if (heroOcc && !heroOcc.value) { heroOcc.disabled = true; }
		});
		syncHero();
	}
	$$('[data-forget-name]').forEach(function (a) {
		a.addEventListener('click', function () { store(NAME_KEY, null); });
	});

	/* Product personaliser: live proof preview, counter, gift scheduling ------------ */
	var personal = $('[data-qb-personalise]');
	if (personal) {
		var card = $('[data-proof-card]');
		var bind = function (inputSel, outSel, format) {
			var input = $(inputSel, personal);
			var out = card ? $(outSel, card) : null;
			if (!input || !out) { return; }
			var sync = function () {
				var v = input.value.trim();
				out.textContent = v ? (format ? format(v) : v) : (out.getAttribute('data-empty') || '');
				out.classList.toggle('is-empty', !v);
			};
			input.addEventListener('input', sync);
			input.addEventListener('change', sync);
			sync();
		};
		var longDate = function (v) {
			var d = new Date(v + 'T12:00:00');
			if (isNaN(d.getTime())) { return v; }
			try { return d.toLocaleDateString(document.documentElement.lang || undefined, { day: 'numeric', month: 'long', year: 'numeric' }); }
			catch (e) { return v; }
		};
		bind('[data-qb-preview-name]', '[data-qb-out-name]');
		bind('[data-qb-preview-date]', '[data-qb-out-date]', longDate);
		bind('[data-qb-preview-message]', '[data-qb-out-message]');

		var msg = $('[data-qb-preview-message]', personal);
		var count = $('[data-qb-count]', personal);
		if (msg && count) {
			var countSync = function () { count.textContent = msg.value.length; };
			msg.addEventListener('input', countSync);
			countSync();
		}

		var gift = $('[data-qb-gift]', personal);
		if (gift) {
			var fields = $('[data-qb-gift-fields]', gift);
			var giftSync = function () {
				var on = $('input[name="qb_gift_mode"]:checked', gift);
				var them = !!(on && on.value === 'them');
				if (fields) { fields.hidden = !them; }
				$$('input[type="email"], input[type="date"]', fields || gift).forEach(function (el) { el.required = them; });
			};
			gift.addEventListener('change', giftSync);
			giftSync();
		}
	}

	/* Compare tray ----------------------------------------------------------------- */
	var KEY = 'quillbyte_compare';
	var tray = $('[data-compare-tray]');
	function getIds() { var v = store(KEY); return Array.isArray(v) ? v.map(String) : []; }
	function setIds(ids) { store(KEY, ids); renderTray(); }
	function renderTray() {
		var ids = getIds();
		$$('[data-compare-id]').forEach(function (cb) { cb.checked = ids.indexOf(cb.value) !== -1; });
		if (!tray) { return; }
		tray.hidden = ids.length === 0;
		body.classList.toggle('has-compare-tray', ids.length > 0);
		var c = $('[data-compare-count]', tray); if (c) { c.textContent = ids.length; }
		var go = $('[data-compare-go]', tray);
		if (go && data.compareUrl) {
			var u = new URL(data.compareUrl, window.location.href);
			u.searchParams.set('ids', ids.join(','));
			go.href = u.toString();
			go.classList.toggle('is-disabled', ids.length < 2);
			go.setAttribute('aria-disabled', ids.length < 2 ? 'true' : 'false');
		}
	}
	document.addEventListener('change', function (e) {
		var cb = e.target.closest ? e.target.closest('[data-compare-id]') : null;
		if (!cb) { return; }
		var ids = getIds();
		var i = ids.indexOf(cb.value);
		if (cb.checked && i === -1) {
			if (ids.length >= 4) { cb.checked = false; window.alert(i18n.maxCompare || 'You can compare up to 4 bundles at a time.'); return; }
			ids.push(cb.value);
		} else if (!cb.checked && i !== -1) {
			ids.splice(i, 1);
		}
		setIds(ids);
	});
	if (tray) {
		var clearBtn = $('[data-compare-clear]', tray);
		if (clearBtn) { clearBtn.addEventListener('click', function () { setIds([]); }); }
		var goBtn = $('[data-compare-go]', tray);
		if (goBtn) { goBtn.addEventListener('click', function (e) { if (goBtn.classList.contains('is-disabled')) { e.preventDefault(); } }); }
	}
	renderTray();

	/* Sticky add-to-cart (product pages, small screens) ------------------------------ */
	var sticky = $('[data-sticky-atc]');
	var mainBtn = $('form.cart .single_add_to_cart_button');
	if (sticky && mainBtn && 'IntersectionObserver' in window) {
		var io = new IntersectionObserver(function (entries) {
			var visible = entries[0].isIntersecting;
			var past = entries[0].boundingClientRect.top < 0;
			sticky.hidden = visible || !past;
			body.classList.toggle('has-sticky-atc', !sticky.hidden);
		});
		io.observe(mainBtn);
		var stickyGo = $('[data-sticky-atc-go]', sticky);
		if (stickyGo) {
			stickyGo.addEventListener('click', function () {
				var form = mainBtn.closest('form');
				if (!form) { return; }
				var first = $('[data-qb-personalise] input:not([type="hidden"]), [data-qb-personalise] select, [data-qb-personalise] textarea', form);
				form.scrollIntoView({ behavior: 'smooth', block: 'start' });
				if (first) { setTimeout(function () { first.focus({ preventScroll: true }); }, 350); }
				else if (!form.classList.contains('variations_form')) { mainBtn.click(); }
			});
		}
	}

	/* Design Studio booking: open days and taken slots ------------------------------- */
	var booking = $('[data-booking-form]');
	if (booking) {
		var dateInput = $('input[name="qb_date"]', booking);
		var typeSelect = $('select[name="qb_type"]', booking);
		var slotSelect = $('select[name="qb_slot"]', booking);
		var note = $('[data-booking-note]', booking);
		var workdays = (booking.getAttribute('data-workdays') || '1,2,3,4,5,6').split(',').map(Number);
		var closedMsg = booking.getAttribute('data-closed-msg') || '';

		var refresh = function () {
			if (!dateInput || !dateInput.value || !slotSelect) { return; }
			var d = new Date(dateInput.value + 'T12:00:00');
			if (workdays.indexOf(d.getDay()) === -1) {
				if (note) { note.hidden = false; note.textContent = closedMsg; }
				dateInput.setCustomValidity(closedMsg || 'Closed');
				return;
			}
			dateInput.setCustomValidity('');
			if (note) { note.hidden = true; }
			var params = new URLSearchParams({ action: 'quillbyte_slots', date: dateInput.value, type: typeSelect ? typeSelect.value : '' });
			fetch((data.ajaxUrl || '/wp-admin/admin-ajax.php') + '?' + params.toString(), { credentials: 'same-origin' })
				.then(function (r) { return r.json(); })
				.then(function (res) {
					var taken = (res && res.success && res.data && res.data.taken) || [];
					$$('option', slotSelect).forEach(function (opt) {
						if (!opt.value) { return; }
						var label = opt.getAttribute('data-label') || opt.textContent;
						opt.setAttribute('data-label', label);
						var full = taken.indexOf(opt.value) !== -1;
						opt.disabled = full;
						opt.textContent = full ? label + ' (' + (i18n.taken || 'booked') + ')' : label;
						if (full && opt.selected) { slotSelect.value = ''; }
					});
				})
				.catch(function () { /* keep every slot selectable; the server checks again */ });
		};
		if (dateInput) { dateInput.addEventListener('change', refresh); }
		if (typeSelect) { typeSelect.addEventListener('change', refresh); }
		refresh();
	}
})();
