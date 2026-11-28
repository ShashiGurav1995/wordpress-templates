/* Fableboard: mobile menu and header search toggles. */
document.addEventListener('DOMContentLoaded', function () {
	var menuBtn = document.querySelector('.menu');
	var mobile = document.querySelector('.mobile-nav');
	if (menuBtn && mobile) {
		menuBtn.addEventListener('click', function () {
			var open = mobile.classList.toggle('open');
			menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
			menuBtn.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
			menuBtn.textContent = open ? '✕' : '☰';
		});
	}

	var searchBtn = document.querySelector('.search-toggle');
	var bar = document.getElementById('site-search');
	if (searchBtn && bar) {
		searchBtn.addEventListener('click', function (e) {
			e.preventDefault();
			var open = bar.hidden;
			bar.hidden = !open;
			searchBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
			if (open) bar.querySelector('input[type=search]').focus();
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && !bar.hidden) {
				bar.hidden = true;
				searchBtn.setAttribute('aria-expanded', 'false');
				searchBtn.focus();
			}
		});
	}
});
