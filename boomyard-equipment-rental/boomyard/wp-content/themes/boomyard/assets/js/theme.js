/* Boomyard theme: menu, filter drawer, gallery, sort and the compare tray. */
(function () {
	'use strict';
	var T = window.BoomyardTheme || { i18n: {} };

	/* Mobile menu. */
	var toggle = document.querySelector('.by-menu-toggle');
	var nav = document.getElementById('by-primary');
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var open = toggle.getAttribute('aria-expanded') === 'true';
			toggle.setAttribute('aria-expanded', open ? 'false' : 'true');
			nav.classList.toggle('is-open', !open);
		});
	}

	/* Filter drawer on small screens. */
	var side = document.querySelector('[data-by-filters]');
	var openBtn = document.querySelector('[data-by-filters-open]');
	if (side && openBtn) {
		var closeBtn = side.querySelector('[data-by-filters-close]');
		var setOpen = function (on) {
			side.classList.toggle('is-open', on);
			document.body.classList.toggle('by-noscroll', on);
			openBtn.setAttribute('aria-expanded', on ? 'true' : 'false');
			if (on) {
				var first = side.querySelector('input, select');
				if (first) { first.focus(); }
			} else {
				openBtn.focus();
			}
		};
		openBtn.setAttribute('aria-expanded', 'false');
		openBtn.addEventListener('click', function () { setOpen(true); });
		if (closeBtn) { closeBtn.addEventListener('click', function () { setOpen(false); }); }
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && side.classList.contains('is-open')) { setOpen(false); }
		});
	}

	/* Auto-submit selects. */
	document.querySelectorAll('[data-by-autosubmit]').forEach(function (el) {
		el.addEventListener('change', function () { el.form.submit(); });
	});

	/* Gallery thumbnails. */
	document.querySelectorAll('[data-by-gallery]').forEach(function (g) {
		var main = g.querySelector('[data-by-gallery-main]');
		var buttons = g.querySelectorAll('[data-by-gallery-src]');
		buttons.forEach(function (b) {
			b.addEventListener('click', function () {
				if (!main) { return; }
				main.removeAttribute('srcset');
				main.src = b.getAttribute('data-by-gallery-src');
				buttons.forEach(function (o) { o.setAttribute('aria-pressed', o === b ? 'true' : 'false'); });
			});
		});
	});

	/* Compare tray: up to four listings, kept in localStorage. */
	var KEY = 'byCompare';
	var bar = document.querySelector('[data-by-comparebar]');
	function read() {
		try { return JSON.parse(localStorage.getItem(KEY) || '[]'); } catch (e) { return []; }
	}
	function write(list) {
		try { localStorage.setItem(KEY, JSON.stringify(list)); } catch (e) { /* private mode */ }
	}
	function render() {
		var list = read();
		document.querySelectorAll('[data-by-compare]').forEach(function (box) {
			box.checked = list.some(function (i) { return String(i.id) === box.getAttribute('data-by-compare'); });
		});
		if (!bar) { return; }
		bar.hidden = list.length === 0;
		var ul = bar.querySelector('[data-by-compare-items]');
		ul.innerHTML = '';
		list.forEach(function (i) {
			var li = document.createElement('li');
			li.textContent = i.title;
			ul.appendChild(li);
		});
		var go = bar.querySelector('[data-by-compare-go]');
		var url = T.compareUrl + (T.compareUrl.indexOf('?') > -1 ? '&' : '?') + 'ids=' + list.map(function (i) { return i.id; }).join(',');
		go.href = url;
		go.textContent = list.length > 1 ? (T.i18n.compareN || 'Compare %d').replace('%d', list.length) : (T.i18n.compare || 'Compare');
		go.classList.toggle('is-disabled', list.length < 2);
		go.setAttribute('aria-disabled', list.length < 2 ? 'true' : 'false');
	}
	document.addEventListener('change', function (e) {
		var box = e.target.closest('[data-by-compare]');
		if (!box) { return; }
		var id = box.getAttribute('data-by-compare');
		var list = read().filter(function (i) { return String(i.id) !== id; });
		if (box.checked) {
			if (list.length >= 4) {
				box.checked = false;
				alert(T.i18n.max || 'You can compare up to 4 instruments.');
				return;
			}
			list.push({ id: id, title: box.getAttribute('data-title') || id });
		}
		write(list);
		render();
	});
	if (bar) {
		bar.querySelector('[data-by-compare-clear]').addEventListener('click', function () { write([]); render(); });
		bar.querySelector('[data-by-compare-go]').addEventListener('click', function (e) {
			if (read().length < 2) { e.preventDefault(); }
		});
	}
	render();
})();
