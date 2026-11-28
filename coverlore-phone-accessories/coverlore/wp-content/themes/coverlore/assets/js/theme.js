/**
 * Coverlore theme scripts: drawer, search, filters, case finder, compare tray,
 * sticky add-to-cart and booking slot availability. No dependencies.
 */
(function () {
	'use strict';

	var data = window.CoverloreData || { i18n: {}, quiz: {} };
	var i18n = data.i18n || {};
	var body = document.body;

	function $(sel, ctx) { return (ctx || document).querySelector(sel); }
	function $$(sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); }

	function store(key, value) {
		try {
			if (value === undefined) { return JSON.parse(window.localStorage.getItem(key) || 'null'); }
			window.localStorage.setItem(key, JSON.stringify(value));
		} catch (e) { /* storage unavailable */ }
		return null;
	}

	/* Focus trap helper for dialogs ------------------------------------------ */
	var lastFocus = null;
	function trap(panel, e) {
		if (e.key !== 'Tab') { return; }
		var f = $$('a[href], button:not([disabled]), input:not([disabled]), select, textarea, [tabindex]:not([tabindex="-1"])', panel)
			.filter(function (el) { return el.offsetParent !== null; });
		if (!f.length) { return; }
		var first = f[0], last = f[f.length - 1];
		if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
		else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
	}

	/* Mobile drawer ------------------------------------------------------------ */
	var drawer = $('#mobile-drawer');
	var drawerBtn = $('[data-drawer-open]');
	function openDrawer() {
		if (!drawer) { return; }
		lastFocus = document.activeElement;
		drawer.hidden = false;
		body.classList.add('is-locked');
		drawerBtn && drawerBtn.setAttribute('aria-expanded', 'true');
		requestAnimationFrame(function () { drawer.classList.add('is-open'); });
		var close = $('.drawer-head [data-drawer-close]', drawer);
		close && close.focus();
	}
	function closeDrawer() {
		if (!drawer || drawer.hidden) { return; }
		drawer.classList.remove('is-open');
		body.classList.remove('is-locked');
		drawerBtn && drawerBtn.setAttribute('aria-expanded', 'false');
		setTimeout(function () { drawer.hidden = true; }, 220);
		lastFocus && lastFocus.focus();
	}
	drawerBtn && drawerBtn.addEventListener('click', openDrawer);
	$$('[data-drawer-close]').forEach(function (b) { b.addEventListener('click', closeDrawer); });
	drawer && drawer.addEventListener('keydown', function (e) { trap($('.drawer-panel', drawer), e); });

	/* Search panel ------------------------------------------------------------- */
	var searchBtn = $('[data-search-toggle]');
	var searchPanel = $('#search-panel');
	if (searchBtn && searchPanel) {
		searchBtn.addEventListener('click', function () {
			var open = searchPanel.hidden;
			searchPanel.hidden = !open;
			searchBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
			if (open) { var input = $('input[type="search"]', searchPanel); input && input.focus(); }
		});
	}

	/* Escape closes overlays --------------------------------------------------- */
	document.addEventListener('keydown', function (e) {
		if (e.key !== 'Escape') { return; }
		closeDrawer();
		closeFilters();
		if (searchPanel && !searchPanel.hidden) { searchPanel.hidden = true; searchBtn && searchBtn.setAttribute('aria-expanded', 'false'); searchBtn && searchBtn.focus(); }
	});

	/* Header shadow on scroll -------------------------------------------------- */
	var header = $('#site-header');
	if (header) {
		var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}

	/* Shop filters: drawer on mobile, auto-apply on desktop -------------------- */
	var filters = $('[data-filters]');
	var filtersBtn = $('[data-filters-open]');
	var mq = window.matchMedia('(min-width: 960px)');
	function openFilters() {
		if (!filters) { return; }
		lastFocus = document.activeElement;
		filters.classList.add('is-open');
		body.classList.add('is-locked');
		filtersBtn && filtersBtn.setAttribute('aria-expanded', 'true');
		var c = $('[data-filters-close]', filters); c && c.focus();
	}
	function closeFilters() {
		if (!filters || !filters.classList.contains('is-open')) { return; }
		filters.classList.remove('is-open');
		body.classList.remove('is-locked');
		filtersBtn && filtersBtn.setAttribute('aria-expanded', 'false');
		lastFocus && lastFocus.focus();
	}
	filtersBtn && filtersBtn.addEventListener('click', openFilters);
	$$('[data-filters-close]').forEach(function (b) { b.addEventListener('click', closeFilters); });
	filters && filters.addEventListener('keydown', function (e) { if (filters.classList.contains('is-open')) { trap(filters, e); } });

	var filterForm = $('[data-filter-form]');
	if (filterForm) {
		// Drop empty params so URLs stay clean (and indexable when unfiltered).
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

	/* Case finder -------------------------------------------------------------- */
	var finder = $('[data-finder]');
	if (finder) {
		finder.addEventListener('submit', function (e) {
			var device = $('input[name="device"]:checked', finder);
			var style = $('input[name="style"]:checked', finder);
			var want = $('input[name="want"]:checked', finder);
			var err = $('[data-finder-error]', finder);
			if (!device || !style || !want) {
				e.preventDefault();
				if (err) { err.textContent = i18n.quizNeed || 'Pick one answer for each question.'; err.hidden = false; }
				return;
			}
			e.preventDefault();
			var quiz = data.quiz || {};
			var base;
			if (want.value === 'extras') { base = quiz.extras; }
			else if (want.value === 'custom') { base = quiz.custom; }
			else { base = quiz.shop; }
			var url = new URL(base || quiz.shop || finder.action, window.location.href);
			if (want.value !== 'extras' && device.value !== 'any') { url.searchParams.set('device', device.value); }
			if (want.value === 'case') { url.searchParams.set('style', style.value); }
			window.location.href = url.toString();
		});
	}

	/* Compare tray ------------------------------------------------------------- */
	var KEY = 'coverlore_compare';
	var tray = $('[data-compare-tray]');
	function getIds() { var v = store(KEY); return Array.isArray(v) ? v.map(String) : []; }
	function setIds(ids) { store(KEY, ids); renderTray(); }
	function renderTray() {
		var ids = getIds();
		$$('[data-compare-id]').forEach(function (cb) { cb.checked = ids.indexOf(cb.value) !== -1; });
		if (!tray) { return; }
		tray.hidden = ids.length === 0;
		body.classList.toggle('has-compare-tray', ids.length > 0);
		var count = $('[data-compare-count]', tray); if (count) { count.textContent = ids.length; }
		var go = $('[data-compare-go]', tray);
		if (go && data.compareUrl) {
			var u = new URL(data.compareUrl, window.location.href);
			u.searchParams.set('ids', ids.join(','));
			go.href = u.toString();
			go.classList.toggle('is-disabled', ids.length < 2);
		}
	}
	document.addEventListener('change', function (e) {
		var cb = e.target.closest ? e.target.closest('[data-compare-id]') : null;
		if (!cb) { return; }
		var ids = getIds();
		var i = ids.indexOf(cb.value);
		if (cb.checked && i === -1) {
			if (ids.length >= 4) { cb.checked = false; window.alert(i18n.maxCompare || 'You can compare up to 4 products.'); return; }
			ids.push(cb.value);
		} else if (!cb.checked && i !== -1) {
			ids.splice(i, 1);
		}
		setIds(ids);
	});
	var clearBtn = $('[data-compare-clear]');
	clearBtn && clearBtn.addEventListener('click', function () { setIds([]); });
	renderTray();

	/* Sticky add-to-cart (product pages, mobile) ------------------------------- */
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
		var go = $('[data-sticky-atc-go]', sticky);
		go && go.addEventListener('click', function () {
			var form = mainBtn.closest('form');
			form && form.scrollIntoView({ behavior: 'smooth', block: 'center' });
			if (form && !form.classList.contains('variations_form')) { mainBtn.click(); }
		});
	}

	/* Booking form: workdays + taken slots ------------------------------------ */
	var booking = $('[data-booking-form]');
	if (booking) {
		var dateInput = $('input[name="cl_date"]', booking);
		var typeSelect = $('select[name="cl_type"]', booking);
		var slotSelect = $('select[name="cl_slot"]', booking);
		var note = $('[data-booking-note]', booking);
		var workdays = (booking.getAttribute('data-workdays') || '1,2,3,4,5,6').split(',').map(Number);

		var refresh = function () {
			if (!dateInput || !dateInput.value || !slotSelect) { return; }
			var d = new Date(dateInput.value + 'T12:00:00');
			var dow = d.getDay();
			if (workdays.indexOf(dow) === -1) {
				if (note) { note.hidden = false; note.textContent = booking.getAttribute('data-closed-msg') || ''; }
				dateInput.setCustomValidity(booking.getAttribute('data-closed-msg') || 'Closed');
				return;
			}
			dateInput.setCustomValidity('');
			if (note) { note.hidden = true; }
			var params = new URLSearchParams({ action: 'coverlore_slots', date: dateInput.value, type: typeSelect ? typeSelect.value : '' });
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
				.catch(function () { /* keep all slots selectable; the server validates */ });
		};
		dateInput && dateInput.addEventListener('change', refresh);
		typeSelect && typeSelect.addEventListener('change', refresh);
	}
})();
