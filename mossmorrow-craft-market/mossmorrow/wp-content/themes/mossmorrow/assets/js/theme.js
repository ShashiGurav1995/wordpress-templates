/* Mossmorrow theme: mobile menu and search panel. */
document.addEventListener('DOMContentLoaded', function () {
	var toggle = document.querySelector('.toggle');
	var mobile = document.getElementById('mobile-nav');
	var searchBtn = document.querySelector('.search-toggle');
	var panel = document.getElementById('site-search');

	if (toggle && mobile) {
		toggle.addEventListener('click', function () {
			var open = mobile.classList.toggle('open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
			toggle.textContent = open ? '✕' : '☰';
		});
	}

	function setSearch(open) {
		if (!panel || !searchBtn) return;
		panel.hidden = !open;
		searchBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
		if (open) {
			var input = panel.querySelector('input[type=search]');
			if (input) input.focus();
		}
	}

	if (searchBtn && panel) {
		searchBtn.addEventListener('click', function () {
			setSearch(panel.hidden);
		});
	}

	document.addEventListener('keydown', function (e) {
		if (e.key !== 'Escape') return;
		if (panel && !panel.hidden) {
			setSearch(false);
			searchBtn.focus();
		}
		if (mobile && mobile.classList.contains('open')) {
			toggle.click();
			toggle.focus();
		}
	});
});
