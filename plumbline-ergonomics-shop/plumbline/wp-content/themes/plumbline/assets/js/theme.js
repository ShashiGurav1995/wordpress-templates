/**
 * Plumbline theme scripts. No dependencies.
 */
(function () {
	'use strict';

	var data = window.PlumblineData || {};
	var i18n = data.i18n || {};
	var $ = function (sel, ctx) { return (ctx || document).querySelector(sel); };
	var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };

	function store(key, value) {
		try {
			if (value === undefined) {
				return JSON.parse(window.localStorage.getItem(key) || 'null');
			}
			window.localStorage.setItem(key, JSON.stringify(value));
		} catch (e) { /* storage unavailable */ }
		return null;
	}

	/* ------------------------------------------------------------------
	 * Mobile drawer
	 * ---------------------------------------------------------------- */
	var drawer = $('#mobile-drawer');
	var drawerOpener = $('[data-drawer-open]');
	function openDrawer() {
		if (!drawer) { return; }
		drawer.hidden = false;
		document.body.classList.add('is-locked');
		drawerOpener && drawerOpener.setAttribute('aria-expanded', 'true');
		var first = $('.drawer-panel a, .drawer-panel button', drawer);
		first && first.focus();
	}
	function closeDrawer() {
		if (!drawer || drawer.hidden) { return; }
		drawer.hidden = true;
		document.body.classList.remove('is-locked');
		if (drawerOpener) {
			drawerOpener.setAttribute('aria-expanded', 'false');
			drawerOpener.focus();
		}
	}
	drawerOpener && drawerOpener.addEventListener('click', openDrawer);
	$$('[data-drawer-close]').forEach(function (el) { el.addEventListener('click', closeDrawer); });

	/* ------------------------------------------------------------------
	 * Header search
	 * ---------------------------------------------------------------- */
	var searchToggle = $('[data-search-toggle]');
	var searchPanel = $('#search-panel');
	if (searchToggle && searchPanel) {
		searchToggle.addEventListener('click', function () {
			var open = searchPanel.hidden;
			searchPanel.hidden = !open;
			searchToggle.setAttribute('aria-expanded', String(open));
			if (open) { var input = $('input[type="search"]', searchPanel); input && input.focus(); }
		});
	}

	/* ------------------------------------------------------------------
	 * Shop filters drawer (mobile) + clean query strings
	 * ---------------------------------------------------------------- */
	var filters = $('#shop-filters');
	var scrim = $('.filters-scrim');
	var filterOpeners = $$('[data-filters-open]');
	function setFilters(open) {
		if (!filters) { return; }
		filters.classList.toggle('is-open', open);
		if (scrim) { scrim.hidden = !open; }
		document.body.classList.toggle('is-locked', open);
		filterOpeners.forEach(function (b) { b.setAttribute('aria-expanded', String(open)); });
		if (open) { var f = $('input, select', filters); f && f.focus(); }
	}
	filterOpeners.forEach(function (b) { b.addEventListener('click', function () { setFilters(true); }); });
	$$('[data-filters-close]').forEach(function (b) { b.addEventListener('click', function () { setFilters(false); }); });

	$$('.filter-form').forEach(function (form) {
		form.addEventListener('submit', function () {
			$$('input, select', form).forEach(function (el) {
				if ((el.type === 'search' || el.type === 'number' || el.type === 'radio' || el.tagName === 'SELECT') && el.value === '' ) {
					el.disabled = true;
				}
			});
		});
	});

	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') {
			closeDrawer();
			setFilters(false);
			if (searchPanel && !searchPanel.hidden) {
				searchPanel.hidden = true;
				searchToggle && searchToggle.setAttribute('aria-expanded', 'false');
			}
		}
	});

	/* ------------------------------------------------------------------
	 * Fit quiz
	 * ---------------------------------------------------------------- */
	var quiz = $('[data-quiz]');
	if (quiz) {
		var targets = data.quiz || { categories: {}, focus: {} };
		var order = ['focus', 'setup', 'height'];
		var answers = {};
		var steps = {};
		$$('[data-step]', quiz).forEach(function (s) { steps[s.getAttribute('data-step')] = s; });
		var bars = $$('.quiz-progress span', quiz);
		var restart = $('[data-quiz-restart]', quiz);

		var reasons = {
			'neck-shoulders': [['monitor-arms', 'Bring screens up to eye level'], ['accessories', 'Raise your laptop'], ['chairs', 'Headrest-ready seating']],
			'lower-back': [['chairs', 'Adjustable lumbar support'], ['accessories', 'Lumbar cushion for any chair'], ['standing-desks', 'Change posture through the day']],
			'wrists-hands': [['keyboards-mice', 'Split keyboard & vertical mouse'], ['standing-desks', 'Desk at true elbow height']],
			'legs-circulation': [['standing-desks', 'Alternate sitting and standing'], ['footrests-mats', 'Rocking footrest or standing mat']],
			'eyes-focus': [['lighting', 'Glare-free task light'], ['monitor-arms', 'Set screen distance precisely']]
		};
		var setupExtras = {
			laptop: [['accessories', 'Laptop stand + separate keyboard'], ['keyboards-mice', 'Keep wrists neutral']],
			single: [['monitor-arms', 'Free the desk, fix the height']],
			dual: [['monitor-arms', 'Dual arm keeps both screens aligned']],
			kitchen: [['chairs', 'A real chair beats a dining chair'], ['footrests-mats', 'Footrest if the table is too high']]
		};
		var heightExtras = {
			short: [['footrests-mats', 'Footrest keeps knees at 90°']],
			mid: [],
			tall: [['standing-desks', 'Desk that rises past 120 cm']]
		};
		var headlines = {
			'neck-shoulders': 'Start with your screen height.',
			'lower-back': 'Start with what is behind you.',
			'wrists-hands': 'Start with what is under your hands.',
			'legs-circulation': 'Start by moving more.',
			'eyes-focus': 'Start with light and distance.'
		};

		function show(name) {
			Object.keys(steps).forEach(function (k) { steps[k].hidden = k !== name; });
			var idx = order.indexOf(name);
			bars.forEach(function (b, i) { b.classList.toggle('is-done', name === 'result' || i <= idx); });
			if (restart) { restart.hidden = name === 'focus'; }
		}

		function buildResult() {
			var picks = [];
			var seen = {};
			[].concat(reasons[answers.focus] || [], setupExtras[answers.setup] || [], heightExtras[answers.height] || []).forEach(function (r) {
				if (!seen[r[0]] && targets.categories[r[0]] && picks.length < 3) {
					seen[r[0]] = true;
					picks.push(r);
				}
			});
			var list = $('[data-quiz-recs]', quiz);
			list.innerHTML = '';
			picks.forEach(function (p) {
				var cat = targets.categories[p[0]];
				var li = document.createElement('li');
				var a = document.createElement('a');
				a.href = cat.url;
				var span = document.createElement('span');
				span.textContent = cat.label;
				var small = document.createElement('small');
				small.textContent = p[1];
				span.appendChild(small);
				a.appendChild(span);
				a.insertAdjacentHTML('beforeend', '<span aria-hidden="true">→</span>');
				li.appendChild(a);
				list.appendChild(li);
			});
			if (targets.focus[answers.focus]) {
				var li2 = document.createElement('li');
				var a2 = document.createElement('a');
				a2.href = targets.focus[answers.focus].url;
				a2.innerHTML = '<span></span><span aria-hidden="true">→</span>';
				a2.firstChild.textContent = 'Everything for ' + targets.focus[answers.focus].label.toLowerCase();
				li2.appendChild(a2);
				list.appendChild(li2);
			}
			$('[data-quiz-headline]', quiz).textContent = headlines[answers.focus] || 'Here is where to start.';
			store('plumbline_quiz', answers);
		}

		quiz.addEventListener('click', function (e) {
			var opt = e.target.closest('.quiz-option');
			if (!opt) { return; }
			var step = opt.closest('[data-step]').getAttribute('data-step');
			answers[step] = opt.getAttribute('data-value');
			var next = order[order.indexOf(step) + 1];
			if (next) {
				show(next);
				var firstOpt = $('.quiz-option', steps[next]);
				firstOpt && firstOpt.focus();
			} else {
				buildResult();
				show('result');
				var h = $('[data-quiz-headline]', quiz);
				h.setAttribute('tabindex', '-1');
				h.focus();
			}
		});
		restart && restart.addEventListener('click', function () {
			answers = {};
			show('focus');
		});
	}

	/* ------------------------------------------------------------------
	 * Compare (localStorage, up to 4)
	 * ---------------------------------------------------------------- */
	var KEY = 'plumbline_compare';
	var bar = $('#compare-bar');
	function getCompare() { var v = store(KEY); return Array.isArray(v) ? v : []; }
	function renderCompare() {
		var ids = getCompare();
		$$('[data-compare-id]').forEach(function (btn) {
			btn.setAttribute('aria-pressed', String(ids.indexOf(btn.getAttribute('data-compare-id')) > -1));
		});
		if (!bar) { return; }
		bar.hidden = ids.length === 0 || !!document.querySelector('[data-compare-page]');
		var count = $('[data-compare-count]', bar);
		if (count) { count.textContent = ids.length; }
		var go = $('[data-compare-go]', bar);
		if (go && data.compareUrl) {
			var url = new URL(data.compareUrl, window.location.href);
			url.searchParams.set('ids', ids.join(','));
			go.href = url.toString();
		}
	}
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('[data-compare-id]');
		if (btn) {
			e.preventDefault();
			var id = btn.getAttribute('data-compare-id');
			var ids = getCompare();
			var at = ids.indexOf(id);
			if (at > -1) {
				ids.splice(at, 1);
			} else if (ids.length >= 4) {
				window.alert(i18n.maxCompare || 'You can compare up to 4 products.');
				return;
			} else {
				ids.push(id);
			}
			store(KEY, ids);
			renderCompare();
			return;
		}
		if (e.target.closest('[data-compare-clear]')) {
			store(KEY, []);
			renderCompare();
		}
	});
	renderCompare();

	/* ------------------------------------------------------------------
	 * Fit checker (single product)
	 * ---------------------------------------------------------------- */
	$$('.fit-panel').forEach(function (panel) {
		var min = parseFloat(panel.getAttribute('data-fit-min'));
		var max = parseFloat(panel.getAttribute('data-fit-max'));
		var sMin = parseFloat(panel.getAttribute('data-scale-min'));
		var sMax = parseFloat(panel.getAttribute('data-scale-max'));
		var input = $('#fit-height', panel);
		var unit = $('#fit-unit', panel);
		var marker = $('.fit-scale__you', panel);
		var result = $('.fit-result', panel);
		var saved = store('plumbline_height');

		function check() {
			var v = parseFloat(input.value);
			result.className = 'fit-result';
			if (!v) { result.textContent = i18n.enterHeight || ''; marker.hidden = true; return; }
			var cm = unit.value === 'in' ? v * 2.54 : v;
			store('plumbline_height', { value: input.value, unit: unit.value });
			marker.hidden = false;
			marker.style.left = Math.max(0, Math.min(100, (cm - sMin) / (sMax - sMin) * 100)) + '%';
			if (cm >= min + 3 && cm <= max - 3) {
				result.textContent = i18n.fitGood; result.classList.add('is-good');
			} else if (cm >= min && cm <= max) {
				result.textContent = i18n.fitEdge; result.classList.add('is-good');
			} else {
				result.textContent = i18n.fitOut; result.classList.add('is-warn');
			}
		}
		if (saved && saved.value) { input.value = saved.value; unit.value = saved.unit || 'cm'; check(); }
		$('[data-fit-check]', panel).addEventListener('click', check);
		input.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); check(); } });
		unit.addEventListener('change', check);
	});

	/* ------------------------------------------------------------------
	 * Quantity steppers
	 * ---------------------------------------------------------------- */
	function enhanceQty(ctx) {
		$$('.quantity', ctx).forEach(function (q) {
			var input = $('input.qty', q);
			if (!input || input.type === 'hidden' || q.getAttribute('data-enhanced')) { return; }
			q.setAttribute('data-enhanced', '1');
			var minus = document.createElement('button');
			var plus = document.createElement('button');
			minus.type = plus.type = 'button';
			minus.className = plus.className = 'qty-btn';
			minus.textContent = '−'; plus.textContent = '+';
			minus.setAttribute('aria-label', 'Decrease quantity');
			plus.setAttribute('aria-label', 'Increase quantity');
			q.insertBefore(minus, input);
			q.appendChild(plus);
			function step(dir) {
				var val = parseFloat(input.value) || 0;
				var s = parseFloat(input.step) || 1;
				var mn = input.min !== '' ? parseFloat(input.min) : 0;
				var mx = input.max !== '' ? parseFloat(input.max) : Infinity;
				input.value = Math.min(mx, Math.max(mn, val + dir * s));
				input.dispatchEvent(new Event('change', { bubbles: true }));
				var update = $('[name="update_cart"]');
				if (update) { update.disabled = false; update.removeAttribute('aria-disabled'); }
			}
			minus.addEventListener('click', function () { step(-1); });
			plus.addEventListener('click', function () { step(1); });
		});
	}
	enhanceQty(document);
	if (window.jQuery) {
		window.jQuery(document.body).on('updated_cart_totals updated_wc_div', function () { enhanceQty(document); });
	}

	/* ------------------------------------------------------------------
	 * Sticky add to cart (mobile)
	 * ---------------------------------------------------------------- */
	var sticky = $('.sticky-atc');
	var cartForm = $('form.cart');
	if (sticky && cartForm && 'IntersectionObserver' in window) {
		new IntersectionObserver(function (entries) {
			var visible = !entries[0].isIntersecting && entries[0].boundingClientRect.top < 0;
			sticky.classList.toggle('is-visible', visible);
			sticky.setAttribute('aria-hidden', String(!visible));
			var b = $('[data-sticky-atc]', sticky);
			b && (visible ? b.removeAttribute('tabindex') : b.setAttribute('tabindex', '-1'));
		}).observe(cartForm);
		$('[data-sticky-atc]', sticky).addEventListener('click', function () {
			cartForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
			var btn = $('.single_add_to_cart_button', cartForm);
			if (btn && !cartForm.classList.contains('variations_form')) {
				btn.click();
			} else if (btn) {
				var sel = $('select', cartForm);
				sel && sel.focus();
			}
		});
	}

	/* ------------------------------------------------------------------
	 * Booking: disable taken slots & weekends
	 * ---------------------------------------------------------------- */
	$$('[data-booking-form]').forEach(function (form) {
		var dateInput = $('input[name="booking_date"]', form);
		var taken = {};
		try { taken = JSON.parse(form.getAttribute('data-taken') || '{}'); } catch (e) { taken = {}; }
		var workdays = (form.getAttribute('data-workdays') || '1,2,3,4,5').split(',').map(Number);
		var note = $('[data-date-note]', form);

		function refresh() {
			var d = dateInput.value;
			var day = d ? new Date(d + 'T12:00:00').getDay() : null;
			var closed = d && workdays.indexOf(day) === -1;
			if (note) { note.hidden = !closed; }
			$$('input[name="booking_slot"]', form).forEach(function (r) {
				var off = !d || closed || (taken[d] && taken[d].indexOf(r.value) > -1);
				r.disabled = !!off;
				if (off) { r.checked = false; }
			});
		}
		dateInput && dateInput.addEventListener('change', refresh);
		refresh();
	});
})();
