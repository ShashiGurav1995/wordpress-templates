/* The headline question is spoken letter by letter; answer it against the clock. */
(function () {
	var d = document, h = d.querySelector('[data-hot]');
	if (h) {
		var qs = JSON.parse(h.dataset.qs), S = JSON.parse(h.dataset.str), q = h.querySelector('[data-q]'), go = h.querySelector('[data-go]'), more = h.querySelector('[data-another]'), t = h.querySelector('[data-t]'), say = h.querySelector('[data-say]'), i = 0, timer = 0, n = 0;
		var speak = function (text) {
			q.replaceChildren(); var k = 0, a = d.createElement('span'), s = d.createElement('span'); a.className = 'screen-reader-text'; a.textContent = text; s.setAttribute('aria-hidden', 'true');
			text.split(' ').forEach(function (w, j) { if (j) { s.append(' '); } var x = d.createElement('span'); x.className = 'w'; Array.from(w).forEach(function (c) { var b = d.createElement('b'); b.textContent = c; b.style.setProperty('--i', k++); x.append(b); }); s.append(x); });
			q.append(a, s);
		};
		var stop = function () { clearInterval(timer); timer = 0; go.textContent = S.go; t.hidden = true; more.hidden = false; };
		more.addEventListener('click', function () { i = (i + 1) % qs.length; say.textContent = ''; speak(qs[i]); });
		go.addEventListener('click', function () {
			if (timer) { stop(); say.textContent = S.end.replace('%', n); return; }
			n = 0; t.hidden = false; more.hidden = true; t.textContent = '0:00'; go.textContent = S.stop; say.textContent = S.talk;
			timer = setInterval(function () { n++; t.textContent = Math.floor(n / 60) + ':' + ('0' + n % 60).slice(-2); if (n >= 120) { stop(); say.textContent = S.long; } }, 1000);
		});
		speak(qs[0]);
	}
	var st = d.querySelector('[data-star]');
	if (st) {
		var a = st.querySelector('.star__a'), bs = st.querySelectorAll('[data-part]');
		var pick = function (b) { var on = b.getAttribute('aria-pressed') !== 'true'; bs.forEach(function (x) { x.setAttribute('aria-pressed', on && x === b); }); a.classList.toggle('has-on', on); a.querySelectorAll('[data-is]').forEach(function (s) { s.classList.toggle('on', on && s.dataset.is === b.dataset.part); }); };
		bs.forEach(function (b) { b.addEventListener('click', function () { pick(b); }); }); pick(bs[2]);
	}
})();
