document.addEventListener('DOMContentLoaded', function () {
	var menuButton = document.querySelector('.js-menu');
	var mobileNavigation = document.querySelector('.js-mobile');
	var searchButton = document.querySelector('.js-search');
	var searchBar = document.querySelector('.js-search-bar');

	if (menuButton && mobileNavigation) {
		menuButton.addEventListener('click', function () {
			var isOpen = mobileNavigation.classList.toggle('is-open');
			menuButton.setAttribute('aria-expanded', String(isOpen));
			menuButton.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
		});
	}

	if (searchButton && searchBar) {
		searchButton.addEventListener('click', function () {
			var isOpen = searchBar.hidden;
			searchBar.hidden = !isOpen;
			searchButton.setAttribute('aria-expanded', String(isOpen));

			if (isOpen) {
				searchBar.querySelector('input[type="search"]').focus();
			}
		});
	}

	document.addEventListener('keydown', function (event) {
		if (event.key !== 'Escape') {
			return;
		}

		if (searchBar && !searchBar.hidden) {
			searchBar.hidden = true;
			searchButton.setAttribute('aria-expanded', 'false');
			searchButton.focus();
		}

		if (menuButton && mobileNavigation && mobileNavigation.classList.contains('is-open')) {
			mobileNavigation.classList.remove('is-open');
			menuButton.setAttribute('aria-expanded', 'false');
			menuButton.setAttribute('aria-label', 'Open menu');
			menuButton.focus();
		}
	});
});
