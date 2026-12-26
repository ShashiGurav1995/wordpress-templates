document.addEventListener('DOMContentLoaded', function () {
	const button = document.querySelector('.header .toggle');
	const menu = document.querySelector('.header .mobile');
	if (!button || !menu) return;

	menu.id = menu.id || 'orrisi-mobile-menu';
	button.setAttribute('aria-controls', menu.id);
	function setOpen(open) {
		menu.classList.toggle('open', open);
		button.setAttribute('aria-expanded', String(open));
		button.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
	}

	setOpen(false);
	button.addEventListener('click', () => setOpen(!menu.classList.contains('open')));
	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && menu.classList.contains('open')) {
			setOpen(false);
			button.focus();
		}
	});
	menu.addEventListener('click', function (event) {
		if (event.target.closest('a')) setOpen(false);
	});
});
