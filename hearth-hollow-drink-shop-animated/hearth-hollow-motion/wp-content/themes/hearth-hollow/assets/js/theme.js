document.addEventListener('DOMContentLoaded', function () {
	var b = document.querySelector('.menu-toggle'), n = document.querySelector('.mobile-nav');
	var st = document.querySelector('.search-toggle'), sp = document.getElementById('header-search');

	function setMenu(open) { if (!b || !n) return; n.classList.toggle('is-open', open); b.setAttribute('aria-expanded', open ? 'true' : 'false'); }
	function setSearch(open) {
		if (!st || !sp) return;
		sp.hidden = !open;
		st.setAttribute('aria-expanded', open ? 'true' : 'false');
		if (open) { var i = sp.querySelector('input[type=search]'); if (i) i.focus(); }
	}

	if (b && n) b.addEventListener('click', function () { setMenu(!n.classList.contains('is-open')); setSearch(false); });
	if (st && sp) st.addEventListener('click', function () { setSearch(sp.hidden); setMenu(false); });

	document.addEventListener('keydown', function (e) {
		if (e.key !== 'Escape') return;
		if (sp && !sp.hidden) { setSearch(false); st.focus(); }
		if (n && n.classList.contains('is-open')) { setMenu(false); b.focus(); }
	});
	document.querySelectorAll('a[href^="#"]').forEach(function (a) { a.addEventListener('click', function () { setMenu(false); }); });
});
