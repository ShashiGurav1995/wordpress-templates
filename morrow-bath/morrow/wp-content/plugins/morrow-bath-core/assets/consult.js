/* Live slot availability for the refill consultation form. */
(function () {
	var form = document.querySelector('.mb-consult-form');
	if (!form || !window.morrowConsult) {
		return;
	}
	var dateInput = form.querySelector('#mb_consult_date');
	var slotSelect = form.querySelector('#mb_time_slot');
	var hint = form.querySelector('#mb-date-hint');
	var defaultHint = hint ? hint.textContent : '';

	function setHint(text, isError) {
		if (!hint) {
			return;
		}
		hint.textContent = text || defaultHint;
		hint.style.color = isError ? '#b34a26' : '';
	}

	function refresh() {
		var date = dateInput.value;
		if (!date) {
			return;
		}
		var wanted = slotSelect.value;
		slotSelect.disabled = true;
		setHint('Checking times…');
		fetch(window.morrowConsult.slotsUrl + (window.morrowConsult.slotsUrl.indexOf('?') > -1 ? '&' : '?') + 'date=' + encodeURIComponent(date), { credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (data) {
				slotSelect.innerHTML = '';
				var first = document.createElement('option');
				first.value = '';
				first.textContent = data.slots && data.slots.length ? 'Choose a time' : 'No times this day';
				slotSelect.appendChild(first);
				var free = 0;
				(data.slots || []).forEach(function (s) {
					var o = document.createElement('option');
					o.value = s.time;
					o.textContent = s.label + (s.available ? '' : ' (booked)');
					o.disabled = !s.available;
					if (s.available) {
						free++;
						if (s.time === wanted) {
							o.selected = true;
						}
					}
					slotSelect.appendChild(o);
				});
				slotSelect.disabled = false;
				if (data.message) {
					setHint(data.message, true);
				} else {
					setHint(free + (free === 1 ? ' time' : ' times') + ' available.', false);
				}
			})
			.catch(function () {
				slotSelect.disabled = false;
				setHint('Could not check availability; you can still send your request.', true);
			});
	}

	dateInput.addEventListener('change', refresh);
	if (dateInput.value) {
		refresh();
	}

	// Session cards on the page ("Choose a time") pre-select the session.
	document.querySelectorAll('[data-mb-session]').forEach(function (link) {
		link.addEventListener('click', function () {
			var radio = form.querySelector('input[name="mb_session_type"][value="' + link.getAttribute('data-mb-session') + '"]');
			if (radio) {
				radio.checked = true;
			}
		});
	});
})();
