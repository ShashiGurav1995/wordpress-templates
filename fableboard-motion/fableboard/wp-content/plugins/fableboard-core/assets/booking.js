/* Game Table form: ask the server which slots are free for the chosen date. */
(function () {
	var form = document.querySelector('.fb-booking-form');
	if (!form || !window.fableboardBooking || !window.fetch) return;

	var date = form.querySelector('[name="fb_booking_date"]');
	var time = form.querySelector('[name="fb_time_slot"]');
	var hint = document.getElementById('fb-date-hint');
	var defaultHint = hint ? hint.textContent : '';

	function setOptions(slots, keep) {
		time.innerHTML = '';
		var first = document.createElement('option');
		first.value = '';
		first.textContent = slots.length ? 'Choose a time' : 'No times available';
		time.appendChild(first);
		slots.forEach(function (s) {
			var o = document.createElement('option');
			o.value = s.time;
			o.textContent = s.label + (s.available ? '' : ' (booked)');
			o.disabled = !s.available;
			if (s.available && s.time === keep) o.selected = true;
			time.appendChild(o);
		});
	}

	function refresh() {
		if (!date.value) return;
		var keep = time.value;
		time.disabled = true;
		if (hint) hint.textContent = 'Checking the table…';
		fetch(fableboardBooking.slotsUrl + '?date=' + encodeURIComponent(date.value), { credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (data) {
				setOptions(data.slots || [], keep);
				if (hint) {
					hint.textContent = data.message || defaultHint;
					hint.classList.toggle('fb-hint--warn', !!data.message);
				}
			})
			.catch(function () { if (hint) hint.textContent = defaultHint; })
			.then(function () { time.disabled = false; });
	}

	date.addEventListener('change', refresh);
	if (date.value) refresh();
})();
