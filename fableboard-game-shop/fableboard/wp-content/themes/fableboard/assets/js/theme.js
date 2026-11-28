/* Fableboard theme: mobile menu, search panel, add-to-cart feedback. */
document.addEventListener('DOMContentLoaded', function () {
	var menuBtn = document.querySelector('.menu'), mobile = document.querySelector('.mobile-nav');
	var searchBtn = document.querySelector('.search-toggle'), panel = document.getElementById('site-search');

	function setMenu(open) {
		if (!menuBtn || !mobile) { return; }
		mobile.classList.toggle('open', open);
		menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
	}
	function setSearch(open) {
		if (!searchBtn || !panel) { return; }
		panel.hidden = !open;
		searchBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
		if (open) { var input = panel.querySelector('input[type=search]'); if (input) { input.focus(); } }
	}

	if (menuBtn && mobile) {
		menuBtn.addEventListener('click', function () { setMenu(!mobile.classList.contains('open')); });
	}
	if (searchBtn && panel) {
		searchBtn.addEventListener('click', function () { setSearch(panel.hidden); });
	}
	document.addEventListener('keydown', function (e) {
		if (e.key !== 'Escape') { return; }
		if (panel && !panel.hidden) { setSearch(false); searchBtn.focus(); }
		if (mobile && mobile.classList.contains('open')) { setMenu(false); menuBtn.focus(); }
	});

	// WooCommerce fires `added_to_cart` through jQuery; show a tick on our round "+" buttons.
	if (window.jQuery) {
		window.jQuery(document.body).on('added_to_cart', function (e, fragments, hash, $btn) {
			if ($btn && $btn.hasClass('add')) { $btn.text('✓').attr('aria-label', 'Added to cart'); }
		});
	}
});
