/* Menu, and a helper that marks [data-in] elements once they scroll into view. */
(function () {
	var d = document, b = d.querySelector('.nav-toggle'), n = d.getElementById('site-nav');
	if (b && n) {
		var set = function (on) { n.classList.toggle('is-open', on); b.setAttribute('aria-expanded', on); };
		b.addEventListener('click', function () { set(!n.classList.contains('is-open')); });
		d.addEventListener('keydown', function (e) { if (e.key === 'Escape' && n.classList.contains('is-open')) { set(false); b.focus(); } });
	}
	window.pblCalm = matchMedia('(prefers-reduced-motion:reduce)').matches;
	var els = d.querySelectorAll('[data-in]');
	if (!('IntersectionObserver' in window) || window.pblCalm) { els.forEach(function (e) { e.classList.add('in'); }); return; }
	var io = new IntersectionObserver(function (list) { list.forEach(function (x) { if (x.isIntersecting) { x.target.classList.add('in'); io.unobserve(x.target); } }); }, { threshold: 0.25, rootMargin: '0px 0px -5% 0px' });
	els.forEach(function (e) { io.observe(e); });
})();
