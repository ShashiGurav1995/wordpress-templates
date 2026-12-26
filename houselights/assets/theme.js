/* The spotlight follows the pointer, the keyboard, or a swipe along the cast. */
(function () {
	var h = document.querySelector('[data-house]'), c = h && h.querySelector('[data-cast]');
	if (!c) { return; }
	var li = [].slice.call(c.children), phone = matchMedia('(max-width:860px)');
	function aim(x) { var r = h.getBoundingClientRect(), p = (x - r.left) / r.width; h.style.setProperty('--bx', p * 100 + '%'); h.style.setProperty('--bt', Math.atan2((0.5 - p) * r.width, r.height + 60) * 57.3 + 'deg'); }
	function light(i, x) { li.forEach(function (l, k) { l.classList.toggle('is-lit', k === i); }); var b = li[i].getBoundingClientRect(); aim(x === undefined ? b.left + b.width / 2 : x); }
	function near(x) { var best = 0, d = 1e9; li.forEach(function (l, k) { var b = l.getBoundingClientRect(), e = Math.abs(b.left + b.width / 2 - x); if (e < d) { d = e; best = k; } }); return best; }
	c.addEventListener('focusin', function (e) { light(li.indexOf(e.target.closest('li'))); });
	h.addEventListener('pointermove', function (e) { if (e.pointerType === 'mouse' && !phone.matches) { light(near(e.clientX), e.clientX); } });
	c.addEventListener('scroll', function () { if (phone.matches) { light(near(innerWidth / 2), innerWidth / 2); } }, { passive: true });
	light(phone.matches ? 0 : Math.floor(li.length / 2)); addEventListener('resize', function () { light(near(innerWidth / 2)); });
})();
