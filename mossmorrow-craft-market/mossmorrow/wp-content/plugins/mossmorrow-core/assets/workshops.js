/* Workshop booking form: pick a session from a card, cap seats to what's left, show the total. */
(function () {
	var form = document.getElementById('book');
	if (!form) return;
	var session = form.querySelector('#mm-session');
	var seats = form.querySelector('#mm-seats');
	var total = form.querySelector('#mm-total');

	function money(n) {
		return '$' + (Math.round(n * 100) / 100).toFixed(n % 1 ? 2 : 0);
	}

	function update() {
		var opt = session.options[session.selectedIndex];
		var left = opt && opt.dataset.left ? parseInt(opt.dataset.left, 10) : 4;
		Array.prototype.forEach.call(seats.options, function (o) {
			o.disabled = parseInt(o.value, 10) > left;
		});
		if (parseInt(seats.value, 10) > left) seats.value = String(left);
		var price = opt && opt.dataset.price ? parseFloat(opt.dataset.price) : 0;
		total.textContent = price ? money(price * parseInt(seats.value, 10)) : '—';
	}

	session.addEventListener('change', update);
	seats.addEventListener('change', update);
	update();

	document.querySelectorAll('[data-mm-session]').forEach(function (btn) {
		btn.addEventListener('click', function (e) {
			e.preventDefault();
			session.value = btn.getAttribute('data-mm-session');
			update();
			form.scrollIntoView({ behavior: 'smooth', block: 'start' });
			setTimeout(function () { document.getElementById('mm-name').focus({ preventScroll: true }); }, 400);
		});
	});
})();
