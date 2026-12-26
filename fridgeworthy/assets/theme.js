/* Pick a project off the door and stick it somewhere else. */
(function () {
	var door = document.querySelector('[data-door]');
	if (!door || !matchMedia('(min-width:861px) and (pointer:fine)').matches) { return; }
	door.classList.add('can-drag'); var top = 2;
	door.querySelectorAll('[data-pin]').forEach(function (p) {
		var x = 0, y = 0, s = null, moved = false;
		p.addEventListener('pointerdown', function (e) { if (e.button) { return; } s = [e.clientX - x, e.clientY - y]; moved = false; });
		window.addEventListener('pointermove', function (e) {
			if (!s) { return; } var nx = e.clientX - s[0], ny = e.clientY - s[1];
			if (!moved && Math.abs(nx - x) + Math.abs(ny - y) < 6) { return; }
			moved = true; p.style.animation = 'none'; p.classList.add('is-up'); var r = Math.max(-9, Math.min(9, (nx - x) * 1.2)); x = nx; y = ny; p.style.transform = 'translate(' + x + 'px,' + y + 'px) rotate(calc(var(--a) + ' + r + 'deg)) scale(1.05)';
		});
		window.addEventListener('pointerup', function () {
			if (!s) { return; } s = null; if (!moved) { return; }
			var d = door.getBoundingClientRect(), b = p.getBoundingClientRect(); x += Math.max(0, d.left + 8 - b.left) - Math.max(0, b.right - d.right + 8); y += Math.max(0, d.top + 24 - b.top) - Math.max(0, b.bottom - d.bottom + 8);
			p.classList.remove('is-up'); p.style.zIndex = top++; p.style.transition = 'transform .28s cubic-bezier(.3,1.6,.5,1)'; p.style.transform = 'translate(' + x + 'px,' + y + 'px) rotate(var(--a))'; setTimeout(function () { p.style.transition = ''; }, 300);
		});
		p.addEventListener('click', function (e) { if (moved) { e.preventDefault(); moved = false; } }, true);
		p.addEventListener('dragstart', function (e) { e.preventDefault(); });
	});
})();
